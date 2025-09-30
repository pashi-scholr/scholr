<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    header('location:../index.php');
    exit;
}
?>
<?php include_once('../controller/config.php');
include_once('head.php'); 
$get_user=selectOne('user',['index_number'=>$_SESSION['index_number']]);
 $owner="";
 $index=$_SESSION['index_number'];
if($get_user['type']=="Admin"){
 include_once('header_admin.php'); 
 include_once('sidebar.php');
 $owner=0; 
}
elseif($get_user['type']=="Teacher"){
	include_once('header_teacher.php'); 
	include_once('sidebar2.php');
	$owner=$_SESSION['index_number'];
}elseif($get_user['type']=="Student"){
	include_once('header_student.php'); 
	include_once('sidebar1.php'); 
}elseif($get_user['type']=="Parents"){
  $user_type="Parents";
	include_once('header_parents.php'); 
	include_once('sidebar3.php'); 
}elseif($get_user['type']=="Institution"){
	include_once('header_institution.php'); 
	include_once('sidebar5.php'); 
	$get_institution=selectOne('institution_user',['index_number'=>$_SESSION['index_number']]);
	$owner=$get_institution['institution'];
}?>
<style>
    .usage-tooltip {
    background-color: #1c4463; /* orange background */
    color: #fff;               /* white text */
    padding: 5px 10px;
    border-radius: 50px;
    cursor: pointer;           /* indicates hoverable */
    display: inline-block;
    transition: background-color 0.3s ease;
}

.usage-tooltip:hover {
    background-color: hotpink; /* darker orange on hover */
}
</style>
<div class="content-wrapper">
    <section class="content-header">
        <h1>Coupons <small>Management</small></h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Coupons</a></li>
        </ol>
    </section>

    <!-- Add Coupon Form -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Add Coupon</h3>
                    </div>
                    <form role="form" action="../model/manage_coupon.php" method="post" id="formCoupon">
                        <div class="box-body">
                            <div class="form-group">
                                <label for="coupon_code">Coupon Code</label>
                              <input type="text" id="coupon_code" name="coupon_code" class="form-control rounded-input" placeholder="e.g. SALE-AB12CD" required>
                              <small id="couponHelp" class="form-text text-muted">Format: CAMPAIGN-XXXXXX</small> <button type="button" style="margin-top:5px;background-color:#1c4463 !important" class="btn btn-primary" onclick="generateCoupon()">Generate Coupon (OPTIONAL)</button>
                            </div>
                            <div class="form-group">
                                <label for="percentage_discount">Discount (%)</label>
                                <input type="number" step="0.01" class="form-control rounded-input" name="percentage_discount" placeholder="Enter Discount Percentage" required>
                                <small id="couponHelp" class="form-text text-muted"><strong>NB: All coupon discounts will be deducted from your part commission</strong></small>
                            </div>
                            <div class="form-group">
                                <label for="expiration">Expiration Date</label>
                                <input type="date" class="form-control rounded-input" name="expiration" required>
                            </div>

                                    <!-- Multi-select Subjects -->
<?php
// Get all subjects already assigned to coupons of this user
$assigned_subject_ids = [];
$index_number = $_SESSION['index_number'];

$res = mysqli_query($conn, "SELECT subject_id FROM coupons WHERE index_number='$index_number'");
while($row = mysqli_fetch_assoc($res)){
    if(!empty($row['subject_id'])){
        // Convert {1,2,3} to [1,2,3] and decode
        $ids = str_replace(['{','}'], ['[',']'], $row['subject_id']);
        $decoded_ids = json_decode($ids, true);
        if(is_array($decoded_ids)){
            $assigned_subject_ids = array_merge($assigned_subject_ids, $decoded_ids);
        }
    }
}

// Remove duplicates
$assigned_subject_ids = array_unique($assigned_subject_ids);

// Fetch all subjects for this user
$subjects = mysqli_query($conn, "SELECT id, name FROM subject WHERE index_number='$index_number' ORDER BY name ASC");
?>

<div class="form-group">
    <label for="subject_id">Select Subjects</label>
    <select name="subject_id[]" id="subject_id" class="form-control rounded-input" multiple required>
        <?php
        while($row = mysqli_fetch_assoc($subjects)){
            // Skip subjects already assigned to any coupon
            if(in_array($row['id'], $assigned_subject_ids)) continue;

            echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
        }
        ?>
    </select>
    <small class="form-text text-muted">You can select multiple subjects for this coupon.</small>
</div>


                        </div>
                        <div class="box-footer">
                            <input type="hidden" name="do" value="add_coupon">
                            <input type="hidden" name="index_number" value="<?php echo $_SESSION['index_number']; ?>">
                           <button type="submit" id="btnSubmit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Coupons Table -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title">All Coupons</h3>
                    </div>
                    <div class="box-body table-responsive">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <th>ID</th>
                                <th>Coupon Code</th>
                                <th>Discount (%)</th>
                                <th>Status</th>
                                <th>Expiration</th>
                                <th>Subjects</th>
                                <th>Current Usage</th>
                                <th>Action</th>
                            </thead>
                            <tbody>
<?php
$sql = "SELECT c.* FROM coupons c WHERE c.index_number='$index' ORDER BY c.id DESC";
$result = mysqli_query($conn, $sql);
$count = 0;

while($row = mysqli_fetch_assoc($result)){
    $count++;
    $coupon_id = $row['id'];

    // Get current usage from coupon_usage table
    $usage_result = mysqli_query($conn, "SELECT COUNT(*) as usage_count FROM coupon_usage WHERE coupon_id='$coupon_id'");
    $usage_row = mysqli_fetch_assoc($usage_result);
    $current_usage = $usage_row['usage_count'] ?? 0;

    ?>
    <tr id="row_<?php echo $coupon_id; ?>">
        <td><?php echo $count; ?></td>
        <td><?php echo htmlspecialchars($row['coupon_code']); ?></td>
        <td><?php echo htmlspecialchars($row['percentage_discount']); ?></td>
        <td><?php echo htmlspecialchars($row['status']); ?></td>
        <td><?php echo htmlspecialchars($row['expiration']); ?></td>
        <td>
            <?php
            // Assuming $row['subject_id'] contains JSON like: [1,2,3]
            $subject_ids = json_decode(str_replace(['{','}'], ['[',']'], $row['subject_id']), true);
            $subject_names = [];
            if(!empty($subject_ids) && is_array($subject_ids)){
                foreach($subject_ids as $id){
                    $subject_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM subject WHERE id='$id'"));
                    if($subject_row){
                        $subject_names[] = $subject_row['name'];
                    }
                }
            }
            echo !empty($subject_names) ? implode('<br>', $subject_names) : 'Not Assigned';
            ?>
        </td>
        <?php
// Get detailed usage per subject
$usage_detail_result = mysqli_query($conn, "
    SELECT subject_id, COUNT(*) as count 
    FROM coupon_usage 
    WHERE coupon_id='$coupon_id'
    GROUP BY subject_id
");

$usage_details = [];
while ($u_row = mysqli_fetch_assoc($usage_detail_result)) {
    // Get subject name
    $subj_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM subject WHERE id='".$u_row['subject_id']."'"));
    $subject_name = $subj_row ? $subj_row['name'] : "Unknown Subject";
    $usage_details[] = $subject_name . ": " . $u_row['count'];
}

// Convert array to string for tooltip
$tooltip_text = !empty($usage_details) ? implode("\n", $usage_details) : "No usage";
?>
<td class="usage-tooltip" data-toggle="tooltip" data-placement="top" title="<?php echo htmlspecialchars($tooltip_text); ?>">
    <?php echo $current_usage; ?>
</td>
        <td>
            <a href="#" class="btn btn-info btn-xs" data-id="<?php echo $coupon_id; ?>" onclick="showCouponModal(this)">Edit</a>
            <a href="share_coupon.php?id=<?php echo $coupon_id; ?>" class="btn btn-success btn-xs">Share</a>
            <?php if($current_usage==0):?>
            <a href="#" class="confirm-delete btn btn-danger btn-xs" data-id="<?php echo $coupon_id; ?>">Delete</a>
            <?php endif;?>
        </td>
    </tr>
<?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<script>

    // Show coupon data in modal
function showCouponModal(button){
    var id = $(button).data("id");  
    var index_number = <?php echo $_SESSION['index_number'];?>;
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if(this.readyState === 4 && this.status === 200){
            var data = JSON.parse(this.responseText);

            var coupon = data.coupon;
            var subjectSelect = document.getElementById("subject_id1");

            document.getElementById("coupon_id").value = coupon.id;
            document.getElementById("coupon_code_update").value = coupon.coupon_code;
            document.getElementById("percentage_discount_update").value = coupon.percentage_discount;
            document.getElementById("expiration_update").value = coupon.expiration;

            // Clear previous options
            subjectSelect.innerHTML = "";

            // Populate available subjects
            data.available_subjects.forEach(function(sub){
                var option = document.createElement("option");
                option.value = sub.id;
                option.text = sub.name;
                // preselect if current coupon already has it
                var couponSubjects = JSON.parse(coupon.subject_id || "[]");
                if(couponSubjects.includes(sub.id)){
                    option.selected = true;
                }
                subjectSelect.add(option);
            });

            // Refresh Select2 if used
            if($(subjectSelect).hasClass("select2-hidden-accessible")){
                $(subjectSelect).trigger('change');
            }

            $("#modalUpdateCoupon").modal('show');
        }
    };
    xhttp.open("GET", "../model/get_coupon.php?id=" + id + "&index_number=" + index_number, true);
    xhttp.send();
}



// Update coupon via AJAX
// Update coupon via AJAX
function updateCoupon(){
    var id = document.getElementById("coupon_id").value;
    var coupon_code = document.getElementById("coupon_code_update").value;
    var percentage_discount = document.getElementById("percentage_discount_update").value;
    var expiration = document.getElementById("expiration_update").value;

    // Get selected subjects
    var subjectSelect = document.getElementById("subject_id1");
    var selectedSubjects = Array.from(subjectSelect.selectedOptions).map(opt => opt.value);
    var subjectJson = JSON.stringify(selectedSubjects); // convert to JSON string

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            var resp = JSON.parse(this.responseText);
            if(resp.msg == 1){
                // Update table row (optional: update subjects column if you display them)
                document.querySelector("#row_" + id + " td:nth-child(2)").innerText = coupon_code;
                document.querySelector("#row_" + id + " td:nth-child(3)").innerText = percentage_discount;
                document.querySelector("#row_" + id + " td:nth-child(5)").innerText = expiration;
                $("#modalUpdateCoupon").modal('hide');
                alert("✅ Coupon updated successfully");
                    location.reload();
            } else {
                alert("⚠️ Update failed. Try again.");
            }
        }
    };

    xhttp.open("GET", "../model/update_coupon.php?id=" + id 
               + "&coupon_code=" + encodeURIComponent(coupon_code)
               + "&percentage_discount=" + percentage_discount
               + "&expiration=" + expiration
               + "&subject_id=" + encodeURIComponent(subjectJson), true);
    xhttp.send();
}




    $('body').on('click', '.confirm-delete', function (e){
//MSK-000122		
    e.preventDefault();
    var id = $(this).data('id');
	$('#deleteConfirm').data('id1', id).modal('show');//MSK-000123

});

$('#btnYes').click(function() {
//MSK-000126
     
    var id = $('#deleteConfirm').data('id1');	
	var do1 = "delete_record";	
	var table_name = "coupons";
		console.log(table_name);
	var info = $('#example1').DataTable().page.info();
	var currentPage= (info.page + 1);
	
	var xhttp = new XMLHttpRequest();//MSK-000127-Ajax Start  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-000129
				var myArray = eval( xhttp.responseText );
					
				if(myArray[0]==1){//MSK-000130
				
					$("#deleteConfirm").modal('hide');	        		
					var page = myArray[1];
				
					/*var xhttp1 = new XMLHttpRequest();//MSK-000131-Start Ajax  
						xhttp1.onreadystatechange = function() {		
				
							if (this.readyState == 4 && this.status == 200) {
										
								document.getElementById('table1').innerHTML = this.responseText;//MSK-000132*/
								cTablePage(page);//MSK-000133
								Delete_alert(myArray[0]);//MSK-000134	
							
							//}
								
						//};
						
						//xhttp1.open("GET", "show_subject_table.php" , true);												
  					//	xhttp1.send();//MSK-000131-End Ajax
				
				 }
		
				 if(myArray[0]==2){//MSK-000137
			
					$("#deleteConfirm").modal('hide');
					Delete_alert(myArray[0]);//MSK-000138
				
				 }


    		}
			
  		};	
    	
		xhttp.open("GET", "../model/delete_record.php?id=" + id + "&do="+do1 + "&table_name="+table_name + "&page="+currentPage , true);												
  		xhttp.send();//MSK-000127-Ajax End
	 			   		
});
    //MSK-000125
function cTablePage(page){
	
	var currentPage1 = (page-1)*10;
	
	$(function(){
		$("#example1").DataTable({
			"displayStart": currentPage1,    
			"bDestroy": true       
   		});
						
	});
					  
	window.scrollTo(0,document.body.scrollHeight);
	
};
</script>

<script>
document.getElementById("couponForm").addEventListener("submit", function(e){
    const couponCode = document.getElementById("coupon_code").value.trim();
    const formatRegex = /^[A-Z]+-[A-Z0-9]{6}$/;

    // Check format
    if(!formatRegex.test(couponCode)){
        e.preventDefault();
        alert("❌ Invalid coupon format. Use: CAMPAIGN-XXXXXX (e.g. SALE-AB12CD)");
        return false;
    }

    // Check duplicate (AJAX request to server)
    e.preventDefault(); // stop form until check completes
    fetch("../model/check_coupon.php?code=" + encodeURIComponent(couponCode))
        .then(res => res.json())
        .then(data => {
            if(data.exists){
                alert("❌ Coupon code already exists. Please choose another.");
            } else {
                document.getElementById("couponForm").submit(); // submit if valid
            }
        })
        .catch(err => {
            console.error(err);
            alert("⚠️ Error checking coupon code.");
        });
});
</script>
<script>
function generateCoupon(){
    const prefix = "C"; // you can make this dynamic
    const chars = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789"; 
    let randomPart = "";
    for(let i=0; i<6; i++){
        randomPart += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    document.getElementById("coupon_code").value = prefix + "-" + randomPart;
}
</script>

    <!-- //MSK-000124 Modal-Delete Confirm Popup -->
	<div class="modal msk-fade" id="deleteConfirm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  		<div class="modal-dialog">
    		<div class="modal-content">
				<div class="modal-header bg-primary">
        			<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        			<h4 class="modal-title" id="frm_title">Delete</h4>
      			</div>

				<div class="modal-body bgColorWhite">
        			<strong style="color:red;">Are you sure?</strong>  Do you want to Delete this Record
        		</div>
      			<div class="modal-footer">
					<a href="#" style='margin-left:10px;' id="btnYes" class="deletebtn btn btn-danger col-sm-2 pull-right">Yes</a><!-- MSK-000125 -->
        			<button type="button" class="btn btn-primary col-sm-2 pull-right" data-dismiss="modal" id="frm_cancel">No</button>
      			</div>
    		</div>
  		</div>
	</div>


<?php
// MSK-000143-24-PHP-JS-UPDATE
if(isset($_GET["do"])&&($_GET["do"]=="alert_from_insert")){
  
$msg=$_GET['msg'];
$page=1;

	if($msg==1){
		
		echo '<script>','cTablePage('.$page.');','</script>';
		echo"
				<script>
				
				var myModal = $('#insert_Success');
				myModal.modal('show');
				
				myModal.data('hideInterval', setTimeout(function(){
					myModal.modal('hide');
				}, 3000));
							
				</script>
			";
		 
	}
	
	if($msg==2){
		
		echo '<script>','cTablePage('.$page.');','</script>';
		echo"
				<script>
				
				var myModal = $('#connection_Problem');
				myModal.modal('show');
				
				myModal.data('hideInterval', setTimeout(function(){
					myModal.modal('hide');
				}, 3000));
							
				</script>
			";
		 
	}
	
	if($msg==4){
		
		echo '<script>','cTablePage('.$page.');','</script>';
		echo"
				<script>
				
				var myModal = $('#update_success');
				myModal.modal('show');
				
				myModal.data('hideInterval', setTimeout(function(){
					myModal.modal('hide');
				}, 3000));
							
				</script>
			";
		 
	}
	
	
}
?>
<!-- //MSK-00103 Modal-Update Coupon -->  
<div class="modal msk-fade" id="modalUpdateCoupon" tabindex="-1" role="dialog" aria-labelledby="modalUpdateCoupon" aria-hidden="true">  
    <div class="modal-dialog">
        <div class="container">
            <div class="row">    
                <div class="col-md-6">
                    <div class="panel">
                        <div class="panel-heading bg-orange">              
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                            <h4 class="modal-title custom_align" id="Heading">Edit Coupon</h4>
                        </div>
                        <div class="panel-body">
                            <div class="form-group">
                                <label for="coupon_code_update">Coupon Code</label>
                                <input type="text" class="form-control rounded-input" id="coupon_code_update" name="coupon_code_update" placeholder="e.g. SALE-AB12CD" readonly>
                            </div>
                            <div class="form-group">
                                <label for="percentage_discount_update">Discount (%)</label>
                                <input type="number" step="0.01" class="form-control rounded-input" id="percentage_discount_update" name="percentage_discount_update">
                            </div>
                            <div class="form-group">
                                <label for="expiration_update">Expiration Date</label>
                                <input type="date" class="form-control rounded-input" id="expiration_update" name="expiration_update">
                            </div>
                                                                <!-- Multi-select Subjects -->
        <div class="form-group">
            <label for="subject_id1">Select Subjects</label>
            <select name="subject_id[]" id="subject_id1" class="form-control rounded-input" multiple required>
                <?php
                $subjects = mysqli_query($conn, "SELECT id, name FROM subject WHERE index_number ='".$_SESSION['index_number']."' ORDER BY name ASC");
                while($row = mysqli_fetch_assoc($subjects)){
                    echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
                }
                ?>
            </select>
            <small class="form-text text-muted">You can select multiple subjects for this coupon.</small>
        </div>
                        </div>
                        <div class="panel-footer bg-gray-light">
                            <input type="hidden" id="coupon_id" value="">
                            <button type="button" onClick="updateCoupon()" id="btnUpdateCoupon" class="btn btn-info" style="width: 100%;">Update Coupon</button>    
                        </div>
                    </div>
                </div>
            </div>                                        
        </div>      
    </div>            
</div>
<script>
$(document).ready(function() {
    $('#subject_id').select2({
        placeholder: "Select subjects",
        allowClear: true
    });
});

$(document).ready(function() {
    $('#subject_id1').select2({
        placeholder: "Select subjects",
        allowClear: true
    });
});

$(function () {
  $('[data-toggle="tooltip"]').tooltip()
})

</script>
<?php include_once('footer.php'); ?>

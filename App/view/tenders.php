<?php
include_once('../controller/config.php');
include_once('head.php');
$get_user = selectOne('user', ['index_number' => $_SESSION['index_number']]);

if (!isset($_SESSION['index_number'])) {
  header('location:../index.php');
  exit;
}

if ($get_user['type'] == 'Student') {
  include_once('header_student.php');
  include_once('sidebar1.php');
} elseif ($get_user['type'] == 'Teacher') {
  include_once('header_teacher.php');
  include_once('sidebar2.php');
}

?>
<?php include_once('alert.php'); ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Create a Job Tender</h1>
  </section>
  <section class="content">
    <div class="row">
      <div class="col-md-8">
        <div class="box box-primary">
          <div class="box-header with-border">
            <h3 class="box-title">New Tender</h3>
          </div>
          <form action="../index.php" method="POST">
            <div class="box-body">
              <div class="form-group">
                <label for="title">Title</label>
                <input type="text" class="form-control rounded-input" name="title" placeholder="Tender title" required>
              </div>
              <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control rounded-input" name="description" placeholder="What do you want to learn?" rows="5" required></textarea>
              </div>
              <div class="form-group">
                <label for="category">Category</label>
                <select name="category" class="form-control rounded-input" required>
                  <?php $categories = selectAllCategoriesASC('subject_categories');
                  foreach ($categories as $cat) {
                    echo "<option value=\"{$cat['id']}\">{$cat['category_name']}</option>";
                  } ?>
                </select>
              </div>
           <div class="form-group">
                <label for="category">Currency</label>
                <select name="currency" class="form-control rounded-input" required>
                  <?php $categories1 = selectAll('currency');
                  foreach ($categories1 as $cat1) {
                    echo "<option value=\"{$cat1['currency_code']}\">{$cat1['currency_code']}</option>";
                  } ?>
                </select>
              </div>

              <div class="form-group">
                <label for="budget">Budget</label>
                <input type="number" class="form-control rounded-input" name="proposed_price" required>
              </div>

              <div class="form-group">
              <label for="deadline" class="col-sm-2 control-label">Deadline</label>
              <input type="date" name="deadline" class="form-control rounded-input" required>
              </div>
            </div>
            <div class="box-footer">
              <input type="hidden" name="student_index" class="form-control rounded-input" value="<?php echo $_SESSION['index_number'];?>" required>
              <button type="submit" name="do" value="post_tender" class="btn btn-success">Post Tender</button>
            </div>
          </form>
        </div>
      </div>

      <div class="col-md-4">
        <div class="box box-info">
          <div class="box-header with-border">
            <h3 class="box-title">Tender Tips</h3>
          </div>
          <div class="box-body">
            <p>Be specific about the skills you're looking to learn.</p>
            <p>Include deadlines,skill categories ,pricing expectations, and availability.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="content-header">
    <h1>Posted Tenders</h1>
  </section>
  <section class="content">
    <div class="box">
      <div class="box-body table-responsive">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>Title</th>
              <th>Description</th>
              <th>Budget</th>
              <th>Category</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $tenders = selectAll('job_enquiries', ['student_index' => $_SESSION['index_number']]);
            foreach ($tenders as $tender) {
              $cat = selectOne('subject_categories', ['id' => $tender['category']]);
              echo "<tr>
                <td>{$tender['title']}</td>
                <td class='cut-off-2lines'>{$tender['description']}</td>
                <td>{$tender['currency']} {$tender['proposed_price']}</td>
                <td>{$cat['category_name']}</td>
                <td>{$tender['status']}</td>
                <td><a href='job_responses_view.php?id={$tender['id']}' class='btn btn-info btn-sm'>View</a></td>
              </tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

<?php
//MSK-000143-10-PHP-JS-INSERT
if(isset($_GET["do"])&&($_GET["do"]=="alert_from_insert")){
  
$msg=$_GET['msg'];

	if($msg==1){
		echo"
			<script>
			
			var myModal = $('#index_Duplicated');
			myModal.modal('show');
			
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
    		}, 3000));
						
			</script>
		";
	
	}

	if($msg==2){
		echo"
			<script>
			
			var myModal = $('#insert_Success');
			myModal.modal('show');

			clearTimeout(myModal.data('hideInterval'));
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
    		}, 3000));
			
			</script>
		";
	
	}

	if($msg==3){
		echo"
			<script>
			
			var myModal = $('#connection_Problem');
			myModal.modal('show');
			
			clearTimeout(myModal.data('hideInterval'));
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
    		}, 3000));
			
			</script>
		";
	
	}
	
	if($msg==4){
		echo"
			<script>
			
			var myModal = $('#index_email_Duplicated');
			myModal.modal('show');
			
			clearTimeout(myModal.data('hideInterval'));
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
    		}, 3000));
			
			</script>
		";
	
	}
	
	if($msg==5){
		echo"
			<script>
			
			var myModal = $('#email_Duplicated');
			myModal.modal('show');
			
			clearTimeout(myModal.data('hideInterval'));
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
    		}, 3000));
			
			</script>
		";
	
	}
	
	if($msg==6){
		echo"
			<script>
			
			var myModal = $('#upload_error1');
			myModal.modal('show');
			
			clearTimeout(myModal.data('hideInterval'));
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
    		}, 3000));
			
			</script>
		";
	
	}
	
}
?><!--./Insert alert -->
</div><!-- /.content-wrapper -->  
                           
<?php include_once('footer.php');?>

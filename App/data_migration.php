<?php include 'controller/config.php';
?>

<form action="" method="POST" role="form" enctype="multipart/form-data">
      <div class="modal-body">
      <div class="panel-body">
  <div class="row">
	<div class="col-md-12">
			<div class="form-group col-md-12">
				<div class="well well-sm">
					Use this page to upload multiple users at once. Ensure the file you are uploading is formatted according  fields related to the users table
				</div>
				<label>Upload File</label>
				<input class="form-control input-xs" type="file" name="batch_file" required />
			</div>
  </div>
  </div>
</div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="upload_batch" class="btn btn-default">Upload Batch</button>
      </div>
      </form>

<?php	
	if(isset($_POST['upload_batch'])){
		$filename = $_FILES['batch_file']['name'];
		$tmp = $_FILES['batch_file']['tmp_name'];
		$size = $_FILES['batch_file']['size'];
		$ext = pathinfo($filename, PATHINFO_EXTENSION);
	
		if($ext == 'csv'){
			// Open uploaded CSV file with read-only mode
			$csvFile = fopen($tmp, 'r');

			// Skip the first line
			//fgetcsv($csvFile);
			$num=1;
			$one=0;
			// Parse data from CSV file line by line        
			while (($getData = fgetcsv($csvFile, 1000000, ",")) !== FALSE){
				// Get row data
				
				//dd($getData); 
			/*
				$array2=array('sub_category_name'=>$getData[1],'category_id'=>51,'created_at'=>$timestamp,'index_number'=>100);
				create('subject_sub_categories',$array2);
				$array3=array('sub_category_name'=>$getData[2],'category_id'=>52,'created_at'=>$timestamp,'index_number'=>100);
				create('subject_sub_categories',$array3);
				$array4=array('sub_category_name'=>$getData[3],'category_id'=>53,'created_at'=>$timestamp,'index_number'=>100);
				create('subject_sub_categories',$array4);
				$array5=array('sub_category_name'=>$getData[4],'category_id'=>54,'created_at'=>$timestamp,'index_number'=>100);
				create('subject_sub_categories',$array5);
				$array6=array('sub_category_name'=>$getData[5],'category_id'=>55,'created_at'=>$timestamp,'index_number'=>100);
				create('subject_sub_categories',$array6);
				$array7=array('sub_category_name'=>$getData[6],'category_id'=>56,'created_at'=>$timestamp,'index_number'=>100);
				create('subject_sub_categories',$array7);
				$array8=array('sub_category_name'=>$getData[7],'category_id'=>57,'created_at'=>$timestamp,'index_number'=>100);
				create('subject_sub_categories',$array8);
				$array9=array('sub_category_name'=>$getData[8],'category_id'=>58,'created_at'=>$timestamp,'index_number'=>100);
				create('subject_sub_categories',$array9);
				$array10=array('sub_category_name'=>$getData[9],'category_id'=>59,'created_at'=>$timestamp,'index_number'=>100);
				create('subject_sub_categories',$array10);
				$array1=array('sub_category_name'=>$getData[10],'category_id'=>60,'created_at'=>$timestamp,'index_number'=>100);
				//	dd($array1);
					create('subject_sub_categories',$array1);
					$array2=array('sub_category_name'=>$getData[11],'category_id'=>61,'created_at'=>$timestamp,'index_number'=>100);
					create('subject_sub_categories',$array2);
					$array3=array('sub_category_name'=>$getData[12],'category_id'=>37,'created_at'=>$timestamp,'index_number'=>100);
					create('subject_sub_categories',$array3);
					$array4=array('sub_category_name'=>$getData[13],'category_id'=>38,'created_at'=>$timestamp,'index_number'=>100);
					create('subject_sub_categories',$array4);
					$array5=array('sub_category_name'=>$getData[14],'category_id'=>39,'created_at'=>$timestamp,'index_number'=>100);
					create('subject_sub_categories',$array5);
					$array6=array('sub_category_name'=>$getData[15],'category_id'=>40,'created_at'=>$timestamp,'index_number'=>100);
					create('subject_sub_categories',$array6);
					$array7=array('sub_category_name'=>$getData[16],'category_id'=>41,'created_at'=>$timestamp,'index_number'=>100);
					create('subject_sub_categories',$array7);
					$array8=array('sub_category_name'=>$getData[17],'category_id'=>42,'created_at'=>$timestamp,'index_number'=>100);
					create('subject_sub_categories',$array8);
					$array9=array('sub_category_name'=>$getData[18],'category_id'=>43,'created_at'=>$timestamp,'index_number'=>100);
					create('subject_sub_categories',$array9);
					$array10=array('sub_category_name'=>$getData[19],'category_id'=>44,'created_at'=>$timestamp,'index_number'=>100);
					create('subject_sub_categories',$array10);
					$array11=array('sub_category_name'=>$getData[0],'category_id'=>45,'created_at'=>$timestamp,'index_number'=>100);
					$array2=array('sub_category_name'=>$getData[1],'category_id'=>46,'created_at'=>$timestamp,'index_number'=>100);
					create('subject_sub_categories',$array2);
					$array3=array('sub_category_name'=>$getData[2],'category_id'=>47,'created_at'=>$timestamp,'index_number'=>100);
					create('subject_sub_categories',$array3);
					$array4=array('sub_category_name'=>$getData[3],'category_id'=>48,'created_at'=>$timestamp,'index_number'=>100);
					create('subject_sub_categories',$array4);
					$array5=array('sub_category_name'=>$getData[4],'category_id'=>49,'created_at'=>$timestamp,'index_number'=>100);
					create('subject_sub_categories',$array5);
					$array6=array('sub_category_name'=>$getData[5],'category_id'=>50,'created_at'=>$timestamp,'index_number'=>100);
					create('subject_sub_categories',$array6);
					*/
				while($one<11){
					$category=$getData[$one];		
					$category = preg_replace('/^\d+\.\s*/', '', $category);
					//dd($category);
					$array=array('category_name'=>$category,'category_description'=>$category,'created_at'=>$timestamp,'index_number'=>100);

				create('subject_categories',$array);
					$one++;
				}
             
				 //dd($getData); 
				
			}
			$num=+1;
			// Close opened CSV file
			fclose($csvFile);
				
		}else{
			echo "<div class='alert alert-warning alert-sm text-center'>File not supported</div>";
		}
	}

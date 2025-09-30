<?php
include_once('../controller/config.php');
$my_index = $_GET['my_index'];

// Step 1: Get all course IDs the student is enrolled in
$course_sql = "SELECT course_id FROM course_logs WHERE index_number='$my_index'";
$course_result = mysqli_query($conn, $course_sql);

$course_ids = [];
while($row = mysqli_fetch_assoc($course_result)) {
    $course_ids[] = $row['course_id'];
}

$student_list = [];
if (!empty($course_ids)) {
    // Step 2: Create a string of course_ids for SQL IN clause
    $course_ids_str = implode("','", $course_ids);

    // Step 3: Get students in ANY of those courses, excluding the current student
    $students_sql = "
        SELECT DISTINCT s.index_number, s.i_name ,sbj.name
        FROM student s
        JOIN course_logs c ON s.index_number = c.index_number
        JOIN subject sbj ON sbj.id = c.course_id
        WHERE c.course_id IN ('$course_ids_str') 
        AND s.index_number != '$my_index' 
        AND progress_status='0'
    ";
    $students_result = mysqli_query($conn, $students_sql);
}
?>

<!--Modal-Update form //MSK-00114-->  
<div class="modal msk-fade" id="modalcNewMessage" tabindex="-1" role="dialog" aria-labelledby="modalUpdateform" aria-hidden="true">  
  		<div class="modal-dialog">
    		<div class="container">
            	<div class="row ">
            		<div class="col-md-6">
                		<div class="panel">
        					<div class="panel-heading bg-orange">               
                    			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>                  			 
          <h5 class="modal-title">Create Group Chat</h5>
                			</div>
    <form action="../model/save_group.php" method="post">
       
        <div class="modal-body">
          <input type="hidden" name="created_by" value="<?= htmlspecialchars($my_index) ?>">
        
          <div class="form-group">
            <label>Group Name</label>
            <input type="text" name="group_name" class="form-control rounded-input" required>
          </div>

          <div class="form-group">
            <label>Select Students</label>
            <?php if (isset($students_result) && mysqli_num_rows($students_result) > 0): ?>
              <?php while($student = mysqli_fetch_assoc($students_result)): ?>
                <div class="form-check">
                  <input type="checkbox" class="form-check-input" name="students[]" value="<?= htmlspecialchars($student['index_number']) ?>">
                  <label class="form-check-label"><?= htmlspecialchars($student['i_name']) ?> (<?= htmlspecialchars($student['name']) ?>)</label>
                </div>
              <?php endwhile; ?>
            <?php else: ?>
              <p>No other students found in your courses to create a group.</p>
            <?php endif; ?>
          </div>
        </div>
        <div class="modal-footer">
          <?php if (isset($students_result) && mysqli_num_rows($students_result) > 0): ?>
          <button type="submit" class="btn btn-primary">Create Group</button>
            <?php endif; ?>
        </div>
    </form>
            			</div><!--/.panel--> 
            		</div><!--/.col-md-6-->
            	</div><!--/.row-->                                    
        	</div><!-- /.modal-content -->  		 
  		</div><!-- /.modal-dialog -->        
	</div><!--/.Modal-Update form -->  
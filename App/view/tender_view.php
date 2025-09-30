<?php
session_start();
include_once('../controller/config.php');
include_once('head.php');

if (!isset($_SERVER['HTTP_REFERER'])) {
    header('location:../index.php');
    exit;
}

if (!isset($_GET['id'])) {
    echo "<p>Invalid request.</p>";
    exit;
}

$job_id = intval($_GET['id']);
$job = selectOne('job_enquiries', ['id' => $job_id]);

if (!$job) {
    echo "<p>Job not found.</p>";
    exit;
}

$get_user = selectOne('user', ['index_number' => $_SESSION['index_number']]);
$current_user = $get_user;
$user_type = $get_user['type'];

// Include the proper header and sidebar
switch ($user_type) {
    case "Admin":
        include_once('header_admin.php');
        include_once('sidebar.php');
        break;
    case "Teacher":
        include_once('header_teacher.php');
        include_once('sidebar2.php');
        break;
    case "Student":
        include_once('header_student.php');
        include_once('sidebar1.php');
        break;
    case "Parents":
        include_once('header_parents.php');
        include_once('sidebar3.php');
        break;
    case "Institution":
        include_once('header_institution.php');
        include_once('sidebar5.php');
        break;
    default:
        echo "<p>User type not supported.</p>";
        exit;
}

?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Job / Tender Details</h1>
    </section>

    <section class="content">
        <div class="card" style="box-shadow: 1px 3px 5px; padding: 15px; background-color: #f8f9fa; border-radius:50px" >
            <h3><?= htmlspecialchars($job['title']) ?></h3>
            <p><strong>Description:</strong><br><?= nl2br(htmlspecialchars($job['description'])) ?></p>
            <p><strong>Budget:</strong> <?= htmlspecialchars($job['currency'] . " " . $job['proposed_price']) ?></p>
            <p><strong>Deadline:</strong> <?= htmlspecialchars(date("F j, Y", strtotime($job['deadline']))) ?></p>
            <p><strong>Posted on:</strong> <?= htmlspecialchars(date("F j, Y, g:i a", strtotime($job['created_at']))) ?></p>

            <?php if ($user_type == "Teacher"): ?>
                <?php
                $existing_response = selectOne('job_responses', [
                    'job_id' => $job_id,
                    'teacher_index_number' => $_SESSION['index_number']
                ]);
                ?>

                <?php if (!$existing_response): ?>
                    <!-- Respond Button -->
                    <button class="btn btn-success" style="background-color: #1c4463 !important; border-radius:50px"  data-toggle="modal" data-target="#respondModal<?= $job['id'] ?>">
                        Send Response
                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="respondModal<?= $job['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="respondModalLabel<?= $job['id'] ?>" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <form method="POST" action="../model/submit_response.php">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="respondModalLabel<?= $job['id'] ?>">Respond to: <?= htmlspecialchars($job['title']) ?></h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                                        <div class="form-group">
                                            <label for="message<?= $job['id'] ?>">Message to Client</label>
                                            <textarea name="message" id="message<?= $job['id'] ?>" class="form-control rounded-input" rows="4" required></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="quote<?= $job['id'] ?>">Your Price (<?php echo $job['currency'];?>)</label>
                                            <input type="number" name="quote" id="quote<?= $job['id'] ?>" class="form-control rounded-input" required>
                                        </div>
                                    
                                         <div class="form-group">
                                           <label for="subject_id">Proposed Course/Subject</label>
                                           <select name="subject_id" class="form-control rounded-input" required>
                                             <?php $categories = selectAll('subject',['index_number'=>$_SESSION['index_number']]);
                                                  foreach ($categories as $cat) {
                                               echo "<option value=\"{$cat['id']}\">{$cat['name']}</option>";
                                             } ?>
                                           </select>
                                           </div>
                                            <input type="hidden" name="delivery_date" id="delivery<?= $job['id'] ?>" class="form-control rounded-input" required>
                        
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" name="submit_response" class="btn btn-success" style="background-color: #1c4463 !important; border-radius:50px" >Send Proposal</button>
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal" style="background-color: #1c4463 !important; border-radius:50px" >Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info" style="margin-top: 20px;">
                        <strong>Note:</strong> You have already submitted a response to this job.
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php include_once('footer.php'); ?>

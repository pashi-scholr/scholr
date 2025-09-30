<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
include_once('../controller/config.php');
include_once('head.php'); 
$get_user=selectOne('user',['index_number'=>$_SESSION['index_number']]);
$user_id=$get_user['id'];
 $owner="";
 $pref="";
  $std_id=0;
if($get_user['type']=="Admin"){
 include_once('header_admin.php'); 
 include_once('sidebar.php');
 $owner=0; 
}
elseif($get_user['type']=="Teacher"){
	include_once('header_teacher.php'); 
	include_once('sidebar2.php');
	$owner=$_SESSION['index_number'];
  $get_subjects_teacher=selectAll('subject',['index_number'=>$_SESSION['index_number']]);
  //dd($get_subjects_teacher);
  if(!empty($get_subjects_teacher)){
      $data=[];
   foreach($get_subjects_teacher as $subs){
      $sub_cat=$subs['subject_sub_category'];
      if(!empty($sub_cat)){
        $data[]="'$sub_cat'";
      }   
   }
  $pref=implode(',',$data);
  }
}elseif($get_user['type']=="Student"){
  $get_student=selectOne('student',['index_number'=>$_SESSION['index_number']]);
  $std_id=$get_student['id'];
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
}
//dd($pref);
$group_id = $_GET['id'] ?? null;
if (!$group_id) {
  die("Invalid Group ID");
}

$get_user = selectOne('user', ['index_number' => $_SESSION['index_number']]);
$user_id = $get_user['id'];

$group = selectOne('community_group', ['id' => $group_id]);
$members =selectAll('group_members',['group_id'=>$group_id]); //runQuery("SELECT * FROM group_members WHERE group_id = $group_id");

$your_groups = runQuery("SELECT g.* FROM community_group g 
  JOIN group_members gm ON g.id = gm.group_id 
  WHERE gm.user_id = $user_id");

$posts = runQuery("SELECT * FROM group_posts WHERE group_id = $group_id ORDER BY created_at DESC");

?>


<style>
  .upload-label {
    cursor: pointer;
    color: white;
    background-color: #007bff;
    padding: 8px 14px;
    border-radius: 4px;
    display: inline-block;
  }
  .upload-label:hover::after {
    content: attr(data-hint);
    display: block;
    font-size: 12px;
    color: #000;
    margin-top: 4px;
  }
  .right-sidebar {
    position: sticky;
    top: 80px;
  }
  .comment-box-wrapper {
  display: flex;
  align-items: center;
  border: 1px solid #ddd;
  border-radius: 50px;
  padding: 5px 10px;
  background: #f9f9f9;
  margin-top: 10px;
}

.comment-textarea {
  border: none;
  resize: none;
  outline: none;
  flex: 1;
  padding: 8px 12px;
  font-size: 14px;
  background: transparent;
  font-family: inherit;
}

.btn-send {
  background: green;
  border: none;
  border-radius: 50%;
  color: white;
  width: 36px;
  height: 36px;
  display: flex;
  justify-content: center;
  align-items: center;
  margin-left: 5px;
  font-size: 16px;
  cursor: pointer;
}

.liked i {
  color: green;
  transition: color 0.3s;
}
.spinner-border {
  margin-left: 5px;
  vertical-align: middle;
}
.img-circle {
  border-radius: 50%;
  overflow: hidden;
}
.group-cover {
  width: 100%;
  height: 250px;
  object-fit: cover;
  border-radius: 5px;
}

.owner-image-wrapper {
  position: absolute;
  bottom: -50px;
  left: 30px;
  width: 100px;
  height: 100px;
  border-radius: 50%;
  border: 4px solid white;
  background: #ddd;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  cursor: pointer;
  box-shadow: 0 4px 10px rgba(0,0,0,0.15);
  z-index: 2;
}

.owner-image-wrapper img.owner-image,
.owner-image-wrapper .placeholder {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 50%;
}

.owner-image-wrapper .placeholder i {
  font-size: 65px;
  margin:10px;
  color: #777;
}

.group-info {
  margin-top: 70px;
  padding-left: 5px; /* Push to avoid image overlap */
}

.member-avatars {
  margin-left: 10px;
}

.member-avatar {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid white;
  margin-left: -10px;
}

.group-actions {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
  align-items: center;
}

.group-like-btn {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 6px 12px;
  border-radius: 5px;
  background:  #ddd;
  cursor: pointer;
  transition: 0.3s;
}

.group-like-btn.liked {
  background:  #ddd;
  color: black;
}

.group-like-btn:hover {
  background: #ddd;
}

.spinner-border-sm {
  width: 1rem;
  height: 1rem;
}
.group-meta-row {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  margin-top: 10px;
  gap: 10px;
}

.group-members {
  display: flex;
  align-items: center;
  gap: 10px;
}

.group-actions {
  display: flex;
  gap: 10px;
  margin-left: 400px; /* Forces it to far right */
  flex-wrap: wrap;
  align-items: center;
}

@media (max-width: 1200px) {
  .group-actions {
    margin-left: auto;
  }
}

@media (max-width: 992px) {
  .group-meta-row {
    flex-direction: column;
    align-items: flex-start;
  }

  .group-actions {
    margin-left: 0;
    justify-content: flex-start;
    width: 100%;
  }

  .group-members {
    margin-bottom: 10px;
  }
}

@media (max-width: 768px) {
  .group-cover {
    height: 180px;
  }

  .owner-image-wrapper {
    width: 80px;
    height: 80px;
    bottom: -40px;
    left: 20px;
  }

  .member-avatar {
    width: 35px;
    height: 35px;
  }

  .group-actions {
    flex-direction: column;
    align-items: stretch;
    gap: 6px;
  }

  .group-like-btn,
  .group-actions button {
    width: 100%;
    justify-content: center;
  }
}

@media (max-width: 480px) {
  .group-cover {
    height: 150px;
  }

  .owner-image-wrapper {
    width: 65px;
    height: 65px;
    bottom: -30px;
    left: 15px;
  }

  .upload-label {
    font-size: 14px;
    padding: 6px 10px;
  }

  .btn-send {
    width: 32px;
    height: 32px;
    font-size: 14px;
  }

  .comment-textarea {
    font-size: 13px;
  }
}

</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper" >

<div class="container" style="margin-top: 20px;">
 <!-- Group Header -->
<div class="row" style="position: relative;">
  <div class="col-md-12">

    <!-- Cover Image -->
    <div style="position: relative;">
      <img src="../<?= $group['image']; ?>" class="img-responsive group-cover" alt="Group Cover">

      <!-- Owner Image: Positioned to overlap cover -->
      <div id="owner-image-container" class="owner-image-wrapper" onclick="triggerOwnerImageUpload()">
        <?php if ($group['owner_image']): ?>
          <img id="owner-image" src="../<?= $group['owner_image']; ?>" class="owner-image" alt="Owner Image">
        <?php else: ?>
          <div id="owner-image-placeholder" class="owner-image placeholder">
            <i class="fa fa-camera"></i>
          </div>
        <?php endif; ?>
        <input type="file" id="owner-image-input" accept="image/*" style="display:none;">
      </div>
    </div>

    <!-- Group Info -->
    <div class="group-info">
<h3>
  <?= htmlspecialchars($group['name']) ?>
  <?php if ($group['access'] === 'Public'): ?>
    <span 
      class="label label-success toggle-access" 
      data-group-id="<?= $group['id'] ?>" 
      data-access="Public" 
      style="cursor:pointer;">
      <i class="fa fa-unlock"></i> Public
    </span>
  <?php else: ?>
    <span 
      class="label label-warning toggle-access" 
      data-group-id="<?= $group['id'] ?>" 
      data-access="Private" 
      style="cursor:pointer;">
      <i class="fa fa-lock"></i> Private
    </span>
  <?php endif; ?>
  <?php if ($group['owner_id'] == $user_id): ?>
  &nbsp;&nbsp;
  <button class="btn btn-info" id="openMembersBtn" data-group-id="<?= $group_id ?>">
    Members
  </button>
  <button class="btn btn-warning" data-toggle="modal" data-target="#editGroupModal">
    <i class="fa fa-edit"></i> Edit
  </button>
  <button class="btn btn-danger" id="deleteGroupBtn">
    <i class="fa fa-trash"></i> Delete
  </button>
<?php endif; ?>

</h3>

      <p><?= $group['description']; ?></p>

      <p>
<!-- Flex container for member count and actions -->
<div class="group-meta-row">
  <!-- Left: Members -->
  <div class="group-members">
    <strong>Members:</strong> <?= count($members); ?>
    <span class="member-avatars">
      <?php for ($i = 0; $i < min(5, count($members)); $i++):
        $member_id = $members[$i]['user_id']; 
        $get_member = selectOne('user',['id'=>$member_id]);
        $member_type = $get_member['type'];
        $index_num = $get_member['index_number'];
        $get_member_image = selectOne($member_type, ['index_number' => $index_num]);
        $member_image = $get_member_image['image_name'] ?: "uploads/empty_profile_picture.webp";
      ?>
        <img src="../<?= $member_image; ?>" class="member-avatar" alt="Member">
      <?php endfor; ?>
    </span>
  </div>

  <!-- Right: Actions -->
  <div class="group-actions">
    <button class="btn btn-primary" onclick="openShareModal()">
      <i class="fa fa-share-alt"></i> Share
    </button>
    <button class="btn btn-success" onclick="inviteToGroup(<?= $group_id ?>)">
      <i class="fa fa-user-plus"></i> Invite
    </button>
    <button class="btn btn-default" onclick="document.getElementById('postModal').style.display='block'">
      <i class="fa fa-pencil"></i> Create Post
    </button>

    <?php
      $userLiked = selectOne('group_likes', ['group_id' => $group_id, 'user_id' => $user_id]);
      $likeCount = runQuery("SELECT COUNT(*) AS total FROM group_likes WHERE group_id = $group_id")[0]['total'];
    ?>
    <span id="like-group-btn" class="group-like-btn <?= $userLiked ? 'liked' : '' ?>" onclick="likeGroup(<?= $group_id ?>)">
      <i class="fa <?= $userLiked ? 'fa-thumbs-up' : 'fa-thumbs-up' ?>"></i>
      <span id="like-group-count"><?= $likeCount ?></span>
      <span class="spinner-border spinner-border-sm d-none" id="group-like-spinner"></span>
    </span>
  </div>
</div>


       </p>
    </div>
  </div>
</div>

  <!-- Main Content -->
  <div class="row">
    <!-- Left Column: Posts -->
    <div class="col-md-8">
      <h4>Your Groups</h4>
      <div class="panel panel-default">
  <div class="panel-heading">
    <strong>Your Groups</strong>
  </div>
  <div class="panel-body" style="overflow-x: auto; white-space: nowrap; padding: 10px;">
    <?php foreach ($your_groups as $g): ?>
      <div class="group-tile" style="display: inline-block; width: 200px; margin-right: 10px; vertical-align: top;">
        <div class="panel panel-info" style="margin-bottom: 0;">
          <div class="panel-body" style="padding: 10px;">
            <img src="../<?= $g['image']; ?>" class="img-responsive" style="height:100px; width:100%; object-fit:cover;">
            <h5 style="margin-top:10px; font-size: 14px;">
    <?= (strlen($g['name']) > 26) ? substr($g['name'], 0, 26) . '...' : $g['name']; ?>
</h5>

<p style="font-size:12px; height: 36px; overflow: hidden;">
    <?= (strlen($g['description']) > 33) ? substr($g['description'], 0, 33) . '...' : $g['description']; ?>
</p>
            <a href="view_group.php?id=<?= $g['id']; ?>" class="btn btn-primary btn-xs">Open</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>


      <h4>Posts</h4>
      <?php foreach($posts as $post): ?>
        <div class="panel panel-default">
          <div class="panel-body">
            <?php if ($post['media']): ?>
              <?php if (str_ends_with($post['media'], '.mp4')): ?>
                <video controls class="img-responsive" style="height:100px; width:100%; object-fit:cover;">
                  <source src="../<?= $post['media']; ?>" type="video/mp4" >
                </video>
              <?php else: ?>
                <img src="../<?= $post['media']; ?>" class="img-responsive" style="height:100%; width:100%; object-fit:cover;">
              <?php endif; ?>
            <?php endif; ?>

            <?php if ($post['text']): ?>
              <p><?= nl2br(htmlspecialchars($post['text'])) ?></p>
            <?php endif; ?>

            <hr>
           <?php
  $likedPost = selectOne('group_post_likes', ['post_id' => $post['id'], 'user_id' => $user_id]);
  $likeCount = runQuery("SELECT COUNT(*) AS total FROM group_post_likes WHERE post_id = {$post['id']}")[0]['total'];
?>
<span class="post-like-btn <?= $likedPost ? 'liked' : '' ?>" onclick="likePost(<?= $post['id'] ?>, this)" style="cursor:pointer;">
  <i class="fa <?= $likedPost ? 'fa-thumbs-up' : 'fa-thumbs-up' ?>"></i>
  <span class="like-post-count"><?= $likeCount ?></span>
  <span class="spinner-border spinner-border-sm d-none"></span>
</span>

           <?php
// Count comments for this post (assuming $post['id'] is available)
$commentCountQuery = $conn->query("SELECT COUNT(*) AS total FROM group_comments WHERE post_id = {$post['id']}");
$commentCountRow = $commentCountQuery->fetch_assoc();
$commentCount = $commentCountRow['total'];
?>

<button class="btn btn-default btn-sm" onclick="loadComments(<?= $post['id']; ?>)">
  <i class="fa fa-comment"></i> Comments (<?= $commentCount; ?>)
</button>
<div id="comments-<?= $post['id']; ?>" style="margin-top:10px;"></div>

            <div id="comments-<?= $post['id']; ?>" style="margin-top:10px;"></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Right Sidebar -->
    <div class="col-md-4">
      <!-- Banners -->
      <div class="panel panel-default">
        <div class="panel-heading"><strong>Sponsorship</strong></div>
        <div class="panel-body">
           <?php $banners = selectAll('banner',['status'=>1]);
        
        // Shuffle the array to randomize order
        shuffle($banners);
        
        foreach($banners as $banner):
       ?>
       
      <a href="<?php echo $banner['hyper_link']; ?>" <?php if(!empty($banner['hyper_link'])){ echo 'target="_blank"';}?>>
    <img src="<?php echo "../" . $banner['image']; ?>" alt="no image" width="90%" height="240px">
</a>

       <hr>
       <?php endforeach;?>
        </div>
      </div>

      <!-- Similar Groups -->
      <div class="panel panel-default">
        <div class="panel-heading"><strong>Similar Groups</strong></div>
        <div class="panel-body">
          <?php
          $current_group = runQuery("SELECT name, description FROM community_group WHERE id = $group_id")[0];
          $title = $conn->real_escape_string($current_group['name']);
          $desc = $conn->real_escape_string($current_group['description']);
          $similar_groups = runQuery("
            SELECT * FROM community_group 
            WHERE id != $group_id 
            AND (name LIKE '%$title%' OR description LIKE '%$desc%') 
            LIMIT 5
          ");
          foreach ($similar_groups as $sg):
          ?>
          <div class="well well-sm">
            <strong><?= $sg['name'] ?></strong><br>
            <small><?= substr($sg['description'], 0, 50) ?>...</small><br>
            <button class="btn btn-xs btn-success" onclick="toggleMembership(<?= $sg['id'] ?>)">Join</button>
          </div>
          <?php endforeach; ?>
          <a href="#" class="btn btn-sm btn-primary">View More</a>
        </div>
      </div>
    </div>
  </div>
</div>
<?php  /*
// Fetch all group members with base user data
$members = runQuery("
    SELECT gu.*, u.type AS user_type, u.index_number, u.id AS uid
    FROM community_group_user gu
    JOIN user u ON gu.user_id = u.id
    WHERE gu.group_id = $group_id
");

// Fetch full details based on type
foreach ($members as &$member) {
    $table = $member['user_type'];
    $index_number = $member['index_number'];

    $details = runQuery("SELECT full_name, image_name FROM `$table` WHERE index_number = '$index_number' LIMIT 1");
    if ($details && count($details) > 0) {
        $member['full_name'] = $details[0]['full_name'];
        $member['image_name'] = !empty($details[0]['image_name']) ? $details[0]['image_name'] : 'default.jpg';
    } else {
        $member['full_name'] = 'Unknown User';
        $member['image_name'] = 'default.jpg';
    }
}*/
?>
<div id="membersModal" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Group Members</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body p-2" id="membersList">
        <div class="text-center">Loading...</div>
      </div>
    </div>
  </div>
</div>


</div>

<div id="editGroupModal" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="editGroupForm" enctype="multipart/form-data">
        <div class="modal-header">
          <h4 class="modal-title">Edit Group</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">

          <input type="hidden" name="group_id" value="<?= $group_id ?>">

          <div class="form-group">
            <label>Group Name</label>
            <input type="text" name="name" class="form-control rounded-input" value="<?= htmlspecialchars($group['name']) ?>" required>
          </div>

          <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control rounded-input" rows="4" required><?= htmlspecialchars($group['description']) ?></textarea>
          </div>

          <div class="form-group">
            <label>Access</label>
            <select name="access" class="form-control rounded-select">
              <option value="Public" <?= $group['access'] === 'Public' ? 'selected' : '' ?>>Public</option>
              <option value="Private" <?= $group['access'] === 'Private' ? 'selected' : '' ?>>Private</option>
            </select>
          </div>

          <div class="form-group">
            <div class="image-upload-box" data-index="0">
        <img id="output1" class="preview-img" />
        <div class="upload-instruction">
          <p><strong>Image 1</strong><br>Drag & drop or <button type="button" class="upload-btn">Browse</button></p>
          <input type="file" class="file-input" name="image" id="image1" accept="image/png, image/jpeg" hidden />
        </div>
        <small class="form-text text-muted">Max: 800KB • JPG/PNG • Recommended: 763×360px</small>
        <div class="error-text text-danger mt-1"></div>
      </div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Save Changes</button>
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Post Modal -->
<div id="postModal" class="modal" style="display:none;">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="postForm" enctype="multipart/form-data">
        <div class="modal-header">
          <h4 class="modal-title">New Post</h4>
          <button type="button" class="close" onclick="document.getElementById('postModal').style.display='none'">&times;</button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="group_id" value="<?= $group_id; ?>">
          <input type="hidden" name="user_id" value="<?= $user_id; ?>">
          <textarea name="text" placeholder="Write something..." class="form-control rounded-input" rows="4"></textarea><br>
          <label for="mediaUpload" class="btn btn-default">
            <i class="fa fa-upload"></i> Upload
          </label>
          <input type="file" id="mediaUpload" name="media" accept="image/*,video/*" style="display:none;">
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Post</button>
          <button type="button" class="btn btn-default" onclick="document.getElementById('postModal').style.display='none'">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- Invite User Modal -->
<div class="modal fade" id="inviteUserModal" tabindex="-1" role="dialog" aria-labelledby="inviteUserLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Invite User to Group</h4>
      </div>
      <div class="modal-body">
        <select id="inviteUserSelect" class="form-control rounded-input">
          <option value="">-- Select User --</option>
        </select>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="sendInviteBtn">Send Invite</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>

<!-- Share Modal -->
<div id="shareModal" class="modal" style="display:none;">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Share this Group</h4>
        <button type="button" class="close" onclick="document.getElementById('shareModal').style.display='none'">&times;</button>
      </div>
      <div class="modal-body">
        <input type="text" value="<?= 'https://app.scholrs.com/scholrs/app/view/view_group.php?id=' . $group_id ?>" class="form-control rounded-input" onclick="this.select()" readonly>
        <br>
        <?php $url = "https://app.scholrs.com/scholrs/app/view/view_group.php?id=" . $group_id; ?>
        <div class="text-center">
        <!-- Make sure Font Awesome 4 is included -->
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<!-- Social Share Buttons -->
<a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($url) ?>" target="_blank" class="btn btn-default">
  <i class="fa fa-facebook fa-2x text-primary"></i>
</a>
<a href="#" onclick="shareToTikTok(event)" class="btn btn-default" style="padding: 6px 12px;">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="28" height="28" style="vertical-align: middle;">
    <path fill="#000000" d="M448,209.9a210.13,210.13,0,0,1-122.06-39.12V312.58a199.42,199.42,0,1,1-169.77-197.2v92.36A104.41,104.41,0,1,0,230.63,308V0h95.68a114.12,114.12,0,0,0,1.88,21.17,114.23,114.23,0,0,0,50,74.56A114.14,114.14,0,0,0,448,116.12Z"/>
  </svg>
</a>
<a href="https://twitter.com/intent/tweet?url=<?= urlencode($url) ?>" target="_blank" class="btn btn-default" title="Share on X">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 122" width="24" height="24" style="vertical-align:middle;">
    <path fill="currentColor" d="M90.6,0H113L73.3,51.7L120,122H83.1L54.1,81.4L20.9,122H-2.3l43.2-55.2L0,0H38.1L64.1,36.8L90.6,0z M84.2,110h10.4 L35.7,11.3H24.4L84.2,110z"/>
  </svg>
</a>

<a href="https://www.instagram.com/SCHOLR" target="_blank" class="btn btn-default">
  <i class="fa fa-instagram fa-2x text-danger"></i>
</a>



<a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($url) ?>" target="_blank" class="btn btn-default">
  <i class="fa fa-linkedin fa-2x text-primary"></i>
</a>

<a href="https://api.whatsapp.com/send?text=Join%20this%20group:%20<?= urlencode($url) ?>" target="_blank" class="btn btn-default">
  <i class="fa fa-whatsapp fa-2x text-success"></i>
</a>

        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-default" onclick="document.getElementById('shareModal').style.display='none'">Close</button>
      </div>
    </div>
  </div>
</div>
<!-- Invite Response Modal -->
<div id="inviteResponseModal" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content" style="border-radius: 5px;">
      <div class="modal-header" style="background-color: #337ab7; color: white;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span>&times;</span></button>
        <h4 class="modal-title"><strong>Invitation Status</strong></h4>
      </div>
      <div class="modal-body">
        <p id="inviteModalMessage" style="font-size: 14px;"></p>
      </div>
    </div>
  </div>
</div>

<script>
function openShareModal() {
  document.getElementById('shareModal').style.display = 'block';
}

  const currentUserId = <?= $user_id ?>;



/*function loadComments(postId) {
  const box = document.getElementById('comments-' + postId);
  if (box.innerHTML.trim() !== '') {
    box.innerHTML = '';
    return;
  }

  fetch(`../model/get_comments.php?post_id=${postId}`)
    .then(res => res.text())
    .then(html => box.innerHTML = html);
}*/

function loadComments(postId) {
  const box = document.getElementById('comments-' + postId);

  if (box.innerHTML.trim() !== '') {
    box.innerHTML = ''; // Toggle off
    return;
  }

  fetch(`../model/get_comments.php?post_id=${postId}`)
    .then(res => res.text())
    .then(html => {
    //  console.log("Loaded comments HTML:", html); // DEBUG
      box.innerHTML = html;
    })
    .catch(err => console.error("Error loading comments:", err));
}


function submitComment(postId) {
  const input = document.getElementById('comment-input-' + postId);
  const comment = input.value.trim();
 const UserId = <?= $user_id ?>;
  if (comment === "") {
    alert("Comment cannot be empty.");
    return;
  }

  fetch('../model/add_comment.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: `post_id=${postId}&user_id=${UserId}&comment=${encodeURIComponent(comment)}`
  })
  .then(res => res.text())
  .then(response => {
    if (response === 'success') {
      loadComments(postId); // reload all comments including new one
    } else {
      alert("Failed to post comment.");
    }
  });
}

function inviteToGroup(groupId) {
  const User = <?= $user_id ?>;

  // Load all users into dropdown
  fetch('../model/get_all_users.php')
    .then(res => res.json())
    .then(users => {
      const select = document.getElementById('inviteUserSelect');
      select.innerHTML = '<option value="">-- Select User --</option>';

      users.forEach(u => {
        const opt = document.createElement('option');
        opt.value = u.email; // email is the value

        // Show image + name in the dropdown label
        opt.textContent = u.name; // fallback text
        opt.setAttribute('data-img', u.image || 'uploads/empty_profile_picture.webp'); // store image path

        select.appendChild(opt);
      });

      // Turn <select> into a custom dropdown with images
      styleSelectWithImages(select);

      // Initialize Select2 with correct parent


      // Show modal
      $('#inviteUserModal').modal('show');

      // Send invite on button click
      document.getElementById('sendInviteBtn').onclick = function () {
        const invitedEmail = select.value;
        if (!invitedEmail) return;

        fetch('../model/invite_user.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: `group_id=${groupId}&user_id=${User}&invited_user=${encodeURIComponent(invitedEmail)}`
        })
          .then(res => res.text())
          .then(resp => {
            document.getElementById('inviteModalMessage').innerHTML = `<strong>${resp}</strong>`;
            $('#inviteResponseModal').modal('show');
            setTimeout(() => $('#inviteResponseModal').modal('hide'), 3000);
          });

        $('#inviteUserModal').modal('hide');
      };
    });
}

// Helper function to style select with images
// Helper function to style select with images and set width
function styleSelectWithImages(select) {
  // Check if jQuery + Select2 is available
  if (typeof $ === 'function' && $.fn.select2) {
    $(select).select2({
      templateResult: formatUserOption,
      templateSelection: formatUserOption,
       dropdownParent: $('#inviteUserModal'), // 🔑 keep dropdown inside modal
      width: '100%' // makes it fill the container width
    });
  }
}


// Template for showing user image + name in Select2
function formatUserOption(option) {
  if (!option.id) return option.text; // for placeholder
  const imgSrc = $(option.element).data('img');
  return $(`
    <span style="display: flex; align-items: center;">
      <img src="../${imgSrc}" style="width: 28px; height: 28px; border-radius: 50%; object-fit: cover; margin-right: 8px;">
      ${option.text}
    </span>
  `);
}




document.getElementById('mediaUpload').addEventListener('change', function() {
  const file = this.files[0];
  if (file) {
    const hint = file.type.startsWith('video') ? "Video Selected" : "Image Selected";
    document.getElementById('fileHint').textContent = hint;
  }
});

document.getElementById('postForm').addEventListener('submit', function(e) {
  e.preventDefault();

  const formData = new FormData(this);

  fetch('../model/submit_post.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.json())
  .then(response => {
    if (response.status === 'success') {
      document.getElementById('postModal').style.display = 'none';
      // Refresh posts (can be refined further)
      location.reload();
    } else {
      alert(response.message || 'Post failed');
    }
  });
});


  document.querySelectorAll('.join-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
      const groupId = btn.getAttribute('data-group-id');
      const res = await fetch('../model/toggle_membership.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ user_id: currentUserId, group_id: groupId })
      });

      const result = await res.json();
      if (result.success) {
        btn.innerText = 'Joined';
        btn.classList.remove('btn-success');
        btn.classList.add('btn-default');
        btn.disabled = true;
      } else {
        alert('Error joining group');
      }
    });
  });

  function startLiveCommentCount(postId) {
  setInterval(() => {
    updateCommentCount(postId);
  }, 5000); // every 5 seconds
}

/*function toggleReplyBox(commentId) {
  const box = document.getElementById('reply-box-' + commentId);
  box.style.display = box.style.display === 'none' ? 'block' : 'none';
}*/

function submitReply(postId, parentId) {
  const input = document.getElementById('reply-input-' + parentId);
  const reply = input.value.trim();
    const User = <?= $user_id ?>;
  if (reply === '') {
    alert("Reply cannot be empty.");
    return;
  }

  fetch('../model/add_comment.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: `post_id=${postId}&user_id=${User}&comment=${encodeURIComponent(reply)}&parent_id=${parentId}`
  })
  .then(res => res.text())
  .then(response => {
    if (response === 'success') {
      loadComments(postId); // reload full comment thread
    } else {
      alert("Failed to post reply.");
    }
  });
}

function toggleReplyBox(commentId) {
  const allReplyBoxes = document.querySelectorAll('[id^="reply-box-"]');
  const replyBox = document.getElementById('reply-box-' + commentId);
  const mainBox = document.querySelector('.comment-box-wrapper');

  // Close all other reply boxes
  allReplyBoxes.forEach(box => {
    if (box.id !== 'reply-box-' + commentId) box.style.display = 'none';
  });

  // Toggle current reply box and main comment box
  if (replyBox.style.display === 'none' || replyBox.style.display === '') {
    replyBox.style.display = 'block';
    if (mainBox) mainBox.style.display = 'none';
  } else {
    replyBox.style.display = 'none';
    if (mainBox) mainBox.style.display = 'block';
  }
}
/*function likeGroup(groupId) {
    fetch('../model/like_group.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'group_id=' + groupId
    })
    .then(res => res.text())
    .then(data => {
      document.getElementById('like-count').innerText = data;
    });
  }
function likePost(postId) {
  fetch('../model/like_post.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'post_id=' + postId
  })
  .then(res => res.text())
  .then(data => {
    document.getElementById('post-like-count-' + postId).innerText = data;
  });
}*/
/*function likeGroup(groupId) {
  const btn = $('#like-group-btn');
  const icon = btn.find('i');
  const text = $('#like-group-text');
  const count = $('#like-group-count');
  const spinner = $('#group-like-spinner');

  spinner.removeClass('d-none');

  $.ajax({
    url: '../model/like_group.php',
    type: 'POST',
    data: { group_id: groupId , user_id: UserId},
    success: function(newCount) {
      count.text(newCount);

      if (btn.hasClass('liked')) {
        icon.removeClass('fa-thumbs-up').addClass('fa-thumbs-up');
        text.text('Like');
        btn.removeClass('liked btn-danger').addClass('btn-info');
      } else {
        icon.removeClass('fa-thumbs-up').addClass('fa-thumbs-up');
        text.text('Unlike');
        btn.addClass('liked btn-danger').removeClass('btn-info');
      }
    },
    complete: function() {
      spinner.addClass('d-none');
    }
  });
}

function likePost(postId, el) {
  const btn = $(el);
  const icon = btn.find('i');
  const text = btn.find('.like-post-text');
  const count = btn.find('.like-post-count');
  const spinner = btn.find('.spinner-border');

  spinner.removeClass('d-none');

  $.ajax({
    url: '../model/like_post.php',
    type: 'POST',
    data: { post_id: postId, user_id: UserId },
    success: function(newCount) {
      count.text(newCount);

      if (btn.hasClass('liked')) {
        icon.removeClass('fa-heartbeat').addClass('fa-heart');
        text.text('Like');
        btn.removeClass('liked btn-danger').addClass('btn-default');
      } else {
        icon.removeClass('fa-heart').addClass('fa-heartbeat');
        text.text('Unlike');
        btn.addClass('liked btn-danger').removeClass('btn-default');
      }
    },
    complete: function() {
      spinner.addClass('d-none');
    }
  });
}*/
function likeGroup(groupId) {
  const $btn = $('#like-group-btn');
  const $icon = $btn.find('i');
  const $count = $('#like-group-count');
  const $spinner = $('#group-like-spinner');
const UserId = <?= $user_id ?>;
  $spinner.removeClass('d-none');

  $.ajax({
    url: '../model/like_group.php',
    type: 'POST',
    data: {  group_id: groupId , user_id: UserId},
    success: function(newCount) {
      $count.text(newCount);

      if ($btn.hasClass('liked')) {
        $icon.removeClass('fa-thumbs-up').addClass('fa-thumbs-up');
        $btn.removeClass('liked');
      } else {
        $icon.removeClass('fa-thumbs-up').addClass('fa-thumbs-up');
        $btn.addClass('liked');
      }
    },
    complete: function() {
      $spinner.addClass('d-none');
    }
  });
}

function likePost(postId, el) {
  const $el = $(el);
  const $icon = $el.find('i');
  const $count = $el.find('.like-post-count');
  const $spinner = $el.find('.spinner-border');
const UserId = <?= $user_id ?>;
  $spinner.removeClass('d-none');

  $.ajax({
    url: '../model/like_post.php',
    type: 'POST',
    data: { post_id: postId, user_id: UserId },
    success: function(newCount) {
      $count.text(newCount);

      if ($el.hasClass('liked')) {
        $icon.removeClass('fa-thumbs-up').addClass('fa-thumbs-up');
        $el.removeClass('liked');
      } else {
        $icon.removeClass('fa-thumbs-up').addClass('fa-thumbs-up');
        $el.addClass('liked');
      }
    },
    complete: function() {
      $spinner.addClass('d-none');
    }
  });
}
function triggerOwnerImageUpload() {
  document.getElementById('owner-image-input').click();
}

document.getElementById('owner-image-input').addEventListener('change', function () {
  const file = this.files[0];
  if (!file) return;

  const formData = new FormData();
  formData.append('owner_image', file);
  formData.append('group_id', <?= $group_id ?>);

  // Optional: add a loading indicator if you want

  fetch('../model/upload_owner_image.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      // Update the image preview
      const container = document.getElementById('owner-image-container');
      container.innerHTML = `
        <img id="owner-image" src="../${data.imagePath}" class="img-circle"
             style="width: 100px; height: 100px; border: 4px solid white; object-fit: cover; cursor: pointer;"
             onclick="triggerOwnerImageUpload()" />
      `;
    } else {
      alert(data.message || "Upload failed.");
    }
  })
  .catch(error => {
    console.error('Upload error:', error);
    alert("An error occurred while uploading.");
  });
});

function toggleLike(commentId) {
    const UserId = <?= json_encode($user_id) ?>;

    fetch('../model/toggle_like.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'comment_id=' + encodeURIComponent(commentId) + '&user_id=' + encodeURIComponent(UserId)
    })
    .then(response => response.text()) // get raw text first
    .then(text => {
        let data;
        try {
            data = JSON.parse(text); // try parsing JSON
        } catch (err) {
            console.warn('Non-JSON response received:', text);
            // Fallback: try to extract useful info from the text
            data = {};
        }

        // Update UI even if JSON parsing failed, as long as we have likeCount and liked
        if (data && typeof data.likeCount !== 'undefined') {
            const countEl = document.getElementById('like-count-' + commentId);
            if (countEl) countEl.textContent = data.likeCount;
        }

        if (data && typeof data.liked !== 'undefined') {
            const btn = document.querySelector('.like-btn[data-comment-id="' + commentId + '"]');
            if (btn) btn.classList.toggle('liked', data.liked);
        }
    })
    .catch(error => {
        console.error('Error liking comment:', error);
        // Optional: fallback if fetch completely fails
    });
}






document.getElementById('editGroupForm').addEventListener('submit', function(e) {
  e.preventDefault();

  const formData = new FormData(this);

  fetch('../model/update_community_group.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      alert('Group updated successfully!');
      location.reload();
    } else {
      alert(data.message || 'Failed to update group.');
    }
  });
});

document.addEventListener("DOMContentLoaded", function() {
  document.querySelectorAll(".toggle-access").forEach(function(el) {
    el.addEventListener("click", function() {
      let groupId = this.dataset.groupId;
      let currentAccess = this.dataset.access;
      let newAccess = currentAccess === "Public" ? "Private" : "Public";

      fetch("../model/update_group_access.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `group_id=${groupId}&access=${newAccess}`
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Update label appearance
          this.dataset.access = newAccess;
          if (newAccess === "Public") {
            this.className = "label label-success toggle-access";
            this.innerHTML = '<i class="fa fa-unlock"></i> Public';
          } else {
            this.className = "label label-warning toggle-access";
            this.innerHTML = '<i class="fa fa-lock"></i> Private';
          }
        } else {
          alert("Failed to update access");
        }
      })
      .catch(err => console.error(err));
    });
  });
});

document.getElementById('deleteGroupBtn')?.addEventListener('click', function() {
  if (!confirm('Are you sure you want to delete this group? This cannot be undone.')) return;

  fetch('../model/delete_community_group.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `group_id=<?= $group_id ?>`
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      alert('Group deleted successfully.');
      window.location.href = 'groups.php'; // Redirect to main community page
    } else {
      alert(data.message || 'Failed to delete group.');
    }
  });
});/*
document.querySelectorAll('.removeMemberBtn').forEach(btn => {
  btn.addEventListener('click', function() {
    const userId = this.dataset.userId;
    if (!confirm('Remove this member?')) return;

    fetch('../model/remove_group_member.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `group_id=&user_id=${userId}`
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert(data.message || 'Failed to remove member.');
      }
    });
  });
});*/
document.getElementById('openMembersBtn')?.addEventListener('click', function() {
  const groupId = this.dataset.groupId;
  const membersList = document.getElementById('membersList');
  membersList.innerHTML = '<div class="text-center">Loading...</div>';

  fetch('../model/get_group_members.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `group_id=${groupId}`
  })
  .then(res => res.text())
  .then(html => {
    membersList.innerHTML = html;
    $('#membersModal').modal('show');

    membersList.querySelectorAll('.removeMemberBtn').forEach(btn => {
      btn.addEventListener('click', function() {
        const userId = this.dataset.userId;
        if (!confirm('Remove this member?')) return;

        fetch('../model/remove_group_member.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: `group_id=${groupId}&user_id=${userId}`
        })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            this.closest('.member-item').remove();
          } else {
            alert(data.message || 'Failed to remove member.');
          }
        });
      });
    });
  });
});
async function shareToTikTok(e){
    e.preventDefault();
    const shareData = {
      title: document.title || 'Check this out',
      text: 'Join this page:',
      url: '<?= htmlspecialchars($url, ENT_QUOTES) ?>'
    };
    if (navigator.share) {
      try { await navigator.share(shareData); } 
      catch (err) { /* user cancelled; do nothing */ }
    } else {
      // Fallback: copy link
      navigator.clipboard?.writeText(shareData.url);
      alert('Link copied. Open TikTok and paste to share.');
    }
  }
</script>
</div><!-- /.content-wrapper -->
<?php include_once('footer.php');?>
<?php
include_once('../controller/config.php');
session_start();

$post_id = $_GET['post_id'];
$user_id = $_SESSION['index_number'];

// Fetch all comments with base user data
$comments = runQuery("
    SELECT gc.*, u.type AS user_type, u.index_number 
    FROM group_comments gc 
    JOIN user u ON gc.user_id = u.id 
    WHERE gc.post_id = $post_id 
    ORDER BY gc.created_at ASC
");

// Fetch full details (name + image) based on type
foreach ($comments as &$comment) {
    $table = $comment['user_type']; // e.g., 'student', 'teacher'
    $index_number = $comment['index_number'];

    // Make sure the table exists & fetch details
    $details = runQuery("SELECT full_name, image_name FROM `$table` WHERE index_number = '$index_number' LIMIT 1");
    if ($details && count($details) > 0) {
        $comment['full_name'] = $details[0]['full_name'];
        $comment['image_name'] = !empty($details[0]['image_name']) ? $details[0]['image_name'] : 'uploads/empty_profile_picture.webp';
    } else {
        $comment['full_name'] = 'Unknown User';
        $comment['image_name'] = 'uploads/empty_profile_picture.webp';
    }
}
unset($comment); // prevent lingering reference issues

// Group comments by parent_id (normalize null to 0)
$grouped = [];
foreach ($comments as $comment) {
    $parentKey = $comment['parent_id'] ?? 0;
    $grouped[$parentKey][] = $comment;
}

// Recursive function to render nested comments
function renderComments($parentId = 0, $level = 0) {
    global $grouped, $user_id; // use current logged-in user
    if (!isset($grouped[$parentId])) return;

    foreach ($grouped[$parentId] as $c) {
        $date = date("d M Y", strtotime($c['created_at']));
        $time = date("H:i", strtotime($c['created_at']));
        $margin = $level * 30;
        $imgPath = "../" . htmlspecialchars($c['image_name']); // adjust path if needed

        // Like count
        $likeCountResult = runQuery("SELECT COUNT(*) AS total FROM comment_likes WHERE comment_id = {$c['id']}");
        $likeCount = $likeCountResult[0]['total'] ?? 0;

        // Check if user liked
        $likedResult = runQuery("SELECT 1 FROM comment_likes WHERE comment_id = {$c['id']} AND user_id = '{$user_id}'");
        $liked = !empty($likedResult);
        $likeClass = $liked ? 'liked' : '';

        echo '
<div style="display: flex; align-items: flex-start; margin-left: ' . $margin . 'px; margin-bottom: 10px;">
    <img src="' . $imgPath . '" 
         alt="User Image" 
         style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 10px;">

    <div style="background: lightblue; border-radius: 10px; padding: 10px; flex: 1;">
        <a href="#" style="color: #007BFF; font-weight: bold; text-decoration: none;">' . htmlspecialchars($c['full_name']) . '</a>
        <p style="margin: 5px 0;">' . nl2br(htmlspecialchars($c['comment'])) . '</p>
        <small style="color: #333;">' . $date . ' — ' . $time . '</small>
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 5px;">
            <div>
               <a href="javascript:void(0);" 
                   onclick="toggleLike(' . $c['id'] . ')" 
                   class="like-btn ' . $likeClass . '" 
                   data-comment-id="' . $c['id'] . '" 
                   id="like-btn-' . $c['id'] . '">
                   👍 Like
                </a>
                <span id="like-count-' . $c['id'] . '" style="margin-left: 5px;">' . $likeCount . '</span>
            </div>
            <a href="javascript:void(0);" onclick="toggleReplyBox(' . $c['id'] . ')" style="font-size: 15px;"><strong>Reply</strong></a>
        </div>
    </div>
</div>

<div id="reply-box-' . $c['id'] . '" style="display: none; margin-left: ' . ($margin + 50) . 'px; margin-top: 5px;">
    <div style="background: white; border-radius: 5px; padding: 8px; position: relative; border: 1px solid #ccc;">
        <textarea 
            id="reply-input-' . $c['id'] . '" 
            class="comment-textarea" 
            rows="2" 
            style="width: 100%; padding-right: 80px; border: none; border-radius: 5px; resize: none;"
            placeholder="Write a reply..."></textarea>
        <button 
            onclick="submitReply(' . $c['post_id'] . ', ' . $c['id'] . ')" 
            class="btn btn-primary btn-sm" 
            style="position: absolute; bottom: 10px; right: 10px;">
            <i class="ion-paper-airplane"></i> Reply
        </button>
    </div>
</div>
';

        renderComments($c['id'], $level + 1);
    }
}

// Render comments
renderComments(0);
?>

<!-- Main Comment input -->
<div style="margin-top:10px;">
  <div class="comment-box-wrapper" style="background: white; padding: 8px; border-radius: 5px; border: 1px solid #ccc; position: relative;">
    <textarea 
      id="comment-input-<?= $_GET['post_id']; ?>" 
      class="comment-textarea" 
      rows="2" 
      style="width: 100%; padding-right: 80px; border: none; border-radius: 5px; resize: none;"
      placeholder="Write a comment..."></textarea>
    <button 
      onclick="submitComment(<?= $_GET['post_id']; ?>)" 
      class="btn btn-primary btn-sm" 
      style="position: absolute; bottom: 10px; right: 10px;">
      <i class="ion-paper-airplane"></i> Comment
    </button>
  </div>
</div>

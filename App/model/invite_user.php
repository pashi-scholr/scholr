<?php
include_once('../controller/config.php');

$group_id = $_POST['group_id'];
$invited_user = $_POST['invited_user'];
$invited_by = $_POST['user_id'];

// Check if the invited user exists
$invitedUserRow = selectOne('user', ['email' => $invited_user]);
if (!$invitedUserRow) {
    echo "User not found";
    exit;
}

// Check if the inviter exists
$inviterRow = selectOne('user', ['id' => $invited_by]);
$index_number=$inviterRow['index_number'];
$table=$inviterRow['type'];
//$inviterName = $inviterRow ? $inviterRow['email'] : "Someone";
    // Make sure the table exists & fetch details
    $details = runQuery("SELECT full_name, image_name FROM `$table` WHERE index_number = '$index_number' LIMIT 1");
    if ($details && count($details) > 0) {
        $comment['full_name'] = $details[0]['full_name'];
        $comment['image_name'] = !empty($details[0]['image_name']) ? $details[0]['image_name'] : 'uploads/empty_profile_picture.webp';
    } else {
        $comment['full_name'] = 'Unknown User';
        $comment['image_name'] = 'uploads/empty_profile_picture.webp';
    }
$inviterName=$comment['full_name'];
// Get group details
$groupRow = selectOne('community_group', ['id' => $group_id]); // Assuming table is 'groups'
$groupName = $groupRow ? $groupRow['name'] : "Unknown Group";

// Check if the invite already exists
$exists = selectOne('group_invites', [
    'group_id' => $group_id,
    'invited_user_id' => $invitedUserRow['id']
]);
if ($exists) {
    echo "Already invited";
    exit;
}


// Create the group invite
create('group_invites', [
    'group_id' => $group_id,
    'invited_user_id' => $invitedUserRow['id'],
    'invited_by_id' => $invited_by,
    'status'=>'approved'
]);

// --- Notification Logic ---
$notification_id =$group_id; // generate unique ID
$notification_msg = "Hi, you have been invited to join the group $groupName by $inviterName.";
$notification_type = "Group Invite";
$notification_target = $invitedUserRow['index_number']; // Or 'id' if you prefer
$status = "group_invite";
$is_read = 0;

$current_year = date('Y');
$current_month = date('F');
$current_date = date('Y-m-d');

$sql = "INSERT INTO main_notifications(
    notification_id,
    notification_msg,
    notification_type,
    notification_target,
    _status,
    _isread,
    year,
    month,
    date
) VALUES (
    '$notification_id',
    '$notification_msg',
    '$notification_type',
    '$notification_target',
    '$status',
    '$is_read',
    '$current_year',
    '$current_month',
    '$current_date'
)";

$conn->query($sql);

echo "User invited!";
?>

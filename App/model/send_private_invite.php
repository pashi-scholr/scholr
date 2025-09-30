<?php
include_once('../controller/config.php');

$data = json_decode(file_get_contents('php://input'), true);
$user_id = $data['user_id'];        // person requesting to join
$group_id = $data['group_id'];      // private group

// Fetch user info
$userRow = selectOne('user', ['id' => $user_id]);
$index_number = $userRow['index_number'];
$table = $userRow['type'];
$details = runQuery("SELECT full_name, image_name FROM `$table` WHERE index_number = '$index_number' LIMIT 1");
$full_name = $details[0]['full_name'] ?? 'Unknown User';

// Fetch group info
$groupRow = selectOne('community_group', ['id' => $group_id]);
$group_name = $groupRow['name'] ?? 'Unknown Group';
$owner_id = $groupRow['owner_id']; // assuming you store owner in group table
$Owner = selectOne('user', ['id' => $owner_id]);
$owner_index=$Owner['index_number'];
// Check if already invited
$exists = selectOne('group_invites', [
    'group_id' => $group_id,
    'invited_user_id' => $user_id
]);
if ($exists) {
    echo "Already requested";
    exit;
}

// Create group invite request
create('group_invites', [
    'group_id' => $group_id,
    'invited_user_id' => $user_id,
    'invited_by_id' => $user_id, // requester themselves
    'status'=>'0'
]);

// Insert notification for the group owner
$notification_id = $group_id; // unique
$notification_msg = "$full_name has requested to join your private group $group_name.";
$notification_type = "Private Group Request";
$notification_target = $owner_index; // send to owner
$status = "group_invite";
$is_read = 0;

$current_year = date('Y');
$current_month = date('F');
$current_date = date('Y-m-d');

$sql = "INSERT INTO main_notifications(
    notification_id, notification_msg, notification_type, 
    notification_target, _status, _isread, year, month, date
) VALUES (
    '$notification_id', '$notification_msg', '$notification_type',
    '$notification_target', '$status', '$is_read', '$current_year', '$current_month', '$current_date'
)";
$conn->query($sql);

echo "Invite request sent!";
?>

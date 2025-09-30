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
$owner_id = $groupRow['owner_id']; // assuming owner_id column exists

// Fetch existing invite request
$invite = selectOne('group_invites', [
    'group_id' => $group_id,
    'invited_user_id' => $user_id
]);

if (!$invite) {
    echo "No pending request found";
    exit;
}

// Update invite status to approved
update('group_invites', ['status' => 'approved'], [
    'group_id' => $group_id,
    'invited_user_id' => $user_id
]);

// Add user to group_members
create('group_members', [
    'group_id' => $group_id,
    'user_id' => $user_id,
    'joined_at' => date('Y-m-d H:i:s')
]);

// Send notification to user that request was approved
$notification_id = $group_id;
$notification_msg = "Your request to join the group $group_name has been approved!";
$notification_type = "Group Request Approved";
$notification_target = $userRow['index_number']; // Or user_id if preferred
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

echo "Request approved and user added to group!";
?>

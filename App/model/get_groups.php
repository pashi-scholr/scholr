<?php
include_once('../controller/config.php');
session_start();

$index = $_SESSION['index_number'];
$user = selectOne('user', ['index_number' => $index]);
$user_id = $user['id'];

$sql = "
  SELECT g.*, 
         (SELECT COUNT(*) FROM group_members gm WHERE gm.group_id = g.id) AS member_count,
         (SELECT COUNT(*) FROM group_members gm WHERE gm.group_id = g.id AND gm.user_id = $user_id) AS is_member
  FROM community_group g
  -- No WHERE filter on access
  ORDER BY g.created_at DESC
";


$res = mysqli_query($conn, $sql);
$groups = [];

while ($row = mysqli_fetch_assoc($res)) {
  $groups[] = $row;
}

echo json_encode(['groups' => $groups]);

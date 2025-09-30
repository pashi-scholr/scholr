<?php
include_once('../controller/config.php');

$users = [];

$result = mysqli_query($conn, "SELECT id, email, type, index_number FROM user");
while ($row = mysqli_fetch_assoc($result)) {
    $table = $row['type']; // e.g., 'student', 'teacher', etc.
    $index_number = mysqli_real_escape_string($conn, $row['index_number']);

    // Check if the table exists to avoid errors
    $checkTable = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if (mysqli_num_rows($checkTable) === 0) {
        continue; // skip if table doesn't exist
    }

    // Fetch full name from the role-specific table
    $nameRes = mysqli_query($conn, "SELECT full_name ,image_name FROM `$table` WHERE index_number = '$index_number' LIMIT 1");
    if ($nameRes && mysqli_num_rows($nameRes) > 0) {
        $nameRow = mysqli_fetch_assoc($nameRes);
        $users[] = [
            'email' => $row['email'],
            'name'  => $nameRow['full_name'],
            'image'=> $nameRow['image_name']
        ];
    }
    // If no match, skip user automatically
}

header('Content-Type: application/json');
echo json_encode($users);

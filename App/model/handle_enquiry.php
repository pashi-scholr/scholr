<?php
include_once('../controller/config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_index = $_POST['studentIndex'];
    $educator_index = $_POST['educatorIndex'];
    $student_type = 'Student';
    $educator_type = 'Teacher';
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $date = date("Y-m-d");
    $time = date("H:i:s");
    $status = 0;

    // 1. Create or find existing conversation ID
    $sqlLast = "SELECT id FROM my_friends ORDER BY id DESC LIMIT 1";
    $resultLast = mysqli_query($conn, $sqlLast);
    $rowLast = mysqli_fetch_assoc($resultLast);
    $conversation_id = $rowLast ? $rowLast['id'] + 1 : 1;

    // 2. Add both friend records
    $sql1 = "INSERT INTO my_friends (my_index, friend_index, _status, conversation_id, my_type, friend_type)
             VALUES ('$student_index', '$educator_index', 'Friend_Request_Sent', '$conversation_id', '$student_type', '$educator_type')";

    $sql2 = "INSERT INTO my_friends (my_index, friend_index, _status, conversation_id, my_type, friend_type)
             VALUES ('$educator_index', '$student_index', 'Pending', '$conversation_id', '$educator_type', '$student_type')";

    if (mysqli_query($conn, $sql1) && mysqli_query($conn, $sql2)) {

        // 3. Confirm both sides as "Friend"
        $confirm1 = "UPDATE my_friends SET _status='Friend', _isread='1' WHERE my_index='$student_index' AND friend_index='$educator_index'";
        $confirm2 = "UPDATE my_friends SET _status='Friend', _isread='1' WHERE my_index='$educator_index' AND friend_index='$student_index'";
        
        if (mysqli_query($conn, $confirm1) && mysqli_query($conn, $confirm2)) {
            
            // 4. Send the enquiry message
            $sqlMsg = "INSERT INTO online_chat (conversation_id, user_index, msg, user_type, date, time)
                       VALUES ('$conversation_id', '$student_index', '$message', '$student_type', '$date', '$time')";

            if (mysqli_query($conn, $sqlMsg)) {
                $status = 1; // success
            } else {
                $status = 3; // message error
            }

        } else {
            $status = 2; // confirm error
        }

    } else {
        $status = 4; // friend add error
    }
//dd($status);
    echo json_encode(["status" => $status, "conversation_id" => $conversation_id]);
}
?>

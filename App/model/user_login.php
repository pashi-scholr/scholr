<?php
ob_start();
session_start();
include_once('controller/config.php');

if (isset($_POST["do"]) && $_POST["do"] == "user_login") {
//dd($_POST);
    // Sanitize input
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = trim($_POST['password']);
    $msg = 0;

    $sql = "SELECT * FROM user WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // User record found
    if ($row = $result->fetch_assoc()) {
        $user_id = $row['id'];
        $email1 = $row['email'];
        $password1 = $row['password'];
        $type = $row['type'];

        // Get billing details
        $get_billing = selectOne('billing_details', ['user_id' => $user_id]);
        $_SESSION['currency_type'] = $get_billing ? $get_billing['prefered_currency'] : "ZAR";

        if ($email === $email1 && password_verify($password, $password1)) {

            $user_id = $row['id']; // from user table
$ip_address = $_SERVER['REMOTE_ADDR'];
$user_agent = $_SERVER['HTTP_USER_AGENT'];

// Insert into audit_trail
$sql = "INSERT INTO audit_trail (user_id, ip_address, user_agent, status) 
        VALUES ('$user_id', '$ip_address', '$user_agent', 'online')";
$conn->query($sql);

$_SESSION['user_id'] = $user_id;
$_SESSION['audit_id'] = $conn->insert_id; // save audit record for logout
             
            // Shared redirect logic — execute FIRST
            if (isset($_SESSION['shared_redirect'])) {
                $allowedRedirects = [
                    'ssb' => 'all_subject1.php',
                    'vvb' => 'venue2.php',
                    'ppb' => 'public_share.php'
                ];

                $redirectData = $_SESSION['shared_redirect'];
                $redirectType = $redirectData['redirect'];
                $redirectId = (int) $redirectData['id'];
                unset($_SESSION['shared_redirect']); // cleanup
              
                if (array_key_exists($redirectType, $allowedRedirects)) {
					 
                    $safePage = $allowedRedirects[$redirectType];
					//dd($safePage);
                }
            }
              $_SESSION['id']= $user_id;          // Set session type and index
            switch ($type) {
                case "Student":
                    $sql1 = "SELECT * FROM student WHERE email = ?";
                    $stmt1 = $conn->prepare($sql1);
                    $stmt1->bind_param("s", $email);
                    $stmt1->execute();
                    $result1 = $stmt1->get_result();
                    $row1 = $result1->fetch_assoc();
                    $_SESSION["index_number"] = $row1['index_number'];
                    $_SESSION["type"] = "Student";

                    if (isset($safePage)) {
                        header("Location: view/{$safePage}?{$redirectType}_id={$redirectId}");
                    } else {
                        header("Location: view/dashboard1.php");
                    }
                    exit;

                case "Teacher":
                    $sql1 = "SELECT * FROM teacher WHERE email = ?";
                    $stmt1 = $conn->prepare($sql1);
                    $stmt1->bind_param("s", $email);
                    $stmt1->execute();
                    $result1 = $stmt1->get_result();
                    $row1 = $result1->fetch_assoc();
                    $_SESSION["index_number"] = $row1['index_number'];
                    $_SESSION["type"] = "Teacher";

                    if (isset($safePage)) {
                        header("Location: view/{$safePage}?{$redirectType}_id={$redirectId}");
                    } else {
                        header("Location: view/dashboard2.php");
                    }
                    exit;

                case "Admin":
                    $sql1 = "SELECT * FROM admin WHERE email = ?";
                    $stmt1 = $conn->prepare($sql1);
                    $stmt1->bind_param("s", $email);
                    $stmt1->execute();
                    $result1 = $stmt1->get_result();
                    $row1 = $result1->fetch_assoc();
                    $_SESSION["index_number"] = $row1['index_number'];
                    $_SESSION["type"] = "Admin";

                    header("Location: view/dashboard.php");
                    exit;

                case "Parents":
                    $sql1 = "SELECT * FROM parents WHERE email = ?";
                    $stmt1 = $conn->prepare($sql1);
                    $stmt1->bind_param("s", $email);
                    $stmt1->execute();
                    $result1 = $stmt1->get_result();
                    $row1 = $result1->fetch_assoc();
                    $_SESSION["index_number"] = $row1['index_number'];
                    $_SESSION["type"] = "Parents";

                    header("Location: view/dashboard3.php");
                    exit;

                case "Affiliator":
                    $sql1 = "SELECT * FROM affiliator WHERE email = ?";
                    $stmt1 = $conn->prepare($sql1);
                    $stmt1->bind_param("s", $email);
                    $stmt1->execute();
                    $result1 = $stmt1->get_result();
                    $row1 = $result1->fetch_assoc();
                    $_SESSION["index_number"] = $row1['index_number'];
                    $_SESSION["type"] = "Affiliator";

                    header("Location: view/dashboard4.php");
                    exit;

                case "Institution":
                    $sql1 = "SELECT * FROM institution_user WHERE email = ?";
                    $stmt1 = $conn->prepare($sql1);
                    $stmt1->bind_param("s", $email);
                    $stmt1->execute();
                    $result1 = $stmt1->get_result();
                    $row1 = $result1->fetch_assoc();
                    $_SESSION["index_number"] = $row1['index_number'];
                    $_SESSION["type"] = "Institution";

                    header("Location: view/dashboard5.php");
                    exit;

                default:
                    $msg = 4; // Unknown user type
                    break;
            }

        } else {
            $msg = 2; // Invalid credentials
        }

    } else {
        $msg = 1; // Email not found
    }

    // Error redirect
    header("Location: view/login.php?do=login_error&msg=$msg");
    exit;
}
?>

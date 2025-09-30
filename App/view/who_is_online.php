<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    header('location:../index.php');
    exit;
}
?>
<?php
$pageTitle = 'Activity_Log';
include_once('../controller/config.php');
include_once('head.php'); 
$get_user = selectOne('user',['index_number'=>$_SESSION['index_number']]);

if($get_user['type']=="Admin"){
    include_once('header_admin.php'); 
    include_once('sidebar.php'); 
}
?>
<?php include_once('alert.php'); ?>

<style>
body { 
    overflow-y: scroll;
}
.content-wrapper {
    padding: 20px;
}
.card {
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    margin-top: 20px;
}
.card-header {
    background-color: #1c4463;
    color: white;
    border-radius: 12px 12px 0 0;
    padding: 12px 20px;
}
.card-body {
    padding: 20px;
}
.table th {
    background-color: #f5f5f5;
}
</style>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Activity Log</h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Activity Log</li>
        </ol>
    </section>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fa fa-users"></i> Currently Online Users</h3>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Email</th>
                        <th>Login Time</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody id="online-users">
                    <?php
                    $sql = "SELECT a.user_id, u.email, a.login_time, a.ip_address 
                            FROM audit_trail a
                            JOIN user u ON u.id = a.user_id
                            WHERE a.status='online'";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['email']}</td>
                                    <td>{$row['login_time']}</td>
                                    <td>{$row['ip_address']}</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3' class='text-center text-muted'>No users online</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
/*function loadOnlineUsers() {
    fetch("who_is_online.php")
        .then(res => res.text())
        .then(data => {
            document.getElementById("online-users").innerHTML = data;
        });
}
setInterval(loadOnlineUsers, 30000);
//loadOnlineUsers();
</script>

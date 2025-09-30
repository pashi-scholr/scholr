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
?>
<style>

body { 
	overflow-y:scroll;
}
.msk-scroll{
	overflow-y:scroll;
}
.form-control-feedback {
   pointer-events: auto;
}

.set-width-tooltip + .tooltip > .tooltip-inner { 
     min-width:180px;
}
.modal-content1 {
   position: absolute;
   left: 25%; 
}
.msg-time {
    display: block;
    font-size: 11px;
    color: #fff;
    margin-top: 4px;
    text-align: right;
}

@media only screen and (max-width: 500px) {
	
	.modal-content1 {
		
	 	width:100%;
	  	position: static;
		
	}

}

.msk-fade {  
      
    -webkit-animation-name: animatetop;
    -webkit-animation-duration: 0.4s;
    animation-name: animatetop;
    animation-duration: 0.4s

}


/* Add Animation */
@-webkit-keyframes animatetop {
    from {top:-300px; opacity:0} 
    to {top:0; opacity:1}
}

@keyframes animatetop {
    from {top:-300px; opacity:0}
    to {top:0; opacity:1}
}
 

  h1 {
    margin-bottom: 20px;
  }

  /* Container for groups */
  .groups-container {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
  }

  /* Each group card */
  .group-card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgb(0 0 0 / 0.1);
    width: 235px;
    display: flex;
    flex-direction: column;
  }

  .group-image {
    width: 100%;
    height: 120px;
    object-fit: cover;
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
  }

  .group-info {
    padding: 10px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .group-name {
    font-weight: 500;
    font-size: 1.1em;
    margin: 0 0 5px;
  }

  .group-description {
    font-size: 0.9em;
    color: #555;
    flex-grow: 1;
    margin-bottom: 5px;
  }

  .group-meta {
    font-size: 0.85em;
    color: #777;
    margin-bottom: 5px;
  }

  .btn-join {
    background-color: #36a420 !important;
    color: white;
    border: none;
    padding: 5px;
    border-radius: 1px;
    cursor: pointer;
    font-weight: 300;
    transition: background-color 0.2s ease;
  }

  .btn-join:hover {
    background-color: #1c4463;
  }

  .btn-leave {
    background-color: #ddd;
    color: #333;
  }


  /* Create Group button */
  #createGroupBtn {
    margin-bottom: 25px;
    background-color: #1c4463;
    color: white;
    border: none;
    padding: 12px 20px;
    font-weight: 700;
    font-size: 1em;
    border-radius: 50px;
    cursor: pointer;
    transition: background-color 0.2s ease;
  }

  #createGroupBtn:hover {
    background-color: hotpink;
  }

  .btn-sm {
  padding: 0.1rem 0.1rem; /* default Bootstrap is 0.25rem 0.5rem */
  font-size: 0.75rem;     /* optional: adjust text size */
  line-height: 1;         /* optional: reduce height */
}

  /* Modal Styles 
  .modal {
    display: none; 
    position: fixed; 
    z-index: 999; 
    left: 0; top: 0; 
    width: 100%; height: 100%; 
    overflow: auto; 
    background-color: rgb(0,0,0,0.4);
  }

  .modal-content {
    background-color: #fff;
    margin: 100px auto;
    padding: 20px;
    border-radius: 8px;
    width: 400px;
    box-shadow: 0 2px 10px rgb(0 0 0 / 0.2);
  }

  .modal-header {
    font-size: 1.3em;
    margin-bottom: 15px;
    font-weight: 700;
  }

  .modal-field {
    margin-bottom: 12px;
  }

  .modal-field label {
    display: block;
    font-weight: 600;
    margin-bottom: 4px;
  }

  .modal-field input[type="text"], .modal-field textarea {
    width: 100%;
    padding: 8px;
    font-size: 1em;
    border-radius: 4px;
    border: 1px solid #ccc;
    resize: vertical;
  }

  .modal-actions {
    text-align: right;
    margin-top: 15px;
  }
*/
  #chatModalBody {
    max-height: 80vh;
    overflow-y: auto;
}
.msg-p1{
	
	max-width:250px !important;
	word-break: break-all;
	float:right;
	text-align:left;
	font-size:11px;  
	font-weight:700;
	
	background-color:#5bc0de;
	color:white;
	border-radius:15px;
	padding:7px;
	font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
}

.msg-p2{
	
	max-width:250px !important;
	word-break: break-all;
	float:left;
	text-align:left;
	font-size:11px;  
	font-weight:600;
	
	background-color:#dbdada;
	color:black;
	border-radius:15px;
	padding:7px;
	font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
}


.msk-fade {  
      
    -webkit-animation-name: animatetop;
    -webkit-animation-duration: 0.4s;
    animation-name: animatetop;
    animation-duration: 0.4s

}

.friend-image{
	float: left;
	width: 80px;
	height: 80px;
	
	
	text-align: center;
	
}

/* Hide scrollbar but keep scroll functionality */
/* Hide scrollbar but keep scroll functionality 
#chatModal .modal-dialog {
    overflow: hidden;
}*/
#conversation-panel-body {
   /* height: 60vh;*/
    overflow-y: auto;
    -ms-overflow-style: none;  /* IE/Edge */
    scrollbar-width: none;     /* Firefox */
}
/*
#conversation-panel-body::-webkit-scrollbar {
    display: none;             /* Chrome, Safari */
/*}
*/

  .btn {
    padding: 8px 16px;
    border-radius: 1px;
    border: none;
    cursor: pointer;
    font-weight: 600;
  }

  .btn-cancel {
    background-color: #eee;
    color: #555;
    margin-right: 10px;
  }

  .btn-submit {
    background-color: #36a420;
    color: white;
  }

  .btn-submit:hover {
    background-color: #36a420;
  }
  /*.group-invite-sidebar {
  position: absolute;
  top: 100px;
  right: 20px;
  width: 250px;
  background: #fff;
  border: 1px solid #ccc;
  padding: 0;
  border-radius: 5px;
}

@media (max-width: 991px) {
  .group-invite-sidebar {
    position: static;
    width: 100%;
    margin-top: 20px;
  }
}*/

</style>
<style>
/* Flex wrapper */
/* Flex wrapper for all nav items */
.nav-icons {
  display: flex;
  flex-wrap: wrap;
  gap: 0px; /* space between each item container */
  margin: 0;
  padding-left: 20px;
}

/* Each category item container: fixed width so icons align */
.category-component-item {
  display: inline-flex;       /* icon + text inline together */
  align-items: center;        /* vertical alignment */
  text-decoration: none;
  color: #1c4463;
  font-size: 1rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.3s ease;

  width: 140px;               /* fixed width for alignment */
  justify-content: flex-start; /* keep icon + text together */
}

/* Icon + text container */
.category-component-item .icon-box {
  display: flex;
  justify-content: center;
  align-items: center;
  width: 60px;
  height: 60px;
  border-radius: 25px;
  margin-right: 7px; /* text stays close to icon */
  margin-bottom: 10px;
  transition: transform 0.3s ease;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
}

/* Span text inside item */
.category-component-item span {
  font-size: 1.2rem;
  white-space: nowrap;
}
/* SVG inside */
.icon-img {
  width: 30px;
  height: 30px;
}
/* Icon hover effect */
.category-component-item:hover .icon-box {
  transform: scale(1.15);
}

/* Icon colors 
.bg-color-1 .icon-box { background: grey; }
.bg-color-2 .icon-box { background: yellow; }
.bg-color-3 .icon-box { background: #00BFFF; }
.bg-color-4 .icon-box { background: hotpink; }
.bg-color-5 .icon-box { background: #FF4500; }
.bg-color-6 .icon-box { background: #8A2BE2; }
.bg-color-7 .icon-box { background: #FF8C00; }
.bg-color-8 .icon-box { background: #20B2AA; }
.bg-color-9 .icon-box { background: #DC143C; }
.bg-color-10 .icon-box { background: #4682B4; }
.bg-color-11 .icon-box { background:rgb(178, 180, 70); }
*/

.bg-color-1 .icon-box { background: white; }
.bg-color-2 .icon-box { background: white; }
.bg-color-3 .icon-box { background: white; }
.bg-color-4 .icon-box { background: white; }
.bg-color-5 .icon-box { background: white; }
.bg-color-6 .icon-box { background: white; }
.bg-color-7 .icon-box { background: white; }
.bg-color-8 .icon-box { background: white; }
.bg-color-9 .icon-box { background: white; }
.bg-color-10 .icon-box { background:  white; }

.category-component-item:hover .icon-box {
  transform: scale(1.15);
  background-color:hotpink;
  
}

/* Responsive */
@media (max-width: 768px) {
  .category-component-item {
    width: 45%; /* two per row */
    justify-content: flex-start;
  }
  .nav-icons {
    gap: 30px;
  }
}

@media (max-width: 480px) {
  .category-component-item {
    width: 100%; /* full width on small screens */
    justify-content: flex-start;
  }
}


.search-wrapper {
  position: relative;
}

.search-wrapper .form-control {
  padding-left: 40px; /* add space for the icon */
}

.search-wrapper .search-icon {
  position: absolute;
  left: 12px;  /* space from right edge */
  top: 50%;
  transform: translateY(-50%);
  width: 20px;   /* adjust size as needed */
  height: 20px;
  pointer-events: none; /* allows clicks to pass through */
}


</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper" >
	<!-- Content Header (Page header) -->
 <section class="content-header">
  <div class="row">

    <!-- Left side: Explorer title + Search + Currency -->
    <div class="col-md-3 col-sm-12" id="step-search">
      <h3>Explorer Page</h3>

      <!-- Search filter -->
  <div class="form-group search-wrapper">
  <input type="text" class="form-control rounded-input" 
         name="inputdata" id="inputdata" onkeyup="filter()" 
         placeholder="Search By... COURSE NAME, TEACHER, PRICE...">

  <!-- search icon -->
  <img src="../assets/icons/SVG/1 - Light/Categories (Light)/01-General/search.svg" 
       class="search-icon" alt="Search">
</div>


      <!-- Currency selector -->
      <div class="form-group">
        <label><b>Prices:</b></label>
        <div class="currency-wrapper">
          <img id="currencyFlag" src="https://flagcdn.com/w40/us.png" alt="Currency Flag">
          <select id="currencySelect" class="form-control rounded-select">
            <option value="USD">USD - US Dollar</option>
            <option value="EUR">EUR - Euro</option>
            <option value="ZAR">ZAR - South African Rand</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Right side: Navigation bar -->
    <div class="col-md-9 col-sm-12" id="step-category-list">
      <div class="nav-icons">
        <!-- Standalone Navigation heading row -->
        <div class="nav-heading-row">
          <h3>Navigation Tabs</h3>
        </div>

        <!-- Category items row -->
        <div class="nav-items-row">
          <!-- 1. All -->
          <a class="category-component-item bg-color-1" href="all_explorer.php" title="All">
            <div class="icon-box">
              <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/01-General/globe-earth.svg" class="icon-img" alt="All">
            </div>
            <span>All</span>
          </a>
          <!-- 2. Educators -->
          <a class="category-component-item bg-color-9" href="all_student2.php" title="Students">
            <div class="icon-box">
              <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/26-Education/graduation-cap.svg" class="icon-img" alt="Educators">
            </div>
            <span>Students</span>
          </a>

          <!-- 2. Educators -->
          <a class="category-component-item bg-color-2" href="all_teacher5.php" title="Educators">
            <div class="icon-box">
              <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/26-Education/book-open-reader.svg" class="icon-img" alt="Educators">
            </div>
            <span>Educators</span>
          </a>

          <!-- 3. Practitioners -->
          <a class="category-component-item bg-color-3" href="all_practitioners.php" title="Practitioners">
            <div class="icon-box">
              <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/13-Medical & Health/heart-pulse.svg" class="icon-img" alt="Practitioners">
            </div>
            <span>Practitioners</span>
          </a>

          <!-- 4. Jobs -->
          <?php if($get_user['type']=='Student'){?>
            <a class="category-component-item bg-color-4" href="tenders.php" title="Jobs">
              <div class="icon-box">
                <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/02-Money & Payment/hand-holding-dollar-circle.svg" class="icon-img" alt="Jobs">
              </div>
              <span>Jobs</span>
            </a>
          <?php } elseif($get_user['type']=='Teacher'){?>
            <a class="category-component-item bg-color-4" href="explorer_jobs.php" title="Jobs">
              <div class="icon-box">
                <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/02-Money & Payment/hand-holding-dollar-circle.svg" class="icon-img" alt="Jobs">
              </div>
              <span>Jobs</span>
            </a>
          <?php }?>

          <!-- 5. Porudcts -->
          <a class="category-component-item bg-color-11" href="all_product.php" title="Products">
            <div class="icon-box">
              <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/01-General/layer-group.svg" class="icon-img" alt="Consults">
            </div>
            <span>Products</span>
          </a>

          <!-- 5. Consults -->
          <a class="category-component-item bg-color-5" href="all_consultations.php" title="Consults">
            <div class="icon-box">
              <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/01-General/edit.svg" class="icon-img" alt="Consults">
            </div>
            <span>Consults</span>
          </a>


          <!-- 7. Groups -->
          <a class="category-component-item bg-color-7" href="groups.php" title="Groups">
            <div class="icon-box">
              <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/10-Users & People/users-group.svg" class="icon-img" alt="Groups">
            </div>
            <span>Groups</span>
          </a>
<!-- 9. Profiles -->
 <!--
<div class="dropdown-hover">
  <a href="#" 
     class="category-component-item dropdown-toggle bg-color-9" 
     title="Profiles">
    <div class="icon-box">
      <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/10-Users & People/user.svg" 
           class="icon-img" alt="Profiles">
    </div>
    <span>Profiles</span>
  </a>-->

  <!-- Dropdown menu stays inside wrapper -->
  <!--<ul class="dropdown-menu" role="menu">
    <li>
      <a href="all_student2.php?friend_type=Student&my_index=<?php //echo $_SESSION['index_number'];?>&my_type=<?php echo $get_user['type'];?>">All Students</a>
    </li>
    <li>
      <a href="all_teacher5.php?friend_type=Teacher&my_index=<?php //echo $_SESSION['index_number'];?>&my_type=<?php echo $get_user['type'];?>">All Creators</a>
    </li>
  </ul>
</div>-->


          <!-- 8. Courses -->
          <a class="category-component-item bg-color-8" href="all_subject1.php" title="Courses">
            <div class="icon-box">
              <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/26-Education/books.svg" class="icon-img" alt="Courses">
            </div>
            <span>Courses</span>
          </a>

          <!-- 9. Institutions -->
          <?php if($get_user['type']!='Admin22'){?>
            <a class="category-component-item bg-color-9" href="all_institution1.php" title="Institutions">
              <div class="icon-box">
                <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/11-Buildings/bank.svg" class="icon-img" alt="Institutions">
              </div>
              <span>Institutions</span>
            </a>
          <?php }?>

          <!-- 10. Venues -->
          <a class="category-component-item bg-color-10" href="venue2.php" title="Venues">
            <div class="icon-box">
              <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/11-Buildings/building-coins.svg" class="icon-img" alt="Venues">
            </div>
            <span>Venues</span>
          </a>

            <!-- 6. Home -->
          <a class="category-component-item bg-color-1" href="dashboard2.php" title="Home">
            <div class="icon-box">
              <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/11-Buildings/home.svg" class="icon-img" alt="Home">
            </div>
            <span>Home</span>
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Breadcrumb -->
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
    <li><a href="#">Explorer</a></li>
  </ol>
</section>


	<!-- Main content -->
    <section class="content" style="margin-left:20px;">
    	<div class="row">
<!-- Right Sidebar: Invites -->

<div class="group-invite-sidebar panel panel-default">
  <div class="panel-heading">
    <strong>Pending Group Invites</strong>
  </div>
  <div class="panel-body">
    <?php
    // Fetch all relevant invites
    $invites = runQuery("
      SELECT gi.*, g.name AS group_name, g.id AS group_id, g.owner_id,
             gi.status AS invite_status,
             gi.invited_by_id
      FROM group_invites gi
      JOIN community_group g ON gi.group_id = g.id
      WHERE 
        gi.invited_user_id = $user_id 
        OR g.owner_id = $user_id
        OR gi.invited_by_id = $user_id
      ORDER BY gi.id DESC
    ");

    if (count($invites) === 0): 
    ?>
      <p class="text-muted">You have no pending invites.</p>
    <?php else: 
      foreach ($invites as $invite): 
        $group_id = $invite['group_id'];
        $isOwner = $invite['owner_id'] == $user_id;
        $isInvitedUser = $invite['invited_user_id'] == $user_id;
        $status = $invite['invite_status'];
    ?>
<div class="row" style="margin:0 0 10px 0; padding:5px 0; border-bottom:1px solid #eee;">
    <div class="col-xs-10">
        <strong class="text-primary"><?= (strlen($invite['group_name']) > 60) ? substr($invite['group_name'], 0, 60) . '...' : $invite['group_name']; ?></strong>
    </div>
    <div class="col-xs-2 text-right" style="display:flex; justify-content:flex-end; align-items:right;">
        <?php if ($isInvitedUser && !$isOwner): ?>
            <?php if ($status == "approved"): ?>
                <a class="btn btn-success btn-lg" onclick="toggleMembership(<?= $group_id ?>, this)">Join</a>
            <?php else: ?>
                <a class="btn btn-warning btn-lg">Waiting Approval</a>
            <?php endif; ?>
        <?php elseif ($isOwner && $invite['invited_by_id'] != $user_id): ?>
            <?php if ($status == "0"): ?>
                <a class="btn btn-primary btn-lg" onclick="acceptRequest(<?= $group_id ?>, <?= $invite['invited_user_id'] ?>, this)">Accept Request</a>
            <?php elseif($status=="approved"): ?>
                <span class="text-success">Request Approved</span>
            <?php endif; ?>
        <?php elseif ($invite['invited_by_id'] == $user_id && !$isOwner): ?>
            <a class="btn btn-warning btn-lg" data-user-id="<?= $invite['invited_user_id'] ?>" data-group-id="<?= $invite['group_id'] ?>">Waiting Approval</a>
        <?php endif; ?>
    </div>
</div>

    <?php endforeach; endif; ?>
  </div>
</div>



            <button id="createGroupBtn">+ Create Group</button>

<div class="groups-container" id="groupsContainer">
  <!-- Groups will be dynamically inserted here -->
</div>
<!-- Create Group Modal -->
<div class="modal fade" id="createGroupModal" tabindex="-1" role="dialog" aria-labelledby="createGroupModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="createGroupModalLabel">Create New Group</h4>
      </div>

      <!-- Modal Body -->
      <div class="modal-body">
        <form id="createGroupForm">

          <div class="form-group">
            <label for="groupName">Group Name</label>
            <input type="text" class="form-control rounded-input" id="groupName" placeholder="Enter group name">
          </div>

          <div class="form-group">
            <label for="groupDescription">Description</label>
            <textarea class="form-control rounded-input" id="groupDescription" rows="4" placeholder="Write a short description"></textarea>
          </div>
          <div class="form-group">
            <label for="groupAccess">Group Access</label>
            <select  id="groupAccess" class="form-control rounded-input">
              <option value="Public">Public</option>
              <option value="Private">Private</option>
            </select>
          </div>
          <div class="form-group">
            <label for="groupImage">Group Image</label>
            <input type="file" id="groupImage" class="form-control rounded-input" accept="image/*">
          </div>

        </form>
      </div>

      <!-- Modal Footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-default" id="cancelCreateGroup" data-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="submitCreateGroup">Create</button>
      </div>

    </div>
  </div>
</div>


  <!-- Chat Modal -->
<div class="modal fade" id="chatModal1" tabindex="-1" role="dialog" aria-labelledby="chatModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="max-width: 800px;">
    <div class="modal-content">
      <div class="modal-headers">
      </div>
      <div class="modal-body" id="chatModalBody1">
        <!-- AJAX content will be loaded here -->
      </div>
    </div>
  </div>
</div>

    	<div class="modal msk-fade" id="modalInsertMedia1" tabindex="-1" role="dialog" aria-labelledby="modalInsertMedia1" aria-hidden="true">  
  		<div class="modal-dialog ">
            <div class="container modal-content1 "><!--modal-content --> 
                <div class="row ">	
                    <div class="col-md-3">
                        <div class="panel panel-primary">
                            <div class="panel-heading">               
                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
                                <h3 class="panel-title">Choose Media file</h3>
                            </div>
                             <form role="form" action="../index.php" method="post" id="form222" enctype="multipart/form-data">
                                <div class="panel-body"> <!-- Start of modal body--> 
								<input class="form-control rounded-input" type="file" id="file-input" name="msg" />
                                <label for="file-input">
                                 </label>
                                </div><!--/.modal body-->
                                <div class="panel-footer bg-blue-active">
								<input type="hidden" name="conversation_id" id="conversation_id1" >
                                <input type="hidden" name="user_index" id="my_index11">
                               <input type="hidden" name="friend_index" id="friend_index11" v>
                                <input type="hidden" name="user_type" id="my_type11" >
                                    <button type="submit" class="btn btn-info" name="do" value="upload_community_group_media" style="width:100%;">Submit</button>
                                </div>
                            </form>       
                        </div><!--/.panel-->
                    </div><!--/.col-md-3 --> 
                </div><!--/.row-->      
            </div><!-- /.modal-content -->  		 
        </div><!-- /.modal-dialog -->   
    </div><!--/.modal-modalInsertform -->
<script>
  /* Simulate logged-in user ID
  // Initial render
  renderGroups();*/
  /****************************************************NEW CODE******************************** */
  const currentUserId = <?= $user_id; ?>;

  const groupsContainer = document.getElementById('groupsContainer');
  const createGroupModal = document.getElementById('createGroupModal');
  const createGroupBtn = document.getElementById('createGroupBtn');
  const cancelCreateGroup = document.getElementById('cancelCreateGroup');
  const submitCreateGroup = document.getElementById('submitCreateGroup');

  // Fetch all groups from server
  async function fetchGroups() {
    const res = await fetch('../model/get_groups.php');
    const data = await res.json();
    renderGroups(data.groups);
  }

  // Render group cards
function renderGroups(groups) {
  groupsContainer.innerHTML = '';
  groups.forEach(group => {
    const isMember = group.is_member == 1;
    const isPrivate = group.access === 'Private';

    const card = document.createElement('div');
    card.className = 'group-card';
    card.innerHTML = `
      <img src="../${group.image}" alt="${group.name}" class="group-image" />
      <div class="group-info">
        <h3 class="group-name">${group.name}</h3>
        <p class="group-description">${group.description}</p>
        <div class="group-meta">${group.member_count} participant${group.member_count !== 1 ? 's' : ''}</div>

        ${
          isMember
            ? `<div style="display:flex; gap:10px; margin-top:10px; background-color:#1c4463;">
                 <a href="view_group.php?id=${group.id}" class="btn btn-view">View Group</a>
               </div>`
            : `<button class="btn-join" data-id="${group.id}">
                 ${isPrivate ? 'Private 🔒' : 'Join Group'}
               </button>`
        }
      </div>
    `;

    const btn = card.querySelector('button');
    if (btn) {
      btn.addEventListener('click', () => {
        if (isMember) {
          showModal333(currentUserId, group.id, 'group', 'Affiliator');
        } else if (isPrivate) {
          // Send invite request for private group
          fetch('../model/send_private_invite.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              user_id: currentUserId,
              group_id: group.id
            })
          })
          .then(res => res.text())
          .then(msg => alert("Invite request sent successfully!"))
          .catch(err => alert("Error sending invite."));
        } else {
          toggleMembership(group.id);
        }
      });
    }

    groupsContainer.appendChild(card);
  });
}

function acceptRequest(groupId, userId, btn) {
  fetch('../model/accept_user_invite.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({ group_id: groupId, user_id: userId })
  })
  .then(res => res.text())
  .then(msg => {
    btn.innerText = "Approved";
    btn.classList.remove('btn-primary');
    btn.classList.add('btn-success');
  })
  .catch(err => alert('Error approving request.'));
}



  // Join or leave group via API
// Join or leave group via API
async function toggleMembership(groupId, buttonEl) {
  try {
    const res = await fetch('../model/toggle_membership.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ user_id: currentUserId, group_id: groupId })
    });

    const result = await res.json();

    if (result.success) {
      // Remove the invite from sidebar immediately
      const inviteRow = buttonEl.closest('.row');
      if (inviteRow) inviteRow.remove();

      // Optionally refresh groups list
      fetchGroups();

      // If no invites remain, show placeholder message
      const panelBody = document.querySelector('.group-invite-sidebar .panel-body');
      if (panelBody && panelBody.querySelectorAll('.row').length === 0) {
        panelBody.innerHTML = '<p class="text-muted">You have no pending invites.</p>';
      }

    } else {
      alert('Error updating membership.');
    }
  } catch (err) {
    console.error('Error:', err);
    alert('Error updating membership.');
  }
}

  // Show modal
createGroupBtn.addEventListener('click', () => {
  $('#createGroupModal').modal('show');
});

// Hide modal (optional if using data-dismiss)
cancelCreateGroup.addEventListener('click', () => {
  $('#createGroupModal').modal('hide');
});


  // Handle group creation
submitCreateGroup.addEventListener('click', () => {
  const name = document.getElementById('groupName').value.trim();
  const description = document.getElementById('groupDescription').value.trim();
    const access = document.getElementById('groupAccess').value.trim();
  const imageInput = document.getElementById('groupImage');
  const imageFile = imageInput.files[0];

  if (!name || !imageFile) {
    alert('Please fill all fields and select an image.');
    return;
  }

  const formData = new FormData();
  formData.append('name', name);
  formData.append('description', description);
    formData.append('access', access);
  formData.append('image', imageFile);

  fetch('../model/create_group.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    //console.log(data);
    if (data.success) {
      fetchGroups(); // Refresh list
       $('#createGroupModal').modal('hide');
      document.getElementById('groupName').value = '';
      document.getElementById('groupDescription').value = '';
      document.getElementById('groupImage').value = '';
        document.getElementById('groupAccess').value = '';
    } else {
      alert('Failed to create group.');
    }
  });
});


  // Close modal on outside click
  window.onclick = function(event) {
    if (event.target == createGroupModal) {
       $('#createGroupModal').modal('hide');
    }
  };

  // In-chat modal trigger
  /*function openGroupChatModal(groupId, groupName) {
    // Assuming `openChatModal(groupId, groupName)` exists from your chat implementation
    if (typeof openChatModal === 'function') {
      openChatModal(groupId, groupName);
    } else {
      alert('Chat modal function not available.');
    }
  }*/
function showModal333(my_index, conversation_id, friend_index, my_type) {
    $('#chatModal1').modal('show');
    msgRead1(conversation_id, friend_index, my_index, my_type);
    $('#chatModalBody1').html('<div style="text-align:center;"><i class="fa fa-spinner fa-spin fa-2x"></i> Loading...</div>');

    $.ajax({
        url: "community_group.php",
        method: "GET",
        data: {
            my_index: my_index,
            conversation_id: conversation_id,
            friend_index: friend_index,
            my_type: my_type
        },
        success: function(data){
            $('#chatModalBody1').html(data);
            // Use a short timeout to wait for DOM render, then scroll
            setTimeout(function () {
                scrollToFirstUnread1();
            }, 100); // small delay to allow DOM update
        },
        error: function(err){
            $('#chatModalBody1').html('<p class="text-danger">Failed to load chat.</p>');
        }
    });
}

function msgRead1(conversation_id,friend_index,my_index,my_type){
	
	var do1 = "confirm_msg_read";
	
	var xhttp = new XMLHttpRequest();//MSK-000127-Ajax Start  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-000129
                //console.log(xhttp.responseText);
				var myArray = eval( xhttp.responseText );
				
    		}
			
  		};	
xhttp.open("GET", "../model/confirm_community_group_msg_read.php?conversation_id=" + conversation_id + "&friend_index="+friend_index +"&my_index="+my_index+ "&do="+do1 , true);												
  		xhttp.send();//MSK-000127-Ajax End
        intervalID1 = setInterval(function(){
										
			//$('#unread_msg').load("unread_msg.php?my_index="+my_index+"&my_type="+my_type+"");
																		   
		}, 1000); // 1000 milliseconds = 1 second.	
		
};

function scrollToFirstUnread1() {
    const unreadMessage = document.querySelector('#conversation-panel-body1 .unread-marker1');
    if (unreadMessage) {
        unreadMessage.scrollIntoView({ behavior: "smooth", block: "start" });
    } else {
        // Fallback: scroll to bottom if no unread message
        const chatBody = document.getElementById("conversation-panel-body1");
        chatBody.scrollTop = chatBody.scrollHeight;
    }
}

function showCurrentmsg1(my_index,conversation_id,friend_index){

	var xhttp2 = new XMLHttpRequest();//MSK-00149-Start Ajax  
		xhttp2.onreadystatechange = function() {
																																								
			if (this.readyState == 4 && this.status == 200) {	
																											
				document.getElementById('chatRoom1').innerHTML = this.responseText;
				$("#msg1").focus();	
				$('#conversation-panel-body1').scrollTop($('#conversation-panel-body1')[0].scrollHeight);
					
			}
															
		};
														
		xhttp2.open("GET", "community_group_conversation_history.php?my_index=" + my_index + "&conversation_id="+conversation_id + "&friend_index="+friend_index, true);												
		xhttp2.send();

};
var timer1=0;
var myVar;
var intervalID;
var intervalID1;

function sendMessage() {
    var mom = $('.Divchat');
    var msg = document.getElementById('msg').value;
    var language ="en"; //document.getElementById('language').value;
    var language1 ="en"; //document.getElementById('language1').value;
    var my_index = document.getElementById('my_index').value;
    var conversation_id = document.getElementById('conversation_id').value;
    var friend_index = document.getElementById('friend_index').value;
    var my_type = document.getElementById('my_type').value;
 //console.log(friend_index,my_type);
    var user_type = "Group";
    var do1 = "add_message";
    var telformat = /\d{3}[\-]\d{3}[\-]\d{4}$/;
    var mailformat = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    var urlRegex = /(\b(https?|ftp|file):\/\/[-A-Z0-9+&@#\/%?=~_|!:,.;]*[-A-Z0-9+&@#\/%=~_|])/ig;
    if(language==language1){
                 if (msg !== "" && mailformat.test(msg) == false && urlRegex.test(msg) == false) {
                            var xhttp1 = new XMLHttpRequest();
                            xhttp1.onreadystatechange = function () {
                                if (this.readyState == 4 && this.status == 200) {
                                    document.getElementById('msg').value = '';
                                   // console.log(xhttp1.responseText);
                                     if(friend_index=="group"){
                                       // console.log(friend_index,my_type);
                                    showCurrentmsg1(my_index, conversation_id, friend_index);
                                    $('#conversation-panel-body1').scrollTop($('#conversation-panel-body1')[0].scrollHeight);
                                    timer1++;
                                    msgRead1(conversation_id, friend_index, my_index, my_type);
                                    unreadMsgCount1(my_index, my_type);
                                     }else{
                                         showCurrentmsg(my_index, conversation_id, friend_index);
                                    $('#conversation-panel-body').scrollTop($('#conversation-panel-body')[0].scrollHeight);
                                    timer1++;
                                    msgRead(conversation_id, friend_index, my_index, my_type);
                                    unreadMsgCount(my_index, my_type);
                                     }
                                }
                            };
                            if(friend_index=="group"){
                            xhttp1.open("GET", "../model/add_community_group_message.php?group_id=" + conversation_id + "&user_index="+ my_index + "&msg=" + msg + "&user_type=" + user_type + "&do=" + do1, true);
                            xhttp1.send();
                            }else{
                            xhttp1.open("GET", "../model/add_message.php?conversation_id=" + conversation_id + "&user_index="+ my_index + "&msg=" + msg + "&user_type=" + user_type + "&do=" + do1, true);
                            xhttp1.send();
                            }
                            

                            if (timer1 == 0) {
                                intervalID = setInterval(function () {
                                    $('#chatRoom').load("community_group_conversation_history.php?my_index=" + my_index + "&conversation_id=" + conversation_id + "&friend_index=" + friend_index + "");
                                }, 1000);
                            }
                        } else {
                            mom.removeClass('has-success has-feedback');
                            mom.children("span").remove();
                            mom.addClass('has-error has-feedback');
                            mom.append('<span id="spanChatSend" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip" title="Cannot send Link or email detected in message!" ></span>');
                        }
                    } 
					
	else{
 const options1 = {
        method: 'POST',
        headers: {
            accept: 'application/json',
            'content-type': 'application/json',
            authorization: 'Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyX2lkIjoiNzdlOTY0N2UtNTFhNi00MTVhLWFlYWQtM2I3N2Y0ZDIwM2MyIiwidHlwZSI6ImFwaV90b2tlbiJ9.Z_eRXUo4ENJg4cSgu4klqyF8VC8FyjxpJeJqB7Jib6g'
        },
        body: JSON.stringify({
            response_as_dict: true,
            attributes_as_list: false,
            show_base_64: true,
            show_original_response: false,
            providers: 'google',
            text: msg,
            source_language: language1,
            target_language: language
        })
    };

	//console.log(options1);

    fetch('https://api.edenai.run/v2/translation/automatic_translation', options1)
        .then(res => res.json())
        .then((res) => {
            var msg = res.google.text;

            const options = {
                method: 'POST',
                headers: {
                    accept: 'application/json',
                    'content-type': 'application/json',
                    authorization: 'Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyX2lkIjoiNzdlOTY0N2UtNTFhNi00MTVhLWFlYWQtM2I3N2Y0ZDIwM2MyIiwidHlwZSI6ImFwaV90b2tlbiJ9.Z_eRXUo4ENJg4cSgu4klqyF8VC8FyjxpJeJqB7Jib6g'
                },
                body: JSON.stringify({
                    response_as_dict: true,
                    attributes_as_list: false,
                    show_base_64: true,
                    show_original_response: false,
                    providers: "google",
                    language: language1,
                    text: msg,
                })
            };

            fetch('https://api.edenai.run/v2/text/moderation', options)
                .then(response => response.json())
                .then((response) => {
                    if (response.google.nsfw_likelihood_score < 0.5) {
                        if (msg !== "" && mailformat.test(msg) == false && urlRegex.test(msg) == false) {
                            var xhttp1 = new XMLHttpRequest();
                            xhttp1.onreadystatechange = function () {
                                if (this.readyState == 4 && this.status == 200) {
                                    // console.log(xhttp1.responseText);
                                    document.getElementById('msg').value = '';
                                     if(friend_index=="group"){
                                       // console.log(friend_index,my_type);
                                    showCurrentmsg1(my_index, conversation_id, friend_index);
                                     $('#conversation-panel-body1').scrollTop($('#conversation-panel-body1')[0].scrollHeight);
                                     timer1++;
                                    msgRead1(conversation_id, friend_index, my_index, my_type);
                                    unreadMsgCount1(my_index, my_type);
                                     }else{
                                        showCurrentmsg(my_index, conversation_id, friend_index);
                                         $('#conversation-panel-body').scrollTop($('#conversation-panel-body')[0].scrollHeight);
                                         timer1++;
                                    msgRead(conversation_id, friend_index, my_index, my_type);
                                    unreadMsgCount(my_index, my_type);
                                     }
                                   
                                    
                                }
                            };
                            if(friend_index=="group"){
                            xhttp1.open("GET", "../model/add_community_group_message.php?group_id=" + conversation_id + "&user_index="+ my_index + "&msg=" + msg + "&user_type=" + user_type + "&do=" + do1, true);
                            xhttp1.send();


                                 if (timer1 == 0) {
                                intervalID = setInterval(function () {
                                    $('#chatRoom1').load("community_group_conversation_history.php?my_index=" + my_index + "&conversation_id=" + conversation_id + "&friend_index=" + friend_index + "");
                                }, 1000);
                            }
                            }else{
                            xhttp1.open("GET", "../model/add_message.php?conversation_id=" + conversation_id + "&user_index="+ my_index + "&msg=" + msg + "&user_type=" + user_type + "&do=" + do1, true);
                            xhttp1.send();

                                 if (timer1 == 0) {
                                intervalID = setInterval(function () {
                                    $('#chatRoom').load("conversation_history_teacher1.php?my_index=" + my_index + "&conversation_id=" + conversation_id + "&friend_index=" + friend_index + "");
                                }, 1000);
                            }
                            }

                       
                        } else {
                            mom.removeClass('has-success has-feedback');
                            mom.children("span").remove();
                            mom.addClass('has-error has-feedback');
                            mom.append('<span id="spanChatSend" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip" title="Cannot send Link or email detected in message!" ></span>');
                        }
                    } else {
                        mom.removeClass('has-success has-feedback');
                        mom.children("span").remove();
                        mom.addClass('has-error has-feedback');
                        mom.append('<span id="spanChatSend" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip" title="Offensive text detected!" ></span>');
                    }
                })
                .catch(err => console.error(err));
        })
        .catch(err => console.error(err));
	}
   
}

document.onkeydown = function (evt) {
    var keyCode = evt ? (evt.which ? evt.which : evt.keyCode) : event.keyCode;
    if (keyCode == 13 && !evt.shiftKey) { // allow Shift+Enter for newline
        evt.preventDefault(); // prevent default form submission or newlines
        sendMessage();
    }
};


function showModal2222(my_index,conversation_id,friend_index,my_type){
          var my_index=my_index;
		  var conversation_id=conversation_id;
		  var friend_index=friend_index;
		  var my_type=my_type;
		 //console.log(conversation_id)
		document.getElementById("conversation_id11").value =conversation_id;
		document.getElementById("my_index11").value =my_index;
		document.getElementById("friend_index11").value =friend_index;
		document.getElementById("my_type11").value =my_type;  
};

//Filter courses
function filter(){
			inp = $('#inputdata').val()
			// This should ignore first row with th inside
		$(".tab").each(function() {
					if (~$(this).text().toLowerCase().indexOf( inp.toLowerCase() ) ) {
							// Show the row (in case it was previously hidden)
							$(this).show();
					} else {
							$(this).hide();
					}
			});
	};

  fetchGroups();

  
</script>



            </div>
            </section>
            
<div id="minimizedChatsContainer"></div>
</div><!-- /.content-wrapper -->  
                             
<?php include_once('footer.php');?>
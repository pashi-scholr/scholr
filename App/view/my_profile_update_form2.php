<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<form action="../index.php" method="POST" enctype="multipart/form-data" >
	<div class="panel-body"><!--panel-body -->
    	<div class="row">
            <div class="col-md-4" id="divPhoto"> 
                <img id="profile_pic1" alt="User Pic" src="" class="img-circle img-responsive">
                <input type="file" name="fileToUpload" id="fileToUpload" style="margin-top:7px;"  /> 
            </div>
            <div class="col-md-4" id="divVideo">
                <label for="video">Introductory Video</label> 
            <video id="intro_video" width="400" height="250" controls><source src=""></video>
                <input type="file" name="videoFileToUpload" id="videoFileToUpload" style="margin-top:7px;"  />
                <span><small><p><strong>NB </strong>Video uploads should not exceed 30MB.</p></small></span>
            </div>
            <div class=" col-md-8"> 
                <table class="table table-bordered table-striped">
                    <tbody>
                        <tr id="trFullName">
                            <td class="col-md-4" id="tdFullName1">Full Name</td>
                            <td id="tdFullName2" ><input type="text" class="form-control rounded-input" value="" name="full_name" id="full_name1" autocomplete="off"></td>
                        </tr>
                       
                        <tr>
                            <td id="tdAddress1">Address</td>
                            <td id="tdAddress2"><input type="text" class="form-control rounded-input" value="" name="address" id="address1" autocomplete="off"></td>
                        </tr>
                        <tr>
                            <td id="tdGender1">Gender</td>
                            <td id="tdGender2">
                                <select name="gender" class="form-control rounded-select" id="gender2">
                                    <option>Male</option>
                                    <option>Female</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td id="tdEmail1">Email</td>
                            <td id="tdEmail2"><input type="text" class="form-control rounded-input" value="" name="email" id="email1" autocomplete="off"></td>
                        </tr>
                        <tr>
                            <td id="tdPhone1">Phone Number</td>
                            <td id="tdPhone2"><input type="number" class="form-control rounded-input" value="" name="phone" id="phone1" autocomplete="off"></td>
                        </tr>
                        <tr>
                            <td id="tdBiography1">Biography</td>
                            <td id="tdBiography2"><input type="text" class="form-control rounded-input" value="" name="biography" id="biography1" autocomplete="off"></td>
                        </tr>
                        <tr>
                            <td id="tdEducation1">Education</td>
                            <td id="tdEducation2"><input type="text" class="form-control rounded-input" value="" name="education" id="education1" autocomplete="off"></td>
                        </tr>
                        <tr>
                            <td id="tdCVUPLOAD1">CV UPLOAD</td>
                            <td id="tdCVUPLOAD2"><input type="file" class="form-control rounded-input" value="" name="cv_upload" id="cv_upload1" autocomplete="off"></td>
                        </tr>
                        <tr>
                            <td>User Name</td>
                            <td id="user_name1"> </td>
                        </tr>
                        <tr>
                            <td id="tdPassword1">Password</td>
                            <td id="tdPassword2"><input type="password" class="form-control rounded-input" value="" name="password" id="password1" autocomplete="off"><span class="eye-icon" onclick="togglePassword1('password1', this)">👁️</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>  
		</div>
         <p class="alert-info"><strong></strong></p>
	</div><!--panel-body -->  
    <div class="panel-footer text-right">
        <input type="hidden" id="id1" name="id" value="">
        <input type="hidden" name="do" value="update_teacher_profile">
        <button type="submit" class="btn btn-warning " id="btnUpdate">Update</button>
        <span class="pull-right"></span>
    </div>   
</form>                                      
<?php
include_once('controller/config.php');

if(isset($_POST["do"]) && ($_POST["do"]=="add_venue")){

    // Collect form data
    $name = $_POST["name"];
    $student_count = $_POST["student_count"];
    $venue_address = $_POST["venue_address"];
    $_POST['created_at'] = $timestamp;
    $_POST['status'] = 0;

    // ✅ Process facilities array (store as JSON)
    if(!empty($_POST['facilities']) && is_array($_POST['facilities'])){
        $facilities_ids = array_map('intval', $_POST['facilities']); 
        $_POST['facilities'] = json_encode($facilities_ids); // e.g., [1,2,3]
    } else {
        $_POST['facilities'] = json_encode([]);
    }

    unset($_POST['do']);

    // Check for duplicate venue name
    $sql1 = "SELECT * FROM venue WHERE name='$name'";	
    $result1 = mysqli_query($conn,$sql1);
    $row1 = mysqli_fetch_assoc($result1);
    $name1 = $row1['name'];
    $msg = 0; // alert message counter

    if($name == $name1){
        $msg+=1; // Venue duplicated
    } else {
        // ---------- Handle image uploads ----------
        $uploadedImages = [];
        $maxSize = 31457280; // 30MB

        for($i=0; $i<=2; $i++){
            $fileKey = ($i==0) ? "image" : (($i==1) ? "image1" : "image2");
            if(!empty($_FILES[$fileKey]['name'])){
                $fileName = basename($_FILES[$fileKey]["name"]);
                $fileSize = $_FILES[$fileKey]["size"];
                $fileTmp = $_FILES[$fileKey]["tmp_name"];
                $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $newFileName = date("Ymjhis")."_".$fileName."_".random_int(1000,9999).".".$ext;
                $targetDir = "uploads/venue/";
                $targetPath = $targetDir . $newFileName;

                // Validate extension & size
                if(!in_array($ext, ['jpg','jpeg','png']) || $fileSize > $maxSize){
                    $uploadedImages[] = null;
                } else {
                    if(move_uploaded_file($fileTmp, $targetPath)){
                        $uploadedImages[] = $targetPath;
                    } else {
                        $uploadedImages[] = null;
                    }
                }
            } else {
                $uploadedImages[] = null;
            }
        }

        // Assign uploaded images to $_POST
        $_POST['image'] = $uploadedImages[0];
        $_POST['image1'] = $uploadedImages[1];
        $_POST['image2'] = $uploadedImages[2];

        // Insert venue into database
        $sql = create('venue', $_POST);
        if($sql){
            $msg+=2; // successfully inserted
        } else {
            $msg+=3; // DB connection problem
        }
    }

    header("Location: view/venue.php?do=alert_from_insert&msg=$msg");
}
?>

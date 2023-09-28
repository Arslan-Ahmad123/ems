<?php
//process-profile-pic-form.php
include_once('../../db.php');
require_once "../../functions.php";
$output = array();

//if user not logged in
if(!CheckSession()){
    $output['status']  = "error";
    $output['message'] = "Sorry u session is expired please login";
    echo json_encode($output);
    exit;
}


// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $user_id = $_SESSION['UseriD'];



    $emp_ful_name_o = get_emp_data($conn, $_SESSION['UseriD'], 'full_name');
    $emp_ful_name_f = preg_replace('/\s+/', '-', $emp_ful_name_o);

    //check if file is empty and avatar_remove is 0
    //remove profile pic and set it to default
    if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] == UPLOAD_ERR_NO_FILE) {
        $output['status']  = "error";
        $output['message'] = "Please select the picture to upload";
    }else {

        //upload file
        $valid_extensions = array('jpeg', 'jpg', 'png', 'gif', 'bmp');
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES['avatar']['tmp_name']);

        $uploadOk = 1;

        $path = '../../../assets/userdata/profile-pics/'; // upload directory
        $file = explode(".", $_FILES["avatar"]["name"]); //stores the original filename from the client
        $newfilename = $emp_ful_name_f . '-' . $user_id . '.' . end($file); //stores the name of the designated temporary file
        $ext = strtolower(pathinfo($newfilename, PATHINFO_EXTENSION)); // get uploaded file's extension

        //first check extension of file
        if ( ! ( in_array($ext, $valid_extensions ) ) ) {

            $output['status']  = "error";
            $output['message'] = "Invalid file extension, Allowed file types: png, jpg, jpeg";
            echo json_encode($output);
            exit;
        }else{
            $uploadOk = 1;
        }

        //check mime type
        if($mime = 'image/gif'){
            $uploadOk = 1;
        }elseif($mime = 'image/jpeg'){
            $uploadOk = 1;
        }elseif($mime = 'image/png'){
            $uploadOk = 1;
        }elseif($mime = 'image/bmp'){
            $uploadOk = 1;
        }else{
            $output['status']  = "error";
            $output['message'] = "Invalid file mime type, Allowed file types: png, jpg, jpeg";
            echo json_encode($output);
            exit;
        }

        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES["avatar"]["tmp_name"]);
        if($check !== false) {

            $uploadOk = 1;

        } else {

            $output['status']  = "error";
            $output['message'] = "File is not an image, Allowed file types: png, jpg, jpeg";
            echo json_encode($output);
            exit;
        }

        if ($uploadOk == 0) {

            $output['status']  = "error";
            $output['message'] = "Sorry, your profile picture was not uploaded.";

        }else {

            if(move_uploaded_file($_FILES["avatar"]["tmp_name"], "../../../assets/userdata/profile-pics/" . $newfilename)) {

                $profile_pic = $newfilename;

                //prepare sql statment
                $sql = "UPDATE employee_tbl SET profile_pic = ? WHERE user_id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ss", $profile_pic, $user_id);

                //$stmt->execute();
                if ($stmt->execute()) {
                    $output['status']  = "success";
                    $output['message'] = "Profile picture updated successfully.";
                }else{
                    $output['status']  = "error";
                    $output['message'] = "There is an error in database please try again.";
                }

                mysqli_stmt_close($stmt);
                mysqli_close($conn);



            }else {
                $output['status']  = "error";
                $output['message'] = "Sorry, there was an error uploading your file.";
            }

        }

    }


}

echo json_encode($output);




?>

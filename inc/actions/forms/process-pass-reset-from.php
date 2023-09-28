<?php
//process-pass-reset-from.php

require_once "../../db.php";
require_once "../../functions.php";

$output = array();

//check session first
if(!CheckSession()){

    $output['status']  = "error";
    $output['message'] = "Session is expired refresh the page to login";
    echo json_encode($output);
    exit;
}

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){


    $uid = $_SESSION['UseriD'];

    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];

    $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);

    //verify old pass
    $sql = "SELECT user_password FROM user_table WHERE user_id = ?";
    if($stmt = mysqli_prepare($conn, $sql)){

        mysqli_stmt_bind_param($stmt, "s", $param_user_id);
        $param_user_id = $uid;
        // Attempt to execute the prepared statement
        if(mysqli_stmt_execute($stmt)){

            mysqli_stmt_store_result($stmt);
            if(mysqli_stmt_num_rows($stmt) == 1){

                // Bind result variables
                mysqli_stmt_bind_result($stmt, $user_password);

                if(mysqli_stmt_fetch($stmt)){

                    $hashed_password = $user_password;

                    if(password_verify($old_password, $hashed_password)){

                        //update the password
                        //prepare sql statment
                        $sql_updt = "UPDATE user_table SET user_password = ? WHERE user_id = ?";
                        $updt_stmt = $conn->prepare($sql_updt);
                        $updt_stmt->bind_param("ss", $new_password_hash, $uid);

                        if ($updt_stmt->execute()) {
                            $output['status']  = "success";
                            $output['message'] = "Password updated successfully.";
                            mysqli_stmt_close($updt_stmt);
                            mysqli_close($conn);
                        }else {
                            $output['status']  = "error";
                            $output['message'] = "There is an error in database try again";
                        }

                    }else{
                        $output['status'] = 'error';
                        $output['message'] = 'Old Password is incorrect';
                        mysqli_stmt_close($stmt);
                    }

                }else {
                    $output['status'] = 'error';
                    $output['message'] = 'Oops! Something went wrong. Please try again later.';
                    mysqli_stmt_close($stmt);
                }

            }else {
                $output['status']  = "error";
                $output['message'] = "No User found";
            }

        }else {
            $output['status']  = "error";
            $output['message'] = "There is an error in database try again";
        }

    }else{
        $output['status']  = "error";
        $output['message'] = "There is an error in database try again";
    }



}

echo json_encode($output);




?>

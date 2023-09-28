<?php
//File Name login.php

require_once "../../../db.php";
$output = array();
global $username_empty_err, $userpass_empty_err;
// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty(trim($_POST["user_name"]))) {
        $output['status'] = 'error';
        $output['message'] = 'Login failed: User Name not provided';
        $username_empty_err = 1;
    } else {
        $user_name = trim($_POST["user_name"]);
        $username_empty_err = 0;
    }
    if (empty(trim($_POST["user_password"]))) {
        $output['status'] = 'error';
        $output['message'] = 'Login failed: User Password not provided';
        $userpass_empty_err = 1;
    } else {
        $user_password = trim($_POST["user_password"]);
        $userpass_empty_err = 0;
    }

    if (empty(trim($_POST["user_name"])) && empty(trim($_POST["user_password"]))) {
        $output['status'] = 'error';
        $output['message'] = 'Login failed: Username & Password not provided';
        $username_empty_err = 1;
        $userpass_empty_err = 1;
    }


    if ($username_empty_err == 0 && $userpass_empty_err == 0) {

        // Prepare a select statement
        $sql = "SELECT user_id, user_name, user_password, user_type, user_status, full_name, department_name, designation FROM employee_tbl WHERE user_name = ?";

        if ($stmt = mysqli_prepare($conn, $sql)) {

            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "s", $param_username);
            // Set parameters
            $param_username = $user_name;
            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                // Store result
                mysqli_stmt_store_result($stmt);
                // Check if username exists, if yes then verify password
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    // Bind result variables
                    mysqli_stmt_bind_result($stmt, $UseriD, $UserName, $UserPassword, $UserType, $UserStatus, $FullName, $DeparmentName, $Designation);
                    if (mysqli_stmt_fetch($stmt)) {
                        $hashed_password = $UserPassword;
                        if (password_verify($user_password, $hashed_password)) {
                            if ($UserStatus == "Disabled") {
                                $output['status'] = 'error';
                                $output['message'] = 'Login Failed! Your account is disabled.';
                            } else {

                                /* everything is checked now start the session */
                                session_start();
                                $_SESSION['UseriD']         = $UseriD;
                                $_SESSION['UserName']       = $UserName;
                                $_SESSION['UserType']       = $UserType;
                                $_SESSION['UserStatus']     = $UserStatus;
                                $_SESSION['FullName']       = $FullName;
                                $_SESSION['Department']     = $DeparmentName;
                                $_SESSION['Designation']    = $Designation;
                                $output['status'] = 'success';
                                $output['message'] = 'Login successful session established';
                                mysqli_stmt_close($stmt);
                                mysqli_close($conn);
                            }
                        } else {
                            $output['status'] = 'error';
                            $output['message'] = 'Login Failed! The password you entered was not valid.';
                        }
                    } else {
                        $output['status'] = 'error';
                        $output['message'] = 'Oops! Something went wrong. Please try again later.';
                    }
                } else {
                    $output['status'] = 'error';
                    $output['message'] = 'Login Failed! No account found with that username.';
                }
            } else {
                $output['status'] = 'error';
                $output['message'] = 'Oops! Something went wrong. Please try again later.';
                mysqli_stmt_close($stmt);
            }
        } else {
            $output['status'] = 'error';
            $output['message'] = 'Oops! Something went wrong. Please try again later.';
            mysqli_stmt_close($stmt);
        }
        // Close statement
        //mysqli_stmt_close($stmt);
    }
} // End Check Processing form data when form is submitted


echo json_encode($output);

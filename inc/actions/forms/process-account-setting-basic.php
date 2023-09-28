<?php
/*
File Name process-account-setting-basic.php
Author: Hamza khan (magic.ha2001@gmail.com)
Desc: update database for account basic data
Last Update: 2022-08-11
*/

include_once('../../db.php');
require_once "../../functions.php";
$output = array();

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){

    if (module_permission($conn, 'update_col', 'Users Account Management Module')) {


        $user_id     = $_POST['frm_user_id'];
        $user_name   = $_POST['frm_user_name'];
        $user_type   = $_POST['frm_user_type'];
        $user_status = $_POST['frm_user_status'];


        //whoami
        $ses_user_id = $_SESSION['UseriD'];
        //prepared sql for employee tbl
        $WhoAmi_sql_employee_tbl = "SELECT * FROM employee_tbl WHERE user_id=?";
        $WhoAmi_stmt_employee_tbl = $conn->prepare($WhoAmi_sql_employee_tbl);
        $WhoAmi_stmt_employee_tbl->bind_param("s", $ses_user_id);
        $WhoAmi_stmt_employee_tbl->execute();
        $WhoAmi_result_employee_tbl = $WhoAmi_stmt_employee_tbl->get_result()->fetch_all(MYSQLI_ASSOC);
        foreach ($WhoAmi_result_employee_tbl as $WhoAmiTblRow) {
        }


        //get previous record before change
        //prepared sql for account tbl
        $sql_user_tbl = "SELECT * FROM employee_tbl WHERE user_id=?";
        $stmt_user_tbl = $conn->prepare($sql_user_tbl);
        $stmt_user_tbl->bind_param("s", $user_id);
        $stmt_user_tbl->execute();
        $result_user_tbl = $stmt_user_tbl->get_result()->fetch_all(MYSQLI_ASSOC);
        foreach ($result_user_tbl as $UserTblRow) {
        }

        $wa_message     =  "*Account Basic Settings Updated*\n";
        $wa_message     .= "*_____________________________*\n";
        $wa_message     .= "Target Account UiD: ".$UserTblRow['user_id']."\n";

        $previous_username 		=  $UserTblRow['user_name'];
        $previous_usertype 		=  $UserTblRow['user_type'];
        $previous_userstatus 	=  $UserTblRow['user_status'];

        if ($previous_username !== $user_name) {

            $wa_message .= "*User Name Updated:*\n";
            $wa_message .= "Previous Username: ".$UserTblRow['user_name']."\n";
            $wa_message .= "New Username: ".$user_name."\n";

        }
        if ($previous_usertype !== $user_type) {

            $wa_message .= "*User Type Updated:*\n";
            $wa_message .= "Previous User Type: ".$UserTblRow['user_type']."\n";
            $wa_message .= "New User Type: ".$user_type."\n";

        }
        if ($previous_userstatus !== $user_status) {
            $wa_message .= "*User Account Status Updated:*\n";
            $wa_message .= "Previous Account Status: ".$UserTblRow['user_status']."\n";
            $wa_message .= "New Account Status: ".$user_status."\n";

        }

        if ($previous_username == $user_name && $previous_usertype == $user_type && $previous_userstatus == $user_status) {
            $wa_message .= "*Update event trigger but no changes are made up*\n";
        }


        //check if user name is exist
        $sql_check_user_name = "SELECT user_name FROM employee_tbl WHERE user_name = ? AND user_id != ?";
        $stmt_check_user_name = mysqli_prepare($conn, $sql_check_user_name);
        mysqli_stmt_bind_param($stmt_check_user_name, "ss", $user_name, $user_id);
        mysqli_stmt_execute($stmt_check_user_name);
        mysqli_stmt_store_result($stmt_check_user_name);
        if(mysqli_stmt_num_rows($stmt_check_user_name) == 1){
            $output['status']  = "error";
            $output['message'] = "This username is already taken. try different username";
            echo json_encode($output);
            exit;
        }


        //prepare sql statment
        $sql = "UPDATE employee_tbl SET user_name = ?, user_type = ?, user_status = ? WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $user_name, $user_type, $user_status, $user_id);


        //$stmt->execute();
        if ($stmt->execute()) {
            $output['status']  = "success";
            $output['message'] = "Basic settings data updated successfully.";

            $wa_message .= "___________________\n";
            $wa_message .= "*Changes Made By:* ".$WhoAmiTblRow['full_name']."\n";
            send_whatsapp($wa_message);


        }else{
            $output['status']  = "error";
            $output['message'] = "There is an error in database please try again.";
        }

        mysqli_stmt_close($stmt);
        mysqli_close($conn);


    }else {
        $output['status']  = "error";
        $output['message'] = "Access denied! you don't have permission.";
    }

}// end processing form data

echo json_encode($output);

?>

<?php
/*
File Name process-account-password-reset.php

Author: Hamza khan (magic.ha2001@gmail.com)
Desc: update user account password
Last Update: 2022-08-11
*/

include_once('../../db.php');
require_once "../../functions.php";
$output = array();

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){

    if (module_permission($conn, 'update_col', 'Users Account Management Module')) {

        $user_id            = $_POST['frm_password_reset_hidden_user_id'];
        $frm_new_password   = trim($_POST['frm_new_password']);
        $password_hash      = password_hash($frm_new_password, PASSWORD_DEFAULT);

        $wa_message = "";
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

        //prepare sql statment
        $sql = "UPDATE employee_tbl SET user_password = ? WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $password_hash, $user_id);

        //$stmt->execute();
        if ($stmt->execute()) {
            $output['status']  = "success";
            $output['message'] = "Password updated successfully.";

            $wa_message .= "*Employee Account Password Updated:*\n";
            $wa_message .= "*Target Account UiD:* ".$user_id."\n";
            $wa_message .= "*Password Changed By:* ".$WhoAmiTblRow['full_name']."\n";
            send_whatsapp($wa_message);


        }else{
            $output['status']  = "error";
            $output['message'] = "There is an error in database please try again.";
        }

        mysqli_stmt_close($stmt);
        mysqli_close($conn);

    }else{
        $output['status']  = "error";
        $output['message'] = "Access denied! you don't have permission.";
    }

}

echo json_encode($output);

?>

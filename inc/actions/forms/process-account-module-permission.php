<?php
/*
File Name process-account-module-permission.php

Author: Hamza khan (magic.ha2001@gmail.com)
Desc: update database for acoount permission
Last Update: 2022-08-13
*/

include_once('../../db.php');
require_once "../../functions.php";
$output = array();

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $user_id = $_POST['module_prem_uid'];

    if (module_permission($conn, 'update_col', 'Users Account Management Module')) {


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

        $wa_message     =  "*Account Permission Updated*\n";
        $wa_message     .= "*_____________________________*\n";
        $wa_message     .= "*Target Account UiD:* ".$user_id."\n";
        $wa_message     .= "*_____________________________*\n";



        //Task / Project Module post vars & Sql

        //Create Value
        foreach ($_POST['task_project_create_check'] as $TaskProjectCreatVal) {
            $TaskProjectCreatCol = $TaskProjectCreatVal;
        }
        //Read Value
        foreach ($_POST['task_project_read_check'] as $TaskProjectReadVal) {
            $TaskProjectReadCol = $TaskProjectReadVal;
        }
        //Update Value
        foreach ($_POST['task_project_update_check'] as $TaskProjectUpdateVal) {
            $TaskProjectUpdateCol = $TaskProjectUpdateVal;
        }
        //Delete Value
        foreach ($_POST['task_project_delete_check'] as $TaskProjectDeleteVal) {
            $TaskProjectDeleteCol = $TaskProjectDeleteVal;
        }

        //prepare sql statment
        $TaskProjectPremSql = "UPDATE module_permission_settings_tbl SET create_col = ?, read_col = ?, update_col = ?, delete_col = ? WHERE user_id = ? AND module_name = 'Task / Project Module'";
        $TaskProjectPrem_stmt = $conn->prepare($TaskProjectPremSql);
        $TaskProjectPrem_stmt->bind_param("sssss", $TaskProjectCreatCol, $TaskProjectReadCol, $TaskProjectUpdateCol, $TaskProjectDeleteCol, $user_id);

        //End Task / Project Module post vars & Sql

        //Work Progress Module post vars & Sql

        //Create Value
        foreach ($_POST['work_progress_create_check'] as $WorkProgressCreatVal) {
            $WorkProgressCreatCol = $WorkProgressCreatVal;
        }
        //Read Value
        foreach ($_POST['work_progress_read_check'] as $WorkProgressReadVal) {
            $WorkProgressReadCol = $WorkProgressReadVal;
        }
        //Update Value
        foreach ($_POST['work_progress_update_check'] as $WorkProgressUpdateVal) {
            $WorkProgressUpdateCol = $WorkProgressUpdateVal;
        }
        //Delete Value
        foreach ($_POST['work_progress_delete_check'] as $WorkProgressDeleteVal) {
            $WorkProgressDeleteCol = $WorkProgressDeleteVal;
        }


        //prepare sql statment
        $WorkProgressPremSql = "UPDATE module_permission_settings_tbl SET create_col = ?, read_col = ?, update_col = ?, delete_col = ? WHERE user_id = ? AND module_name = 'Work Progress Module'";
        $WorkProgressPrem_stmt = $conn->prepare($WorkProgressPremSql);
        $WorkProgressPrem_stmt->bind_param("sssss", $WorkProgressCreatCol, $WorkProgressReadCol, $WorkProgressUpdateCol, $WorkProgressDeleteCol, $user_id);

        //End Work Progress Module post vars & Sql

        //Attendance Module post vars & Sql
        //Create Value
        foreach ($_POST['attendance_create_check'] as $AttendanceCreatVal) {
            $AttendanceCreatCol = $AttendanceCreatVal;
        }
        //Read Value
        foreach ($_POST['attendance_read_check'] as $AttendanceReadVal) {
            $AttendanceReadCol = $AttendanceReadVal;
        }
        //Update Value
        foreach ($_POST['attendance_update_check'] as $AttendanceUpdateVal) {
            $AttendanceUpdateCol = $AttendanceUpdateVal;
        }
        //Delete Value
        foreach ($_POST['attendance_delete_check'] as $AttendanceDeleteVal) {
            $AttendanceDeleteCol = $AttendanceDeleteVal;
        }

        //prepare sql statment
        $AttendancePremSql = "UPDATE module_permission_settings_tbl SET create_col = ?, read_col = ?, update_col = ?, delete_col = ? WHERE user_id = ? AND module_name = 'Attendance Module'";
        $AttendancePrem_stmt = $conn->prepare($AttendancePremSql);
        $AttendancePrem_stmt->bind_param("sssss", $AttendanceCreatCol, $AttendanceReadCol, $AttendanceUpdateCol, $AttendanceDeleteCol, $user_id);

        //End Attendance Module post vars & Sql

        //Users Account Management Module post vars & Sql
        //Create Value
        foreach ($_POST['users_account_management_create_check'] as $UamCreatVal) {
            $UamCreatCol = $UamCreatVal;
        }
        //Read Value
        foreach ($_POST['users_account_management_read_check'] as $UamReadVal) {
            $UamReadCol = $UamReadVal;
        }
        //Update Value
        foreach ($_POST['users_account_management_update_check'] as $UamUpdateVal) {
            $UamUpdateCol = $UamUpdateVal;
        }
        //Delete Value
        foreach ($_POST['users_account_management_delete_check'] as $UamDeleteVal) {
            $UamDeleteCol = $UamDeleteVal;
        }

        //prepare sql statment
        $UamPremSql = "UPDATE module_permission_settings_tbl SET create_col = ?, read_col = ?, update_col = ?, delete_col = ? WHERE user_id = ? AND module_name = 'Users Account Management Module'";
        $UamPrem_stmt = $conn->prepare($UamPremSql);
        $UamPrem_stmt->bind_param("sssss", $UamCreatCol, $UamReadCol, $UamUpdateCol, $UamDeleteCol, $user_id);

        //End Users Account Management Module post vars & Sql

        //Users Payroll Management Module post vars & Sql
        //Create Value
        foreach ($_POST['payroll_management_create_check'] as $PayRollCreatVal) {
            $PayRollCreatCol = $PayRollCreatVal;
        }
        //Read Value
        foreach ($_POST['payroll_management_read_check'] as $PayRollReadVal) {
            $PayRollReadCol = $PayRollReadVal;
        }
        //Update Value
        foreach ($_POST['payroll_management_update_check'] as $PayRollUpdateVal) {
            $PayRollUpdateCol = $PayRollUpdateVal;
        }
        //Delete Value
        foreach ($_POST['payroll_management_delete_check'] as $PayRollDeleteVal) {
            $PayRollDeleteCol = $PayRollDeleteVal;
        }

        //prepare sql statment
        $PayRollPremSql = "UPDATE module_permission_settings_tbl SET create_col = ?, read_col = ?, update_col = ?, delete_col = ? WHERE user_id = ? AND module_name = 'Users Payroll Management Module'";
        $PayRollPrem_stmt = $conn->prepare($PayRollPremSql);
        $PayRollPrem_stmt->bind_param("sssss", $PayRollCreatCol, $PayRollReadCol, $PayRollUpdateCol, $PayRollDeleteCol, $user_id);

        //End Users Payroll Management Module post vars & Sql





        //execute statements
        if ($TaskProjectPrem_stmt->execute() && $WorkProgressPrem_stmt->execute() && $AttendancePrem_stmt->execute() && $UamPrem_stmt->execute() && $PayRollPrem_stmt->execute()) {
            $output['status']  = "success";
            $output['message'] = "Account permission settings updated successfully.";
            $wa_message .= "___________________\n";
            $wa_message .= "*Changes Made By:* ".$WhoAmiTblRow['full_name']."\n";
            send_whatsapp($wa_message);
        }else{
            $output['status']  = "error";
            $output['message'] = "There is an error in database please try again.";
        }

        mysqli_stmt_close($TaskProjectPrem_stmt);
        mysqli_stmt_close($WorkProgressPrem_stmt);
        mysqli_stmt_close($AttendancePrem_stmt);
        mysqli_stmt_close($UamPrem_stmt);
        mysqli_stmt_close($PayRollPrem_stmt);
        mysqli_close($conn);
    }else {
        $output['status']  = "error";
        $output['message'] = "Access denied! you don't have permission.";
    }
}
echo json_encode($output);
?>

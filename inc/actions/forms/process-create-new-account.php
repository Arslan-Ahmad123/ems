<?php
/*
File Name process-create-new-account.php

Author: Hamza khan (magic.ha2001@gmail.com)
Desc: create a new account
Last Update - on 2022-08-11
*/
include_once('../../db.php');
require_once "../../functions.php";
$output = array();

if(!CheckSession()){

    $output['status']  = "error";
    $output['message'] = "Session Expired! Refresh the page to login again.";
    echo json_encode($output);
    exit;
}

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){

    //first check permission to create
    if (module_permission($conn, 'create_col', 'Users Account Management Module')) {

        //whoami
        $ses_user_id = $_SESSION['UseriD'];
        //prepared sql for employee tbl
        $sql_employee_tbl = "SELECT * FROM employee_tbl WHERE user_id=?";
        $stmt_employee_tbl = $conn->prepare($sql_employee_tbl);
        $stmt_employee_tbl->bind_param("s", $ses_user_id);
        $stmt_employee_tbl->execute();
        $result_employee_tbl = $stmt_employee_tbl->get_result()->fetch_all(MYSQLI_ASSOC);
        foreach ($result_employee_tbl as $EmployeeTblRow) {
        }

        $wa_message = '';

        //get all post vars
        //Basic account settings
        $new_user_id            = generate_user_id();
        $user_type              = $_POST['user_type'];
        $user_name              = trim($_POST['user_name']);
        $plain_post_password    = trim($_POST['user_password']);
        $password_hash          = password_hash($plain_post_password, PASSWORD_DEFAULT);

        //task project permission module
        $tp_pmn = "Task / Project Module";

        $TaskProjectCreatCol    = "";
        $TaskProjectReadCol     = "";
        $TaskProjectUpdateCol   = "";
        $TaskProjectDeleteCol   = "";
        if ($user_type == "Admin") {
            $TaskProjectCreatCol    = "Yes";
            $TaskProjectReadCol     = "Yes";
            $TaskProjectUpdateCol   = "Yes";
            $TaskProjectDeleteCol   = "Yes";
        }else{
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
        }
        //end task project permission module

        //work progress permission module
        $wp_pmn = "Work Progress Module";
        $WorkProgressCreatCol   = "";
        $WorkProgressReadCol    = "";
        $WorkProgressUpdateCol  = "";
        $WorkProgressDeleteCol  = "";
        if ($user_type == "Admin") {
            $WorkProgressCreatCol   = "Yes";
            $WorkProgressReadCol    = "Yes";
            $WorkProgressUpdateCol  = "Yes";
            $WorkProgressDeleteCol  = "Yes";
        }else {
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
        }
        //end work progress permission module

        //attendance permission module
        $am_pmn = "Attendance Module";
        $AttendanceCreatCol   = "";
        $AttendanceReadCol    = "";
        $AttendanceUpdateCol  = "";
        $AttendanceDeleteCol  = "";
        if ($user_type == "Admin") {
            $AttendanceCreatCol   = "Yes";
            $AttendanceReadCol    = "Yes";
            $AttendanceUpdateCol  = "Yes";
            $AttendanceDeleteCol  = "Yes";
        }else {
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
        }
        //end attendance permission module

        //user account managment permission module
        $uam_pmn = "Users Account Management Module";
        $UamCreatCol   = "";
        $UamReadCol    = "";
        $UamUpdateCol  = "";
        $UamDeleteCol  = "";
        if ($user_type == "Admin") {
            $UamCreatCol   = "Yes";
            $UamReadCol    = "Yes";
            $UamUpdateCol  = "Yes";
            $UamDeleteCol  = "Yes";
        }else {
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
        }
        //end user account management permission module check

        //payroll management permission module
        $uprm_pnm = "Users Payroll Management Module";
        $PayRollCreatCol   = "";
        $PayRollReadCol    = "";
        $PayRollUpdateCol  = "";
        $PayRollDeleteCol  = "";
        if ($user_type == "Admin") {
            $PayRollCreatCol   = "Yes";
            $PayRollReadCol    = "Yes";
            $PayRollUpdateCol  = "Yes";
            $PayRollDeleteCol  = "Yes";
        }else {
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
        }
        //end payroll managment permission module

        //employment details
        $full_name              = trim($_POST['full_name']);
        $gender                 = $_POST['gender'];

        $company_name           = $_POST['hid_company_name'];
        $company_id             = $_POST['company_name'];
        $department_name        = $_POST['hid_department_name'];
        $department_id          = $_POST['department_name'];
        $department_head        = $_POST['department_head'];

        $designation            = $_POST['designation'];
        $job_description        = $_POST['job_description'];
        $employment_type        = $_POST['employment_type'];
        $employment_status      = $_POST['employment_status'];
        $joining_date           = $_POST['joining_date'];
        $work_shift             = $_POST['work_shift'];
        $shift_start_time       = $_POST['shift_start_time'];
        $shift_end_time         = $_POST['shift_end_time'];
        $home_address           = $_POST['home_address'];
        $phone_number           = $_POST['phone_number'];
        $email_address          = $_POST['email_address'];
        $cnic_number            = $_POST['cnic_number'];
        $basic_salary           = $_POST['basic_salary'];
        $house_rent_allowance   = $_POST['house_rent_allowance'];
        $special_allowance      = $_POST['special_allowance'];
        $conveyance_allowance   = $_POST['conveyance_allowance'];
        $educational_allowance  = $_POST['educational_allowance'];
        $medical_allowance      = $_POST['medical_allowance'];
        $food_allowance         = $_POST['food_allowance'];
        $gross_salary           = $basic_salary + $house_rent_allowance + $special_allowance + $conveyance_allowance + $educational_allowance + $medical_allowance + $food_allowance;
        //end employment details

        //prepare sql statments

        //check basic existence
        //check if user_id is exist
        $sql_check_user_id = "SELECT id FROM employee_tbl WHERE user_id = ?";
        $stmt_check_user_id = mysqli_prepare($conn, $sql_check_user_id);
        mysqli_stmt_bind_param($stmt_check_user_id, "s", $new_user_id);
        mysqli_stmt_execute($stmt_check_user_id);
        mysqli_stmt_store_result($stmt_check_user_id);
        if(mysqli_stmt_num_rows($stmt_check_user_id) == 1){
            $output['status']  = "error";
            $output['message'] = "There is conflict between User iD. Please try again";
            echo json_encode($output);
            exit;
        }

        //check if user name is exist
        $sql_check_user_name = "SELECT id FROM employee_tbl WHERE user_name = ?";
        $stmt_check_user_name = mysqli_prepare($conn, $sql_check_user_name);
        mysqli_stmt_bind_param($stmt_check_user_name, "s", $user_name);
        mysqli_stmt_execute($stmt_check_user_name);
        mysqli_stmt_store_result($stmt_check_user_name);
        if(mysqli_stmt_num_rows($stmt_check_user_name) == 1){
            $output['status']  = "error";
            $output['message'] = "This username is already taken. try different username";
            echo json_encode($output);
            exit;
        }

        //check if Phone number is exist
        $sql_check_phn_number = "SELECT id FROM employee_tbl WHERE phn_number = ?";
        $stmt_check_phn_number = mysqli_prepare($conn, $sql_check_phn_number);
        mysqli_stmt_bind_param($stmt_check_phn_number, "s", $phone_number);
        mysqli_stmt_execute($stmt_check_phn_number);
        mysqli_stmt_store_result($stmt_check_phn_number);
        if(mysqli_stmt_num_rows($stmt_check_phn_number) == 1){
            $output['status']  = "error";
            $output['message'] = "Phone number is already taken. try different Phone number";
            echo json_encode($output);
            exit;
        }

        //check if email is exist
        $sql_check_email_address = "SELECT id FROM employee_tbl WHERE email_address = ?";
        $stmt_check_email_address = mysqli_prepare($conn, $sql_check_email_address);
        mysqli_stmt_bind_param($stmt_check_email_address, "s", $email_address);
        mysqli_stmt_execute($stmt_check_email_address);
        mysqli_stmt_store_result($stmt_check_email_address);
        if(mysqli_stmt_num_rows($stmt_check_email_address) == 1){
            $output['status']  = "error";
            $output['message'] = "Email address is already taken. try different Email address";
            echo json_encode($output);
            exit;
        }

        //end check basic existence


        //prepare an insert statement for task/project permission module
        $TaskProjectPremSql = "INSERT INTO module_permission_settings_tbl (user_id, module_name, create_col, read_col, update_col, delete_col) VALUES (?, ?, ?, ?, ?, ?)";
        $TaskProjectPrem_stmt = $conn->prepare($TaskProjectPremSql);
        $TaskProjectPrem_stmt->bind_param("ssssss", $new_user_id, $tp_pmn, $TaskProjectCreatCol, $TaskProjectReadCol, $TaskProjectUpdateCol, $TaskProjectDeleteCol);

        //prepare an insert statement for Work Progress permission module
        $WorkProgressPremSql = "INSERT INTO module_permission_settings_tbl (user_id, module_name, create_col, read_col, update_col, delete_col) VALUES (?, ?, ?, ?, ?, ?)";
        $WorkProgressPrem_stmt = $conn->prepare($WorkProgressPremSql);
        $WorkProgressPrem_stmt->bind_param("ssssss", $new_user_id, $wp_pmn, $WorkProgressCreatCol, $WorkProgressReadCol, $WorkProgressUpdateCol, $WorkProgressDeleteCol);

        //prepare an insert statement for Attendance Permission Module
        $AttendancePremSql = "INSERT INTO module_permission_settings_tbl (user_id, module_name, create_col, read_col, update_col, delete_col) VALUES (?, ?, ?, ?, ?, ?)";
        $AttendancePrem_stmt = $conn->prepare($AttendancePremSql);
        $AttendancePrem_stmt->bind_param("ssssss", $new_user_id, $am_pmn, $AttendanceCreatCol, $AttendanceReadCol, $AttendanceUpdateCol, $AttendanceDeleteCol);

        //prepare an insert statement for Users Account Management Permission Module
        $UamPremSql = "INSERT INTO module_permission_settings_tbl (user_id, module_name, create_col, read_col, update_col, delete_col) VALUES (?, ?, ?, ?, ?, ?)";
        $UamPrem_stmt = $conn->prepare($UamPremSql);
        $UamPrem_stmt->bind_param("ssssss", $new_user_id, $uam_pmn, $UamCreatCol, $UamReadCol, $UamUpdateCol, $UamDeleteCol);

        //prepare an insert statement for Users Payroll Management Permission Module
        $PayRollPremSql = "INSERT INTO module_permission_settings_tbl (user_id, module_name, create_col, read_col, update_col, delete_col) VALUES (?, ?, ?, ?, ?, ?)";
        $PayRollPrem_stmt = $conn->prepare($PayRollPremSql);
        $PayRollPrem_stmt->bind_param("ssssss", $new_user_id, $uprm_pnm, $PayRollCreatCol, $PayRollReadCol, $PayRollUpdateCol, $PayRollDeleteCol);

        // Prepare an insert statement for employee tbl
        $sql_ins_emp_table  = "INSERT INTO employee_tbl (user_id, user_name, user_password, user_type, full_name, gender, company_name, company_id, department_name, department_id, department_head, designation, job_description, employment_type, joining_date, work_shift, shift_start_time, shift_end_time, home_address, phn_number, email_address, cnic_number, basic_salary, house_rent_allowance, special_allowance, conveyance_allowance, educational_allowance, medical_allowance, food_allowance, gross_salary, employment_status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
        $stmt_ins_emp_table = $conn->prepare($sql_ins_emp_table);
        $stmt_ins_emp_table->bind_param("sssssssssssssssssssssssssssssss", $new_user_id, $user_name, $password_hash, $user_type, $full_name, $gender, $company_name, $company_id, $department_name, $department_id, $department_head, $designation , $job_description, $employment_type, $joining_date, $work_shift, $shift_start_time, $shift_end_time, $home_address, $phone_number, $email_address, $cnic_number, $basic_salary, $house_rent_allowance, $special_allowance, $conveyance_allowance, $educational_allowance, $medical_allowance, $food_allowance, $gross_salary, $employment_status);

        // //execute statements
        if ($TaskProjectPrem_stmt->execute() && $WorkProgressPrem_stmt->execute() && $AttendancePrem_stmt->execute() && $UamPrem_stmt->execute() && $PayRollPrem_stmt->execute() && $stmt_ins_emp_table->execute()) {

            $output['status']  = "success";
            $output['message'] = "Account has been created successfully.";

            //set department head
            $dh_message = "";
            if ($department_head == 'Yes') {

                $dh_sql = "UPDATE departments_tbl SET department_head_name = ?, department_head_uid = ? WHERE department_id = ?";
                $dh_stmt = $conn->prepare($dh_sql);
                $dh_stmt->bind_param("sss", $full_name, $new_user_id, $department_id);
                $dh_stmt->execute();

            }else {
                $dh_message = "No changes";
            }



            //$message = "*New Employee Account Created On EMS*%0aUsername: {$user_name}%0a‎‎";
            $wa_message .= "*New Employee Account Created On EMS*\n";
            $wa_message .= "*Employee Name:* ".$full_name."\n";
            $wa_message .= "*Company:* ".$company_name."\n";
            $wa_message .= "*Department:* ".$department_name."\n";
            $wa_message .= "*Designation:* ".$designation."\n";
            $wa_message .= "*Employment Type:* ".$employment_type."\n";
            $wa_message .= "*Work Shift:* ".$work_shift."\n";
            $wa_message .= "*Gross Salary:* ".$gross_salary."\n";
            $wa_message .= "*Account Type:* ".$user_type."\n";
            $wa_message .= "*Account Created By:* ".$EmployeeTblRow['full_name']."\n";
            send_whatsapp($wa_message);




        }else{
            $output['status']  = "error";
            $output['message'] = "There is an error in database please try again.";
        }

    }else{
        $output['status']  = "error";
        $output['message'] = "Access Denied! you dont have a permission to create a account.";
    }


}

echo json_encode($output);



?>

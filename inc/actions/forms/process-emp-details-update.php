<?php
/*
File Name process-emp-details-update.php

Author: Hamza khan (magic.ha2001@gmail.com)
Desc: update database for employee profile data

*/

include_once('../../db.php');
require_once "../../functions.php";
$output = array();


// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){

    if (module_permission($conn, 'update_col', 'Users Account Management Module')) {

        $user_id                = $_POST['emp_frm_uid_hid'];
        $full_name              = $_POST['emp_frm_full_name'];
        $gender                 = $_POST['emp_frm_gender'];

        $company_name           = $_POST['hid_emp_frm_company'];
        $company_id             = $_POST['emp_frm_company'];
        $department_name        = $_POST['hid_emp_frm_department_name'];
        $department_id          = $_POST['emp_frm_department_name'];
        $department_head        = $_POST['emp_frm_department_head'];



        $designation            = $_POST['emp_frm_designation'];
        $job_description        = $_POST['emp_frm_job_description'];
        $employment_type        = $_POST['emp_frm_employment_type'];
        $joining_date           = $_POST['emp_frm_joining_date'];
        $work_shift             = $_POST['emp_frm_work_shift'];
        $shift_start_time       = $_POST['emp_frm_shift_start_time'];
        $shift_end_time         = $_POST['emp_frm_shift_end_time'];
        $home_address           = $_POST['emp_frm_home_address'];
        $phn_number             = $_POST['emp_frm_phn_number'];
        $email_address          = $_POST['emp_frm_email_address'];
        $cnic_number            = $_POST['emp_frm_cnic_number'];
        $basic_salary           = $_POST['emp_frm_basic_salary'];
        $house_rent_allowance   = $_POST['emp_frm_house_rent_allowance'];
        $special_allowance      = $_POST['emp_frm_special_allowance'];
        $conveyance_allowance   = $_POST['emp_frm_conveyance_allowance'];
        $educational_allowance  = $_POST['emp_frm_educational_allowance'];
        $medical_allowance      = $_POST['emp_frm_medical_allowance'];
        $food_allowance         = $_POST['emp_frm_food_allowance'];
        $gross_salary           = $basic_salary + $house_rent_allowance + $special_allowance + $conveyance_allowance + $educational_allowance + $medical_allowance + $food_allowance;
        $employment_status      = $_POST['emp_frm_employment_status'];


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

        $wa_message     =  "*Employee Profile Details Updated*\n";
        $wa_message     .= "*_____________________________*\n";
        $wa_message     .= "Target Account UiD: ".$user_id."\n";
        //prepare sql statment
        $sql = "UPDATE employee_tbl SET full_name=?, gender=?, company_name=?, company_id=?, department_name=?, department_id=?, department_head=?, designation=?, job_description=?, employment_type=?, joining_date=?, work_shift=?, shift_start_time=?, shift_end_time=?, home_address=?, phn_number=?, email_address=?, cnic_number=?, basic_salary=?, house_rent_allowance=?, special_allowance=?, conveyance_allowance=?, educational_allowance=?, medical_allowance=?, food_allowance=?, gross_salary=?, employment_status=? WHERE user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssssssssssssssssssssss", $full_name, $gender, $company_name, $company_id, $department_name, $department_id, $department_head, $designation, $job_description, $employment_type, $joining_date, $work_shift, $shift_start_time, $shift_end_time, $home_address, $phn_number, $email_address, $cnic_number, $basic_salary, $house_rent_allowance, $special_allowance, $conveyance_allowance, $educational_allowance, $medical_allowance, $food_allowance, $gross_salary, $employment_status, $user_id);


        //$stmt->execute();
        if ($stmt->execute()) {


            //set department head
            $dh_message = "";
            if ($department_head == 'Yes') {

                $dh_sql = "UPDATE departments_tbl SET department_head_name = ?, department_head_uid = ? WHERE department_id = ?";
                $dh_stmt = $conn->prepare($dh_sql);
                $dh_stmt->bind_param("sss", $full_name, $user_id, $department_id);
                $dh_stmt->execute();

            }else {
                $dh_message = "No changes";
            }


            $output['status']  = "success";
            $output['message'] = "Epmloyee profile data updated successfully.";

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


}

echo json_encode($output);

?>

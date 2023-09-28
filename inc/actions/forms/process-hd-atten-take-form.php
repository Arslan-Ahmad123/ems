<?php
//process-hd-atten-take-form.php
include_once('../../db.php');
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

    if (module_permission($conn, 'create_col', 'Attendance Module')) {

        $emp_uid            = $_POST['hd_atten_of_uid'];
        $atten_date         = $_POST['hd_take_atten_date'];
        $atten_status       = $_POST['hd_atten_take_status'];
        $atten_created_by   = trim($_POST['hd_atten_taken_by']);
        $atten_id           = generate_atten_id();

        //get employee name from attendance table
        $sql = "SELECT * FROM employee_tbl WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $emp_uid);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        foreach ($result as $row) {
        }

        $atten_emp_uid              = $row['user_id'];
        $atten_emp_name             = $row['full_name'];
        $atten_emp_company_name     = $row['company_name'];
        $atten_emp_company_id       = $row['company_id'];
        $atten_emp_department_name  = $row['department_name'];
        $atten_emp_department_id    = $row['department_id'];
        $atten_emp_work_shift       = $row['work_shift'];

        //check if attendance record exist
        $chk_query = "SELECT * FROM attendance_tbl WHERE user_id = '$atten_emp_uid' AND atten_date = '$atten_date'";
        $chk_result = $conn->query($chk_query);
        if ($chk_result) {

            if (mysqli_num_rows($chk_result) > 0) {

                $output['status']  = "error";
                $output['message'] = "Attendance data is already exist on this date";

            }else {

                //if atten status is present
                if ($atten_status == 'Present') {

                    //get all input vars
                    $work_type          = trim($_POST['hd_atten_take_work_type']);
                    $check_in_t         = trim($_POST['hd_take_check_in_t']);
                    $break_status       = trim($_POST['hd_atten_take_break_status']);
                    $break_start_time   = trim($_POST['hd_take_break_start_time']);
                    $break_end_time     = trim($_POST['hd_take_break_end_time']);
                    //$break_end_time     = trim($_POST['take_atten_date_check_out']);
                    $check_out_t        = trim($_POST['hd_take_check_out_t']);
                    $tardy              = trim($_POST['hd_atten_take_tardy']);
                    $early_checkout     = trim($_POST['hd_atten_take_early_checkout']);
                    $attendee_remarks   = trim($_POST['hd_atten_take_attendee_remarks']);

                    //set date collection
                    $date = strtotime($atten_date);

                    $check_in_d     = $atten_date;
                    $pre_check_out_d    = trim($_POST['hd_take_atten_date_check_out']);

                    $check_out_d = '';

                    if (empty($pre_check_out_d ) || is_null($pre_check_out_d)) {
                        $check_out_d = null;
                    }else{
                        $check_out_d = $pre_check_out_d;
                    }


                    $atten_day          =  date('l', $date);
                    $atten_week         =  (int)((date('j', $date) - 1) / 7) + 1;
                    $atten_month        =  date('M', $date);
                    $atten_month_year   =  date('M Y', $date);
                    $atten_year         =  date('Y', $date);


                    //get total hours work
                    $checked_in_time    = strtotime($check_in_t);
                    $break_start        = strtotime($break_start_time);
                    $break_end          = strtotime($break_end_time);
                    $checked_out_time   = strtotime($check_out_t);

                    $work_hours_without_break   = abs($checked_out_time - $checked_in_time);
                    $total_break_hours          = abs($break_end - $break_start);
                    $total_work_hours           = abs($total_break_hours - $work_hours_without_break) / 3600;

                    $total_hours = "";

                    //if user break time is missing
                    if ($break_status == 'No') {
                        $total_hours = round(abs($checked_out_time - $checked_in_time) / 3600,2);
                    }else {
                        $total_hours   = round(abs($total_break_hours - $work_hours_without_break) / 3600,2);
                    }

                    //extra inputs
                    $atten_approve_status = 'Approved';
                    $atten_approved_by = $atten_created_by;
                    $ip_validation  = "Yes";
                    $in_radius      = "Yes";


                    //all set now create the data
                    $sql_insert = "INSERT INTO attendance_tbl (atten_id, user_id, emp_name, company_name, company_id, department_name, department_id, work_shift, check_in_t, break_start_time, break_end_time, break_status, check_out_t, check_in_d, check_out_d, tardy, early_checkout, total_work_hours, atten_status, atten_approve_status, atten_approved_by, work_type, ip_validation, in_radius, attendee_remarks, atten_date, atten_day, atten_week, atten_month, atten_month_year, atten_year) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                    $stmt_insert = $conn->prepare($sql_insert);
                    $stmt_insert->bind_param("sssssssssssssssssssssssssssssss", $atten_id, $atten_emp_uid, $atten_emp_name, $atten_emp_company_name, $atten_emp_company_id, $atten_emp_department_name, $atten_emp_department_id, $atten_emp_work_shift, $check_in_t, $break_start_time, $break_end_time, $break_status, $check_out_t, $atten_date, $pre_check_out_d, $tardy, $early_checkout, $total_work_hours, $atten_status, $atten_approve_status, $atten_approved_by, $work_type, $ip_validation, $in_radius, $attendee_remarks, $atten_date, $atten_day, $atten_week, $atten_month, $atten_month_year, $atten_year);

                    $rc_insert = $stmt_insert->execute();


                    if (false===$rc_insert) {

                        $output['status']  = "error";
                        $output['message'] = "There is an error in database please try again.";

                    }else{

                        $output['status']  = "success";
                        $output['message'] = "Attendance data created successfully.";
                        mysqli_stmt_close($stmt_insert);
                        mysqli_close($conn);

                        $wa_message = "*'New Attendance data created*\n";
                        $wa_message .= "*Created By*: '$atten_created_by'\n";
                        $wa_message .= "*Attendance Of*: '$atten_emp_name'\n";
                        $wa_message .= "*Attendance iD*: '$atten_id'\n";
                        $wa_message .= "*Attendance Date*: '$atten_date'\n";
                        $wa_message .= "*Attendance Status*: '$atten_status'\n";
                        $wa_message .= "____________________\n";
                        send_whatsapp($wa_message);


                    }


                }

                //if atten status is on leave
                if ($atten_status == 'On Leave') {

                    //get all input vars
                    $leave_type     = trim($_POST['hd_atten_take_leave_type']);
                    $paid_leave     = trim($_POST['hd_atten_take_paid_leave']);
                    $leave_remarks  = trim($_POST['hd_atten_take_leave_remarks']);

                    //set date collection
                    $date = strtotime($atten_date);

                    $atten_day          =  date('l', $date);
                    $atten_week         =  (int)((date('j', $date) - 1) / 7) + 1;
                    $atten_month        =  date('M', $date);
                    $atten_month_year   =  date('M Y', $date);
                    $atten_year         =  date('Y', $date);


                    //extra inputs
                    $atten_approve_status = 'Approved';
                    $atten_approved_by    = $atten_created_by;

                    //all set now create the data
                    $sql_insert = "INSERT INTO attendance_tbl (atten_id, user_id, emp_name, company_name, company_id, department_name, department_id, work_shift, atten_status, atten_approve_status, atten_approved_by, leave_type, paid_leave, leave_remarks, atten_date, atten_day, atten_week, atten_month, atten_month_year, atten_year) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                    $stmt_insert = $conn->prepare($sql_insert);
                    $stmt_insert->bind_param("ssssssssssssssssssss", $atten_id, $atten_emp_uid, $atten_emp_name, $atten_emp_company_name, $atten_emp_company_id, $atten_emp_department_name, $atten_emp_department_id, $atten_emp_work_shift, $atten_status, $atten_approve_status, $atten_approved_by, $leave_type, $paid_leave, $leave_remarks, $atten_date, $atten_day, $atten_week, $atten_month, $atten_month_year, $atten_year);

                    $rc_insert = $stmt_insert->execute();


                    if (false===$rc_insert) {

                        $output['status']  = "error";
                        $output['message'] = "There is an error in database please try again.";

                    }else{

                        $output['status']  = "success";
                        $output['message'] = "Attendance data created successfully.";
                        mysqli_stmt_close($stmt_insert);
                        mysqli_close($conn);

                        $wa_message = "*'New attendance data created*\n";
                        $wa_message .= "*Created By*: '$atten_created_by'\n";
                        $wa_message .= "*Attendance Of*: '$atten_emp_name'\n";
                        $wa_message .= "*Attendance iD*: '$atten_id'\n";
                        $wa_message .= "*Attendance Date*: '$atten_date'\n";
                        $wa_message .= "*Attendance Status*: '$atten_status'\n";
                        $wa_message .= "____________________\n";
                        send_whatsapp($wa_message);


                    }

                }

                //if atten status is absent
                if ($atten_status == 'Absent') {

                    //get all input vars
                    $attendee_remarks  = trim($_POST['hd_atten_take_absent_attendee_remarks']);

                    //set date collection
                    $date = strtotime($atten_date);

                    $atten_day          =  date('l', $date);
                    $atten_week         =  (int)((date('j', $date) - 1) / 7) + 1;
                    $atten_month        =  date('M', $date);
                    $atten_month_year   =  date('M Y', $date);
                    $atten_year         =  date('Y', $date);


                    //extra inputs
                    $atten_approve_status = 'Approved';
                    $atten_approved_by    = $atten_created_by;

                    //all set now create the data
                    $sql_insert = "INSERT INTO attendance_tbl (atten_id, user_id, emp_name, company_name, company_id, department_name, department_id, work_shift, atten_status, atten_approve_status, atten_approved_by, attendee_remarks, atten_date, atten_day, atten_week, atten_month, atten_month_year, atten_year) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                    $stmt_insert = $conn->prepare($sql_insert);
                    $stmt_insert->bind_param("ssssssssssssssssss", $atten_id, $atten_emp_uid, $atten_emp_name, $atten_emp_company_name, $atten_emp_company_id, $atten_emp_department_name, $atten_emp_department_id, $atten_emp_work_shift, $atten_status, $atten_approve_status, $atten_approved_by, $attendee_remarks, $atten_date, $atten_day, $atten_week, $atten_month, $atten_month_year, $atten_year);

                    $rc_insert = $stmt_insert->execute();


                    if (false===$rc_insert) {

                        $output['status']  = "error";
                        $output['message'] = "There is an error in database please try again.";

                    }else{

                        $output['status']  = "success";
                        $output['message'] = "Attendance data created successfully.";
                        mysqli_stmt_close($stmt_insert);
                        mysqli_close($conn);

                        $wa_message = "*'New attendance data created*\n";
                        $wa_message .= "*Created By*: '$atten_created_by'\n";
                        $wa_message .= "*Attendance Of*: '$atten_emp_name'\n";
                        $wa_message .= "*Attendance iD*: '$atten_id'\n";
                        $wa_message .= "*Attendance Date*: '$atten_date'\n";
                        $wa_message .= "*Attendance Status*: '$atten_status'\n";
                        $wa_message .= "____________________\n";
                        send_whatsapp($wa_message);


                    }

                }

                //if atten status is weekend
                if ($atten_status == 'Weekend') {

                    //get all input vars
                    $attendee_remarks  = trim($_POST['hd_atten_take_weekend_attendee_remarks']);

                    //set date collection
                    $date = strtotime($atten_date);

                    $atten_day          =  date('l', $date);
                    $atten_week         =  (int)((date('j', $date) - 1) / 7) + 1;
                    $atten_month        =  date('M', $date);
                    $atten_month_year   =  date('M Y', $date);
                    $atten_year         =  date('Y', $date);


                    //extra inputs
                    $atten_approve_status = 'Approved';
                    $atten_approved_by    = $atten_created_by;

                    //all set now create the data
                    $sql_insert = "INSERT INTO attendance_tbl (atten_id, user_id, emp_name, company_name, company_id, department_name, department_id, work_shift, atten_status, atten_approve_status, atten_approved_by, attendee_remarks, atten_date, atten_day, atten_week, atten_month, atten_month_year, atten_year) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                    $stmt_insert = $conn->prepare($sql_insert);
                    $stmt_insert->bind_param("ssssssssssssssssss", $atten_id, $atten_emp_uid, $atten_emp_name, $atten_emp_company_name, $atten_emp_company_id, $atten_emp_department_name, $atten_emp_department_id, $atten_emp_work_shift, $atten_status, $atten_approve_status, $atten_approved_by, $attendee_remarks, $atten_date, $atten_day, $atten_week, $atten_month, $atten_month_year, $atten_year);

                    $rc_insert = $stmt_insert->execute();


                    if (false===$rc_insert) {

                        $output['status']  = "error";
                        $output['message'] = "There is an error in database please try again.";

                    }else{

                        $output['status']  = "success";
                        $output['message'] = "Attendance data created successfully.";
                        mysqli_stmt_close($stmt_insert);
                        mysqli_close($conn);

                        $wa_message = "*'New attendance data created*\n";
                        $wa_message .= "*Created By*: '$atten_created_by'\n";
                        $wa_message .= "*Attendance Of*: '$atten_emp_name'\n";
                        $wa_message .= "*Attendance iD*: '$atten_id'\n";
                        $wa_message .= "*Attendance Date*: '$atten_date'\n";
                        $wa_message .= "*Attendance Status*: '$atten_status'\n";
                        $wa_message .= "____________________\n";
                        send_whatsapp($wa_message);


                    }

                }


                //if atten status is holiday
                if ($atten_status == 'Holiday') {

                    //get all input vars
                    $holiday_name     = trim($_POST['hd_take_atten_holiday_name']);
                    $holiday_paid     = trim($_POST['hd_atten_take_paid_holiday']);
                    $attendee_remarks = trim($_POST['hd_atten_take_holiday_attendee_remarks']);

                    //set date collection
                    $date = strtotime($atten_date);

                    $atten_day          =  date('l', $date);
                    $atten_week         =  (int)((date('j', $date) - 1) / 7) + 1;
                    $atten_month        =  date('M', $date);
                    $atten_month_year   =  date('M Y', $date);
                    $atten_year         =  date('Y', $date);


                    //extra inputs
                    $atten_approve_status = 'Approved';
                    $atten_approved_by    = $atten_created_by;

                    //all set now create the data
                    $sql_insert = "INSERT INTO attendance_tbl (atten_id, user_id, emp_name, company_name, company_id, department_name, department_id, work_shift, atten_status, atten_approve_status, atten_approved_by, holiday_name, holiday_paid, attendee_remarks, atten_date, atten_day, atten_week, atten_month, atten_month_year, atten_year) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                    $stmt_insert = $conn->prepare($sql_insert);
                    $stmt_insert->bind_param("ssssssssssssssssssss", $atten_id, $atten_emp_uid, $atten_emp_name, $atten_emp_company_name, $atten_emp_company_id, $atten_emp_department_name, $atten_emp_department_id, $atten_emp_work_shift, $atten_status, $atten_approve_status, $atten_approved_by, $holiday_name, $holiday_paid, $leave_remarks, $atten_date, $atten_day, $atten_week, $atten_month, $atten_month_year, $atten_year);

                    $rc_insert = $stmt_insert->execute();


                    if (false===$rc_insert) {

                        $output['status']  = "error";
                        $output['message'] = "There is an error in database please try again.";

                    }else{

                        $output['status']  = "success";
                        $output['message'] = "Attendance data created successfully.";
                        mysqli_stmt_close($stmt_insert);
                        mysqli_close($conn);

                        $wa_message = "*'New attendance data created*\n";
                        $wa_message .= "*Created By*: '$atten_created_by'\n";
                        $wa_message .= "*Attendance Of*: '$atten_emp_name'\n";
                        $wa_message .= "*Attendance iD*: '$atten_id'\n";
                        $wa_message .= "*Attendance Date*: '$atten_date'\n";
                        $wa_message .= "*Attendance Status*: '$atten_status'\n";
                        $wa_message .= "____________________\n";
                        send_whatsapp($wa_message);


                    }

                }


            }

        }else {

            //echo 'Error: ' . mysqli_error();
            $output['status']  = "error";
            $output['message'] = 'Error: ' . mysqli_error();

        }
        //end check if attendance record exist




    }else {

        $output['status']  = "error";
        $output['message'] = "Access denied! you don't have a permission.";

    }


}else {
    $output['status']  = "error";
    $output['message'] = "Somthing went wrong please try agian";
}
echo json_encode($output);
?>

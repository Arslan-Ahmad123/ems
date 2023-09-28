<?php
//process-hd-edit-atten-form.php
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


    if (module_permission($conn, 'update_col', 'Attendance Module')) {

        $atten_status   = $_POST['hd_atten_edit_status'];
        $atten_edit_by  = trim($_POST['hd_atten_edit_by']);
        $atten_id       = trim($_POST['hd_edit_atten_id']);

        //get employee name from attendance table
        $sql = "SELECT * FROM attendance_tbl WHERE atten_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $atten_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        foreach ($result as $row) {
        }

        $atten_emp_name = $row['emp_name'];



        //if atten status is present
        if ($atten_status == 'Present') {

            //get all input vars
            $work_type          = trim($_POST['hd_atten_edit_work_type']);
            $atten_date         = trim($_POST['hd_edit_atten_date']);
            $check_in_t         = trim($_POST['hd_edit_check_in_t']);
            $break_status       = trim($_POST['hd_atten_edit_break_status']);
            $break_start_time   = trim($_POST['hd_edit_break_start_time']);
            $break_end_time     = trim($_POST['hd_edit_break_end_time']);
            $check_out_t        = trim($_POST['hd_edit_check_out_t']);
            $tardy              = trim($_POST['hd_atten_edit_tardy']);
            $early_checkout     = trim($_POST['hd_atten_edit_early_checkout']);
            $attendee_remarks   = trim($_POST['hd_atten_edit_attendee_remarks']);

            //set date collection
            $date = strtotime($atten_date);

            $check_in_d     = $atten_date;
            $pre_check_out_d    = trim($_POST['hd_edit_atten_date_check_out']);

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
            $atten_approved_by = $atten_edit_by;
            $ip_validation  = "Yes";
            $in_radius      = "Yes";

            //all set now update the data
            $sql_update = "UPDATE attendance_tbl SET check_in_t = ?, break_start_time = ?, break_end_time = ?, break_status = ?, check_out_t = ?, check_in_d = ?, check_out_d = ?, tardy = ?, early_checkout = ?, total_work_hours = ?, atten_status = ?, atten_approve_status = ?, atten_approved_by = ?, work_type = ?, ip_validation = ?, in_radius = ?, attendee_remarks = ?, atten_date = ?, atten_day = ?, atten_week = ?, atten_month = ?, atten_month_year = ?, atten_year = ? WHERE atten_id = ?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("ssssssssssssssssssssssss", $check_in_t, $break_start_time, $break_end_time, $break_status, $check_out_t, $check_in_d, $check_out_d, $tardy, $early_checkout, $total_hours, $atten_status, $atten_approve_status, $atten_approved_by, $work_type, $ip_validation, $in_radius, $attendee_remarks, $atten_date, $atten_day, $atten_week, $atten_month, $atten_month_year, $atten_year, $atten_id);

            $rc_update = $stmt_update->execute();

            if (false===$rc_update) {

                $output['status']  = "error";
                $output['message'] = "There is an error in database please try again.";

            }else{

                $output['status']  = "success";
                $output['message'] = "Attendance data updated successfully.";
                mysqli_stmt_close($stmt_update);
                mysqli_close($conn);

                $wa_message = "*'Attendance data updated*\n";
                $wa_message .= "*Edit By*: '$atten_edit_by'\n";
                $wa_message .= "*Attendance Of*: '$atten_emp_name'\n";
                $wa_message .= "*Attendance iD*: '$atten_id'\n";
                $wa_message .= "____________________\n";
                send_whatsapp($wa_message);


            }


        }

        //if atten status is On Leave
        if ($atten_status == 'On Leave') {

            //get all input vars
            $leave_type     = trim($_POST['hd_atten_edit_leave_type']);
            $paid_leave     = trim($_POST['hd_atten_edit_paid_leave']);
            $atten_date     = trim($_POST['hd_edit_leave_atten_date']);
            $leave_remarks  = trim($_POST['hd_atten_edit_leave_remarks']);


            //set date collection
            $date = strtotime($atten_date);

            $atten_day          =  date('l', $date);
            $atten_week         =  (int)((date('j', $date) - 1) / 7) + 1;
            $atten_month        =  date('M', $date);
            $atten_month_year   =  date('M Y', $date);
            $atten_year         =  date('Y', $date);

            //extra inputs
            $atten_approve_status = 'Approved';
            $atten_approved_by = $atten_edit_by;
            $ip_validation  = "Yes";
            $in_radius      = "Yes";

            //all set now update the data
            $sql_update = "UPDATE attendance_tbl SET atten_status = ?, atten_approve_status = ?, atten_approved_by = ?, leave_type = ?, paid_leave = ?, leave_remarks = ?, atten_date = ?, atten_day = ?, atten_week = ?, atten_month = ?, atten_month_year = ?, atten_year = ? WHERE atten_id = ?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("sssssssssssss", $atten_status, $atten_approve_status, $atten_approved_by, $leave_type, $paid_leave, $leave_remarks, $atten_date, $atten_day, $atten_week, $atten_month, $atten_month_year, $atten_year, $atten_id);

            $rc_update = $stmt_update->execute();

            if (false===$rc_update) {

                $output['status']  = "error";
                $output['message'] = "There is an error in database please try again.";

            }else{

                $output['status']  = "success";
                $output['message'] = "Attendance data updated successfully.";
                mysqli_stmt_close($stmt_update);
                mysqli_close($conn);

                $wa_message = "*'Attendance data updated*\n";
                $wa_message .= "*Edit By*: '$atten_edit_by'\n";
                $wa_message .= "*Attendance Of*: '$atten_emp_name'\n";
                $wa_message .= "*Attendance iD*: '$atten_id'\n";
                $wa_message .= "____________________\n";
                send_whatsapp($wa_message);


            }

        }

        //if atten status is Absent
        if ($atten_status == 'Absent') {

            //get all input vars
            $atten_date         = trim($_POST['hd_edit_absent_atten_date']);
            $attendee_remarks   = trim($_POST['hd_atten_edit_absent_attendee_remarks']);

            //set date collection
            $date = strtotime($atten_date);

            //$check_in_d     = $atten_date;
            //$check_out_d    = trim($_POST['edit_atten_date_check_out']);


            $atten_day          =  date('l', $date);
            $atten_week         =  (int)((date('j', $date) - 1) / 7) + 1;
            $atten_month        =  date('M', $date);
            $atten_month_year   =  date('M Y', $date);
            $atten_year         =  date('Y', $date);

            //extra inputs
            $atten_approve_status = 'Approved';
            $atten_approved_by = $atten_edit_by;
            $ip_validation  = "Yes";
            $in_radius      = "Yes";

            //all set now update the data
            $sql_update = "UPDATE attendance_tbl SET atten_status = ?, atten_approve_status = ?, atten_approved_by = ?, attendee_remarks = ?, atten_date = ?, atten_day = ?, atten_week = ?, atten_month = ?, atten_month_year = ?, atten_year = ? WHERE atten_id = ?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("sssssssssss", $atten_status, $atten_approve_status, $atten_approved_by, $attendee_remarks, $atten_date, $atten_day, $atten_week, $atten_month, $atten_month_year, $atten_year, $atten_id);

            $rc_update = $stmt_update->execute();

            if (false===$rc_update) {

                $output['status']  = "error";
                $output['message'] = "There is an error in database please try again.";

            }else{

                $output['status']  = "success";
                $output['message'] = "Attendance data updated successfully.";
                mysqli_stmt_close($stmt_update);
                mysqli_close($conn);

                $wa_message = "*'Attendance data updated*\n";
                $wa_message .= "*Edit By*: '$atten_edit_by'\n";
                $wa_message .= "*Attendance Of*: '$atten_emp_name'\n";
                $wa_message .= "*Attendance iD*: '$atten_id'\n";
                $wa_message .= "____________________\n";
                send_whatsapp($wa_message);


            }




        }

        //if atten status is Weekend
        if ($atten_status == 'Weekend') {

            //get all input vars
            $atten_date         = trim($_POST['hd_edit_weekend_atten_date']);
            $attendee_remarks   = trim($_POST['hd_atten_edit_weekend_attendee_remarks']);

            //set date collection
            $date = strtotime($atten_date);

            $atten_day          =  date('l', $date);
            $atten_week         =  (int)((date('j', $date) - 1) / 7) + 1;
            $atten_month        =  date('M', $date);
            $atten_month_year   =  date('M Y', $date);
            $atten_year         =  date('Y', $date);

            //extra inputs
            $atten_approve_status = 'Approved';
            $atten_approved_by = $atten_edit_by;
            $ip_validation  = "Yes";
            $in_radius      = "Yes";

            //all set now update the data
            $sql_update = "UPDATE attendance_tbl SET atten_status = ?, atten_approve_status = ?, atten_approved_by = ?, attendee_remarks = ?, atten_date = ?, atten_day = ?, atten_week = ?, atten_month = ?, atten_month_year = ?, atten_year = ? WHERE atten_id = ?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("sssssssssss", $atten_status, $atten_approve_status, $atten_approved_by, $attendee_remarks, $atten_date, $atten_day, $atten_week, $atten_month, $atten_month_year, $atten_year, $atten_id);

            $rc_update = $stmt_update->execute();

            if (false===$rc_update) {

                $output['status']  = "error";
                $output['message'] = "There is an error in database please try again.";

            }else{

                $output['status']  = "success";
                $output['message'] = "Attendance data updated successfully.";
                mysqli_stmt_close($stmt_update);
                mysqli_close($conn);

                $wa_message = "*'Attendance data updated*\n";
                $wa_message .= "*Edit By*: '$atten_edit_by'\n";
                $wa_message .= "*Attendance Of*: '$atten_emp_name'\n";
                $wa_message .= "*Attendance iD*: '$atten_id'\n";
                $wa_message .= "____________________\n";
                send_whatsapp($wa_message);


            }




        }

        //if atten status is Holiday
        if ($atten_status == 'Holiday') {

            //get all input vars
            $holiday_name       = trim($_POST['hd_edit_atten_holiday_name']);
            $holiday_paid       = trim($_POST['hd_atten_edit_paid_holiday']);
            $atten_date         = trim($_POST['hd_edit_atten_holiday_date']);
            $attendee_remarks   = trim($_POST['hd_atten_edit_holiday_attendee_remarks']);

            //set date collection
            $date = strtotime($atten_date);

            $atten_day          =  date('l', $date);
            $atten_week         =  (int)((date('j', $date) - 1) / 7) + 1;
            $atten_month        =  date('M', $date);
            $atten_month_year   =  date('M Y', $date);
            $atten_year         =  date('Y', $date);

            //extra inputs
            $atten_approve_status = 'Approved';
            $atten_approved_by = $atten_edit_by;
            $ip_validation  = "Yes";
            $in_radius      = "Yes";

            //all set now update the data
            $sql_update = "UPDATE attendance_tbl SET atten_status = ?, atten_approve_status = ?, atten_approved_by = ?, holiday_name = ?, holiday_paid = ?, attendee_remarks = ?, atten_date = ?, atten_day = ?, atten_week = ?, atten_month = ?, atten_month_year = ?, atten_year = ? WHERE atten_id = ?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("sssssssssssss", $atten_status, $atten_approve_status, $atten_approved_by, $holiday_name, $holiday_paid, $attendee_remarks, $atten_date, $atten_day, $atten_week, $atten_month, $atten_month_year, $atten_year, $atten_id);

            $rc_update = $stmt_update->execute();

            if (false===$rc_update) {

                $output['status']  = "error";
                $output['message'] = "There is an error in database please try again.";

            }else{

                $output['status']  = "success";
                $output['message'] = "Attendance data updated successfully.";
                mysqli_stmt_close($stmt_update);
                mysqli_close($conn);

                $wa_message = "*'Attendance data updated*\n";
                $wa_message .= "*Edit By*: '$atten_edit_by'\n";
                $wa_message .= "*Attendance Of*: '$atten_emp_name'\n";
                $wa_message .= "*Attendance iD*: '$atten_id'\n";
                $wa_message .= "____________________\n";
                send_whatsapp($wa_message);


            }




        }




    }else{
        $output['status']  = "error";
        $output['message'] = "Access denied! you don't have a permission.";
    }



}else{
    $output['status']  = "error";
    $output['message'] = "Somthing went wrong please try agian";
}

echo json_encode($output);


?>

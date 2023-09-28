<?php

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

    //get emp details
    $full_name          = get_emp_data($conn, $_SESSION['UseriD'], 'full_name');
    $company_name       = get_emp_data($conn, $_SESSION['UseriD'], 'company_name');
    $department_name    = get_emp_data($conn, $_SESSION['UseriD'], 'department_name');
    $designation        = get_emp_data($conn, $_SESSION['UseriD'], 'designation');
    $work_shift         = get_emp_data($conn, $_SESSION['UseriD'], 'work_shift');
    $shift_end_time     = new DateTime(get_emp_data($conn, $_SESSION['UseriD'], 'shift_end_time'));


    if ($work_shift == 'First Shift') {

        $ses_user_id        = $_SESSION['UseriD'];
        $check_out_remarks  = $_POST['check_out_remarks'];

        $current_time     =  $default_timezone->format('H:i:s');
        $current_date     =  $default_timezone->format('Y-m-d');

        $atten_date         = $current_date;
        $check_out_t        = $current_time;
        $check_out_d        = $current_date;

        $early_checkout = "";

        //$ShiftEnd  = new DateTime(get_emp_data($conn, $_SESSION['UseriD'], 'shift_end_time'));

        $current_check_out_time = new DateTime($check_out_t);

        if ($current_check_out_time < $shift_end_time) {
            $early_checkout = "Yes";
         }  else {
            $early_checkout = "No";
         }

        //get total hours


        $sql = "SELECT check_in_t, break_start_time, break_end_time, atten_date FROM attendance_tbl WHERE user_id = ? AND atten_date = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $param_user_id, $param_atten_date);
        $param_user_id 		= $ses_user_id;
        $param_atten_date 	    = $atten_date;
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        mysqli_stmt_bind_result($stmt, $check_in_t, $break_start_time, $break_end_time, $atten_date);
        mysqli_stmt_fetch($stmt);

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
        if (empty($break_start_time) || empty($break_end_time) || $break_start_time == null || $break_end_time == null) {

            //show time without break
            //check , check in and check out time
            if (empty($check_in_t) || empty($check_out_t) || $check_in_t == null || $check_out_t == null) {
                $total_hours  = 'Data not available';
            }else {
                $total_hours = round(abs($checked_out_time - $checked_in_time) / 3600,2);
            }

        }else {

            //show total hours with break
            if (empty($check_in_t) || empty($check_out_t) || $check_in_t == null || $check_out_t == null) {
                $total_hours  = 'Data not available';
            }else {
                $total_hours   = round(abs($total_break_hours - $work_hours_without_break) / 3600,2);
            }
        }

        //end get total hours work

        $public_ip = getUserIP();
        //validate ip
        $ip_query = "SELECT ip_address FROM valid_ips_tbls WHERE ip_address IN ('$public_ip')";
        $ip_statement = $conn->prepare($ip_query);
        $ip_statement->execute();
        $ip_resultSet = $ip_statement->get_result()->fetch_all(MYSQLI_ASSOC);
        foreach ($ip_resultSet as $ipRow) {
        }

        if(empty($ipRow['ip_address'])){
            $ip_validation = "No";
            $suspicious_atten = "Yes";
        }else {
            $ip_validation = "Yes";
            $suspicious_atten = "No";
        }



        //prepare sql statment
        $sql = "UPDATE attendance_tbl SET `check_out_t` = ?, `check_out_d` = ?, `early_checkout` = ?, `total_work_hours` = ?, `public_ip` = ?, `ip_validation` = ?, `check_out_remarks` = ? WHERE `user_id` = ? AND `atten_date` = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssss", $check_out_t, $check_out_d, $early_checkout, $total_hours, $public_ip, $ip_validation, $check_out_remarks, $ses_user_id, $atten_date);
        $rc = $stmt->execute();

        if (false===$rc) {

            $output['status']  = "error";
            $output['message'] = htmlspecialchars($stmt->error);

        }else {


            $output['status']  = "success";
            $output['message'] = "Your check-out of shift completed";
            $wa_message = "*'$full_name' Checked-Out*\n";
            $wa_message .= "*User iD*: '$ses_user_id'\n";
            $wa_message .= "*Company*: '$company_name'\n";
            $wa_message .= "*Department*: '$department_name'\n";
            $wa_message .= "*Designation*: '$designation'\n";
            $wa_message .= "*Shift*: '$work_shift'\n";
            $wa_message .= "____________________\n";
            $wa_message .= "*Check-out Time:* '$check_out_t'\n";
            send_whatsapp($wa_message);


        }


    }

    if ($work_shift == 'Second Shift') {

        $ses_user_id        = $_SESSION['UseriD'];
        $check_out_remarks  = $_POST['check_out_remarks'];

        $current_time     =  $default_timezone->format('H:i:s');
        $current_date     =  $default_timezone->format('Y-m-d');

        $atten_date         = $current_date;
        $check_out_t        = $current_time;
        $check_out_d        = $current_date;

        $early_checkout = "";

        //$ShiftEnd  = new DateTime(get_emp_data($conn, $_SESSION['UseriD'], 'shift_end_time'));

        $current_check_out_time = new DateTime($check_out_t);

        if ($current_check_out_time < $shift_end_time) {
            $early_checkout = "Yes";
         }  else {
            $early_checkout = "No";
         }

        //get total hours


        $sql = "SELECT check_in_t, break_start_time, break_end_time, atten_date FROM attendance_tbl WHERE user_id = ? AND atten_date = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $param_user_id, $param_atten_date);
        $param_user_id 		= $ses_user_id;
        $param_atten_date 	    = $atten_date;
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        mysqli_stmt_bind_result($stmt, $check_in_t, $break_start_time, $break_end_time, $atten_date);
        mysqli_stmt_fetch($stmt);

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
        if (empty($break_start_time) || empty($break_end_time) || $break_start_time == null || $break_end_time == null) {

            //show time without break
            //check , check in and check out time
            if (empty($check_in_t) || empty($check_out_t) || $check_in_t == null || $check_out_t == null) {
                $total_hours  = 'Data not available';
            }else {
                $total_hours = round(abs($checked_out_time - $checked_in_time) / 3600,2);
            }

        }else {

            //show total hours with break
            if (empty($check_in_t) || empty($check_out_t) || $check_in_t == null || $check_out_t == null) {
                $total_hours  = 'Data not available';
            }else {
                $total_hours   = round(abs($total_break_hours - $work_hours_without_break) / 3600,2);
            }
        }

        //end get total hours work

        $public_ip = getUserIP();
        //validate ip
        $ip_query = "SELECT ip_address FROM valid_ips_tbls WHERE ip_address IN ('$public_ip')";
        $ip_statement = $conn->prepare($ip_query);
        $ip_statement->execute();
        $ip_resultSet = $ip_statement->get_result()->fetch_all(MYSQLI_ASSOC);
        foreach ($ip_resultSet as $ipRow) {
        }

        if(empty($ipRow['ip_address'])){
            $ip_validation = "No";
            $suspicious_atten = "Yes";
        }else {
            $ip_validation = "Yes";
            $suspicious_atten = "No";
        }

        //get last chunk data
        $chunk_sql = "SELECT id, chunk_uid, chunk_date, chunk_json_data, created_at FROM chunk_attendance WHERE chunk_uid = ? ORDER BY id DESC LIMIT 1";
        $chunk_stmt = mysqli_prepare($conn, $chunk_sql);
        mysqli_stmt_bind_param($chunk_stmt, "s", $param_user_id);
        $param_user_id 		= $ses_user_id;
        mysqli_stmt_execute($chunk_stmt);
        mysqli_stmt_store_result($chunk_stmt);
        mysqli_stmt_bind_result($chunk_stmt, $chunk_id, $chunk_uid, $chunk_date, $chunk_json_data, $created_at);
        mysqli_stmt_fetch($chunk_stmt);


        if (mysqli_stmt_num_rows($chunk_stmt) == 0) {

            $output['status']  = "error";
            $output['message'] = "There is an error in attendance data please contact with admin or department head";
            echo json_encode($output);
            exit;

        } elseif (mysqli_stmt_num_rows($chunk_stmt) == 1) {

            //check if chunk data is not old
            $atten_chunk_data = json_decode($chunk_json_data, true);
            foreach ($atten_chunk_data as $chunk) {
            }

            $chunk_atten_date   = $chunk['ATTENDANCE_DATE'];
            $chunk_atten_status = $chunk['ATTEN_STATUS'];
            $atten_id           = $chunk['ATTEN_ID'];

            if(strtotime($chunk_atten_date) < strtotime('-2 day')){

                $output['status']  = "error";
                $output['message'] = "There is an error in attendance data please contact with admin or department head";
                echo json_encode($output);
                exit;

            } elseif ($current_date >= $chunk_atten_date) {


                //prepare sql statment
                $sql = "UPDATE attendance_tbl SET `check_out_t` = ?, `check_out_d` = ?, `early_checkout` = ?, `total_work_hours` = ?, `public_ip` = ?, `ip_validation` = ?, `check_out_remarks` = ? WHERE `user_id` = ? AND `atten_id` = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssssssss", $check_out_t, $check_out_d, $early_checkout, $total_hours, $public_ip, $ip_validation, $check_out_remarks, $ses_user_id, $atten_id);
                $rc = $stmt->execute();

                if (false===$rc) {

                    $output['status']  = "error";
                    $output['message'] = htmlspecialchars($stmt->error);

                }else {


                    $output['status']  = "success";
                    $output['message'] = "Your check-out of shift completed";
                    $wa_message = "*'$full_name' Checked-Out*\n";
                    $wa_message .= "*User iD*: '$ses_user_id'\n";
                    $wa_message .= "*Company*: '$company_name'\n";
                    $wa_message .= "*Department*: '$department_name'\n";
                    $wa_message .= "*Designation*: '$designation'\n";
                    $wa_message .= "*Shift*: '$work_shift'\n";
                    $wa_message .= "____________________\n";
                    $wa_message .= "*Check-out Time:* '$check_out_t'\n";
                    send_whatsapp($wa_message);

                    //empty chunk
                    //clear all previous chunk data
                    $delete_chunk_stmt = $conn->prepare("DELETE FROM chunk_attendance WHERE chunk_uid=?");
                    $delete_chunk_stmt->bind_param("s", $ses_user_id);
                    $delete_chunk_stmt->execute();


                }


            }else {

                $output['status']  = "error";
                $output['message'] = "There is an error in attendance data please contact with admin or department head";
                echo json_encode($output);
                exit;

            }

        }


    }

}

echo json_encode($output);

?>

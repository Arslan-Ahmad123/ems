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
    $company_id         = get_emp_data($conn, $_SESSION['UseriD'], 'company_id');
    $department_name    = get_emp_data($conn, $_SESSION['UseriD'], 'department_name');
    $department_id      = get_emp_data($conn, $_SESSION['UseriD'], 'department_id');
    $designation        = get_emp_data($conn, $_SESSION['UseriD'], 'designation');
    $work_shift         = get_emp_data($conn, $_SESSION['UseriD'], 'work_shift');
    $shift_start_time   = new DateTime(get_emp_data($conn, $_SESSION['UseriD'], 'shift_start_time'));

    if ($work_shift == 'First Shift') {

        //get required post vars
        $ses_user_id            = $_SESSION['UseriD'];
        $atten_status           = $_POST['atten_status'];
        $work_type              = $_POST['work_type'];
        $atten_approve_status   = "Pending";

        //set time date
        $current_time           =  $default_timezone->format('H:i:s');
        $current_date           =  $default_timezone->format('Y-m-d');
        $atten_day              =  $default_timezone->format('l');
        $atten_week             =  (int)(($default_timezone->format('j') - 1) / 7) + 1;
        $atten_month            =  $default_timezone->format('M');
        $atten_month_year       =  $default_timezone->format('M Y');
        $atten_year             =  $default_timezone->format('Y');

        $atten_date = $current_date;

        //if attendance status is Present
        if ($_POST['atten_status'] == "Present") {

            //if work type is on board
            if ($work_type == "OnBoard") {

                $check_in_t = $current_time;
                $check_in_d = $current_date;
                $ip_validation = "";
                $suspicious_atten = "";
                $latitude  = $_POST['chk_hid_latitude'];
                $longitude = $_POST['chk_hid_longitude'];
                $in_radius = "";
                $tardy = "";
                $attendee_remarks = $_POST['attendee_remarks'];

                $public_ip = getUserIP();
                $atten_id = generate_atten_id();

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

                if (!empty($latitude)) {

                    $radius= getDistance(31.4641787, 74.285558, $latitude, $longitude);
                    if ($radius < 0.3) {
                        $in_radius = "Yes";
                    } else {
                        $in_radius = "No";
                    }

                }else {
                    $in_radius = "No";
                }


                //$shift_start_time     = new DateTime(get_emp_data($conn, $_SESSION['UseriD'], 'shift_start_time'));
                $current_check_in_time = new DateTime($check_in_t);


                if ($current_check_in_time  > $shift_start_time) {
                    $tardy = "Yes";
                }  else {
                    $tardy = "No";
                }

                //before check in check if user already checked in
                $sql_check_atten = "SELECT id FROM attendance_tbl WHERE user_id = ? AND atten_date = ?";
                $stmt_check_atten = mysqli_prepare($conn, $sql_check_atten);
                mysqli_stmt_bind_param($stmt_check_atten, "ss", $ses_user_id, $atten_date);
                mysqli_stmt_execute($stmt_check_atten);
                mysqli_stmt_store_result($stmt_check_atten);
                if(mysqli_stmt_num_rows($stmt_check_atten) == 1){
                    $output['status']  = "error";
                    $output['message'] = "You have already checked in , if something wrong contact with department head";
                    echo json_encode($output);
                    exit;
                }


                //now insert data
                $sql_ins  = "INSERT INTO attendance_tbl (atten_id, user_id, emp_name, company_name, company_id, department_name, department_id, work_shift, check_in_t, check_in_d, tardy, atten_status, atten_approve_status, work_type, public_ip, ip_validation, latitude, longitude, in_radius, suspicious_atten, attendee_remarks, atten_date, atten_day, atten_week, atten_month, atten_month_year, atten_year) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                $stmt_ins = $conn->prepare($sql_ins);
                $stmt_ins->bind_param("sssssssssssssssssssssssssss", $atten_id, $ses_user_id, $full_name, $company_name, $company_id, $department_name, $department_id, $work_shift, $check_in_t, $check_in_d, $tardy, $atten_status, $atten_approve_status, $work_type, $public_ip, $ip_validation, $latitude, $longitude, $in_radius, $suspicious_atten, $attendee_remarks, $atten_date, $atten_day, $atten_week, $atten_month, $atten_month_year, $atten_year);

                if ($stmt_ins->execute()) {

                    $output['status']  = "success";
                    $output['message'] = "Your check-in for mark attendance success, your attendance is pending for approval. Note: Plz remember to check-out on shift off to complete your today attendance";
                    $wa_message = "*'$full_name' Checked-in*\n";
                    $wa_message .= "*User iD*: '$ses_user_id'\n";
                    $wa_message .= "*Company*: '$company_name'\n";
                    $wa_message .= "*Department*: '$department_name'\n";
                    $wa_message .= "*Designation*: '$designation'\n";
                    $wa_message .= "*Shift*: '$work_shift'\n";
                    $wa_message .= "____________________\n";
                    $wa_message .= "*Check-in Time:* '$check_in_t'\n";
                    $wa_message .= "*Work Type:* '$work_type'\n";
                    $wa_message .= "*Tardy:* '$tardy'\n";
                    $wa_message .= "*Valid iP:* '$ip_validation'\n";
                    $wa_message .= "*In Radius:* '$in_radius'\n";
                    send_whatsapp($wa_message);

                }else {
                    $output['status']  = "error";
                    $output['message'] = "There is an error in database please try again.";
                }
            }//end if work type is on board

            //if work type is WFH
            if ($work_type == "WFH") {

                $check_in_t = $current_time;
                $check_in_d = $current_date;
                $tardy = "";
                $attendee_remarks = $_POST['attendee_remarks'];

                //$OFFICETIME  = new DateTime(get_emp_data($conn, $_SESSION['UseriD'], 'shift_start_time'));
                //$CURRENTTIME = new DateTime($check_in_t);
                $current_check_in_time = new DateTime($check_in_t);

                $atten_id = generate_atten_id();


                if ($current_check_in_time  > $shift_start_time) {
                    $tardy = "Yes";
                }  else {
                    $tardy = "No";
                }

                //before check in check if user already checked in
                $sql_check_atten = "SELECT id FROM attendance_tbl WHERE user_id = ? AND atten_date = ?";
                $stmt_check_atten = mysqli_prepare($conn, $sql_check_atten);
                mysqli_stmt_bind_param($stmt_check_atten, "ss", $ses_user_id, $atten_date);
                mysqli_stmt_execute($stmt_check_atten);
                mysqli_stmt_store_result($stmt_check_atten);
                if(mysqli_stmt_num_rows($stmt_check_atten) == 1){
                    $output['status']  = "error";
                    $output['message'] = "You have already checked in , if something went wrong contact with department head";
                    echo json_encode($output);
                    exit;
                }

                //now insert data
                $sql_ins  = "INSERT INTO attendance_tbl (atten_id, user_id, emp_name, company_name, company_id, department_name, department_id, work_shift, check_in_t, check_in_d, tardy, atten_status, atten_approve_status, work_type, attendee_remarks, atten_date, atten_day, atten_week, atten_month, atten_month_year, atten_year) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                $stmt_ins = $conn->prepare($sql_ins);
                $stmt_ins->bind_param("sssssssssssssssssssss", $atten_id, $ses_user_id, $full_name, $company_name, $company_id, $department_name, $department_id, $work_shift, $check_in_t, $check_in_d, $tardy, $atten_status, $atten_approve_status, $work_type, $attendee_remarks, $atten_date, $atten_day, $atten_week, $atten_month, $atten_month_year, $atten_year);

                if ($stmt_ins->execute()) {

                    $output['status']  = "success";
                    $output['message'] = "Your check-in for mark attendance success, your attendance is pending for approval. Note: Plz remember to check-out on shift off to complete your today attendance";
                    $wa_message = "*'$full_name' Checked-in*\n";
                    $wa_message .= "*User iD*: '$ses_user_id'\n";
                    $wa_message .= "*Company*: '$company_name'\n";
                    $wa_message .= "*Department*: '$department_name'\n";
                    $wa_message .= "*Designation*: '$designation'\n";
                    $wa_message .= "*Shift*: '$work_shift'\n";
                    $wa_message .= "____________________\n";
                    $wa_message .= "*Check-in Time:* '$check_in_t'\n";
                    $wa_message .= "*Work Type:* '$work_type'\n";
                    $wa_message .= "*Tardy:* '$tardy'\n";
                    send_whatsapp($wa_message);

                }else {
                    $output['status']  = "error";
                    $output['message'] = "There is an error in database please try again.";
                }

            }//End if work type is WFH

            //if work type is OnField
            if ($work_type == "OnField") {

                $check_in_t = $current_time;
                $check_in_d = $current_date;
                $tardy = "";
                $attendee_remarks = $_POST['attendee_remarks'];

                $current_check_in_time = new DateTime($check_in_t);

                $atten_id = generate_atten_id();

                if ($current_check_in_time  > $shift_start_time) {
                    $tardy = "Yes";
                }  else {
                    $tardy = "No";
                }


                //before check in check if user already checked in
                $sql_check_atten = "SELECT id FROM attendance_tbl WHERE user_id = ? AND atten_date = ?";
                $stmt_check_atten = mysqli_prepare($conn, $sql_check_atten);
                mysqli_stmt_bind_param($stmt_check_atten, "ss", $ses_user_id, $atten_date);
                mysqli_stmt_execute($stmt_check_atten);
                mysqli_stmt_store_result($stmt_check_atten);
                if(mysqli_stmt_num_rows($stmt_check_atten) == 1){
                    $output['status']  = "error";
                    $output['message'] = "You have already checked in , if something went wrong contact with department head";
                    echo json_encode($output);
                    exit;
                }

                //now insert data
                $sql_ins  = "INSERT INTO attendance_tbl (atten_id, user_id, emp_name, company_name, company_id, department_name, department_id, work_shift, check_in_t, check_in_d, tardy, atten_status, atten_approve_status, work_type, attendee_remarks, atten_date, atten_day, atten_week, atten_month, atten_month_year, atten_year) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                $stmt_ins = $conn->prepare($sql_ins);
                $stmt_ins->bind_param("sssssssssssssssssssss", $atten_id, $ses_user_id, $full_name, $company_name, $company_id, $department_name, $department_id, $work_shift, $check_in_t, $check_in_d, $tardy, $atten_status, $atten_approve_status, $work_type, $attendee_remarks, $atten_date, $atten_day, $atten_week, $atten_month, $atten_month_year, $atten_year);

                if ($stmt_ins->execute()) {

                    $output['status']  = "success";
                    $output['message'] = "Your check-in for mark attendance success, your attendance is pending for approval. Note: Plz remember to check-out on shift off to complete your today attendance";
                    $wa_message = "*'$full_name' Checked-in*\n";
                    $wa_message .= "*User iD*: '$ses_user_id'\n";
                    $wa_message .= "*Company*: '$company_name'\n";
                    $wa_message .= "*Department*: '$department_name'\n";
                    $wa_message .= "*Designation*: '$designation'\n";
                    $wa_message .= "*Shift*: '$work_shift'\n";
                    $wa_message .= "____________________\n";
                    $wa_message .= "*Check-in Time:* '$check_in_t'\n";
                    $wa_message .= "*Work Type:* '$work_type'\n";
                    $wa_message .= "*Tardy:* '$tardy'\n";
                    send_whatsapp($wa_message);

                }else {
                    $output['status']  = "error";
                    $output['message'] = "There is an error in database please try again.";
                }

            }//End if work type is OnField



        }//if attendance status is Present

        //if attendance status is On Leave
        if ($_POST['atten_status'] == "On Leave") {

            $leave_type = $_POST['leave_type'];
            $leave_remarks = $_POST['leave_remarks'];
            $atten_id = generate_atten_id();

            //now insert data
            $sql_ins  = "INSERT INTO attendance_tbl (atten_id, user_id, emp_name, company_name, company_id, department_name, department_id, work_shift, atten_status, atten_approve_status, leave_type, leave_remarks, atten_date, atten_day, atten_week, atten_month, atten_month_year, atten_year) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
            $stmt_ins = $conn->prepare($sql_ins);
            $stmt_ins->bind_param("ssssssssssssssssss", $atten_id, $ses_user_id, $full_name, $company_name, $company_id, $department_name, $department_id, $work_shift, $atten_status, $atten_approve_status, $leave_type, $leave_remarks, $atten_date, $atten_day, $atten_week, $atten_month, $atten_month_year, $atten_year);

            if ($stmt_ins->execute()) {

                $output['status']  = "success";
                $output['message'] = "Your OnLeave status has been successfully send";
                $wa_message = "*'$full_name' On Leave*\n";
                $wa_message .= "*User iD*: '$ses_user_id'\n";
                $wa_message .= "*Company*: '$company_name'\n";
                $wa_message .= "*Department*: '$department_name'\n";
                $wa_message .= "*Designation*: '$designation'\n";
                $wa_message .= "*Shift*: '$work_shift'\n";
                $wa_message .= "____________________\n";
                $wa_message .= "*Leave Type:* '$leave_type'\n";
                send_whatsapp($wa_message);

            }else {
                $output['status']  = "error";
                $output['message'] = "There is an error in database please try again.";
            }


        }
        //if attendance status is On Leave




    }

    if ($work_shift == 'Second Shift') {

        //get required post vars
        $ses_user_id            = $_SESSION['UseriD'];
        $atten_status           = $_POST['atten_status'];
        $work_type              = $_POST['work_type'];
        $atten_approve_status   = "Pending";

        //set time date
        $current_time           =  $default_timezone->format('H:i:s');
        $current_date           =  $default_timezone->format('Y-m-d');
        $atten_day              =  $default_timezone->format('l');
        $atten_week             =  (int)(($default_timezone->format('j') - 1) / 7) + 1;
        $atten_month            =  $default_timezone->format('M');
        $atten_month_year       =  $default_timezone->format('M Y');
        $atten_year             =  $default_timezone->format('Y');

        $atten_date = $current_date;


        //if attendance status is Present
        if ($_POST['atten_status'] == "Present") {

            //if work type is on board
            if ($work_type == "OnBoard") {

                $check_in_t = $current_time;
                $check_in_d = $current_date;
                $ip_validation = "";
                $suspicious_atten = "";
                $latitude  = $_POST['chk_hid_latitude'];
                $longitude = $_POST['chk_hid_longitude'];
                $in_radius = "";
                $tardy = "";
                $attendee_remarks = $_POST['attendee_remarks'];

                $public_ip = getUserIP();

                $atten_id = generate_atten_id();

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

                if (!empty($latitude)) {

                    $radius= getDistance(31.4641787, 74.285558, $latitude, $longitude);
                    if ($radius < 0.3) {
                        $in_radius = "Yes";
                    } else {
                        $in_radius = "No";
                    }

                }else {
                    $in_radius = "No";
                }


                //$shift_start_time     = new DateTime(get_emp_data($conn, $_SESSION['UseriD'], 'shift_start_time'));
                $current_check_in_time = new DateTime($check_in_t);


                if ($current_check_in_time  > $shift_start_time) {
                    $tardy = "Yes";
                }  else {
                    $tardy = "No";
                }

                //before check in check if user already checked in
                $sql_check_atten = "SELECT id FROM attendance_tbl WHERE user_id = ? AND atten_date = ?";
                $stmt_check_atten = mysqli_prepare($conn, $sql_check_atten);
                mysqli_stmt_bind_param($stmt_check_atten, "ss", $ses_user_id, $atten_date);
                mysqli_stmt_execute($stmt_check_atten);
                mysqli_stmt_store_result($stmt_check_atten);
                if(mysqli_stmt_num_rows($stmt_check_atten) == 1){
                    $output['status']  = "error";
                    $output['message'] = "You have already checked in , if something wrong contact with department head";
                    echo json_encode($output);
                    exit;
                }


                //now insert data
                $sql_ins  = "INSERT INTO attendance_tbl (atten_id, user_id, emp_name, company_name, company_id, department_name, department_id, work_shift, check_in_t, check_in_d, tardy, atten_status, atten_approve_status, work_type, public_ip, ip_validation, latitude, longitude, in_radius, suspicious_atten, attendee_remarks, atten_date, atten_day, atten_week, atten_month, atten_month_year, atten_year) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                $stmt_ins = $conn->prepare($sql_ins);
                $stmt_ins->bind_param("sssssssssssssssssssssssssss", $atten_id, $ses_user_id, $full_name, $company_name, $company_id, $department_name, $department_id, $work_shift, $check_in_t, $check_in_d, $tardy, $atten_status, $atten_approve_status, $work_type, $public_ip, $ip_validation, $latitude, $longitude, $in_radius, $suspicious_atten, $attendee_remarks, $atten_date, $atten_day, $atten_week, $atten_month, $atten_month_year, $atten_year);

                if ($stmt_ins->execute()) {

                    $output['status']  = "success";
                    $output['message'] = "Your check-in for mark attendance success, your attendance is pending for approval. Note: Plz remember to check-out on shift off to complete your today attendance";
                    $wa_message = "*'$full_name' Checked-in*\n";
                    $wa_message .= "*User iD*: '$ses_user_id'\n";
                    $wa_message .= "*Company*: '$company_name'\n";
                    $wa_message .= "*Department*: '$department_name'\n";
                    $wa_message .= "*Designation*: '$designation'\n";
                    $wa_message .= "*Shift*: '$work_shift'\n";
                    $wa_message .= "____________________\n";
                    $wa_message .= "*Check-in Time:* '$check_in_t'\n";
                    $wa_message .= "*Work Type:* '$work_type'\n";
                    $wa_message .= "*Tardy:* '$tardy'\n";
                    $wa_message .= "*Valid iP:* '$ip_validation'\n";
                    $wa_message .= "*In Radius:* '$in_radius'\n";
                    send_whatsapp($wa_message);

                    //clear all previous chunk data
                    $delete_chunk_stmt = $conn->prepare("DELETE FROM chunk_attendance WHERE chunk_uid=?");
                    $delete_chunk_stmt->bind_param("s", $ses_user_id);
                    $delete_chunk_stmt->execute();

                    //create chunk data
                    $jsonArray  = [
                        [
                            'ATTENDANCE_DATE'   => $atten_date,
                            'ATTEN_ID'          => $atten_id,
                            'ATTEN_STATUS'      => $atten_status,
                        ]
                    ];

                    $compactJsonString = json_encode($jsonArray);

                    $ins_chunk_sql  = "INSERT INTO chunk_attendance (chunk_uid, chunk_date, chunk_json_data) VALUES (?,?,?)";
                    $ins_chunk_stmt = $conn->prepare($ins_chunk_sql);
                    $ins_chunk_stmt->bind_param("sss", $ses_user_id, $atten_date, $compactJsonString);
                    $ins_chunk_rc = $ins_chunk_stmt->execute();


                }else {
                    $output['status']  = "error";
                    $output['message'] = "There is an error in database please try again.";
                }
            }//end if work type is on board

            //if work type is WFH
            if ($work_type == "WFH") {

                $check_in_t = $current_time;
                $check_in_d = $current_date;
                $tardy = "";
                $attendee_remarks = $_POST['attendee_remarks'];

                //$OFFICETIME  = new DateTime(get_emp_data($conn, $_SESSION['UseriD'], 'shift_start_time'));
                //$CURRENTTIME = new DateTime($check_in_t);
                $current_check_in_time = new DateTime($check_in_t);

                $atten_id = generate_atten_id();


                if ($current_check_in_time  > $shift_start_time) {
                    $tardy = "Yes";
                }  else {
                    $tardy = "No";
                }

                //before check in check if user already checked in
                $sql_check_atten = "SELECT id FROM attendance_tbl WHERE user_id = ? AND atten_date = ?";
                $stmt_check_atten = mysqli_prepare($conn, $sql_check_atten);
                mysqli_stmt_bind_param($stmt_check_atten, "ss", $ses_user_id, $atten_date);
                mysqli_stmt_execute($stmt_check_atten);
                mysqli_stmt_store_result($stmt_check_atten);
                if(mysqli_stmt_num_rows($stmt_check_atten) == 1){
                    $output['status']  = "error";
                    $output['message'] = "You have already checked in , if something went wrong contact with department head";
                    echo json_encode($output);
                    exit;
                }

                //now insert data
                $sql_ins  = "INSERT INTO attendance_tbl (atten_id, user_id, emp_name, company_name, company_id, department_name, department_id, work_shift, check_in_t, check_in_d, tardy, atten_status, atten_approve_status, work_type, attendee_remarks, atten_date, atten_day, atten_week, atten_month, atten_month_year, atten_year) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                $stmt_ins = $conn->prepare($sql_ins);
                $stmt_ins->bind_param("sssssssssssssssssssss", $atten_id, $ses_user_id, $full_name, $company_name, $company_id, $department_name, $department_id, $work_shift, $check_in_t, $check_in_d, $tardy, $atten_status, $atten_approve_status, $work_type, $attendee_remarks, $atten_date, $atten_day, $atten_week, $atten_month, $atten_month_year, $atten_year);

                if ($stmt_ins->execute()) {

                    $output['status']  = "success";
                    $output['message'] = "Your check-in for mark attendance success, your attendance is pending for approval. Note: Plz remember to check-out on shift off to complete your today attendance";
                    $wa_message = "*'$full_name' Checked-in*\n";
                    $wa_message .= "*User iD*: '$ses_user_id'\n";
                    $wa_message .= "*Company*: '$company_name'\n";
                    $wa_message .= "*Department*: '$department_name'\n";
                    $wa_message .= "*Designation*: '$designation'\n";
                    $wa_message .= "*Shift*: '$work_shift'\n";
                    $wa_message .= "____________________\n";
                    $wa_message .= "*Check-in Time:* '$check_in_t'\n";
                    $wa_message .= "*Work Type:* '$work_type'\n";
                    $wa_message .= "*Tardy:* '$tardy'\n";
                    send_whatsapp($wa_message);

                    //clear all previous chunk data
                    $delete_chunk_stmt = $conn->prepare("DELETE FROM chunk_attendance WHERE chunk_uid=?");
                    $delete_chunk_stmt->bind_param("s", $ses_user_id);
                    $delete_chunk_stmt->execute();

                    //create chunk data
                    $jsonArray  = [
                        [
                            'ATTENDANCE_DATE'   => $atten_date,
                            'ATTEN_ID'          => $atten_id,
                            'ATTEN_STATUS'      => $atten_status,
                        ]
                    ];

                    $compactJsonString = json_encode($jsonArray);

                    $ins_chunk_sql  = "INSERT INTO chunk_attendance (chunk_uid, chunk_date, chunk_json_data) VALUES (?,?,?)";
                    $ins_chunk_stmt = $conn->prepare($ins_chunk_sql);
                    $ins_chunk_stmt->bind_param("sss", $ses_user_id, $atten_date, $compactJsonString);
                    $ins_chunk_rc = $ins_chunk_stmt->execute();


                }else {
                    $output['status']  = "error";
                    $output['message'] = "There is an error in database please try again.";
                }

            }//End if work type is WFH

            //if work type is OnField
            if ($work_type == "OnField") {

                $check_in_t = $current_time;
                $check_in_d = $current_date;
                $tardy = "";
                $attendee_remarks = $_POST['attendee_remarks'];

                $current_check_in_time = new DateTime($check_in_t);

                $atten_id = generate_atten_id();


                if ($current_check_in_time  > $shift_start_time) {
                    $tardy = "Yes";
                }  else {
                    $tardy = "No";
                }


                //before check in check if user already checked in
                $sql_check_atten = "SELECT id FROM attendance_tbl WHERE user_id = ? AND atten_date = ?";
                $stmt_check_atten = mysqli_prepare($conn, $sql_check_atten);
                mysqli_stmt_bind_param($stmt_check_atten, "ss", $ses_user_id, $atten_date);
                mysqli_stmt_execute($stmt_check_atten);
                mysqli_stmt_store_result($stmt_check_atten);
                if(mysqli_stmt_num_rows($stmt_check_atten) == 1){
                    $output['status']  = "error";
                    $output['message'] = "You have already checked in , if something went wrong contact with department head";
                    echo json_encode($output);
                    exit;
                }

                //now insert data
                $sql_ins  = "INSERT INTO attendance_tbl (atten_id, user_id, emp_name, company_name, company_id, department_name, department_id, work_shift, check_in_t, check_in_d, tardy, atten_status, atten_approve_status, work_type, attendee_remarks, atten_date, atten_day, atten_week, atten_month, atten_month_year, atten_year) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                $stmt_ins = $conn->prepare($sql_ins);
                $stmt_ins->bind_param("sssssssssssssssssssss", $atten_id, $ses_user_id, $full_name, $company_name, $company_id, $department_name, $department_id, $work_shift, $check_in_t, $check_in_d, $tardy, $atten_status, $atten_approve_status, $work_type, $attendee_remarks, $atten_date, $atten_day, $atten_week, $atten_month, $atten_month_year, $atten_year);

                if ($stmt_ins->execute()) {

                    $output['status']  = "success";
                    $output['message'] = "Your check-in for mark attendance success, your attendance is pending for approval. Note: Plz remember to check-out on shift off to complete your today attendance";
                    $wa_message = "*'$full_name' Checked-in*\n";
                    $wa_message .= "*User iD*: '$ses_user_id'\n";
                    $wa_message .= "*Company*: '$company_name'\n";
                    $wa_message .= "*Department*: '$department_name'\n";
                    $wa_message .= "*Designation*: '$designation'\n";
                    $wa_message .= "*Shift*: '$work_shift'\n";
                    $wa_message .= "____________________\n";
                    $wa_message .= "*Check-in Time:* '$check_in_t'\n";
                    $wa_message .= "*Work Type:* '$work_type'\n";
                    $wa_message .= "*Tardy:* '$tardy'\n";
                    send_whatsapp($wa_message);


                    //clear all previous chunk data
                    $delete_chunk_stmt = $conn->prepare("DELETE FROM chunk_attendance WHERE chunk_uid=?");
                    $delete_chunk_stmt->bind_param("s", $ses_user_id);
                    $delete_chunk_stmt->execute();

                    //create chunk data
                    $jsonArray  = [
                        [
                            'ATTENDANCE_DATE'   => $atten_date,
                            'ATTEN_ID'          => $atten_id,
                            'ATTEN_STATUS'      => $atten_status,
                        ]
                    ];

                    $compactJsonString = json_encode($jsonArray);

                    $ins_chunk_sql  = "INSERT INTO chunk_attendance (chunk_uid, chunk_date, chunk_json_data) VALUES (?,?,?)";
                    $ins_chunk_stmt = $conn->prepare($ins_chunk_sql);
                    $ins_chunk_stmt->bind_param("sss", $ses_user_id, $atten_date, $compactJsonString);
                    $ins_chunk_rc = $ins_chunk_stmt->execute();


                }else {
                    $output['status']  = "error";
                    $output['message'] = "There is an error in database please try again.";
                }

            }//End if work type is OnField



        }//if attendance status is Present


        //if attendance status is On Leave
        if ($_POST['atten_status'] == "On Leave") {

            $leave_type = $_POST['leave_type'];
            $leave_remarks = $_POST['leave_remarks'];
            $atten_id = generate_atten_id();

            //now insert data
            $sql_ins  = "INSERT INTO attendance_tbl (atten_id, user_id, emp_name, company_name, company_id, department_name, department_id, work_shift, atten_status, atten_approve_status, leave_type, leave_remarks, atten_date, atten_day, atten_week, atten_month, atten_month_year, atten_year) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
            $stmt_ins = $conn->prepare($sql_ins);
            $stmt_ins->bind_param("ssssssssssssssssss", $atten_id, $ses_user_id, $full_name, $company_name, $company_id, $department_name, $department_id, $work_shift, $atten_status, $atten_approve_status, $leave_type, $leave_remarks, $atten_date, $atten_day, $atten_week, $atten_month, $atten_month_year, $atten_year);

            if ($stmt_ins->execute()) {

                $output['status']  = "success";
                $output['message'] = "Your OnLeave status has been successfully send";
                $wa_message = "*'$full_name' On Leave*\n";
                $wa_message .= "*User iD*: '$ses_user_id'\n";
                $wa_message .= "*Company*: '$company_name'\n";
                $wa_message .= "*Department*: '$department_name'\n";
                $wa_message .= "*Designation*: '$designation'\n";
                $wa_message .= "*Shift*: '$work_shift'\n";
                $wa_message .= "____________________\n";
                $wa_message .= "*Leave Type:* '$leave_type'\n";
                send_whatsapp($wa_message);

                    //clear all previous chunk data
                    $delete_chunk_stmt = $conn->prepare("DELETE FROM chunk_attendance WHERE chunk_uid=?");
                    $delete_chunk_stmt->bind_param("s", $ses_user_id);
                    $delete_chunk_stmt->execute();

                    //create chunk data
                    $jsonArray  = [
                        [
                            'ATTENDANCE_DATE'   => $atten_date,
                            'ATTEN_ID'          => $atten_id,
                            'ATTEN_STATUS'      => $atten_status,
                        ]
                    ];

                    $compactJsonString = json_encode($jsonArray);

                    $ins_chunk_sql  = "INSERT INTO chunk_attendance (chunk_uid, chunk_date, chunk_json_data) VALUES (?,?,?)";
                    $ins_chunk_stmt = $conn->prepare($ins_chunk_sql);
                    $ins_chunk_stmt->bind_param("sss", $ses_user_id, $atten_date, $compactJsonString);
                    $ins_chunk_rc = $ins_chunk_stmt->execute();


            }else {
                $output['status']  = "error";
                $output['message'] = "There is an error in database please try again.";
            }


        }
        //if attendance status is On Leave


    }





}

echo json_encode($output);

?>

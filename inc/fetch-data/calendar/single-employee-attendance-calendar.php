<?php
//single-employee-attendance-calendar.php
require_once('../../db.php');
require_once('../../functions.php');

//check session first
if(!CheckSession()){
    die("session Expired");
}

$action = "";
if (isset($_GET['action'])) {
    $action = trim($_GET['action']);
}else{
    $action = 'no_uid';
}


if ($action == 'get_byuid') {
   
    $user_id = trim($_GET['emp_uid']);
    //if data not available
    $data_not_available = '<span class="fs-7 text-danger d-flex align-items-center"><span class="bullet bullet-dot bg-danger me-2"></span>Data Not Available</span>';
    
    //fetch data from sql
    $sql = "SELECT * FROM attendance_tbl WHERE user_id = '$user_id'";
    $data = array();
    foreach(mysqli_query($conn,$sql) as $row) {
    
        //get present data
        $check_in_t = ($row['check_in_t'] !== null && !empty($row['check_in_t']) ? date("g:i a", strtotime($row['check_in_t'])) : $data_not_available);
    
        $break_start_time = ($row['break_start_time'] !== null && !empty($row['break_start_time']) ? date("g:i a", strtotime($row['break_start_time'])) : $data_not_available);
    
        $break_end_time = ($row['break_end_time'] !== null && !empty($row['break_end_time']) ? date("g:i a", strtotime($row['break_end_time'])) : $data_not_available);
    
        $check_out_t = ($row['check_out_t'] !== null && !empty($row['check_out_t']) ? date("g:i a", strtotime($row['check_out_t'])) : $data_not_available);
    
        //check tardy
        $tardy = '';
        if ($row['tardy'] !== null && !empty($row['tardy'])) {
    
            if ($row['tardy'] == 'No') {
                $tardy = '<span class="badge badge-light-success">NO</span>';
            }elseif ($row['tardy'] == 'Yes') {
                $tardy = '<span class="badge badge-light-danger">YES</span>';
            }
    
        }else{
            $tardy = $data_not_available;
        }
    
        //check early check out
        $early_checkout = '';
        if ($row['early_checkout'] !== null && !empty($row['early_checkout'])) {
    
            if ($row['early_checkout'] == 'No') {
                $early_checkout = '<span class="badge badge-light-success">NO</span>';
            }elseif ($row['early_checkout'] == 'Yes') {
                $early_checkout = '<span class="badge badge-light-danger">YES</span>';
            }
    
        }else{
            $early_checkout = $data_not_available;
        }
    
        //get total hours work
        $checked_in_time    = strtotime($row['check_in_t']);
        $break_start        = strtotime($row['break_start_time']);
        $break_end          = strtotime($row['break_end_time']);
        $checked_out_time   = strtotime($row['check_out_t']);
    
        $work_hours_without_break   = abs($checked_out_time - $checked_in_time);
        $total_break_hours          = abs($break_end - $break_start);
        $total_work_hours   = abs($total_break_hours - $work_hours_without_break) / 3600;
    
        $total_hours = "";
        //if user break time is missing
        if (empty($row['break_start_time']) || empty($row['break_end_time']) || $row['break_start_time'] == null || $row['break_end_time'] == null) {
    
            //show time without break
            //check , check in and check out time
            if (empty($row['check_in_t']) || empty($row['check_out_t']) || $row['check_in_t'] == null || $row['check_out_t'] == null) {
                $total_hours  = $data_not_available;
            }else {
                $total_hours = round(abs($checked_out_time - $checked_in_time) / 3600,2);
            }
    
        }else {
    
            //show total hours with break
            if (empty($row['check_in_t']) || empty($row['check_out_t']) || $row['check_in_t'] == null || $row['check_out_t'] == null) {
                $total_hours  = $data_not_available;
            }else {
                $total_hours   = round(abs($total_break_hours - $work_hours_without_break) / 3600,2);
            }
        }
    
        //end get total hours work
    
        //attendance approved status
        $atten_approve_status = '';
        if ($row['atten_approve_status'] !== null && !empty($row['atten_approve_status'])) {
    
            if ($row['atten_approve_status'] == 'Approved') {
                $atten_approve_status = '<span class="badge badge-light-success border badge-rounded">APPROVED</span>';
            }elseif ($row['atten_approve_status'] == 'Decline') {
                $atten_approve_status = '<span class="badge badge-light-danger border badge-rounded">DECLINE</span>';
            }elseif ($row['atten_approve_status'] == 'Pending') {
                $atten_approve_status = '<span class="badge badge-light-warning border badge-rounded">PENDING</span>';
            }
    
        }else{
            $atten_approve_status = '<span class="badge badge-light-warning border badge-rounded">PENDING</span>';
        }
    
        $atten_approved_by = ($row['atten_approved_by'] !== null && !empty($row['atten_approved_by']) ? $row['atten_approved_by'] : $data_not_available);
    
        $work_type = ($row['work_type'] !== null && !empty($row['work_type']) ? $row['work_type'] : $data_not_available);
    
        // valid ip
        $ip_validation = '';
        if ($row['ip_validation'] !== null && !empty($row['ip_validation'])) {
    
            if ($row['ip_validation'] == 'Yes') {
                $ip_validation = '<span class="badge badge-light-success">YES</span>';
            }elseif ($row['ip_validation'] == 'No') {
                $ip_validation = '<span class="badge badge-light-danger">NO</span>';
            }
    
        }else{
            $ip_validation = $data_not_available;
        }
    
        // in radius
        $in_radius = '';
        if ($row['in_radius'] !== null && !empty($row['in_radius'])) {
    
            if ($row['in_radius'] == 'Yes') {
                $in_radius = '<span class="badge badge-light-success">YES</span>';
            }elseif ($row['in_radius'] == 'No') {
                $in_radius = '<span class="badge badge-light-danger">NO</span>';
            }
    
        }else{
            $in_radius = $data_not_available;
        }
    
        $leave_type = ($row['leave_type'] !== null && !empty($row['leave_type']) ? $row['leave_type'] : $data_not_available);
    
    
        //paid leave
        $paid_leave = '';
        if ($row['paid_leave'] !== null && !empty($row['paid_leave'])) {
    
            if ($row['paid_leave'] == 'No') {
                $paid_leave = '<span class="badge badge-light-danger">NO</span>';
            }elseif ($row['paid_leave'] == 'Yes') {
                $paid_leave = '<span class="badge badge-light-success">YES</span>';
            }
    
        }else{
            $paid_leave = $data_not_available;
        }
    
    
        $holiday_name = ($row['holiday_name'] !== null && !empty($row['holiday_name']) ? $row['holiday_name'] : $data_not_available);
    
        //holiday_paid
        $holiday_paid = '';
        if ($row['holiday_paid'] !== null && !empty($row['holiday_paid'])) {
    
            if ($row['holiday_paid'] == 'No') {
                $holiday_paid = '<span class="badge badge-light-danger">NO</span>';
            }elseif ($row['holiday_paid'] == 'Yes') {
                $holiday_paid = '<span class="badge badge-light-success">YES</span>';
            }
    
        }else{
            $holiday_paid = $data_not_available;
        }
    
    
    
        $attendee_remarks = "";
        if ($row['attendee_remarks'] !== null && !empty($row['attendee_remarks'])) {
    
            $attendee_remarks = '
                <div class="d-flex flex-column align-items-start mt-5">
                    <!--begin::User-->
                    <div class="d-flex align-items-center mb-2">
                        <!--begin::Details-->
                        <div class="ms-3">
                            <span class="fs-5 fw-bold text-gray-900 text-hover-primary me-1">Attendee Remarks:</span>
                        </div>
                        <!--end::Details-->
                    </div>
                    <!--end::User-->
                    <!--begin::Text-->
                    <div class="p-5 rounded bg-light-primary text-dark fw-semibold mw-lg-550px text-start">'.$row['attendee_remarks'].'</div>
                    <!--end::Text-->
                </div>
            ';
    
        }
    
        $decline_remarks = "";
        if ($row['decline_remarks'] !== null && !empty($row['decline_remarks'])) {
    
            $decline_remarks = '
                <div class="d-flex flex-column align-items-start mt-5">
                    <!--begin::User-->
                    <div class="d-flex align-items-center mb-2">
                        <!--begin::Details-->
                        <div class="ms-3">
                            <span class="fs-5 fw-bold text-gray-900 text-hover-danger me-1">Attendance Decline Remarks:</span>
                        </div>
                        <!--end::Details-->
                    </div>
                    <!--end::User-->
                    <!--begin::Text-->
                    <div class="p-5 rounded bg-light-danger text-dark fw-semibold mw-lg-550px text-start">'.$row['decline_remarks'].'</div>
                    <!--end::Text-->
                </div>
            ';
    
        }
    
        $leave_remarks = "";
        if ($row['leave_remarks'] !== null && !empty($row['leave_remarks'])) {
    
            $leave_remarks = '
                <div class="d-flex flex-column align-items-start mt-5">
                    <!--begin::User-->
                    <div class="d-flex align-items-center mb-2">
                        <!--begin::Details-->
                        <div class="ms-3">
                            <span class="fs-5 fw-bold text-gray-900 text-hover-warning me-1">Leave Remarks:</span>
                        </div>
                        <!--end::Details-->
                    </div>
                    <!--end::User-->
                    <!--begin::Text-->
                    <div class="p-5 rounded bg-light-warning text-dark fw-semibold mw-lg-550px text-start">'.$row['leave_remarks'].'</div>
                    <!--end::Text-->
                </div>
            ';
    
        }
    
        $check_out_remarks = "";
        if ($row['check_out_remarks'] !== null && !empty($row['check_out_remarks'])) {
    
            $check_out_remarks = '
                <div class="d-flex flex-column align-items-start mt-5">
                    <!--begin::User-->
                    <div class="d-flex align-items-center mb-2">
                        <!--begin::Details-->
                        <div class="ms-3">
                            <span class="fs-5 fw-bold text-gray-900 text-hover-primary me-1">Check-out Remarks:</span>
                        </div>
                        <!--end::Details-->
                    </div>
                    <!--end::User-->
                    <!--begin::Text-->
                    <div class="p-5 rounded bg-light-primary text-dark fw-semibold mw-lg-550px text-start">'.$row['check_out_remarks'].'</div>
                    <!--end::Text-->
                </div>
            ';
    
        }
    
        //calendar description
        $description = "";
        //if attendance is present
        if ($row['atten_status'] == 'Present') {
            $description = '
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 min-w-550px rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Check-in Time:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$check_in_t.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Tardy:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        '.$tardy.'
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Break Start Time:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$break_start_time.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Break End Time:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$break_end_time.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Check-out Time:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$check_out_t.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Early Check-out:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        '.$early_checkout.'
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Total Work Hours:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$total_hours.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Attendance Approval Status:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        '.$atten_approve_status.'
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Attendance Approved By:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$atten_approved_by.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Work Type:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$work_type.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Valid iP:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$ip_validation.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">iN Radius:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$in_radius.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
    
                '.$attendee_remarks.'
                '.$check_out_remarks.'
                '.$decline_remarks.'
    
            ';
        }
        //if attendance is Absent
        if ($row['atten_status'] == 'Absent') {
            $description = '
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 min-w-550px rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Attendance Approval Status:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        '.$atten_approve_status.'
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Attendance Approved By:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$atten_approved_by.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
            ';
        }
        //if attendance is On Leave
        if ($row['atten_status'] == 'On Leave') {
            $description = '
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 min-w-550px rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Leave Type:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$leave_type.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Paid Leave:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        '.$paid_leave.'
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Attendance Approval Status:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        '.$atten_approve_status.'
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Attendance Approved By:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$atten_approved_by.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                '.$leave_remarks.'
                '.$decline_remarks.'
            ';
        }
    
        //if attendance is Holiday
        if ($row['atten_status'] == 'Holiday') {
            $description = '
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 min-w-550px rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Holiday Name:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$holiday_name.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Holiday Paid:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        '.$holiday_paid.'
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Attendance Approval Status:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        '.$atten_approve_status.'
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Attendance Approved By:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$atten_approved_by.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                '.$attendee_remarks.'
            ';
        }
    
        //if attendance is Weekend
        if ($row['atten_status'] == 'Weekend') {
            $description = '
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Attendance Approval Status:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        '.$atten_approve_status.'
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Attendance Approved By:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$atten_approved_by.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                '.$attendee_remarks.'
            ';
        }
    
        //calendar title
        $ca_title = "";
        if ($row['atten_status'] == 'Present') {
    
            //$chk_in_t = date("g:i a", strtotime($row['check_in_t']));
            //$chk_out_t = date("g:i a", strtotime($row['check_out_t']));
            $chk_in_t = ($row['check_in_t'] !== null && !empty($row['check_in_t']) ? date("g:i a", strtotime($row['check_in_t'])) : 'Not Found');
            $chk_out_t = ($row['check_out_t'] !== null && !empty($row['check_out_t']) ? date("g:i a", strtotime($row['check_out_t'])) : 'Not Found');
    
    
            $cs_title = '<span class="fs-7 fw-bold">Present</span> <br> Check-in: '.$chk_in_t.' <br>Tardy: '.$row['tardy'].' <br>Check-out: '.$chk_out_t.' <br>Early Check-out: '.$row['early_checkout'].' <br>'.$atten_approve_status.'';
        }
        if ($row['atten_status'] == 'Absent') {
    
            $cs_title = '<span class="fs-7 fw-bold">Absent</span><br>'.$atten_approve_status.'';
        }
        if ($row['atten_status'] == 'On Leave') {
    
            $cs_title = '<span class="fs-7 fw-bold">On Leave</span><br> Leave Type: <br>'.$row['leave_type'].' <br>Paid Leave: '.$row['paid_leave'].' <br>'.$atten_approve_status.'';
        }
        if ($row['atten_status'] == 'Holiday') {
    
            $cs_title = '<span class="fs-7 fw-bold">Holiday</span><br> Holiday Name: <br>'.$row['holiday_name'].' <br>Holiday Paid: '.$row['holiday_paid'].' <br>'.$atten_approve_status.'';
        }
        if ($row['atten_status'] == 'Weekend') {
    
            $cs_title = '<span class="fs-7 fw-bold">Weekend</span><br>'.$atten_approve_status.'';
        }
    
        $color = "";
        if ($row["atten_status"] == 'Present') {
            $color = 'linear-gradient(to bottom right, #4CAF50 0%, #1B5E20 100%)';
        }elseif ($row["atten_status"] == 'Absent') {
            $color = 'linear-gradient(to bottom right, #f4511e 0%, #b71c1c 100%)';
        }elseif ($row["atten_status"] == 'On Leave') {
            $color = 'linear-gradient(to bottom right, #ffc107 0%, #f57c00 100%)';
        }elseif ($row["atten_status"] == 'Holiday') {
            $color = 'linear-gradient(to bottom right, #1976D2 0%, #283593 100%)';
        }elseif ($row["atten_status"] == 'Weekend') {
            $color = 'linear-gradient(to bottom right, #ab47bc 0%, #4527a0 100%)';
        }
    
    
        $data[] = array(
            'id'            => $row["id"],
            'title'         => $cs_title,
            'start'         => $row["atten_date"],
            'end'           => $row["atten_date"],
            'description'   => $description,
            'background'         => $color
        );
    
    }


}else {
    $user_id = $_SESSION['UseriD'];
    //if data not available
    $data_not_available = '<span class="fs-7 text-danger d-flex align-items-center"><span class="bullet bullet-dot bg-danger me-2"></span>Data Not Available</span>';
    
    //fetch data from sql
    $sql = "SELECT * FROM attendance_tbl WHERE user_id = '$user_id'";
    $data = array();
    foreach(mysqli_query($conn,$sql) as $row) {
    
        //get present data
        $check_in_t = ($row['check_in_t'] !== null && !empty($row['check_in_t']) ? date("g:i a", strtotime($row['check_in_t'])) : $data_not_available);
    
        $break_start_time = ($row['break_start_time'] !== null && !empty($row['break_start_time']) ? date("g:i a", strtotime($row['break_start_time'])) : $data_not_available);
    
        $break_end_time = ($row['break_end_time'] !== null && !empty($row['break_end_time']) ? date("g:i a", strtotime($row['break_end_time'])) : $data_not_available);
    
        $check_out_t = ($row['check_out_t'] !== null && !empty($row['check_out_t']) ? date("g:i a", strtotime($row['check_out_t'])) : $data_not_available);
    
        //check tardy
        $tardy = '';
        if ($row['tardy'] !== null && !empty($row['tardy'])) {
    
            if ($row['tardy'] == 'No') {
                $tardy = '<span class="badge badge-light-success">NO</span>';
            }elseif ($row['tardy'] == 'Yes') {
                $tardy = '<span class="badge badge-light-danger">YES</span>';
            }
    
        }else{
            $tardy = $data_not_available;
        }
    
        //check early check out
        $early_checkout = '';
        if ($row['early_checkout'] !== null && !empty($row['early_checkout'])) {
    
            if ($row['early_checkout'] == 'No') {
                $early_checkout = '<span class="badge badge-light-success">NO</span>';
            }elseif ($row['early_checkout'] == 'Yes') {
                $early_checkout = '<span class="badge badge-light-danger">YES</span>';
            }
    
        }else{
            $early_checkout = $data_not_available;
        }
    
        //get total hours work
        $checked_in_time    = strtotime($row['check_in_t']);
        $break_start        = strtotime($row['break_start_time']);
        $break_end          = strtotime($row['break_end_time']);
        $checked_out_time   = strtotime($row['check_out_t']);
    
        $work_hours_without_break   = abs($checked_out_time - $checked_in_time);
        $total_break_hours          = abs($break_end - $break_start);
        $total_work_hours   = abs($total_break_hours - $work_hours_without_break) / 3600;
    
        $total_hours = "";
        //if user break time is missing
        if (empty($row['break_start_time']) || empty($row['break_end_time']) || $row['break_start_time'] == null || $row['break_end_time'] == null) {
    
            //show time without break
            //check , check in and check out time
            if (empty($row['check_in_t']) || empty($row['check_out_t']) || $row['check_in_t'] == null || $row['check_out_t'] == null) {
                $total_hours  = $data_not_available;
            }else {
                $total_hours = round(abs($checked_out_time - $checked_in_time) / 3600,2);
            }
    
        }else {
    
            //show total hours with break
            if (empty($row['check_in_t']) || empty($row['check_out_t']) || $row['check_in_t'] == null || $row['check_out_t'] == null) {
                $total_hours  = $data_not_available;
            }else {
                $total_hours   = round(abs($total_break_hours - $work_hours_without_break) / 3600,2);
            }
        }
    
        //end get total hours work
    
        //attendance approved status
        $atten_approve_status = '';
        if ($row['atten_approve_status'] !== null && !empty($row['atten_approve_status'])) {
    
            if ($row['atten_approve_status'] == 'Approved') {
                $atten_approve_status = '<span class="badge badge-light-success border badge-rounded">APPROVED</span>';
            }elseif ($row['atten_approve_status'] == 'Decline') {
                $atten_approve_status = '<span class="badge badge-light-danger border badge-rounded">DECLINE</span>';
            }elseif ($row['atten_approve_status'] == 'Pending') {
                $atten_approve_status = '<span class="badge badge-light-warning border badge-rounded">PENDING</span>';
            }
    
        }else{
            $atten_approve_status = '<span class="badge badge-light-warning border badge-rounded">PENDING</span>';
        }
    
        $atten_approved_by = ($row['atten_approved_by'] !== null && !empty($row['atten_approved_by']) ? $row['atten_approved_by'] : $data_not_available);
    
        $work_type = ($row['work_type'] !== null && !empty($row['work_type']) ? $row['work_type'] : $data_not_available);
    
        // valid ip
        $ip_validation = '';
        if ($row['ip_validation'] !== null && !empty($row['ip_validation'])) {
    
            if ($row['ip_validation'] == 'Yes') {
                $ip_validation = '<span class="badge badge-light-success">YES</span>';
            }elseif ($row['ip_validation'] == 'No') {
                $ip_validation = '<span class="badge badge-light-danger">NO</span>';
            }
    
        }else{
            $ip_validation = $data_not_available;
        }
    
        // in radius
        $in_radius = '';
        if ($row['in_radius'] !== null && !empty($row['in_radius'])) {
    
            if ($row['in_radius'] == 'Yes') {
                $in_radius = '<span class="badge badge-light-success">YES</span>';
            }elseif ($row['in_radius'] == 'No') {
                $in_radius = '<span class="badge badge-light-danger">NO</span>';
            }
    
        }else{
            $in_radius = $data_not_available;
        }
    
        $leave_type = ($row['leave_type'] !== null && !empty($row['leave_type']) ? $row['leave_type'] : $data_not_available);
    
    
        //paid leave
        $paid_leave = '';
        if ($row['paid_leave'] !== null && !empty($row['paid_leave'])) {
    
            if ($row['paid_leave'] == 'No') {
                $paid_leave = '<span class="badge badge-light-danger">NO</span>';
            }elseif ($row['paid_leave'] == 'Yes') {
                $paid_leave = '<span class="badge badge-light-success">YES</span>';
            }
    
        }else{
            $paid_leave = $data_not_available;
        }
    
    
        $holiday_name = ($row['holiday_name'] !== null && !empty($row['holiday_name']) ? $row['holiday_name'] : $data_not_available);
    
        //holiday_paid
        $holiday_paid = '';
        if ($row['holiday_paid'] !== null && !empty($row['holiday_paid'])) {
    
            if ($row['holiday_paid'] == 'No') {
                $holiday_paid = '<span class="badge badge-light-danger">NO</span>';
            }elseif ($row['holiday_paid'] == 'Yes') {
                $holiday_paid = '<span class="badge badge-light-success">YES</span>';
            }
    
        }else{
            $holiday_paid = $data_not_available;
        }
    
    
    
        $attendee_remarks = "";
        if ($row['attendee_remarks'] !== null && !empty($row['attendee_remarks'])) {
    
            $attendee_remarks = '
                <div class="d-flex flex-column align-items-start mt-5">
                    <!--begin::User-->
                    <div class="d-flex align-items-center mb-2">
                        <!--begin::Details-->
                        <div class="ms-3">
                            <span class="fs-5 fw-bold text-gray-900 text-hover-primary me-1">Attendee Remarks:</span>
                        </div>
                        <!--end::Details-->
                    </div>
                    <!--end::User-->
                    <!--begin::Text-->
                    <div class="p-5 rounded bg-light-primary text-dark fw-semibold mw-lg-550px text-start">'.$row['attendee_remarks'].'</div>
                    <!--end::Text-->
                </div>
            ';
    
        }
    
        $decline_remarks = "";
        if ($row['decline_remarks'] !== null && !empty($row['decline_remarks'])) {
    
            $decline_remarks = '
                <div class="d-flex flex-column align-items-start mt-5">
                    <!--begin::User-->
                    <div class="d-flex align-items-center mb-2">
                        <!--begin::Details-->
                        <div class="ms-3">
                            <span class="fs-5 fw-bold text-gray-900 text-hover-danger me-1">Attendance Decline Remarks:</span>
                        </div>
                        <!--end::Details-->
                    </div>
                    <!--end::User-->
                    <!--begin::Text-->
                    <div class="p-5 rounded bg-light-danger text-dark fw-semibold mw-lg-550px text-start">'.$row['decline_remarks'].'</div>
                    <!--end::Text-->
                </div>
            ';
    
        }
    
        $leave_remarks = "";
        if ($row['leave_remarks'] !== null && !empty($row['leave_remarks'])) {
    
            $leave_remarks = '
                <div class="d-flex flex-column align-items-start mt-5">
                    <!--begin::User-->
                    <div class="d-flex align-items-center mb-2">
                        <!--begin::Details-->
                        <div class="ms-3">
                            <span class="fs-5 fw-bold text-gray-900 text-hover-warning me-1">Leave Remarks:</span>
                        </div>
                        <!--end::Details-->
                    </div>
                    <!--end::User-->
                    <!--begin::Text-->
                    <div class="p-5 rounded bg-light-warning text-dark fw-semibold mw-lg-550px text-start">'.$row['leave_remarks'].'</div>
                    <!--end::Text-->
                </div>
            ';
    
        }
    
        $check_out_remarks = "";
        if ($row['check_out_remarks'] !== null && !empty($row['check_out_remarks'])) {
    
            $check_out_remarks = '
                <div class="d-flex flex-column align-items-start mt-5">
                    <!--begin::User-->
                    <div class="d-flex align-items-center mb-2">
                        <!--begin::Details-->
                        <div class="ms-3">
                            <span class="fs-5 fw-bold text-gray-900 text-hover-primary me-1">Check-out Remarks:</span>
                        </div>
                        <!--end::Details-->
                    </div>
                    <!--end::User-->
                    <!--begin::Text-->
                    <div class="p-5 rounded bg-light-primary text-dark fw-semibold mw-lg-550px text-start">'.$row['check_out_remarks'].'</div>
                    <!--end::Text-->
                </div>
            ';
    
        }
    
        //calendar description
        $description = "";
        //if attendance is present
        if ($row['atten_status'] == 'Present') {
            $description = '
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 min-w-550px rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Check-in Time:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$check_in_t.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Tardy:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        '.$tardy.'
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Break Start Time:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$break_start_time.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Break End Time:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$break_end_time.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Check-out Time:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$check_out_t.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Early Check-out:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        '.$early_checkout.'
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Total Work Hours:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$total_hours.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Attendance Approval Status:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        '.$atten_approve_status.'
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Attendance Approved By:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$atten_approved_by.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Work Type:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$work_type.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Valid iP:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$ip_validation.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">iN Radius:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$in_radius.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
    
                '.$attendee_remarks.'
                '.$check_out_remarks.'
                '.$decline_remarks.'
    
            ';
        }
        //if attendance is Absent
        if ($row['atten_status'] == 'Absent') {
            $description = '
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 min-w-550px rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Attendance Approval Status:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        '.$atten_approve_status.'
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Attendance Approved By:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$atten_approved_by.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
            ';
        }
        //if attendance is On Leave
        if ($row['atten_status'] == 'On Leave') {
            $description = '
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 min-w-550px rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Leave Type:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$leave_type.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Paid Leave:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        '.$paid_leave.'
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Attendance Approval Status:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        '.$atten_approve_status.'
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Attendance Approved By:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$atten_approved_by.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                '.$leave_remarks.'
                '.$decline_remarks.'
            ';
        }
    
        //if attendance is Holiday
        if ($row['atten_status'] == 'Holiday') {
            $description = '
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 min-w-550px rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Holiday Name:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$holiday_name.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Holiday Paid:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        '.$holiday_paid.'
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Attendance Approval Status:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        '.$atten_approve_status.'
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Attendance Approved By:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$atten_approved_by.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                '.$attendee_remarks.'
            ';
        }
    
        //if attendance is Weekend
        if ($row['atten_status'] == 'Weekend') {
            $description = '
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Attendance Approval Status:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        '.$atten_approve_status.'
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                <!--begin::Record-->
                <div class="d-flex justify-content-between border border-dashed border-gray-300 rounded px-3 py-3 mb-2">
                    <!--begin::Title-->
                    <span class="fs-5 text-dark text-hover-primary fw-semibold">Attendance Approved By:</span>
                    <!--end::Title-->
                    <!--begin::Progress-->
                    <div class="text-end">
                        <span class="fs-5 text-dark text-hover-primary fw-semibold">'.$atten_approved_by.'</span>
                    </div>
                    <!--end::Progress-->
                </div>
                <!--end::Record-->
                '.$attendee_remarks.'
            ';
        }
    
        //calendar title
        $ca_title = "";
        if ($row['atten_status'] == 'Present') {
    
            //$chk_in_t = date("g:i a", strtotime($row['check_in_t']));
            //$chk_out_t = date("g:i a", strtotime($row['check_out_t']));
            $chk_in_t = ($row['check_in_t'] !== null && !empty($row['check_in_t']) ? date("g:i a", strtotime($row['check_in_t'])) : 'Not Found');
            $chk_out_t = ($row['check_out_t'] !== null && !empty($row['check_out_t']) ? date("g:i a", strtotime($row['check_out_t'])) : 'Not Found');
    
    
            $cs_title = '<span class="fs-7 fw-bold">Present</span> <br> Check-in: '.$chk_in_t.' <br>Tardy: '.$row['tardy'].' <br>Check-out: '.$chk_out_t.' <br>Early Check-out: '.$row['early_checkout'].' <br>'.$atten_approve_status.'';
        }
        if ($row['atten_status'] == 'Absent') {
    
            $cs_title = '<span class="fs-7 fw-bold">Absent</span><br>'.$atten_approve_status.'';
        }
        if ($row['atten_status'] == 'On Leave') {
    
            $cs_title = '<span class="fs-7 fw-bold">On Leave</span><br> Leave Type: <br>'.$row['leave_type'].' <br>Paid Leave: '.$row['paid_leave'].' <br>'.$atten_approve_status.'';
        }
        if ($row['atten_status'] == 'Holiday') {
    
            $cs_title = '<span class="fs-7 fw-bold">Holiday</span><br> Holiday Name: <br>'.$row['holiday_name'].' <br>Holiday Paid: '.$row['holiday_paid'].' <br>'.$atten_approve_status.'';
        }
        if ($row['atten_status'] == 'Weekend') {
    
            $cs_title = '<span class="fs-7 fw-bold">Weekend</span><br>'.$atten_approve_status.'';
        }
    
        $color = "";
        if ($row["atten_status"] == 'Present') {
            $color = 'linear-gradient(to bottom right, #4CAF50 0%, #1B5E20 100%)';
        }elseif ($row["atten_status"] == 'Absent') {
            $color = 'linear-gradient(to bottom right, #f4511e 0%, #b71c1c 100%)';
        }elseif ($row["atten_status"] == 'On Leave') {
            $color = 'linear-gradient(to bottom right, #ffc107 0%, #f57c00 100%)';
        }elseif ($row["atten_status"] == 'Holiday') {
            $color = 'linear-gradient(to bottom right, #1976D2 0%, #283593 100%)';
        }elseif ($row["atten_status"] == 'Weekend') {
            $color = 'linear-gradient(to bottom right, #ab47bc 0%, #4527a0 100%)';
        }
    
    
        $data[] = array(
            'id'            => $row["id"],
            'title'         => $cs_title,
            'start'         => $row["atten_date"],
            'end'           => $row["atten_date"],
            'description'   => $description,
            'background'         => $color
        );
    
    }
}


echo json_encode($data);

?>

<?php
//my-attendance-performance.php
require_once('../../db.php');
require_once('../../functions.php');


$output = array();

if(!CheckSession()){

    $output['status'] = 'error';
    $output['message'] = 'Cannot fetch data session is expired please login again';

    echo json_encode($output);
    exit;
}

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $user_id = $_SESSION['UseriD'];
    //check date range filter
    $is_date_range = $_POST['is_date_range'];

    if ($is_date_range == "No") {

        //fetch overall data
        $title = "Overall attendence performance data";

        //start overall data fetch
        //over all count data
        //count total present days
        $total_oa_present_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND atten_status = 'Present' AND atten_approve_status = 'Approved'";
        foreach(mysqli_query($conn,$total_oa_present_sql) as $total_oa_present_data) {
        }
        $total_oa_present = $total_oa_present_data['COUNT(*)'];
        //end count total present days

        //count total absent days
        $total_oa_absent_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND atten_status = 'Absent' AND atten_approve_status = 'Approved'";
        foreach(mysqli_query($conn,$total_oa_absent_sql) as $total_oa_absent_data) {
        }
        $total_oa_absent = $total_oa_absent_data['COUNT(*)'];
        //end count total absent days

        //count total leave days
        $total_oa_leave_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND atten_status = 'On Leave' AND atten_approve_status = 'Approved'";
        foreach(mysqli_query($conn,$total_oa_leave_sql) as $total_oa_leave_data) {
        }
        $total_oa_leave = $total_oa_leave_data['COUNT(*)'];
        //end count total leave days

        //count total tardiness days
        $total_oa_tardy_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND tardy = 'Yes' AND atten_approve_status = 'Approved'";
        foreach(mysqli_query($conn,$total_oa_tardy_sql) as $total_oa_tardy_data) {
        }
        $total_oa_tardy = $total_oa_tardy_data['COUNT(*)'];
        //end count total tardiness days

        //count total early check out days
        $total_oa_early_checkout_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND early_checkout = 'Yes' AND atten_approve_status = 'Approved'";
        foreach(mysqli_query($conn,$total_oa_early_checkout_sql) as $total_oa_early_checkout_data) {
        }
        $total_oa_early_checkout = $total_oa_early_checkout_data['COUNT(*)'];
        //end count total check out days

        //end over all count data

        $output['status']               = 'success';
        $output['PerformanceTitle']     = $title;
        $output['TotalPresents']        = $total_oa_present;
        $output['TotalAbsents']         = $total_oa_absent;
        $output['TotalLeaves']          = $total_oa_leave;
        $output['TotalTardies']         = $total_oa_tardy;
        $output['TotalEarlyCheckouts']  = $total_oa_early_checkout;


    }

    if ($is_date_range == "Yes") {

        //fetch overall data

        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'];

        $start_date_frmt = date("F j, Y", strtotime($start_date ));
        $start_end_frmt = date("F j, Y", strtotime($end_date ));

        $title = 'Attendence performance data <br><span class="fs-7"> from <span class="text-danger">'.$start_date_frmt.'</span> to <span class="text-danger">'.$start_end_frmt.'</span></span>';


        //start overall data fetch
        //over all count data
        //count total present days
        $total_oa_present_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND atten_status = 'Present' AND atten_approve_status = 'Approved' AND atten_date BETWEEN '$start_date' AND '$end_date'";
        foreach(mysqli_query($conn,$total_oa_present_sql) as $total_oa_present_data) {
        }
        $total_oa_present = $total_oa_present_data['COUNT(*)'];
        //end count total present days

        //count total absent days
        $total_oa_absent_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND atten_status = 'Absent' AND atten_approve_status = 'Approved' AND atten_date BETWEEN '$start_date' AND '$end_date'";
        foreach(mysqli_query($conn,$total_oa_absent_sql) as $total_oa_absent_data) {
        }
        $total_oa_absent = $total_oa_absent_data['COUNT(*)'];
        //end count total absent days

        //count total leave days
        $total_oa_leave_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND atten_status = 'On Leave' AND atten_approve_status = 'Approved' AND atten_date BETWEEN '$start_date' AND '$end_date'";
        foreach(mysqli_query($conn,$total_oa_leave_sql) as $total_oa_leave_data) {
        }
        $total_oa_leave = $total_oa_leave_data['COUNT(*)'];
        //end count total leave days

        //count total tardiness days
        $total_oa_tardy_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND tardy = 'Yes' AND atten_approve_status = 'Approved' AND atten_date BETWEEN '$start_date' AND '$end_date'";
        foreach(mysqli_query($conn,$total_oa_tardy_sql) as $total_oa_tardy_data) {
        }
        $total_oa_tardy = $total_oa_tardy_data['COUNT(*)'];
        //end count total tardiness days

        //count total early check out days
        $total_oa_early_checkout_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND early_checkout = 'Yes' AND atten_approve_status = 'Approved' AND atten_date BETWEEN '$start_date' AND '$end_date'";
        foreach(mysqli_query($conn,$total_oa_early_checkout_sql) as $total_oa_early_checkout_data) {
        }
        $total_oa_early_checkout = $total_oa_early_checkout_data['COUNT(*)'];
        //end count total check out days

        //end over all count data

        $output['status']               = 'success';
        $output['PerformanceTitle']     = $title;
        $output['TotalPresents']        = $total_oa_present;
        $output['TotalAbsents']         = $total_oa_absent;
        $output['TotalLeaves']          = $total_oa_leave;
        $output['TotalTardies']         = $total_oa_tardy;
        $output['TotalEarlyCheckouts']  = $total_oa_early_checkout;


    }



}else {
    $output['status'] = 'error';
    $output['message'] = 'Somthing wen wrong please try again';
}

echo json_encode($output);


?>

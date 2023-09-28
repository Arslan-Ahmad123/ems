<?php
//get-emp-performance-data.php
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

    if (module_permission($conn, 'read_col', 'Attendance Module')) {

        $user_id            = trim($_POST['emp_uid']);
        $atten_monthyear    = trim($_POST['atten_monthyear']);

        $full_name          = get_emp_data($conn, $user_id, 'full_name');

        $title = "Attendence performance data of '$atten_monthyear' for '$full_name'";


        //count total present days
        $total_oa_present_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND atten_status = 'Present' AND atten_approve_status = 'Approved' AND atten_month_year = '$atten_monthyear'";
        foreach(mysqli_query($conn,$total_oa_present_sql) as $total_oa_present_data) {
        }
        $total_oa_present = $total_oa_present_data['COUNT(*)'];
        //end count total present days

        //count total weekends days
        $total_oa_weekends_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND atten_status = 'Weekend' AND atten_approve_status = 'Approved' AND atten_month_year = '$atten_monthyear'";
        foreach(mysqli_query($conn,$total_oa_weekends_sql) as $total_oa_weekends_data) {
        }
        $total_oa_weekends = $total_oa_weekends_data['COUNT(*)'];
        //end count total weekends days

        //count total absent days
        $total_oa_absent_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND atten_status = 'Absent' AND atten_approve_status = 'Approved' AND atten_month_year = '$atten_monthyear'";
        foreach(mysqli_query($conn,$total_oa_absent_sql) as $total_oa_absent_data) {
        }
        $total_oa_absent = $total_oa_absent_data['COUNT(*)'];
        //end count total absent days

        //count total leave days
        $total_oa_leave_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND atten_status = 'On Leave' AND atten_approve_status = 'Approved' AND atten_month_year = '$atten_monthyear'";
        foreach(mysqli_query($conn,$total_oa_leave_sql) as $total_oa_leave_data) {
        }
        $total_oa_leave = $total_oa_leave_data['COUNT(*)'];
        //end count total leave days

        //count total holidays days
        $total_oa_holidays_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND atten_status = 'Holiday' AND atten_approve_status = 'Approved' AND atten_month_year = '$atten_monthyear'";
        foreach(mysqli_query($conn,$total_oa_holidays_sql) as $total_oa_holidays_data) {
        }
        $total_oa_holidays = $total_oa_holidays_data['COUNT(*)'];
        //end count total holidays days

        //count total tardiness days
        $total_oa_tardy_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND tardy = 'Yes' AND atten_approve_status = 'Approved' AND atten_month_year = '$atten_monthyear'";
        foreach(mysqli_query($conn,$total_oa_tardy_sql) as $total_oa_tardy_data) {
        }
        $total_oa_tardy = $total_oa_tardy_data['COUNT(*)'];
        //end count total tardiness days

        //count total early check out days
        $total_oa_early_checkout_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND early_checkout = 'Yes' AND atten_approve_status = 'Approved' AND atten_month_year = '$atten_monthyear'";
        foreach(mysqli_query($conn,$total_oa_early_checkout_sql) as $total_oa_early_checkout_data) {
        }
        $total_oa_early_checkout = $total_oa_early_checkout_data['COUNT(*)'];
        //end count total check out days


        $output['status']               = 'success';
        $output['PerformanceTitle']     = $title;
        $output['TotalPresents']        = $total_oa_present;
        $output['TotalWeekends']        = $total_oa_weekends;
        $output['TotalAbsents']         = $total_oa_absent;
        $output['TotalLeaves']          = $total_oa_leave;
        $output['TotalHolidays']        = $total_oa_holidays;
        $output['TotalTardies']         = $total_oa_tardy;
        $output['TotalEarlyCheckouts']  = $total_oa_early_checkout;



    }else{
        $output['status'] = 'error';
        $output['message'] = 'You dont have a permission';
    }

}else{
    $output['status'] = 'error';
    $output['message'] = 'Somthing wen wrong please try again';
}

echo json_encode($output);




?>

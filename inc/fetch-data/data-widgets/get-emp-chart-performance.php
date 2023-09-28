<?php
//get-emp-chart-performance.php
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

        $title = "Attendence performance chart of '$atten_monthyear' for '$full_name'";


        $sql = "SELECT user_id, ROUND((SUM(CASE WHEN atten_status = 'Present' THEN 1 ELSE 0 END)/COUNT(*)*100),2) as present_pa, ROUND((SUM(CASE WHEN atten_status = 'Absent' THEN 1 ELSE 0 END)/COUNT(*)*100),2) as absent_pa, ROUND((SUM(CASE WHEN atten_status = 'On Leave' THEN 1 ELSE 0 END)/COUNT(*)*100),2) as leave_pa, ROUND((SUM(CASE WHEN tardy = 'Yes' THEN 1 ELSE 0 END)/COUNT(*)*100),2) as tardy_pa, ROUND((SUM(CASE WHEN early_checkout = 'Yes' THEN 1 ELSE 0 END)/COUNT(*)*100),2) as early_checkout_pa FROM attendance_tbl WHERE user_id = '$user_id' AND atten_approve_status = 'Approved' AND atten_month_year = '$atten_monthyear'";
        foreach(mysqli_query($conn,$sql) as $row) {
        }

        $present_pa         = $row['present_pa'];
        $absent_pa          = $row['absent_pa'];
        $leave_pa           = $row['leave_pa'];
        $tardy_pa           = $row['tardy_pa'];
        $early_checkout_pa  = $row['early_checkout_pa'];



        $data = array("Present Rate"=>"$present_pa", "Absence Rate"=>"$absent_pa", "Leave Rate"=>"$leave_pa", "Tardiness Rate"=>"$tardy_pa", "Early Checkout Rate"=>"$early_checkout_pa");


        //initialize the array to store the processed data
        $jsonArray = array();


        //Converting the results into an associative array
        foreach($data as $status => $s_percentage) {
        $jsonArrayItem = array();
        $jsonArrayItem['label'] = $status;
        $jsonArrayItem['value'] = $s_percentage;
        //append the above created object into the main array.
        array_push($jsonArray, $jsonArrayItem);
        }


        $output['status']                       = 'success';
        $output['PerformanceChartTitle']        = $title;
        $output['ChartData']                    = $jsonArray;

    }else{
        $output['status'] = 'error';
        $output['message'] = 'You dont have a permission';
    }


}else {
    $output['status'] = 'error';
    $output['message'] = 'Somthing wen wrong please try again';
}

echo json_encode($output);    


?>
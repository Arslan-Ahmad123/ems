<?php
//get-my-attendance-chart-performance.php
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
        $title = "Overall attendence performance chart";

        $sql = "SELECT user_id, ROUND((SUM(CASE WHEN atten_status = 'Present' THEN 1 ELSE 0 END)/COUNT(*)*100),2) as present_pa, ROUND((SUM(CASE WHEN atten_status = 'Absent' THEN 1 ELSE 0 END)/COUNT(*)*100),2) as absent_pa, ROUND((SUM(CASE WHEN atten_status = 'On Leave' THEN 1 ELSE 0 END)/COUNT(*)*100),2) as leave_pa, ROUND((SUM(CASE WHEN tardy = 'Yes' THEN 1 ELSE 0 END)/COUNT(*)*100),2) as tardy_pa, ROUND((SUM(CASE WHEN early_checkout = 'Yes' THEN 1 ELSE 0 END)/COUNT(*)*100),2) as early_checkout_pa FROM attendance_tbl WHERE user_id = '$user_id' AND atten_approve_status = 'Approved'";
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

    }

    if ($is_date_range == "Yes") {

        //fetch overall data

        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'];

        $start_date_frmt = date("F j, Y", strtotime($start_date ));
        $start_end_frmt = date("F j, Y", strtotime($end_date ));

        $title = 'Attendence performance chart data <br><span class="fs-7"> from <span class="text-danger">'.$start_date_frmt.'</span> to <span class="text-danger">'.$start_end_frmt.'</span></span>';


        $sql = "SELECT user_id, ROUND((SUM(CASE WHEN atten_status = 'Present' THEN 1 ELSE 0 END)/COUNT(*)*100),2) as present_pa, ROUND((SUM(CASE WHEN atten_status = 'Absent' THEN 1 ELSE 0 END)/COUNT(*)*100),2) as absent_pa, ROUND((SUM(CASE WHEN atten_status = 'On Leave' THEN 1 ELSE 0 END)/COUNT(*)*100),2) as leave_pa, ROUND((SUM(CASE WHEN tardy = 'Yes' THEN 1 ELSE 0 END)/COUNT(*)*100),2) as tardy_pa, ROUND((SUM(CASE WHEN early_checkout = 'Yes' THEN 1 ELSE 0 END)/COUNT(*)*100),2) as early_checkout_pa FROM attendance_tbl WHERE user_id = '$user_id' AND atten_approve_status = 'Approved' AND atten_date BETWEEN '$start_date' AND '$end_date'";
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


    }



}else {
    $output['status'] = 'error';
    $output['message'] = 'Somthing wen wrong please try again';
}

echo json_encode($output);


?>

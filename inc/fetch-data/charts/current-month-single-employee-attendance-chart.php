<?php
//current-month-single-employee-attendance-chart.php

require_once('../../db.php');
require_once('../../functions.php');


//check session first
if(!CheckSession()){

    die("session Expired");
}

//basic-leads-chart.php
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $user_id = $_SESSION['UseriD'];
    $dt = new DateTime("now", new DateTimeZone('Asia/Karachi'));
    $atten_month_year =  $dt->format('M Y');

    $sql = "SELECT user_id, ROUND((SUM(CASE WHEN atten_status = 'Present' THEN 1 ELSE 0 END)/COUNT(*)*100),2) as present_pa, ROUND((SUM(CASE WHEN atten_status = 'Absent' THEN 1 ELSE 0 END)/COUNT(*)*100),2) as absent_pa, ROUND((SUM(CASE WHEN atten_status = 'On Leave' THEN 1 ELSE 0 END)/COUNT(*)*100),2) as leave_pa, ROUND((SUM(CASE WHEN tardy = 'Yes' THEN 1 ELSE 0 END)/COUNT(*)*100),2) as tardy_pa, ROUND((SUM(CASE WHEN early_checkout = 'Yes' THEN 1 ELSE 0 END)/COUNT(*)*100),2) as early_checkout_pa FROM attendance_tbl WHERE user_id = '$user_id' AND atten_approve_status = 'Approved' AND atten_month_year = '$atten_month_year'";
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

    //check if there is any data returned by the SQL Query
        //Converting the results into an associative array
        foreach($data as $status => $s_percentage) {
        $jsonArrayItem = array();
        $jsonArrayItem['label'] = $status;
        $jsonArrayItem['value'] = $s_percentage;
        //append the above created object into the main array.
        array_push($jsonArray, $jsonArrayItem);
        }

    //set the response content type as JSON
    header('Content-type: application/json');
    //output the return value of json encode using the echo function.
    echo json_encode($jsonArray);

}

?>

<?php
//attendance-break-events.php
require_once "../../../db.php";
require_once "../../../functions.php";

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

    $action = $_POST['event_action'];
    $user_id = $_SESSION['UseriD'];

    $dt = new DateTime("now", new DateTimeZone('Asia/Karachi'));
    $current_time     =  $dt->format('H:i:s');
    $current_date     =  $dt->format('Y-m-d');

    $break_status = "";

    //if break start
    if ($action == 'break_start') {

        $break_status = "Yes";

        $sql = "UPDATE attendance_tbl SET break_start_time=?, break_status=? WHERE user_id=? AND atten_date=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $current_time, $break_status, $user_id, $current_date);
        $stmt->execute();
        if ($stmt->error) {
            $output['status']  = "error";
            $output['message'] = "There is an error in database please try again.";
        }else {
            $output['status']  = "success";
            $output['message'] = "Break Time Started Successfully";
        }

    }
    // id break ends
    if ($action == 'break_end') {

        $break_status = "No";

        $sql = "UPDATE attendance_tbl SET break_end_time=?, break_status=? WHERE user_id=? AND atten_date=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $current_time, $break_status, $user_id, $current_date);
        $stmt->execute();
        if ($stmt->error) {
            $output['status']  = "error";
            $output['message'] = "There is an error in database please try again.";
        }else {
            $output['status']  = "success";
            $output['message'] = "Break Time Ended Successfully";
        }

    }


}

echo json_encode($output);



?>

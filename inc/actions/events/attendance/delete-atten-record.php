<?php
//delete-atten-record.php

include_once('../../../db.php');
require_once "../../../functions.php";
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

    if (module_permission($conn, 'delete_col', 'Attendance Module')) {

        $atten_id = trim($_POST['atten_id']);

        $sql = "SELECT * FROM attendance_tbl WHERE atten_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $atten_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        foreach ($result as $row) {
        }

        $attendance_of = $row['emp_name'];
        $attendance_date = $row['atten_date'];
        $attendance_status = $row['atten_status'];

        $action_by = get_emp_data($conn, $_SESSION['UseriD'], 'full_name');

        $del_stmt = $conn->prepare("DELETE FROM attendance_tbl WHERE atten_id=?");
        $del_stmt->bind_param("s", $atten_id);

        $rc = $del_stmt->execute();

        if (false===$rc) {

            $output['status']  = "error";
            $output['message'] = "There is an error in server please try again";
            mysqli_stmt_close($del_stmt);
            mysqli_close($conn);

        }else{

            $output['status']  = "success";
            $output['message'] = "Attendance record deleted successfully.";

            $wa_message = "*Employee Attendance Record Deleted On EMS*\n";
            $wa_message .= "*Action taken By*: '$action_by'\n";
            $wa_message .= "*Attendance Of*: '$attendance_of'\n";
            $wa_message .= "*Attendance Date*: '$attendance_date'\n";
            $wa_message .= "*Attendance Status*: '$attendance_status'\n";

        }


        
    }else {

        $output['status']  = "error";
        $output['message'] = "Sorry you dont have a permission";
        echo json_encode($output);
        exit;

    }

}else{
    $output['status']  = "error";
    $output['message'] = "Somthing went wrong please try again";
    echo json_encode($output);
    exit;
}

echo json_encode($output);

?>
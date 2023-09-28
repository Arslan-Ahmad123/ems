<?php
/*
process-hd-atten-approval-form.php
*/

include_once('../../db.php');
require_once "../../functions.php";
$output = array();

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){

    if (module_permission($conn, 'update_col', 'Attendance Module')) {

        $atten_approve_status   = $_POST['hd_atten_approve_status'];
        $atten_approved_by      = trim($_POST['hd_atten_approved_by']);
        $atten_id               = trim($_POST['hd_app_atten_id']);


        if ($atten_approve_status == 'Approved') {

            //prepare sql statment
            $sql = "UPDATE attendance_tbl SET atten_approve_status = ?, atten_approved_by = ? WHERE atten_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $atten_approve_status, $atten_approved_by, $atten_id);

            $rc = $stmt->execute();

            if (false===$rc) {
                $output['status']  = "error";
                $output['message'] = "There is an error in database please try again.";
            }else{
                $output['status']  = "success";
                $output['message'] = "Attendance approved successfully.";
                mysqli_stmt_close($stmt);
                mysqli_close($conn);
            }


        }


        if ($atten_approve_status == 'Decline') {

            $decline_remarks = $_POST['hd_decline_remarks'];

            //prepare sql statment
            $sql = "UPDATE attendance_tbl SET atten_approve_status = ?, atten_approved_by = ?, decline_remarks = ?  WHERE atten_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssss", $atten_approve_status, $atten_approved_by, $decline_remarks, $atten_id);

            $rc = $stmt->execute();

            if (false===$rc) {

                $output['status']  = "error";
                $output['message'] = "There is an error in database please try again.";

            }else{
                $output['status']  = "success";
                $output['message'] = "Attendance decline successfully.";
                mysqli_stmt_close($stmt);
                mysqli_close($conn);
            }




        }



    }else{
        $output['status']  = "error";
        $output['message'] = "Access denied! you don't have a permission.";
    }

}

echo json_encode($output);

?>

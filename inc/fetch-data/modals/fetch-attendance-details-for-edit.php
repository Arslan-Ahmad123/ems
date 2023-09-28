<?php
//fetch-attendance-details-for-edit.php

//department-events.php
require_once "../../db.php";
require_once "../../functions.php";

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


    if (module_permission($conn, 'update_col', 'Attendance Module')) {

        $attendance_id = $_POST['attendance_id'];

        $sql = "SELECT * FROM attendance_tbl WHERE atten_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $attendance_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        foreach ($result as $row) {
        }


        // if atten is present
        if ($row['atten_status'] == 'Present') {
            
            $work_type = '
                <option value="'.$row['work_type'].'" selected>'.$row['work_type'].'</option>
                <option value="OnBoard">OnBoard</option>
                <option value="WFH">WFH(Work From Home)</option>
                <option value="OnField">OnField</option>            
            ';

            $tardy = '';

            if (!empty($row['tardy'])) {

                $tardy = '
                    <option value="'.$row['tardy'].'" selected>'.$row['tardy'].'</option>
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>            
                ';

            }else {

                $tardy = '
                    <option value="">Choose</option>
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>            
                ';

            }

            $early_checkout = '';

            if (!empty($row['early_checkout'])) {

                $early_checkout = '
                    <option value="'.$row['early_checkout'].'" selected>'.$row['early_checkout'].'</option>
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>            
                ';

            }else {

                $early_checkout = '
                    <option value="">Choose</option>
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>            
                ';

            }


            $output['atten_edit_atten_status']      = $row['atten_status'];
            $output['atten_edit_work_type']         = $work_type;
            $output['edit_atten_date']              = $row['atten_date'];
            $output['edit_atten_date_check_out']    = $row['check_out_d'];
            $output['edit_check_in_t']              = $row['check_in_t'];
            $output['edit_break_status']            = $row['break_status'];
            $output['edit_break_start_time']        = $row['break_start_time'];
            $output['edit_break_end_time']          = $row['break_end_time'];
            $output['edit_check_out_t']             = $row['check_out_t'];
            $output['atten_edit_tardy']             = $tardy;
            $output['atten_edit_early_checkout']    = $early_checkout;
            $output['atten_edit_attendee_remarks']  = $row['attendee_remarks'];


        }

        //if atten on leave
        if ($row['atten_status'] == 'On Leave') {
            

            $leave_type = '
                <option value="'.$row['leave_type'].'" selected>'.$row['leave_type'].'</option>
                <option value="Sick leave">Sick leave</option>
                <option value="Casual leave">Casual leave</option>
                <option value="Maternity leave">Maternity leave</option>
                <option value="Paternity leave">Paternity leave</option>
                <option value="Bereavement leave">Bereavement leave</option>
                <option value="Compensatory leave">Compensatory leave</option>
                <option value="Sabbatical leave">Sabbatical leave</option>
                <option value="Other">Other</option>      
            ';

            $paid_leave = '
                <option value="'.$row['paid_leave'].'" selected>'.$row['paid_leave'].'</option>
                <option value="Yes">Yes</option>
                <option value="No">No</option>     
            ';


            $output['atten_edit_atten_status']      = $row['atten_status'];
            $output['atten_edit_leave_type']        = $leave_type;
            $output['atten_edit_paid_leave']        = $paid_leave;
            $output['edit_atten_date']              = $row['atten_date'];
            $output['atten_edit_leave_remarks']     = $row['leave_remarks'];


        }

        //if atten absent
        if ($row['atten_status'] == 'Absent') {
            

            $output['atten_edit_atten_status']              = $row['atten_status'];
            $output['edit_atten_date']                      = $row['atten_date'];
            $output['atten_edit_absent_attendee_remarks']   = $row['attendee_remarks'];


        }

        //if atten weekend
        if ($row['atten_status'] == 'Weekend') {
            

            $output['atten_edit_atten_status']               = $row['atten_status'];
            $output['edit_atten_date']                       = $row['atten_date'];
            $output['atten_edit_weekend_attendee_remarks']   = $row['attendee_remarks'];

        }

        //if atten holiday
        if ($row['atten_status'] == 'Holiday') {


            $holiday_paid = '
                <option value="'.$row['holiday_paid'].'" selected>'.$row['holiday_paid'].'</option>
                <option value="Yes">Yes</option>
                <option value="No">No</option>     
            ';

            
            $output['atten_edit_atten_status']               = $row['atten_status'];
            $output['edit_atten_holiday_name']               = $row['holiday_name'];
            $output['atten_edit_paid_holiday']               = $holiday_paid;
            $output['edit_atten_date']                       = $row['atten_date'];
            $output['atten_edit_holiday_attendee_remarks']   = $row['attendee_remarks'];

        }


    }else{

        $output['status']  = "error";
        $output['message'] = "You Dont have a permission";   

    }



}else{

    $output['status']  = "error";
    $output['message'] = "Form Method is not defined";

}

echo json_encode($output);


?>
<?php
//my-attendance-datatable.php
require_once('../../db.php');
require_once('../../functions.php');
if(!CheckSession()){

    $output = "Session Expired";
    echo json_encode($output);
    exit;

}

$user_id = $_SESSION['UseriD'];

$data_not_available = '<span class="fs-9 text-danger">Data Not Available</span>';

$columns = array('atten_date', 'atten_day', 'atten_status', 'tardy', 'early_checkout', 'atten_approve_status');

$query = 'SELECT * FROM attendance_tbl WHERE user_id = "'.$user_id.'" AND ';

$adt_title = 'Overall Attendence data grid';

if($_POST["is_date_range"] == "Yes"){

    $start_date = $_POST['start_date'];
    $end_date   = $_POST['end_date'];


    $start_date_frmt = date("F j, Y", strtotime($start_date ));
    $start_end_frmt = date("F j, Y", strtotime($end_date ));

    $adt_title = 'Attendence data <span class="fs-7"> from <span class="text-danger">'.$start_date_frmt.'</span> to <span class="text-danger">'.$start_end_frmt.'</span></span>';

    $attendance_status_array = explode(",", $_POST["attendance_status"]);
    $attendance_status_q = '"' . implode('", "', $attendance_status_array) . '"';

    $attendance_approval_status_array = explode(",", $_POST["attendance_approval_status"]);
    $attendance_approval_status_q = '"' . implode('", "', $attendance_approval_status_array) . '"';


    $query .= 'atten_date BETWEEN "'.$start_date.'" AND "'.$end_date.'" AND atten_status IN ('.$attendance_status_q.') AND atten_approve_status IN ('.$attendance_approval_status_q.') AND';

}

if(isset($_POST["search"]["value"])){
    $query .= '
    (tardy LIKE "%'.$_POST["search"]["value"].'%"
    OR early_checkout LIKE "%'.$_POST["search"]["value"].'%"
    OR atten_status LIKE "%'.$_POST["search"]["value"].'%"
    OR atten_approve_status LIKE "%'.$_POST["search"]["value"].'%"
    OR atten_approved_by LIKE "%'.$_POST["search"]["value"].'%"
    OR leave_type LIKE "%'.$_POST["search"]["value"].'%"
    OR work_type LIKE "%'.$_POST["search"]["value"].'%"
    OR attendee_remarks LIKE "%'.$_POST["search"]["value"].'%"
    OR decline_remarks LIKE "%'.$_POST["search"]["value"].'%"
    OR leave_remarks LIKE "%'.$_POST["search"]["value"].'%"
    OR check_out_remarks LIKE "%'.$_POST["search"]["value"].'%")
    ';
}

if(isset($_POST["order"])) {
    $query .= 'ORDER BY '.$columns[$_POST['order']['0']['column']].' '.$_POST['order']['0']['dir'].'
    ';
}else {
    $query .= 'ORDER BY atten_date DESC ';
}

$query1 = '';

if($_POST["length"] != -1) {
    $query1 = 'LIMIT ' . $_POST['start'] . ', ' . $_POST['length'];
}

$number_filter_row = mysqli_num_rows(mysqli_query($conn, $query));

$result = mysqli_query($conn, $query . $query1);

$data = array();

while($row = mysqli_fetch_array($result)) {

    $atten_status = "";
    if ($row["atten_status"] == 'Present') {
        $atten_status = '<span class="chip success">PRESENT</span>';
    }elseif ($row["atten_status"] == 'Absent') {
        $atten_status = '<span class="chip danger">ABSENT</span>';
    }elseif ($row["atten_status"] == 'On Leave') {
        $atten_status = '<span class="chip warning">ON LEAVE</span>';
    }

    $atten_approve_status = '';
    if ($row["atten_approve_status"] == 'Approved') {
        $atten_approve_status = '
            <div class="icon-container third">
                <div class="status-badge app">
                <div class="status-icon">
                    <i class="fas fa-thumbs-up"></i>
                </div>
                <div class="status-text">
                    <span>APPROVED</span>
                </div>
                </div>
            </div>
        ';
    }elseif ($row["atten_approve_status"] == 'Pending') {

        $atten_approve_status = '
            <div class="icon-container third">
                <div class="status-badge hold">
                <div class="status-icon">
                    <i class="fas fa-hand-paper"></i>
                </div>
                <div class="status-text">
                    <span>PENDING</span>
                </div>
                </div>
            </div>
        ';

    }elseif ($row["atten_approve_status"] == 'Decline') {

        $atten_approve_status = '
            <div class="icon-container third">
                <div class="status-badge final">
                <div class="status-icon">
                    <i class="fa-regular fa-file-excel"></i>
                </div>
                <div class="status-text">
                    <span>DECLINE</span>
                </div>
                </div>
            </div>
        ';

    }

    $tardy = "";
    if ($row["atten_status"] == 'Absent' || $row["atten_status"] == 'On Leave' || $row["atten_status"] == 'Holiday') {
        $tardy = $data_not_available;
    }elseif ($row["atten_status"] == 'Present') {

        if ($row['tardy'] == 'No') {
            $tardy = '<span class="badge badge-light-success">NO</span>';
        }elseif ($row['tardy'] == 'Yes') {
            $tardy = '<span class="badge badge-light-danger">YES</span>';
        }


    }

    $early_checkout = "";
    if ($row["atten_status"] == 'Absent' || $row["atten_status"] == 'On Leave' || $row["atten_status"] == 'Holiday') {
        $early_checkout = $data_not_available;
    }elseif ($row["atten_status"] == 'Present') {

        if ($row['early_checkout'] == 'No') {
            $early_checkout = '<span class="badge badge-light-success">NO</span>';
        }elseif ($row['early_checkout'] == 'Yes') {
            $early_checkout = '<span class="badge badge-light-danger">YES</span>';
        }


    }



    $sub_array = array();
    $sub_array['AttenDate']         = date("F j, Y", strtotime($row["atten_date"]));
    $sub_array['AttenDay']          = $row["atten_day"];
    $sub_array['AttenStatus']       = $row["atten_status"];
    $sub_array['Tardy']             = $tardy;
    $sub_array['EarlyCheckOut']     = $early_checkout;
    $sub_array['ApprovalStatus']    = $row["atten_approve_status"];
    $sub_array['Action']    = '<button class="custom-btn btn-3 view-atten-details" data-id="'.$row["id"].'"><span>View Full Details</span></button>';
    $data[] = $sub_array;

}

function get_all_data($conn) {
    $user_id = $_SESSION['UseriD'];
    $query = 'SELECT * FROM attendance_tbl WHERE user_id = "'.$user_id.'"';
    $result = mysqli_query($conn, $query);
    return mysqli_num_rows($result);
}

$output = array(
    "draw"    => intval($_POST["draw"]),
    "recordsTotal"  =>  get_all_data($conn),
    "recordsFiltered" => $number_filter_row,
    "data"    => $data,
    "adt_title"    => $adt_title

);

echo json_encode($output);




?>

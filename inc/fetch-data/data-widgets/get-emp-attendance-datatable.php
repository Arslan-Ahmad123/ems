<?php
//get-emp-attendance-datatable.php

require_once('../../db.php');
require_once('../../functions.php');
if(!CheckSession()){

    $output = "Session Expired";
    echo json_encode($output);
    exit;

}

$user_id            = trim($_POST['emp_uid']);
$atten_monthyear    = trim($_POST['atten_monthyear']);

$full_name          = get_emp_data($conn, $user_id, 'full_name');

$data_not_available = '<span class="fs-9 text-danger">Data Not Available</span>';

$columns = array('atten_date', 'atten_day', 'atten_status', 'tardy', 'early_checkout', 'atten_approve_status');

$query = 'SELECT * FROM attendance_tbl WHERE user_id = "'.$user_id.'" AND atten_month_year = "'.$atten_monthyear.'" AND ';

$adt_title = "Attendence data grid of '$atten_monthyear' for '$full_name'";



if(isset($_POST["search"]["value"])){
    $query .= '
    (atten_id LIKE "%'.$_POST["search"]["value"].'%"
    OR tardy LIKE "%'.$_POST["search"]["value"].'%"
    OR early_checkout LIKE "%'.$_POST["search"]["value"].'%"
    OR atten_status LIKE "%'.$_POST["search"]["value"].'%"
    OR atten_approve_status LIKE "%'.$_POST["search"]["value"].'%"
    OR atten_approved_by LIKE "%'.$_POST["search"]["value"].'%"
    OR leave_type LIKE "%'.$_POST["search"]["value"].'%"
    OR work_type LIKE "%'.$_POST["search"]["value"].'%"
    OR attendee_remarks LIKE "%'.$_POST["search"]["value"].'%"
    OR decline_remarks LIKE "%'.$_POST["search"]["value"].'%"
    OR leave_remarks LIKE "%'.$_POST["search"]["value"].'%"
    OR atten_date LIKE "%'.$_POST["search"]["value"].'%"
    OR atten_day LIKE "%'.$_POST["search"]["value"].'%"
    OR holiday_name LIKE "%'.$_POST["search"]["value"].'%"
    OR check_out_remarks LIKE "%'.$_POST["search"]["value"].'%")
    ';
}

if(isset($_POST["order"])) {
    $query .= 'ORDER BY '.$columns[$_POST['order']['0']['column']].' '.$_POST['order']['0']['dir'].'
    ';
}else {
    $query .= 'ORDER BY atten_date ASC ';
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
    $sub_array['AtteniD']           = $row["atten_id"];
    $sub_array['AttenDate']         = date("F j, Y", strtotime($row["atten_date"]));
    $sub_array['AttenDay']          = $row["atten_day"];
    $sub_array['AttenStatus']       = $row["atten_status"];
    $sub_array['Tardy']             = $tardy;
    $sub_array['EarlyCheckOut']     = $early_checkout;
    $sub_array['ApprovalStatus']    = $row["atten_approve_status"];
    $sub_array['Action']    = '<div class="dropdown">
                                    <button class="btn btn-sm btn-primary rounded-lg dropdown-toggle" type="button" id="dropdownMenu-'.$row["atten_id"].'" data-bs-toggle="dropdown" aria-expanded="false">
                                        Select
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenu-'.$row["atten_id"].'">
                                        <li><a class="dropdown-item view-atten-details" href="javascript:void(0)" data-attenid = "'.$row["atten_id"].'" data-userid = "'.$row["user_id"].'" >View Details</a></li>
                                        <li><a class="dropdown-item ext-approve-atten" data-extattenid = "'.$row["atten_id"].'"  href="javascript:void(0)">Approve Attendance</a></li>
                                        <li><a class="dropdown-item ext-edit-atten" data-extattenid = "'.$row["atten_id"].'" href="javascript:void(0)">Edit / Update</a></li>
                                        <li><a class="dropdown-item ext-delete-atten" data-extattenid = "'.$row["atten_id"].'" href="javascript:void(0)">Delete</a></li>
                                    </ul>
                                </div>';
    $data[] = $sub_array;

}

function get_all_data($conn) {
    $user_id            = trim($_POST['emp_uid']);
    $atten_monthyear    = trim($_POST['atten_monthyear']);
    $query = 'SELECT * FROM attendance_tbl WHERE user_id = "'.$user_id.'" AND atten_month_year = "'.$atten_monthyear.'"';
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
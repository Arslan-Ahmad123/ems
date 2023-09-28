<?php
//fetch-checked-in-present-employees.php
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


    $is_day_filter = $_POST['is_day_filter'];

    if ($is_day_filter == 'No') {

        $check_date = date('Y-m-d');

        $query = "SELECT attendance_tbl.atten_id, attendance_tbl.check_in_t, attendance_tbl.check_out_t, attendance_tbl.tardy, attendance_tbl.early_checkout, attendance_tbl.atten_approve_status, attendance_tbl.atten_approved_by, attendance_tbl.public_ip, attendance_tbl.ip_validation, attendance_tbl.latitude, attendance_tbl.longitude, attendance_tbl.in_radius, employee_tbl.user_id, employee_tbl.full_name, employee_tbl.company_name, employee_tbl.department_name, employee_tbl.designation, employee_tbl.work_shift, employee_tbl.shift_start_time, employee_tbl.shift_end_time FROM `attendance_tbl` JOIN employee_tbl ON employee_tbl.user_id = attendance_tbl.user_id WHERE attendance_tbl.atten_status = 'Present' AND attendance_tbl.atten_date = '$check_date'";
        $statement = $conn->prepare($query);
        $statement->execute();
        $tablebody = '';
        $resultSet = $statement->get_result();
        $data = $resultSet->fetch_all(MYSQLI_ASSOC);
        $num_rows = count($data);

        if ($num_rows <= 0) {

            $output_table_data = '
                <div class="fs-2hx fw-bold text-gray-800 text-center mb-13">
                    <span class="position-relative d-inline-block text-danger">
                        <span class="text-danger opacity-75-hover">Data Not Available</span>
                        <!--begin::Separator-->
                        <span class="position-absolute opacity-15 bottom-0 start-0 border-4 border-danger border-bottom w-100"></span>
                        <!--end::Separator-->
                    </span>
                </div>
            ';

            $output['status'] = 'success';
            $output['ChkInPreEmpTableData'] = $output_table_data;

        }else {


            foreach($data as $row)
            {

                $at_id = $row["atten_id"];
                $u_id = $row["user_id"];

                $on_click = "fetch_single_attendance_details('AiD-338n20FN8', 'ems-uid-524zjt4d6');";

                $tablebody .= '
                    <tr>
                        <td>
                            <span class="fw-bold d-block fs-9">Name: '.$row["full_name"].'</span>
                            <span class="fw-semibold d-block fs-9">Designation: '.$row["designation"].'</span>
                            <span class="fw-semibold d-block fs-9">Company: '.$row["company_name"].'</span>
                            <span class="fw-semibold d-block fs-9">Department: '.$row["department_name"].'</span>
                            <span class="fw-semibold d-block fs-9">Work Shift: '.$row["work_shift"].'</span>
                        </td>
                        <td>
                            <span class="fw-bold d-block fs-9">Start: '.$row["shift_start_time"].'</span>
                            <span class="fw-bold d-block fs-9">End: '.$row["shift_end_time"].'</span>
                        </td>
                        <td>
                            <span class="fw-bold d-block fs-9">Check-in: '.$row["check_in_t"].'</span>
                            <span class="fw-bold d-block fs-9">Tardy: '.$row["tardy"].'</span>
                        </td>
                        <td>
                            <span class="fw-bold d-block fs-9">Check-out: '.$row["check_out_t"].'</span>
                            <span class="fw-bold d-block fs-9">Early Out: '.$row["early_checkout"].'</span>
                        </td>
                        <td>
                            <span class="fw-bold d-block fs-9">iP: '.$row["public_ip"].'</span>
                            <span class="fw-bold d-block fs-9">Valid iP: '.$row["ip_validation"].'</span>
                            <span class="fw-bold d-block fs-9">In Radius: '.$row["in_radius"].'</span>
                            <span class="fw-bold d-block fs-9">Location: <a href="https://maps.google.com/?q='.$row["latitude"].','.$row["longitude"].'" target="_blank">Open Map</a></span>
                        </td>
                        <td>
                            <span class="fw-bold d-block fs-9">Approval Status: '.$row["atten_approve_status"].'</span>
                            <span class="fw-bold d-block fs-9">Approved By: '.$row["atten_approved_by"].'</span>
                        </td>

                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-primary rounded-lg dropdown-toggle" type="button" id="dropdownMenu-'.$row["atten_id"].'" data-bs-toggle="dropdown" aria-expanded="false">
                                    Select
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenu-'.$row["atten_id"].'">
                                    <li><a class="dropdown-item view-atten-details" href="javascript:void(0)" data-attenid = "'.$row["atten_id"].'" data-userid = "'.$row["user_id"].'" >View Details</a></li>
                                    <li><a class="dropdown-item hd-approve-atten" data-attenid = "'.$row["atten_id"].'"  href="javascript:void(0)">Approve Attendance</a></li>
                                    <li><a class="dropdown-item hd-edit-atten" data-attenid = "'.$row["atten_id"].'" href="javascript:void(0)">Edit / Update</a></li>
                                </ul>
                            </div>
                        </td>

                    </tr>
                ';
            }


            $output_table_data = '
                <table width="100%" style="background-image: linear-gradient(45deg, #1B5E20, #1B5E20) !important; background-repeat: repeat-x !important;">
                    <!--begin::Table head-->
                    <thead>
                        <tr>
                            <th class="text-white fw-bold text-hover-primary mb-1 fs-8">Employee</th>
                            <th class="text-white fw-bold text-hover-primary mb-1 fs-8">Shift Timing</th>
                            <th class="text-white fw-bold text-hover-primary mb-1 fs-8">Check-in</th>
                            <th class="text-white fw-bold text-hover-primary mb-1 fs-8">Check-out</th>
                            <th class="text-white fw-bold text-hover-primary mb-1 fs-8">iP/Location</th>
                            <th class="text-white fw-bold text-hover-primary mb-1 fs-8">Status</th>
                            <th class="text-white fw-bold text-hover-primary mb-1 fs-8">Actions</th>
                        </tr>
                    </thead>
                    <!--end::Table head-->
                    <!--begin::Table body-->
                    <tbody>
                        '.$tablebody.'
                    </tbody>
                    <!--end::Table body-->
                </table>
            ';

            $output['status'] = 'success';
            $output['ChkInPreEmpTableData'] = $output_table_data;


        }






    }


    if ($is_day_filter == 'Yes') {


        $check_date = $_POST['day_filter'];

        $query = "SELECT attendance_tbl.atten_id, attendance_tbl.check_in_t, attendance_tbl.check_out_t, attendance_tbl.tardy, attendance_tbl.early_checkout, attendance_tbl.atten_approve_status, attendance_tbl.atten_approved_by, attendance_tbl.public_ip, attendance_tbl.ip_validation, attendance_tbl.latitude, attendance_tbl.longitude, attendance_tbl.in_radius, employee_tbl.user_id, employee_tbl.full_name, employee_tbl.company_name, employee_tbl.department_name, employee_tbl.designation, employee_tbl.work_shift, employee_tbl.shift_start_time, employee_tbl.shift_end_time FROM `attendance_tbl` JOIN employee_tbl ON employee_tbl.user_id = attendance_tbl.user_id WHERE attendance_tbl.atten_status = 'Present' AND attendance_tbl.atten_date = '$check_date'";
        $statement = $conn->prepare($query);
        $statement->execute();
        $tablebody = '';
        $resultSet = $statement->get_result();
        $data = $resultSet->fetch_all(MYSQLI_ASSOC);
        $num_rows = count($data);

        if ($num_rows <= 0) {

            $output_table_data = '
                <div class="fs-2hx fw-bold text-gray-800 text-center mb-13">
                    <span class="position-relative d-inline-block text-danger">
                        <span class="text-danger opacity-75-hover">Data Not Available</span>
                        <!--begin::Separator-->
                        <span class="position-absolute opacity-15 bottom-0 start-0 border-4 border-danger border-bottom w-100"></span>
                        <!--end::Separator-->
                    </span>
                </div>
            ';

            $output['status'] = 'success';
            $output['ChkInPreEmpTableData'] = $output_table_data;

        }else {


            foreach($data as $row)
            {
                $tablebody .= '
                    <tr>
                        <td>
                            <span class="fw-bold d-block fs-9">Name: '.$row["full_name"].'</span>
                            <span class="fw-semibold d-block fs-9">Designation: '.$row["designation"].'</span>
                            <span class="fw-semibold d-block fs-9">Company: '.$row["company_name"].'</span>
                            <span class="fw-semibold d-block fs-9">Department: '.$row["department_name"].'</span>
                            <span class="fw-semibold d-block fs-9">Work Shift: '.$row["work_shift"].'</span>
                        </td>
                        <td>
                            <span class="fw-bold d-block fs-9">Start: '.$row["shift_start_time"].'</span>
                            <span class="fw-bold d-block fs-9">End: '.$row["shift_end_time"].'</span>
                        </td>
                        <td>
                            <span class="fw-bold d-block fs-9">Check-in: '.$row["check_in_t"].'</span>
                            <span class="fw-bold d-block fs-9">Tardy: '.$row["tardy"].'</span>
                        </td>
                        <td>
                            <span class="fw-bold d-block fs-9">Check-out: '.$row["check_out_t"].'</span>
                            <span class="fw-bold d-block fs-9">Early Out: '.$row["early_checkout"].'</span>
                        </td>
                        <td>
                            <span class="fw-bold d-block fs-9">iP: '.$row["public_ip"].'</span>
                            <span class="fw-bold d-block fs-9">Valid iP: '.$row["ip_validation"].'</span>
                            <span class="fw-bold d-block fs-9">In Radius: '.$row["in_radius"].'</span>
                            <span class="fw-bold d-block fs-9">Location: <a href="https://maps.google.com/?q='.$row["latitude"].','.$row["longitude"].'" target="_blank">Open Map</a></span>
                        </td>
                        <td>
                            <span class="fw-bold d-block fs-9">Approval Status: '.$row["atten_approve_status"].'</span>
                            <span class="fw-bold d-block fs-9">Approved By: '.$row["atten_approved_by"].'</span>
                        </td>

                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-primary rounded-lg dropdown-toggle" type="button" id="dropdownMenu-'.$row["atten_id"].'" data-bs-toggle="dropdown" aria-expanded="false">
                                    Select
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenu-'.$row["atten_id"].'">
                                    <li><a class="dropdown-item view-atten-details" href="javascript:void(0)" data-attenid = "'.$row["atten_id"].'" data-userid = "'.$row["user_id"].'" >View Details</a></li>
                                    <li><a class="dropdown-item hd-approve-atten" data-attenid = "'.$row["atten_id"].'"  href="javascript:void(0)">Approve Attendance</a></li>
                                    <li><a class="dropdown-item hd-edit-atten" data-attenid = "'.$row["atten_id"].'" href="javascript:void(0)">Edit / Update</a></li>
                                </ul>
                            </div>
                        </td>

                    </tr>
                ';
            }


            $output_table_data = '
                <table width="100%" style="background-image: linear-gradient(45deg, #1B5E20, #1B5E20) !important; background-repeat: repeat-x !important;">
                    <!--begin::Table head-->
                    <thead>
                        <tr>
                            <th class="text-white fw-bold text-hover-primary mb-1 fs-8">Employee</th>
                            <th class="text-white fw-bold text-hover-primary mb-1 fs-8">Shift Timing</th>
                            <th class="text-white fw-bold text-hover-primary mb-1 fs-8">Check-in</th>
                            <th class="text-white fw-bold text-hover-primary mb-1 fs-8">Check-out</th>
                            <th class="text-white fw-bold text-hover-primary mb-1 fs-8">iP/Location</th>
                            <th class="text-white fw-bold text-hover-primary mb-1 fs-8">Status</th>
                            <th class="text-white fw-bold text-hover-primary mb-1 fs-8">Actions</th>
                        </tr>
                    </thead>
                    <!--end::Table head-->
                    <!--begin::Table body-->
                    <tbody>
                        '.$tablebody.'
                    </tbody>
                    <!--end::Table body-->
                </table>
            ';

            $output['status'] = 'success';
            $output['ChkInPreEmpTableData'] = $output_table_data;


        }


    }




}else {
    $output['status'] = 'error';
    $output['message'] = 'Somthing wen wrong please try again';
}

echo json_encode($output);

?>

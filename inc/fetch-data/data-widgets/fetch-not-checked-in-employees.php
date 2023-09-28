<?php
//fetch-not-checked-in-employees.php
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
        $query = "SELECT * FROM employee_tbl WHERE NOT EXISTS (SELECT user_id FROM attendance_tbl WHERE employee_tbl.user_id = attendance_tbl.user_id AND atten_date = '$check_date') AND user_status = 'Active'";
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
            $output['NotChkInPreEmpTableData'] = $output_table_data;

        }else {

            foreach($data as $row)
            {

                //$at_id = $row["atten_id"];
                $u_id = $row["user_id"];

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
                            <span class="fw-bold d-block fs-9">Not Checked-in</span>
                        </td>

                        <td>
                            <span class="fw-bold d-block fs-9"><a href="javascript:void(0)" data-uid = "'.$row["user_id"].'" data-fname = "'.$row["full_name"].'" class="btn-two blue mini takeattenbtn">Take Attendance</a></span>
                        </td>

                    </tr>
                ';
            }

            $output_table_data = '
                <table width="100%" style="background-image: linear-gradient(45deg, #f57c00, #f57c00) !important; background-repeat: repeat-x !important;">
                    <!--begin::Table head-->
                    <thead>
                        <tr>
                            <th class="text-white fw-bold text-hover-primary mb-1 fs-8">Employee</th>
                            <th class="text-white fw-bold text-hover-primary mb-1 fs-8">Shift Timing</th>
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
            $output['NotChkInPreEmpTableData'] = $output_table_data;
        }

    }

    if ($is_day_filter == 'Yes') {

        $check_date = $_POST['day_filter'];
        $query = "SELECT * FROM employee_tbl WHERE NOT EXISTS (SELECT user_id FROM attendance_tbl WHERE employee_tbl.user_id = attendance_tbl.user_id AND atten_date = '$check_date') AND user_status = 'Active'";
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
            $output['NotChkInPreEmpTableData'] = $output_table_data;

        }else {

            foreach($data as $row)
            {

                //$at_id = $row["atten_id"];
                $u_id = $row["user_id"];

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
                            <span class="fw-bold d-block fs-9">Not Checked-in</span>
                        </td>

                        <td>
                            <span class="fw-bold d-block fs-9"><a href="javascript:void(0)" data-uid = "'.$row["user_id"].'" data-fname = "'.$row["full_name"].'" class="btn-two blue mini takeattenbtn">Take Attendance</a></span>
                        </td>

                    </tr>
                ';
            }

            $output_table_data = '
                <table width="100%" style="background-image: linear-gradient(45deg, #f57c00, #f57c00) !important; background-repeat: repeat-x !important;">
                    <!--begin::Table head-->
                    <thead>
                        <tr>
                            <th class="text-white fw-bold text-hover-primary mb-1 fs-8">Employee</th>
                            <th class="text-white fw-bold text-hover-primary mb-1 fs-8">Shift Timing</th>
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
            $output['NotChkInPreEmpTableData'] = $output_table_data;
        }

    }

}else {
    $output['status'] = 'error';
    $output['message'] = 'Somthing wen wrong please try again';
}

echo json_encode($output);


?>

<?php
//departments-list.php
require_once('../../db.php');
require_once('../../functions.php');
if(!CheckSession()){

    $output = "Session Expired";
    echo json_encode($output);
    exit;

}

if ($_SESSION['UserType'] == 'Admin') {


    $data_not_available = '<span class="fs-7 text-danger d-flex align-items-center"><span class="bullet bullet-dot bg-danger me-2"></span>Data Not Available</span>';

    $columns = array('department_name', 'company_name', 'department_head_name', 'data_view', 'created_at');

    $query = 'SELECT * FROM departments_tbl WHERE ';



    if(isset($_POST["search"]["value"])){
        $query .= '
        (department_name LIKE "%'.$_POST["search"]["value"].'%"
        OR company_name LIKE "%'.$_POST["search"]["value"].'%"
        OR department_head_name LIKE "%'.$_POST["search"]["value"].'%")
        ';
    }

    if(isset($_POST["order"])) {
        $query .= 'ORDER BY '.$columns[$_POST['order']['0']['column']].' '.$_POST['order']['0']['dir'].'
        ';
    }else {
        $query .= 'ORDER BY id DESC ';
    }

    $query1 = '';

    if($_POST["length"] != -1) {
        $query1 = 'LIMIT ' . $_POST['start'] . ', ' . $_POST['length'];
    }

    $number_filter_row = mysqli_num_rows(mysqli_query($conn, $query));

    $result = mysqli_query($conn, $query . $query1);

    $data = array();

    while($row = mysqli_fetch_array($result)) {

        $department_head_name = ($row['department_head_name'] !== null && !empty($row['department_head_name']) ? $row['department_head_name'] : $data_not_available);

        $data_view = ($row['data_view'] !== null && !empty($row['data_view']) ? $row['data_view'] : $data_not_available);

        $sub_array = array();

        $sub_array['DepartmentName']        = $row["department_name"];
        $sub_array['CompanyName']           = $row["company_name"];
        $sub_array['DepartmentHeadName']    = $department_head_name;
        $sub_array['DataView']              = $data_view;
        $sub_array['CreatedOn']             = date("F j, Y", strtotime($row["created_at"]));
        $sub_array['Action']    = '<button class="custom-btn btn-3 edit-department" data-id="'.$row["department_id"].'"><span>Edit</span></button><button class="custom-btn btn-5 ms-2 delete-department" data-id="'.$row["department_id"].'"><span>Delete</span></button>';
        $data[] = $sub_array;

    }

    function get_all_data($conn) {
        $query = 'SELECT * FROM departments_tbl';
        $result = mysqli_query($conn, $query);
        return mysqli_num_rows($result);
    }

    $output = array(
        "draw"    => intval($_POST["draw"]),
        "recordsTotal"  =>  get_all_data($conn),
        "recordsFiltered" => $number_filter_row,
        "data"    => $data

    );

    echo json_encode($output);



}





?>

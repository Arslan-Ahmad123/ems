<?php
//fetch-atten-page-filter-options.php
include_once('../../../db.php');
require_once "../../../functions.php";
$output = array();

if(!CheckSession()){
    $output['status']  = "error";
    $output['message'] = "Sesseion is expired refresh the page to login again";
    echo json_encode($output);
    exit();
}

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){

    //get post vars
    $action      = trim($_POST['action']);

    //if action is fetch employees list
    if ($action == 'fetch_emp_list') {

        $company_id = trim($_POST['company_id']);

        $query = "SELECT * FROM employee_tbl WHERE company_id = '$company_id' ORDER BY id ASC";
        $statement = $conn->prepare($query);
        $statement->execute();
        $output_dt = '<option value="">Choose</option>';
        $resultSet = $statement->get_result();
        $data = $resultSet->fetch_all(MYSQLI_ASSOC);

        foreach($data as $row)
        {
            $output_dt .= '<option value="'.$row["user_id"].'">'.$row["full_name"].'</option>';
        }

        $output['status']  = "success";
        $output['emp_list'] = $output_dt;



    }


    //if action is fetch month year list
    if ($action == 'fetch_month_year') {

        $emp_id = trim($_POST['emp_id']);

        $query = "SELECT DISTINCT atten_month_year FROM attendance_tbl WHERE user_id = '$emp_id' ORDER BY id ASC";
        $statement = $conn->prepare($query);
        $statement->execute();
        $output_dt = '<option value="">Choose</option>';
        $resultSet = $statement->get_result();
        $data = $resultSet->fetch_all(MYSQLI_ASSOC);

        foreach($data as $row)
        {
            $output_dt .= '<option value="'.$row["atten_month_year"].'">'.$row["atten_month_year"].'</option>';
        }

        $output['status']  = "success";
        $output['monthyear_list'] = $output_dt;



    }


    //if action is fetch_emp_list_with_company
    if ($action == 'fetch_emp_list_with_company') {

        $query = "SELECT * FROM employee_tbl ORDER BY id ASC";
        $statement = $conn->prepare($query);
        $statement->execute();
        $output_dt = '<option value="">Choose</option>';
        $resultSet = $statement->get_result();
        $data = $resultSet->fetch_all(MYSQLI_ASSOC);

        foreach($data as $row)
        {
            $output_dt .= '<option value="'.$row["user_id"].'">'.$row["full_name"].' - ('.$row["company_name"].')</option>';
        }

        $output['status']  = "success";
        $output['atten_take_emp_name'] = $output_dt;



    }



}else {
    $output['status']  = "error";
    $output['message'] = "Somthing went wrong please try agian";
    echo json_encode($output);
    exit();
}

echo json_encode($output);

?>

<?php
//department-events.php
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

    if ($_SESSION['UserType'] == 'Admin') {

        $action = $_POST['event_action'];

        if ($action == "NewDepartment") {

            $department_id          = generate_department_id();
            $department_name        = trim($_POST['department_name']);
            $company_name           = trim($_POST['hid_com_name']);
            $company_id             = trim($_POST['company_id']);
            $department_head_name   = trim($_POST['hid_emp_full_name']);
            $department_head_uid    = trim($_POST['user_id']);
            $data_view              = trim($_POST['data_view']);


            //verify company_id exist
            $sql_check_dep_id = "SELECT department_id FROM departments_tbl WHERE department_id = ?";
            $stmt_check_dep_id = mysqli_prepare($conn, $sql_check_dep_id);
            mysqli_stmt_bind_param($stmt_check_dep_id, "s", $department_id);
            mysqli_stmt_execute($stmt_check_dep_id);
            mysqli_stmt_store_result($stmt_check_dep_id);
            if(mysqli_stmt_num_rows($stmt_check_dep_id) == 1){
                $output['status']  = "error";
                $output['message'] = "There is conflict between Department iD. Please try again";
                echo json_encode($output);
                exit;
            }


            //verify if department exist already
            $sql_check_depname = "SELECT department_name FROM departments_tbl WHERE department_name = ? AND company_name = ?";
            $stmt_check_depname = mysqli_prepare($conn, $sql_check_depname);
            mysqli_stmt_bind_param($stmt_check_depname, "ss", $department_name, $company_name);
            mysqli_stmt_execute($stmt_check_depname);
            mysqli_stmt_store_result($stmt_check_depname);
            if(mysqli_stmt_num_rows($stmt_check_depname) == 1){
                $output['status']  = "error";
                $output['message'] = "Department name already exist on selected company. Please try again";
                echo json_encode($output);
                exit;
            }

            // Prepare an insert statement for user tbl
            $sql_ins_com_table  = "INSERT INTO departments_tbl (department_id, department_name, company_name, company_id, department_head_name, department_head_uid, data_view) VALUES (?,?,?,?,?,?,?)";
            $stmt_ins_com_table = $conn->prepare($sql_ins_com_table);
            $stmt_ins_com_table->bind_param("sssssss", $department_id, $department_name, $company_name, $company_id, $department_head_name, $department_head_uid, $data_view);
            $stmt_ins_com_table->execute();

            if ($stmt_ins_com_table->error) {
                $output['status']  = "error";
                $output['message'] = "There is an error in database";
            }else{
                $output['status']  = "success";
                $output['message'] = "New Department (".$department_name.") created successfully.";
            }


        }

        //if fetch data request
        if ($action == "FetchDepData") {

            $department_id = $_POST['DiD'];
            $company_list         = fill_companies_list_with_id($conn);
            $employees_list       = fill_employees_with_id($conn);
            //prepared sql for lead tbl
            $sql = "SELECT * FROM departments_tbl WHERE department_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $department_id);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            foreach ($result as $row) {

                $companylist = '<option value="'.$row['company_id'].'" selected>'.$row['company_name'].'</option>'.$company_list.'';


                $employeeslist = "";
                if (is_null($row['department_head_name']) || empty($row['department_head_name'])) {
                    $employeeslist = '<option value="">Choose</option>'.$employees_list.'';
                }else {
                    $employeeslist = '<option value="'.$row['department_head_uid'].'" selected>'.$row['department_head_name'].'</option>'.$employees_list.'';
                }

                $data_view = "";
                if (is_null($row['data_view']) || empty($row['data_view'])) {
                    $data_view = '<option value="">Choose</option>
                    <option value="Department View">Department View</option>
                    <option value="Overall View">Overall View</option>';
                }else {
                    $data_view = '<option value="'.$row['data_view'].'" selected>'.$row['data_view'].'</option><option value="Department View">Department View</option><option value="Overall View">Overall View</option>';
                }


                $output['department_name']      = $row['department_name'];
                $output['company_list']         = $companylist;
                $output['company_name']         = $row['company_name'];
                $output['employees_list']       = $employeeslist;
                $output['department_head_name'] = $row['department_head_name'];
                $output['data_view']            = $data_view;

            }
        }


        if ($action == "UpdateDep") {

            $department_id          = trim($_POST['hid_did']);
            $department_name        = trim($_POST['department_name']);
            $company_name           = trim($_POST['hid_com_name']);
            $company_id             = trim($_POST['company_id']);
            $department_head_name   = trim($_POST['hid_emp_full_name']);
            $department_head_uid    = trim($_POST['user_id']);
            $data_view              = trim($_POST['data_view']);


            //verify if department exist already
            $sql_check_depname = "SELECT department_name FROM departments_tbl WHERE department_name = ? AND company_name = ? AND department_id != ?";
            $stmt_check_depname = mysqli_prepare($conn, $sql_check_depname);
            mysqli_stmt_bind_param($stmt_check_depname, "sss", $department_name, $company_name, $department_id);
            mysqli_stmt_execute($stmt_check_depname);
            mysqli_stmt_store_result($stmt_check_depname);
            if(mysqli_stmt_num_rows($stmt_check_depname) == 1){
                $output['status']  = "error";
                $output['message'] = "Department name already exist on selected company. Please try again";
                echo json_encode($output);
                exit;
            }

            $sql = "UPDATE departments_tbl SET department_name=?, company_name=?, company_id=?, department_head_name=?, department_head_uid=?, data_view=?  WHERE department_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssss", $department_name, $company_name, $company_id, $department_head_name, $department_head_uid, $data_view, $department_id);
            $stmt->execute();
            if ($stmt->error) {
                $output['status']  = "error";
                $output['message'] = "There is an error in database";
            }else{
                $output['status']  = "success";
                $output['message'] = "Department updated successfully";
            }


        }




        if ($action == "DeleteDep") {

            $department_id = $_POST['DiD'];
            $stmt = $conn->prepare("DELETE FROM departments_tbl WHERE department_id=?");
            $stmt->bind_param("s", $department_id);
            $stmt->execute();

            if ($stmt->error) {
                $output['status']  = "error";
                $output['message'] = "There is an error in database";
            }else{
                $output['status']  = "success";
                $output['message'] = "Department has been deleted successfully.";
            }


        }



    }else {

        $output['status']  = "error";
        $output['message'] = "Permission Denied!";
    }

}else {

    $output['status']  = "error";
    $output['message'] = "Form Method is not defined";

}
echo json_encode($output);

?>

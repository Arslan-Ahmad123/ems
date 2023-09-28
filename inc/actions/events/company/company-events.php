<?php
//company-events.php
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

        if ($action == "NewCompany") {

            $company_id     = generate_company_id();
            $company_name   = trim($_POST['company_name']);


            //verify company_id exist
            $sql_check_com_id = "SELECT company_id FROM companies_tbl WHERE company_id = ?";
            $stmt_check_com_id = mysqli_prepare($conn, $sql_check_com_id);
            mysqli_stmt_bind_param($stmt_check_com_id, "s", $company_id);
            mysqli_stmt_execute($stmt_check_com_id);
            mysqli_stmt_store_result($stmt_check_com_id);
            if(mysqli_stmt_num_rows($stmt_check_com_id) == 1){
                $output['status']  = "error";
                $output['message'] = "There is conflict between Company iD. Please try again";
                echo json_encode($output);
                exit;
            }


            //verify company_name exist
            $sql_check_comname = "SELECT company_name FROM companies_tbl WHERE company_name = ?";
            $stmt_check_comname = mysqli_prepare($conn, $sql_check_comname);
            mysqli_stmt_bind_param($stmt_check_comname, "s", $company_name);
            mysqli_stmt_execute($stmt_check_comname);
            mysqli_stmt_store_result($stmt_check_comname);
            if(mysqli_stmt_num_rows($stmt_check_comname) == 1){
                $output['status']  = "error";
                $output['message'] = "Company Name Already Exist. Please try again";
                echo json_encode($output);
                exit;
            }

            // Prepare an insert statement for user tbl
            $sql_ins_com_table  = "INSERT INTO companies_tbl (company_id, company_name) VALUES (?,?)";
            $stmt_ins_com_table = $conn->prepare($sql_ins_com_table);
            $stmt_ins_com_table->bind_param("ss", $company_id, $company_name);
            $stmt_ins_com_table->execute();

            if ($stmt_ins_com_table->error) {
                $output['status']  = "error";
                $output['message'] = "There is an error in database";
            }else{
                $output['status']  = "success";
                $output['message'] = "New Company (".$company_name.") created successfully.";
            }


        }

        //if fetch data request
        if ($action == "FetchComData") {

            $company_id = $_POST['CiD'];
            //prepared sql for lead tbl
            $sql = "SELECT * FROM companies_tbl WHERE company_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $company_id);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            foreach ($result as $row) {
                $output['company_name'] = $row['company_name'];

            }
        }


        if ($action == "UpdateCom") {

            $company_name   = trim($_POST['company_name']);
            $company_id     = trim($_POST['hid_cid']);


            //verify company_name exist
            $sql_check_comname = "SELECT company_name FROM companies_tbl WHERE company_name = ?";
            $stmt_check_comname = mysqli_prepare($conn, $sql_check_comname);
            mysqli_stmt_bind_param($stmt_check_comname, "s", $company_name);
            mysqli_stmt_execute($stmt_check_comname);
            mysqli_stmt_store_result($stmt_check_comname);
            if(mysqli_stmt_num_rows($stmt_check_comname) == 1){
                $output['status']  = "error";
                $output['message'] = "Company Name Already Exist. Please try again";
                echo json_encode($output);
                exit;
            }

            $sql = "UPDATE companies_tbl SET company_name=? WHERE company_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $company_name, $company_id);
            $stmt->execute();
            if ($stmt->error) {
                $output['status']  = "error";
                $output['message'] = "There is an error in database";
            }else{
                $output['status']  = "success";
                $output['message'] = "Company name updated successfully";
            }


        }




        if ($action == "DeleteCom") {

            $company_id = $_POST['CiD'];
            $stmt = $conn->prepare("DELETE FROM companies_tbl WHERE company_id=?");
            $stmt->bind_param("s", $company_id);
            $stmt->execute();

            if ($stmt->error) {
                $output['status']  = "error";
                $output['message'] = "There is an error in database";
            }else{
                $output['status']  = "success";
                $output['message'] = "Company has been deleted successfully.";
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

<?php
/*
File Name delete-emp-account.php

Author: Hamza khan (magic.ha2001@gmail.com)
Desc: delete account from database
Last Update: 2022-08-17
*/



include_once('../../../db.php');
require_once "../../../functions.php";
$output = array();

//if user not logged in
if(!CheckSession()){
    $output['status']  = "error";
    $output['message'] = "Sorry u session is expired please login";
    echo json_encode($output);
    exit;
}


// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $action = $_GET['action'];

    if (isset($action) && $action == "delete") {

        //check permission
        if (module_permission($conn, 'delete_col', 'Users Account Management Module')) {

            $uid = $_POST['id'];


            //whoami
            $ses_user_id = $_SESSION['UseriD'];
            //prepared sql for employee tbl
            $sql_employee_tbl = "SELECT * FROM employee_tbl WHERE user_id=?";
            $stmt_employee_tbl = $conn->prepare($sql_employee_tbl);
            $stmt_employee_tbl->bind_param("s", $ses_user_id);
            $stmt_employee_tbl->execute();
            $result_employee_tbl = $stmt_employee_tbl->get_result()->fetch_all(MYSQLI_ASSOC);
            foreach ($result_employee_tbl as $EmployeeTblRow) {
            }


            $stmt_emp_tbl = $conn->prepare("DELETE FROM employee_tbl WHERE user_id=?");
            $stmt_emp_tbl->bind_param("s", $uid);

            if ($stmt_emp_tbl->execute()) {
                $output['status']  = "success";
                $output['message'] = "Account has been deleted successfully.";

                $wa_message = "*Employee Account Deleted On EMS*\n";
                $wa_message .= "*Target Account User iD:*\n";
                $wa_message .= "".$uid."\n";
                $wa_message .= "*____________________________*\n";
                $wa_message .= "*Action taken by:* ".$EmployeeTblRow['full_name']."\n";
                send_whatsapp($wa_message);

            }

        }else{
            $output['status']  = "error";
            $output['message'] = "Access Denied! you dont have a permission to create a account.";
        }

    }

}

echo json_encode($output);

?>

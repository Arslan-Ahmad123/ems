<?php
//fetch-department-dropdown-options.php
require_once('../../../db.php');
require_once('../../../functions.php');


if($_SERVER["REQUEST_METHOD"] == "POST"){

    $company_id = $_POST['compnayid'];

    $query = "SELECT * FROM departments_tbl WHERE company_id = '$company_id' ORDER BY id ASC";
    $statement = $conn->prepare($query);
	$statement->execute();
	$output = '<option value="">Choose</option>';;
	$resultSet = $statement->get_result();
    $data = $resultSet->fetch_all(MYSQLI_ASSOC);

	foreach($data as $row)
	{
		$output .= '<option value="'.$row["department_id"].'">'.$row["department_name"].'</option>';
	}
    echo $output;


}


?>

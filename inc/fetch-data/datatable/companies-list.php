<?php
//companies-list.php
require_once('../../db.php');
require_once('../../functions.php');

$output = array();




if(!CheckSession()){

    $output['status']  = "error";
    $output['data'] = '
        <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4" style="text-shadow: 0px 0px 1px #000;">
            <thead class="pt-2">
                <tr class="fw-bold fs-8 text-uppercase">
                    <th class="min-w-500px"></th>
                </tr>
            </thead>
            <tbody class="fw-semibold pt-2">
                <tr>
                    <td>Session is expired refresh the page to login</td>
                </tr>
            </tbody>
        </table>
    ';

    echo json_encode($output);
    exit;
}


if($_SERVER["REQUEST_METHOD"] == "POST"){

    if ($_SESSION['UserType'] == 'Admin') {


        $query = "SELECT * FROM companies_tbl ORDER BY id ASC";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $tbl_body = '';
        //$stmt->store_result();
        $resultSet = $stmt->get_result();
        $data = $resultSet->fetch_all(MYSQLI_ASSOC);




        foreach($data as $row){

            $created_at = date("F j, Y", strtotime($row["created_at"]));

            $tbl_body .= '
                <tr>
                    <td>'.$row["company_id"].'</td>
                    <td>'.$row["company_name"].'</td>
                    <td>'.$created_at.'</td>
                    <td><button class="custom-btn btn-3 edit-com" data-id="'.$row["company_id"].'""><span>Edit</span></button><button class="custom-btn btn-5 ms-2 delete-com" data-id="'.$row["company_id"].'""><span>Delete</span></button></td>
                </tr>
            ';
        }

        $output['status']  = "success";
        $output['data'] = '
            <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4" style="text-shadow: 0px 0px 1px #000;">
                <thead class="pt-2">
                    <tr class="fw-bold fs-8 text-uppercase">
                        <th class="rounded-start ps-4">Company iD</th>
                        <th>Company Name</th>
                        <th>Created On</th>
                        <th class="rounded-end">Actions</th>
                    </tr>
                </thead>
                <tbody class="fw-semibold pt-2">
                '.$tbl_body.'
                </tbody>
            </table>
        ';







    }else {


        $output['status']  = "error";
        $output['data'] = '
            <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4" style="text-shadow: 0px 0px 1px #000;">
                <thead class="pt-2">
                    <tr class="fw-bold fs-8 text-uppercase">
                        <th class="min-w-500px"></th>
                    </tr>
                </thead>
                <tbody class="fw-semibold pt-2">
                    <tr>
                        <td>Permission Denied</td>
                    </tr>
                </tbody>
            </table>
        ';


    }



}else {
    $output['status']  = "error";
    $output['data'] = '
        <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4" style="text-shadow: 0px 0px 1px #000;">
            <thead class="pt-2">
                <tr class="fw-bold fs-8 text-uppercase">
                    <th class="min-w-500px"></th>
                </tr>
            </thead>
            <tbody class="fw-semibold pt-2">
                <tr>
                    <td>There was an error please try again</td>
                </tr>
            </tbody>
        </table>
    ';
}





echo json_encode($output);
?>

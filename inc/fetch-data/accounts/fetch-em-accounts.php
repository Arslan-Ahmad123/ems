<?php
//fetch-em-accounts.php


require_once('../../db.php');
require_once('../../functions.php');
// Include pagination library file
require_once('../../Pagination.class.php');

if(!CheckSession()){
    die("No Session Found");
}

?>

<?php
if (module_permission($conn, 'read_col', 'Users Account Management Module')) {



if(isset($_POST['page']) && $_POST['page'] !== 'nop'){


    // Set some useful configuration
    $baseURL = 'inc/fetch-data/accounts/fetch-em-accounts.php';
    $offset = !empty($_POST['page'])?$_POST['page']:0;
    $limit = 6;

    // Set conditions for search
    $whereSQL = '';
    if(!empty($_POST['keywords'])){
        $whereSQL = " WHERE (full_name LIKE '%".$_POST['keywords']."%' OR user_id LIKE '%".$_POST['keywords']."%' OR designation LIKE '%".$_POST['keywords']."%' OR company_name LIKE '%".$_POST['keywords']."%' OR home_address LIKE '%".$_POST['keywords']."%' OR phn_number LIKE '%".$_POST['keywords']."%' OR email_address LIKE '%".$_POST['keywords']."%' OR email_address LIKE '%".$_POST['keywords']."%' OR cnic_number LIKE '%".$_POST['keywords']."%') ";
    }
    if(isset($_POST['filterByEmpStatus']) && $_POST['filterByEmpStatus'] != '' && $_POST['filterByEmpStatus'] !== 'null'){
        $whereSQL .= (strpos($whereSQL, 'WHERE') !== false)?" AND ":" WHERE ";
        $whereSQL .= " employment_status = "."'".$_POST['filterByEmpStatus']."'";
    }
    if(isset($_POST['filterByAccStatus']) && $_POST['filterByAccStatus'] != '' && $_POST['filterByAccStatus'] !== 'null'){
        $whereSQL .= (strpos($whereSQL, 'WHERE') !== false)?" AND ":" WHERE ";
        $whereSQL .= " user_status = "."'".$_POST['filterByAccStatus']."'";
    }
    if(isset($_POST['filterByCom']) && $_POST['filterByCom'] != '' && $_POST['filterByCom'] !== 'null'){
        $whereSQL .= (strpos($whereSQL, 'WHERE') !== false)?" AND ":" WHERE ";
        $whereSQL .= " company_name = "."'".$_POST['filterByCom']."'";
    }
    if(isset($_POST['filterByDep']) && $_POST['filterByDep'] != '' && $_POST['filterByDep'] !== 'null'){
        $whereSQL .= (strpos($whereSQL, 'WHERE') !== false)?" AND ":" WHERE ";
        $whereSQL .= " department_name = "."'".$_POST['filterByDep']."'";
    }


    // Count of all records
    $query   = $conn->query("SELECT COUNT(*) as rowNum FROM employee_tbl ".$whereSQL);
    $result  = $query->fetch_assoc();
    $rowCount= $result['rowNum'];

    // Initialize pagination class
    $pagConfig = array(
        'baseURL' => $baseURL,
        'totalRows' => $rowCount,
        'perPage' => $limit,
        'currentPage' => $offset,
        'contentDiv' => 'em_accounts_data',
        'link_func' => 'load_em_accounts_data'
    );
    $pagination =  new Pagination($pagConfig);

    // Fetch records based on the offset and limit
    $query = $conn->query("SELECT * FROM employee_tbl $whereSQL ORDER BY id LIMIT $offset,$limit");
?>
        <!--begin::Row-->
        <div class="row g-6 g-xl-9">
        <?php
        if($query->num_rows > 0){
            while($row = $query->fetch_assoc()){
                $offset++;

                $empStatus = "";
                if ($row['employment_status'] == 'OnBoard') {
                    $empStatus = '<div class="badge badge-success d-inline">OnBoard</div>';
                 }
                if ($row['employment_status'] == 'Terminated') {
                    $empStatus = '<div class="badge badge-danger d-inline">Terminated</div>';
                 }
                if ($row['employment_status'] == 'Left') {
                    $empStatus = '<div class="badge badge-warning d-inline">Left</div>';
                 }
                if ($row['employment_status'] == 'Resigned') {
                    $empStatus = '<div class="badge badge-dark d-inline">Resigned</div>';
                 }
                if ($row['employment_status'] == 'WFH') {
                    $empStatus = '<div class="badge badge-info d-inline">WFH</div>';
                 }

                 $accStatus = "";
                 if ($row['user_status'] == 'Active') {
                    $accStatus = '<div class="badge badge-success d-inline">Active</div>';
                 }
                 if ($row['user_status'] == 'Disabled') {
                    $accStatus = '<div class="badge badge-danger d-inline">Disabled</div>';
                 }


        ?>
        <!--begin::Col-->
        <div class="col-md-6 col-xl-4">
            <!--begin::Card-->
            <div class="card mb-5 mb-xl-8 shadow-lg">
                <!--begin::Card body-->
                <div class="card-body pt-15">
                    <!--begin::Summary-->
                    <div class="d-flex flex-center flex-column mb-5">
                        <!--begin::Avatar-->
                        <div class="symbol symbol-100px symbol-circle mb-7">
                            <img src="assets/userdata/profile-pics/<?php echo $row['profile_pic']; ?>" alt="image" />
                        </div>
                        <!--end::Avatar-->
                        <!--begin::Name-->
                        <a href="#" class="fs-3 text-gray-800 text-hover-primary fw-bold mb-1"><?php echo $row['full_name']; ?></a>
                        <!--end::Name-->
                        <!--begin::Position-->
                        <div class="fs-5 fw-semibold text-muted mb-6"><?php echo $row['designation']; ?></div>
                        <!--end::Position-->
                    </div>
                    <!--end::Summary-->
                    <!--begin::Details toggle-->
                    <div class="d-flex flex-stack fs-4 py-3">
                        <div class="fw-bold rotate collapsible" data-bs-toggle="collapse" href="#kt_customer_view_details" role="button" aria-expanded="false" aria-controls="kt_customer_view_details">Details
                        <span class="ms-2 rotate-180">
                            <!--begin::Svg Icon | path: icons/duotune/arrows/arr072.svg-->
                            <span class="svg-icon svg-icon-3">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                        </span></div>
                        <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="View/Edit epmloyee details">
                            <a href="javascript:void(0)" id="ViewEditEmpProfile" data-uid = "<?php echo $row['user_id']; ?>" class="btn btn-sm btn-light-primary">View/Edit Profile</a>
                        </span>
                    </div>
                    <!--end::Details toggle-->
                    <div class="separator separator-dashed my-3"></div>
                    <!--begin::Details content-->
                    <div id="kt_customer_view_details" class="collapse">
                        <div class="py-5 fs-6">

                            <!--begin::Details item-->
                            <div class="fw-bold mt-5">Employment Type</div>
                            <div class="text-gray-600"><?php echo $row['employment_type']; ?></div>
                            <!--end::Details item-->

                            <!--begin::Details item-->
                            <div class="fw-bold mt-5">Gender</div>
                            <div class="text-gray-600"><?php echo $row['gender']; ?></div>
                            <!--end::Details item-->

                            <!--begin::Details item-->
                            <div class="fw-bold mt-5">Company Name</div>
                            <div class="text-gray-600"><?php echo $row['company_name']; ?></div>
                            <!--end::Details item-->

                            <!--begin::Details item-->
                            <div class="fw-bold mt-5">Department</div>
                            <div class="text-gray-600"><?php echo $row['department_name']; ?></div>
                            <!--end::Details item-->

                            <!--begin::Details item-->
                            <div class="fw-bold mt-5">Department Head</div>
                            <div class="text-gray-600"><?php echo $row['department_head']; ?></div>
                            <!--end::Details item-->

                            <!--begin::Details item-->
                            <div class="fw-bold mt-5">Employment Status</div>
                            <?php echo $empStatus; ?>
                            <!--end::Details item-->

                            <!--begin::Details item-->
                            <div class="fw-bold mt-5">Account Type</div>
                            <div class="text-gray-600"><?php echo $row['user_type']; ?></div>
                            <!--end::Details item-->

                            <!--begin::Details item-->
                            <div class="fw-bold mt-5">Account Username</div>
                            <div class="text-gray-600"><?php echo $row['user_name']; ?></div>
                            <!--end::Details item-->

                            <!--begin::Details item-->
                            <div class="fw-bold mt-5">Account Status</div>
                            <?php echo $accStatus; ?>
                            <!--end::Details item-->
                        </div>
                    </div>
                    <!--end::Details content-->
                </div>
                <!--end::Card body-->
            </div>
            <!--end::Card-->
        </div>
        <!--end::Col-->
        <?php
            }
        }else{
            echo '
            <div class="col-md-12 col-xl-12">
            <!--begin::Card-->
            <div class="card">
                <!--begin::Card body-->
                <div class="card-body">
                    <!--begin::Heading-->
                    <div class="card-px text-center pt-15 pb-15">
                        <!--begin::Title-->
                        <h2 class="fs-2x fw-bold mb-0">No Accounts Data Found</h2>
                        <!--end::Title-->
                    </div>
                    <!--end::Heading-->
                    <!--begin::Illustration-->
                    <div class="text-center pb-15 px-5">
                        <img src="assets/media/illustrations/unitedpalms-1/3.png" alt="" class="mw-100 h-200px h-sm-325px" />
                    </div>
                    <!--end::Illustration-->
                </div>
                <!--end::Card body-->
            </div>
            <!--end::Card-->
            </div>
            ';
        }
        ?>
        </div>

    <!-- Display pagination links -->
    <?php echo $pagination->createLinks(); ?>
<?php
}else{
?>

<?php

// Set some useful configuration
$baseURL = 'inc/fetch-data/accounts/fetch-em-accounts.php';
$limit = 6;

// Count of all records
$query   = $conn->query("SELECT COUNT(*) as rowNum FROM employee_tbl");
$result  = $query->fetch_assoc();
$rowCount= $result['rowNum'];


// Initialize pagination class
$pagConfig = array(
    'baseURL' => $baseURL,
    'totalRows' => $rowCount,
    'perPage' => $limit,
    'contentDiv' => 'em_accounts_data',
    'link_func' => 'load_em_accounts_data'
);
$pagination =  new Pagination($pagConfig);

// Fetch records based on the limit
$query = $conn->query("SELECT * FROM employee_tbl ORDER BY id LIMIT $limit");

?>
<!--begin::Row-->
<div class="row g-6 g-xl-9">
<?php
if($query->num_rows > 0){ $i=0;
while($row = $query->fetch_assoc()){ $i++;

    $empStatus = "";
    if ($row['employment_status'] == 'OnBoard') {
        $empStatus = '<div class="badge badge-success d-inline">OnBoard</div>';
     }
    if ($row['employment_status'] == 'Terminated') {
        $empStatus = '<div class="badge badge-danger d-inline">Terminated</div>';
     }
    if ($row['employment_status'] == 'Left') {
        $empStatus = '<div class="badge badge-warning d-inline">Left</div>';
     }
    if ($row['employment_status'] == 'Resigned') {
        $empStatus = '<div class="badge badge-dark d-inline">Resigned</div>';
     }
    if ($row['employment_status'] == 'WFH') {
        $empStatus = '<div class="badge badge-info d-inline">WFH</div>';
     }

     $accStatus = "";
     if ($row['user_status'] == 'Active') {
        $accStatus = '<div class="badge badge-success d-inline">Active</div>';
     }
     if ($row['user_status'] == 'Disabled') {
        $accStatus = '<div class="badge badge-danger d-inline">Disabled</div>';
     }
?>
<!--begin::Col-->
<div class="col-md-6 col-xl-4">
    <!--begin::Card-->
    <div class="card mb-5 mb-xl-8 shadow-lg">
        <!--begin::Card body-->
        <div class="card-body pt-15">
            <!--begin::Summary-->
            <div class="d-flex flex-center flex-column mb-5">
                <!--begin::Avatar-->
                <div class="symbol symbol-100px symbol-circle mb-7">
                    <img src="assets/userdata/profile-pics/<?php echo $row['profile_pic']; ?>" alt="image" />
                </div>
                <!--end::Avatar-->
                <!--begin::Name-->
                <a href="#" class="fs-3 text-gray-800 text-hover-primary fw-bold mb-1"><?php echo $row['full_name']; ?></a>
                <!--end::Name-->
                <!--begin::Position-->
                <div class="fs-5 fw-semibold text-muted mb-6"><?php echo $row['designation']; ?></div>
                <!--end::Position-->
            </div>
            <!--end::Summary-->
            <!--begin::Details toggle-->
            <div class="d-flex flex-stack fs-4 py-3">
                <div class="fw-bold rotate collapsible" data-bs-toggle="collapse" href="#kt_customer_view_details" role="button" aria-expanded="false" aria-controls="kt_customer_view_details">Details
                <span class="ms-2 rotate-180">
                    <!--begin::Svg Icon | path: icons/duotune/arrows/arr072.svg-->
                    <span class="svg-icon svg-icon-3">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                        </svg>
                    </span>
                    <!--end::Svg Icon-->
                </span></div>
                <span data-bs-toggle="tooltip" data-bs-trigger="hover" title="View/Edit epmloyee details">
                    <a href="javascript:void(0)" id="ViewEditEmpProfile" data-uid = "<?php echo $row['user_id']; ?>" class="btn btn-sm btn-light-primary">View/Edit Profile</a>
                </span>
            </div>
            <!--end::Details toggle-->
            <div class="separator separator-dashed my-3"></div>
            <!--begin::Details content-->
            <div id="kt_customer_view_details" class="collapse">
                <div class="py-5 fs-6">

                    <!--begin::Details item-->
                    <div class="fw-bold mt-5">Employment Type</div>
                    <div class="text-gray-600"><?php echo $row['employment_type']; ?></div>
                    <!--end::Details item-->

                    <!--begin::Details item-->
                    <div class="fw-bold mt-5">Gender</div>
                    <div class="text-gray-600"><?php echo $row['gender']; ?></div>
                    <!--end::Details item-->

                    <!--begin::Details item-->
                    <div class="fw-bold mt-5">Company Name</div>
                    <div class="text-gray-600"><?php echo $row['company_name']; ?></div>
                    <!--end::Details item-->

                    <!--begin::Details item-->
                    <div class="fw-bold mt-5">Department</div>
                    <div class="text-gray-600"><?php echo $row['department_name']; ?></div>
                    <!--end::Details item-->

                    <!--begin::Details item-->
                    <div class="fw-bold mt-5">Department Head</div>
                    <div class="text-gray-600"><?php echo $row['department_head']; ?></div>
                    <!--end::Details item-->

                    <!--begin::Details item-->
                    <div class="fw-bold mt-5">Employment Status</div>
                    <?php echo $empStatus; ?>
                    <!--end::Details item-->

                    <!--begin::Details item-->
                    <div class="fw-bold mt-5">Account Type</div>
                    <div class="text-gray-600"><?php echo $row['user_type']; ?></div>
                    <!--end::Details item-->

                    <!--begin::Details item-->
                    <div class="fw-bold mt-5">Account Username</div>
                    <div class="text-gray-600"><?php echo $row['user_name']; ?></div>
                    <!--end::Details item-->

                    <!--begin::Details item-->
                    <div class="fw-bold mt-5">Account Status</div>
                    <?php echo $accStatus; ?>
                    <!--end::Details item-->
                </div>
            </div>
            <!--end::Details content-->
        </div>
        <!--end::Card body-->
    </div>
    <!--end::Card-->
</div>
<!--end::Col-->
<?php
    }
}else{
    echo '
    <div class="col-md-12 col-xl-12">
    <!--begin::Card-->
    <div class="card">
        <!--begin::Card body-->
        <div class="card-body">
            <!--begin::Heading-->
            <div class="card-px text-center pt-15 pb-15">
                <!--begin::Title-->
                <h2 class="fs-2x fw-bold mb-0">No Accounts Data Found</h2>
                <!--end::Title-->
            </div>
            <!--end::Heading-->
            <!--begin::Illustration-->
            <div class="text-center pb-15 px-5">
                <img src="assets/media/illustrations/unitedpalms-1/3.png" alt="" class="mw-100 h-200px h-sm-325px" />
            </div>
            <!--end::Illustration-->
        </div>
        <!--end::Card body-->
    </div>
    <!--end::Card-->
    </div>
    ';
}
?>
</div>

<?php echo $pagination->createLinks(); ?>
<?php

}
}else{
    echo '
    <div class="post d-flex flex-column-fluid" id="kt_post">
    <div id="kt_content_container" class="container-xxl">
        <!--begin::Alert-->
        <div class="alert alert-dismissible bg-light-danger d-flex flex-center flex-column py-10 px-10 px-lg-20 mb-10 shadow-lg">

            <!--begin::Icon-->
            <!--begin::Svg Icon | path: icons/duotune/general/gen044.svg-->
            <span class="svg-icon svg-icon-5tx svg-icon-danger mb-5">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10" fill="currentColor" />
                    <rect x="11" y="14" width="7" height="2" rx="1" transform="rotate(-90 11 14)" fill="currentColor" />
                    <rect x="11" y="17" width="2" height="2" rx="1" transform="rotate(-90 11 17)" fill="currentColor" />
                </svg>
            </span>
            <!--end::Svg Icon-->
            <!--end::Icon-->

            <!--begin::Wrapper-->
            <div class="text-center">
                <!--begin::Title-->
                <h1 class="fw-bold mb-5">Access Denied</h1>
                <!--end::Title-->

                <!--begin::Separator-->
                <div class="separator separator-dashed border-danger opacity-25 mb-5"></div>
                <!--end::Separator-->

                <!--begin::Content-->
                <div class="mb-9 text-dark">
                You Dont Have Permission to Access on this Page
                </div>
                <!--end::Content-->
            </div>
            <!--end::Wrapper-->
        </div>
        <!--end::Alert-->
    </div>
    </div>
    ';
}
?>

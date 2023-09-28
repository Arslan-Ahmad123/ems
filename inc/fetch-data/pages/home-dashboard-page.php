<?php

require_once('../../db.php');
require_once('../../functions.php');

$output = '';


if(!CheckSession()){

    $output = <<<HTML
                <!--begin::Toolbar-->
                <div class="toolbar" id="kt_toolbar">
                    <!--begin::Container-->
                    <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                        <!--begin::Page title-->
                        <div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center me-3 flex-wrap mb-5 mb-lg-0 lh-1">
                            <!--begin::Title-->
                            <h1 class="d-flex align-items-center text-dark fw-bold my-1 fs-3">Home - Dashboard</h1>
                            <!--end::Title-->
                            <!--begin::Separator-->
                            <span class="h-20px border-gray-200 border-start mx-4"></span>
                            <!--end::Separator-->
                        </div>
                        <!--end::Page title-->
                    </div>
                    <!--end::Container-->
                </div>
                <!--end::Toolbar-->
                <!--begin::Content-->
                <div class="post d-flex flex-column-fluid" id="kt_post">
                    <!--begin::Content container-->
                    <div id="kt_content_container" class="container-xxl">

                        <!--begin::Row-->
                        <div class="row g-5 g-xl-10 mb-5 mb-xl-10">

                            <!--begin::Col-->
                            <div class="col-xxl-6">
                                <!--begin::Engage widget 10-->
                                <div class="card card-flush h-md-100 shadow-lg">
                                    <!--begin::Body-->
                                    <div class="card-body d-flex flex-column justify-content-between mt-9 bgi-no-repeat bgi-size-cover bgi-position-x-center pb-0" style="background-position: 100% 50%; background-image:url('assets/media/stock/900x600/42.png')">
                                        <!--begin::Wrapper-->
                                        <div class="mb-10">
                                            <!--begin::Title-->
                                            <div class="fs-2hx fw-bold text-gray-800 text-center mb-13">
                                            <span class="me-2">
                                            <span class="position-relative d-inline-block text-danger">
                                                <a href="javascript:void(0)" class="text-danger opacity-75-hover">Session Expired</a>
                                                <!--begin::Separator-->
                                                <span class="position-absolute opacity-15 bottom-0 start-0 border-4 border-danger border-bottom w-100"></span>
                                                <!--end::Separator-->
                                            </span></span><br />Refresh the page to login again</div>
                                            <!--end::Title-->
                                        </div>
                                        <!--begin::Wrapper-->
                                        <!--begin::Illustration-->
                                        <img class="mx-auto h-150px h-lg-200px theme-light-show" src="assets/media/illustrations/unitedpalms-1/8.png" alt="" />
                                        <img class="mx-auto h-150px h-lg-200px theme-dark-show" src="assets/media/illustrations/unitedpalms-1/8-dark.png" alt="" />
                                        <!--end::Illustration-->
                                    </div>
                                    <!--end::Body-->
                                </div>
                                <!--end::Engage widget 10-->
                            </div>
                            <!--end::Col-->

                        </div>
                        <!--end::Row-->

                    </div>
                    <!--end::Content container-->
                </div>
                <!--end::Content-->
    HTML;

    echo json_encode($output);
    exit;
}



if($_SERVER["REQUEST_METHOD"] == "POST"){


    if ($_SESSION['UserType'] == 'User') {



        $user_id       = $_SESSION['UseriD'];

        $full_name          = get_emp_data($conn, $_SESSION['UseriD'], 'full_name');
        $gender             = get_emp_data($conn, $_SESSION['UseriD'], 'gender');
        $company_name       = get_emp_data($conn, $_SESSION['UseriD'], 'company_name');
        $department         = get_emp_data($conn, $_SESSION['UseriD'], 'department_name');
        $department_head    = get_emp_data($conn, $_SESSION['UseriD'], 'department_head');
        $designation        = get_emp_data($conn, $_SESSION['UseriD'], 'designation');
        $employment_type    = get_emp_data($conn, $_SESSION['UseriD'], 'employment_type');
        $work_shift         = get_emp_data($conn, $_SESSION['UseriD'], 'work_shift');
        $shift_start_time   = date("g:i a", strtotime(get_emp_data($conn, $_SESSION['UseriD'], 'shift_start_time')));
        $shift_end_time     = date("g:i a", strtotime(get_emp_data($conn, $_SESSION['UseriD'], 'shift_end_time')));
        $employment_status  = get_emp_data($conn, $_SESSION['UseriD'], 'employment_status');





        $emp_status = '';
        if ($employment_status == 'OnBoard') {
            $emp_status = '<div class="badge badge-lg badge-success d-inline">OnBoard</div>';
         }
         if ($employment_status == 'Terminated') {
            $emp_status = '<div class="badge badge-lg badge-danger d-inline">Terminated</div>';
         }
         if ($employment_status == 'Left') {
            $emp_status = '<div class="badge badge-lg badge-warning d-inline">Left</div>';
         }
         if ($employment_status == 'WFH') {
            $emp_status = '<div class="badge badge-lg badge-info d-inline">WHF(Work from Home)</div>';
         }
         if ($employment_status == 'Resigned') {
            $emp_status = '<div class="badge badge-lg badge-danger d-inline">Resigned</div>';
         }


        $profile_pic     = get_emp_data($conn, $_SESSION['UseriD'], 'profile_pic');

        // notice_board
        $query_nb = "SELECT * FROM notice_board ORDER BY id ASC";
        $stmt_nb = $conn->prepare($query_nb);
        $stmt_nb->execute();
        $output_nb = '';
        $resultSet_nb = $stmt_nb->get_result();
        $data_nb = $resultSet_nb->fetch_all(MYSQLI_ASSOC);

        foreach($data_nb as $row_nb)
        {

            $nb_submit_date = date("F j, Y", strtotime($row_nb["submit_date"]));


            $output_nb .= '
                <!--begin::Message(in)-->
                <div class="d-flex justify-content-start mb-10">
                    <!--begin::Wrapper-->
                    <div class="d-flex flex-column align-items-start">
                        <!--begin::User-->
                        <div class="d-flex align-items-center mb-2">
                            <!--begin::Avatar-->
                            <div class="symbol symbol-35px symbol-circle">
                                <img alt="Pic" src="assets/userdata/profile-pics/'.$row_nb["submit_by_pic"].'" />
                            </div>
                            <!--end::Avatar-->
                            <!--begin::Details-->
                            <div class="ms-3">
                                <a href="#" class="fs-5 fw-bold text-gray-900 text-hover-primary me-1">'.$row_nb["submit_by"].'</a>
                                <span class="text-muted fs-7 mb-1">'.$nb_submit_date.'</span>
                                <br>
                                <span class="text-muted fs-7 mb-1">'.$row_nb["submit_by_designation"].'</span>
                            </div>
                            <!--end::Details-->
                        </div>
                        <!--end::User-->
                        <!--begin::Text-->
                        <div class="p-5 rounded bg-light-primary text-dark fw-semibold mw-lg-400px text-start">'.$row_nb["notice_txt"].'</div>
                        <!--end::Text-->
                    </div>
                    <!--end::Wrapper-->
                </div>
                <!--end::Message(in)-->
                <div class="separator separator-dashed border-primary my-5"></div>
            ';
        }
        //end notice_board


        //over all count data

        //count total present days
        $total_oa_present_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND atten_status = 'Present' AND atten_approve_status = 'Approved'";
        foreach(mysqli_query($conn,$total_oa_present_sql) as $total_oa_present_data) {
        }
        $total_oa_present = $total_oa_present_data['COUNT(*)'];
        //end count total present days

        //count total absent days
        $total_oa_absent_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND atten_status = 'Absent' AND atten_approve_status = 'Approved'";
        foreach(mysqli_query($conn,$total_oa_absent_sql) as $total_oa_absent_data) {
        }
        $total_oa_absent = $total_oa_absent_data['COUNT(*)'];
        //end count total absent days

        //count total leave days
        $total_oa_leave_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND atten_status = 'On Leave' AND atten_approve_status = 'Approved'";
        foreach(mysqli_query($conn,$total_oa_leave_sql) as $total_oa_leave_data) {
        }
        $total_oa_leave = $total_oa_leave_data['COUNT(*)'];
        //end count total leave days

        //count total tardiness days
        $total_oa_tardy_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND tardy = 'Yes' AND atten_approve_status = 'Approved'";
        foreach(mysqli_query($conn,$total_oa_tardy_sql) as $total_oa_tardy_data) {
        }
        $total_oa_tardy = $total_oa_tardy_data['COUNT(*)'];
        //end count total tardiness days

        //count total early check out days
        $total_oa_early_checkout_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND early_checkout = 'Yes' AND atten_approve_status = 'Approved'";
        foreach(mysqli_query($conn,$total_oa_early_checkout_sql) as $total_oa_early_checkout_data) {
        }
        $total_oa_early_checkout = $total_oa_early_checkout_data['COUNT(*)'];
        //end count total check out days

        //end over all count data


        //current month count
        $dt = new DateTime("now", new DateTimeZone('Asia/Karachi'));
        $atten_month_year =  $dt->format('M Y');


        $total_cur_present_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND atten_status = 'Present' AND atten_approve_status = 'Approved' AND atten_month_year = '$atten_month_year'";
        foreach(mysqli_query($conn,$total_cur_present_sql) as $total_cur_present_data) {
        }
        $total_cur_present = $total_cur_present_data['COUNT(*)'];
        //end count total present days

        //count total absent days
        $total_cur_absent_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND atten_status = 'Absent' AND atten_approve_status = 'Approved' AND atten_month_year = '$atten_month_year'";
        foreach(mysqli_query($conn,$total_cur_absent_sql) as $total_cur_absent_data) {
        }
        $total_cur_absent = $total_cur_absent_data['COUNT(*)'];
        //end count total absent days

        //count total leave days
        $total_cur_leave_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND atten_status = 'On Leave' AND atten_approve_status = 'Approved' AND atten_month_year = '$atten_month_year'";
        foreach(mysqli_query($conn,$total_cur_leave_sql) as $total_cur_leave_data) {
        }
        $total_cur_leave = $total_cur_leave_data['COUNT(*)'];
        //end count total leave days

        //count total tardiness days
        $total_cur_tardy_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND tardy = 'Yes' AND atten_approve_status = 'Approved' AND atten_month_year = '$atten_month_year'";
        foreach(mysqli_query($conn,$total_cur_tardy_sql) as $total_cur_tardy_data) {
        }
        $total_cur_tardy = $total_cur_tardy_data['COUNT(*)'];
        //end count total tardiness days

        //count total early check out days
        $total_cur_early_checkout_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE user_id = '$user_id' AND early_checkout = 'Yes' AND atten_approve_status = 'Approved' AND atten_month_year = '$atten_month_year'";
        foreach(mysqli_query($conn,$total_cur_early_checkout_sql) as $total_cur_early_checkout_data) {
        }
        $total_cur_early_checkout = $total_cur_early_checkout_data['COUNT(*)'];

        //end current month count



        $output = <<<HTML

            <!--begin::Toolbar-->
            <div class="toolbar" id="kt_toolbar">
                <!--begin::Container-->
                <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                    <!--begin::Page title-->
                    <div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center me-3 flex-wrap mb-5 mb-lg-0 lh-1">
                        <!--begin::Title-->
                        <h1 class="d-flex align-items-center text-dark fw-bold my-1 fs-3">Home - Dashboard</h1>
                        <!--end::Title-->
                        <!--begin::Separator-->
                        <span class="h-20px border-gray-200 border-start mx-4"></span>
                        <!--end::Separator-->
                    </div>
                    <!--end::Page title-->
                </div>
                <!--end::Container-->
            </div>
            <!--end::Toolbar-->
            <!--begin::Content-->
            <div class="post d-flex flex-column-fluid" id="kt_post">
                <!--begin::Content container-->
                <div id="kt_content_container" class="container-xxl">

                    <!--begin::Profile Overview & Notice Notice Board Row-->
                    <div class="row g-5 g-xl-10 mb-2 mb-xl-2">

                        <!--begin::Col-->
                        <div class="col-md-4 col-lg-4 col-xl-4 col-xxl-3 mb-md-5 mb-xl-10">
                            <!--begin::Card-->
                            <div class="card mb-5 mb-xl-8 shadow-lg">
                                <!--begin::Card body-->
                                <div class="card-body pt-15">
                                    <!--begin::Summary-->
                                    <div class="d-flex flex-center flex-column mb-5">
                                        <!--begin::Avatar-->
                                        <div class="symbol symbol-150px symbol-circle mb-7">
                                            <img src="assets/userdata/profile-pics/{$profile_pic}" alt="image" />
                                        </div>
                                        <!--end::Avatar-->
                                        <!--begin::Name-->
                                        <a href="#" class="fs-3 text-gray-800 text-hover-primary fw-bold mb-1">{$full_name}</a>
                                        <!--end::Name-->
                                    </div>
                                    <!--end::Summary-->
                                    <!--begin::Details toggle-->
                                    <div class="d-flex flex-stack fs-4 py-3">
                                        <div class="fw-bold">Details</div>
                                    </div>
                                    <!--end::Details toggle-->
                                    <div class="separator separator-dashed my-3"></div>
                                    <!--begin::Details content-->
                                    <div class="pb-5 fs-6">
                                        <!--begin::Details item-->
                                        <div class="fw-bold mt-5">Company</div>
                                        <div class="text-gray-600">{$company_name}</div>
                                        <!--begin::Details item-->
                                        <!--begin::Details item-->
                                        <div class="fw-bold mt-5">Department</div>
                                        <div class="text-gray-600">{$department}</div>
                                        <!--begin::Details item-->
                                        <!--begin::Details item-->
                                        <div class="fw-bold mt-5">Department Head</div>
                                        <div class="text-gray-600">{$department_head}</div>
                                        <!--begin::Details item-->
                                        <!--begin::Details item-->
                                        <div class="fw-bold mt-5">Designation</div>
                                        <div class="text-gray-600">{$designation}</div>
                                        <!--begin::Details item-->
                                        <!--begin::Details item-->
                                        <div class="fw-bold mt-5">Employment Type</div>
                                        <div class="text-gray-600">{$employment_type}</div>
                                        <!--end::Details item-->
                                        <!--begin::Details item-->
                                        <div class="fw-bold mt-5">Work Shift</div>
                                        <div class="text-gray-600">{$work_shift}</div>
                                        <!--end::Details item-->
                                        <!--begin::Details item-->
                                        <div class="fw-bold mt-5">Shift Start Time</div>
                                        <div class="text-gray-600">{$shift_start_time}</div>
                                        <!--end::Details item-->
                                        <!--begin::Details item-->
                                        <div class="fw-bold mt-5">Shift End Time</div>
                                        <div class="text-gray-600">{$shift_end_time}</div>
                                        <!--end::Details item-->
                                        <!--begin::Details item-->
                                        <div class="fw-bold mt-5">Employment Status</div>
                                        {$emp_status}
                                        <!--end::Details item-->
                                    </div>
                                    <!--end::Details content-->
                                </div>
                                <!--end::Card body-->
                            </div>
                            <!--end::Card-->
                        </div>
                        <!--end::Col-->

                        <!--begin::Col-->
                        <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-3 mb-md-5 mb-xl-10">


                            <!--begin::Notice Board-->
                            <div class="card shadow-lg">
                                <!--begin::Card header-->
                                <div class="card-header">
                                    <!--begin::Title-->
                                    <div class="card-title">
                                        <!--begin::User-->
                                        <div class="d-flex justify-content-center flex-column me-3">
                                            <a href="javascript:void(0)" class="fs-4 fw-bold text-gray-900 text-hover-primary me-1 mb-2 lh-1">Notice Board</a>
                                        </div>
                                        <!--end::User-->
                                    </div>
                                    <!--end::Title-->
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body" id="kt_chat_messenger_body">
                                    <!--begin::Messages-->
                                    <div class="scroll-y me-n5 pe-5 h-640px" data-kt-element="messages" data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-dependencies="#kt_header, #kt_toolbar, #kt_footer, #kt_chat_messenger_header, #kt_chat_messenger_footer" data-kt-scroll-wrappers="#kt_content, #kt_chat_messenger_body" data-kt-scroll-offset="5px">
                                        <!--begin::Message(in)-->
                                        {$output_nb}
                                        <!--end::Message(in)-->

                                    </div>
                                    <!--end::Messages-->
                                </div>
                                <!--end::Card body-->
                                <!--begin::Card footer-->
                                <div class="card-footer pt-4" id="kt_chat_messenger_footer">
                                </div>
                                <!--end::Card footer-->
                            </div>
                            <!--end::Notice Board-->


                        </div>
                        <!--end::Col-->

                    </div>
                    <!--end::Profile Overview & Notice Notice Board Row-->


                    <!--begin::Overall Attendance Performance Row-->
                    <div class="row g-5 g-xl-8">

                        <div class="col-xl-5">
                            <!--begin::List Widget 6-->
                            <div class="card card-xl-stretch mb-5 mb-xl-8 shadow-lg">
                                <!--begin::Header-->
                                <div class="card-header position-relative py-0 border-bottom-2">
                                    <h3 class="card-title align-items-start flex-column">
                                        <span class="card-label fw-bold text-dark fs-6">Overall Attendance Performance</span>
                                        <span class="text-muted mt-1 fw-semibold fs-8">Note this is overall Performance from joining date to till date</span>
                                        <span class="text-danger mt-1 fw-semibold fs-8">Note: This data based on approved attendance</span>
                                    </h3>
                                </div>
                                <!--end::Header-->
                                <!--begin::Body-->
                                <div class="card-body pt-5">

                                    <!--begin::Item-->
                                    <div class="d-flex align-items-center bg-light-success rounded p-5 mb-7">
                                        <!--begin::Svg Icon | path: icons/duotune/abstract/abs027.svg-->
                                        <span class="svg-icon svg-icon-success svg-icon-1 me-5">
                                            <i class="bi bi-person-check fs-1 text-success"></i>
                                        </span>
                                        <!--end::Svg Icon-->
                                        <!--begin::Title-->
                                        <div class="flex-grow-1 me-2">
                                            <a href="javascript:void(0)" class="fw-bold text-gray-800 text-hover-success fs-6">Total Present / Working Days</a>
                                        </div>
                                        <!--end::Title-->
                                        <!--begin::Lable-->
                                        <span class="fw-bolder fs-2x text-success py-1">{$total_oa_present}</span>
                                        <!--end::Lable-->
                                    </div>
                                    <!--end::Item-->

                                    <!--begin::Item-->
                                    <div class="d-flex align-items-center bg-light-danger rounded p-5 mb-7">
                                        <!--begin::Svg Icon | path: icons/duotune/abstract/abs027.svg-->
                                        <span class="svg-icon svg-icon-danger svg-icon-1 me-5">
                                            <i class="bi bi-person-x fs-1 text-danger"></i>
                                        </span>
                                        <!--end::Svg Icon-->
                                        <!--begin::Title-->
                                        <div class="flex-grow-1 me-2">
                                            <a href="javascript:void(0)" class="fw-bold text-gray-800 text-hover-primary fs-6">Total Absence Days</a>
                                        </div>
                                        <!--end::Title-->
                                        <!--begin::Lable-->
                                        <span class="fw-bolder fs-2x text-danger py-1">{$total_oa_absent}</span>
                                        <!--end::Lable-->
                                    </div>
                                    <!--end::Item-->

                                    <!--begin::Item-->
                                    <div class="d-flex align-items-center bg-light-warning rounded p-5 mb-7">
                                        <!--begin::Svg Icon | path: icons/duotune/abstract/abs027.svg-->
                                        <span class="svg-icon svg-icon-warning svg-icon-1 me-5">
                                            <i class="bi bi-person-dash fs-1 text-warning"></i>
                                        </span>
                                        <!--end::Svg Icon-->
                                        <!--begin::Title-->
                                        <div class="flex-grow-1 me-2">
                                            <a href="#" class="fw-bold text-gray-800 text-hover-primary fs-6">Total On Leave Days</a>
                                        </div>
                                        <!--end::Title-->
                                        <!--begin::Lable-->
                                        <span class="fw-bolder fs-2x text-warning py-1">{$total_oa_leave}</span>
                                        <!--end::Lable-->
                                    </div>
                                    <!--end::Item-->

                                    <!--begin::Item-->
                                    <div class="d-flex align-items-center bg-light-danger rounded p-5 mb-7">
                                        <!--begin::Svg Icon | path: icons/duotune/abstract/abs027.svg-->
                                        <span class="svg-icon svg-icon-danger svg-icon-1 me-5">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path opacity="0.3" d="M20.9 12.9C20.3 12.9 19.9 12.5 19.9 11.9C19.9 11.3 20.3 10.9 20.9 10.9H21.8C21.3 6.2 17.6 2.4 12.9 2V2.9C12.9 3.5 12.5 3.9 11.9 3.9C11.3 3.9 10.9 3.5 10.9 2.9V2C6.19999 2.5 2.4 6.2 2 10.9H2.89999C3.49999 10.9 3.89999 11.3 3.89999 11.9C3.89999 12.5 3.49999 12.9 2.89999 12.9H2C2.5 17.6 6.19999 21.4 10.9 21.8V20.9C10.9 20.3 11.3 19.9 11.9 19.9C12.5 19.9 12.9 20.3 12.9 20.9V21.8C17.6 21.3 21.4 17.6 21.8 12.9H20.9Z" fill="currentColor" />
                                                <path d="M16.9 10.9H13.6C13.4 10.6 13.2 10.4 12.9 10.2V5.90002C12.9 5.30002 12.5 4.90002 11.9 4.90002C11.3 4.90002 10.9 5.30002 10.9 5.90002V10.2C10.6 10.4 10.4 10.6 10.2 10.9H9.89999C9.29999 10.9 8.89999 11.3 8.89999 11.9C8.89999 12.5 9.29999 12.9 9.89999 12.9H10.2C10.4 13.2 10.6 13.4 10.9 13.6V13.9C10.9 14.5 11.3 14.9 11.9 14.9C12.5 14.9 12.9 14.5 12.9 13.9V13.6C13.2 13.4 13.4 13.2 13.6 12.9H16.9C17.5 12.9 17.9 12.5 17.9 11.9C17.9 11.3 17.5 10.9 16.9 10.9Z" fill="currentColor" />
                                            </svg>
                                        </span>
                                        <!--end::Svg Icon-->
                                        <!--begin::Title-->
                                        <div class="flex-grow-1 me-2">
                                            <a href="#" class="fw-bold text-gray-800 text-hover-danger fs-6">Total Tardiness</a>
                                        </div>
                                        <!--end::Title-->
                                        <!--begin::Lable-->
                                        <span class="fw-bolder fs-2x text-danger py-1">{$total_oa_tardy}</span>
                                        <!--end::Lable-->
                                    </div>
                                    <!--end::Item-->

                                    <!--begin::Item-->
                                    <div class="d-flex align-items-center bg-light-warning rounded p-5">
                                        <!--begin::Svg Icon | path: icons/duotune/abstract/abs027.svg-->
                                        <span class="svg-icon svg-icon-warning svg-icon-1 me-5">
                                            <i class="bi bi-clock-history fs-1 text-warning"></i>
                                        </span>
                                        <!--end::Svg Icon-->
                                        <!--begin::Title-->
                                        <div class="flex-grow-1 me-2">
                                            <a href="#" class="fw-bold text-gray-800 text-hover-warning fs-6">Total Early Check-outs</a>
                                        </div>
                                        <!--end::Title-->
                                        <!--begin::Lable-->
                                        <span class="fw-bolder fs-2x text-warning py-1">{$total_oa_early_checkout}</span>
                                        <!--end::Lable-->
                                    </div>
                                    <!--end::Item-->

                                </div>
                                <!--end::Body-->
                            </div>
                            <!--end::List Widget 6-->
                        </div>

                        <div class="col-xl-7">
                            <!--begin::List Widget 6-->
                            <div class="card card-xl-stretch mb-5 mb-xl-8 shadow-lg">
                                <!--begin::Header-->
                                <div class="card-header position-relative py-0 border-bottom-2">
                                    <h3 class="card-title align-items-start flex-column">
                                        <span class="card-label fw-bold text-dark fs-6">Overall Attendance Performance Chart</span>
                                        <span class="text-muted mt-1 fw-semibold fs-8">Note this is overall Performance from joining date to till date chart</span>
                                        <span class="text-danger mt-1 fw-semibold fs-8">Note: This data based on approved attendance</span>
                                    </h3>
                                </div>
                                <!--end::Header-->
                                <!--begin::Body-->
                                <div class="card-body">

                                    <div id="overall_single_employee_attendance_chart_render"></div>

                                </div>
                                <!--end::Body-->
                            </div>
                            <!--end::List Widget 6-->
                        </div>

                    </div>
                    <!--end::Overall Attendance Performance Row-->



                    <!--begin::Current Month Attendance Performance Row-->
                    <div class="row g-5 g-xl-8">

                        <div class="col-xl-5">
                            <!--begin::List Widget 6-->
                            <div class="card card-xl-stretch mb-5 mb-xl-8 shadow-lg">
                                <!--begin::Header-->
                                <div class="card-header position-relative py-0 border-bottom-2">
                                    <h3 class="card-title align-items-start flex-column">
                                        <span class="card-label fw-bold text-dark">Current Month ({$atten_month_year}) Attendance Performance</span>
                                        <span class="text-danger mt-1 fw-semibold fs-8">Note: This data based on approved attendance</span>
                                    </h3>
                                </div>
                                <!--end::Header-->
                                <!--begin::Body-->
                                <div class="card-body pt-5">

                                    <!--begin::Item-->
                                    <div class="d-flex align-items-center bg-light-success rounded p-5 mb-7">
                                        <!--begin::Svg Icon | path: icons/duotune/abstract/abs027.svg-->
                                        <span class="svg-icon svg-icon-success svg-icon-1 me-5">
                                            <i class="bi bi-person-check fs-1 text-success"></i>
                                        </span>
                                        <!--end::Svg Icon-->
                                        <!--begin::Title-->
                                        <div class="flex-grow-1 me-2">
                                            <a href="javascript:void(0)" class="fw-bold text-gray-800 text-hover-success fs-6">Total Present / Working Days</a>
                                        </div>
                                        <!--end::Title-->
                                        <!--begin::Lable-->
                                        <span class="fw-bolder fs-2x text-success py-1">{$total_cur_present}</span>
                                        <!--end::Lable-->
                                    </div>
                                    <!--end::Item-->

                                    <!--begin::Item-->
                                    <div class="d-flex align-items-center bg-light-danger rounded p-5 mb-7">
                                        <!--begin::Svg Icon | path: icons/duotune/abstract/abs027.svg-->
                                        <span class="svg-icon svg-icon-danger svg-icon-1 me-5">
                                            <i class="bi bi-person-x fs-1 text-danger"></i>
                                        </span>
                                        <!--end::Svg Icon-->
                                        <!--begin::Title-->
                                        <div class="flex-grow-1 me-2">
                                            <a href="javascript:void(0)" class="fw-bold text-gray-800 text-hover-primary fs-6">Total Absence Days</a>
                                        </div>
                                        <!--end::Title-->
                                        <!--begin::Lable-->
                                        <span class="fw-bolder fs-2x text-danger py-1">{$total_cur_absent}</span>
                                        <!--end::Lable-->
                                    </div>
                                    <!--end::Item-->

                                    <!--begin::Item-->
                                    <div class="d-flex align-items-center bg-light-warning rounded p-5 mb-7">
                                        <!--begin::Svg Icon | path: icons/duotune/abstract/abs027.svg-->
                                        <span class="svg-icon svg-icon-warning svg-icon-1 me-5">
                                            <i class="bi bi-person-dash fs-1 text-warning"></i>
                                        </span>
                                        <!--end::Svg Icon-->
                                        <!--begin::Title-->
                                        <div class="flex-grow-1 me-2">
                                            <a href="#" class="fw-bold text-gray-800 text-hover-primary fs-6">Total On Leave Days</a>
                                        </div>
                                        <!--end::Title-->
                                        <!--begin::Lable-->
                                        <span class="fw-bolder fs-2x text-warning py-1">{$total_cur_leave}</span>
                                        <!--end::Lable-->
                                    </div>
                                    <!--end::Item-->

                                    <!--begin::Item-->
                                    <div class="d-flex align-items-center bg-light-danger rounded p-5 mb-7">
                                        <!--begin::Svg Icon | path: icons/duotune/abstract/abs027.svg-->
                                        <span class="svg-icon svg-icon-danger svg-icon-1 me-5">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path opacity="0.3" d="M20.9 12.9C20.3 12.9 19.9 12.5 19.9 11.9C19.9 11.3 20.3 10.9 20.9 10.9H21.8C21.3 6.2 17.6 2.4 12.9 2V2.9C12.9 3.5 12.5 3.9 11.9 3.9C11.3 3.9 10.9 3.5 10.9 2.9V2C6.19999 2.5 2.4 6.2 2 10.9H2.89999C3.49999 10.9 3.89999 11.3 3.89999 11.9C3.89999 12.5 3.49999 12.9 2.89999 12.9H2C2.5 17.6 6.19999 21.4 10.9 21.8V20.9C10.9 20.3 11.3 19.9 11.9 19.9C12.5 19.9 12.9 20.3 12.9 20.9V21.8C17.6 21.3 21.4 17.6 21.8 12.9H20.9Z" fill="currentColor" />
                                                <path d="M16.9 10.9H13.6C13.4 10.6 13.2 10.4 12.9 10.2V5.90002C12.9 5.30002 12.5 4.90002 11.9 4.90002C11.3 4.90002 10.9 5.30002 10.9 5.90002V10.2C10.6 10.4 10.4 10.6 10.2 10.9H9.89999C9.29999 10.9 8.89999 11.3 8.89999 11.9C8.89999 12.5 9.29999 12.9 9.89999 12.9H10.2C10.4 13.2 10.6 13.4 10.9 13.6V13.9C10.9 14.5 11.3 14.9 11.9 14.9C12.5 14.9 12.9 14.5 12.9 13.9V13.6C13.2 13.4 13.4 13.2 13.6 12.9H16.9C17.5 12.9 17.9 12.5 17.9 11.9C17.9 11.3 17.5 10.9 16.9 10.9Z" fill="currentColor" />
                                            </svg>
                                        </span>
                                        <!--end::Svg Icon-->
                                        <!--begin::Title-->
                                        <div class="flex-grow-1 me-2">
                                            <a href="#" class="fw-bold text-gray-800 text-hover-danger fs-6">Total Tardiness</a>
                                        </div>
                                        <!--end::Title-->
                                        <!--begin::Lable-->
                                        <span class="fw-bolder fs-2x text-danger py-1">{$total_cur_tardy}</span>
                                        <!--end::Lable-->
                                    </div>
                                    <!--end::Item-->

                                    <!--begin::Item-->
                                    <div class="d-flex align-items-center bg-light-warning rounded p-5">
                                        <!--begin::Svg Icon | path: icons/duotune/abstract/abs027.svg-->
                                        <span class="svg-icon svg-icon-warning svg-icon-1 me-5">
                                            <i class="bi bi-clock-history fs-1 text-warning"></i>
                                        </span>
                                        <!--end::Svg Icon-->
                                        <!--begin::Title-->
                                        <div class="flex-grow-1 me-2">
                                            <a href="#" class="fw-bold text-gray-800 text-hover-warning fs-6">Total Early Check-outs</a>
                                        </div>
                                        <!--end::Title-->
                                        <!--begin::Lable-->
                                        <span class="fw-bolder fs-2x text-warning py-1">{$total_cur_early_checkout}</span>
                                        <!--end::Lable-->
                                    </div>
                                    <!--end::Item-->

                                </div>
                                <!--end::Body-->
                            </div>
                            <!--end::List Widget 6-->
                        </div>

                        <div class="col-xl-7">
                            <!--begin::List Widget 6-->
                            <div class="card card-xl-stretch mb-5 mb-xl-8 shadow-lg">
                                <!--begin::Header-->
                                <div class="card-header position-relative py-0 border-bottom-2">
                                    <h3 class="card-title align-items-start flex-column">
                                        <span class="card-label fw-bold text-dark">Current Month ({$atten_month_year}) Attendance Performance Chart</span>
                                        <span class="text-danger mt-1 fw-semibold fs-8">Note: This data based on approved attendance</span>
                                    </h3>
                                </div>
                                <!--end::Header-->
                                <!--begin::Body-->
                                <div class="card-body">

                                    <div id="current_month_single_employee_attendance_chart_render"></div>

                                </div>
                                <!--end::Body-->
                            </div>
                            <!--end::List Widget 6-->
                        </div>

                    </div>
                    <!--end::Current Month Attendance Performance Row-->


                    <!--begin:: Attendance Calendar Row-->
                    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
                        <div class="col-xl-12">
                            <!--begin::Card-->
                            <div class="card shadow-lg">
                                <!--begin::Card header-->
                                <div class="card-header">
                                    <h2 class="card-title fw-bold">Attendance Calendar</h2>
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body">
                                    <!--begin::Calendar-->
                                    <div id="home_dash_calendar_app"></div>
                                    <!--end::Calendar-->
                                </div>
                                <!--end::Card body-->
                            </div>
                            <!--end::Card-->
                        </div>
                    </div>
                    <!--end::Attendance Calendar Row-->

                    <!--begin::Task / Projects Overview-->
                    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
                        <div class="col-xl-12">
                            <!--begin::Card-->
                            <div class="card shadow-lg">
                                <!--begin::Card header-->
                                <div class="card-header">
                                    <h2 class="card-title fw-bold">Task / Projects Overview</h2>
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body">


                                    <!--begin::Row-->
                                    <div class="row g-5 g-xl-8">

                                        <div class="col-xl-3">
                                            <!--begin::Statistics Widget 5-->
                                            <a href="javascript:void(0)" class="card bg-info hoverable card-xl-stretch mb-5 mb-xl-8 shadow-lg">
                                                <!--begin::Body-->
                                                <div class="card-body">
                                                    <!--begin::Svg Icon | path: icons/duotune/graphs/gra007.svg-->
                                                    <span class="svg-icon svg-icon-white svg-icon-3x ms-n1">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path opacity="0.3" d="M10.9607 12.9128H18.8607C19.4607 12.9128 19.9607 13.4128 19.8607 14.0128C19.2607 19.0128 14.4607 22.7128 9.26068 21.7128C5.66068 21.0128 2.86071 18.2128 2.16071 14.6128C1.16071 9.31284 4.96069 4.61281 9.86069 4.01281C10.4607 3.91281 10.9607 4.41281 10.9607 5.01281V12.9128Z" fill="currentColor" />
                                                            <path d="M12.9607 10.9128V3.01281C12.9607 2.41281 13.4607 1.91281 14.0607 2.01281C16.0607 2.21281 17.8607 3.11284 19.2607 4.61284C20.6607 6.01284 21.5607 7.91285 21.8607 9.81285C21.9607 10.4129 21.4607 10.9128 20.8607 10.9128H12.9607Z" fill="currentColor" />
                                                        </svg>
                                                    </span>
                                                    <!--end::Svg Icon-->
                                                    <div class="text-white fw-bold fs-2 mb-2 mt-5">0</div>
                                                    <div class="fw-semibold text-white">Total Projects</div>
                                                </div>
                                                <!--end::Body-->
                                            </a>
                                            <!--end::Statistics Widget 5-->
                                        </div>

                                        <div class="col-xl-3">
                                            <!--begin::Statistics Widget 5-->
                                            <a href="javascript:void(0)" class="card bg-success hoverable card-xl-stretch mb-5 mb-xl-8 shadow-lg">
                                                <!--begin::Body-->
                                                <div class="card-body">
                                                    <!--begin::Svg Icon | path: icons/duotune/graphs/gra007.svg-->
                                                    <span class="svg-icon svg-icon-white svg-icon-3x ms-n1">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path opacity="0.3" d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM11.7 17.7L16 14C16.4 13.6 16.4 12.9 16 12.5C15.6 12.1 15.4 12.6 15 13L11 16L9 15C8.6 14.6 8.4 14.1 8 14.5C7.6 14.9 8.1 15.6 8.5 16L10.3 17.7C10.5 17.9 10.8 18 11 18C11.2 18 11.5 17.9 11.7 17.7Z" fill="currentColor"/>
                                                            <path d="M10.4343 15.4343L9.25 14.25C8.83579 13.8358 8.16421 13.8358 7.75 14.25C7.33579 14.6642 7.33579 15.3358 7.75 15.75L10.2929 18.2929C10.6834 18.6834 11.3166 18.6834 11.7071 18.2929L16.25 13.75C16.6642 13.3358 16.6642 12.6642 16.25 12.25C15.8358 11.8358 15.1642 11.8358 14.75 12.25L11.5657 15.4343C11.2533 15.7467 10.7467 15.7467 10.4343 15.4343Z" fill="currentColor"/>
                                                            <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                    <!--end::Svg Icon-->
                                                    <div class="text-white fw-bold fs-2 mb-2 mt-5">0</div>
                                                    <div class="fw-semibold text-white">Completed Projects</div>
                                                </div>
                                                <!--end::Body-->
                                            </a>
                                            <!--end::Statistics Widget 5-->
                                        </div>

                                        <div class="col-xl-3">
                                            <!--begin::Statistics Widget 5-->
                                            <a href="javascript:void(0)" class="card bg-warning hoverable card-xl-stretch mb-5 mb-xl-8 shadow-lg">
                                                <!--begin::Body-->
                                                <div class="card-body">
                                                    <!--begin::Svg Icon | path: icons/duotune/graphs/gra007.svg-->
                                                    <span class="svg-icon svg-icon-white svg-icon-3x ms-n1">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path opacity="0.3" d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22Z" fill="currentColor"/>
                                                            <g clip-path="url(#clip0_787_1289)">
                                                            <path d="M9.56133 15.7161C9.72781 15.5251 9.5922 15.227 9.33885 15.227H8.58033C8.57539 15.1519 8.57262 15.0763 8.57262 15C8.57262 13.1101 10.1101 11.5726 12 11.5726C12.7576 11.5726 13.4585 11.8198 14.0265 12.2377C14.2106 12.3731 14.4732 12.3609 14.6216 12.1872L15.1671 11.5491C15.3072 11.3852 15.2931 11.1382 15.1235 11.005C14.2353 10.3077 13.1468 9.92944 12 9.92944C10.6456 9.92944 9.37229 10.4569 8.41458 11.4146C7.4569 12.3723 6.92945 13.6456 6.92945 15C6.92945 15.0759 6.93135 15.1516 6.93465 15.2269H6.29574C6.0424 15.2269 5.90677 15.5251 6.07326 15.7161L7.51455 17.3693L7.81729 17.7166L8.90421 16.4698L9.56133 15.7161Z" fill="currentColor"/>
                                                            <path d="M17.9268 14.7516L16.8518 13.5185L16.1828 12.7511L15.2276 13.8468L14.4388 14.7516C14.2723 14.9426 14.4079 15.2407 14.6612 15.2407H15.4189C15.2949 17.0187 13.809 18.4274 12.0001 18.4274C11.347 18.4274 10.736 18.2437 10.216 17.9253C10.0338 17.8138 9.79309 17.8362 9.6543 17.9985L9.10058 18.6463C8.95391 18.8179 8.97742 19.0782 9.16428 19.2048C9.99513 19.7678 10.9743 20.0706 12.0001 20.0706C13.3545 20.0706 14.6278 19.5432 15.5855 18.5855C16.4863 17.6847 17.0063 16.5047 17.0649 15.2407H17.7043C17.9577 15.2407 18.0933 14.9426 17.9268 14.7516Z" fill="currentColor"/>
                                                            </g>
                                                            <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="currentColor"/>
                                                            <defs>
                                                            <clipPath id="clip0_787_1289">
                                                            <rect width="12" height="12" fill="white" transform="translate(6 9)"/>
                                                            </clipPath>
                                                            </defs>
                                                        </svg>
                                                    </span>
                                                    <!--end::Svg Icon-->
                                                    <div class="text-white fw-bold fs-2 mb-2 mt-5">0</div>
                                                    <div class="fw-semibold text-white">Pending Projects</div>
                                                </div>
                                                <!--end::Body-->
                                            </a>
                                            <!--end::Statistics Widget 5-->
                                        </div>

                                        <div class="col-xl-3">
                                            <!--begin::Statistics Widget 5-->
                                            <a href="javascript:void(0)" class="card bg-danger hoverable card-xl-stretch mb-5 mb-xl-8 shadow-lg">
                                                <!--begin::Body-->
                                                <div class="card-body">
                                                    <!--begin::Svg Icon | path: icons/duotune/graphs/gra007.svg-->
                                                    <span class="svg-icon svg-icon-white svg-icon-3x ms-n1">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path opacity="0.3" d="M5 22H19C19.6 22 20 21.6 20 21V8L14 2H5C4.4 2 4 2.4 4 3V21C4 21.6 4.4 22 5 22Z" fill="currentColor"/>
                                                            <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="currentColor"/>
                                                            <rect x="7.55518" y="16.7585" width="10.144" height="2" rx="1" transform="rotate(-45 7.55518 16.7585)" fill="currentColor"/>
                                                            <rect x="9.0174" y="9.60327" width="10.0952" height="2" rx="1" transform="rotate(45 9.0174 9.60327)" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                    <!--end::Svg Icon-->
                                                    <div class="text-white fw-bold fs-2 mb-2 mt-5">0</div>
                                                    <div class="fw-semibold text-white">Rejected Projects</div>
                                                </div>
                                                <!--end::Body-->
                                            </a>
                                            <!--end::Statistics Widget 5-->
                                        </div>

                                    </div>
                                    <!--end::Row-->



                                </div>
                                <!--end::Card body-->
                            </div>
                            <!--end::Card-->
                        </div>
                    </div>
                    <!--end::Task / Projects Overview-->


                </div>
                <!--end::Content container-->
            </div>
            <!--end::Content-->


        <!--begin::Modals-->
        <!--begin::Modal - Attendance date-->
        <div class="modal fade" id="kt_modal_view_event" tabindex="-1" aria-hidden="true">
            <!--begin::Modal dialog-->
            <div class="modal-dialog modal-dialog-centered mw-650px">
                <!--begin::Modal content-->
                <div class="modal-content">
                    <!--begin::Modal header-->
                    <div class="modal-header border-0 justify-content-end">
                        <!--begin::Close-->
                        <div class="btn btn-icon btn-sm btn-color-gray-500 btn-active-icon-primary" data-bs-toggle="tooltip" title="Hide Event" data-bs-dismiss="modal">
                            <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->
                            <span class="svg-icon svg-icon-1">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                    <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor" />
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                        </div>
                        <!--end::Close-->
                    </div>
                    <!--end::Modal header-->
                    <!--begin::Modal body-->
                    <div class="modal-body pt-0 pb-20 px-lg-17">
                        <!--begin::Row-->
                        <div class="d-flex">
                            <div class="mb-2">
                                <!--begin::Event name-->
                                <div class="d-flex align-items-center">
                                    <span class="fs-3 fw-bold me-3" data-kt-calendar="event_name"></span>
                                    <span class="badge badge-light-success" data-kt-calendar="all_day"></span>
                                </div>
                                <!--end::Event name-->
                            </div>
                        </div>
                        <!--end::Row-->

                        <!--begin::Row-->
                        <div class="d-flex align-items-center mb-5">
                            <!--begin::Icon-->
                            <!--begin::Svg Icon | path: icons/duotune/general/gen014.svg-->
                            <span class="svg-icon svg-icon-1 svg-icon-muted me-5">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path opacity="0.3" d="M21 22H3C2.4 22 2 21.6 2 21V5C2 4.4 2.4 4 3 4H21C21.6 4 22 4.4 22 5V21C22 21.6 21.6 22 21 22Z" fill="currentColor" />
                                    <path d="M6 6C5.4 6 5 5.6 5 5V3C5 2.4 5.4 2 6 2C6.6 2 7 2.4 7 3V5C7 5.6 6.6 6 6 6ZM11 5V3C11 2.4 10.6 2 10 2C9.4 2 9 2.4 9 3V5C9 5.6 9.4 6 10 6C10.6 6 11 5.6 11 5ZM15 5V3C15 2.4 14.6 2 14 2C13.4 2 13 2.4 13 3V5C13 5.6 13.4 6 14 6C14.6 6 15 5.6 15 5ZM19 5V3C19 2.4 18.6 2 18 2C17.4 2 17 2.4 17 3V5C17 5.6 17.4 6 18 6C18.6 6 19 5.6 19 5Z" fill="currentColor" />
                                    <path d="M8.8 13.1C9.2 13.1 9.5 13 9.7 12.8C9.9 12.6 10.1 12.3 10.1 11.9C10.1 11.6 10 11.3 9.8 11.1C9.6 10.9 9.3 10.8 9 10.8C8.8 10.8 8.59999 10.8 8.39999 10.9C8.19999 11 8.1 11.1 8 11.2C7.9 11.3 7.8 11.4 7.7 11.6C7.6 11.8 7.5 11.9 7.5 12.1C7.5 12.2 7.4 12.2 7.3 12.3C7.2 12.4 7.09999 12.4 6.89999 12.4C6.69999 12.4 6.6 12.3 6.5 12.2C6.4 12.1 6.3 11.9 6.3 11.7C6.3 11.5 6.4 11.3 6.5 11.1C6.6 10.9 6.8 10.7 7 10.5C7.2 10.3 7.49999 10.1 7.89999 10C8.29999 9.90003 8.60001 9.80003 9.10001 9.80003C9.50001 9.80003 9.80001 9.90003 10.1 10C10.4 10.1 10.7 10.3 10.9 10.4C11.1 10.5 11.3 10.8 11.4 11.1C11.5 11.4 11.6 11.6 11.6 11.9C11.6 12.3 11.5 12.6 11.3 12.9C11.1 13.2 10.9 13.5 10.6 13.7C10.9 13.9 11.2 14.1 11.4 14.3C11.6 14.5 11.8 14.7 11.9 15C12 15.3 12.1 15.5 12.1 15.8C12.1 16.2 12 16.5 11.9 16.8C11.8 17.1 11.5 17.4 11.3 17.7C11.1 18 10.7 18.2 10.3 18.3C9.9 18.4 9.5 18.5 9 18.5C8.5 18.5 8.1 18.4 7.7 18.2C7.3 18 7 17.8 6.8 17.6C6.6 17.4 6.4 17.1 6.3 16.8C6.2 16.5 6.10001 16.3 6.10001 16.1C6.10001 15.9 6.2 15.7 6.3 15.6C6.4 15.5 6.6 15.4 6.8 15.4C6.9 15.4 7.00001 15.4 7.10001 15.5C7.20001 15.6 7.3 15.6 7.3 15.7C7.5 16.2 7.7 16.6 8 16.9C8.3 17.2 8.6 17.3 9 17.3C9.2 17.3 9.5 17.2 9.7 17.1C9.9 17 10.1 16.8 10.3 16.6C10.5 16.4 10.5 16.1 10.5 15.8C10.5 15.3 10.4 15 10.1 14.7C9.80001 14.4 9.50001 14.3 9.10001 14.3C9.00001 14.3 8.9 14.3 8.7 14.3C8.5 14.3 8.39999 14.3 8.39999 14.3C8.19999 14.3 7.99999 14.2 7.89999 14.1C7.79999 14 7.7 13.8 7.7 13.7C7.7 13.5 7.79999 13.4 7.89999 13.2C7.99999 13 8.2 13 8.5 13H8.8V13.1ZM15.3 17.5V12.2C14.3 13 13.6 13.3 13.3 13.3C13.1 13.3 13 13.2 12.9 13.1C12.8 13 12.7 12.8 12.7 12.6C12.7 12.4 12.8 12.3 12.9 12.2C13 12.1 13.2 12 13.6 11.8C14.1 11.6 14.5 11.3 14.7 11.1C14.9 10.9 15.2 10.6 15.5 10.3C15.8 10 15.9 9.80003 15.9 9.70003C15.9 9.60003 16.1 9.60004 16.3 9.60004C16.5 9.60004 16.7 9.70003 16.8 9.80003C16.9 9.90003 17 10.2 17 10.5V17.2C17 18 16.7 18.4 16.2 18.4C16 18.4 15.8 18.3 15.6 18.2C15.4 18.1 15.3 17.8 15.3 17.5Z" fill="currentColor" />
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                            <!--begin::Event start date/time-->
                            <div class="fs-6">
                                <span class="fw-bold">Attendance Date:</span>
                                <span data-kt-calendar="event_start_date"></span>
                            </div>
                            <!--end::Event start date/time-->
                        </div>
                        <!--end::Row-->



                        <!--begin::Row-->
                        <div class="d-flex">
                            <div class="mb-5">
                                <!--begin::Event description-->
                                <div class="fs-6" data-kt-calendar="event_description"></div>
                                <!--end::Event description-->
                            </div>
                        </div>
                        <!--end::Row-->


                    </div>
                    <!--end::Modal body-->
                </div>
            </div>
        </div>
        <!--end::Modal - Attendance date-->
        <!--end::Modals-->


         <script>
            $(document).ready(function(){

                //load overall_single_employee_attendance_chart
                function overall_single_employee_attendance_chart()
                {

                    $.ajax({
                        url: 'inc/fetch-data/charts/overall-single-employee-attendance-chart.php',
                        type: 'POST',
                        dataType: 'json',
                        success: function(response) {
                            chartData = response;
                            var chartProperties = {
                                "exportEnabled": "1",
                                "showValues": "1",
                                "numberSuffix": "%",
                                "theme": "fusion",
                                "usePlotGradientColor":"1",
                                "plotGradientColor":"#FFFFFF",
                                "palettecolors": "1976D2,b71c1c,f4511e,ffc107,F48FB1"
                            };

                            apiChart = new FusionCharts({
                                type: 'doughnut3d',
                                renderAt: 'overall_single_employee_attendance_chart_render',
                                width: '100%',
                                height: '450',
                                dataFormat: 'json',
                                dataSource: {
                                    "chart": chartProperties,
                                    "data": chartData
                                }
                            });
                            apiChart.render();
                        }
                    });

                }
                overall_single_employee_attendance_chart();
                //end overall_single_employee_attendance_chart

                //load current_month_single_employee_attendance_chart
                function current_month_single_employee_attendance_chart()
                {

                    $.ajax({
                        url: 'inc/fetch-data/charts/current-month-single-employee-attendance-chart.php',
                        type: 'POST',
                        dataType: 'json',
                        success: function(response) {
                            chartData = response;
                            var chartProperties = {
                                "exportEnabled": "1",
                                "showValues": "1",
                                "numberSuffix": "%",
                                "theme": "fusion",
                                "usePlotGradientColor":"1",
                                "plotGradientColor":"#FFFFFF",
                                "palettecolors": "1976D2,b71c1c,f4511e,ffc107,F48FB1"
                            };

                            apiChart = new FusionCharts({
                                type: 'bar3d',
                                renderAt: 'current_month_single_employee_attendance_chart_render',
                                width: '100%',
                                height: '450',
                                dataFormat: 'json',
                                dataSource: {
                                    "chart": chartProperties,
                                    "data": chartData
                                }
                            });
                            apiChart.render();
                        }
                    });

                }
                current_month_single_employee_attendance_chart();
                //end current_month_single_employee_attendance_chart


                //calendar start
                // Class definition
                var KTAppCalendar = function () {
                    // Shared variables
                    // Calendar variables
                    var calendar;
                    var data = {
                        id: '',
                        eventName: '',
                        eventDescription: '',
                        eventLocation: '',
                        startDate: '',
                        endDate: '',
                        allDay: false
                    };
                    var popover;
                    var popoverState = false;


                    // View event variables
                    var viewEventName;
                    var viewAllDay;
                    var viewEventDescription;
                    var viewEventLocation;
                    var viewStartDate;
                    var viewEndDate;
                    var viewModal;



                    // Private functions
                    var initCalendarApp = function () {
                        // Define variables
                        var calendarEl = document.getElementById('home_dash_calendar_app');
                        var todayDate = moment().startOf('day');
                        var YM = todayDate.format('YYYY-MM');
                        var YESTERDAY = todayDate.clone().subtract(1, 'day').format('YYYY-MM-DD');
                        var TODAY = todayDate.format('YYYY-MM-DD');
                        var TOMORROW = todayDate.clone().add(1, 'day').format('YYYY-MM-DD');

                        // Init calendar --- more info: https://fullcalendar.io/docs/initialize-globals
                        calendar = new FullCalendar.Calendar(calendarEl, {
                            headerToolbar: {
                                left: 'prev,next today',
                                center: 'title',
                                right: 'dayGridMonth,timeGridWeek,listMonth'
                            },
                            initialDate: TODAY,
                            navLinks: true, // can click day/week names to navigate views
                            selectable: true,
                            selectMirror: true,
                            height: 1000,
                            contentHeight: 1020,
                            aspectRatio: 4,
                            themeSystem: 'bootstrap5',

                            // Select dates action --- more info: https://fullcalendar.io/docs/select-callback
                            select: function (arg) {
                                hidePopovers();
                                formatArgs(arg);
                                handleNewEvent();
                            },

                            // Click event --- more info: https://fullcalendar.io/docs/eventClick
                            eventClick: function (arg) {
                                hidePopovers();

                                formatArgs({
                                    id: arg.event.id,
                                    title: arg.event.title,
                                    description: arg.event.extendedProps.description,
                                    location: arg.event.extendedProps.location,
                                    startStr: arg.event.startStr,
                                    endStr: arg.event.endStr,
                                    allDay: arg.event.allDay
                                });
                                handleViewEvent();
                            },

                            editable: true,
                            dayMaxEvents: true, // allow "more" link when too many events
                            events: 'inc/fetch-data/calendar/single-employee-attendance-calendar.php',
                            eventContent: function( info ) {
                                return {html: info.event.title};
                            },
                            eventDidMount: function (info) {
                                if (info.event.extendedProps.background) {
                                    info.el.style.background = info.event.extendedProps.background;
                                }
                            },
                            // Reset popovers when changing calendar views --- more info: https://fullcalendar.io/docs/datesSet
                            datesSet: function(){
                                hidePopovers();
                            }
                        });

                        calendar.render();
                    }

                    // Initialize popovers --- more info: https://getbootstrap.com/docs/4.0/components/popovers/
                    const initPopovers = (element) => {
                        hidePopovers();

                        // Generate popover content
                        const startDate = data.allDay ? moment(data.startDate).format('Do MMM, YYYY') : moment(data.startDate).format('Do MMM, YYYY - h:mm a');
                        const endDate = data.allDay ? moment(data.endDate).format('Do MMM, YYYY') : moment(data.endDate).format('Do MMM, YYYY - h:mm a');
                        const popoverHtml = '<div class="fw-bolder mb-2">' + data.eventName + '</div><div class="fs-7"><span class="fw-bold">Start:</span> ' + startDate + '</div><div class="fs-7 mb-4"><span class="fw-bold">End:</span> ' + endDate + '</div><div id="kt_calendar_event_view_button" type="button" class="btn btn-sm btn-light-primary">View More</div>';

                        // Popover options
                        var options = {
                            container: 'body',
                            trigger: 'manual',
                            boundary: 'window',
                            placement: 'auto',
                            dismiss: true,
                            html: true,
                            title: 'Event Summary',
                            content: popoverHtml,
                        }

                        // Initialize popover
                        popover = KTApp.initBootstrapPopover(element, options);

                        // Show popover
                        popover.show();

                        // Update popover state
                        popoverState = true;

                        // Open view event modal
                        handleViewButton();
                    }

                    // Hide active popovers
                    const hidePopovers = () => {
                        if (popoverState) {
                            popover.dispose();
                            popoverState = false;
                        }
                    }

                    // Handle view event
                    const handleViewEvent = () => {
                        viewModal.show();

                        // Detect all day event
                        var eventNameMod;
                        var startDateMod;
                        var endDateMod;

                        // Generate labels
                        if (data.allDay) {
                            eventNameMod = '';
                            startDateMod = moment(data.startDate).format('Do MMM, YYYY');
                            endDateMod = moment(data.endDate).format('Do MMM, YYYY');
                        } else {
                            eventNameMod = '';
                            startDateMod = moment(data.startDate).format('Do MMM, YYYY - h:mm a');
                            endDateMod = moment(data.endDate).format('Do MMM, YYYY - h:mm a');
                        }

                        // Populate view data
                            var attStatus = data.eventName;
                        if (attStatus.indexOf('Present') > -1) {
                            viewEventName.innerHTML = '<span class="text-success">Present</span>';
                        }
                        if (attStatus.indexOf('Absent') > -1) {
                            viewEventName.innerHTML = '<span class="text-danger">Absent</span>';
                        }
                        if (attStatus.indexOf('On Leave') > -1) {
                            viewEventName.innerHTML = '<span class="text-warning">On Leave</span>';
                        }
                        if (attStatus.indexOf('Holiday') > -1) {
                            viewEventName.innerHTML = '<span class="text-primary">Holiday</span>';
                        }
                        if (attStatus.indexOf('Weekend') > -1) {
                            viewEventName.innerHTML = '<span class="text-info">Weekend</span>';
                        }
                        //viewEventName.innerText = data.eventName;
                        viewAllDay.innerText = eventNameMod;
                        viewEventDescription.innerHTML = data.eventDescription ? data.eventDescription : '--';
                        viewStartDate.innerText = startDateMod;
                    }


                    // Handle view button
                    const handleViewButton = () => {
                        const viewButton = document.querySelector('#kt_calendar_event_view_button');
                        viewButton.addEventListener('click', e => {
                            e.preventDefault();

                            hidePopovers();
                            handleViewEvent();
                        });
                    }

                    // Helper functions


                    // Format FullCalendar reponses
                    const formatArgs = (res) => {
                        data.id = res.id;
                        data.eventName = res.title;
                        data.eventDescription = res.description;
                        data.eventLocation = res.location;
                        data.startDate = res.startStr;
                        data.endDate = res.endStr;
                        data.allDay = res.allDay;
                    }

                    // Generate unique IDs for events
                    const uid = () => {
                        return Date.now().toString() + Math.floor(Math.random() * 1000).toString();
                    }

                    return {
                        // Public Functions
                        init: function () {
                            // Define variables

                            // View event modal
                            const viewElement = document.getElementById('kt_modal_view_event');
                            viewModal = new bootstrap.Modal(viewElement);
                            viewEventName = viewElement.querySelector('[data-kt-calendar="event_name"]');
                            viewAllDay = viewElement.querySelector('[data-kt-calendar="all_day"]');
                            viewEventDescription = viewElement.querySelector('[data-kt-calendar="event_description"]');
                            viewStartDate = viewElement.querySelector('[data-kt-calendar="event_start_date"]');


                            initCalendarApp();

                        }
                    };
                }();

                // On document ready
                KTUtil.onDOMContentLoaded(function () {
                    KTAppCalendar.init();
                });
                //calendar end



            });

         </script>



        HTML;


    }

    if ($_SESSION['UserType'] == 'Admin') {

        $full_name = get_emp_data($conn, $_SESSION['UseriD'], 'full_name');

        $current_date = date('Y-m-d');
        $prev_date = date('Y-m-d', strtotime($current_date .' -1 day'));

        //get total employees
        $total_employees_count_sql = "SELECT COUNT(*) FROM employee_tbl";
        foreach(mysqli_query($conn,$total_employees_count_sql) as $TotalEmployeesCount) {
        }
        $TotalEmployees = $TotalEmployeesCount['COUNT(*)'];

        //get total onboard employees
        $total_onboard_employees_count_sql = "SELECT COUNT(*) FROM employee_tbl WHERE employment_status = 'OnBoard'";
        foreach(mysqli_query($conn,$total_onboard_employees_count_sql) as $TotalOnBoardEmployeesCount) {
        }
        $TotalOnBoardEmployees = $TotalOnBoardEmployeesCount['COUNT(*)'];

        //get total WFH employees
        $total_wfh_employees_count_sql = "SELECT COUNT(*) FROM employee_tbl WHERE employment_status = 'WFH'";
        foreach(mysqli_query($conn,$total_wfh_employees_count_sql) as $TotalWFHEmployeesCount) {
        }
        $TotalWFHEmployees = $TotalWFHEmployeesCount['COUNT(*)'];

        //get total Resigned employees
        $total_resigned_employees_count_sql = "SELECT COUNT(*) FROM employee_tbl WHERE employment_status = 'Resigned'";
        foreach(mysqli_query($conn,$total_resigned_employees_count_sql) as $TotalResignedEmployeesCount) {
        }
        $TotalResignedEmployees = $TotalResignedEmployeesCount['COUNT(*)'];

        //get total Terminated employees
        $total_terminated_employees_count_sql = "SELECT COUNT(*) FROM employee_tbl WHERE employment_status = 'Terminated'";
        foreach(mysqli_query($conn,$total_terminated_employees_count_sql) as $TotalTerminatedEmployeesCount) {
        }
        $TotalTerminatedEmployees = $TotalTerminatedEmployeesCount['COUNT(*)'];

        //get total Left employees
        $total_lefted_employees_count_sql = "SELECT COUNT(*) FROM employee_tbl WHERE employment_status = 'Left'";
        foreach(mysqli_query($conn,$total_lefted_employees_count_sql) as $TotalLeftedEmployeesCount) {
        }
        $TotalLeftedEmployees = $TotalLeftedEmployeesCount['COUNT(*)'];

        //get total Full-time employees
        $total_fulltime_employees_count_sql = "SELECT COUNT(*) FROM employee_tbl WHERE employment_type = 'Full-time'";
        foreach(mysqli_query($conn,$total_fulltime_employees_count_sql) as $TotalFullTimeEmployeesCount) {
        }
        $TotalFullTimeEmployees = $TotalFullTimeEmployeesCount['COUNT(*)'];

        //get total Part-time employees
        $total_parttime_employees_count_sql = "SELECT COUNT(*) FROM employee_tbl WHERE employment_type = 'Part-time'";
        foreach(mysqli_query($conn,$total_parttime_employees_count_sql) as $TotalPartTimeEmployeesCount) {
        }
        $TotalPartTimeEmployees = $TotalPartTimeEmployeesCount['COUNT(*)'];

        //get total Contract employees
        $total_contract_employees_count_sql = "SELECT COUNT(*) FROM employee_tbl WHERE employment_type = 'Contract'";
        foreach(mysqli_query($conn,$total_contract_employees_count_sql) as $TotalContractEmployeesCount) {
        }
        $TotalContractEmployees = $TotalContractEmployeesCount['COUNT(*)'];

        //get total Temporary employees
        $total_temporary_employees_count_sql = "SELECT COUNT(*) FROM employee_tbl WHERE employment_type = 'Temporary'";
        foreach(mysqli_query($conn,$total_temporary_employees_count_sql) as $TotalTemporaryEmployeesCount) {
        }
        $TotalTemporaryEmployees = $TotalTemporaryEmployeesCount['COUNT(*)'];

        //get total Interim employees
        $total_interim_employees_count_sql = "SELECT COUNT(*) FROM employee_tbl WHERE employment_type = 'Interim'";
        foreach(mysqli_query($conn,$total_interim_employees_count_sql) as $TotalInterimEmployeesCount) {
        }
        $TotalInterimEmployees = $TotalInterimEmployeesCount['COUNT(*)'];

        //get total Volunteer employees
        $total_volunteer_employees_count_sql = "SELECT COUNT(*) FROM employee_tbl WHERE employment_type = 'Volunteer'";
        foreach(mysqli_query($conn,$total_volunteer_employees_count_sql) as $TotalVolunteerEmployeesCount) {
        }
        $TotalVolunteerEmployees = $TotalVolunteerEmployeesCount['COUNT(*)'];

        //get total Male employees
        $total_male_employees_count_sql = "SELECT COUNT(*) FROM employee_tbl WHERE gender = 'Male'";
        foreach(mysqli_query($conn,$total_male_employees_count_sql) as $TotalMaleEmployeesCount) {
        }
        $TotalMaleEmployees = $TotalMaleEmployeesCount['COUNT(*)'];

        //get total Female employees
        $total_female_employees_count_sql = "SELECT COUNT(*) FROM employee_tbl WHERE gender = 'Female'";
        foreach(mysqli_query($conn,$total_female_employees_count_sql) as $TotalFemaleEmployeesCount) {
        }
        $TotalFemaleEmployees = $TotalFemaleEmployeesCount['COUNT(*)'];


        //get total male of first shift employees
        $total_m_fs_sql = "SELECT COUNT(*) FROM employee_tbl WHERE gender = 'Male' AND work_shift = 'First Shift'";
        foreach(mysqli_query($conn,$total_m_fs_sql) as $TotalMFSCount) {
        }
        $TotalFSmEmployees = $TotalMFSCount['COUNT(*)'];

        //get total female of first shift employees
        $total_f_fs_sql = "SELECT COUNT(*) FROM employee_tbl WHERE gender = 'Female' AND work_shift = 'First Shift'";
        foreach(mysqli_query($conn,$total_f_fs_sql) as $TotalFFSCount) {
        }
        $TotalFSfEmployees = $TotalFFSCount['COUNT(*)'];

        //get total first shift employees
        $total_fse_sql = "SELECT COUNT(*) FROM employee_tbl WHERE work_shift = 'First Shift'";
        foreach(mysqli_query($conn,$total_fse_sql) as $TotalFSECount) {
        }
        $TotalFSEEmployees = $TotalFSECount['COUNT(*)'];


        //get total male of second shift employees
        $total_m_ss_sql = "SELECT COUNT(*) FROM employee_tbl WHERE gender = 'Male' AND work_shift = 'Second Shift'";
        foreach(mysqli_query($conn,$total_m_ss_sql) as $TotalMSSCount) {
        }
        $TotalSSmEmployees = $TotalMSSCount['COUNT(*)'];

        //get total female of second shift employees
        $total_f_ss_sql = "SELECT COUNT(*) FROM employee_tbl WHERE gender = 'Female' AND work_shift = 'Second Shift'";
        foreach(mysqli_query($conn,$total_f_ss_sql) as $TotalFSSCount) {
        }
        $TotalSSfEmployees = $TotalFSSCount['COUNT(*)'];

        //get total second shift employees
        $total_sse_sql = "SELECT COUNT(*) FROM employee_tbl WHERE work_shift = 'Second Shift'";
        foreach(mysqli_query($conn,$total_sse_sql) as $TotalSSECount) {
        }
        $TotalSSEEmployees = $TotalSSECount['COUNT(*)'];

        //get total today present employees
        $total_tpe_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE atten_status = 'Present' AND atten_approve_status = 'Approved' AND atten_date = '$current_date'";
        foreach(mysqli_query($conn,$total_tpe_sql) as $TotalTPresentEmpCount) {
        }
        $TotalTPresentEmployees = $TotalTPresentEmpCount['COUNT(*)'];

        //get total today absent employees
        $total_tae_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE atten_status = 'Absent' AND atten_approve_status = 'Approved' AND atten_date = '$current_date'";
        foreach(mysqli_query($conn,$total_tae_sql) as $TotalTAbsentEmpCount) {
        }
        $TotalTAbsentEmployees = $TotalTAbsentEmpCount['COUNT(*)'];

        //get total today On Leave employees
        $total_tle_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE atten_status = 'On Leave' AND atten_approve_status = 'Approved' AND atten_date = '$current_date'";
        foreach(mysqli_query($conn,$total_tle_sql) as $TotalTOnLeaveEmpCount) {
        }
        $TotalTOnLeaveEmployees = $TotalTOnLeaveEmpCount['COUNT(*)'];


        //get total today tardy employees
        $total_tare_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE atten_status = 'Present' AND tardy = 'Yes' AND atten_approve_status = 'Approved' AND atten_date = '$current_date'";
        foreach(mysqli_query($conn,$total_tare_sql) as $TotalTardyEmpCount) {
        }
        $TotalTardyEmployees = $TotalTardyEmpCount['COUNT(*)'];


        //get total today early checkout employees
        $total_tece_sql = "SELECT COUNT(*) FROM attendance_tbl WHERE atten_status = 'Present' AND early_checkout = 'Yes' AND atten_approve_status = 'Approved' AND atten_date = '$current_date'";
        foreach(mysqli_query($conn,$total_tece_sql) as $TotalEarlyCEmpCount) {
        }
        $TotalEarlyCEmployees = $TotalEarlyCEmpCount['COUNT(*)'];



        //get Headcount by Departments
        $HeadcountByDepartments = $conn->query("SELECT company_name, department_name, COUNT(CASE WHEN UPPER(Gender)='MALE' THEN 1 END) AS Male, COUNT(CASE WHEN UPPER(Gender)='FEMALE' THEN 1 END) AS Female, count(*) as Total FROM employee_tbl GROUP BY company_name, department_name ORDER BY department_name DESC");

        $HCBD_tblbodydata = "";
        while ($row = mysqli_fetch_assoc ($HeadcountByDepartments)){
            $HCBD_tblbodydata .= '<tr><td><span class="text-dark fw-bold text-hover-primary d-block fs-6">'.$row['company_name'].'</span> </td><td><span class="text-dark fw-bold text-hover-primary d-block fs-6">'.$row['department_name'].'</span> </td><td> <span class="text-dark fw-bold text-hover-primary d-block fs-6">'.$row['Male'].'</span> </td><td> <span class="text-dark fw-bold text-hover-primary d-block fs-6">'.$row['Female'].'</span> </td><td> <span class="text-dark fw-bold text-hover-primary d-block fs-6">'.$row['Total'].'</span> </td></tr>';

        }



        $output = <<<HTML

            <!--begin::Toolbar-->
            <div class="toolbar" id="kt_toolbar">
                <!--begin::Container-->
                <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                    <!--begin::Page title-->
                    <div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center me-3 flex-wrap mb-5 mb-lg-0 lh-1">
                        <!--begin::Title-->
                        <h1 class="d-flex align-items-center text-dark fw-bold my-1 fs-3">Home - Dashboard</h1>
                        <!--end::Title-->
                        <!--begin::Separator-->
                        <span class="h-20px border-gray-200 border-start mx-4"></span>
                        <!--end::Separator-->
                    </div>
                    <!--end::Page title-->
                </div>
                <!--end::Container-->
            </div>
            <!--end::Toolbar-->
            <!--begin::Content-->
            <div class="post d-flex flex-column-fluid" id="kt_post">
                <!--begin::Content container-->
                <div id="kt_content_container" class="container-xxl">

                    <!--begin::Head Count 1-->
                    <div class="row g-5 g-xl-10 mb-2 mb-xl-2">

                        <!--begin::Col-->
                        <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-3 mb-md-5 mb-xl-10">

                            <!--begin::Chart widget 8-->
                            <div class="card shadow-lg">
                                <!--begin::Header-->
                                <div class="card-header pt-5">
                                    <!--begin::Title-->
                                    <h3 class="card-title align-items-start flex-column">
                                        <span class="card-label fw-bold text-dark">Employees Headcount</span>
                                    </h3>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->
                                <!--begin::Body-->
                                <div class="card-body pt-6">

                                    <div class="row g-5 g-xl-8">

                                        <div class="col-xl-4">
                                            <a href="javascript:void(0)" class="card cctotalusers hoverable card-xl-stretch mb-xl-8">
                                                <!--begin::Body-->
                                                <div class="card-body">
                                                    <span class="ms-n1">
                                                        <i class="bi bi-people fs-4x text-white"></i>
                                                    </span>
                                                    <div class="text-gray-100 fw-bold fs-2 mb-2 mt-5">{$TotalEmployees}</div>
                                                    <div class="fw-semibold text-gray-100">Total Employees</div>
                                                </div>
                                                <!--end::Body-->
                                            </a>
                                        </div>

                                        <div class="col-xl-4">
                                            <a href="javascript:void(0)" class="card cconboard hoverable card-xl-stretch mb-xl-8">
                                                <!--begin::Body-->
                                                <div class="card-body">
                                                    <span class="ms-n1">
                                                        <i class="bi bi-person-workspace fs-4x text-white"></i>
                                                    </span>
                                                    <div class="text-gray-100 fw-bold fs-2 mb-2 mt-5">{$TotalOnBoardEmployees}</div>
                                                    <div class="fw-semibold text-gray-100">OnBoard</div>
                                                </div>
                                                <!--end::Body-->
                                            </a>
                                        </div>

                                        <div class="col-xl-4">
                                            <a href="javascript:void(0)" class="card ccwfh hoverable card-xl-stretch mb-xl-8">
                                                <!--begin::Body-->
                                                <div class="card-body">
                                                    <span class="ms-n1">
                                                        <i class="bi bi-house fs-4x text-white"></i>
                                                    </span>
                                                    <div class="text-gray-100 fw-bold fs-2 mb-2 mt-5">{$TotalWFHEmployees}</div>
                                                    <div class="fw-semibold text-gray-100">WFH</div>
                                                </div>
                                                <!--end::Body-->
                                            </a>
                                        </div>

                                        <div class="col-xl-4">
                                            <a href="javascript:void(0)" class="card ccresigned hoverable card-xl-stretch mb-xl-8">
                                                <!--begin::Body-->
                                                <div class="card-body">
                                                    <span class="ms-n1">
                                                        <i class="bi bi-file-earmark-medical fs-4x text-white"></i>
                                                    </span>
                                                    <div class="text-gray-100 fw-bold fs-2 mb-2 mt-5">{$TotalResignedEmployees}</div>
                                                    <div class="fw-semibold text-gray-100">Resigned</div>
                                                </div>
                                                <!--end::Body-->
                                            </a>
                                        </div>

                                        <div class="col-xl-4">
                                            <a href="javascript:void(0)" class="card ccterminated hoverable card-xl-stretch mb-xl-8">
                                                <!--begin::Body-->
                                                <div class="card-body">
                                                    <span class="ms-n1">
                                                        <i class="bi bi-person-x fs-4x text-white"></i>
                                                    </span>
                                                    <div class="text-gray-100 fw-bold fs-2 mb-2 mt-5">{$TotalTerminatedEmployees}</div>
                                                    <div class="fw-semibold text-gray-100">Terminated</div>
                                                </div>
                                                <!--end::Body-->
                                            </a>
                                        </div>

                                        <div class="col-xl-4">
                                            <a href="javascript:void(0)" class="card cclefted hoverable card-xl-stretch mb-xl-8">
                                                <!--begin::Body-->
                                                <div class="card-body">
                                                    <span class="ms-n1">
                                                        <i class="bi bi-person-badge fs-4x text-white"></i>
                                                    </span>
                                                    <div class="text-gray-100 fw-bold fs-2 mb-2 mt-5">{$TotalLeftedEmployees}</div>
                                                    <div class="fw-semibold text-gray-100">Left</div>
                                                </div>
                                                <!--end::Body-->
                                            </a>
                                        </div>

                                    </div>



                                </div>
                                <!--end::Body-->
                            </div>
                            <!--end::Chart widget 8-->

                        </div>
                        <!--end::Col-->


                        <!--begin::Col-->
                        <div class="col-xl-4 mb-xl-10">
                            <!--begin::List widget 20-->
                            <div class="card h-xl-100 shadow-lg">
                                <!--begin::Header-->
                                <div class="card-header border-0 pt-5">
                                    <h3 class="card-title align-items-start flex-column">
                                        <span class="card-label fw-bold text-dark fs-5">Headcount by Employment Type</span>
                                    </h3>
                                </div>
                                <!--end::Header-->
                                <!--begin::Body-->
                                <div class="card-body pt-6">
                                    <!--begin::Item-->
                                    <div class="d-flex flex-stack">
                                        <!--begin::Symbol-->
                                        <div class="symbol symbol-40px me-4">
                                            <div class="symbol-label fs-2 fw-semibold bg-danger text-inverse-danger">F</div>
                                        </div>
                                        <!--end::Symbol-->
                                        <!--begin::Section-->
                                        <div class="d-flex align-items-center flex-row-fluid flex-wrap">
                                            <!--begin:Author-->
                                            <div class="flex-grow-1 me-2">
                                                <span class="text-gray-800 text-hover-primary fs-6 fw-bold">Full-time</span>
                                            </div>
                                            <!--end:Author-->
                                            <!--begin::Actions-->
                                            <span class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px ">{$TotalFullTimeEmployees}</span>
                                            <!--begin::Actions-->
                                        </div>
                                        <!--end::Section-->
                                    </div>
                                    <!--end::Item-->
                                    <!--begin::Separator-->
                                    <div class="separator separator-dashed my-4"></div>
                                    <!--end::Separator-->
                                    <!--begin::Item-->
                                    <div class="d-flex flex-stack">
                                        <!--begin::Symbol-->
                                        <div class="symbol symbol-40px me-4">
                                            <div class="symbol-label fs-2 fw-semibold bg-success text-inverse-success">P</div>
                                        </div>
                                        <!--end::Symbol-->
                                        <!--begin::Section-->
                                        <div class="d-flex align-items-center flex-row-fluid flex-wrap">
                                            <!--begin:Author-->
                                            <div class="flex-grow-1 me-2">
                                                <span class="text-gray-800 text-hover-primary fs-6 fw-bold">Part-time</span>
                                            </div>
                                            <!--end:Author-->
                                            <!--begin::Actions-->
                                            <span class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px ">{$TotalPartTimeEmployees}</span>
                                            <!--begin::Actions-->
                                        </div>
                                        <!--end::Section-->
                                    </div>
                                    <!--end::Item-->
                                    <!--begin::Separator-->
                                    <div class="separator separator-dashed my-4"></div>
                                    <!--end::Separator-->
                                    <!--begin::Item-->
                                    <div class="d-flex flex-stack">
                                        <!--begin::Symbol-->
                                        <div class="symbol symbol-40px me-4">
                                            <div class="symbol-label fs-2 fw-semibold bg-info text-inverse-info">C</div>
                                        </div>
                                        <!--end::Symbol-->
                                        <!--begin::Section-->
                                        <div class="d-flex align-items-center flex-row-fluid flex-wrap">
                                            <!--begin:Author-->
                                            <div class="flex-grow-1 me-2">
                                                <span class="text-gray-800 text-hover-primary fs-6 fw-bold">Contract</span>
                                            </div>
                                            <!--end:Author-->
                                            <!--begin::Actions-->
                                            <span class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px ">{$TotalContractEmployees}</span>
                                            <!--begin::Actions-->
                                        </div>
                                        <!--end::Section-->
                                    </div>
                                    <!--end::Item-->
                                    <!--begin::Separator-->
                                    <div class="separator separator-dashed my-4"></div>
                                    <!--end::Separator-->
                                    <!--begin::Item-->
                                    <div class="d-flex flex-stack">
                                        <!--begin::Symbol-->
                                        <div class="symbol symbol-40px me-4">
                                            <div class="symbol-label fs-2 fw-semibold bg-primary text-inverse-primary">T</div>
                                        </div>
                                        <!--end::Symbol-->
                                        <!--begin::Section-->
                                        <div class="d-flex align-items-center flex-row-fluid flex-wrap">
                                            <!--begin:Author-->
                                            <div class="flex-grow-1 me-2">
                                                <span class="text-gray-800 text-hover-primary fs-6 fw-bold">Temporary</span>
                                            </div>
                                            <!--end:Author-->
                                            <!--begin::Actions-->
                                            <span class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px ">{$TotalTemporaryEmployees}</span>
                                            <!--begin::Actions-->
                                        </div>
                                        <!--end::Section-->
                                    </div>
                                    <!--end::Item-->
                                    <!--begin::Separator-->
                                    <div class="separator separator-dashed my-4"></div>
                                    <!--end::Separator-->
                                    <!--begin::Item-->
                                    <div class="d-flex flex-stack">
                                        <!--begin::Symbol-->
                                        <div class="symbol symbol-40px me-4">
                                            <div class="symbol-label fs-2 fw-semibold bg-warning text-inverse-warning">I</div>
                                        </div>
                                        <!--end::Symbol-->
                                        <!--begin::Section-->
                                        <div class="d-flex align-items-center flex-row-fluid flex-wrap">
                                            <!--begin:Author-->
                                            <div class="flex-grow-1 me-2">
                                                <span class="text-gray-800 text-hover-primary fs-6 fw-bold">Interim</span>
                                            </div>
                                            <!--end:Author-->
                                            <!--begin::Actions-->
                                            <span class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px ">{$TotalInterimEmployees}</span>
                                            <!--begin::Actions-->
                                        </div>
                                        <!--end::Section-->
                                    </div>
                                    <!--end::Item-->
                                    <!--begin::Separator-->
                                    <div class="separator separator-dashed my-4"></div>
                                    <!--end::Separator-->
                                    <!--begin::Item-->
                                    <div class="d-flex flex-stack">
                                        <!--begin::Symbol-->
                                        <div class="symbol symbol-40px me-4">
                                            <div class="symbol-label fs-2 fw-semibold bg-dark text-inverse-dark">V</div>
                                        </div>
                                        <!--end::Symbol-->
                                        <!--begin::Section-->
                                        <div class="d-flex align-items-center flex-row-fluid flex-wrap">
                                            <!--begin:Author-->
                                            <div class="flex-grow-1 me-2">
                                                <span class="text-gray-800 text-hover-primary fs-6 fw-bold">Volunteer</span>
                                            </div>
                                            <!--end:Author-->
                                            <!--begin::Actions-->
                                            <span class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px ">{$TotalVolunteerEmployees}</span>
                                            <!--begin::Actions-->
                                        </div>
                                        <!--end::Section-->
                                    </div>
                                    <!--end::Item-->
                                </div>
                                <!--end::Body-->
                            </div>
                            <!--end::List widget 20-->
                        </div>
                        <!--end::Col-->


                    </div>
                    <!--end::Head Count 1-->

                    <!--begin::Second Data Counter-->
                    <div class="row g-5 g-xl-8">
                        <!--begin::Col-->
                        <div class="col-xl-8">
                            <!--begin::Tables Widget 1-->
                            <div class="card card-xl-stretch mb-xl-8 shadow-lg">
                                <!--begin::Header-->
                                <div class="card-header border-0 pt-5">
                                    <h3 class="card-title align-items-start flex-column">
                                        <span class="card-label fw-bold fs-3 mb-1">Headcount by Company / Departments</span>
                                    </h3>
                                </div>
                                <!--end::Header-->
                                <!--begin::Body-->
                                <div class="card-body py-3">
                                    <!--begin::Table container-->
                                    <div class="table-responsive">
                                        <!--begin::Table-->
                                        <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                                            <!--begin::Table head-->
                                            <thead>
                                                <tr class="fw-bold text-muted">
                                                    <th class="min-w-150px">Company</th>
                                                    <th class="min-w-150px">Department</th>
                                                    <th class="min-w-100px">Male</th>
                                                    <th class="min-w-100px">Female</th>
                                                    <th class="min-w-100px">Total</th>
                                                </tr>
                                            </thead>
                                            <!--end::Table head-->
                                            <!--begin::Table body-->
                                            <tbody>
                                            {$HCBD_tblbodydata}
                                            </tbody>
                                            <!--end::Table body-->
                                        </table>
                                        <!--end::Table-->
                                    </div>
                                    <!--end::Table container-->
                                </div>
                                <!--end::Body-->
                            </div>
                            <!--endW::Tables Widget 1-->
                        </div>
                        <!--end::Col-->
                        <!--begin::Col-->
                        <div class="col-xl-4">
                            <!--begin::Mixed Widget 1-->
                            <div class="card card-xl-stretch mb-xl-8 shadow-lg">
                                <!--begin::Body-->
                                <div class="card-body p-0">
                                    <!--begin::Header-->
                                    <div class="px-9 pt-7 card-rounded h-200px w-100 bg-primary">
                                        <!--begin::Heading-->
                                        <div class="d-flex text-center flex-column">
                                            <h3 class="m-0 text-white fw-bold fs-3">Male and Female</h3>
                                        </div>
                                        <!--end::Heading-->

                                    </div>
                                    <!--end::Header-->
                                    <!--begin::Items-->
                                    <div class="bg-body shadow-lg card-rounded mx-9 mb-9 px-6 py-9 position-relative z-index-1" style="margin-top: -130px">
                                        <!--begin::Item-->
                                        <div class="d-flex align-items-center mb-6">
                                            <!--begin::Symbol-->
                                            <div class="symbol symbol-45px w-40px me-5">
                                                <span class="symbol-label bg-lighten">
                                                    <!--begin::Svg Icon | path: icons/duotune/maps/map004.svg-->
                                                    <span class="svg-icon svg-icon-1">
                                                        <i class="bi bi-gender-male text-primary fs-2x"></i>
                                                    </span>
                                                    <!--end::Svg Icon-->
                                                </span>
                                            </div>
                                            <!--end::Symbol-->
                                            <!--begin::Description-->
                                            <div class="d-flex align-items-center flex-wrap w-100">
                                                <!--begin::Title-->
                                                <div class="mb-1 pe-3 flex-grow-1">
                                                    <a href="#" class="fs-5 text-gray-800 text-hover-primary fw-bold">Male</a>
                                                </div>
                                                <!--end::Title-->
                                                <!--begin::Label-->
                                                <div class="d-flex align-items-center">
                                                    <div class="fw-bold fs-5 text-gray-800 pe-1">{$TotalMaleEmployees}</div>
                                                </div>
                                                <!--end::Label-->
                                            </div>
                                            <!--end::Description-->
                                        </div>
                                        <!--end::Item-->
                                        <!--begin::Item-->
                                        <div class="d-flex align-items-center mb-6">
                                            <!--begin::Symbol-->
                                            <div class="symbol symbol-45px w-40px me-5">
                                                <span class="symbol-label bg-lighten">
                                                    <i class="bi bi-gender-female text-info fs-2x"></i>
                                                </span>
                                            </div>
                                            <!--end::Symbol-->
                                            <!--begin::Description-->
                                            <div class="d-flex align-items-center flex-wrap w-100">
                                                <!--begin::Title-->
                                                <div class="mb-1 pe-3 flex-grow-1">
                                                    <a href="#" class="fs-5 text-gray-800 text-hover-primary fw-bold">Female</a>
                                                </div>
                                                <!--end::Title-->
                                                <!--begin::Label-->
                                                <div class="d-flex align-items-center">
                                                    <div class="fw-bold fs-5 text-gray-800 pe-1">{$TotalFemaleEmployees}</div>
                                                </div>
                                                <!--end::Label-->
                                            </div>
                                            <!--end::Description-->
                                        </div>
                                        <!--end::Item-->
                                    </div>
                                    <!--end::Items-->
                                </div>
                                <!--end::Body-->
                            </div>
                            <!--end::Mixed Widget 1-->
                        </div>
                        <!--end::Col-->
                    </div>
                    <!--end::Second Data Counter-->


                    <!--begin::Employees head count by shift type-->
                    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
                        <!--begin::Col-->
                        <div class="col-xxl-6">
                            <!--begin::Engage widget 8-->
                            <div class="card border-0 h-md-100" data-theme="light" style="background: linear-gradient(112.14deg, #00D2FF 0%, #3A7BD5 100%)">
                                <!--begin::Body-->
                                <div class="card-body">
                                    <!--begin::Row-->
                                    <div class="row align-items-center h-100">
                                        <!--begin::Col-->
                                        <div class="col-7 ps-xl-13">
                                            <!--begin::Title-->
                                            <div class="text-white mb-6 pt-6">
                                                <span class="fs-2qx fw-bold">Headcount by Shift Types</span>
                                            </div>
                                            <!--end::Title-->
                                            <!--begin::Items-->
                                            <div class="d-flex align-items-center flex-wrap d-grid gap-2 mb-10 mb-xl-20">
                                                <!--begin::Table container-->
                                                <div class="wp-container">
                                                    <!--begin::Table-->
                                                    <table width="100%">
                                                        <!--begin::Table head-->
                                                        <thead>
                                                            <tr>
                                                                <th class="text-white fw-bold text-hover-primary mb-1 fs-5">Shift Type</th>
                                                                <th class="text-white fw-bold text-hover-primary mb-1 fs-5">Male</th>
                                                                <th class="text-white fw-bold text-hover-primary mb-1 fs-5">Female</th>
                                                                <th class="text-white fw-bold text-hover-primary mb-1 fs-5">Total</th>
                                                            </tr>
                                                        </thead>
                                                        <!--end::Table head-->
                                                        <!--begin::Table body-->
                                                        <tbody>
                                                            <tr>
                                                                <td class="text-white fw-bold text-hover-primary mb-1 fs-6">First Shift</td>
                                                                <td class="text-white fw-bold text-hover-primary mb-1 fs-6">{$TotalFSmEmployees}</td>
                                                                <td class="text-white fw-bold text-hover-primary mb-1 fs-6">{$TotalFSfEmployees}</td>
                                                                <td class="text-white fw-bold text-hover-primary mb-1 fs-6">{$TotalFSEEmployees}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-white fw-bold text-hover-primary mb-1 fs-6">Second Shift</td>
                                                                <td class="text-white fw-bold text-hover-primary mb-1 fs-6">{$TotalSSmEmployees}</td>
                                                                <td class="text-white fw-bold text-hover-primary mb-1 fs-6">{$TotalSSfEmployees}</td>
                                                                <td class="text-white fw-bold text-hover-primary mb-1 fs-6">{$TotalSSEEmployees}</td>
                                                            </tr>
                                                        </tbody>
                                                        <!--end::Table body-->
                                                    </table>
                                                    <!--end::Table-->
                                                </div>
                                                <!--end::Table container-->
                                            </div>
                                            <!--end::Items-->
                                        </div>
                                        <!--end::Col-->
                                        <!--begin::Col-->
                                        <div class="col-5 pt-10">
                                            <!--begin::Illustration-->
                                            <div class="bgi-no-repeat bgi-size-contain bgi-position-x-end h-225px" style="background-image:url('assets/media/svg/illustrations/easy/1.svg"></div>
                                            <!--end::Illustration-->
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Row-->
                                </div>
                                <!--end::Body-->
                            </div>
                            <!--end::Engage widget 8-->
                        </div>
                        <!--end::Col-->
                    </div>
                    <!--end::Employees head count by shift type-->



                    <!--begin::Today How many emplyee attendance status-->
                    <div class="row g-5 g-xl-10 mb-10 mb-xl-10">

                        <!--begin::Col-->
                        <div class="col-md-8 col-lg-8 col-xl-8 col-xxl-3 mb-md-5 mb-xl-10">

                            <!--begin::Chart widget 8-->
                            <div class="card shadow-lg">
                                <!--begin::Header-->
                                <div class="card-header pt-5">
                                    <!--begin::Title-->
                                    <h3 class="card-title align-items-start flex-column">
                                        <span class="card-label fw-bold text-dark">Today Attendance Count by Status</span>
                                        <span class="text-danger mt-1 fw-semibold fs-7">Note: This data based on approved attendance</span>
                                    </h3>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->
                                <!--begin::Body-->
                                <div class="card-body pt-6">

                                    <div class="row g-5 g-xl-8">

                                        <div class="col-xl-4">
                                            <a href="javascript:void(0)" class="card hoverable card-xl-stretch mb-xl-8" style="background-image: linear-gradient(45deg, #4CAF50, #1B5E20); background-repeat: repeat-x">
                                                <!--begin::Body-->
                                                <div class="card-body">
                                                    <span class="ms-n1">
                                                        <i class="bi bi-person-check fs-4x text-white"></i>
                                                    </span>
                                                    <div class="text-gray-100 fw-bold fs-2 mb-2 mt-5">{$TotalTPresentEmployees}</div>
                                                    <div class="fw-semibold text-gray-100">Total Present</div>
                                                </div>
                                                <!--end::Body-->
                                            </a>
                                        </div>

                                        <div class="col-xl-4">
                                            <a href="javascript:void(0)" class="card hoverable card-xl-stretch mb-xl-8" style="background-image: linear-gradient(45deg, #f4511e, #b71c1c); background-repeat: repeat-x">
                                                <!--begin::Body-->
                                                <div class="card-body">
                                                    <span class="ms-n1">
                                                        <i class="bi bi-person-x fs-4x text-white"></i>
                                                    </span>
                                                    <div class="text-gray-100 fw-bold fs-2 mb-2 mt-5">{$TotalTAbsentEmployees}</div>
                                                    <div class="fw-semibold text-gray-100">Total Absent</div>
                                                </div>
                                                <!--end::Body-->
                                            </a>
                                        </div>

                                        <div class="col-xl-4">
                                            <a href="javascript:void(0)" class="card hoverable card-xl-stretch mb-xl-8" style="background-image: linear-gradient(45deg, #ffc107, #f57c00); background-repeat: repeat-x">
                                                <!--begin::Body-->
                                                <div class="card-body">
                                                    <span class="ms-n1">
                                                        <i class="bi bi-person-dash fs-4x text-white"></i>
                                                    </span>
                                                    <div class="text-gray-100 fw-bold fs-2 mb-2 mt-5">{$TotalTOnLeaveEmployees}</div>
                                                    <div class="fw-semibold text-gray-100">Total On Leave</div>
                                                </div>
                                                <!--end::Body-->
                                            </a>
                                        </div>

                                    </div>



                                </div>
                                <!--end::Body-->
                            </div>
                            <!--end::Chart widget 8-->

                        </div>
                        <!--end::Col-->


                        <!--begin::Col-->
                        <div class="col-xl-4 mb-5 mb-xl-10">
                            <!--begin::Card widget 1-->
                            <div class="card card-flush border-0 h-lg-100" data-theme="light" style="background-image: linear-gradient(45deg, #f4511e, #b71c1c); background-repeat: repeat-x">
                                <!--begin::Header-->
                                <div class="card-header pt-2">
                                    <!--begin::Title-->
                                    <h3 class="card-title">
                                        <span class="text-white fs-3 fw-bold me-2">Tardy / Early Checkout</span>
                                    </h3>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->
                                <!--begin::Body-->
                                <div class="card-body d-flex justify-content-between flex-column pt-1 px-0 pb-0">
                                    <!--begin::Wrapper-->
                                    <div class="d-flex flex-wrap px-9 mb-5">
                                        <!--begin::Stat-->
                                        <div class="rounded min-w-125px py-3 px-4 my-1 me-6" style="border: 1px dashed rgba(255, 255, 255, 0.2)">
                                            <!--begin::Number-->
                                            <div class="d-flex align-items-center">
                                                <div class="text-white fs-2 fw-bold">{$TotalTardyEmployees}</div>
                                            </div>
                                            <!--end::Number-->
                                            <!--begin::Label-->
                                            <div class="fw-semibold fs-6 text-white">Total on Tardy / Late in &nbsp; &nbsp;</div>
                                            <!--end::Label-->
                                        </div>
                                        <!--end::Stat-->
                                        <!--begin::Stat-->
                                        <div class="rounded min-w-125px py-3 px-4 my-1" style="border: 1px dashed rgba(255, 255, 255, 0.2)">
                                            <!--begin::Number-->
                                            <div class="d-flex align-items-center">
                                                <div class="text-white fs-2 fw-bold">{$TotalEarlyCEmployees}</div>
                                            </div>
                                            <!--end::Number-->
                                            <!--begin::Label-->
                                            <div class="fw-semibold fs-6 text-white">Total On Early Check-out</div>
                                            <!--end::Label-->
                                        </div>
                                        <!--end::Stat-->
                                    </div>
                                    <!--end::Wrapper-->
                                </div>
                                <!--end::Body-->
                            </div>
                            <!--end::Card widget 1-->
                        </div>
                        <!--end::Col-->

                    </div>
                    <!--end::Today How many emplyee attendance status-->




                    <!--begin::Today employees datagrid-->
                    <div class="card mb-5 mb-xl-8 shadow-lg">


                        <!--begin::Header-->
                        <div class="card-header border-1">

                            <!--begin::Title-->
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bold text-dark">Attendance Overview</span>
                                </h3>
                            <!--end::Title-->


                            <!--begin::Toolbar-->
                            <div class="card-toolbar">
                                <!--begin::Daterangepicker(defined in src/js/layout/app.js)-->
                                <div class="btn btn-sm btn-light d-flex align-items-center px-4">
                                    <select class="form-control" name="dash_atten_filter" id="dash_atten_filter">
                                        <option value="{$current_date}">Today Attendance Record</option>
                                        <option value="{$prev_date}">Previous Day Attendance Record</option>
                                    </select>
                                </div>
                                <!--end::Daterangepicker-->
                            </div>
                            <!--end::Toolbar-->
                        </div>
                        <!--end::Header-->

                        <!--begin::Body-->
                        <div class="card-body">

                            <!--begin::Today Not Check-in Employees-->
                            <div class="card mb-5">
                                <!--begin::Header-->
                                <div class="card-header">
                                    <!--begin::Title-->
                                    <h3 class="card-title">Not Checked-in Employees</h3>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->
                                <div class="card-body" id="card_block_ui_not_checked_in">
                                    <div class="wp-container">
                                        <div id="NotChkInEmpTable"></div>
                                    </div>
                                </div>
                            </div>
                            <!--end::Today Not Check-in Employees-->

                            <!--begin::Today Present Employees-->
                            <div class="card mb-5">
                                <!--begin::Header-->
                                <div class="card-header">
                                    <!--begin::Title-->
                                    <h3 class="card-title">Checked-in (Present) Employees</h3>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->
                                <div class="card-body" id="card_block_ui_checked_in">
                                    <div class="wp-container">
                                        <div id="ChkInPreEmpTable"></div>
                                    </div>
                                </div>
                            </div>
                            <!--end::Today Present Employees-->


                            <!--begin::Today Absent Employees-->
                            <div class="card mb-5">
                                <!--begin::Header-->
                                <div class="card-header">
                                    <!--begin::Title-->
                                    <h3 class="card-title">Absent Employees</h3>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->
                                <div class="card-body" id="card_block_ui_absent">
                                    <div class="wp-container">
                                        <div id="AbsenstEmpTable"></div>
                                    </div>
                                </div>
                            </div>
                            <!--end::Today Absent Employees-->

                            <!--begin::Today On Leave Employees-->
                            <div class="card mb-5">
                                <!--begin::Header-->
                                <div class="card-header">
                                    <!--begin::Title-->
                                    <h3 class="card-title">On Leave Employees</h3>
                                    <!--end::Title-->
                                </div>
                                <!--end::Header-->
                                <div class="card-body" id="card_block_ui_onleave">
                                    <div class="wp-container">
                                        <div id="OnLeaveEmpTable"></div>
                                    </div>
                                </div>
                            </div>
                            <!--end::Today On Leave Employees-->

                        </div>
                        <!--begin::Body-->


                    </div>
                    <!--end::Today employees datagrid-->




                </div>
                <!--end::Content container-->
            </div>
            <!--end::Content-->


            <!--begin::Modal - Single Attendance Details-->
            <div class="modal fade" id="sigle_attendance_modal_details" tabindex="-1" aria-hidden="true">
                <!--begin::Modal dialog-->
                <div class="modal-dialog modal-dialog-centered mw-700px">
                    <!--begin::Modal content-->
                    <div class="modal-content">
                        <!--begin::Modal header-->
                        <div class="modal-header">
                            <!--begin::Modal title-->
                            <h2 class="fw-bold">Attendance Details</h2>
                            <!--end::Modal title-->
                            <!--begin::Close-->
                            <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal" aria-label="Close">
                                <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->
                                <span class="svg-icon svg-icon-1">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                        <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->
                            </div>
                            <!--end::Close-->
                        </div>
                        <!--end::Modal header-->
                        <!--begin::Modal body-->
                        <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                            <div id="sigle_attendance_modal_details_output">
                            </div>
                            <!--begin::Actions-->
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            </div>
                            <!--end::Actions-->
                        </div>
                        <!--end::Modal body-->
                    </div>
                    <!--end::Modal content-->
                </div>
                <!--end::Modal dialog-->
            </div>
            <!--end::Modal - Single Attendance Details-->


            <!--begin::Modal - Attendance approval modal-->
            <div class="modal fade" id="hd_atten_approval_modal" tabindex="-1" aria-hidden="true">
                <!--begin::Modal dialog-->
                <div class="modal-dialog modal-dialog-centered mw-650px">
                    <!--begin::Modal content-->
                    <div class="modal-content rounded">
                        <!--begin::Modal header-->
                        <div class="modal-header pb-0 border-0 justify-content-end">
                            <!--begin::Close-->
                            <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                                <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->
                                <span class="svg-icon svg-icon-1">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                        <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->
                            </div>
                            <!--end::Close-->
                        </div>
                        <!--begin::Modal header-->
                        <!--begin::Modal body-->
                        <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
                            <!--begin:Form-->
                            <form id="hd_atten_approval_form" class="form">
                                <!--begin::Heading-->
                                <div class="mb-13 text-center">
                                    <!--begin::Title-->
                                    <h1 class="mb-3">Attendance Approval</h1>
                                    <!--end::Title-->
                                </div>
                                <!--end::Heading-->
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-8 fv-row">
                                <label class="required fs-6 fw-semibold mb-2">Select Status</label>
                                        <select class="form-select" name="hd_atten_approve_status" id="hd_atten_approve_status" required>
                                            <option value="">Select status...</option>
                                            <option value="Approved">Approved</option>
                                            <option value="Decline">Decline</option>
                                        </select>
                                </div>
                                <!--end::Input group-->

                                <!--begin::Input group-->
                                <div class="hd_attendee_decline_remarks_div d-none">
                                    <div class="d-flex flex-column mb-8">
                                        <label class="fs-6 fw-semibold mb-2 required">Decline Remarks / Note</label>
                                        <textarea class="form-control form-control-solid" rows="3" name="hd_decline_remarks" id="hd_decline_remarks" placeholder="Enter your decline notes or remarks"></textarea>
                                    </div>
                                </div>
                                <!--end::Input group-->

                                <input type="hidden" name="hd_atten_approved_by" id="hd_atten_approved_by" value="{$full_name}">
                                <input type="hidden" name="hd_app_atten_id" id="hd_app_atten_id">

                                <!--begin::Actions-->
                                <div class="text-center">
                                    <button type="submit" id="hd_atten_approve_modal_submit" class="btn btn-primary">Submit</button>
                                </div>
                                <!--end::Actions-->
                            </form>
                            <!--end:Form-->
                        </div>
                        <!--end::Modal body-->
                    </div>
                    <!--end::Modal content-->
                </div>
                <!--end::Modal dialog-->
            </div>
            <!--end::Modal - Attendance approval modal-->


            <!--begin::Modal - Attendance take modal-->
            <div class="modal fade" id="hd_atten_take_modal" tabindex="-1" aria-hidden="true">
                <!--begin::Modal dialog-->
                <div class="modal-dialog modal-dialog-centered mw-700px">
                    <!--begin::Modal content-->
                    <div class="modal-content rounded">
                        <!--begin::Modal header-->
                        <div class="modal-header pb-0 border-0 justify-content-end">
                            <!--begin::Close-->
                            <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                                <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->
                                <span class="svg-icon svg-icon-1">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                        <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->
                            </div>
                            <!--end::Close-->
                        </div>
                        <!--begin::Modal header-->
                        <!--begin::Modal body-->
                        <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
                            <!--begin:Form-->
                            <form id="hd_atten_take_form" class="form">
                                <!--begin::Heading-->
                                <div class="mb-13 text-center">
                                    <!--begin::Title-->
                                    <h1 class="mb-3">Add New Attendance</h1>
                                    <!--end::Title-->
                                </div>
                                <!--end::Heading-->


                                <div class="row mb-3">

                                    <div class="col-lg-4">

                                        <label class="fs-6 fw-semibold mb-2 required">Employee</label>
                                        <input type="text" class="form-control" name="hd_take_atten_emp_name" id="hd_take_atten_emp_name" required readonly>

                                    </div>

                                    <div class="col-lg-4">

                                        <label class="fs-6 fw-semibold mb-2 required">Atten Date</label>
                                        <input type="date" class="form-control" name="hd_take_atten_date" id="hd_take_atten_date" required>

                                    </div>

                                    <div class="col-lg-4">

                                        <label class="fs-6 fw-semibold mb-2 required">Select Status</label>
                                        <select class="form-select" name="hd_atten_take_status" id="hd_atten_take_status" required>
                                            <option value="">Select status...</option>
                                            <option value="Present">Present</option>
                                            <option value="On Leave">On Leave</option>
                                            <option value="Absent">Absent</option>
                                            <option value="Weekend">Weekend</option>
                                            <option value="Holiday">Holiday</option>
                                        </select>

                                    </div>


                                </div>


                                <!--begin::Inputs of present group-->
                                <div class="hd_take_atten_present_ip_div d-none">

                                    <!--begin::Input group-->
                                    <div class="row mb-3">

                                        <div class="col-lg-6">

                                            <label class="fs-6 fw-semibold mb-2">Select Work Type</label>
                                            <select class="form-select" name="hd_atten_take_work_type" id="hd_atten_take_work_type">
                                                <option value="">Select Work Type..</option>
                                                <option value="OnBoard">OnBoard</option>
                                                <option value="WFH">WFH(Work From Home)</option>
                                                <option value="OnField">OnField</option>
                                            </select>

                                        </div>

                                    </div>
                                    <!--end::Input group-->


                                    <!--begin::Input group-->
                                    <div class="row mb-3">

                                        <div class="col-lg-6">
                                            <label class="fs-6 fw-semibold mb-2">Check-in Time</label>
                                            <input type="text" class="form-control" name="hd_take_check_in_t" id="hd_take_check_in_t">
                                        </div>

                                        <div class="col-lg-6">

                                            <label class="fs-6 fw-semibold mb-2">Select Tardy</label>
                                            <select class="form-select" name="hd_atten_take_tardy" id="hd_atten_take_tardy">
                                                <option value="">Select Tardy..</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>

                                        </div>


                                    </div>
                                    <!--end::Input group-->


                                    <!--begin::Input group-->
                                    <div class="row mb-3">


                                        <div class="col-lg-4">

                                            <label class="fs-6 fw-semibold mb-2">Atten Date Check-out</label>
                                            <input type="date" class="form-control" name="hd_take_atten_date_check_out" id="hd_take_atten_date_check_out">

                                        </div>


                                        <div class="col-lg-3">

                                            <label class="fs-6 fw-semibold mb-2">Check-out Time</label>
                                            <input type="text" class="form-control" name="hd_take_check_out_t" id="hd_take_check_out_t">

                                        </div>

                                        <div class="col-lg-5">

                                            <label class="fs-6 fw-semibold mb-2">Select Early-checkout</label>
                                            <select class="form-select" name="hd_atten_take_early_checkout" id="hd_atten_take_early_checkout">
                                                <option value="">Select Early-checkout..</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>

                                        </div>

                                    </div>
                                    <!--end::Input group-->


                                    <!--begin::Input group-->
                                    <div class="row mb-3">

                                        <div class="col-lg-4">

                                            <label class="fs-6 fw-semibold mb-2">Shift Break</label>
                                            <select class="form-select" name="hd_atten_take_break_status" id="hd_atten_take_break_status">
                                                <option value="">Choose</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>

                                        </div>

                                        <div class="col-lg-4 hd-take-breaktiming d-none">

                                            <label class="fs-6 fw-semibold mb-2">Break-in Time</label>
                                            <input type="text" class="form-control" name="hd_take_break_start_time" id="hd_take_break_start_time">

                                        </div>
                                        <div class="col-lg-4 hd-take-breaktiming d-none">

                                            <label class="fs-6 fw-semibold mb-2">Break-out Time</label>
                                            <input type="text" class="form-control" name="hd_take_break_end_time" id="hd_take_break_end_time">

                                        </div>


                                    </div>
                                    <!--end::Input group-->



                                    <div class="d-flex flex-column mb-8">
                                        <label class="fs-6 fw-semibold mb-2">Remarks / Note</label>
                                        <textarea class="form-control form-control-solid" rows="3" name="hd_atten_take_attendee_remarks" id="hd_atten_take_attendee_remarks" placeholder="Enter your notes or remarks"></textarea>
                                    </div>




                                </div>
                                <!--end::Inputs of present group-->

                                <!--begin::Inputs of On Leave group-->
                                <div class="hd_take_atten_onleave_ip_div d-none">

                                    <!--begin::Input group-->
                                    <div class="row mb-3">

                                        <div class="col-lg-6">
                                            <label class="fs-6 fw-semibold mb-2">Select Leave Type</label>
                                            <select class="form-select" name="hd_atten_take_leave_type" id="hd_atten_take_leave_type">
                                                <option value="">Select type...</option>
                                                <option value="Sick leave">Sick leave</option>
                                                <option value="Casual leave">Casual leave</option>
                                                <option value="Maternity leave">Maternity leave</option>
                                                <option value="Paternity leave">Paternity leave</option>
                                                <option value="Bereavement leave">Bereavement leave</option>
                                                <option value="Compensatory leave">Compensatory leave</option>
                                                <option value="Sabbatical leave">Sabbatical leave</option>
                                                <option value="Other">Other</option>
                                            </select>
                                        </div>

                                        <div class="col-lg-6">
                                            <label class="fs-6 fw-semibold mb-2">Paid Leave</label>
                                            <select class="form-select" name="hd_atten_take_paid_leave" id="hd_atten_take_paid_leave">
                                                <option value="">Choose...</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>
                                        </div>

                                    </div>
                                    <!--end::Input group-->


                                    <div class="d-flex flex-column mb-8">
                                        <label class="fs-6 fw-semibold mb-2">Leave Remarks / Note</label>
                                        <textarea class="form-control form-control-solid" rows="3" name="hd_atten_take_leave_remarks" id="hd_atten_take_leave_remarks" placeholder="Enter your notes or remarks"></textarea>
                                    </div>



                                </div>
                                <!--end::Inputs of On Leave  group-->

                                <!--begin::Inputs of absent group-->
                                <div class="hd_take_atten_absent_ip_div d-none">

                                    <div class="d-flex flex-column mb-8">
                                        <label class="fs-6 fw-semibold mb-2">Remarks / Note</label>
                                        <textarea class="form-control form-control-solid" rows="3" name="hd_atten_take_absent_attendee_remarks" id="hd_atten_take_absent_attendee_remarks" placeholder="Enter your notes or remarks"></textarea>
                                    </div>

                                </div>
                                <!--end::Inputs of absent group-->

                                <!--begin::Inputs of weekend group-->
                                <div class="hd_take_atten_weekend_ip_div d-none">


                                    <div class="d-flex flex-column mb-8">
                                        <label class="fs-6 fw-semibold mb-2">Remarks / Note</label>
                                        <textarea class="form-control form-control-solid" rows="3" name="hd_atten_take_weekend_attendee_remarks" id="hd_atten_take_weekend_attendee_remarks" placeholder="Enter your notes or remarks"></textarea>
                                    </div>


                                </div>
                                <!--end::Inputs of weekend group-->

                                <!--begin::Inputs of Holiday group-->
                                <div class="hd_take_atten_holiday_ip_div d-none">

                                    <!--begin::Input group-->
                                    <div class="row mb-3">


                                        <div class="col-lg-6">

                                            <label class="fs-6 fw-semibold mb-2">Holiday Name</label>
                                            <input type="text" class="form-control" name="hd_take_atten_holiday_name" id="hd_take_atten_holiday_name">

                                        </div>

                                        <div class="col-lg-6">

                                            <label class="fs-6 fw-semibold mb-2">Paid Holiday?</label>
                                            <select class="form-select" name="hd_atten_take_paid_holiday" id="hd_atten_take_paid_holiday">
                                                <option value="">Choose</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>

                                        </div>


                                    </div>
                                    <!--end::Input group-->

                                    <div class="d-flex flex-column mb-8">
                                        <label class="fs-6 fw-semibold mb-2">Remarks / Note</label>
                                        <textarea class="form-control form-control-solid" rows="3" name="hd_atten_take_holiday_attendee_remarks" id="hd_atten_take_holiday_attendee_remarks" placeholder="Enter your notes or remarks"></textarea>
                                    </div>



                                </div>
                                <!--end::Inputs of Holiday group-->

                                <input type="hidden" name="hd_atten_taken_by" id="hd_atten_taken_by" value="{$full_name}">
                                <input type="hidden" name="hd_atten_of_uid" id="hd_atten_of_uid" value="">

                                <!--begin::Actions-->
                                <div class="text-center">
                                    <button type="submit" id="hd_atten_taken_modal_submit" class="btn btn-primary">Submit</button>
                                </div>
                                <!--end::Actions-->
                            </form>
                            <!--end:Form-->
                        </div>
                        <!--end::Modal body-->
                    </div>
                    <!--end::Modal content-->
                </div>
                <!--end::Modal dialog-->
            </div>
            <!--end::Modal - Attendance take modal-->


            <!--begin::Modal - Attendance edit modal-->
            <div class="modal fade" id="hd_atten_edit_modal" tabindex="-1" aria-hidden="true">
                <!--begin::Modal dialog-->
                <div class="modal-dialog modal-dialog-centered mw-700px">
                    <!--begin::Modal content-->
                    <div class="modal-content rounded">
                        <!--begin::Modal header-->
                        <div class="modal-header pb-0 border-0 justify-content-end">
                            <!--begin::Close-->
                            <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                                <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->
                                <span class="svg-icon svg-icon-1">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                        <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->
                            </div>
                            <!--end::Close-->
                        </div>
                        <!--begin::Modal header-->
                        <!--begin::Modal body-->
                        <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
                            <!--begin:Form-->
                            <form id="hd_atten_edit_form" class="form">
                                <!--begin::Heading-->
                                <div class="mb-13 text-center">
                                    <!--begin::Title-->
                                    <h1 class="mb-3">Edit Attendance</h1>
                                    <!--end::Title-->
                                </div>
                                <!--end::Heading-->


                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-8 fv-row">
                                <label class="fs-6 fw-semibold mb-2">Select Status</label>
                                        <select class="form-select" name="hd_atten_edit_status" id="hd_atten_edit_status" required>
                                            <option value="">Select status...</option>
                                            <option value="Present">Present</option>
                                            <option value="On Leave">On Leave</option>
                                            <option value="Absent">Absent</option>
                                            <option value="Weekend">Weekend</option>
                                            <option value="Holiday">Holiday</option>
                                        </select>
                                </div>
                                <!--end::Input group-->



                                <!--begin::Inputs of present group-->
                                <div class="hd_edit_atten_present_ip_div d-none">

                                    <!--begin::Input group-->
                                    <div class="row mb-3">

                                        <div class="col-lg-4">

                                            <label class="fs-6 fw-semibold mb-2">Select Work Type</label>
                                            <select class="form-select" name="hd_atten_edit_work_type" id="hd_atten_edit_work_type">
                                                <option value="">Select Work Type..</option>
                                                <option value="OnBoard">OnBoard</option>
                                                <option value="WFH">WFH(Work From Home)</option>
                                                <option value="OnField">OnField</option>
                                            </select>

                                        </div>

                                        <div class="col-lg-4">

                                            <label class="fs-6 fw-semibold mb-2">Atten Date Check-in</label>
                                            <input type="date" class="form-control" name="hd_edit_atten_date" id="hd_edit_atten_date">

                                        </div>

                                        <div class="col-lg-4">

                                            <label class="fs-6 fw-semibold mb-2">Atten Date Check-out</label>
                                            <input type="date" class="form-control" name="hd_edit_atten_date_check_out" id="hd_edit_atten_date_check_out">

                                        </div>


                                    </div>
                                    <!--end::Input group-->


                                    <!--begin::Input group-->
                                    <div class="row mb-3">

                                        <div class="col-lg-6">
                                            <label class="fs-6 fw-semibold mb-2">Check-in Time</label>
                                            <input type="text" class="form-control" name="hd_edit_check_in_t" id="hd_edit_check_in_t">
                                        </div>

                                        <div class="col-lg-6">

                                            <label class="fs-6 fw-semibold mb-2">Select Tardy</label>
                                            <select class="form-select" name="hd_atten_edit_tardy" id="hd_atten_edit_tardy">
                                                <option value="">Select Tardy..</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>

                                        </div>


                                    </div>
                                    <!--end::Input group-->


                                    <!--begin::Input group-->
                                    <div class="row mb-3">

                                        <div class="col-lg-6">

                                            <label class="fs-6 fw-semibold mb-2">Check-out Time</label>
                                            <input type="text" class="form-control" name="hd_edit_check_out_t" id="hd_edit_check_out_t">

                                        </div>

                                        <div class="col-lg-6">

                                            <label class="fs-6 fw-semibold mb-2">Select Early-checkout</label>
                                            <select class="form-select" name="hd_atten_edit_early_checkout" id="hd_atten_edit_early_checkout">
                                                <option value="">Select Early-checkout..</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>

                                        </div>

                                    </div>
                                    <!--end::Input group-->


                                    <!--begin::Input group-->
                                    <div class="row mb-3">

                                        <div class="col-lg-4">

                                            <label class="fs-6 fw-semibold mb-2">Shift Break</label>
                                            <select class="form-select" name="hd_atten_edit_break_status" id="hd_atten_edit_break_status">
                                                <option value="">Choose</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>

                                        </div>

                                        <div class="col-lg-4 hd-edit-breaktiming d-none">

                                            <label class="fs-6 fw-semibold mb-2">Break-in Time</label>
                                            <input type="text" class="form-control" name="hd_edit_break_start_time" id="hd_edit_break_start_time">

                                        </div>
                                        <div class="col-lg-4 hd-edit-breaktiming d-none">

                                            <label class="fs-6 fw-semibold mb-2">Break-out Time</label>
                                            <input type="text" class="form-control" name="hd_edit_break_end_time" id="hd_edit_break_end_time">

                                        </div>


                                    </div>
                                    <!--end::Input group-->



                                    <div class="d-flex flex-column mb-8">
                                        <label class="fs-6 fw-semibold mb-2">Remarks / Note</label>
                                        <textarea class="form-control form-control-solid" rows="3" name="hd_atten_edit_attendee_remarks" id="hd_atten_edit_attendee_remarks" placeholder="Enter your notes or remarks"></textarea>
                                    </div>




                                </div>
                                <!--end::Inputs of present group-->

                                <!--begin::Inputs of On Leave group-->
                                <div class="hd_edit_atten_onleave_ip_div d-none">

                                    <!--begin::Input group-->
                                    <div class="row mb-3">

                                        <div class="col-lg-4">
                                            <label class="fs-6 fw-semibold mb-2">Select Leave Type</label>
                                            <select class="form-select" name="hd_atten_edit_leave_type" id="hd_atten_edit_leave_type">
                                                <option value="">Select type...</option>
                                                <option value="Sick leave">Sick leave</option>
                                                <option value="Casual leave">Casual leave</option>
                                                <option value="Maternity leave">Maternity leave</option>
                                                <option value="Paternity leave">Paternity leave</option>
                                                <option value="Bereavement leave">Bereavement leave</option>
                                                <option value="Compensatory leave">Compensatory leave</option>
                                                <option value="Sabbatical leave">Sabbatical leave</option>
                                                <option value="Other">Other</option>
                                            </select>
                                        </div>

                                        <div class="col-lg-4">
                                            <label class="fs-6 fw-semibold mb-2">Paid Leave</label>
                                            <select class="form-select" name="hd_atten_edit_paid_leave" id="hd_atten_edit_paid_leave">
                                                <option value="">Choose...</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>
                                        </div>

                                        <div class="col-lg-4">

                                            <label class="fs-6 fw-semibold mb-2">Atten Date</label>
                                            <input type="date" class="form-control" name="hd_edit_leave_atten_date" id="hd_edit_leave_atten_date">

                                        </div>

                                    </div>
                                    <!--end::Input group-->


                                    <div class="d-flex flex-column mb-8">
                                        <label class="fs-6 fw-semibold mb-2">Leave Remarks / Note</label>
                                        <textarea class="form-control form-control-solid" rows="3" name="hd_atten_edit_leave_remarks" id="hd_atten_edit_leave_remarks" placeholder="Enter your notes or remarks"></textarea>
                                    </div>



                                </div>
                                <!--end::Inputs of On Leave  group-->

                                <!--begin::Inputs of absent group-->
                                <div class="hd_edit_atten_absent_ip_div d-none">


                                    <!--begin::Input group-->
                                    <div class="row mb-3">

                                        <div class="col-lg-6">

                                            <label class="fs-6 fw-semibold mb-2">Atten Date</label>
                                            <input type="date" class="form-control" name="hd_edit_absent_atten_date" id="hd_edit_absent_atten_date">

                                        </div>

                                    </div>
                                    <!--end::Input group-->



                                    <div class="d-flex flex-column mb-8">
                                        <label class="fs-6 fw-semibold mb-2">Remarks / Note</label>
                                        <textarea class="form-control form-control-solid" rows="3" name="hd_atten_edit_absent_attendee_remarks" id="hd_atten_edit_absent_attendee_remarks" placeholder="Enter your notes or remarks"></textarea>
                                    </div>

                                </div>
                                <!--end::Inputs of absent group-->

                                <!--begin::Inputs of weekend group-->
                                <div class="hd_edit_atten_weekend_ip_div d-none">

                                    <!--begin::Input group-->
                                    <div class="row mb-3">

                                        <div class="col-lg-6">

                                            <label class="fs-6 fw-semibold mb-2">Atten Date</label>
                                            <input type="date" class="form-control" name="hd_edit_weekend_atten_date" id="hd_edit_weekend_atten_date">

                                        </div>


                                    </div>
                                    <!--end::Input group-->

                                    <div class="d-flex flex-column mb-8">
                                        <label class="fs-6 fw-semibold mb-2">Remarks / Note</label>
                                        <textarea class="form-control form-control-solid" rows="3" name="hd_atten_edit_weekend_attendee_remarks" id="hd_atten_edit_weekend_attendee_remarks" placeholder="Enter your notes or remarks"></textarea>
                                    </div>


                                </div>
                                <!--end::Inputs of weekend group-->

                                <!--begin::Inputs of Holiday group-->
                                <div class="hd_edit_atten_holiday_ip_div d-none">

                                    <!--begin::Input group-->
                                    <div class="row mb-3">


                                        <div class="col-lg-4">

                                            <label class="fs-6 fw-semibold mb-2">Holiday Name</label>
                                            <input type="text" class="form-control" name="hd_edit_atten_holiday_name" id="hd_edit_atten_holiday_name">

                                        </div>

                                        <div class="col-lg-4">

                                            <label class="fs-6 fw-semibold mb-2">Paid Holiday?</label>
                                            <select class="form-select" name="hd_atten_edit_paid_holiday" id="hd_atten_edit_paid_holiday">
                                                <option value="">Choose</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>

                                        </div>


                                        <div class="col-lg-4">

                                            <label class="fs-6 fw-semibold mb-2">Atten Date</label>
                                            <input type="date" class="form-control" name="hd_edit_atten_holiday_date" id="hd_edit_atten_holiday_date">

                                        </div>


                                    </div>
                                    <!--end::Input group-->

                                    <div class="d-flex flex-column mb-8">
                                        <label class="fs-6 fw-semibold mb-2">Remarks / Note</label>
                                        <textarea class="form-control form-control-solid" rows="3" name="hd_atten_edit_holiday_attendee_remarks" id="hd_atten_edit_holiday_attendee_remarks" placeholder="Enter your notes or remarks"></textarea>
                                    </div>



                                </div>
                                <!--end::Inputs of Holiday group-->


                                <input type="hidden" name="hd_atten_edit_by" id="hd_atten_edit_by" value="{$full_name}">
                                <input type="hidden" name="hd_edit_atten_id" id="hd_edit_atten_id">

                                <!--begin::Actions-->
                                <div class="text-center">
                                    <button type="submit" id="hd_atten_edit_modal_submit" class="btn btn-primary">Submit</button>
                                </div>
                                <!--end::Actions-->
                            </form>
                            <!--end:Form-->
                        </div>
                        <!--end::Modal body-->
                    </div>
                    <!--end::Modal content-->
                </div>
                <!--end::Modal dialog-->
            </div>
            <!--end::Modal - Attendance edit modal-->



            <script>
                $(document).ready(function(){


                    //block Ui card_block_ui_checked_in
                    var checked_in_attendata_target = document.querySelector("#card_block_ui_checked_in");
                    var checked_in_attendatablockUI = new KTBlockUI(checked_in_attendata_target, {
                        message: '<div class="blockui-message"><span class="spinner-border text-primary"></span> Please Wait Fetching Data...</div>',
                    });

                    //block Ui card_block_ui_not_checked_in
                    var not_checked_in_attendata_target = document.querySelector("#card_block_ui_not_checked_in");
                    var not_checked_in_attendatablockUI = new KTBlockUI(not_checked_in_attendata_target, {
                        message: '<div class="blockui-message"><span class="spinner-border text-primary"></span> Please Wait Fetching Data...</div>',
                    });

                    //block Ui card_block_ui_absent
                    var absent_attendata_target = document.querySelector("#card_block_ui_absent");
                    var absent_attendatablockUI = new KTBlockUI(absent_attendata_target, {
                        message: '<div class="blockui-message"><span class="spinner-border text-primary"></span> Please Wait Fetching Data...</div>',
                    });

                    //block Ui card_block_ui_onleave
                    var onleave_attendata_target = document.querySelector("#card_block_ui_onleave");
                    var onleave_attendatablockUI = new KTBlockUI(onleave_attendata_target, {
                        message: '<div class="blockui-message"><span class="spinner-border text-primary"></span> Please Wait Fetching Data...</div>',
                    });



                    $(document).on('change', '#dash_atten_filter', function(){
                        var day_filter = $(this).val();
                        fetch_checked_in_present_employees('Yes', day_filter);
                        fetch_not_checked_employees('Yes', day_filter);
                        fetch_absent_employees('Yes', day_filter);
                        fetch_onleave_employees('Yes', day_filter);
                    });


                    //Fetch Not Checked-in Employees
                    function fetch_not_checked_employees(is_day_filter, day_filter) {

                        //call ajax
                        $.ajax({

                            type: "POST",
                            url: "inc/fetch-data/data-widgets/fetch-not-checked-in-employees.php",
                            data:{is_day_filter:is_day_filter,day_filter:day_filter},
                            dataType: "json",
                            beforeSend: function() {
                                not_checked_in_attendatablockUI.block();
                            },
                            success: function(data) {

                                if (data.status == "success"){

                                    not_checked_in_attendatablockUI.release();
                                    //show data
                                    $("#NotChkInEmpTable").html(data['NotChkInPreEmpTableData']);

                                }

                                if (data.status == "error") {
                                    $("#card_block_ui_not_checked_in").html('<h3 class="text-danger">'+data.message+'</h3>');
                                }

                            }

                        });

                    }
                    fetch_not_checked_employees('No');
                    //End Fetch Not Checked-in Employees


                    //Fetch Checked-in (Present) Employees
                    function fetch_checked_in_present_employees(is_day_filter, day_filter) {

                        //call ajax
                        $.ajax({

                            type: "POST",
                            url: "inc/fetch-data/data-widgets/fetch-checked-in-present-employees.php",
                            data:{is_day_filter:is_day_filter,day_filter:day_filter},
                            dataType: "json",
                            beforeSend: function() {
                                checked_in_attendatablockUI.block();
                            },
                            success: function(data) {

                                if (data.status == "success"){

                                    checked_in_attendatablockUI.release();
                                    //show data
                                    $("#ChkInPreEmpTable").html(data['ChkInPreEmpTableData']);

                                }

                                if (data.status == "error") {
                                    $("#card_block_ui_checked_in").html('<h3 class="text-danger">'+data.message+'</h3>');
                                }

                            }

                        });

                    }
                    fetch_checked_in_present_employees('No');
                    //End Fetch Checked-in (Present) Employees


                    //Fetch Absent Employees
                    function fetch_absent_employees(is_day_filter, day_filter) {

                        //call ajax
                        $.ajax({

                            type: "POST",
                            url: "inc/fetch-data/data-widgets/fetch-absent-employees.php",
                            data:{is_day_filter:is_day_filter,day_filter:day_filter},
                            dataType: "json",
                            beforeSend: function() {
                                absent_attendatablockUI.block();
                            },
                            success: function(data) {

                                if (data.status == "success"){

                                    absent_attendatablockUI.release();
                                    //show data
                                    $("#AbsenstEmpTable").html(data['AbsentEmpTableData']);

                                }

                                if (data.status == "error") {
                                    $("#card_block_ui_absent").html('<h3 class="text-danger">'+data.message+'</h3>');
                                }

                            }

                        });

                    }
                    fetch_absent_employees('No');
                    //End Fetch Absent Employees


                    //Fetch On Leave Employees
                    function fetch_onleave_employees(is_day_filter, day_filter) {

                        //call ajax
                        $.ajax({

                            type: "POST",
                            url: "inc/fetch-data/data-widgets/fetch-onleave-employees.php",
                            data:{is_day_filter:is_day_filter,day_filter:day_filter},
                            dataType: "json",
                            beforeSend: function() {
                                onleave_attendatablockUI.block();
                            },
                            success: function(data) {

                                if (data.status == "success"){

                                    onleave_attendatablockUI.release();
                                    //show data
                                    $("#OnLeaveEmpTable").html(data['OnLeaveEmpTableData']);

                                }

                                if (data.status == "error") {
                                    $("#card_block_ui_onleave").html('<h3 class="text-danger">'+data.message+'</h3>');
                                }

                            }

                        });

                    }
                    fetch_onleave_employees('No');
                    //End Fetch On Leave Employees


                    //get single attendance details modal
                    function fetch_single_attendance_details(AttendanceId, UserId){
                        var attendance_id = AttendanceId;
                        var user_id       = UserId;
                        //call ajax
                        $.ajax({

                            method: 'POST',
                            data: {attendance_id:attendance_id,user_id:user_id},
                            url: 'inc/fetch-data/modals/single-attendance-details.php',
                            dataType: 'json',
                            success: function(response){
                                $("#sigle_attendance_modal_details_output").empty();
                                $("#sigle_attendance_modal_details").modal('hide');

                                if ($("#sigle_attendance_modal_details_output").html() != response) {

                                    $("#sigle_attendance_modal_details_output").html(response);
                                    $("#sigle_attendance_modal_details").modal('show');

                                }


                            }

                        });
                    }


                    //call attendance single details modal
                    $(document).on('click', '.view-atten-details', function(){
                        var attendance_id = $(this).attr("data-attenid");
                        var user_id = $(this).attr("data-userid");
                        fetch_single_attendance_details(attendance_id, user_id);
                    });



                    //take attendance functions call

                        //on take attendance button click show modal
                        $(document).on('click', '.takeattenbtn', function(){

                            $("#hd_atten_take_modal").modal('hide');
                            $("#hd_atten_take_form")[0].reset();

                            var hd_uid = $(this).attr("data-uid");
                            var hd_ufname = $(this).attr("data-fname");
                            $('#hd_atten_of_uid').val(hd_uid);
                            $('#hd_take_atten_emp_name').val(hd_ufname);
                            $("#hd_atten_take_modal").modal('show');

                        });
                        //end on take attendance button click show modal


                        //on attendance status selection
                        $(document).on('change', '#hd_atten_take_status', function(){

                            if (this.value == 'Present') {

                                //remove hide class from present
                                $(".hd_take_atten_present_ip_div").removeClass("d-none");
                                //set prop of present required
                                $("#hd_atten_take_work_type").prop('required',true);
                                $("#hd_take_atten_date_check_out").prop('required',true);
                                $("#hd_take_check_in_t").prop('required',true);
                                $("#hd_atten_take_tardy").prop('required',true);
                                $("#hd_take_check_out_t").prop('required',true);
                                $("#hd_atten_take_early_checkout").prop('required',true);
                                $("#hd_atten_take_break_status").prop('required',true);


                                //add hide class on on leave
                                $(".hd_take_atten_onleave_ip_div").addClass("d-none");
                                //set prop of on leave false
                                $("#hd_atten_take_leave_type").prop('required',false);
                                $("#hd_atten_take_paid_leave").prop('required',false);

                                //add hide class on absent
                                $(".hd_take_atten_absent_ip_div").addClass("d-none");
                                //set prop of on absent false

                                //add hide class on weekend
                                $(".hd_take_atten_weekend_ip_div").addClass("d-none");
                                //set prop of on weekend false

                                //add hide class on holiday
                                $(".hd_take_atten_holiday_ip_div").addClass("d-none");
                                //set prop of on holiday false
                                $("#hd_take_atten_holiday_name").prop('required',false);
                                $("#hd_atten_take_paid_holiday").prop('required',false);

                            }

                            if (this.value == 'On Leave') {


                                //remove hide class on on leave
                                $(".hd_take_atten_onleave_ip_div").removeClass("d-none");
                                //set prop of on leave true
                                $("#hd_atten_take_leave_type").prop('required',true);
                                $("#hd_atten_take_paid_leave").prop('required',true);

                                //add hide class from present
                                $(".hd_take_atten_present_ip_div").addClass("d-none");
                                //set prop of present false
                                $("#hd_atten_take_work_type").prop('required',false);
                                $("#hd_take_atten_date_check_out").prop('required',false);
                                $("#hd_take_check_in_t").prop('required',false);
                                $("#hd_atten_take_tardy").prop('required',false);
                                $("#hd_take_check_out_t").prop('required',false);
                                $("#hd_atten_take_early_checkout").prop('required',false);
                                $("#hd_atten_take_break_status").prop('required',false);

                                //add hide class on absent
                                $(".hd_take_atten_absent_ip_div").addClass("d-none");
                                //set prop of on absent false

                                //add hide class on weekend
                                $(".hd_take_atten_weekend_ip_div").addClass("d-none");
                                //set prop of on weekend false

                                //add hide class on holiday
                                $(".hd_take_atten_holiday_ip_div").addClass("d-none");
                                //set prop of on holiday false
                                $("#hd_take_atten_holiday_name").prop('required',false);
                                $("#hd_atten_take_paid_holiday").prop('required',false);

                                //remove extra breaktimes
                                $(".hd-take-breaktiming").addClass("d-none");
                                $("#hd_take_break_start_time").prop('required',false);
                                $("#hd_take_break_end_time").prop('required',false);
                                $("#hd_take_break_start_time").val('');
                                $("#hd_take_break_end_time").val('');

                            }

                            if (this.value == 'Absent') {


                                //remove hide class on absent
                                $(".hd_take_atten_absent_ip_div").removeClass("d-none");
                                //set prop of on absent true

                                //add hide class from present
                                $(".hd_take_atten_present_ip_div").addClass("d-none");
                                //set prop of present false
                                $("#hd_atten_take_work_type").prop('required',false);
                                $("#hd_take_atten_date_check_out").prop('required',false);
                                $("#hd_take_check_in_t").prop('required',false);
                                $("#hd_atten_take_tardy").prop('required',false);
                                $("#hd_take_check_out_t").prop('required',false);
                                $("#hd_atten_take_early_checkout").prop('required',false);
                                $("#hd_atten_take_break_status").prop('required',false);

                                //add hide class on on leave
                                $(".hd_take_atten_onleave_ip_div").addClass("d-none");
                                //set prop of on leave false
                                $("#hd_atten_take_leave_type").prop('required',false);
                                $("#hd_atten_take_paid_leave").prop('required',false);


                                //add hide class on weekend
                                $(".hd_take_atten_weekend_ip_div").addClass("d-none");
                                //set prop of on weekend false

                                //add hide class on holiday
                                $(".hd_take_atten_holiday_ip_div").addClass("d-none");
                                //set prop of on holiday false
                                $("#hd_take_atten_holiday_name").prop('required',false);
                                $("#hd_atten_take_paid_holiday").prop('required',false);

                                //remove extra breaktimes
                                $(".hd-take-breaktiming").addClass("d-none");
                                $("#hd_take_break_start_time").prop('required',false);
                                $("#hd_take_break_end_time").prop('required',false);
                                $("#hd_take_break_start_time").val('');
                                $("#hd_take_break_end_time").val('');


                            }

                            if (this.value == 'Weekend') {

                                //remove hide class on weekend
                                $(".hd_take_atten_weekend_ip_div").removeClass("d-none");
                                //set prop of on weekend true

                                //add hide class from present
                                $(".hd_take_atten_present_ip_div").addClass("d-none");
                                //set prop of present false
                                $("#hd_atten_take_work_type").prop('required',false);
                                $("#hd_take_atten_date_check_out").prop('required',false);
                                $("#hd_take_check_in_t").prop('required',false);
                                $("#hd_atten_take_tardy").prop('required',false);
                                $("#hd_take_check_out_t").prop('required',false);
                                $("#hd_atten_take_early_checkout").prop('required',false);
                                $("#hd_atten_take_break_status").prop('required',false);

                                //add hide class on on leave
                                $(".hd_take_atten_onleave_ip_div").addClass("d-none");
                                //set prop of on leave false
                                $("#hd_atten_take_leave_type").prop('required',false);
                                $("#hd_atten_take_paid_leave").prop('required',false);

                                //add hide class on absent
                                $(".hd_take_atten_absent_ip_div").addClass("d-none");
                                //set prop of on absent false

                                //add hide class on holiday
                                $(".hd_take_atten_holiday_ip_div").addClass("d-none");
                                //set prop of on holiday false
                                $("#hd_take_atten_holiday_name").prop('required',false);
                                $("#hd_atten_take_paid_holiday").prop('required',false);

                                //remove extra breaktimes
                                $(".hd-take-breaktiming").addClass("d-none");
                                $("#hd_take_break_start_time").prop('required',false);
                                $("#hd_take_break_end_time").prop('required',false);
                                $("#hd_take_break_start_time").val('');
                                $("#hd_take_break_end_time").val('');

                            }

                            if (this.value == 'Holiday') {


                                //remove hide class on holiday
                                $(".hd_take_atten_holiday_ip_div").removeClass("d-none");
                                //set prop of on holiday true
                                $("#hd_take_atten_holiday_name").prop('required',true);
                                $("#hd_atten_take_paid_holiday").prop('required',true);

                                //add hide class from present
                                $(".hd_take_atten_present_ip_div").addClass("d-none");
                                //set prop of present false
                                $("#hd_atten_take_work_type").prop('required',false);
                                $("#hd_take_atten_date_check_out").prop('required',false);
                                $("#hd_take_check_in_t").prop('required',false);
                                $("#hd_atten_take_tardy").prop('required',false);
                                $("#hd_take_check_out_t").prop('required',false);
                                $("#hd_atten_take_early_checkout").prop('required',false);
                                $("#hd_atten_take_break_status").prop('required',false);

                                //add hide class on on leave
                                $(".hd_take_atten_onleave_ip_div").addClass("d-none");
                                //set prop of on leave false
                                $("#hd_atten_take_leave_type").prop('required',false);
                                $("#hd_atten_take_paid_leave").prop('required',false);

                                //add hide class on absent
                                $(".hd_take_atten_absent_ip_div").addClass("d-none");
                                //set prop of on absent false

                                //add hide class on weekend
                                $(".hd_take_atten_weekend_ip_div").addClass("d-none");
                                //set prop of on weekend false

                                //remove extra breaktimes
                                $(".hd-take-breaktiming").addClass("d-none");
                                $("#hd_take_break_start_time").prop('required',false);
                                $("#hd_take_break_end_time").prop('required',false);
                                $("#hd_take_break_start_time").val('');
                                $("#hd_take_break_end_time").val('');


                            }

                        });
                        //end on attendance status selection


                        //change prop typer on break timing
                        $(document).on('change', '#hd_atten_take_break_status', function(){

                            if (this.value == 'Yes') {

                                $(".hd-take-breaktiming").removeClass("d-none");
                                $("#hd_take_break_start_time").prop('required',true);
                                $("#hd_take_break_end_time").prop('required',true);

                            }

                            if (this.value == 'No') {

                                $(".hd-take-breaktiming").addClass("d-none");
                                $("#hd_take_break_start_time").prop('required',false);
                                $("#hd_take_break_end_time").prop('required',false);
                                $("#hd_take_break_start_time").val('');
                                $("#hd_take_break_end_time").val('');
                            }

                        });
                        //end change prop typer on break timing


                        // Mask inputs on time input
                        Inputmask({
                            "mask" : "99:99:99"
                        }).mask("#hd_take_check_in_t");

                        Inputmask({
                            "mask" : "99:99:99"
                        }).mask("#hd_take_break_start_time");

                        Inputmask({
                            "mask" : "99:99:99"
                        }).mask("#hd_take_break_end_time");

                        Inputmask({
                            "mask" : "99:99:99"
                        }).mask("#hd_take_check_out_t");
                        // End mask inputs on time inputs


                        //submit the form
                        $(document).on("submit", "#hd_atten_take_form", function (event) {

                            event.preventDefault();
                            event.stopImmediatePropagation();
                            var form = jQuery(this);
                            //ajax call
                            jQuery.ajax({

                                url: 'inc/actions/forms/process-hd-atten-take-form.php',
                                data: form.serialize(),
                                type: 'POST',
                                dataType: 'JSON',
                                beforeSend: function() {

                                    $('#hd_atten_taken_modal_submit').attr('disabled', 'disabled');
                                    swal.fire({
                                        title: 'Please wait creating attendance data',
                                        allowEscapeKey: false,
                                        allowOutsideClick: false,
                                        showConfirmButton: false,
                                        didOpen: () => {
                                            Swal.showLoading();
                                        }
                                    });

                                },
                                success:function(data){

                                    swal.fire(data.status, data.message, data.status);
                                    $('#hd_atten_taken_modal_submit').attr('disabled', false);

                                    if (data.status == "success") {
                                        swal.fire({
                                            title: "Attendence data created successfully",
                                            text: data.message,
                                            icon: 'info',
                                            allowEscapeKey: false,
                                            allowOutsideClick: false
                                        }).then(function() {
                                            $("#hd_atten_take_form")[0].reset()
                                            $('#hd_atten_take_modal').modal('hide');
                                            fetch_not_checked_employees('No');
                                            fetch_checked_in_present_employees('No');
                                            fetch_absent_employees('No');
                                            fetch_onleave_employees('No');
                                        });
                                    }

                                }

                            }); //end ajax call

                            return false;

                        });
                        //end submit the form


                    //end take attendance functions call



                    //aprove attendance functions

                        //call attendance approval modal
                        $(document).on('click', '.hd-approve-atten', function(){

                            $("#hd_atten_approval_form")[0].reset();
                            $('#hd_atten_approval_modal').modal('hide');

                            var attendance_id = $(this).attr("data-attenid");
                            $('#hd_app_atten_id').val(attendance_id);

                            $('#hd_atten_approval_modal').modal('show');


                        });
                        // end call attendance approval form

                        //hide some props on approval modal
                        $(document).on('change', '#hd_atten_approve_status', function(){

                            if (this.value == 'Approved') {
                                $(".hd_attendee_decline_remarks_div").addClass("d-none");
                                $("#hd_decline_remarks").prop('required',false);
                            }

                            if (this.value == 'Decline') {
                                $(".hd_attendee_decline_remarks_div").removeClass("d-none");
                                $("#hd_decline_remarks").prop('required',true);
                            }

                        });
                        //end hide some props on approval modal

                        //Process approval Form
                        $(document).on("submit", "#hd_atten_approval_form", function (event) {

                            event.preventDefault();
                            event.stopImmediatePropagation();
                            var form = jQuery(this);
                            //ajax call
                            jQuery.ajax({
                                url: 'inc/actions/forms/process-hd-atten-approval-form.php',
                                data: form.serialize(),
                                type: 'POST',
                                dataType: 'JSON',
                                beforeSend: function() {
                                    $('#hd_atten_approve_modal_submit').attr('disabled', 'disabled');
                                    swal.fire({
                                        title: 'Please wait updating attendance data',
                                        allowEscapeKey: false,
                                        allowOutsideClick: false,
                                        showConfirmButton: false,
                                        didOpen: () => {
                                            Swal.showLoading();
                                        }
                                    });
                                },
                                success:function(data){
                                    swal.fire(data.status, data.message, data.status);
                                    $('#hd_atten_approve_modal_submit').attr('disabled', false);

                                    if (data.status == "success") {
                                        swal.fire({
                                            title: "Attendence approval status updated successfully",
                                            text: data.message,
                                            icon: 'info',
                                            allowEscapeKey: false,
                                            allowOutsideClick: false
                                        }).then(function() {
                                            $("#hd_atten_approval_form")[0].reset()
                                            fetch_not_checked_employees('No');
                                            fetch_checked_in_present_employees('No');
                                            fetch_absent_employees('No');
                                            fetch_onleave_employees('No');
                                            $('#hd_atten_approval_modal').modal('hide');
                                        });
                                    }


                                }
                            }); //end ajax call

                            return false;

                        });
                        //End process approval Form


                    //end approve attendance functions


                    //edit attendance functions

                    //call attendance edit modal
                    $(document).on('click', '.hd-edit-atten', function(event){

                        event.preventDefault();
                        event.stopImmediatePropagation();

                        var attendance_id = $(this).attr("data-attenid");
                        $('#hd_edit_atten_id').val(attendance_id);
                        $("#hd_atten_edit_form")[0].reset()

                        //call ajax
                        $.ajax({

                            method: 'POST',
                            data: {attendance_id:attendance_id},
                            url: 'inc/fetch-data/modals/fetch-attendance-details-for-edit.php',
                            dataType: 'json',
                            success: function(response){

                                var atten_status = response.atten_edit_atten_status;

                                if (atten_status == 'Present') {

                                    $("#hd_atten_edit_status option[value='Present']").prop('selected', true);

                                    $(".hd_edit_atten_present_ip_div").removeClass("d-none");

                                    //hide other
                                    $(".hd_edit_atten_onleave_ip_div").addClass("d-none");
                                    $(".hd_edit_atten_absent_ip_div").addClass("d-none");
                                    $(".hd_edit_atten_weekend_ip_div").addClass("d-none");
                                    $(".hd_edit_atten_holiday_ip_div").addClass("d-none");

                                    if (response.edit_break_status == "Yes") {

                                        $("#hd_atten_edit_break_status option[value='Yes']").prop('selected', true);
                                        $(".hd-edit-breaktiming").removeClass("d-none");
                                        $("#hd_edit_break_start_time").prop('required',true);
                                        $("#hd_edit_break_end_time").prop('required',true);
                                    }

                                    if (response.edit_break_status == "No") {

                                        $("#hd_atten_edit_break_status option[value='No']").prop('selected', true);
                                        $(".hd-edit-breaktiming").addClass("d-none");
                                        $("#hd_edit_break_start_time").prop('required',false);
                                        $("#hd_edit_break_end_time").prop('required',false);
                                        $("#hd_edit_break_start_time").val('');
                                        $("#hd_edit_break_end_time").val('');
                                    }

                                    $('#hd_atten_edit_work_type').html(response.atten_edit_work_type);
                                    $('#hd_edit_atten_date').val(response.edit_atten_date);
                                    $('#hd_edit_atten_date_check_out').val(response.edit_atten_date_check_out);
                                    $('#hd_edit_check_in_t').val(response.edit_check_in_t);
                                    $('#hd_edit_break_start_time').val(response.edit_break_start_time);
                                    $('#hd_edit_break_end_time').val(response.edit_break_end_time);
                                    $('#hd_edit_check_out_t').val(response.edit_check_out_t);
                                    $('#hd_atten_edit_tardy').html(response.atten_edit_tardy);
                                    $('#hd_atten_edit_early_checkout').html(response.atten_edit_early_checkout);
                                    $('#hd_atten_edit_attendee_remarks').val(response.atten_edit_attendee_remarks);

                                    $('#hd_atten_edit_modal').modal('show');


                                }


                                if (atten_status == 'On Leave') {

                                    $("#hd_atten_edit_status option[value='On Leave']").prop('selected', true);

                                    $(".hd_edit_atten_onleave_ip_div").removeClass("d-none");

                                    //hide other
                                    $(".hd_edit_atten_present_ip_div").addClass("d-none");
                                    $(".hd_edit_atten_absent_ip_div").addClass("d-none");
                                    $(".hd_edit_atten_weekend_ip_div").addClass("d-none");
                                    $(".hd_edit_atten_holiday_ip_div").addClass("d-none");

                                    $('#hd_atten_edit_leave_type').html(response.atten_edit_leave_type);
                                    $('#hd_atten_edit_paid_leave').html(response.atten_edit_paid_leave);
                                    $('#hd_edit_leave_atten_date').val(response.edit_atten_date);
                                    $('#hd_atten_edit_leave_remarks').val(response.atten_edit_leave_remarks);

                                    $('#hd_atten_edit_modal').modal('show');

                                }

                                if (atten_status == 'Absent') {

                                    $("#hd_atten_edit_status option[value='Absent']").prop('selected', true);

                                    $(".hd_edit_atten_absent_ip_div").removeClass("d-none");

                                    //hide other
                                    $(".hd_edit_atten_present_ip_div").addClass("d-none");
                                    $(".hd_edit_atten_onleave_ip_div").addClass("d-none");
                                    $(".hd_edit_atten_weekend_ip_div").addClass("d-none");
                                    $(".hd_edit_atten_holiday_ip_div").addClass("d-none");

                                    $('#hd_edit_absent_atten_date').val(response.edit_atten_date);
                                    $('#hd_atten_edit_absent_attendee_remarks').val(response.atten_edit_absent_attendee_remarks);

                                    $('#hd_atten_edit_modal').modal('show');

                                }

                                if (atten_status == 'Weekend') {

                                    $("#hd_atten_edit_status option[value='Weekend']").prop('selected', true);

                                    $(".hd_edit_atten_weekend_ip_div").removeClass("d-none");

                                    //hide other
                                    $(".hd_edit_atten_present_ip_div").addClass("d-none");
                                    $(".hd_edit_atten_onleave_ip_div").addClass("d-none");
                                    $(".hd_edit_atten_absent_ip_div").addClass("d-none");
                                    $(".hd_edit_atten_holiday_ip_div").addClass("d-none");

                                    $('#hd_edit_weekend_atten_date').val(response.edit_atten_date);
                                    $('#hd_atten_edit_weekend_attendee_remarks').val(response.atten_edit_weekend_attendee_remarks);

                                    $('#hd_atten_edit_modal').modal('show');

                                }

                                if (atten_status == 'Holiday') {

                                    $("#hd_atten_edit_status option[value='Holiday']").prop('selected', true);

                                    $(".hd_edit_atten_holiday_ip_div").removeClass("d-none");


                                    //hide other
                                    $(".hd_edit_atten_present_ip_div").addClass("d-none");
                                    $(".hd_edit_atten_onleave_ip_div").addClass("d-none");
                                    $(".hd_edit_atten_absent_ip_div").addClass("d-none");
                                    $(".hd_edit_atten_weekend_ip_div").addClass("d-none");


                                    $('#hd_edit_atten_holiday_name').val(response.edit_atten_holiday_name);
                                    $('#hd_atten_edit_paid_holiday').html(response.atten_edit_paid_holiday);
                                    $('#hd_edit_atten_holiday_date').val(response.edit_atten_date);
                                    $('#hd_atten_edit_holiday_attendee_remarks').val(response.atten_edit_holiday_attendee_remarks);

                                    $('#hd_atten_edit_modal').modal('show');

                                }

                            }

                        });

                        return false;

                    });
                    //end call attendance edit modal

                    // Mask inputs on time input
                    Inputmask({
                        "mask" : "99:99:99"
                    }).mask("#hd_edit_check_in_t");

                    Inputmask({
                        "mask" : "99:99:99"
                    }).mask("#hd_edit_break_start_time");

                    Inputmask({
                        "mask" : "99:99:99"
                    }).mask("#hd_edit_break_end_time");

                    Inputmask({
                        "mask" : "99:99:99"
                    }).mask("#hd_edit_check_out_t");
                    // End mask inputs on time inputs


                    //change prop on edit attendance model
                    $(document).on('change', '#hd_atten_edit_status', function(){

                        if (this.value == 'Present') {

                            $(".hd_edit_atten_present_ip_div").removeClass("d-none");
                            //add required props
                            $("#hd_edit_atten_date").prop('required',true);

                            //hide other inputs groups
                            $(".hd_edit_atten_onleave_ip_div").addClass("d-none");
                            $(".hd_edit_atten_absent_ip_div").addClass("d-none");
                            $(".hd_edit_atten_weekend_ip_div").addClass("d-none");
                            $(".hd_edit_atten_holiday_ip_div").addClass("d-none");

                            //remove other inputs required props
                            //leave type
                            $("#hd_atten_edit_leave_type").prop('required',false);
                            $("#hd_atten_edit_paid_leave").prop('required',false);
                            $("#hd_edit_leave_atten_date").prop('required',false);
                            $("#hd_atten_edit_leave_remarks").prop('required',false);

                            //absent type
                            $("#hd_edit_absent_atten_date").prop('required',false);

                            //weekend type
                            $("#hd_edit_weekend_atten_date").prop('required',false);

                            //holiday type
                            $("#hd_edit_atten_holiday_name").prop('required',false);
                            $("#hd_atten_edit_paid_holiday").prop('required',false);
                            $("#hd_edit_atten_holiday_date").prop('required',false);

                        }

                        if (this.value == 'On Leave') {

                            $(".hd_edit_atten_onleave_ip_div").removeClass("d-none");
                            //add required props
                            $("#hd_atten_edit_leave_type").prop('required',true);
                            $("#hd_atten_edit_paid_leave").prop('required',true);
                            $("#hd_edit_leave_atten_date").prop('required',true);
                            $("#hd_atten_edit_leave_remarks").prop('required',true);

                            //hide other inputs groups
                            $(".hd_edit_atten_present_ip_div").addClass("d-none");
                            $(".hd_edit_atten_absent_ip_div").addClass("d-none");
                            $(".hd_edit_atten_weekend_ip_div").addClass("d-none");
                            $(".hd_edit_atten_holiday_ip_div").addClass("d-none");

                            //remove other inputs required props
                            //present type
                            $(".hd-edit-breaktiming").addClass("d-none");
                            $("#hd_edit_break_start_time").prop('required',false);
                            $("#hd_edit_break_end_time").prop('required',false);
                            $("#hd_edit_atten_date").prop('required',false);

                            //absent type
                            $("#hd_edit_absent_atten_date").prop('required',false);

                            //weekend type
                            $("#hd_edit_weekend_atten_date").prop('required',false);

                            //holiday type
                            $("#hd_edit_atten_holiday_name").prop('required',false);
                            $("#hd_atten_edit_paid_holiday").prop('required',false);
                            $("#hd_edit_atten_holiday_date").prop('required',false);


                        }

                        if (this.value == 'Absent') {

                            $(".hd_edit_atten_absent_ip_div").removeClass("d-none");
                            //add required props
                            $("#hd_edit_absent_atten_date").prop('required',true);

                            //hide other inputs groups
                            $(".hd_edit_atten_present_ip_div").addClass("d-none");
                            $(".hd_edit_atten_onleave_ip_div").addClass("d-none");
                            $(".hd_edit_atten_weekend_ip_div").addClass("d-none");
                            $(".hd_edit_atten_holiday_ip_div").addClass("d-none");


                            //remove required props
                            //present type
                            $(".hd-edit-breaktiming").addClass("d-none");
                            $("#hd_edit_break_start_time").prop('required',false);
                            $("#hd_edit_break_end_time").prop('required',false);
                            $("#hd_edit_atten_date").prop('required',false);

                            //leave type
                            $("#hd_atten_edit_leave_type").prop('required',false);
                            $("#hd_atten_edit_paid_leave").prop('required',false);
                            $("#hd_edit_leave_atten_date").prop('required',false);
                            $("#hd_atten_edit_leave_remarks").prop('required',false);

                            //weekend type
                            $("#hd_edit_weekend_atten_date").prop('required',false);

                            //holiday type
                            $("#hd_edit_atten_holiday_name").prop('required',false);
                            $("#hd_atten_edit_paid_holiday").prop('required',false);
                            $("#hd_edit_atten_holiday_date").prop('required',false);

                        }


                        if (this.value == 'Weekend') {

                            $(".hd_edit_atten_weekend_ip_div").removeClass("d-none");
                            //add required props
                            $("#hd_edit_weekend_atten_date").prop('required',true);

                            //hide other required inputs groups
                            $(".hd_edit_atten_present_ip_div").addClass("d-none");
                            $(".hd_edit_atten_onleave_ip_div").addClass("d-none");
                            $(".hd_edit_atten_absent_ip_div").addClass("d-none");
                            $(".hd_edit_atten_holiday_ip_div").addClass("d-none");


                            //remove other required props
                            //present type
                            $(".hd-edit-breaktiming").addClass("d-none");
                            $("#hd_edit_break_start_time").prop('required',false);
                            $("#hd_edit_break_end_time").prop('required',false);
                            $("#hd_edit_atten_date").prop('required',false);

                            //leave type
                            $("#hd_atten_edit_leave_type").prop('required',false);
                            $("#hd_atten_edit_paid_leave").prop('required',false);
                            $("#hd_edit_leave_atten_date").prop('required',false);
                            $("#hd_atten_edit_leave_remarks").prop('required',false);

                            //absent type
                            $("#hd_edit_absent_atten_date").prop('required',false);

                            //holiday type
                            $("#hd_edit_atten_holiday_name").prop('required',false);
                            $("#hd_atten_edit_paid_holiday").prop('required',false);
                            $("#hd_edit_atten_holiday_date").prop('required',false);

                        }


                        if (this.value == 'Holiday') {


                            $(".hd_edit_atten_holiday_ip_div").removeClass("d-none");
                            //add required props
                            $("#hd_edit_atten_holiday_name").prop('required',true);
                            $("#hd_atten_edit_paid_holiday").prop('required',true);
                            $("#hd_edit_atten_holiday_date").prop('required',true);

                            //hide other inputs groups
                            $(".hd_edit_atten_present_ip_div").addClass("d-none");
                            $(".hd_edit_atten_onleave_ip_div").addClass("d-none");
                            $(".hd_edit_atten_absent_ip_div").addClass("d-none");
                            $(".hd_edit_atten_weekend_ip_div").addClass("d-none");

                            //remove other required props
                            //present type
                            $(".hd-edit-breaktiming").addClass("d-none");
                            $("#hd_edit_break_start_time").prop('required',false);
                            $("#hd_edit_break_end_time").prop('required',false);
                            $("#hd_edit_atten_date").prop('required',false);

                            //leave type
                            $("#hd_atten_edit_leave_type").prop('required',false);
                            $("#hd_atten_edit_paid_leave").prop('required',false);
                            $("#hd_edit_leave_atten_date").prop('required',false);
                            $("#hd_atten_edit_leave_remarks").prop('required',false);

                            //absent type
                            $("#hd_edit_absent_atten_date").prop('required',false);

                            //weekend type
                            $("#hd_edit_weekend_atten_date").prop('required',false);

                        }

                    });
                    //end change prop on edit attendance model


                    //change prop typer on break timing
                    $(document).on('change', '#hd_atten_edit_break_status', function(){

                        if (this.value == 'Yes') {

                            $(".hd-edit-breaktiming").removeClass("d-none");
                            $("#hd_edit_break_start_time").prop('required',true);
                            $("#hd_edit_break_end_time").prop('required',true);

                        }

                        if (this.value == 'No') {

                            $(".hd-edit-breaktiming").addClass("d-none");
                            $("#hd_edit_break_start_time").prop('required',false);
                            $("#hd_edit_break_end_time").prop('required',false);
                            $("#hd_edit_break_start_time").val('');
                            $("#hd_edit_break_end_time").val('');
                        }

                    });
                    //end change prop typer on break timing


                    //Process attendence edit Form
                    $(document).on("submit", "#hd_atten_edit_form", function (event) {

                        event.preventDefault();
                        event.stopImmediatePropagation();
                        var form = jQuery(this);

                        //ajax call
                        jQuery.ajax({
                            url: 'inc/actions/forms/process-hd-edit-atten-form.php',
                            data: form.serialize(),
                            type: 'POST',
                            dataType: 'JSON',
                            beforeSend: function() {
                                $('#hd_atten_edit_modal_submit').attr('disabled', 'disabled');
                                swal.fire({
                                    title: 'Please wait updating attendance data',
                                    allowEscapeKey: false,
                                    allowOutsideClick: false,
                                    showConfirmButton: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    }
                                });
                            },
                            success:function(data){
                                swal.fire(data.status, data.message, data.status);
                                $('#hd_atten_edit_modal_submit').attr('disabled', false);

                                if (data.status == "success") {
                                    swal.fire({
                                        title: "Attendence data updated successfully",
                                        text: data.message,
                                        icon: 'info',
                                        allowEscapeKey: false,
                                        allowOutsideClick: false
                                    }).then(function() {

                                        $("#hd_atten_edit_form")[0].reset()
                                        fetch_not_checked_employees('No');
                                        fetch_checked_in_present_employees('No');
                                        fetch_absent_employees('No');
                                        fetch_onleave_employees('No');
                                        $('#hd_atten_edit_modal').modal('hide');

                                    });
                                }


                            }
                        }); //end ajax call

                        return false;

                    });
                    //End Process attendence edit Form



                    //end edit attendance functions






                });
            </script>




        HTML;

    }


}

echo json_encode($output);


?>

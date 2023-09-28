<?php
//my-profile-page.php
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
                            <h1 class="d-flex align-items-center text-dark fw-bold my-1 fs-3">My Profile</h1>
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




    $user_name       = $_SESSION['UserName'];

    $full_name          = get_emp_data($conn, $_SESSION['UseriD'], 'full_name');
    $gender             = get_emp_data($conn, $_SESSION['UseriD'], 'gender');
    $company_name       = get_emp_data($conn, $_SESSION['UseriD'], 'company_name');
    $department         = get_emp_data($conn, $_SESSION['UseriD'], 'department_name');
    $department_head    = get_emp_data($conn, $_SESSION['UseriD'], 'department_head');
    $designation        = get_emp_data($conn, $_SESSION['UseriD'], 'designation');
    $joining_date       = date("F j, Y", strtotime(get_emp_data($conn, $_SESSION['UseriD'], 'joining_date')));
    $work_shift         = get_emp_data($conn, $_SESSION['UseriD'], 'work_shift');
    $shift_start_time   = date("g:i a", strtotime(get_emp_data($conn, $_SESSION['UseriD'], 'shift_start_time')));
    $shift_end_time     = date("g:i a", strtotime(get_emp_data($conn, $_SESSION['UseriD'], 'shift_end_time')));
    $home_address       = get_emp_data($conn, $_SESSION['UseriD'], 'home_address');
    $phn_number         = get_emp_data($conn, $_SESSION['UseriD'], 'phn_number');
    $email_address      = get_emp_data($conn, $_SESSION['UseriD'], 'email_address');
    $cnic_number        = get_emp_data($conn, $_SESSION['UseriD'], 'cnic_number');
    $employment_status  = get_emp_data($conn, $_SESSION['UseriD'], 'employment_status');

    $employment_type  = get_emp_data($conn, $_SESSION['UseriD'], 'employment_type');
    $job_description  = get_emp_data($conn, $_SESSION['UseriD'], 'job_description');



    $basic_salary           = formatcurrency(get_emp_data($conn, $_SESSION['UseriD'], 'basic_salary'), "PKR");
    $house_rent_allowance   = formatcurrency(get_emp_data($conn, $_SESSION['UseriD'], 'house_rent_allowance'), "PKR");
    $special_allowance      = formatcurrency(get_emp_data($conn, $_SESSION['UseriD'], 'special_allowance'), "PKR");
    $conveyance_allowance   = formatcurrency(get_emp_data($conn, $_SESSION['UseriD'], 'conveyance_allowance'), "PKR");
    $educational_allowance  = formatcurrency(get_emp_data($conn, $_SESSION['UseriD'], 'educational_allowance'), "PKR");
    $medical_allowance      = formatcurrency(get_emp_data($conn, $_SESSION['UseriD'], 'medical_allowance'), "PKR");
    $food_allowance         = formatcurrency(get_emp_data($conn, $_SESSION['UseriD'], 'food_allowance'), "PKR");
    $gross_salary           = formatcurrency(get_emp_data($conn, $_SESSION['UseriD'], 'gross_salary'), "PKR");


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

    $output = <<<HTML

        <!--begin::Toolbar-->
        <div class="toolbar" id="kt_toolbar">
            <!--begin::Container-->
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <!--begin::Page title-->
                <div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center me-3 flex-wrap mb-5 mb-lg-0 lh-1">
                    <!--begin::Title-->
                    <h1 class="d-flex align-items-center text-dark fw-bold my-1 fs-3">My Profile</h1>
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
                <div class="row gy-0 gx-10">
                    <!--begin::Col-->
                    <div class="col-xl-12">
                        <!--begin::General Widget 1-->
                        <div class="mb-10">
                            <!--begin::Tabs-->
                            <ul class="nav row mb-10">

                                <li class="nav-item col-12 col-lg mb-5 mb-lg-0">
                                    <a class="nav-link btn btn-flex btn-color-muted btn-outline btn-outline-default btn-active-danger d-flex flex-grow-1 flex-column flex-center py-5 h-1250px h-lg-175px active" data-bs-toggle="tab" href="#kt_general_widget_1_3">
                                        <!--begin::Svg Icon | path: icons/duotune/finance/fin006.svg-->
                                        <span class="svg-icon svg-icon-3x mb-5 mx-0">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path opacity="0.3" d="M18 22C19.7 22 21 20.7 21 19C21 18.5 20.9 18.1 20.7 17.7L15.3 6.30005C15.1 5.90005 15 5.5 15 5C15 3.3 16.3 2 18 2H6C4.3 2 3 3.3 3 5C3 5.5 3.1 5.90005 3.3 6.30005L8.7 17.7C8.9 18.1 9 18.5 9 19C9 20.7 7.7 22 6 22H18Z" fill="currentColor"/>
                                                <path d="M18 2C19.7 2 21 3.3 21 5H9C9 3.3 7.7 2 6 2H18Z" fill="currentColor"/>
                                                <path d="M9 19C9 20.7 7.7 22 6 22C4.3 22 3 20.7 3 19H9Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <!--end::Svg Icon-->
                                        <span class="fs-6 fw-bold">Profile
                                        <br />Overview</span>
                                    </a>
                                </li>
                                <li class="nav-item col-12 col-lg mb-5 mb-lg-0">
                                    <a class="nav-link btn btn-flex btn-color-muted btn-outline btn-outline-default btn-active-danger d-flex flex-grow-1 flex-column flex-center py-5 h-1250px h-lg-175px" data-bs-toggle="tab" href="#kt_general_widget_1_4">
                                        <!--begin::Svg Icon | path: icons/duotune/general/gen032.svg-->
                                        <span class="svg-icon svg-icon-3x mb-5 mx-0">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path opacity="0.3" d="M22.1 11.5V12.6C22.1 13.2 21.7 13.6 21.2 13.7L19.9 13.9C19.7 14.7 19.4 15.5 18.9 16.2L19.7 17.2999C20 17.6999 20 18.3999 19.6 18.7999L18.8 19.6C18.4 20 17.8 20 17.3 19.7L16.2 18.9C15.5 19.3 14.7 19.7 13.9 19.9L13.7 21.2C13.6 21.7 13.1 22.1 12.6 22.1H11.5C10.9 22.1 10.5 21.7 10.4 21.2L10.2 19.9C9.4 19.7 8.6 19.4 7.9 18.9L6.8 19.7C6.4 20 5.7 20 5.3 19.6L4.5 18.7999C4.1 18.3999 4.1 17.7999 4.4 17.2999L5.2 16.2C4.8 15.5 4.4 14.7 4.2 13.9L2.9 13.7C2.4 13.6 2 13.1 2 12.6V11.5C2 10.9 2.4 10.5 2.9 10.4L4.2 10.2C4.4 9.39995 4.7 8.60002 5.2 7.90002L4.4 6.79993C4.1 6.39993 4.1 5.69993 4.5 5.29993L5.3 4.5C5.7 4.1 6.3 4.10002 6.8 4.40002L7.9 5.19995C8.6 4.79995 9.4 4.39995 10.2 4.19995L10.4 2.90002C10.5 2.40002 11 2 11.5 2H12.6C13.2 2 13.6 2.40002 13.7 2.90002L13.9 4.19995C14.7 4.39995 15.5 4.69995 16.2 5.19995L17.3 4.40002C17.7 4.10002 18.4 4.1 18.8 4.5L19.6 5.29993C20 5.69993 20 6.29993 19.7 6.79993L18.9 7.90002C19.3 8.60002 19.7 9.39995 19.9 10.2L21.2 10.4C21.7 10.5 22.1 11 22.1 11.5ZM12.1 8.59998C10.2 8.59998 8.6 10.2 8.6 12.1C8.6 14 10.2 15.6 12.1 15.6C14 15.6 15.6 14 15.6 12.1C15.6 10.2 14 8.59998 12.1 8.59998Z" fill="currentColor"/>
                                                <path d="M17.1 12.1C17.1 14.9 14.9 17.1 12.1 17.1C9.30001 17.1 7.10001 14.9 7.10001 12.1C7.10001 9.29998 9.30001 7.09998 12.1 7.09998C14.9 7.09998 17.1 9.29998 17.1 12.1ZM12.1 10.1C11 10.1 10.1 11 10.1 12.1C10.1 13.2 11 14.1 12.1 14.1C13.2 14.1 14.1 13.2 14.1 12.1C14.1 11 13.2 10.1 12.1 10.1Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <!--end::Svg Icon-->
                                        <span class="fs-6 fw-bold">Profile
                                        <br />Settings</span>
                                    </a>
                                </li>

                            </ul>
                            <!--begin::Tab content-->
                            <div class="tab-content">

                                <div class="tab-pane fade show active" id="kt_general_widget_1_3">

                                    <!--begin::profile overview card-->
                                    <div class="card">
                                        <!--begin::Body-->
                                        <div class="card-body p-lg-20">
                                            <!--begin::Layout-->
                                            <div class="d-flex flex-column flex-xl-row">
                                                <!--begin::Sidebar-->
                                                <div class="m-0">
                                                    <!--begin::Invoice 2 sidebar-->
                                                    <div class="d-print-none border border-dashed border-gray-300 card-rounded h-lg-100 min-w-md-350px p-9 bg-lighten">

                                                        <!--begin::User Info-->
                                                        <div class="d-flex flex-center flex-column py-5">
                                                            <!--begin::Avatar-->
                                                            <div class="symbol symbol-100px symbol-circle mb-7">
                                                                <img src="assets/userdata/profile-pics/{$profile_pic}" alt="image" />
                                                            </div>
                                                            <!--end::Avatar-->
                                                            <!--begin::Name-->
                                                            <a href="#" class="fs-3 text-gray-800 text-hover-primary fw-bold mb-3">{$full_name}</a>
                                                            <!--end::Name-->
                                                            <!--begin::Position-->
                                                            <div class="mb-5">
                                                                <!--begin::Badge-->
                                                                <div class="badge badge-lg badge-light-primary d-inline">{$designation}</div>
                                                                <!--begin::Badge-->
                                                            </div>
                                                            <!--end::Position-->
                                                        </div>
                                                        <!--end::User Info-->


                                                        <!--begin::Details toggle-->
                                                        <div class="d-flex flex-stack fs-4 py-3">
                                                            <div class="fw-bold rotate collapsible" data-bs-toggle="collapse" href="#kt_user_view_details" role="button" aria-expanded="false" aria-controls="kt_user_view_details">Details
                                                            <span class="ms-2 rotate-180">
                                                                <!--begin::Svg Icon | path: icons/duotune/arrows/arr072.svg-->
                                                                <span class="svg-icon svg-icon-3">
                                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                                                                    </svg>
                                                                </span>
                                                                <!--end::Svg Icon-->
                                                            </span></div>
                                                        </div>
                                                        <!--end::Details toggle-->
                                                        <div class="separator"></div>
                                                        <!--begin::Details content-->
                                                        <div id="kt_user_view_details" class="collapse show">
                                                            <div class="pb-5 fs-6">
                                                                <!--begin::Details item-->
                                                                <div class="fw-bold mt-5">Username</div>
                                                                <div class="text-gray-600">{$user_name}</div>
                                                                <!--begin::Details item-->
                                                                <!--begin::Details item-->
                                                                <div class="fw-bold mt-5">Gender</div>
                                                                <div class="text-gray-600">
                                                                    <a href="#" class="text-gray-600 text-hover-primary">{$gender}</a>
                                                                </div>
                                                                <!--begin::Details item-->
                                                                <!--begin::Details item-->
                                                                <div class="fw-bold mt-5">Company</div>
                                                                <div class="text-gray-600">
                                                                    {$company_name}
                                                                </div>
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
                                                            </div>
                                                        </div>
                                                        <!--end::Details content-->


                                                    </div>
                                                    <!--end::Invoice 2 sidebar-->
                                                </div>
                                                <!--end::Sidebar-->
                                                <!--begin::Content-->
                                                <div class="flex-lg-row-fluid ms-xl-18 mb-10 mb-xl-0">
                                                    <!--begin::Invoice 2 content-->
                                                    <div class="mt-n1">
                                                        <!--begin::Top-->
                                                        <div class="d-flex flex-stack pb-10">
                                                            {$emp_status}
                                                        </div>
                                                        <!--end::Top-->
                                                        <!--begin::Wrapper-->
                                                        <div class="m-0">
                                                            <!--begin::Label-->
                                                            <div class="fw-bold fs-3 text-gray-800 mb-8">Employment Details</div>
                                                            <!--end::Label-->
                                                            <!--begin::Row-->
                                                            <div class="row g-5 mb-5">
                                                                <!--end::Col-->
                                                                <div class="col-sm-6">
                                                                    <!--end::Label-->
                                                                    <div class="fw-semibold fs-7 text-gray-600 mb-1">Employment Type:</div>
                                                                    <!--end::Label-->
                                                                    <!--end::Col-->
                                                                    <div class="fw-bold fs-6 text-gray-800">{$employment_type}</div>
                                                                    <!--end::Col-->
                                                                </div>
                                                                <!--end::Col-->
                                                                <!--end::Col-->
                                                                <div class="col-sm-6">
                                                                    <!--end::Label-->
                                                                    <div class="fw-semibold fs-7 text-gray-600 mb-1">Job Description(JD):</div>
                                                                    <!--end::Label-->
                                                                    <!--end::Info-->
                                                                    <div class="fw-bold fs-6 text-gray-800">
                                                                    {$job_description}
                                                                    </div>
                                                                    <!--end::Info-->
                                                                </div>
                                                                <!--end::Col-->
                                                            </div>
                                                            <!--end::Row-->
                                                            <!--begin::Row-->
                                                            <div class="row g-5 mb-5">
                                                                <!--end::Col-->
                                                                <div class="col-sm-6">
                                                                    <!--end::Label-->
                                                                    <div class="fw-semibold fs-7 text-gray-600 mb-1">Joining Date:</div>
                                                                    <!--end::Label-->
                                                                    <!--end::Col-->
                                                                    <div class="fw-bold fs-6 text-gray-800">{$joining_date}</div>
                                                                    <!--end::Col-->
                                                                </div>
                                                                <!--end::Col-->
                                                                <!--end::Col-->
                                                                <div class="col-sm-6">
                                                                    <!--end::Label-->
                                                                    <div class="fw-semibold fs-7 text-gray-600 mb-1">Work Shift:</div>
                                                                    <!--end::Label-->
                                                                    <!--end::Info-->
                                                                    <div class="fw-bold fs-6 text-gray-800">
                                                                    {$work_shift}
                                                                    </div>
                                                                    <!--end::Info-->
                                                                </div>
                                                                <!--end::Col-->
                                                            </div>
                                                            <!--end::Row-->
                                                            <!--begin::Row-->
                                                            <div class="row g-5 mb-12">
                                                                <!--end::Col-->
                                                                <div class="col-sm-6">
                                                                    <!--end::Label-->
                                                                    <div class="fw-semibold fs-7 text-gray-600 mb-1">Shift Start:</div>
                                                                    <!--end::Label-->
                                                                    <!--end::Text-->
                                                                    <div class="fw-bold fs-6 text-gray-800">{$shift_start_time}</div>
                                                                    <!--end::Text-->
                                                                </div>
                                                                <!--end::Col-->
                                                                <!--end::Col-->
                                                                <div class="col-sm-6">
                                                                    <!--end::Label-->
                                                                    <div class="fw-semibold fs-7 text-gray-600 mb-1">Shift End Time:</div>
                                                                    <!--end::Label-->
                                                                    <!--end::Text-->
                                                                    <div class="fw-bold fs-6 text-gray-800">{$shift_end_time}</div>
                                                                    <!--end::Text-->
                                                                </div>
                                                                <!--end::Col-->
                                                                <!--end::Col-->
                                                                <div class="col-sm-6">
                                                                    <!--end::Label-->
                                                                    <div class="fw-semibold fs-7 text-gray-600 mb-1">Home Address:</div>
                                                                    <!--end::Label-->
                                                                    <!--end::Text-->
                                                                    <div class="fw-bold fs-6 text-gray-800">{$home_address}</div>
                                                                    <!--end::Text-->
                                                                </div>
                                                                <!--end::Col-->
                                                                <!--end::Col-->
                                                                <div class="col-sm-6">
                                                                    <!--end::Label-->
                                                                    <div class="fw-semibold fs-7 text-gray-600 mb-1">Phone Number:</div>
                                                                    <!--end::Label-->
                                                                    <!--end::Text-->
                                                                    <div class="fw-bold fs-6 text-gray-800">{$phn_number}</div>
                                                                    <!--end::Text-->
                                                                </div>
                                                                <!--end::Col-->
                                                                <!--end::Col-->
                                                                <div class="col-sm-6">
                                                                    <!--end::Label-->
                                                                    <div class="fw-semibold fs-7 text-gray-600 mb-1">Email Address:</div>
                                                                    <!--end::Label-->
                                                                    <!--end::Text-->
                                                                    <div class="fw-bold fs-6 text-gray-800">{$email_address}</div>
                                                                    <!--end::Text-->
                                                                </div>
                                                                <!--end::Col-->
                                                                <!--end::Col-->
                                                                <div class="col-sm-6">
                                                                    <!--end::Label-->
                                                                    <div class="fw-semibold fs-7 text-gray-600 mb-1">CNIC:</div>
                                                                    <!--end::Label-->
                                                                    <!--end::Text-->
                                                                    <div class="fw-bold fs-6 text-gray-800">{$cnic_number}</div>
                                                                    <!--end::Text-->
                                                                </div>
                                                                <!--end::Col-->
                                                            </div>
                                                            <!--end::Row-->
                                                            <!--begin::Content-->
                                                            <div class="flex-grow-1">
                                                                <!--begin::Table-->
                                                                <div class="table-responsive border-bottom mb-9">
                                                                    <table class="table mb-3 ">

                                                                        <tbody>
                                                                            <tr class="fw-bold text-gray-700 fs-5 text-end">
                                                                                <td class="d-flex align-items-center">
                                                                                <i class="fa fa-genderless text-primary fs-2 me-2"></i>Basic Salary</td>
                                                                                <td class="fs-5 text-dark fw-bolder">{$basic_salary}</td>
                                                                            </tr>
                                                                            <tr class="fw-bold text-gray-700 fs-5 text-end">
                                                                                <td class="d-flex align-items-center">
                                                                                <i class="fa fa-genderless text-primary fs-2 me-2"></i>House Rent Allowance</td>
                                                                                <td class="fs-5 text-dark fw-bolder">{$house_rent_allowance}</td>
                                                                            </tr>
                                                                            <tr class="fw-bold text-gray-700 fs-5 text-end">
                                                                                <td class="d-flex align-items-center">
                                                                                <i class="fa fa-genderless text-primary fs-2 me-2"></i>Special Allowance</td>
                                                                                <td class="fs-5 text-dark fw-bolder">{$special_allowance}</td>
                                                                            </tr>
                                                                            <tr class="fw-bold text-gray-700 fs-5 text-end">
                                                                                <td class="d-flex align-items-center">
                                                                                <i class="fa fa-genderless text-primary fs-2 me-2"></i>Conveyance Allowance</td>
                                                                                <td class="fs-5 text-dark fw-bolder">{$conveyance_allowance}</td>
                                                                            </tr>
                                                                            <tr class="fw-bold text-gray-700 fs-5 text-end">
                                                                                <td class="d-flex align-items-center">
                                                                                <i class="fa fa-genderless text-primary fs-2 me-2"></i>Educational Allowance</td>
                                                                                <td class="fs-5 text-dark fw-bolder">{$educational_allowance}</td>
                                                                            </tr>
                                                                            <tr class="fw-bold text-gray-700 fs-5 text-end">
                                                                                <td class="d-flex align-items-center">
                                                                                <i class="fa fa-genderless text-primary fs-2 me-2"></i>Medical Allowance</td>
                                                                                <td class="fs-5 text-dark fw-bolder">{$medical_allowance}</td>
                                                                            </tr>
                                                                            <tr class="fw-bold text-gray-700 fs-5 text-end">
                                                                                <td class="d-flex align-items-center">
                                                                                <i class="fa fa-genderless text-primary fs-2 me-2"></i>Food Allowance</td>
                                                                                <td class="fs-5 text-dark fw-bolder">{$food_allowance}</td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                                <!--end::Table-->
                                                                <!--begin::Container-->
                                                                <div class="d-flex justify-content-end">
                                                                    <!--begin::Section-->
                                                                    <div class="mw-300px">
                                                                        <!--begin::Item-->
                                                                        <div class="d-flex flex-stack mb-3">
                                                                            <!--begin::Accountname-->
                                                                            <div class="fw-semibold pe-10 text-gray-600 fs-5">Gross Salary:</div>
                                                                            <!--end::Accountname-->
                                                                            <!--begin::Label-->
                                                                            <div class="text-end fw-bold fs-6 text-gray-800">{$gross_salary}</div>
                                                                            <!--end::Label-->
                                                                        </div>
                                                                        <!--end::Item-->
                                                                    </div>
                                                                    <!--end::Section-->
                                                                </div>
                                                                <!--end::Container-->
                                                            </div>
                                                            <!--end::Content-->
                                                        </div>
                                                        <!--end::Wrapper-->
                                                    </div>
                                                    <!--end::Invoice 2 content-->
                                                </div>
                                                <!--end::Content-->
                                            </div>
                                            <!--end::Layout-->
                                        </div>
                                        <!--end::Body-->
                                    </div>
                                    <!--end::profile overview card-->

                                </div>

                                <div class="tab-pane fade" id="kt_general_widget_1_4">

                                    <!--begin::edit card-->
                                    <div class="card">
                                        <!--begin::Body-->
                                        <div class="card-body p-lg-20">
                                            <!--begin::Layout-->
                                            <div class="d-flex flex-column flex-xl-row">
                                                <!--begin::Sidebar-->
                                                <div class="m-0">
                                                    <!--begin::Invoice 2 sidebar-->
                                                    <div class="d-print-none border border-dashed border-gray-300 card-rounded h-lg-100 min-w-md-350px p-9 bg-lighten">

                                                <!--begin::Form-->
                                                <form id="my_profile_pic_frm" class="form" method="post" enctype="multipart/form-data" autocomplete="off">
                                                    <!--begin::Input group-->
                                                    <div class="fv-row mb-7">
                                                        <!--begin::Label-->
                                                        <label class="d-block fw-semibold fs-6 mb-5">Select Picture</label>
                                                        <!--end::Label-->

                                                        <!--begin::Image input-->
                                                        <div class="image-input image-input-outline image-input-empty" data-kt-image-input="true" style="background-image: url('assets/userdata/profile-pics/{$profile_pic}')">
                                                            <!--begin::Preview existing avatar-->
                                                            <div class="image-input-wrapper w-200px h-200px"></div>
                                                            <!--end::Preview existing avatar-->

                                                            <!--begin::Label-->
                                                            <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="Change avatar">
                                                                <i class="bi bi-pencil-fill fs-7"></i>

                                                                <!--begin::Inputs-->
                                                                <input type="file" name="avatar" accept=".png, .jpg, .jpeg" />
                                                                <input type="hidden" name="avatar_remove" />
                                                                <!--end::Inputs-->
                                                            </label>
                                                            <!--end::Label-->

                                                            <!--begin::Cancel-->
                                                            <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel avatar">
                                                                <i class="bi bi-x fs-2"></i>
                                                            </span>
                                                            <!--end::Cancel-->

                                                            <!--begin::Remove-->
                                                            <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove avatar">
                                                                <i class="bi bi-x fs-2"></i>
                                                            </span>
                                                            <!--end::Remove-->
                                                        </div>
                                                        <!--end::Image input-->

                                                        <!--begin::Hint-->
                                                        <div class="form-text">Allowed file types: png, jpg, jpeg. & height: 300 px width: 300 px</div>
                                                        <!--end::Hint-->
                                                    </div>
                                                    <!--end::Input group-->

                                                    <!--begin::Actions-->
                                                    <button id="my_profile_pic_frm_submit" type="submit" class="btn btn-primary">
                                                        <span class="indicator-label">
                                                            Upload
                                                        </span>
                                                        <span class="indicator-progress">
                                                            Please wait... <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                                        </span>
                                                    </button>
                                                    <!--end::Actions-->
                                                </form>
                                                <!--end::Form-->



                                                        <div class="separator"></div>

                                                    </div>
                                                    <!--end::Invoice 2 sidebar-->
                                                </div>
                                                <!--end::Sidebar-->
                                                <!--begin::Content-->
                                                <div class="flex-lg-row-fluid ms-xl-18 mb-10 mb-xl-0">
                                                    <!--begin::Invoice 2 content-->
                                                    <div class="mt-n1">
                                                        <!--begin::Top-->
                                                        <div class="d-flex flex-stack pb-10">
                                                            <!--begin::Label-->
                                                            <div class="fw-bold fs-3 text-gray-800 mb-8">Change Password</div>
                                                            <!--end::Label-->
                                                        </div>
                                                        <!--end::Top-->
                                                        <!--begin::Wrapper-->
                                                        <div class="m-0">

                                                            <!--begin::Form-->
                                                            <form class="form" id="pass_reset_form">

                                                                <!--begin::Input group-->
                                                                <div class="fv-row row mb-15">
                                                                    <!--begin::Col-->
                                                                    <div class="col-md-3 d-flex align-items-center">
                                                                        <!--begin::Label-->
                                                                        <label class="fs-6 fw-semibold required">Old Password</label>
                                                                        <!--end::Label-->
                                                                    </div>
                                                                    <!--end::Col-->
                                                                    <!--begin::Col-->
                                                                    <div class="col-md-9">
                                                                        <!--begin::Input-->
                                                                        <input type="password" name="old_password" id="old_password" class="form-control mb-3 mb-lg-0"  required/>
                                                                        <!--end::Input-->
                                                                    </div>
                                                                    <!--end::Col-->
                                                                </div>
                                                                <!--end::Input group-->

                                                                <!--begin::Input group-->
                                                                <div class="fv-row row mb-15">
                                                                    <!--begin::Col-->
                                                                    <div class="col-md-3 d-flex align-items-center">
                                                                        <!--begin::Label-->
                                                                        <label class="fs-6 fw-semibold required">New Password</label>
                                                                        <!--end::Label-->
                                                                    </div>
                                                                    <!--end::Col-->
                                                                    <!--begin::Col-->
                                                                    <div class="col-md-9">
                                                                        <!--begin::Input-->
                                                                        <input type="password" name="new_password" id="new_password" class="form-control mb-3 mb-lg-0" onChange="MatchPassword()" required/>
                                                                        <!--end::Input-->
                                                                    </div>
                                                                    <!--end::Col-->
                                                                </div>
                                                                <!--end::Input group-->

                                                                <!--begin::Input group-->
                                                                <div class="fv-row row mb-15">
                                                                    <!--begin::Col-->
                                                                    <div class="col-md-3 d-flex align-items-center">
                                                                        <!--begin::Label-->
                                                                        <label class="fs-6 fw-semibold required">Confirm Password</label>
                                                                        <!--end::Label-->
                                                                    </div>
                                                                    <!--end::Col-->
                                                                    <!--begin::Col-->
                                                                    <div class="col-md-9">
                                                                        <!--begin::Input-->
                                                                        <input type="password" name="confirm_password" id="confirm_password" class="form-control mb-3 mb-lg-0" onChange="MatchPassword()" required/>
                                                                        <!--end::Input-->
                                                                    </div>
                                                                    <!--end::Col-->
                                                                </div>
                                                                <!--end::Input group-->


                                                                <!--begin::Action buttons-->
                                                                <div class="row mt-12">
                                                                    <div class="col-md-9 offset-md-3">
                                                                        <!--begin::Button-->
                                                                        <button type="submit" class="btn  btn-primary" id="pass_reset_form_submit_btn">
                                                                            Update Password
                                                                        </button>
                                                                        <!--end::Button-->
                                                                    </div>
                                                                </div>
                                                                <!--begin::Action buttons-->
                                                            </form>
                                                            <!--end::Form-->

                                                        </div>
                                                        <!--end::Wrapper-->
                                                    </div>
                                                    <!--end::Invoice 2 content-->
                                                </div>
                                                <!--end::Content-->
                                            </div>
                                            <!--end::Layout-->
                                        </div>
                                        <!--end::Body-->
                                    </div>
                                    <!--end::edit card-->

                                </div>

                            </div>
                            <!--end::Tab content-->
                        </div>
                        <!--end::General Widget 1-->


                    </div>
                    <!--end::Col-->

                </div>
                <!--end::Row-->

            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->

        <script>

            //match password
            function MatchPassword() {
                const password = document.querySelector('input[name=new_password]');
                const confirm = document.querySelector('input[name=confirm_password]');
                if (confirm.value === password.value) {
                confirm.setCustomValidity('');
                } else {
                confirm.setCustomValidity('Passwords do not match');
                }
            }
            //end match password


            jQuery(document).ready(function() {

                //Process my profile change pic Form
                $(document).on("submit", "#my_profile_pic_frm", function (event) {

                    event.preventDefault();
                    event.stopImmediatePropagation();
                    var form_data = new FormData(this);
                    //ajax call
                    $.ajax({
                        url: 'inc/actions/forms/process-profile-pic-form.php',
                        data: form_data,
                        contentType: false,
                        processData: false,
                        cache: false,
                        type: 'POST',
                        dataType: 'JSON',
                        beforeSend: function() {
                            $('#my_profile_pic_frm_submit').attr('disabled', 'disabled');
                            swal.fire({
                                title: 'Please wait updating profile pic',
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
                            $('#my_profile_pic_frm_submit').attr('disabled', false);

                            if (data.status == "success") {
                                swal.fire({
                                    title: "Profile Pic Successfully Updated",
                                    text: data.message,
                                    icon: 'info',
                                    allowEscapeKey: false,
                                    allowOutsideClick: false
                                }).then(function() {
                                    $("#d-page-content").empty();
                                    location.reload();
                                });
                            }


                        }
                    }); //end ajax call

                    return false;
                });
                //End Process my profile change pic Form


                //Process pass_reset_form
                $(document).on("submit", "#pass_reset_form", function (event) {

                    event.preventDefault();
                    event.stopImmediatePropagation();
                    var form = jQuery(this);
                    //ajax call
                    jQuery.ajax({
                        url: 'inc/actions/forms/process-pass-reset-from.php',
                        data: form.serialize(),
                        type: 'POST',
                        dataType: 'JSON',
                        beforeSend: function() {
                            $('#pass_reset_form_submit_btn').attr('disabled', 'disabled');
                            swal.fire({
                                title: 'Please wait sending password reset request',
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
                            $('#pass_reset_form_submit_btn').attr('disabled', false);

                            if (data.status == "success") {
                                swal.fire({
                                    title: "Password Reset Successfully",
                                    text: data.message,
                                    icon: 'info',
                                    allowEscapeKey: false,
                                    allowOutsideClick: false
                                }).then(function() {
                                    $("#pass_reset_form").trigger("reset");
                                });
                            }


                        }
                    }); //end ajax call

                    return false;

                });
                //End Process pass_reset_form



                //extra js

                //image input js start
                var KTImageInput = function (e, t) {
                    var n = this;
                    if (null != e) {
                        var i = {},
                            r = function () {
                                (n.options = KTUtil.deepExtend({}, i, t)),
                                    (n.uid = KTUtil.getUniqueId("image-input")),
                                    (n.element = e),
                                    (n.inputElement = KTUtil.find(e, 'input[type="file"]')),
                                    (n.wrapperElement = KTUtil.find(e, ".image-input-wrapper")),
                                    (n.cancelElement = KTUtil.find(e, '[data-kt-image-input-action="cancel"]')),
                                    (n.removeElement = KTUtil.find(e, '[data-kt-image-input-action="remove"]')),
                                    (n.hiddenElement = KTUtil.find(e, 'input[type="hidden"]')),
                                    (n.src = KTUtil.css(n.wrapperElement, "backgroundImage")),
                                    n.element.setAttribute("data-kt-image-input", "true"),
                                    o(),
                                    KTUtil.data(n.element).set("image-input", n);
                            },
                            o = function () {
                                KTUtil.addEvent(n.inputElement, "change", a), KTUtil.addEvent(n.cancelElement, "click", l), KTUtil.addEvent(n.removeElement, "click", s);
                            },
                            a = function (e) {
                                if ((e.preventDefault(), null !== n.inputElement && n.inputElement.files && n.inputElement.files[0])) {
                                    if (!1 === KTEventHandler.trigger(n.element, "kt.imageinput.change", n)) return;
                                    var t = new FileReader();
                                    (t.onload = function (e) {
                                        KTUtil.css(n.wrapperElement, "background-image", "url(" + e.target.result + ")");
                                    }),
                                        t.readAsDataURL(n.inputElement.files[0]),
                                        n.element.classList.add("image-input-changed"),
                                        n.element.classList.remove("image-input-empty"),
                                        KTEventHandler.trigger(n.element, "kt.imageinput.changed", n);
                                }
                            },
                            l = function (e) {
                                e.preventDefault(),
                                    !1 !== KTEventHandler.trigger(n.element, "kt.imageinput.cancel", n) &&
                                        (n.element.classList.remove("image-input-changed"),
                                        n.element.classList.remove("image-input-empty"),
                                        "none" === n.src ? (KTUtil.css(n.wrapperElement, "background-image", ""), n.element.classList.add("image-input-empty")) : KTUtil.css(n.wrapperElement, "background-image", n.src),
                                        (n.inputElement.value = ""),
                                        null !== n.hiddenElement && (n.hiddenElement.value = "0"),
                                        KTEventHandler.trigger(n.element, "kt.imageinput.canceled", n));
                            },
                            s = function (e) {
                                e.preventDefault(),
                                    !1 !== KTEventHandler.trigger(n.element, "kt.imageinput.remove", n) &&
                                        (n.element.classList.remove("image-input-changed"),
                                        n.element.classList.add("image-input-empty"),
                                        KTUtil.css(n.wrapperElement, "background-image", "none"),
                                        (n.inputElement.value = ""),
                                        null !== n.hiddenElement && (n.hiddenElement.value = "1"),
                                        KTEventHandler.trigger(n.element, "kt.imageinput.removed", n));
                            };
                        !0 === KTUtil.data(e).has("image-input") ? (n = KTUtil.data(e).get("image-input")) : r(),
                            (n.getInputElement = function () {
                                return n.inputElement;
                            }),
                            (n.goElement = function () {
                                return n.element;
                            }),
                            (n.destroy = function () {
                                KTUtil.data(n.element).remove("image-input");
                            }),
                            (n.on = function (e, t) {
                                return KTEventHandler.on(n.element, e, t);
                            }),
                            (n.one = function (e, t) {
                                return KTEventHandler.one(n.element, e, t);
                            }),
                            (n.off = function (e, t) {
                                return KTEventHandler.off(n.element, e, t);
                            }),
                            (n.trigger = function (e, t) {
                                return KTEventHandler.trigger(n.element, e, t, n, t);
                            });
                    }
                };
                (KTImageInput.getInstance = function (e) {
                    return null !== e && KTUtil.data(e).has("image-input") ? KTUtil.data(e).get("image-input") : null;
                }),
                    (KTImageInput.createInstances = function (e = "[data-kt-image-input]") {
                        var t = document.querySelectorAll(e);
                        if (t && t.length > 0) for (var n = 0, i = t.length; n < i; n++) new KTImageInput(t[n]);
                    }),
                    (KTImageInput.init = function () {
                        KTImageInput.createInstances();
                    }),
                    "loading" === document.readyState ? document.addEventListener("DOMContentLoaded", KTImageInput.init) : KTImageInput.init(),
                    "undefined" != typeof module && void 0 !== module.exports && (module.exports = KTImageInput);
                //image input js start end

                //end extra js


            });
        </script>

    HTML;




}

echo json_encode($output);


?>

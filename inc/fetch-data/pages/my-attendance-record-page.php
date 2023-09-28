<?php
//my-attendance-record-page.php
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
                            <h1 class="d-flex align-items-center text-dark fw-bold my-1 fs-3">My Attendance Record</h1>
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
    $user_id         = $_SESSION['UseriD'];


    $shift_start_time   = date("g:i a", strtotime(get_emp_data($conn, $_SESSION['UseriD'], 'shift_start_time')));
    $shift_end_time     = date("g:i a", strtotime(get_emp_data($conn, $_SESSION['UseriD'], 'shift_end_time')));



    $output = <<<HTML

        <!--begin::Toolbar-->
        <div class="toolbar" id="kt_toolbar">
            <!--begin::Container-->
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <!--begin::Page title-->
                <div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center me-3 flex-wrap mb-5 mb-lg-0 lh-1">
                    <!--begin::Title-->
                    <h1 class="d-flex align-items-center text-dark fw-bold my-1 fs-3">My Attendance Record</h1>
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

                    <!--begin::Performance over view-->
                    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">

                        <div class="col-xxl-12">

                            <!--begin::Chart widget 22-->
                            <div class="card shadow-lg">
                                <!--begin::Header-->
                                <div class="card-header position-relative py-0 border-bottom-2">

                                    <!--begin::Header-->
                                    <div class="card-header position-relative py-0 border-bottom-2">
                                        <h3 class="card-title align-items-start flex-column">
                                            <span class="card-label fw-bold text-dark">Attendance Performance Data</span>
                                        </h3>
                                    </div>
                                    <!--end::Header-->


                                    <!--begin::Toolbar-->
                                    <div class="card-toolbar">
                                        <!--begin::Daterangepicker(defined in src/js/layout/app.js)-->
                                        <div data-kt-daterangepicker="true" data-kt-daterangepicker-opens="left" class="btn btn-sm btn-light d-flex align-items-center px-4">
                                            <!--begin::Display range-->
                                            <div class="text-gray-600 fw-bold">Loading date range...</div>
                                            <!--end::Display range-->
                                            <!--begin::Svg Icon | path: icons/duotune/general/gen014.svg-->
                                            <span class="svg-icon svg-icon-1 ms-2 me-0">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path opacity="0.3" d="M21 22H3C2.4 22 2 21.6 2 21V5C2 4.4 2.4 4 3 4H21C21.6 4 22 4.4 22 5V21C22 21.6 21.6 22 21 22Z" fill="currentColor" />
                                                    <path d="M6 6C5.4 6 5 5.6 5 5V3C5 2.4 5.4 2 6 2C6.6 2 7 2.4 7 3V5C7 5.6 6.6 6 6 6ZM11 5V3C11 2.4 10.6 2 10 2C9.4 2 9 2.4 9 3V5C9 5.6 9.4 6 10 6C10.6 6 11 5.6 11 5ZM15 5V3C15 2.4 14.6 2 14 2C13.4 2 13 2.4 13 3V5C13 5.6 13.4 6 14 6C14.6 6 15 5.6 15 5ZM19 5V3C19 2.4 18.6 2 18 2C17.4 2 17 2.4 17 3V5C17 5.6 17.4 6 18 6C18.6 6 19 5.6 19 5Z" fill="currentColor" />
                                                    <path d="M8.8 13.1C9.2 13.1 9.5 13 9.7 12.8C9.9 12.6 10.1 12.3 10.1 11.9C10.1 11.6 10 11.3 9.8 11.1C9.6 10.9 9.3 10.8 9 10.8C8.8 10.8 8.59999 10.8 8.39999 10.9C8.19999 11 8.1 11.1 8 11.2C7.9 11.3 7.8 11.4 7.7 11.6C7.6 11.8 7.5 11.9 7.5 12.1C7.5 12.2 7.4 12.2 7.3 12.3C7.2 12.4 7.09999 12.4 6.89999 12.4C6.69999 12.4 6.6 12.3 6.5 12.2C6.4 12.1 6.3 11.9 6.3 11.7C6.3 11.5 6.4 11.3 6.5 11.1C6.6 10.9 6.8 10.7 7 10.5C7.2 10.3 7.49999 10.1 7.89999 10C8.29999 9.90003 8.60001 9.80003 9.10001 9.80003C9.50001 9.80003 9.80001 9.90003 10.1 10C10.4 10.1 10.7 10.3 10.9 10.4C11.1 10.5 11.3 10.8 11.4 11.1C11.5 11.4 11.6 11.6 11.6 11.9C11.6 12.3 11.5 12.6 11.3 12.9C11.1 13.2 10.9 13.5 10.6 13.7C10.9 13.9 11.2 14.1 11.4 14.3C11.6 14.5 11.8 14.7 11.9 15C12 15.3 12.1 15.5 12.1 15.8C12.1 16.2 12 16.5 11.9 16.8C11.8 17.1 11.5 17.4 11.3 17.7C11.1 18 10.7 18.2 10.3 18.3C9.9 18.4 9.5 18.5 9 18.5C8.5 18.5 8.1 18.4 7.7 18.2C7.3 18 7 17.8 6.8 17.6C6.6 17.4 6.4 17.1 6.3 16.8C6.2 16.5 6.10001 16.3 6.10001 16.1C6.10001 15.9 6.2 15.7 6.3 15.6C6.4 15.5 6.6 15.4 6.8 15.4C6.9 15.4 7.00001 15.4 7.10001 15.5C7.20001 15.6 7.3 15.6 7.3 15.7C7.5 16.2 7.7 16.6 8 16.9C8.3 17.2 8.6 17.3 9 17.3C9.2 17.3 9.5 17.2 9.7 17.1C9.9 17 10.1 16.8 10.3 16.6C10.5 16.4 10.5 16.1 10.5 15.8C10.5 15.3 10.4 15 10.1 14.7C9.80001 14.4 9.50001 14.3 9.10001 14.3C9.00001 14.3 8.9 14.3 8.7 14.3C8.5 14.3 8.39999 14.3 8.39999 14.3C8.19999 14.3 7.99999 14.2 7.89999 14.1C7.79999 14 7.7 13.8 7.7 13.7C7.7 13.5 7.79999 13.4 7.89999 13.2C7.99999 13 8.2 13 8.5 13H8.8V13.1ZM15.3 17.5V12.2C14.3 13 13.6 13.3 13.3 13.3C13.1 13.3 13 13.2 12.9 13.1C12.8 13 12.7 12.8 12.7 12.6C12.7 12.4 12.8 12.3 12.9 12.2C13 12.1 13.2 12 13.6 11.8C14.1 11.6 14.5 11.3 14.7 11.1C14.9 10.9 15.2 10.6 15.5 10.3C15.8 10 15.9 9.80003 15.9 9.70003C15.9 9.60003 16.1 9.60004 16.3 9.60004C16.5 9.60004 16.7 9.70003 16.8 9.80003C16.9 9.90003 17 10.2 17 10.5V17.2C17 18 16.7 18.4 16.2 18.4C16 18.4 15.8 18.3 15.6 18.2C15.4 18.1 15.3 17.8 15.3 17.5Z" fill="currentColor" />
                                                </svg>
                                            </span>
                                            <!--end::Svg Icon-->
                                        </div>
                                        <!--end::Daterangepicker-->
                                        <input type="hidden"  name="hid_date_range" id="hid_date_range" value="No"  />
                                        <a href="javascript:void(0)" type="button" class="btn btn-primary border border-rounded" id="attendance_filter_btn">Filter Attendance</a>
                                    </div>
                                    <!--end::Toolbar-->
                                </div>
                                <!--end::Header-->
                                <!--begin::Body-->
                                <div class="card-body pb-3">

                                    <div class="row g-5 g-xl-8">

                                        <div class="col-xl-5">
                                            <!--begin::List Widget 6-->
                                            <div class="card card-xl-stretch mb-5 mb-xl-8 shadow-lg" id="performance_card_block_ui_2_target">
                                                <!--begin::Header-->
                                                <div class="card-header position-relative py-0 border-bottom-2">
                                                    <h3 class="card-title align-items-start flex-column">
                                                        <span class="card-label fw-bold text-dark fs-6" id="PerformanceTitle"></span>
                                                        <span class="text-muted mt-1 fw-semibold fs-8">Note: This data based on approved attendance</span>
                                                    </h3>
                                                </div>
                                                <!--end::Header-->
                                                <!--begin::Body-->
                                                <div class="card-body pt-5" id="performance_card_body">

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
                                                        <span class="fw-bolder fs-2x text-success py-1" id="TotalPresents"></span>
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
                                                        <span class="fw-bolder fs-2x text-danger py-1" id="TotalAbsents"></span>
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
                                                        <span class="fw-bolder fs-2x text-warning py-1" id="TotalLeaves"></span>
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
                                                            <a href="#" class="fw-bold text-gray-800 text-hover-danger fs-6">Total Tardies</a>
                                                        </div>
                                                        <!--end::Title-->
                                                        <!--begin::Lable-->
                                                        <span class="fw-bolder fs-2x text-danger py-1" id="TotalTardies"></span>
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
                                                        <span class="fw-bolder fs-2x text-warning py-1" id="TotalEarlyCheckouts"></span>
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
                                            <div class="card card-xl-stretch mb-5 mb-xl-8 shadow-lg" id="performance_chart_card_block_ui_2_target">
                                                <!--begin::Header-->
                                                <div class="card-header position-relative py-0 border-bottom-2">
                                                    <h3 class="card-title align-items-start flex-column">
                                                        <span class="card-label fw-bold text-dark fs-6" id="PerformanceChartTitle"></span>
                                                        <span class="text-muted mt-1 fw-semibold fs-8">Note: This data based on approved attendance</span>
                                                    </h3>
                                                </div>
                                                <!--end::Header-->
                                                <!--begin::Body-->
                                                <div class="card-body" id="performance_chart_card_body">

                                                    <div id="attendance_chart_render"></div>

                                                </div>
                                                <!--end::Body-->
                                            </div>
                                            <!--end::List Widget 6-->
                                        </div>

                                    </div>

                                    <!--begin::Datatable-->
                                    <div class="row g-5 g-xl-8 mb-5">

                                        <div class="col-xl-12">

                                            <!--begin::Card-->
                                            <div class="card card-docs flex-row-fluid mb-2 shadow-lg">
                                                <!--begin::Card Body-->
                                                <div class="card-body fs-6 py-15 px-10 py-lg-15 px-lg-15 text-gray-700">
                                                    <!--begin::Section-->
                                                    <div class="p-0">
                                                        <!--begin::Block-->
                                                        <div class="pt-1 pb-1">
                                                            <!--begin::Notice-->
                                                            <div class="d-flex align-items-center rounded py-5 px-4 bg-light-info">
                                                                <!--begin::Icon-->
                                                                <div class="d-flex h-80px w-80px flex-shrink-0 flex-center position-relative ms-3 me-6">
                                                                    <!--begin::Svg Icon | path: icons/duotune/abstract/abs051.svg-->
                                                                    <span class="svg-icon svg-icon-info position-absolute opacity-10">
                                                                        <svg class=". w-80px h-80px ." xmlns="http://www.w3.org/2000/svg" width="70px" height="70px" viewBox="0 0 70 70" fill="none">
                                                                            <path d="M28 4.04145C32.3316 1.54059 37.6684 1.54059 42 4.04145L58.3109 13.4585C62.6425 15.9594 65.3109 20.5812 65.3109 25.5829V44.4171C65.3109 49.4188 62.6425 54.0406 58.3109 56.5415L42 65.9585C37.6684 68.4594 32.3316 68.4594 28 65.9585L11.6891 56.5415C7.3575 54.0406 4.68911 49.4188 4.68911 44.4171V25.5829C4.68911 20.5812 7.3575 15.9594 11.6891 13.4585L28 4.04145Z" fill="currentColor" />
                                                                        </svg>
                                                                    </span>
                                                                    <!--end::Svg Icon-->
                                                                    <!--begin::Svg Icon | path: icons/duotune/art/art006.svg-->
                                                                    <span class="svg-icon svg-icon-3x svg-icon-info position-absolute">
                                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                            <path opacity="0.3" d="M22 19V17C22 16.4 21.6 16 21 16H8V3C8 2.4 7.6 2 7 2H5C4.4 2 4 2.4 4 3V19C4 19.6 4.4 20 5 20H21C21.6 20 22 19.6 22 19Z" fill="currentColor" />
                                                                            <path d="M20 5V21C20 21.6 19.6 22 19 22H17C16.4 22 16 21.6 16 21V8H8V4H19C19.6 4 20 4.4 20 5ZM3 8H4V4H3C2.4 4 2 4.4 2 5V7C2 7.6 2.4 8 3 8Z" fill="currentColor" />
                                                                        </svg>
                                                                    </span>
                                                                    <!--end::Svg Icon-->
                                                                </div>
                                                                <!--end::Icon-->
                                                                <!--begin::Description-->
                                                                <div class="text-gray-700 fw-bold fs-6 lh-lg" id="adt_title">
                                                                </div>
                                                                <!--end::Description-->
                                                            </div>
                                                            <!--end::Notice-->
                                                        </div>
                                                        <!--end::Block-->
                                                        <!--begin::CRUD-->
                                                        <div class="py-5">
                                                            <!--begin::Wrapper-->
                                                            <div class="d-flex flex-stack flex-wrap mb-5">
                                                                <!--begin::Search-->
                                                                <div class="d-flex align-items-center position-relative my-1 mb-2 mb-md-0">
                                                                    <!--begin::Svg Icon | path: icons/duotune/general/gen021.svg-->
                                                                    <span class="svg-icon svg-icon-1 position-absolute ms-6">
                                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                            <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor" />
                                                                            <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor" />
                                                                        </svg>
                                                                    </span>
                                                                    <!--end::Svg Icon-->
                                                                    <input type="text" data-kt-attendance-table-search="search" class="form-control form-control-solid w-250px ps-15" placeholder="Search..." />
                                                                </div>
                                                                <!--end::Search-->
                                                                <!--begin::Toolbar-->
                                                                <div class="d-flex justify-content-end">
                                                                    <!--begin::Filter-->
                                                                    <button type="button" class="btn btn-light-primary me-3" data-bs-toggle="modal" data-bs-target="#datatable_attendance_filter_modal">
                                                                    <!--begin::Svg Icon | path: icons/duotune/general/gen031.svg-->
                                                                    <span class="svg-icon svg-icon-2">
                                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                            <path d="M19.0759 3H4.72777C3.95892 3 3.47768 3.83148 3.86067 4.49814L8.56967 12.6949C9.17923 13.7559 9.5 14.9582 9.5 16.1819V19.5072C9.5 20.2189 10.2223 20.7028 10.8805 20.432L13.8805 19.1977C14.2553 19.0435 14.5 18.6783 14.5 18.273V13.8372C14.5 12.8089 14.8171 11.8056 15.408 10.964L19.8943 4.57465C20.3596 3.912 19.8856 3 19.0759 3Z" fill="currentColor" />
                                                                        </svg>
                                                                    </span>
                                                                    <!--end::Svg Icon-->Filter</button>
                                                                    <!--end::Filter-->
                                                                </div>
                                                                <!--end::Toolbar-->
                                                            </div>
                                                            <!--end::Wrapper-->
                                                            <!--begin::Datatable-->
                                                            <div class="dt-container">
                                                            <table id="attendance_datatable_1" class="table" style="text-shadow: 0px 0px 1px #000;">
                                                                <thead class="pt-2">
                                                                    <tr class="fw-bold fs-8 text-uppercase">
                                                                        <th class="rounded-start ps-4">Date</th>
                                                                        <th>Day</th>
                                                                        <th>Atten Status</th>
                                                                        <th>Tardy</th>
                                                                        <th>Early Checkout</th>
                                                                        <th>Approval Status</th>
                                                                        <th class="rounded-end">Actions</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="fw-semibold pt-2"></tbody>
                                                            </table>
                                                            <!--end::Datatable-->
                                                            </div>
                                                        </div>
                                                        <!--end::CRUD-->

                                                    </div>
                                                    <!--end::Section-->
                                                </div>
                                                <!--end::Card Body-->
                                            </div>
                                            <!--end::Card-->

                                        </div>

                                    </div>
                                    <!--end::Datatable-->

                                </div>
                                <!--end: Card Body-->
                            </div>
                            <!--end::Chart widget 22-->

                        </div>

                    </div>
                    <!--end::Performance over view-->

                    <!--begin::Attendance Calendar-->
                    <div class="row gy-0 gx-10">
                        <!--begin::Col-->
                        <div class="col-xl-12">
                            <!--begin::Card-->
                            <div class="card shadow-lg">
                                <!--begin::Card header-->
                                <div class="card-header">
                                    <h2 class="card-title fw-bold">Attendance by Calendar View</h2>
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body">
                                    <!--begin::Calendar-->
                                    <div id="kt_calendar_app"></div>
                                    <!--end::Calendar-->
                                </div>
                                <!--end::Card body-->
                            </div>
                            <!--end::Card-->
                        </div>
                        <!--end::Col-->

                    </div>
                    <!--end::Attendance Calendar-->

            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->

        <!--begin::Modals-->

        <!--begin::Modal - Calendar data modal-->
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
        <!--end::Modal - Calendar data modal-->

        <!--end::Modals-->


        <!--begin::Modal - Attendance Datatable filter-->
        <div class="modal fade" id="datatable_attendance_filter_modal" tabindex="-1" aria-hidden="true">
            <!--begin::Modal dialog-->
            <div class="modal-dialog modal-dialog-centered mw-650px">
                <!--begin::Modal content-->
                <div class="modal-content">
                    <!--begin::Modal header-->
                    <div class="modal-header">
                        <!--begin::Modal title-->
                        <h2 class="fw-bold">Filter Attendance Data</h2>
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
                    <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                            <!--begin::Input group-->
                            <div class="fv-row mb-10">
                                <!--begin::Label-->
                                <label class="fs-5 fw-semibold form-label mb-5">Select Date Range:</label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <input class="form-control" placeholder="Pick date rage" id="kt_daterangepicker_datatable" name="date_range"  />
                                <input type="hidden"  name="hid_datatable_date_range" id="hid_datatable_date_range" value="No"/>
                                <!--end::Input-->
                                <!--end::Input-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="fv-row mb-10">
                                <!--begin::Label-->
                                <label class="form-label fs-5 fw-semibold mb-3">Attendance Status:</label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <select class="form-control select2" name="atten_status" id="atten_status" multiple>
                                        <option value="Present">Present</option>
                                        <option value="Absent">Absent</option>
                                        <option value="On Leave">On Leave</option>
                                </select>
                                <input type="hidden" name="hidden_atten_status" id="hidden_atten_status" />
                                <!--end::Input-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Row-->
                            <div class="row fv-row mb-15">
                                <!--begin::Label-->
                                <label class="form-label fs-5 fw-semibold mb-3">Attendance Approval Status:</label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <select class="form-control select2" name="atten_approval_status" id="atten_approval_status" multiple>
                                        <option value="Approved">Approved</option>
                                        <option value="Pending">Pending</option>
                                        <option value="Decline">Decline</option>
                                </select>
                                <input type="hidden" name="hidden_approval_status" id="hidden_approval_status" />
                                <!--end::Input-->
                            </div>
                            <!--end::Row-->
                            <!--begin::Actions-->
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-light btn-active-light-primary me-2" id="datatable_attendance_reset_btn">Reset</button>
                                <button type="button" class="btn btn-primary" id="datatable_attendance_filter_btn">Apply</button>
                            </div>
                            <!--end::Actions-->
                    </div>
                    <!--end::Modal body-->
                </div>
                <!--end::Modal content-->
            </div>
            <!--end::Modal dialog-->
        </div>
        <!--end::Modal - Attendance Datatable filter-->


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


        <script>
        $(document).ready(function(){


            //select2 call
            $('.select2').select2({
            placeholder: 'Choose...'
            });

            $('.select2[multiple]').siblings('.select2-container').append('<span class="select-all"></span>');

            $(document).on('click', '.select-all', function (e) {
            e.preventDefault();
            selectAllSelect2($(this).siblings('.selection').find('.select2-search__field'));
            });

            $(document).on("keyup", ".select2-search__field", function (e) {
            e.preventDefault();
            var eventObj = window.event ? event : e;
            if (eventObj.keyCode === 65 && eventObj.ctrlKey)
                selectAllSelect2($(this));
            });


            function selectAllSelect2(that) {

            var selectAll = true;
            var existUnselected = false;
            var id = that.parents("span[class*='select2-container']").siblings('select[multiple]').attr('id');
            var item = $("#" + id);

            item.find("option").each(function (k, v) {
                if (!$(v).prop('selected')) {
                    existUnselected = true;
                    return false;
                }
            });

            selectAll = existUnselected ? selectAll : !selectAll;

            item.find("option").prop('selected', selectAll).trigger('change');
            }
            //select2 call end

            //put vals in hid inputs
            $('#atten_status').change(function(){
                $('#hidden_atten_status').val($('#atten_status').val());
            });
            $('#atten_approval_status').change(function(){
                $('#hidden_approval_status').val($('#atten_approval_status').val());
            });
            //end put vals in hid inputs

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
                    var calendarEl = document.getElementById('kt_calendar_app');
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

            //daterange pick
            // Class definition
            var dtStartDate;
            var dtEndDate;
            var KTApp = function () {

                var createDateRangePickers = function() {
                    // Check if jQuery included
                    if (typeof jQuery == 'undefined') {
                        return;
                    }

                    // Check if daterangepicker included
                    if (typeof $.fn.daterangepicker === 'undefined') {
                        return;
                    }

                    var elements = [].slice.call(document.querySelectorAll('[data-kt-daterangepicker="true"]'));
                    var start = moment();
                    var end = moment();

                    elements.map(function (element) {
                        if (element.getAttribute("data-kt-initialized") === "1") {
                            return;
                        }

                        var display = element.querySelector('div');
                        var attrOpens  = element.hasAttribute('data-kt-daterangepicker-opens') ? element.getAttribute('data-kt-daterangepicker-opens') : 'left';
                        var range = element.getAttribute('data-kt-daterangepicker-range');

                        var cb = function(start, end) {
                            var current = moment();

                            if (display) {
                                if ( current.isSame(start, "day") && current.isSame(end, "day") ) {
                                    display.innerHTML = start.format('D MMM YYYY') + ' - ' + end.format('D MMM YYYY');
                                } else {
                                    display.innerHTML = start.format('D MMM YYYY') + ' - ' + end.format('D MMM YYYY');
                                }
                            }
                            dtStartDate = start.format('YYYY-MM-DD');
                            dtEndDate   = end.format('YYYY-MM-DD');
                        }

                        if ( range === "today" ) {
                            start = moment();
                            end = moment();
                        }

                        $(element).daterangepicker({
                            startDate: start,
                            endDate: end,
                            opens: attrOpens,
                            ranges: {
                            'Today': [moment(), moment()],
                            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                            'This Month': [moment().startOf('month'), moment().endOf('month')],
                            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                            }

                        }, cb);

                        cb(start, end);

                        element.setAttribute("data-kt-initialized", "1");
                        $(elements).on('apply.daterangepicker', function(ev, picker) {
                            $('#hid_date_range').val('Yes');
                            //console.log(dtStartDate + ' - ' + dtEndDate);
                        });
                    });
                }

                return {
                    createInstances: function () {
                        createDateRangePickers();
                    }
                };
            }();

            // Initialize app on document ready
            KTUtil.onDOMContentLoaded(function () {
                KTApp.createInstances();
            });
            //end daterange pick

            //date range filter input for data table
            var datatableStartDate;
            var datatableEndDate;
            var data_tbl_start = moment();
            var data_tbl_end = moment();

            function data_tbl_cb(data_tbl_start, data_tbl_end) {
                $("#kt_daterangepicker_datatable").html(data_tbl_start.format("MMMM D, YYYY") + " - " + data_tbl_end.format("MMMM D, YYYY"));

                datatableStartDate = data_tbl_start.format('YYYY-MM-DD');
                datatableEndDate   = data_tbl_end.format('YYYY-MM-DD');
            }

            $("#kt_daterangepicker_datatable").daterangepicker({
                data_tbl_startDate: data_tbl_start,
                data_tbl_endDate: data_tbl_end,
                ranges: {
                "Today": [moment(), moment()],
                "Yesterday": [moment().subtract(1, "days"), moment().subtract(1, "days")],
                "Last 7 Days": [moment().subtract(6, "days"), moment()],
                "Last 30 Days": [moment().subtract(29, "days"), moment()],
                "This Month": [moment().startOf("month"), moment().endOf("month")],
                "Last Month": [moment().subtract(1, "month").startOf("month"), moment().subtract(1, "month").endOf("month")]
                }
            }, data_tbl_cb);

            data_tbl_cb(data_tbl_start, data_tbl_end);

            $('#kt_daterangepicker_datatable').on('apply.daterangepicker', function(ev, picker) {
                $('#hid_datatable_date_range').val('Yes');
                console.log(datatableStartDate);
                console.log(datatableEndDate);
            });
            //end date range filter input for data table



            //block Ui
            var performance_target = document.querySelector("#performance_card_block_ui_2_target");
            var performanceblockUI = new KTBlockUI(performance_target, {
                message: '<div class="blockui-message"><span class="spinner-border text-primary"></span> Please Wait Fetching Data...</div>',
            });

            var performance_chart_target = document.querySelector("#performance_chart_card_block_ui_2_target");
            var performanceChartblockUI = new KTBlockUI(performance_chart_target, {
                message: '<div class="blockui-message"><span class="spinner-border text-primary"></span> Please Wait Fetching Data...</div>',
            });


            //fetch data hadcount attendance performance data
            function get_performance_data(is_date_range, start_date, end_date) {

                //call ajax
                $.ajax({

                    type: "POST",
                    url: "inc/fetch-data/data-widgets/my-attendance-performance.php",
                    data:{is_date_range:is_date_range,start_date:start_date,end_date:end_date},
                    dataType: "json",
                    beforeSend: function() {
                        performanceblockUI.block();
                    },
                    success: function(data) {

                        if (data.status == "success"){

                            performanceblockUI.release();
                            //show data
                            $("#PerformanceTitle").html(data['PerformanceTitle']);
                            $("#TotalPresents").html(data['TotalPresents']);
                            $("#TotalAbsents").html(data['TotalAbsents']);
                            $("#TotalLeaves").html(data['TotalLeaves']);
                            $("#TotalTardies").html(data['TotalTardies']);
                            $("#TotalEarlyCheckouts").html(data['TotalEarlyCheckouts']);

                        }

                        if (data.status == "error") {
                            $("#performance_card_body").html('<h3 class="text-danger">'+data.message+'</h3>');
                        }

                    }

                });

            }
            get_performance_data('No');


            //fetch chart of attendance performance data
            function get_performance_chart(is_date_range, start_date, end_date){

                $.ajax({

                        url: "inc/fetch-data/data-widgets/get-my-attendance-chart-performance.php",
                        type: 'POST',
                        data:{is_date_range:is_date_range,start_date:start_date,end_date:end_date},
                        dataType: 'json',
                        beforeSend: function() {
                            performanceChartblockUI.block();
                        },
                        success: function(response) {

                            if (response.status == "success"){

                                performanceChartblockUI.release();
                                $("#PerformanceChartTitle").html(response['PerformanceChartTitle']);

                                chartData = response.ChartData;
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
                                    type: 'doughnut2d',
                                    renderAt: 'attendance_chart_render',
                                    width: '100%',
                                    height: '100%',
                                    dataFormat: 'json',
                                    dataSource: {
                                        "chart": chartProperties,
                                        "data": chartData
                                    }
                                });
                                apiChart.render();


                            }

                            if (response.status == "error") {
                                $("#performance_chart_card_body").html('<h3 class="text-danger">'+response.message+'</h3>');
                            }

                        }
                    });

            }
            get_performance_chart('No');


            //start datatable
            function fetch_attendance_datatable(is_date_range, start_date='', end_date='', attendance_status='', attendance_approval_status='') {

                // Start attendance data table
                var KTDatatablesServerSide = function () {
                    // Shared variables
                    var table;
                    var dt;

                    // Private functions
                    var initDatatable = function () {
                        dt = $("#attendance_datatable_1").DataTable({
                            processing: true,
                            serverSide: true,
                            order: [],
                            //stateSave: true,
                            ajax: {
                                url: "inc/fetch-data/data-widgets/my-attendance-datatable.php",
                                type:"POST",
                                data:{is_date_range:is_date_range,start_date:start_date,end_date:end_date,attendance_status:attendance_status,attendance_approval_status:attendance_approval_status}
                            },
                            columns: [
                                { data: 'AttenDate' },
                                { data: 'AttenDay' },
                                { data: 'AttenStatus' },
                                { data: 'Tardy' },
                                { data: 'EarlyCheckOut' },
                                { data: 'ApprovalStatus' },
                                { data: 'Action' },
                            ],
                            columnDefs: [

                                { orderable: false, targets: 6 },

                            ],
                            // Add data-filter attribute
                            createdRow: function (row, data, dataIndex) {
                                //$(row).find('td:eq(2)').attr('data-filter', data.AttenStatus);
                                //$(row).find('td:eq(5)').attr('data-filter', data.ApprovalStatus);
                                var AttenStatusTd = data.AttenStatus;
                                var AttenAppStatusTd = data.ApprovalStatus;
                                switch(AttenStatusTd) {
                                    case "Present":
                                        $(row).find('td:eq(2)').html('<span class="chip success">PRESENT</span>');
                                        break;
                                    case "Absent":
                                        $(row).find('td:eq(2)').html('<span class="chip danger">ABSENT</span>');
                                        break;
                                    case "On Leave":
                                        $(row).find('td:eq(2)').html('<span class="chip warning">ON LEAVE</span>');
                                        break;
                                    case "Holiday":
                                        $(row).find('td:eq(2)').html('<span class="chip info">HOLIDAY</span>');
                                        break;
                                    case "Weekend":
                                        $(row).find('td:eq(2)').html('<span class="chip prup">WEEKEND</span>');
                                        break;
                                }
                                switch(AttenAppStatusTd) {
                                    case "Approved":
                                        $(row).find('td:eq(5)').html('<div class="icon-container third"> <div class="status-badge app"> <div class="status-icon"> <i class="fas fa-thumbs-up"></i> </div><div class="status-text"> <span>APPROVED</span> </div></div></div>');
                                        break;
                                    case "Pending":
                                        $(row).find('td:eq(5)').html('<div class="icon-container third"> <div class="status-badge hold"> <div class="status-icon"> <i class="fas fa-hand-paper"></i> </div><div class="status-text"> <span>PENDING</span> </div></div></div>');
                                        break;
                                    case "Decline":
                                        $(row).find('td:eq(5)').html('<div class="icon-container third"> <div class="status-badge final"> <div class="status-icon"> <i class="fa-regular fa-file-excel"></i> </div><div class="status-text"> <span>DECLINE</span> </div></div></div>');
                                        break;
                                }
                            },
                            "drawCallback": function(res) {
                                //console.log(res.json);
                                var jsondt = res.json;
                                //console.log(jsondt.adt_title);
                                $("#adt_title").html(jsondt.adt_title);
                            },
                            // search: {
                            //     regex: false,
                            //     smart: false
                            // }
                        });

                        table = dt.$;

                        // Re-init functions on every table re-draw -- more info: https://datatables.net/reference/event/draw
                        dt.on('draw', function () {
                            //initToggleToolbar();
                            //toggleToolbars();
                            //handleDeleteRows();
                            //KTMenu.createInstances();
                        });
                    }

                    // Search Datatable --- official docs reference: https://datatables.net/reference/api/search()
                    var handleSearchDatatable = function () {
                        const filterSearch = document.querySelector('[data-kt-attendance-table-search="search"]');
                        filterSearch.addEventListener('keyup', function (e) {
                            dt.search(e.target.value).draw();
                        });
                    }

                    // Public methods
                    return {
                        init: function () {
                            initDatatable();
                            handleSearchDatatable();
                            //initToggleToolbar();
                            //handleFilterDatatable();
                            //handleDeleteRows();
                            //handleResetForm();
                        }
                    }
                }();
                KTDatatablesServerSide.init();

            }
            // //end datatable
            fetch_attendance_datatable('No')




            //when attendance_filter_btn clicked
            $('#attendance_filter_btn').click(function(){

                var hid_date_range = $('#hid_date_range').val();

                if (hid_date_range == 'Yes') {

                    get_performance_data('Yes', dtStartDate, dtEndDate);
                    get_performance_chart('Yes', dtStartDate, dtEndDate);

                }else{

                    swal.fire({
                        title: "Filter Input Error",
                        text: "Select date range to filter attendance data",
                        icon: 'error',
                        allowEscapeKey: false,
                        allowOutsideClick: false
                    });

                }

            });



            //when datatable datatable_attendance_filter_btn clicked
            $('#datatable_attendance_filter_btn').click(function(){

                var hid_datatable_date_range    = $('#hid_datatable_date_range').val();
                var attendance_status           = $('#hidden_atten_status').val();
                var attendance_approval_status  = $('#hidden_approval_status').val();

                if (hid_datatable_date_range == 'Yes' && attendance_status !='' && attendance_approval_status !='') {

                    $('#attendance_datatable_1').DataTable().destroy();
                    fetch_attendance_datatable('Yes', datatableStartDate, datatableEndDate, attendance_status, attendance_approval_status);
                    $("#datatable_attendance_filter_modal").modal('hide');

                }else{

                    swal.fire({
                        title: "Filter Input Error",
                        text: "Some filters are missing please select all filter options",
                        icon: 'error',
                        allowEscapeKey: false,
                        allowOutsideClick: false
                    })
                }

            });
            //when datatable datatable_attendance_filter_btn clicked

            //when datatable datatable_attendance_reset_btn clicked
            $('#datatable_attendance_reset_btn').click(function(){

                $('#attendance_datatable_1').DataTable().destroy();
                fetch_attendance_datatable('No')
                $("#datatable_attendance_filter_modal").modal('hide');

            });
            //when datatable datatable_attendance_reset_btn clicked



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
                var attendance_id = $(this).attr("data-id");
                var user_id = "{$user_id}"
                fetch_single_attendance_details(attendance_id, user_id);
            });

        });
        </script>



    HTML;

}

echo json_encode($output);


?>

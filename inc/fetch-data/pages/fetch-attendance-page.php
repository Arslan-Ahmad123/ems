<?php
//fetch-attendance-page.php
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
                            <h1 class="d-flex align-items-center text-dark fw-bold my-1 fs-3">Employees - Attendance Record</h1>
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


    if (module_permission($conn, 'read_col', 'Attendance Module')) {

        $companies_list = fill_companies_list_with_id($conn);

        $full_name = get_emp_data($conn, $_SESSION['UseriD'], 'full_name');

        $output = <<<HTML

            <!--begin::Toolbar-->
            <div class="toolbar" id="kt_toolbar">
                <!--begin::Container-->
                <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                    <!--begin::Page title-->
                    <div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center me-3 flex-wrap mb-5 mb-lg-0 lh-1">
                        <!--begin::Title-->
                        <h1 class="d-flex align-items-center text-dark fw-bold my-1 fs-3">Employees - Attendance Record</h1>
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

                    <!--begin::Row Main Card-->
                    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">

                        <div class="col-xxl-12">

                            <!--begin::card-->
                            <div class="card shadow-lg rounded">
                                <!--begin::Header-->
                                <div class="card-header position-relative py-0 border-bottom-2">
                                    <h3 class="card-title align-items-start flex-column">
                                        <span class="card-label fw-bold text-dark">Select employee to get attendance record</span>
                                    </h3>
                                    <!--begin::Toolbar-->
                                    <div class="card-toolbar">
                                        <a href="javascript:void(0)" type="button" class="btn btn-primary border border-rounded" id="take_atten_btn">Take Attendance</a>
                                    </div>
                                    <!--end::Toolbar-->
                                </div>
                                <!--end::Header-->
                                <!--begin::Body-->
                                <div class="card-body pb-3">

                                    <div class="row">

                                        <div class="col-lg-4">
                                            <!--begin::Label-->
                                            <label class="required fs-6 fw-semibold mb-2">Select Company:</label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                                <select class="form-select" name="company_name" id="company_name">
                                                    <option value="">Choose</option>
                                                    {$companies_list}
                                                </select>
                                                <input type="hidden" name="hid_company_name" id="hid_company_name" value="">
                                            <!--end::Input-->
                                        </div>

                                        <div class="col-lg-4">
                                            <!--begin::Label-->
                                            <label class="required fs-6 fw-semibold mb-2">Select Employee:</label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                                <select class="form-select" name="atten_employee_id" id="atten_employee_id" disabled>
                                                    <option value="">Choose</option>
                                                </select>
                                                <input type="hidden" name="hid_atten_employee_id" id="hid_atten_employee_id" value="">
                                            <!--end::Input-->
                                        </div>

                                        <div class="col-lg-4">
                                            <!--begin::Label-->
                                            <label class="required fs-6 fw-semibold mb-2">Select Month:</label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                                <select class="form-select" name="atten_month_year" id="atten_month_year" disabled>
                                                    <option value="">Choose</option>
                                                </select>
                                                <input type="hidden" name="hid_atten_month_year" id="hid_atten_month_year" value="">
                                            <!--end::Input-->
                                        </div>



                                    </div>

                                    <div class="d-flex justify-content-center mt-4">
                                        <button class="btn btn-info" id="atten_filter_btn">Filter Data ↓</button>
                                    </div>

                                </div>
                                <!--end: Card Body-->
                            </div>
                            <!--end::card-->

                        </div>

                    </div>
                    <!--end::Row Main Card-->

                    <!--begin::Attendance performance Card-->
                    <div class="row g-5 g-xl-10 d-none" id="atten_per_card">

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
                                    <div class="d-flex align-items-center bg-light-info rounded p-5 mb-7">
                                        <!--begin::Svg Icon | path: icons/duotune/abstract/abs027.svg-->
                                        <span class="svg-icon svg-icon-success svg-icon-1 me-5">
                                            <i class="bi bi-person-check fs-1 text-info"></i>
                                        </span>
                                        <!--end::Svg Icon-->
                                        <!--begin::Title-->
                                        <div class="flex-grow-1 me-2">
                                            <a href="javascript:void(0)" class="fw-bold text-gray-800 text-hover-info fs-6">Total Weekends</a>
                                        </div>
                                        <!--end::Title-->
                                        <!--begin::Lable-->
                                        <span class="fw-bolder fs-2x text-info py-1" id="TotalWeekends"></span>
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
                                    <div class="d-flex align-items-center bg-light-info rounded p-5 mb-7">
                                        <!--begin::Svg Icon | path: icons/duotune/abstract/abs027.svg-->
                                        <span class="svg-icon svg-icon-success svg-icon-1 me-5">
                                            <i class="bi bi-person-check fs-1 text-info"></i>
                                        </span>
                                        <!--end::Svg Icon-->
                                        <!--begin::Title-->
                                        <div class="flex-grow-1 me-2">
                                            <a href="javascript:void(0)" class="fw-bold text-gray-800 text-hover-info fs-6">Total Holidays</a>
                                        </div>
                                        <!--end::Title-->
                                        <!--begin::Lable-->
                                        <span class="fw-bolder fs-2x text-info py-1" id="TotalHolidays"></span>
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
                    <!--end::Attendance performance Card-->


                    <!--begin::Attendance Datatable-->
                    <div class="row g-5 g-xl-8 mb-5 d-none" id="atten_datagrid">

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
                                                    <input type="text" data-kt-attendance-table-search="search" class="form-control w-250px ps-15" placeholder="Search..." />
                                                </div>
                                                <!--end::Search-->
                                            </div>
                                            <!--end::Wrapper-->
                                            <!--begin::Datatable-->
                                            <div class="dt-container2">
                                            <table id="attendance_datatable_1" class="table" style="text-shadow: 0px 0px 1px #000;">
                                                <thead class="pt-2">
                                                    <tr class="fw-bold fs-8 text-uppercase">
                                                        <th class="rounded-start ps-4">Atten iD</th>
                                                        <th>Date</th>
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
                    <!--end::Attendance Datatable-->


                    <!--begin::Attendance Calendar-->
                    <div class="row gy-0 gx-10 d-none" id="atten_calendar">
                        <!--begin::Col-->
                        <div class="col-xl-12">
                            <!--begin::Card-->
                            <div class="card shadow-lg">
                                <!--begin::Card header-->
                                <div class="card-header position-relative py-0 border-bottom-2">
                                    <h2 class="card-title align-items-start flex-column">Attendance by Calendar View
                                    <span class="text-muted mt-1 fw-semibold fs-8">Overall Attendance Calendar Use Month Navigation For Attendance Overview</span>
                                    </h2>
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body">
                                    <!--begin::Calendar-->
                                    <div id="kt_atten_calendar_app"></div>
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
            <div class="modal fade" id="ext_atten_approval_modal" tabindex="-1" aria-hidden="true">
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
                            <form id="ext_atten_approval_form" class="form">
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
                                        <select class="form-select" name="atten_approve_status" id="atten_approve_status" required>
                                            <option value="">Select status...</option>
                                            <option value="Approved">Approved</option>
                                            <option value="Decline">Decline</option>
                                        </select>
                                </div>
                                <!--end::Input group-->

                                <!--begin::Input group-->
                                <div class="ext_attendee_decline_remarks_div d-none">
                                    <div class="d-flex flex-column mb-8">
                                        <label class="fs-6 fw-semibold mb-2 required">Decline Remarks / Note</label>
                                        <textarea class="form-control form-control-solid" rows="3" name="decline_remarks" id="decline_remarks" placeholder="Enter your decline notes or remarks"></textarea>
                                    </div>
                                </div>
                                <!--end::Input group-->

                                <input type="hidden" name="atten_approved_by" id="atten_approved_by" value="{$full_name}">
                                <input type="hidden" name="app_atten_id" id="app_atten_id">

                                <!--begin::Actions-->
                                <div class="text-center">
                                    <button type="submit" id="ext_atten_approve_modal_submit" class="btn btn-primary">Submit</button>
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


            <!--begin::Modal - Attendance edit modal-->
            <div class="modal fade" id="ext_atten_edit_modal" tabindex="-1" aria-hidden="true">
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
                            <form id="ext_atten_edit_form" class="form">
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
                                        <select class="form-select" name="atten_edit_status" id="atten_edit_status" required>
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
                                <div class="edit_atten_present_ip_div d-none">

                                    <!--begin::Input group-->
                                    <div class="row mb-3">

                                        <div class="col-lg-4">

                                            <label class="fs-6 fw-semibold mb-2">Select Work Type</label>
                                            <select class="form-select" name="atten_edit_work_type" id="atten_edit_work_type">
                                                <option value="">Select Work Type..</option>
                                                <option value="OnBoard">OnBoard</option>
                                                <option value="WFH">WFH(Work From Home)</option>
                                                <option value="OnField">OnField</option>
                                            </select>

                                        </div>

                                        <div class="col-lg-4">

                                            <label class="fs-6 fw-semibold mb-2">Atten Date Check-in</label>
                                            <input type="date" class="form-control" name="edit_atten_date" id="edit_atten_date">

                                        </div>

                                        <div class="col-lg-4">

                                            <label class="fs-6 fw-semibold mb-2">Atten Date Check-out</label>
                                            <input type="date" class="form-control" name="edit_atten_date_check_out" id="edit_atten_date_check_out">

                                        </div>


                                    </div>
                                    <!--end::Input group-->


                                    <!--begin::Input group-->
                                    <div class="row mb-3">

                                        <div class="col-lg-6">
                                            <label class="fs-6 fw-semibold mb-2">Check-in Time</label>
                                            <input type="text" class="form-control" name="edit_check_in_t" id="edit_check_in_t">
                                        </div>

                                        <div class="col-lg-6">

                                            <label class="fs-6 fw-semibold mb-2">Select Tardy</label>
                                            <select class="form-select" name="atten_edit_tardy" id="atten_edit_tardy">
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
                                            <input type="text" class="form-control" name="edit_check_out_t" id="edit_check_out_t">

                                        </div>

                                        <div class="col-lg-6">

                                            <label class="fs-6 fw-semibold mb-2">Select Early-checkout</label>
                                            <select class="form-select" name="atten_edit_early_checkout" id="atten_edit_early_checkout">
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
                                            <select class="form-select" name="atten_edit_break_status" id="atten_edit_break_status">
                                                <option value="">Choose</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>

                                        </div>

                                        <div class="col-lg-4 breaktiming d-none">

                                            <label class="fs-6 fw-semibold mb-2">Break-in Time</label>
                                            <input type="text" class="form-control" name="edit_break_start_time" id="edit_break_start_time">

                                        </div>
                                        <div class="col-lg-4 breaktiming d-none">

                                            <label class="fs-6 fw-semibold mb-2">Break-out Time</label>
                                            <input type="text" class="form-control" name="edit_break_end_time" id="edit_break_end_time">

                                        </div>


                                    </div>
                                    <!--end::Input group-->



                                    <div class="d-flex flex-column mb-8">
                                        <label class="fs-6 fw-semibold mb-2">Remarks / Note</label>
                                        <textarea class="form-control form-control-solid" rows="3" name="atten_edit_attendee_remarks" id="atten_edit_attendee_remarks" placeholder="Enter your notes or remarks"></textarea>
                                    </div>




                                </div>
                                <!--end::Inputs of present group-->

                                <!--begin::Inputs of On Leave group-->
                                <div class="edit_atten_onleave_ip_div d-none">

                                    <!--begin::Input group-->
                                    <div class="row mb-3">

                                        <div class="col-lg-4">
                                            <label class="fs-6 fw-semibold mb-2">Select Leave Type</label>
                                            <select class="form-select" name="atten_edit_leave_type" id="atten_edit_leave_type">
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
                                            <select class="form-select" name="atten_edit_paid_leave" id="atten_edit_paid_leave">
                                                <option value="">Choose...</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>
                                        </div>

                                        <div class="col-lg-4">

                                            <label class="fs-6 fw-semibold mb-2">Atten Date</label>
                                            <input type="date" class="form-control" name="edit_leave_atten_date" id="edit_leave_atten_date">

                                        </div>

                                    </div>
                                    <!--end::Input group-->


                                    <div class="d-flex flex-column mb-8">
                                        <label class="fs-6 fw-semibold mb-2">Leave Remarks / Note</label>
                                        <textarea class="form-control form-control-solid" rows="3" name="atten_edit_leave_remarks" id="atten_edit_leave_remarks" placeholder="Enter your notes or remarks"></textarea>
                                    </div>



                                </div>
                                <!--end::Inputs of On Leave  group-->

                                <!--begin::Inputs of absent group-->
                                <div class="edit_atten_absent_ip_div d-none">


                                    <!--begin::Input group-->
                                    <div class="row mb-3">

                                        <div class="col-lg-6">

                                            <label class="fs-6 fw-semibold mb-2">Atten Date</label>
                                            <input type="date" class="form-control" name="edit_absent_atten_date" id="edit_absent_atten_date">

                                        </div>

                                    </div>
                                    <!--end::Input group-->



                                    <div class="d-flex flex-column mb-8">
                                        <label class="fs-6 fw-semibold mb-2">Remarks / Note</label>
                                        <textarea class="form-control form-control-solid" rows="3" name="atten_edit_absent_attendee_remarks" id="atten_edit_absent_attendee_remarks" placeholder="Enter your notes or remarks"></textarea>
                                    </div>

                                </div>
                                <!--end::Inputs of absent group-->

                                <!--begin::Inputs of weekend group-->
                                <div class="edit_atten_weekend_ip_div d-none">

                                    <!--begin::Input group-->
                                    <div class="row mb-3">

                                        <div class="col-lg-6">

                                            <label class="fs-6 fw-semibold mb-2">Atten Date</label>
                                            <input type="date" class="form-control" name="edit_weekend_atten_date" id="edit_weekend_atten_date">

                                        </div>


                                    </div>
                                    <!--end::Input group-->

                                    <div class="d-flex flex-column mb-8">
                                        <label class="fs-6 fw-semibold mb-2">Remarks / Note</label>
                                        <textarea class="form-control form-control-solid" rows="3" name="atten_edit_weekend_attendee_remarks" id="atten_edit_weekend_attendee_remarks" placeholder="Enter your notes or remarks"></textarea>
                                    </div>


                                </div>
                                <!--end::Inputs of weekend group-->

                                <!--begin::Inputs of Holiday group-->
                                <div class="edit_atten_holiday_ip_div d-none">

                                    <!--begin::Input group-->
                                    <div class="row mb-3">


                                        <div class="col-lg-4">

                                            <label class="fs-6 fw-semibold mb-2">Holiday Name</label>
                                            <input type="text" class="form-control" name="edit_atten_holiday_name" id="edit_atten_holiday_name">

                                        </div>

                                        <div class="col-lg-4">

                                            <label class="fs-6 fw-semibold mb-2">Paid Holiday?</label>
                                            <select class="form-select" name="atten_edit_paid_holiday" id="atten_edit_paid_holiday">
                                                <option value="">Choose</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>

                                        </div>


                                        <div class="col-lg-4">

                                            <label class="fs-6 fw-semibold mb-2">Atten Date</label>
                                            <input type="date" class="form-control" name="edit_atten_holiday_date" id="edit_atten_holiday_date">

                                        </div>


                                    </div>
                                    <!--end::Input group-->

                                    <div class="d-flex flex-column mb-8">
                                        <label class="fs-6 fw-semibold mb-2">Remarks / Note</label>
                                        <textarea class="form-control form-control-solid" rows="3" name="atten_edit_holiday_attendee_remarks" id="atten_edit_holiday_attendee_remarks" placeholder="Enter your notes or remarks"></textarea>
                                    </div>



                                </div>
                                <!--end::Inputs of Holiday group-->


                                <input type="hidden" name="atten_edit_by" id="atten_edit_by" value="{$full_name}">
                                <input type="hidden" name="edit_atten_id" id="edit_atten_id">

                                <!--begin::Actions-->
                                <div class="text-center">
                                    <button type="submit" id="ext_atten_edit_modal_submit" class="btn btn-primary">Submit</button>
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



            <!--begin::Modal - Attendance take modal-->
            <div class="modal fade" id="ext_atten_take_modal" tabindex="-1" aria-hidden="true">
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
                            <form id="ext_atten_take_form" class="form">
                                <!--begin::Heading-->
                                <div class="mb-13 text-center">
                                    <!--begin::Title-->
                                    <h1 class="mb-3">Add New Attendance</h1>
                                    <!--end::Title-->
                                </div>
                                <!--end::Heading-->


                                <div class="row mb-3">

                                    <div class="col-lg-5">
                                        <label class="fs-6 fw-semibold mb-2 required">Select Employee</label>
                                        <select class="form-select" name="atten_take_emp_name" id="atten_take_emp_name" required>
                                            <option value="">Select Employee</option>
                                        </select>
                                    </div>

                                    <div class="col-lg-3">

                                        <label class="fs-6 fw-semibold mb-2 required">Atten Date</label>
                                        <input type="date" class="form-control" name="take_atten_date" id="take_atten_date" required>

                                    </div>

                                    <div class="col-lg-4">

                                        <label class="fs-6 fw-semibold mb-2 required">Select Status</label>
                                        <select class="form-select" name="atten_take_status" id="atten_take_status" required>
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
                                <div class="take_atten_present_ip_div d-none">

                                    <!--begin::Input group-->
                                    <div class="row mb-3">

                                        <div class="col-lg-6">

                                            <label class="fs-6 fw-semibold mb-2">Select Work Type</label>
                                            <select class="form-select" name="atten_take_work_type" id="atten_take_work_type">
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
                                            <input type="text" class="form-control" name="take_check_in_t" id="take_check_in_t">
                                        </div>

                                        <div class="col-lg-6">

                                            <label class="fs-6 fw-semibold mb-2">Select Tardy</label>
                                            <select class="form-select" name="atten_take_tardy" id="atten_take_tardy">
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
                                            <input type="date" class="form-control" name="take_atten_date_check_out" id="take_atten_date_check_out">

                                        </div>


                                        <div class="col-lg-3">

                                            <label class="fs-6 fw-semibold mb-2">Check-out Time</label>
                                            <input type="text" class="form-control" name="take_check_out_t" id="take_check_out_t">

                                        </div>

                                        <div class="col-lg-5">

                                            <label class="fs-6 fw-semibold mb-2">Select Early-checkout</label>
                                            <select class="form-select" name="atten_take_early_checkout" id="atten_take_early_checkout">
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
                                            <select class="form-select" name="atten_take_break_status" id="atten_take_break_status">
                                                <option value="">Choose</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>

                                        </div>

                                        <div class="col-lg-4 take-breaktiming d-none">

                                            <label class="fs-6 fw-semibold mb-2">Break-in Time</label>
                                            <input type="text" class="form-control" name="take_break_start_time" id="take_break_start_time">

                                        </div>
                                        <div class="col-lg-4 take-breaktiming d-none">

                                            <label class="fs-6 fw-semibold mb-2">Break-out Time</label>
                                            <input type="text" class="form-control" name="take_break_end_time" id="take_break_end_time">

                                        </div>


                                    </div>
                                    <!--end::Input group-->



                                    <div class="d-flex flex-column mb-8">
                                        <label class="fs-6 fw-semibold mb-2">Remarks / Note</label>
                                        <textarea class="form-control form-control-solid" rows="3" name="atten_take_attendee_remarks" id="atten_take_attendee_remarks" placeholder="Enter your notes or remarks"></textarea>
                                    </div>




                                </div>
                                <!--end::Inputs of present group-->

                                <!--begin::Inputs of On Leave group-->
                                <div class="take_atten_onleave_ip_div d-none">

                                    <!--begin::Input group-->
                                    <div class="row mb-3">

                                        <div class="col-lg-6">
                                            <label class="fs-6 fw-semibold mb-2">Select Leave Type</label>
                                            <select class="form-select" name="atten_take_leave_type" id="atten_take_leave_type">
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
                                            <select class="form-select" name="atten_take_paid_leave" id="atten_take_paid_leave">
                                                <option value="">Choose...</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>
                                        </div>

                                    </div>
                                    <!--end::Input group-->


                                    <div class="d-flex flex-column mb-8">
                                        <label class="fs-6 fw-semibold mb-2">Leave Remarks / Note</label>
                                        <textarea class="form-control form-control-solid" rows="3" name="atten_take_leave_remarks" id="atten_take_leave_remarks" placeholder="Enter your notes or remarks"></textarea>
                                    </div>



                                </div>
                                <!--end::Inputs of On Leave  group-->

                                <!--begin::Inputs of absent group-->
                                <div class="take_atten_absent_ip_div d-none">

                                    <div class="d-flex flex-column mb-8">
                                        <label class="fs-6 fw-semibold mb-2">Remarks / Note</label>
                                        <textarea class="form-control form-control-solid" rows="3" name="atten_take_absent_attendee_remarks" id="atten_take_absent_attendee_remarks" placeholder="Enter your notes or remarks"></textarea>
                                    </div>

                                </div>
                                <!--end::Inputs of absent group-->

                                <!--begin::Inputs of weekend group-->
                                <div class="take_atten_weekend_ip_div d-none">


                                    <div class="d-flex flex-column mb-8">
                                        <label class="fs-6 fw-semibold mb-2">Remarks / Note</label>
                                        <textarea class="form-control form-control-solid" rows="3" name="atten_take_weekend_attendee_remarks" id="atten_take_weekend_attendee_remarks" placeholder="Enter your notes or remarks"></textarea>
                                    </div>


                                </div>
                                <!--end::Inputs of weekend group-->

                                <!--begin::Inputs of Holiday group-->
                                <div class="take_atten_holiday_ip_div d-none">

                                    <!--begin::Input group-->
                                    <div class="row mb-3">


                                        <div class="col-lg-6">

                                            <label class="fs-6 fw-semibold mb-2">Holiday Name</label>
                                            <input type="text" class="form-control" name="take_atten_holiday_name" id="take_atten_holiday_name">

                                        </div>

                                        <div class="col-lg-6">

                                            <label class="fs-6 fw-semibold mb-2">Paid Holiday?</label>
                                            <select class="form-select" name="atten_take_paid_holiday" id="atten_take_paid_holiday">
                                                <option value="">Choose</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>

                                        </div>


                                    </div>
                                    <!--end::Input group-->

                                    <div class="d-flex flex-column mb-8">
                                        <label class="fs-6 fw-semibold mb-2">Remarks / Note</label>
                                        <textarea class="form-control form-control-solid" rows="3" name="atten_take_holiday_attendee_remarks" id="atten_take_holiday_attendee_remarks" placeholder="Enter your notes or remarks"></textarea>
                                    </div>



                                </div>
                                <!--end::Inputs of Holiday group-->

                                <input type="hidden" name="atten_taken_by" id="atten_taken_by" value="{$full_name}">

                                <!--begin::Actions-->
                                <div class="text-center">
                                    <button type="submit" id="ext_atten_taken_modal_submit" class="btn btn-primary">Submit</button>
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



            <!--begin::Modal - Calendar data modal-->
            <div class="modal fade" id="kt_atten_modal_view_event" tabindex="-1" aria-hidden="true">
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


            <script>
                $(document).ready(function(){

                    //on change on company
                    $('#company_name').on('change', function() {

                        //get the company id
                        var company_id = $(this).val();

                        //set employee and month year to empty value
                        $("#atten_employee_id option[value='']").prop('selected', true);
                        $("#atten_month_year option[value='']").prop('selected', true);

                        //disabled inputs
                        $('#atten_employee_id').attr('disabled', 'disabled');
                        $('#atten_month_year').attr('disabled', 'disabled');


                        if (company_id == '') {

                            $('#atten_employee_id').attr('disabled', 'disabled');
                            $('#atten_month_year').attr('disabled', 'disabled');

                        }else{

                            var action = 'fetch_emp_list';
                            //call ajax
                            $.ajax({

                                method: 'POST',
                                data: {company_id:company_id,action:action},
                                url: 'inc/actions/events/dropdown/fetch-atten-page-filter-options.php',
                                dataType: 'json',
                                success: function(data){

                                    if (data.status == "success") {

                                        $('#atten_employee_id').removeAttr('disabled');
                                        $('#atten_employee_id').html(data.emp_list);
                                    }

                                    if (data.status == "error") {

                                        swal.fire(data.status, data.message, data.status);

                                    }



                                }

                            });

                        }

                    });

                    //on change on emp list
                    $('#atten_employee_id').on('change', function() {

                        //get the emp id
                        var emp_id = $(this).val();
                        //set month year to empty value
                        $("#atten_month_year option[value='']").prop('selected', true);

                        $('#atten_month_year').attr('disabled', 'disabled');

                        if (emp_id == '') {

                            $('#atten_month_year').attr('disabled', 'disabled');

                        }else{

                            var action = 'fetch_month_year';
                            //call ajax
                            $.ajax({

                                method: 'POST',
                                data: {emp_id:emp_id,action:action},
                                url: 'inc/actions/events/dropdown/fetch-atten-page-filter-options.php',
                                dataType: 'json',
                                success: function(data){

                                    if (data.status == "success") {

                                        $('#atten_month_year').removeAttr('disabled');
                                        $('#atten_month_year').html(data.monthyear_list);
                                    }

                                    if (data.status == "error") {

                                        swal.fire(data.status, data.message, data.status);

                                    }



                                }

                            });

                        }

                    });

                    //put vals in hid inputs
                    $('#company_name').change(function(){
                        $('#hid_company_name').val($('#company_name').val());
                    });
                    $('#atten_employee_id').change(function(){
                        $('#hid_atten_employee_id').val($('#atten_employee_id').val());
                    });
                    $('#atten_month_year').change(function(){
                        $('#hid_atten_month_year').val($('#atten_month_year').val());
                    });
                    //end put vals in hid inputs


                    //when atten_filter_btn clicked
                    $('#atten_filter_btn').click(function(){

                        var hid_company_name = $('#hid_company_name').val();
                        var hid_employee_id  = $('#hid_atten_employee_id').val();
                        var hid_month_year   = $('#hid_atten_month_year').val();

                        $("#atten_per_card").addClass("d-none");
                        $("#atten_datagrid").addClass("d-none");

                        if (hid_company_name != '' && hid_employee_id != '' && hid_month_year != '') {

                            get_emp_performance_data(hid_employee_id, hid_month_year);
                            get_performance_chart(hid_employee_id, hid_month_year);
                            $('#attendance_datatable_1').DataTable().destroy();
                            fetch_attendance_datatable(hid_employee_id, hid_month_year);
                            fetch_attendance_calender(hid_employee_id);

                        }else{

                            swal.fire({
                                title: "Filter Inputs Error",
                                text: "Please Select Company, Employee and Attendance Month to fetch the data",
                                icon: 'error',
                                allowEscapeKey: false,
                                allowOutsideClick: false
                            });

                        }

                    });


                    //fetch data hadcount attendance performance data
                    function get_emp_performance_data(emp_uid, atten_monthyear) {

                        //call ajax
                        $.ajax({

                            type: "POST",
                            url: "inc/fetch-data/data-widgets/get-emp-performance-data.php",
                            data:{emp_uid:emp_uid,atten_monthyear:atten_monthyear},
                            dataType: "json",
                            beforeSend: function() {
                                $("#PerformanceTitle").empty();
                                $("#TotalPresents").empty();
                                $("#TotalWeekends").empty();
                                $("#TotalAbsents").empty();
                                $("#TotalLeaves").empty();
                                $("#TotalHolidays").empty();
                                $("#TotalTardies").empty();
                                $("#TotalEarlyCheckouts").empty();
                            },
                            success: function(data) {

                                if (data.status == "success"){

                                    //show data
                                    $("#PerformanceTitle").html(data['PerformanceTitle']);
                                    $("#TotalPresents").html(data['TotalPresents']);
                                    $("#TotalWeekends").html(data['TotalWeekends']);
                                    $("#TotalAbsents").html(data['TotalAbsents']);
                                    $("#TotalLeaves").html(data['TotalLeaves']);
                                    $("#TotalHolidays").html(data['TotalHolidays']);
                                    $("#TotalTardies").html(data['TotalTardies']);
                                    $("#TotalEarlyCheckouts").html(data['TotalEarlyCheckouts']);

                                    $("#atten_per_card").removeClass("d-none");

                                }

                                if (data.status == "error") {
                                    $("#performance_card_body").html('<h3 class="text-danger">'+data.message+'</h3>');
                                }

                            }

                        });

                    }

                    //fetch chart of attendance performance data
                    function get_performance_chart(emp_uid, atten_monthyear){

                        $.ajax({

                                url: "inc/fetch-data/data-widgets/get-emp-chart-performance.php",
                                type: 'POST',
                                data:{emp_uid:emp_uid,atten_monthyear:atten_monthyear},
                                dataType: 'json',
                                success: function(response) {

                                    if (response.status == "success"){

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


                    //start datatable
                    function fetch_attendance_datatable(emp_uid, atten_monthyear) {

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
                                    pageLength: 50,
                                    order: [],
                                    //stateSave: true,
                                    ajax: {
                                        url: "inc/fetch-data/data-widgets/get-emp-attendance-datatable.php",
                                        type:"POST",
                                        data:{emp_uid:emp_uid,atten_monthyear:atten_monthyear}
                                    },
                                    columns: [
                                        { data: 'AtteniD' },
                                        { data: 'AttenDate' },
                                        { data: 'AttenDay' },
                                        { data: 'AttenStatus' },
                                        { data: 'Tardy' },
                                        { data: 'EarlyCheckOut' },
                                        { data: 'ApprovalStatus' },
                                        { data: 'Action' },
                                    ],
                                    columnDefs: [

                                        { orderable: false, targets: 7 },

                                    ],
                                    // Add data-filter attribute
                                    createdRow: function (row, data, dataIndex) {
                                        //$(row).find('td:eq(2)').attr('data-filter', data.AttenStatus);
                                        //$(row).find('td:eq(5)').attr('data-filter', data.ApprovalStatus);
                                        var AttenStatusTd = data.AttenStatus;
                                        var AttenAppStatusTd = data.ApprovalStatus;
                                        switch(AttenStatusTd) {
                                            case "Present":
                                                $(row).find('td:eq(3)').html('<span class="chip success">PRESENT</span>');
                                                break;
                                            case "Absent":
                                                $(row).find('td:eq(3)').html('<span class="chip danger">ABSENT</span>');
                                                break;
                                            case "On Leave":
                                                $(row).find('td:eq(3)').html('<span class="chip warning">ON LEAVE</span>');
                                                break;
                                            case "Holiday":
                                                $(row).find('td:eq(3)').html('<span class="chip info">HOLIDAY</span>');
                                                break;
                                            case "Weekend":
                                                $(row).find('td:eq(3)').html('<span class="chip prup">WEEKEND</span>');
                                                break;
                                        }
                                        switch(AttenAppStatusTd) {
                                            case "Approved":
                                                $(row).find('td:eq(6)').html('<div class="icon-container third"> <div class="status-badge app"> <div class="status-icon"> <i class="fas fa-thumbs-up"></i> </div><div class="status-text"> <span>APPROVED</span> </div></div></div>');
                                                break;
                                            case "Pending":
                                                $(row).find('td:eq(6)').html('<div class="icon-container third"> <div class="status-badge hold"> <div class="status-icon"> <i class="fas fa-hand-paper"></i> </div><div class="status-text"> <span>PENDING</span> </div></div></div>');
                                                break;
                                            case "Decline":
                                                $(row).find('td:eq(6)').html('<div class="icon-container third"> <div class="status-badge final"> <div class="status-icon"> <i class="fa-regular fa-file-excel"></i> </div><div class="status-text"> <span>DECLINE</span> </div></div></div>');
                                                break;
                                        }
                                    },
                                    "drawCallback": function(res) {
                                        //console.log(res.json);
                                        var jsondt = res.json;
                                        //console.log(jsondt.adt_title);
                                        $("#adt_title").html(jsondt.adt_title);
                                        $("#atten_datagrid").removeClass("d-none");
                                        $("#atten_calendar").removeClass("d-none");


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

                    //call attendance single details modal
                    $(document).on('click', '.view-atten-details', function(){
                        var attendance_id = $(this).attr("data-attenid");
                        var user_id = $(this).attr("data-userid");
                        fetch_single_attendance_details(attendance_id, user_id);
                    });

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
                    //end get single attendance details modal

                    //attendance approval system

                    //call attendance approval modal
                    $(document).on('click', '.ext-approve-atten', function(){
                        var ext_atten_id = $(this).attr("data-extattenid");
                        $('#app_atten_id').val(ext_atten_id);
                        $('#ext_atten_approval_modal').modal('show');
                    });
                    //end call attendance approval modal

                    //setting up required props on approval form
                    $(document).on('change', '#atten_approve_status', function(){

                        if (this.value == 'Approved') {
                            $(".ext_attendee_decline_remarks_div").addClass("d-none");
                            $("#decline_remarks").prop('required',false);
                        }

                        if (this.value == 'Decline') {
                            $(".ext_attendee_decline_remarks_div").removeClass("d-none");
                            $("#decline_remarks").prop('required',true);
                        }

                    });
                    //end setting up required props on approval form


                    //Process approval Form
                    $(document).on("submit", "#ext_atten_approval_form", function (event) {

                        event.preventDefault();
                        event.stopImmediatePropagation();
                        var attendataTable = $('#attendance_datatable_1').DataTable();
                        var form = jQuery(this);
                        //ajax call
                        jQuery.ajax({
                            url: 'inc/actions/forms/process-atten-approval-form.php',
                            data: form.serialize(),
                            type: 'POST',
                            dataType: 'JSON',
                            beforeSend: function() {
                                $('#atten_approve_modal_submit').attr('disabled', 'disabled');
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
                                $('#atten_approve_modal_submit').attr('disabled', false);

                                if (data.status == "success") {
                                    swal.fire({
                                        title: "Attendence approval status updated successfully",
                                        text: data.message,
                                        icon: 'info',
                                        allowEscapeKey: false,
                                        allowOutsideClick: false
                                    }).then(function() {
                                        $("#ext_atten_approval_form")[0].reset()
                                        attendataTable.ajax.reload( null, false );
                                        $('#ext_atten_approval_modal').modal('hide');
                                    });
                                }


                            }
                        }); //end ajax call

                        return false;

                    });
                    //End process approval Form


                    //end attendance approval system


                    //attendance edit system

                    //call attendance edit modal
                    $(document).on('click', '.ext-edit-atten', function(event){

                        event.preventDefault();
                        event.stopImmediatePropagation();

                        var attendance_id = $(this).attr("data-extattenid");
                        $('#edit_atten_id').val(attendance_id);
                        $("#ext_atten_edit_form")[0].reset()

                        //call ajax
                        $.ajax({

                            method: 'POST',
                            data: {attendance_id:attendance_id},
                            url: 'inc/fetch-data/modals/fetch-attendance-details-for-edit.php',
                            dataType: 'json',
                            success: function(response){

                                var atten_status = response.atten_edit_atten_status;

                                if (atten_status == 'Present') {

                                    $("#atten_edit_status option[value='Present']").prop('selected', true);

                                    $(".edit_atten_present_ip_div").removeClass("d-none");

                                    //hide other
                                    $(".edit_atten_onleave_ip_div").addClass("d-none");
                                    $(".edit_atten_absent_ip_div").addClass("d-none");
                                    $(".edit_atten_weekend_ip_div").addClass("d-none");
                                    $(".edit_atten_holiday_ip_div").addClass("d-none");

                                    if (response.edit_break_status == "Yes") {

                                        $("#atten_edit_break_status option[value='Yes']").prop('selected', true);
                                        $(".breaktiming").removeClass("d-none");
                                        $("#edit_break_start_time").prop('required',true);
                                        $("#edit_break_end_time").prop('required',true);
                                    }

                                    if (response.edit_break_status == "No") {

                                        $("#atten_edit_break_status option[value='No']").prop('selected', true);
                                        $(".breaktiming").addClass("d-none");
                                        $("#edit_break_start_time").prop('required',false);
                                        $("#edit_break_end_time").prop('required',false);
                                        $("#edit_break_start_time").val('');
                                        $("#edit_break_end_time").val('');
                                    }

                                    $('#atten_edit_work_type').html(response.atten_edit_work_type);
                                    $('#edit_atten_date').val(response.edit_atten_date);
                                    $('#edit_atten_date_check_out').val(response.edit_atten_date_check_out);
                                    $('#edit_check_in_t').val(response.edit_check_in_t);
                                    $('#edit_break_start_time').val(response.edit_break_start_time);
                                    $('#edit_break_end_time').val(response.edit_break_end_time);
                                    $('#edit_check_out_t').val(response.edit_check_out_t);
                                    $('#atten_edit_tardy').html(response.atten_edit_tardy);
                                    $('#atten_edit_early_checkout').html(response.atten_edit_early_checkout);
                                    $('#atten_edit_attendee_remarks').val(response.atten_edit_attendee_remarks);

                                    $('#ext_atten_edit_modal').modal('show');


                                }


                                if (atten_status == 'On Leave') {

                                    $("#atten_edit_status option[value='On Leave']").prop('selected', true);

                                    $(".edit_atten_onleave_ip_div").removeClass("d-none");

                                    //hide other
                                    $(".edit_atten_present_ip_div").addClass("d-none");
                                    $(".edit_atten_absent_ip_div").addClass("d-none");
                                    $(".edit_atten_weekend_ip_div").addClass("d-none");
                                    $(".edit_atten_holiday_ip_div").addClass("d-none");

                                    $('#atten_edit_leave_type').html(response.atten_edit_leave_type);
                                    $('#atten_edit_paid_leave').html(response.atten_edit_paid_leave);
                                    $('#edit_leave_atten_date').val(response.edit_atten_date);
                                    $('#atten_edit_leave_remarks').val(response.atten_edit_leave_remarks);

                                    $('#ext_atten_edit_modal').modal('show');

                                }

                                if (atten_status == 'Absent') {

                                    $("#atten_edit_status option[value='Absent']").prop('selected', true);

                                    $(".edit_atten_absent_ip_div").removeClass("d-none");

                                    //hide other
                                    $(".edit_atten_present_ip_div").addClass("d-none");
                                    $(".edit_atten_onleave_ip_div").addClass("d-none");
                                    $(".edit_atten_weekend_ip_div").addClass("d-none");
                                    $(".edit_atten_holiday_ip_div").addClass("d-none");

                                    $('#edit_absent_atten_date').val(response.edit_atten_date);
                                    $('#atten_edit_absent_attendee_remarks').val(response.atten_edit_absent_attendee_remarks);

                                    $('#ext_atten_edit_modal').modal('show');

                                }

                                if (atten_status == 'Weekend') {

                                    $("#atten_edit_status option[value='Weekend']").prop('selected', true);

                                    $(".edit_atten_weekend_ip_div").removeClass("d-none");

                                    //hide other
                                    $(".edit_atten_present_ip_div").addClass("d-none");
                                    $(".edit_atten_onleave_ip_div").addClass("d-none");
                                    $(".edit_atten_absent_ip_div").addClass("d-none");
                                    $(".edit_atten_holiday_ip_div").addClass("d-none");

                                    $('#edit_weekend_atten_date').val(response.edit_atten_date);
                                    $('#atten_edit_weekend_attendee_remarks').val(response.atten_edit_weekend_attendee_remarks);

                                    $('#ext_atten_edit_modal').modal('show');

                                }

                                if (atten_status == 'Holiday') {

                                    $("#atten_edit_status option[value='Holiday']").prop('selected', true);

                                    $(".edit_atten_holiday_ip_div").removeClass("d-none");


                                    //hide other
                                    $(".edit_atten_present_ip_div").addClass("d-none");
                                    $(".edit_atten_onleave_ip_div").addClass("d-none");
                                    $(".edit_atten_absent_ip_div").addClass("d-none");
                                    $(".edit_atten_weekend_ip_div").addClass("d-none");


                                    $('#edit_atten_holiday_name').val(response.edit_atten_holiday_name);
                                    $('#atten_edit_paid_holiday').html(response.atten_edit_paid_holiday);
                                    $('#edit_atten_holiday_date').val(response.edit_atten_date);
                                    $('#atten_edit_holiday_attendee_remarks').val(response.atten_edit_holiday_attendee_remarks);

                                    $('#ext_atten_edit_modal').modal('show');

                                }

                            }

                        });

                        return false;

                    });
                    //end call attendance edit modal

                    // Mask inputs on time input
                    Inputmask({
                        "mask" : "99:99:99"
                    }).mask("#edit_check_in_t");

                    Inputmask({
                        "mask" : "99:99:99"
                    }).mask("#edit_break_start_time");

                    Inputmask({
                        "mask" : "99:99:99"
                    }).mask("#edit_break_end_time");

                    Inputmask({
                        "mask" : "99:99:99"
                    }).mask("#edit_check_out_t");
                    // End mask inputs on time inputs


                    //change prop on edit attendance model
                    $(document).on('change', '#atten_edit_status', function(){

                        if (this.value == 'Present') {

                            $(".edit_atten_present_ip_div").removeClass("d-none");
                            //add required props
                            $("#edit_atten_date").prop('required',true);

                            //hide other inputs groups
                            $(".edit_atten_onleave_ip_div").addClass("d-none");
                            $(".edit_atten_absent_ip_div").addClass("d-none");
                            $(".edit_atten_weekend_ip_div").addClass("d-none");
                            $(".edit_atten_holiday_ip_div").addClass("d-none");

                            //remove other inputs required props
                            //leave type
                            $("#atten_edit_leave_type").prop('required',false);
                            $("#atten_edit_paid_leave").prop('required',false);
                            $("#edit_leave_atten_date").prop('required',false);
                            $("#atten_edit_leave_remarks").prop('required',false);

                            //absent type
                            $("#edit_absent_atten_date").prop('required',false);

                            //weekend type
                            $("#edit_weekend_atten_date").prop('required',false);

                            //holiday type
                            $("#edit_atten_holiday_name").prop('required',false);
                            $("#atten_edit_paid_holiday").prop('required',false);
                            $("#edit_atten_holiday_date").prop('required',false);

                        }

                        if (this.value == 'On Leave') {

                            $(".edit_atten_onleave_ip_div").removeClass("d-none");
                            //add required props
                            $("#atten_edit_leave_type").prop('required',true);
                            $("#atten_edit_paid_leave").prop('required',true);
                            $("#edit_leave_atten_date").prop('required',true);
                            $("#atten_edit_leave_remarks").prop('required',true);

                            //hide other inputs groups
                            $(".edit_atten_present_ip_div").addClass("d-none");
                            $(".edit_atten_absent_ip_div").addClass("d-none");
                            $(".edit_atten_weekend_ip_div").addClass("d-none");
                            $(".edit_atten_holiday_ip_div").addClass("d-none");

                            //remove other inputs required props
                            //present type
                            $(".breaktiming").addClass("d-none");
                            $("#edit_break_start_time").prop('required',false);
                            $("#edit_break_end_time").prop('required',false);
                            $("#edit_atten_date").prop('required',false);

                            //absent type
                            $("#edit_absent_atten_date").prop('required',false);

                            //weekend type
                            $("#edit_weekend_atten_date").prop('required',false);

                            //holiday type
                            $("#edit_atten_holiday_name").prop('required',false);
                            $("#atten_edit_paid_holiday").prop('required',false);
                            $("#edit_atten_holiday_date").prop('required',false);


                        }

                        if (this.value == 'Absent') {

                            $(".edit_atten_absent_ip_div").removeClass("d-none");
                            //add required props
                            $("#edit_absent_atten_date").prop('required',true);

                            //hide other inputs groups
                            $(".edit_atten_present_ip_div").addClass("d-none");
                            $(".edit_atten_onleave_ip_div").addClass("d-none");
                            $(".edit_atten_weekend_ip_div").addClass("d-none");
                            $(".edit_atten_holiday_ip_div").addClass("d-none");


                            //remove required props
                            //present type
                            $(".breaktiming").addClass("d-none");
                            $("#edit_break_start_time").prop('required',false);
                            $("#edit_break_end_time").prop('required',false);
                            $("#edit_atten_date").prop('required',false);

                            //leave type
                            $("#atten_edit_leave_type").prop('required',false);
                            $("#atten_edit_paid_leave").prop('required',false);
                            $("#edit_leave_atten_date").prop('required',false);
                            $("#atten_edit_leave_remarks").prop('required',false);

                            //weekend type
                            $("#edit_weekend_atten_date").prop('required',false);

                            //holiday type
                            $("#edit_atten_holiday_name").prop('required',false);
                            $("#atten_edit_paid_holiday").prop('required',false);
                            $("#edit_atten_holiday_date").prop('required',false);

                        }


                        if (this.value == 'Weekend') {

                            $(".edit_atten_weekend_ip_div").removeClass("d-none");
                            //add required props
                            $("#edit_weekend_atten_date").prop('required',true);

                            //hide other required inputs groups
                            $(".edit_atten_present_ip_div").addClass("d-none");
                            $(".edit_atten_onleave_ip_div").addClass("d-none");
                            $(".edit_atten_absent_ip_div").addClass("d-none");
                            $(".edit_atten_holiday_ip_div").addClass("d-none");


                            //remove other required props
                            //present type
                            $(".breaktiming").addClass("d-none");
                            $("#edit_break_start_time").prop('required',false);
                            $("#edit_break_end_time").prop('required',false);
                            $("#edit_atten_date").prop('required',false);

                            //leave type
                            $("#atten_edit_leave_type").prop('required',false);
                            $("#atten_edit_paid_leave").prop('required',false);
                            $("#edit_leave_atten_date").prop('required',false);
                            $("#atten_edit_leave_remarks").prop('required',false);

                            //absent type
                            $("#edit_absent_atten_date").prop('required',false);

                            //holiday type
                            $("#edit_atten_holiday_name").prop('required',false);
                            $("#atten_edit_paid_holiday").prop('required',false);
                            $("#edit_atten_holiday_date").prop('required',false);

                        }


                        if (this.value == 'Holiday') {


                            $(".edit_atten_holiday_ip_div").removeClass("d-none");
                            //add required props
                            $("#edit_atten_holiday_name").prop('required',true);
                            $("#atten_edit_paid_holiday").prop('required',true);
                            $("#edit_atten_holiday_date").prop('required',true);

                            //hide other inputs groups
                            $(".edit_atten_present_ip_div").addClass("d-none");
                            $(".edit_atten_onleave_ip_div").addClass("d-none");
                            $(".edit_atten_absent_ip_div").addClass("d-none");
                            $(".edit_atten_weekend_ip_div").addClass("d-none");

                            //remove other required props
                            //present type
                            $(".breaktiming").addClass("d-none");
                            $("#edit_break_start_time").prop('required',false);
                            $("#edit_break_end_time").prop('required',false);
                            $("#edit_atten_date").prop('required',false);

                            //leave type
                            $("#atten_edit_leave_type").prop('required',false);
                            $("#atten_edit_paid_leave").prop('required',false);
                            $("#edit_leave_atten_date").prop('required',false);
                            $("#atten_edit_leave_remarks").prop('required',false);

                            //absent type
                            $("#edit_absent_atten_date").prop('required',false);

                            //weekend type
                            $("#edit_weekend_atten_date").prop('required',false);

                        }



                    });
                    //end change prop on edit attendance model

                    //change prop typer on break timing
                    $(document).on('change', '#atten_edit_break_status', function(){

                        if (this.value == 'Yes') {

                            $(".breaktiming").removeClass("d-none");
                            $("#edit_break_start_time").prop('required',true);
                            $("#edit_break_end_time").prop('required',true);

                        }

                        if (this.value == 'No') {

                            $(".breaktiming").addClass("d-none");
                            $("#edit_break_start_time").prop('required',false);
                            $("#edit_break_end_time").prop('required',false);
                            $("#edit_break_start_time").val('');
                            $("#edit_break_end_time").val('');
                        }

                    });
                    //end change prop typer on break timing

                    //Process attendence edit Form
                    $(document).on("submit", "#ext_atten_edit_form", function (event) {

                        event.preventDefault();
                        event.stopImmediatePropagation();
                        var form = jQuery(this);
                        var attendataTable = $('#attendance_datatable_1').DataTable();
                        //ajax call
                        jQuery.ajax({
                            url: 'inc/actions/forms/process-edit-atten-form.php',
                            data: form.serialize(),
                            type: 'POST',
                            dataType: 'JSON',
                            beforeSend: function() {
                                $('#ext_atten_edit_modal_submit').attr('disabled', 'disabled');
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
                                $('#ext_atten_edit_modal_submit').attr('disabled', false);

                                if (data.status == "success") {
                                    swal.fire({
                                        title: "Attendence data updated successfully",
                                        text: data.message,
                                        icon: 'info',
                                        allowEscapeKey: false,
                                        allowOutsideClick: false
                                    }).then(function() {
                                        $("#ext_atten_edit_form")[0].reset()
                                        attendataTable.ajax.reload( null, false );
                                        $('#ext_atten_edit_modal').modal('hide');
                                    });
                                }


                            }
                        }); //end ajax call

                        return false;

                    });
                    //End Process attendence edit Form


                    //end attendance edit system

                    //delete attendance record


                    $(document).on('click', '.ext-delete-atten', function(event) {

                        event.preventDefault();
                        var atten_id = $(this).attr("data-extattenid");
                        var attendataTable = $('#attendance_datatable_1').DataTable();

                        swal.fire({
                            title: 'Are you sure?',
                            text: "You won't be able to revert this!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Yes, delete attendance!',
                        }).then((result) => {
                            if (result.value) {
                                $.ajax({
                                        url: 'inc/actions/events/attendance/delete-atten-record.php',
                                        type: 'POST',
                                        data: {
                                            atten_id: atten_id
                                        },
                                        dataType: 'json'
                                    })
                                    .done(function(response) {
                                        swal.fire('Deleted!', response.message, response.status);
                                        attendataTable.ajax.reload( null, false );
                                    })
                                    .fail(function() {
                                        swal.fire('Oops...', 'Something went wrong with ajax !',
                                            'error');
                                    });
                            }

                        })

                    });

                    //end delete attendance record


                    //full calander

                    function fetch_attendance_calender(emp_uid) {

                        var KTExtAppCalendar = function () {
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
                                var calendarEl = document.getElementById('kt_atten_calendar_app');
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
                                    events: {
                                        url: 'inc/fetch-data/calendar/single-employee-attendance-calendar.php',
                                        type: 'GET',
                                        extraParams: {
                                            emp_uid: emp_uid,
                                            action: 'get_byuid'
                                        }
                                    },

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
                                viewStartDate.innerText                      = startDateMod;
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
                                    const viewElement = document.getElementById('kt_atten_modal_view_event');
                                    viewModal = new bootstrap.Modal(viewElement);
                                    viewEventName = viewElement.querySelector('[data-kt-calendar="event_name"]');
                                    viewAllDay = viewElement.querySelector('[data-kt-calendar="all_day"]');
                                    viewEventDescription = viewElement.querySelector('[data-kt-calendar="event_description"]');
                                    viewStartDate = viewElement.querySelector('[data-kt-calendar="event_start_date"]');


                                    initCalendarApp();

                                }
                            };
                        }();

                        KTExtAppCalendar.init();

                    }
                    // On document ready
                    // KTUtil.onDOMContentLoaded(function () {

                    // });

                    //end full calander

                    //attendance taken functions starts

                        //on take attendance button click show modal
                        $(document).on('click', '#take_atten_btn', function(){

                            $("#ext_atten_take_modal").modal('hide');
                            $("#ext_atten_take_form")[0].reset();

                            var action = 'fetch_emp_list_with_company';
                            //call ajax
                            $.ajax({

                                method: 'POST',
                                data: {action:action},
                                url: 'inc/actions/events/dropdown/fetch-atten-page-filter-options.php',
                                dataType: 'json',
                                success: function(data){

                                    if (data.status == "success") {
                                        $('#atten_take_emp_name').html(data.atten_take_emp_name);
                                        $("#ext_atten_take_modal").modal('show');
                                    }

                                    if (data.status == "error") {

                                        swal.fire(data.status, data.message, data.status);

                                    }



                                }

                            });

                        });


                        //on attendance status selection
                        $(document).on('change', '#atten_take_status', function(){

                            if (this.value == 'Present') {

                                //remove hide class from present
                                $(".take_atten_present_ip_div").removeClass("d-none");
                                //set prop of present required
                                $("#atten_take_work_type").prop('required',true);
                                $("#take_atten_date_check_out").prop('required',true);
                                $("#take_check_in_t").prop('required',true);
                                $("#atten_take_tardy").prop('required',true);
                                $("#take_check_out_t").prop('required',true);
                                $("#atten_take_early_checkout").prop('required',true);
                                $("#atten_take_break_status").prop('required',true);
                                $("#atten_take_break_status").prop('required',true);

                                //add hide class on on leave
                                $(".take_atten_onleave_ip_div").addClass("d-none");
                                //set prop of on leave false
                                $("#atten_take_leave_type").prop('required',false);
                                $("#atten_take_paid_leave").prop('required',false);

                                //add hide class on absent
                                $(".take_atten_absent_ip_div").addClass("d-none");
                                //set prop of on absent false

                                //add hide class on weekend
                                $(".take_atten_weekend_ip_div").addClass("d-none");
                                //set prop of on weekend false

                                //add hide class on holiday
                                $(".take_atten_holiday_ip_div").addClass("d-none");
                                //set prop of on holiday false
                                $("#take_atten_holiday_name").prop('required',false);
                                $("#atten_take_paid_holiday").prop('required',false);

                            }

                            if (this.value == 'On Leave') {


                                //remove hide class on on leave
                                $(".take_atten_onleave_ip_div").removeClass("d-none");
                                //set prop of on leave true
                                $("#atten_take_leave_type").prop('required',true);
                                $("#atten_take_paid_leave").prop('required',true);

                                //add hide class from present
                                $(".take_atten_present_ip_div").addClass("d-none");
                                //set prop of present false
                                $("#atten_take_work_type").prop('required',false);
                                $("#take_atten_date_check_out").prop('required',false);
                                $("#take_check_in_t").prop('required',false);
                                $("#atten_take_tardy").prop('required',false);
                                $("#take_check_out_t").prop('required',false);
                                $("#atten_take_early_checkout").prop('required',false);
                                $("#atten_take_break_status").prop('required',false);
                                $("#atten_take_break_status").prop('required',false);

                                //add hide class on absent
                                $(".take_atten_absent_ip_div").addClass("d-none");
                                //set prop of on absent false

                                //add hide class on weekend
                                $(".take_atten_weekend_ip_div").addClass("d-none");
                                //set prop of on weekend false

                                //add hide class on holiday
                                $(".take_atten_holiday_ip_div").addClass("d-none");
                                //set prop of on holiday false
                                $("#take_atten_holiday_name").prop('required',false);
                                $("#atten_take_paid_holiday").prop('required',false);

                                //remove extra breaktimes
                                $(".take-breaktiming").addClass("d-none");
                                $("#take_break_start_time").prop('required',false);
                                $("#take_break_end_time").prop('required',false);
                                $("#take_break_start_time").val('');
                                $("#take_break_end_time").val('');

                            }

                            if (this.value == 'Absent') {


                                //remove hide class on absent
                                $(".take_atten_absent_ip_div").removeClass("d-none");
                                //set prop of on absent true

                                //add hide class from present
                                $(".take_atten_present_ip_div").addClass("d-none");
                                //set prop of present false
                                $("#atten_take_work_type").prop('required',false);
                                $("#take_atten_date_check_out").prop('required',false);
                                $("#take_check_in_t").prop('required',false);
                                $("#atten_take_tardy").prop('required',false);
                                $("#take_check_out_t").prop('required',false);
                                $("#atten_take_early_checkout").prop('required',false);
                                $("#atten_take_break_status").prop('required',false);
                                $("#atten_take_break_status").prop('required',false);

                                //add hide class on on leave
                                $(".take_atten_onleave_ip_div").addClass("d-none");
                                //set prop of on leave false
                                $("#atten_take_leave_type").prop('required',false);
                                $("#atten_take_paid_leave").prop('required',false);


                                //add hide class on weekend
                                $(".take_atten_weekend_ip_div").addClass("d-none");
                                //set prop of on weekend false

                                //add hide class on holiday
                                $(".take_atten_holiday_ip_div").addClass("d-none");
                                //set prop of on holiday false
                                $("#take_atten_holiday_name").prop('required',false);
                                $("#atten_take_paid_holiday").prop('required',false);

                                //remove extra breaktimes
                                $(".take-breaktiming").addClass("d-none");
                                $("#take_break_start_time").prop('required',false);
                                $("#take_break_end_time").prop('required',false);
                                $("#take_break_start_time").val('');
                                $("#take_break_end_time").val('');


                            }

                            if (this.value == 'Weekend') {

                                //remove hide class on weekend
                                $(".take_atten_weekend_ip_div").removeClass("d-none");
                                //set prop of on weekend true

                                //add hide class from present
                                $(".take_atten_present_ip_div").addClass("d-none");
                                //set prop of present false
                                $("#atten_take_work_type").prop('required',false);
                                $("#take_atten_date_check_out").prop('required',false);
                                $("#take_check_in_t").prop('required',false);
                                $("#atten_take_tardy").prop('required',false);
                                $("#take_check_out_t").prop('required',false);
                                $("#atten_take_early_checkout").prop('required',false);
                                $("#atten_take_break_status").prop('required',false);
                                $("#atten_take_break_status").prop('required',false);

                                //add hide class on on leave
                                $(".take_atten_onleave_ip_div").addClass("d-none");
                                //set prop of on leave false
                                $("#atten_take_leave_type").prop('required',false);
                                $("#atten_take_paid_leave").prop('required',false);

                                //add hide class on absent
                                $(".take_atten_absent_ip_div").addClass("d-none");
                                //set prop of on absent false

                                //add hide class on holiday
                                $(".take_atten_holiday_ip_div").addClass("d-none");
                                //set prop of on holiday false
                                $("#take_atten_holiday_name").prop('required',false);
                                $("#atten_take_paid_holiday").prop('required',false);

                                //remove extra breaktimes
                                $(".take-breaktiming").addClass("d-none");
                                $("#take_break_start_time").prop('required',false);
                                $("#take_break_end_time").prop('required',false);
                                $("#take_break_start_time").val('');
                                $("#take_break_end_time").val('');

                            }

                            if (this.value == 'Holiday') {


                                //remove hide class on holiday
                                $(".take_atten_holiday_ip_div").removeClass("d-none");
                                //set prop of on holiday true
                                $("#take_atten_holiday_name").prop('required',true);
                                $("#atten_take_paid_holiday").prop('required',true);

                                //add hide class from present
                                $(".take_atten_present_ip_div").addClass("d-none");
                                //set prop of present false
                                $("#atten_take_work_type").prop('required',false);
                                $("#take_atten_date_check_out").prop('required',false);
                                $("#take_check_in_t").prop('required',false);
                                $("#atten_take_tardy").prop('required',false);
                                $("#take_check_out_t").prop('required',false);
                                $("#atten_take_early_checkout").prop('required',false);
                                $("#atten_take_break_status").prop('required',false);
                                $("#atten_take_break_status").prop('required',false);

                                //add hide class on on leave
                                $(".take_atten_onleave_ip_div").addClass("d-none");
                                //set prop of on leave false
                                $("#atten_take_leave_type").prop('required',false);
                                $("#atten_take_paid_leave").prop('required',false);

                                //add hide class on absent
                                $(".take_atten_absent_ip_div").addClass("d-none");
                                //set prop of on absent false

                                //add hide class on weekend
                                $(".take_atten_weekend_ip_div").addClass("d-none");
                                //set prop of on weekend false

                                //remove extra breaktimes
                                $(".take-breaktiming").addClass("d-none");
                                $("#take_break_start_time").prop('required',false);
                                $("#take_break_end_time").prop('required',false);
                                $("#take_break_start_time").val('');
                                $("#take_break_end_time").val('');


                            }

                        });


                        //change prop typer on break timing
                        $(document).on('change', '#atten_take_break_status', function(){

                            if (this.value == 'Yes') {

                                $(".take-breaktiming").removeClass("d-none");
                                $("#take_break_start_time").prop('required',true);
                                $("#take_break_end_time").prop('required',true);

                            }

                            if (this.value == 'No') {

                                $(".take-breaktiming").addClass("d-none");
                                $("#take_break_start_time").prop('required',false);
                                $("#take_break_end_time").prop('required',false);
                                $("#take_break_start_time").val('');
                                $("#take_break_end_time").val('');
                            }

                        });
                        //end change prop typer on break timing



                        // Mask inputs on time input
                        Inputmask({
                            "mask" : "99:99:99"
                        }).mask("#take_check_in_t");

                        Inputmask({
                            "mask" : "99:99:99"
                        }).mask("#take_break_start_time");

                        Inputmask({
                            "mask" : "99:99:99"
                        }).mask("#take_break_end_time");

                        Inputmask({
                            "mask" : "99:99:99"
                        }).mask("#take_check_out_t");
                        // End mask inputs on time inputs

                        //submit the form
                        $(document).on("submit", "#ext_atten_take_form", function (event) {

                            event.preventDefault();
                            event.stopImmediatePropagation();
                            var form = jQuery(this);
                            //ajax call
                            jQuery.ajax({

                                url: 'inc/actions/forms/process-atten-take-form.php',
                                data: form.serialize(),
                                type: 'POST',
                                dataType: 'JSON',
                                beforeSend: function() {

                                    $('#ext_atten_taken_modal_submit').attr('disabled', 'disabled');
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
                                    $('#ext_atten_taken_modal_submit').attr('disabled', false);

                                    if (data.status == "success") {
                                        swal.fire({
                                            title: "Attendence data created successfully",
                                            text: data.message,
                                            icon: 'info',
                                            allowEscapeKey: false,
                                            allowOutsideClick: false
                                        }).then(function() {
                                            $("#ext_atten_take_form")[0].reset()
                                            $('#ext_atten_take_modal').modal('hide');
                                        });
                                    }

                                }

                            }); //end ajax call

                            return false;

                        });



                    //end attendance taken functions

                });
            </script>



        HTML;

    }else {

        $output = <<<HTML
                    <!--begin::Toolbar-->
                    <div class="toolbar" id="kt_toolbar">
                        <!--begin::Container-->
                        <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                            <!--begin::Page title-->
                            <div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center me-3 flex-wrap mb-5 mb-lg-0 lh-1">
                                <!--begin::Title-->
                                <h1 class="d-flex align-items-center text-dark fw-bold my-1 fs-3">Employees - Attendance Record</h1>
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
                                                    <a href="javascript:void(0)" class="text-danger opacity-75-hover">Access Denied</a>
                                                    <!--begin::Separator-->
                                                    <span class="position-absolute opacity-15 bottom-0 start-0 border-4 border-danger border-bottom w-100"></span>
                                                    <!--end::Separator-->
                                                </span></span><br />You dont have a permission</div>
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


}

echo json_encode($output);


?>

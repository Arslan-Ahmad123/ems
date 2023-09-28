<?php
/*
File Name emp-account-profile-page.php
Author: Hamza khan (magic.ha2001@gmail.com)
Desc: fetch employee account profile data
*/

require_once('../../db.php');
require_once('../../functions.php');

if(!CheckSession()){

    $output = <<<HTML
                <!--begin::Toolbar-->
                <div class="toolbar" id="kt_toolbar">
                    <!--begin::Container-->
                    <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                        <!--begin::Page title-->
                        <div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center me-3 flex-wrap mb-5 mb-lg-0 lh-1">
                            <!--begin::Title-->
                            <h1 class="d-flex align-items-center text-dark fw-bold my-1 fs-3">Employee Account Profile Page</h1>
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

$output = '';

if($_SERVER["REQUEST_METHOD"] == "POST"){



    if (isset($_POST['emp_uid'])) {

        $emp_uid = $_POST['emp_uid'];

        if (module_permission($conn, 'read_col', 'Users Account Management Module')) {

            //prepared sql for employee tbl
            $sql_employee_tbl = "SELECT * FROM employee_tbl WHERE user_id=?";
            $stmt_employee_tbl = $conn->prepare($sql_employee_tbl);
            $stmt_employee_tbl->bind_param("s", $emp_uid);
            $stmt_employee_tbl->execute();
            $result_employee_tbl = $stmt_employee_tbl->get_result()->fetch_all(MYSQLI_ASSOC);
            foreach ($result_employee_tbl as $EmployeeTblRow) {
            }

            //prepared sql for module permissions
            //Task / Project Module
            $sql_task_project_module_permission = "SELECT * FROM module_permission_settings_tbl WHERE  user_id=? AND module_name='Task / Project Module'";
            $stmt_task_project_module_permission = $conn->prepare($sql_task_project_module_permission);
            $stmt_task_project_module_permission->bind_param("s", $emp_uid);
            $stmt_task_project_module_permission->execute();
            $result_task_project_module_permission = $stmt_task_project_module_permission->get_result()->fetch_all(MYSQLI_ASSOC);
            foreach ($result_task_project_module_permission as $TaskProjectModulePremRow) {
            }

            $taskprojectCreatedPremChecked = '';
            if ($TaskProjectModulePremRow['create_col'] == 'Yes') {
                $taskprojectCreatedPremChecked = 'checked';
            }else{
                $taskprojectCreatedPremChecked = '';
            }
            $taskprojectReadPremChecked = '';
            if ($TaskProjectModulePremRow['read_col'] == 'Yes') {
                $taskprojectReadPremChecked = 'checked';
            }else{
                $taskprojectReadPremChecked = '';
            }
            $taskprojectUpdatePremChecked = '';
            if ($TaskProjectModulePremRow['update_col'] == 'Yes') {
                $taskprojectUpdatePremChecked = 'checked';
            }else{
                $taskprojectUpdatePremChecked = '';
            }
            $taskprojectDeletePremChecked = '';
            if ($TaskProjectModulePremRow['delete_col'] == 'Yes') {
                $taskprojectDeletePremChecked = 'checked';
            }else{
                $taskprojectDeletePremChecked = '';
            }
            //Work Progress Module
            $sql_work_progress_module_permission = "SELECT * FROM module_permission_settings_tbl WHERE  user_id=? AND module_name='Work Progress Module'";
            $stmt_work_progress_module_permission = $conn->prepare($sql_work_progress_module_permission);
            $stmt_work_progress_module_permission->bind_param("s", $emp_uid);
            $stmt_work_progress_module_permission->execute();
            $result_work_progress_module_permission = $stmt_work_progress_module_permission->get_result()->fetch_all(MYSQLI_ASSOC);
            foreach ($result_work_progress_module_permission as $WorkProgressPremRow) {
            }

            $workprogressCreatedPremChecked = '';
            if ($WorkProgressPremRow['create_col'] == 'Yes') {
                $workprogressCreatedPremChecked = 'checked';
            }else{
                $workprogressCreatedPremChecked = '';
            }
            $workprogressReadPremChecked = '';
            if ($WorkProgressPremRow['read_col'] == 'Yes') {
                $workprogressReadPremChecked = 'checked';
            }else{
                $workprogressReadPremChecked = '';
            }
            $workprogressUpdatePremChecked = '';
            if ($WorkProgressPremRow['update_col'] == 'Yes') {
                $workprogressUpdatePremChecked = 'checked';
            }else{
                $workprogressUpdatePremChecked = '';
            }
            $workprogressDeletePremChecked = '';
            if ($WorkProgressPremRow['delete_col'] == 'Yes') {
                $workprogressDeletePremChecked = 'checked';
            }else{
                $workprogressDeletePremChecked = '';
            }

            //Attendance Module
            $sql_attendance_module_permission = "SELECT * FROM module_permission_settings_tbl WHERE  user_id=? AND module_name='Attendance Module'";
            $stmt_attendance_module_permission = $conn->prepare($sql_attendance_module_permission);
            $stmt_attendance_module_permission->bind_param("s", $emp_uid);
            $stmt_attendance_module_permission->execute();
            $result_attendance_module_permission = $stmt_attendance_module_permission->get_result()->fetch_all(MYSQLI_ASSOC);
            foreach ($result_attendance_module_permission as $AttendancePremRow) {
            }

            $attendanceCreatedPremChecked = '';
            if ($AttendancePremRow['create_col'] == 'Yes') {
                $attendanceCreatedPremChecked = 'checked';
            }else{
                $attendanceCreatedPremChecked = '';
            }
            $attendanceReadPremChecked = '';
            if ($AttendancePremRow['read_col'] == 'Yes') {
                $attendanceReadPremChecked = 'checked';
            }else{
                $attendanceReadPremChecked = '';
            }
            $attendanceUpdatePremChecked = '';
            if ($AttendancePremRow['update_col'] == 'Yes') {
                $attendanceUpdatePremChecked = 'checked';
            }else{
                $attendanceUpdatePremChecked = '';
            }
            $attendanceDeletePremChecked = '';
            if ($AttendancePremRow['delete_col'] == 'Yes') {
                $attendanceDeletePremChecked = 'checked';
            }else{
                $attendanceDeletePremChecked = '';
            }

            //Users Account Management Module
            $sql_uam_module_permission = "SELECT * FROM module_permission_settings_tbl WHERE  user_id=? AND module_name='Users Account Management Module'";
            $stmt_uam_module_permission = $conn->prepare($sql_uam_module_permission);
            $stmt_uam_module_permission->bind_param("s", $emp_uid);
            $stmt_uam_module_permission->execute();
            $result_uam_module_permission = $stmt_uam_module_permission->get_result()->fetch_all(MYSQLI_ASSOC);
            foreach ($result_uam_module_permission as $UamPremRow) {
            }

            $uamCreatedPremChecked = '';
            if ($UamPremRow['create_col'] == 'Yes') {
                $uamCreatedPremChecked = 'checked';
            }else{
                $uamCreatedPremChecked = '';
            }
            $uamReadPremChecked = '';
            if ($UamPremRow['read_col'] == 'Yes') {
                $uamReadPremChecked = 'checked';
            }else{
                $uamReadPremChecked = '';
            }
            $uamUpdatePremChecked = '';
            if ($UamPremRow['update_col'] == 'Yes') {
                $uamUpdatePremChecked = 'checked';
            }else{
                $uamUpdatePremChecked = '';
            }
            $uamDeletePremChecked = '';
            if ($UamPremRow['delete_col'] == 'Yes') {
                $uamDeletePremChecked = 'checked';
            }else{
                $uamDeletePremChecked = '';
            }

            //Users Account Management Module
            $sql_payroll_module_permission = "SELECT * FROM module_permission_settings_tbl WHERE  user_id=? AND module_name='Users Payroll Management Module'";
            $stmt_payroll_module_permission = $conn->prepare($sql_payroll_module_permission);
            $stmt_payroll_module_permission->bind_param("s", $emp_uid);
            $stmt_payroll_module_permission->execute();
            $result_payroll_module_permission = $stmt_payroll_module_permission->get_result()->fetch_all(MYSQLI_ASSOC);
            foreach ($result_payroll_module_permission as $PayrollPremRow) {
            }

            $payrollCreatedPremChecked = '';
            if ($PayrollPremRow['create_col'] == 'Yes') {
                $payrollCreatedPremChecked = 'checked';
            }else{
                $payrollCreatedPremChecked = '';
            }
            $payrollReadPremChecked = '';
            if ($PayrollPremRow['read_col'] == 'Yes') {
                $payrollReadPremChecked = 'checked';
            }else{
                $payrollReadPremChecked = '';
            }
            $payrollUpdatePremChecked = '';
            if ($PayrollPremRow['update_col'] == 'Yes') {
                $payrollUpdatePremChecked = 'checked';
            }else{
                $payrollUpdatePremChecked = '';
            }
            $payrollDeletePremChecked = '';
            if ($PayrollPremRow['delete_col'] == 'Yes') {
                $payrollDeletePremChecked = 'checked';
            }else{
                $payrollDeletePremChecked = '';
            }


            $empStatus = '';
            $empStatus2 = '';

            if ($EmployeeTblRow['employment_status'] == 'OnBoard') {
            $empStatus = '<a href="#" class="btn btn-sm btn-light-success fw-bold ms-2 fs-8 py-1 px-3">OnBoard</a>';
            $empStatus2 = '<span class="badge badge-success">OnBoard</span>';
            }
            if ($EmployeeTblRow['employment_status'] == 'Terminated') {
            $empStatus = '<a href="#" class="btn btn-sm btn-light-danger fw-bold ms-2 fs-8 py-1 px-3">Terminated</a>';
            $empStatus2 = '<span class="badge badge-danger">Terminated</span>';
            }
            if ($EmployeeTblRow['employment_status'] == 'Left') {
            $empStatus = '<a href="#" class="btn btn-sm btn-light-warning fw-bold ms-2 fs-8 py-1 px-3">Left</a>';
            $empStatus2 = '<span class="badge badge-warning">Left</span>';
            }
            if ($EmployeeTblRow['employment_status'] == 'WFH') {
            $empStatus = '<a href="#" class="btn btn-sm btn-light-info fw-bold ms-2 fs-8 py-1 px-3">WHF(Work from Home)</a>';
            $empStatus2 = '<span class="badge badge-info">WHF(Work from Home)</span>';
            }

            $account_status = '';
            if ($EmployeeTblRow['user_status'] == 'Active') {
                $account_status = '<span class="badge badge-success">Active</span>';
            }
            if ($EmployeeTblRow['user_status'] == 'Disabled') {
                $account_status = '<span class="badge badge-danger">Disabled</span>';
            }

            //joining date format
            $joining_date = strtotime($EmployeeTblRow['joining_date']);
            $joining_date_format =  date('d-M-Y', $joining_date);

            //show last day of work
            $LastDayWorkDate =  "";
            if ($EmployeeTblRow['employment_status'] == 'Terminated' || $EmployeeTblRow['employment_status'] == 'Left') {

                $last_date = strtotime($EmployeeTblRow['last_day_work_date']);
                $last_date_format =  date('d-M-Y', $last_date);
                $LastDayWorkDate = '
                            <!--begin::Input group-->
                            <div class="row mb-10">
                                <!--begin::Label-->
                                <label class="col-lg-4 fw-semibold text-muted">Last Work Date(On Termination / Left)</label>
                                <!--begin::Label-->
                                <!--begin::Label-->
                                <div class="col-lg-8">
                                    <span class="fw-bold fs-6 text-gray-800">'.$last_date_format.'</span>
                                </div>
                                <!--begin::Label-->
                            </div>
                            <!--end::Input group-->
                ';
            }

            $permission_module = '';

            if ($EmployeeTblRow['user_type'] == 'Admin') {
                $permission_module = '
                    <!--begin::Permission-->
                    <div class="card mb-5 mb-xl-10">
                        <!--begin::Card header-->
                        <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_account_notifications" aria-expanded="true" aria-controls="kt_account_notifications">
                            <div class="card-title m-0">
                                <h3 class="fw-bold m-0">Module Permission Settings</h3>
                            </div>
                        </div>
                        <!--begin::Card header-->
                        <!--begin::Content-->
                        <div id="kt_account_settings_notifications" class="collapse show">

                                <!--begin::Card body-->
                                <div class="card-body border-top px-9 pt-3 pb-4">
                                    <div class="notice d-flex bg-light-warning rounded border-warning border border-dashed mb-9 p-6">
                                        <!--begin::Icon-->
                                        <!--begin::Svg Icon | path: icons/duotune/general/gen044.svg-->
                                        <span class="svg-icon svg-icon-2tx svg-icon-warning me-4">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10" fill="currentColor"></rect>
                                                <rect x="11" y="14" width="7" height="2" rx="1" transform="rotate(-90 11 14)" fill="currentColor"></rect>
                                                <rect x="11" y="17" width="2" height="2" rx="1" transform="rotate(-90 11 17)" fill="currentColor"></rect>
                                            </svg>
                                        </span>
                                        <!--end::Svg Icon-->
                                        <!--end::Icon-->
                                        <!--begin::Wrapper-->
                                        <div class="d-flex flex-stack flex-grow-1">
                                            <!--begin::Content-->
                                            <div class="fw-semibold">
                                                <h4 class="text-gray-900 fw-bold">Account is Admin Type</h4>
                                                <div class="fs-6 text-gray-700">For extra security, you cannot change admin account permission modules, by default admin have full privileges, if you want to change permission first you must change account type of user.
                                                </div>
                                            </div>
                                            <!--end::Content-->
                                        </div>
                                        <!--end::Wrapper-->
                                    </div>
                                </div>
                                <!--end::Card body-->
                                <!--begin::Card footer-->


                        </div>
                        <!--end::Content-->
                    </div>
                    <!--end::Permission-->
                ';
            }

            if ($EmployeeTblRow['user_type'] == 'User') {
                $permission_module = '
                <!--begin::Permission-->
                <div class="card mb-5 mb-xl-10">
                    <!--begin::Card header-->
                    <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_account_notifications" aria-expanded="true" aria-controls="kt_account_notifications">
                        <div class="card-title m-0">
                            <h3 class="fw-bold m-0">Module Permission Settings</h3>
                        </div>
                    </div>
                    <!--begin::Card header-->
                    <!--begin::Content-->
                    <div id="kt_account_settings_notifications" class="collapse show">
                        <!--begin::Form-->
                        <form class="form" id="module_permission_settings_frm">
                            <!--begin::Card body-->
                            <div class="card-body border-top px-9 pt-3 pb-4">
                                <!--begin::Table-->
                                <div class="table-responsive">
                                    <table class="table table-row-dashed border-gray-300 align-middle gy-6">
                                        <tbody class="fs-6 fw-semibold">
                                            <!--begin::Table row-->
                                            <tr>
                                                <td>Task / Project Module</td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" type="hidden" value="No" name="task_project_create_check[0]" />
                                                        <input class="form-check-input" type="checkbox" value="Yes" name="task_project_create_check[0]" id="task_project_create_check" '.$taskprojectCreatedPremChecked.'/>
                                                        <label class="form-check-label ps-2" for="task_project_create_check">Create</label>
                                                    </div>
                                                </td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" type="hidden" value="No" name="task_project_read_check[0]" />
                                                        <input class="form-check-input" type="checkbox" value="Yes" name="task_project_read_check[0]" id="task_project_read_check" '.$taskprojectReadPremChecked.'/>
                                                        <label class="form-check-label ps-2" for="task_project_read_check">Read</label>
                                                    </div>
                                                </td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" type="hidden" value="No" name="task_project_update_check[0]" />
                                                        <input class="form-check-input" type="checkbox" value="Yes" name="task_project_update_check[0]" id="task_project_update_check" '.$taskprojectUpdatePremChecked.'/>
                                                        <label class="form-check-label ps-2" for="task_project_update_check">Update</label>
                                                    </div>
                                                </td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" type="hidden" value="No" name="task_project_delete_check[0]" />
                                                        <input class="form-check-input" type="checkbox" value="Yes" name="task_project_delete_check[0]" id="task_project_delete_check" '.$taskprojectDeletePremChecked.'/>
                                                        <label class="form-check-label ps-2" for="task_project_delete_check">Delete</label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <!--begin::Table row-->

                                            <!--begin::Table row-->
                                            <tr>
                                                <td>Work Progress Module</td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" type="hidden" value="No" name="work_progress_create_check[0]" />

                                                        <input class="form-check-input" type="checkbox" value="Yes" name="work_progress_create_check[0]" id="work_progress_create_check" '.$workprogressCreatedPremChecked.'/>
                                                        <label class="form-check-label ps-2" for="work_progress_create_check">Create</label>
                                                    </div>
                                                </td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" type="hidden" value="No" name="work_progress_read_check[0]" />

                                                        <input class="form-check-input" type="checkbox" value="Yes" name="work_progress_read_check[0]" id="work_progress_read_check" '.$workprogressReadPremChecked.'/>
                                                        <label class="form-check-label ps-2" for="work_progress_read_check">Read</label>
                                                    </div>
                                                </td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" type="hidden" value="No" name="work_progress_update_check[0]" />

                                                        <input class="form-check-input" type="checkbox" value="Yes" name="work_progress_update_check[0]" id="work_progress_update_check" '.$workprogressUpdatePremChecked.'/>
                                                        <label class="form-check-label ps-2" for="work_progress_update_check">Update</label>
                                                    </div>
                                                </td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" type="hidden" value="No" name="work_progress_delete_check[0]" />

                                                        <input class="form-check-input" type="checkbox" value="Yes" name="work_progress_delete_check[0]" id="work_progress_delete_check" '.$workprogressDeletePremChecked.'/>
                                                        <label class="form-check-label ps-2" for="work_progress_delete_check">Delete</label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <!--begin::Table row-->


                                            <!--begin::Table row-->
                                            <tr>
                                                <td>Attendance Module</td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" type="hidden" value="No" name="attendance_create_check[0]" />

                                                        <input class="form-check-input" type="checkbox" value="Yes" name="attendance_create_check[0]" id="attendance_create_check" '.$attendanceCreatedPremChecked.'/>
                                                        <label class="form-check-label ps-2" for="attendance_create_check">Create</label>
                                                    </div>
                                                </td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" type="hidden" value="No" name="attendance_read_check[0]" />

                                                        <input class="form-check-input" type="checkbox" value="Yes" name="attendance_read_check[0]" id="attendance_read_check" '.$attendanceReadPremChecked.'/>
                                                        <label class="form-check-label ps-2" for="attendance_read_check">Read</label>
                                                    </div>
                                                </td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" type="hidden" value="No" name="attendance_update_check[0]" />

                                                        <input class="form-check-input" type="checkbox" value="Yes" name="attendance_update_check[0]" id="attendance_update_check" '.$attendanceUpdatePremChecked.'/>
                                                        <label class="form-check-label ps-2" for="attendance_update_check">Update</label>
                                                    </div>
                                                </td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" type="hidden" value="No" name="attendance_delete_check[0]" />

                                                        <input class="form-check-input" type="checkbox" value="Yes" name="attendance_delete_check[0]" id="attendance_delete_check" '.$attendanceDeletePremChecked.'/>
                                                        <label class="form-check-label ps-2" for="attendance_delete_check">Delete</label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <!--begin::Table row-->


                                            <!--begin::Table row-->
                                            <tr>
                                                <td>Users Account Management Module</td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" type="hidden" value="No" name="users_account_management_create_check[0]" />

                                                        <input class="form-check-input" type="checkbox" value="Yes" name="users_account_management_create_check[0]" id="users_account_management_create_check" '.$uamCreatedPremChecked.'/>
                                                        <label class="form-check-label ps-2" for="users_account_management_create_check">Create</label>
                                                    </div>
                                                </td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" type="hidden" value="No" name="users_account_management_read_check[0]" />

                                                        <input class="form-check-input" type="checkbox" value="Yes" name="users_account_management_read_check[0]" id="users_account_management_read_check" '.$uamReadPremChecked.'/>
                                                        <label class="form-check-label ps-2" for="users_account_management_read_check">Read</label>
                                                    </div>
                                                </td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" type="hidden" value="No" name="users_account_management_update_check[0]" />

                                                        <input class="form-check-input" type="checkbox" value="Yes" name="users_account_management_update_check[0]" id="users_account_management_update_check" '.$uamUpdatePremChecked.'/>
                                                        <label class="form-check-label ps-2" for="users_account_management_update_check">Update</label>
                                                    </div>
                                                </td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" type="hidden" value="No" name="users_account_management_delete_check[0]" />

                                                        <input class="form-check-input" type="checkbox" value="Yes" name="users_account_management_delete_check[0]" id="users_account_management_delete_check" '.$uamDeletePremChecked.'/>
                                                        <label class="form-check-label ps-2" for="users_account_management_delete_check">Delete</label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <!--begin::Table row-->

                                            <!--begin::Table row-->
                                            <tr>
                                                <td>Users Payroll Management Module</td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" type="hidden" value="No" name="payroll_management_create_check[0]" />

                                                        <input class="form-check-input" type="checkbox" value="Yes" name="payroll_management_create_check[0]" id="payroll_management_create_check" '.$payrollCreatedPremChecked.'/>
                                                        <label class="form-check-label ps-2" for="payroll_management_create_check">Create</label>
                                                    </div>
                                                </td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" type="hidden" value="No" name="payroll_management_read_check[0]" />

                                                        <input class="form-check-input" type="checkbox" value="Yes" name="payroll_management_read_check[0]" id="payroll_management_read_check" '.$payrollReadPremChecked.'/>
                                                        <label class="form-check-label ps-2" for="payroll_management_read_check">Read</label>
                                                    </div>
                                                </td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" type="hidden" value="No" name="payroll_management_update_check[0]" />

                                                        <input class="form-check-input" type="checkbox" value="Yes" name="payroll_management_update_check[0]" id="payroll_management_update_check" '.$payrollUpdatePremChecked.' />
                                                        <label class="form-check-label ps-2" for="payroll_management_update_check">Update</label>
                                                    </div>
                                                </td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" type="hidden" value="No" name="payroll_management_delete_check[0]" />

                                                        <input class="form-check-input" type="checkbox" value="Yes" name="payroll_management_delete_check[0]" id="payroll_management_delete_check" '.$payrollDeletePremChecked.' />
                                                        <label class="form-check-label ps-2" for="payroll_management_delete_check">Delete</label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <!--begin::Table row-->

                                        </tbody>
                                    </table>
                                </div>
                                <!--end::Table-->
                            </div>
                            <!--end::Card body-->
                            <input type="hidden" name="module_prem_uid" id="module_prem_uid" value="'.$EmployeeTblRow['user_id'].'">
                            <!--begin::Card footer-->
                            <div class="card-footer d-flex justify-content-end py-6 px-9">
                                <button type="submit" id="module_premm_submit" class="btn btn-primary px-6">Save Changes</button>
                            </div>
                            <!--end::Card footer-->
                        </form>
                        <!--end::Form-->
                    </div>
                    <!--end::Content-->
                </div>
                <!--end::Permission-->
                ';
            }

            $company_list    = fill_companies_list_with_id($conn);
            $department_list = fill_departments_list_with_id($conn);

            $output = <<<HTML
                        <!--begin::Toolbar-->
                        <div class="toolbar" id="kt_toolbar">
                            <!--begin::Container-->
                            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                                <!--begin::Page title-->
                                <div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center me-3 flex-wrap mb-5 mb-lg-0 lh-1">
                                    <!--begin::Title-->
                                    <h1 class="d-flex align-items-center text-dark fw-bold my-1 fs-3">Account Overview</h1>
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
                        <!--begin::Post-->
                        <div class="post d-flex flex-column-fluid" id="kt_post">
                            <!--begin::Container-->
                            <div id="kt_content_container" class="container-xxl">
                                <!--begin::Navbar-->
                                <div class="card mb-5 mb-xl-10">
                                    <div class="card-body pt-9 pb-0">
                                        <!--begin::Details-->
                                        <div class="d-flex flex-wrap flex-sm-nowrap mb-3">
                                            <!--begin: Pic-->
                                            <div class="me-7 mb-4">
                                                <div class="symbol symbol-100px symbol-lg-160px symbol-fixed position-relative">
                                                    <img src="assets/userdata/profile-pics/{$EmployeeTblRow['profile_pic']}" alt="image" />
                                                </div>
                                            </div>
                                            <!--end::Pic-->
                                            <!--begin::Info-->
                                            <div class="flex-grow-1">
                                                <!--begin::Title-->
                                                <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                                                    <!--begin::User-->
                                                    <div class="d-flex flex-column">
                                                        <!--begin::Name-->
                                                        <div class="d-flex align-items-center mb-2">
                                                            <a href="#" class="text-gray-900 text-hover-primary fs-2 fw-bold me-1">{$EmployeeTblRow['full_name']}</a>
                                                            {$empStatus}
                                                        </div>
                                                        <!--end::Name-->
                                                        <!--begin::Info-->
                                                        <div class="d-flex flex-wrap fw-semibold fs-6 mb-4 pe-2">
                                                            <a href="#" class="d-flex align-items-center text-gray-400 text-hover-primary me-5 mb-2">
                                                            <!--begin::Svg Icon | path: icons/duotune/communication/com006.svg-->
                                                            <span class="svg-icon svg-icon-4 me-1">
                                                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path opacity="0.3" d="M16.5 9C16.5 13.125 13.125 16.5 9 16.5C4.875 16.5 1.5 13.125 1.5 9C1.5 4.875 4.875 1.5 9 1.5C13.125 1.5 16.5 4.875 16.5 9Z" fill="currentColor" />
                                                                    <path d="M9 16.5C10.95 16.5 12.75 15.75 14.025 14.55C13.425 12.675 11.4 11.25 9 11.25C6.6 11.25 4.57499 12.675 3.97499 14.55C5.24999 15.75 7.05 16.5 9 16.5Z" fill="currentColor" />
                                                                    <rect x="7" y="6" width="4" height="4" rx="2" fill="currentColor" />
                                                                </svg>
                                                            </span>
                                                            <!--end::Svg Icon-->{$EmployeeTblRow['designation']}</a>
                                                            <a href="#" class="d-flex align-items-center text-gray-400 text-hover-primary me-5 mb-2">
                                                            <!--begin::Svg Icon | path: icons/duotune/general/gen018.svg-->
                                                            <span class="svg-icon svg-icon-4 me-1">
                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path opacity="0.3" d="M18.0624 15.3453L13.1624 20.7453C12.5624 21.4453 11.5624 21.4453 10.9624 20.7453L6.06242 15.3453C4.56242 13.6453 3.76242 11.4453 4.06242 8.94534C4.56242 5.34534 7.46242 2.44534 11.0624 2.04534C15.8624 1.54534 19.9624 5.24534 19.9624 9.94534C20.0624 12.0453 19.2624 13.9453 18.0624 15.3453Z" fill="currentColor" />
                                                                    <path d="M12.0624 13.0453C13.7193 13.0453 15.0624 11.7022 15.0624 10.0453C15.0624 8.38849 13.7193 7.04535 12.0624 7.04535C10.4056 7.04535 9.06241 8.38849 9.06241 10.0453C9.06241 11.7022 10.4056 13.0453 12.0624 13.0453Z" fill="currentColor" />
                                                                </svg>
                                                            </span>
                                                            <!--end::Svg Icon-->{$EmployeeTblRow['home_address']}</a>
                                                            <a href="#" class="d-flex align-items-center text-gray-400 text-hover-primary mb-2">
                                                            <!--begin::Svg Icon | path: icons/duotune/communication/com011.svg-->
                                                            <span class="svg-icon svg-icon-4 me-1">
                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M6 21C6 21.6 6.4 22 7 22H17C17.6 22 18 21.6 18 21V20H6V21Z" fill="currentColor"/>
                                                                    <path opacity="0.3" d="M17 2H7C6.4 2 6 2.4 6 3V20H18V3C18 2.4 17.6 2 17 2Z" fill="currentColor"/>
                                                                    <path d="M12 4C11.4 4 11 3.6 11 3V2H13V3C13 3.6 12.6 4 12 4Z" fill="currentColor"/>
                                                                </svg>
                                                            </span>
                                                            <!--end::Svg Icon-->{$EmployeeTblRow['phn_number']}</a>
                                                        </div>
                                                        <!--end::Info-->
                                                    </div>
                                                    <!--end::User-->
                                                </div>
                                                <!--end::Title-->
                                            </div>
                                            <!--end::Info-->
                                        </div>
                                        <!--end::Details-->
                                        <!--begin::Navs-->
                                        <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold">
                                            <!--begin::Nav item-->
                                            <li class="nav-item mt-2">
                                                <a class="nav-link text-active-primary ms-0 me-10 py-5 active" href="javascript:void(0)" id="ProfileOverView">Overview</a>
                                            </li>
                                            <!--end::Nav item-->
                                            <!--begin::Nav item-->
                                            <li class="nav-item mt-2">
                                                <a class="nav-link text-active-primary ms-0 me-10 py-5" href="javascript:void(0)" id="AccountSettings">Account Settings</a>
                                            </li>
                                            <!--end::Nav item-->
                                            <!--begin::Nav item-->
                                            <li class="nav-item mt-2">
                                                <a class="nav-link text-active-primary ms-0 me-10 py-5" href="javascript:void(0)" id="EmploymentProfileSettings">Employment Profile Settings</a>
                                            </li>
                                            <!--end::Nav item-->
                                        </ul>
                                        <!--begin::Navs-->
                                    </div>
                                </div>
                                <!--end::Navbar-->

                                <!--begin::Profile Over View-->
                                <div class="card mb-5 mb-xl-10 profile-details-view" id="kt_profile_details_view">
                                    <!--begin::Card header-->
                                    <div class="card-header cursor-pointer">
                                        <!--begin::Card title-->
                                        <div class="card-title m-0">
                                            <h3 class="fw-bold m-0">Profile Details</h3>
                                        </div>
                                        <!--end::Card title-->
                                    </div>
                                    <!--begin::Card header-->
                                    <!--begin::Card body-->
                                    <div class="card-body p-9">
                                        <!--begin::Row-->
                                        <div class="row mb-7">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">User Name</label>
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800">{$EmployeeTblRow['user_name']}</span>
                                            </div>
                                            <!--end::Col-->
                                        </div>
                                        <!--end::Row-->
                                        <!--begin::Row-->
                                        <div class="row mb-7">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">User Type</label>
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800">{$EmployeeTblRow['user_type']}</span>
                                            </div>
                                            <!--end::Col-->
                                        </div>
                                        <!--end::Row-->
                                        <!--begin::Input group-->
                                        <div class="row mb-7">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Account Status</label>
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-lg-8 fv-row">
                                                {$account_status}
                                            </div>
                                            <!--end::Col-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-7">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Full Name</label>
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-lg-8 d-flex align-items-center">
                                                <span class="fw-bold fs-6 text-gray-800 me-2">{$EmployeeTblRow['full_name']}</span>
                                            </div>
                                            <!--end::Col-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-7">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Gender</label>
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800 me-2">{$EmployeeTblRow['gender']}</span>
                                            </div>
                                            <!--end::Col-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-7">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Company</label>
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800 me-2">{$EmployeeTblRow['company_name']}</span>
                                            </div>
                                            <!--end::Col-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-7">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Department</label>
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800 me-2">{$EmployeeTblRow['department_name']}</span>
                                            </div>
                                            <!--end::Col-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-7">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Department Head</label>
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800 me-2">{$EmployeeTblRow['department_head']}</span>
                                            </div>
                                            <!--end::Col-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-7">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Designation</label>
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800">{$EmployeeTblRow['designation']}</span>
                                            </div>
                                            <!--end::Col-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-7">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Job Description</label>
                                            <!--end::Label-->
                                            <!--begin::Col-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800">{$EmployeeTblRow['job_description']}</span>
                                            </div>
                                            <!--end::Col-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-10">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Employment Type</label>
                                            <!--begin::Label-->
                                            <!--begin::Label-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800">{$EmployeeTblRow['employment_type']}</span>
                                            </div>
                                            <!--begin::Label-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-10">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Joining Date</label>
                                            <!--begin::Label-->
                                            <!--begin::Label-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800">{$joining_date_format}</span>
                                            </div>
                                            <!--begin::Label-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-10">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Work Shift</label>
                                            <!--begin::Label-->
                                            <!--begin::Label-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800">{$EmployeeTblRow['work_shift']}</span>
                                            </div>
                                            <!--begin::Label-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-10">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Shift Start Time</label>
                                            <!--begin::Label-->
                                            <!--begin::Label-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800">{$EmployeeTblRow['shift_start_time']}</span>
                                            </div>
                                            <!--begin::Label-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-10">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Shift End Time</label>
                                            <!--begin::Label-->
                                            <!--begin::Label-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800">{$EmployeeTblRow['shift_end_time']}</span>
                                            </div>
                                            <!--begin::Label-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-10">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Home Address</label>
                                            <!--begin::Label-->
                                            <!--begin::Label-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800">{$EmployeeTblRow['home_address']}</span>
                                            </div>
                                            <!--begin::Label-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-10">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Phone Number</label>
                                            <!--begin::Label-->
                                            <!--begin::Label-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800">{$EmployeeTblRow['phn_number']}</span>
                                            </div>
                                            <!--begin::Label-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-10">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Email Address</label>
                                            <!--begin::Label-->
                                            <!--begin::Label-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800">{$EmployeeTblRow['email_address']}</span>
                                            </div>
                                            <!--begin::Label-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-10">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">CNIC Number</label>
                                            <!--begin::Label-->
                                            <!--begin::Label-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800">{$EmployeeTblRow['cnic_number']}</span>
                                            </div>
                                            <!--begin::Label-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-10">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Basic Salary</label>
                                            <!--begin::Label-->
                                            <!--begin::Label-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800">{$EmployeeTblRow['basic_salary']}</span>
                                            </div>
                                            <!--begin::Label-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-10">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">House Rent Allowance</label>
                                            <!--begin::Label-->
                                            <!--begin::Label-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800">{$EmployeeTblRow['house_rent_allowance']}</span>
                                            </div>
                                            <!--begin::Label-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-10">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Special Allowance</label>
                                            <!--begin::Label-->
                                            <!--begin::Label-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800">{$EmployeeTblRow['special_allowance']}</span>
                                            </div>
                                            <!--begin::Label-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-10">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Conveyance Allowance</label>
                                            <!--begin::Label-->
                                            <!--begin::Label-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800">{$EmployeeTblRow['conveyance_allowance']}</span>
                                            </div>
                                            <!--begin::Label-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-10">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Educational Allowance</label>
                                            <!--begin::Label-->
                                            <!--begin::Label-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800">{$EmployeeTblRow['educational_allowance']}</span>
                                            </div>
                                            <!--begin::Label-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-10">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Medical Allowance</label>
                                            <!--begin::Label-->
                                            <!--begin::Label-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800">{$EmployeeTblRow['medical_allowance']}</span>
                                            </div>
                                            <!--begin::Label-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-10">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Food Allowance</label>
                                            <!--begin::Label-->
                                            <!--begin::Label-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800">{$EmployeeTblRow['food_allowance']}</span>
                                            </div>
                                            <!--begin::Label-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-10">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Gross Salary</label>
                                            <!--begin::Label-->
                                            <!--begin::Label-->
                                            <div class="col-lg-8">
                                                <span class="fw-bold fs-6 text-gray-800">{$EmployeeTblRow['gross_salary']}</span>
                                            </div>
                                            <!--begin::Label-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="row mb-10">
                                            <!--begin::Label-->
                                            <label class="col-lg-4 fw-semibold text-muted">Employment Status</label>
                                            <!--begin::Label-->
                                            <!--begin::Label-->
                                            <div class="col-lg-8">
                                                {$empStatus2}
                                            </div>
                                            <!--begin::Label-->
                                        </div>
                                        <!--end::Input group-->
                                        {$LastDayWorkDate}

                                    </div>
                                    <!--end::Card body-->
                                </div>
                                <!--end::Profile Over View-->

                                <!--begin::Account Settings-->
                                <div class="account-settings-view">
                                    <!--begin::Basic info-->
                                    <div class="card mb-5 mb-xl-10">
                                        <!--begin::Card header-->
                                        <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_account_profile_details" aria-expanded="true" aria-controls="kt_account_profile_details">
                                            <!--begin::Card title-->
                                            <div class="card-title m-0">
                                                <h3 class="fw-bold m-0">Account Settings</h3>
                                            </div>
                                            <!--end::Card title-->
                                        </div>
                                        <!--begin::Card header-->
                                        <!--begin::Content-->
                                        <div id="kt_account_settings_profile_details" class="collapse show">
                                            <!--begin::Form-->
                                            <form id="account_setting_basic_frm" class="form">
                                                <!--begin::Card body-->
                                                <div class="card-body border-top p-9">
                                                    <!--begin::Input group-->
                                                    <div class="row mb-6">
                                                        <!--begin::Label-->
                                                        <label class="col-lg-4 col-form-label required fw-semibold fs-6">User iD</label>
                                                        <!--end::Label-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-8 fv-row">
                                                            <input type="text" name="frm_user_id" id="frm_user_id" class="form-control form-control-lg form-control-solid" value="{$EmployeeTblRow['user_id']}" readonly />
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--end::Input group-->
                                                    <!--begin::Input group-->
                                                    <div class="row mb-6">
                                                        <!--begin::Label-->
                                                        <label class="col-lg-4 col-form-label required fw-semibold fs-6">User Name</label>
                                                        <!--end::Label-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-8 fv-row">
                                                            <input type="text" name="frm_user_name" id="frm_user_name" class="form-control form-control-lg form-control-solid" value="{$EmployeeTblRow['user_name']}" required/>
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--end::Input group-->
                                                    <!--begin::Input group-->
                                                    <div class="row mb-6">
                                                        <!--begin::Label-->
                                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">
                                                            <span class="required">User Type</span>
                                                        </label>
                                                        <!--end::Label-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-8 fv-row">
                                                            <select name="frm_user_type" id="frm_user_type" aria-label="Select a User Type" data-control="select2" class="form-select form-select-solid form-select-lg fw-semibold" data-hide-search="true">
                                                                <option value="{$EmployeeTblRow['user_type']}" selected>{$EmployeeTblRow['user_type']}</option>
                                                                <option value="Admin">Admin</option>
                                                                <option value="User">User</option>
                                                            </select>
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--end::Input group-->
                                                    <!--begin::Input group-->
                                                    <div class="row mb-6">
                                                        <!--begin::Label-->
                                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">
                                                            <span class="required">User Status</span>
                                                        </label>
                                                        <!--end::Label-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-8 fv-row">
                                                            <select name="frm_user_status" id="frm_user_status" aria-label="Select a User Status" data-control="select2" class="form-select form-select-solid form-select-lg fw-semibold" data-hide-search="true">
                                                                <option value="{$EmployeeTblRow['user_status']}" selected>{$EmployeeTblRow['user_status']}</option>
                                                                <option value="Active">Active</option>
                                                                <option value="Disabled">Disabled</option>
                                                            </select>
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--end::Input group-->
                                                </div>
                                                <!--end::Card body-->
                                                <!--begin::Actions-->
                                                <div class="card-footer d-flex justify-content-end py-6 px-9">
                                                    <button type="submit" class="btn btn-primary" id="account_setting_basic_frm_submit">Save Changes</button>
                                                </div>
                                                <!--end::Actions-->
                                            </form>
                                            <!--end::Form-->
                                        </div>
                                        <!--end::Content-->
                                    </div>
                                    <!--end::Basic info-->


                                    <!--begin::Password Reset-->
                                    <div class="card mb-5 mb-xl-10">
                                        <!--begin::Card header-->
                                        <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_account_password_reset" aria-expanded="true" aria-controls="kt_account_password_reset">
                                            <!--begin::Card title-->
                                            <div class="card-title m-0">
                                                <h3 class="fw-bold m-0">Reset Account Password</h3>
                                            </div>
                                            <!--end::Card title-->
                                        </div>
                                        <!--begin::Card header-->
                                        <!--begin::Content-->
                                        <div id="kt_account_password_reset" class="collapse show">
                                            <!--begin::Form-->
                                            <form id="account_setting_password_reset_frm" class="form">
                                                <!--begin::Card body-->
                                                <div class="card-body border-top p-9">

                                                    <!--begin::Input wrapper-->
                                                    <div class="position-relative mb-3">
                                                        <input class="form-control form-control-lg form-control-solid"
                                                            type="password" placeholder="" name="frm_new_password" id="frm_new_password" autocomplete="off" required />

                                                        <!--begin::Visibility toggle-->
                                                        <span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-n2">
                                                            <i class="bi bi-eye fs-2 toggle-password"></i>
                                                        </span>
                                                        <!--end::Visibility toggle-->
                                                    </div>
                                                    <!--end::Input wrapper-->

                                                </div>
                                                <!--end::Card body-->
                                                <input type="hidden" id="frm_password_reset_hidden_user_id" name="frm_password_reset_hidden_user_id" value="{$EmployeeTblRow['user_id']}">
                                                <!--begin::Actions-->
                                                <div class="card-footer d-flex justify-content-end py-6 px-9">
                                                    <button type="submit" class="btn btn-primary" id="account_setting_password_reset_frm_submit">Save Changes</button>
                                                </div>
                                                <!--end::Actions-->
                                            </form>
                                            <!--end::Form-->
                                        </div>
                                        <!--end::Content-->
                                    </div>
                                    <!--end::Password Reset-->


                                    <!--begin::Permission-->
                                    {$permission_module}
                                    <!--end::Permission-->



                                    <!--begin::Delete Account-->
                                    <div class="card">
                                        <!--begin::Card header-->
                                        <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_account_deactivate" aria-expanded="true" aria-controls="kt_account_deactivate">
                                            <div class="card-title m-0">
                                                <h3 class="fw-bold m-0">Delete Account</h3>
                                            </div>
                                        </div>
                                        <!--end::Card header-->
                                        <!--begin::Content-->
                                        <div id="kt_account_settings_deactivate" class="collapse show">
                                            <!--begin::Form-->

                                                <!--begin::Card body-->
                                                <div class="card-body border-top p-9">
                                                    <!--begin::Notice-->
                                                    <div class="notice d-flex bg-light-warning rounded border-warning border border-dashed mb-9 p-6">
                                                        <!--begin::Icon-->
                                                        <!--begin::Svg Icon | path: icons/duotune/general/gen044.svg-->
                                                        <span class="svg-icon svg-icon-2tx svg-icon-warning me-4">
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10" fill="currentColor" />
                                                                <rect x="11" y="14" width="7" height="2" rx="1" transform="rotate(-90 11 14)" fill="currentColor" />
                                                                <rect x="11" y="17" width="2" height="2" rx="1" transform="rotate(-90 11 17)" fill="currentColor" />
                                                            </svg>
                                                        </span>
                                                        <!--end::Svg Icon-->
                                                        <!--end::Icon-->
                                                        <!--begin::Wrapper-->
                                                        <div class="d-flex flex-stack flex-grow-1">
                                                            <!--begin::Content-->
                                                            <div class="fw-semibold">
                                                                <h4 class="text-gray-900 fw-bold">You Are Deleting Account</h4>
                                                                <div class="fs-6 text-gray-700">This action will delete the account and its data from database this action cannot be undo.
                                                            </div>
                                                            </div>
                                                            <!--end::Content-->
                                                        </div>
                                                        <!--end::Wrapper-->
                                                    </div>
                                                    <!--end::Notice-->

                                                </div>
                                                <!--end::Card body-->
                                                <!--begin::Card footer-->
                                                <div class="card-footer d-flex justify-content-end py-6 px-9">
                                                    <button id="kt_account_delete_emp"  data-id="{$EmployeeTblRow['user_id']}" class="btn btn-danger fw-semibold">Delete Account</button>
                                                </div>
                                                <!--end::Card footer-->

                                            <!--end::Form-->
                                        </div>
                                        <!--end::Content-->
                                    </div>
                                    <!--end::Deactivate Account-->
                                </div>
                                <!--end::Account Settings-->

                                <div class="employment-settings-view">

                                    <!--begin::empinfo-->
                                    <div class="card mb-5 mb-xl-10">
                                        <!--begin::Card header-->
                                        <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_account_profile_details" aria-expanded="true" aria-controls="kt_account_profile_details">
                                            <!--begin::Card title-->
                                            <div class="card-title m-0">
                                                <h3 class="fw-bold m-0">Employment profile data Details</h3>
                                            </div>
                                            <!--end::Card title-->
                                        </div>
                                        <!--begin::Card header-->
                                        <!--begin::Content-->
                                        <div id="kt_account_settings_profile_details" class="collapse show">
                                            <!--begin::Form-->
                                            <form id="emp_details_edit_frm" class="form">
                                                <!--begin::Card body-->
                                                <div class="card-body border-top p-9">

                                                    <!--begin::Input group-->
                                                    <div class="row mb-6">
                                                        <!--begin::Label-->
                                                        <label class="col-lg-4 col-form-label required fw-semibold fs-6">Full Name</label>
                                                        <!--end::Label-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-8 fv-row">
                                                            <input type="text" name="emp_frm_full_name" id="emp_frm_full_name"class="form-control form-control-lg form-control-solid text-capitalize" placeholder="Enter Full Name" value="{$EmployeeTblRow['full_name']}" required/>
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--end::Input group-->


                                                    <!--begin::Input group-->
                                                    <div class="row mb-6">
                                                        <!--begin::Label-->
                                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">
                                                            <span class="required">Gender</span>
                                                        </label>
                                                        <!--end::Label-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-8 fv-row">
                                                            <select name="emp_frm_gender" id="emp_frm_gender"  class="form-select form-select-solid form-select-lg fw-semibold" required>
                                                            <option value="{$EmployeeTblRow['gender']}" selected>{$EmployeeTblRow['gender']}</option>
                                                            <option value="Male">Male</option>
                                                            <option value="Female">Female</option>
                                                            </select>
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--end::Input group-->

                                                    <!--begin::Input group-->
                                                    <div class="row mb-6">
                                                        <!--begin::Label-->
                                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">
                                                            <span class="required">Company</span>
                                                        </label>
                                                        <!--end::Label-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-8 fv-row">
                                                            <select name="emp_frm_company" id="emp_frm_company"  class="form-select form-select-solid form-select-lg fw-semibold" required>
                                                            <option value="{$EmployeeTblRow['company_id']}" selected>{$EmployeeTblRow['company_name']}</option>
                                                            {$company_list}
                                                            </select>
                                                            <input type="hidden" id="hid_emp_frm_company" name="hid_emp_frm_company" value="{$EmployeeTblRow['company_name']}">
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--end::Input group-->

                                                    <!--begin::Input group-->
                                                    <div class="row mb-6">
                                                        <!--begin::Label-->
                                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">
                                                            <span class="required">Department</span>
                                                        </label>
                                                        <!--end::Label-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-8 fv-row">
                                                            <select name="emp_frm_department_name" id="emp_frm_department_name"  class="form-select form-select-solid form-select-lg fw-semibold" required>
                                                            <option value="{$EmployeeTblRow['department_id']}" selected>{$EmployeeTblRow['department_name']}</option>
                                                            {$department_list}
                                                            </select>
                                                            <input type="hidden" id="hid_emp_frm_department_name" name="hid_emp_frm_department_name" value="{$EmployeeTblRow['department_name']}">
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--end::Input group-->

                                                    <!--begin::Input group-->
                                                    <div class="row mb-6">
                                                        <!--begin::Label-->
                                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">
                                                            <span class="required">Department Head</span>
                                                        </label>
                                                        <!--end::Label-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-8 fv-row">
                                                            <select name="emp_frm_department_head" id="emp_frm_department_head"  class="form-select form-select-solid form-select-lg fw-semibold" required>
                                                            <option value="{$EmployeeTblRow['department_head']}" selected>{$EmployeeTblRow['department_head']}</option>
                                                            <option value="Yes">Yes</option>
                                                            <option value="No">No</option>
                                                            </select>
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--end::Input group-->


                                                    <!--begin::Input group-->
                                                    <div class="row mb-6">
                                                        <!--begin::Label-->
                                                        <label class="col-lg-4 col-form-label required fw-semibold fs-6">Designation</label>
                                                        <!--end::Label-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-8 fv-row">
                                                            <input type="text" name="emp_frm_designation" id="emp_frm_designation"class="form-control form-control-lg form-control-solid" placeholder="Enter Employee Designation" value="{$EmployeeTblRow['designation']}" required/>
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--end::Input group-->

                                                    <!--begin::Input group-->
                                                    <div class="row mb-6">
                                                        <!--begin::Label-->
                                                        <label class="col-lg-4 col-form-label required fw-semibold fs-6">Job Description(JD)</label>
                                                        <!--end::Label-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-8 fv-row">
                                                            <input type="text" name="emp_frm_job_description" id="emp_frm_job_description"class="form-control form-control-lg form-control-solid" placeholder="Enter Employee JD" value="{$EmployeeTblRow['job_description']}" required/>
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--end::Input group-->

                                                    <!--begin::Input group-->
                                                    <div class="row mb-6">
                                                        <!--begin::Label-->
                                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">
                                                            <span class="required">Employment Type</span>
                                                        </label>
                                                        <!--end::Label-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-8 fv-row">
                                                            <select name="emp_frm_employment_type" id="emp_frm_employment_type"  class="form-select form-select-solid form-select-lg fw-semibold" required>
                                                            <option value="{$EmployeeTblRow['employment_type']}" selected>{$EmployeeTblRow['employment_type']}</option>
                                                            <option value="Full-time">Full-time</option>
                                                            <option value="Part-time">Part-time</option>
                                                            <option value="Contract">Contract</option>
                                                            <option value="Temporary">Temporary</option>
                                                            <option value="Interim">Interim</option>
                                                            <option value="Volunteer">Volunteer</option>
                                                            </select>
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--end::Input group-->

                                                    <!--begin::Input group-->
                                                    <div class="row mb-6">
                                                        <!--begin::Label-->
                                                        <label class="col-lg-4 col-form-label required fw-semibold fs-6">Joining Date</label>
                                                        <!--end::Label-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-8 fv-row">
                                                            <!--begin::Wrapper-->
                                                            <div class="position-relative d-flex align-items-center">
                                                                <!--begin::Icon-->
                                                                <!--begin::Svg Icon | path: icons/duotune/general/gen014.svg-->
                                                                <span class="svg-icon svg-icon-2 position-absolute mx-4">
                                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path opacity="0.3" d="M21 22H3C2.4 22 2 21.6 2 21V5C2 4.4 2.4 4 3 4H21C21.6 4 22 4.4 22 5V21C22 21.6 21.6 22 21 22Z" fill="currentColor" />
                                                                        <path d="M6 6C5.4 6 5 5.6 5 5V3C5 2.4 5.4 2 6 2C6.6 2 7 2.4 7 3V5C7 5.6 6.6 6 6 6ZM11 5V3C11 2.4 10.6 2 10 2C9.4 2 9 2.4 9 3V5C9 5.6 9.4 6 10 6C10.6 6 11 5.6 11 5ZM15 5V3C15 2.4 14.6 2 14 2C13.4 2 13 2.4 13 3V5C13 5.6 13.4 6 14 6C14.6 6 15 5.6 15 5ZM19 5V3C19 2.4 18.6 2 18 2C17.4 2 17 2.4 17 3V5C17 5.6 17.4 6 18 6C18.6 6 19 5.6 19 5Z" fill="currentColor" />
                                                                        <path d="M8.8 13.1C9.2 13.1 9.5 13 9.7 12.8C9.9 12.6 10.1 12.3 10.1 11.9C10.1 11.6 10 11.3 9.8 11.1C9.6 10.9 9.3 10.8 9 10.8C8.8 10.8 8.59999 10.8 8.39999 10.9C8.19999 11 8.1 11.1 8 11.2C7.9 11.3 7.8 11.4 7.7 11.6C7.6 11.8 7.5 11.9 7.5 12.1C7.5 12.2 7.4 12.2 7.3 12.3C7.2 12.4 7.09999 12.4 6.89999 12.4C6.69999 12.4 6.6 12.3 6.5 12.2C6.4 12.1 6.3 11.9 6.3 11.7C6.3 11.5 6.4 11.3 6.5 11.1C6.6 10.9 6.8 10.7 7 10.5C7.2 10.3 7.49999 10.1 7.89999 10C8.29999 9.90003 8.60001 9.80003 9.10001 9.80003C9.50001 9.80003 9.80001 9.90003 10.1 10C10.4 10.1 10.7 10.3 10.9 10.4C11.1 10.5 11.3 10.8 11.4 11.1C11.5 11.4 11.6 11.6 11.6 11.9C11.6 12.3 11.5 12.6 11.3 12.9C11.1 13.2 10.9 13.5 10.6 13.7C10.9 13.9 11.2 14.1 11.4 14.3C11.6 14.5 11.8 14.7 11.9 15C12 15.3 12.1 15.5 12.1 15.8C12.1 16.2 12 16.5 11.9 16.8C11.8 17.1 11.5 17.4 11.3 17.7C11.1 18 10.7 18.2 10.3 18.3C9.9 18.4 9.5 18.5 9 18.5C8.5 18.5 8.1 18.4 7.7 18.2C7.3 18 7 17.8 6.8 17.6C6.6 17.4 6.4 17.1 6.3 16.8C6.2 16.5 6.10001 16.3 6.10001 16.1C6.10001 15.9 6.2 15.7 6.3 15.6C6.4 15.5 6.6 15.4 6.8 15.4C6.9 15.4 7.00001 15.4 7.10001 15.5C7.20001 15.6 7.3 15.6 7.3 15.7C7.5 16.2 7.7 16.6 8 16.9C8.3 17.2 8.6 17.3 9 17.3C9.2 17.3 9.5 17.2 9.7 17.1C9.9 17 10.1 16.8 10.3 16.6C10.5 16.4 10.5 16.1 10.5 15.8C10.5 15.3 10.4 15 10.1 14.7C9.80001 14.4 9.50001 14.3 9.10001 14.3C9.00001 14.3 8.9 14.3 8.7 14.3C8.5 14.3 8.39999 14.3 8.39999 14.3C8.19999 14.3 7.99999 14.2 7.89999 14.1C7.79999 14 7.7 13.8 7.7 13.7C7.7 13.5 7.79999 13.4 7.89999 13.2C7.99999 13 8.2 13 8.5 13H8.8V13.1ZM15.3 17.5V12.2C14.3 13 13.6 13.3 13.3 13.3C13.1 13.3 13 13.2 12.9 13.1C12.8 13 12.7 12.8 12.7 12.6C12.7 12.4 12.8 12.3 12.9 12.2C13 12.1 13.2 12 13.6 11.8C14.1 11.6 14.5 11.3 14.7 11.1C14.9 10.9 15.2 10.6 15.5 10.3C15.8 10 15.9 9.80003 15.9 9.70003C15.9 9.60003 16.1 9.60004 16.3 9.60004C16.5 9.60004 16.7 9.70003 16.8 9.80003C16.9 9.90003 17 10.2 17 10.5V17.2C17 18 16.7 18.4 16.2 18.4C16 18.4 15.8 18.3 15.6 18.2C15.4 18.1 15.3 17.8 15.3 17.5Z" fill="currentColor" />
                                                                    </svg>
                                                                </span>
                                                                <!--end::Svg Icon-->
                                                                <!--end::Icon-->
                                                                <!--begin::Input-->
                                                                <input class="form-control form-control-solid ps-12" placeholder="Pick a date" name="emp_frm_joining_date" id="emp_frm_joining_date" value="{$EmployeeTblRow['joining_date']}" required/>
                                                                <!--end::Input-->
                                                            </div>
                                                            <!--end::Wrapper-->
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--end::Input group-->


                                                    <!--begin::Input group-->
                                                    <div class="row mb-6">
                                                        <!--begin::Label-->
                                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">
                                                            <span class="required">Work Shift</span>
                                                        </label>
                                                        <!--end::Label-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-8 fv-row">
                                                            <select name="emp_frm_work_shift" id="emp_frm_work_shift"  class="form-select form-select-solid form-select-lg fw-semibold" required>
                                                            <option value="{$EmployeeTblRow['work_shift']}" selected>{$EmployeeTblRow['work_shift']}</option>
                                                            <option value="First Shift">First Shift</option>
                                                            <option value="Second Shift">Second Shift</option>
                                                            <option value="Third Shift">Third Shift</option>
                                                            </select>
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--end::Input group-->

                                                    <!--begin::Input group-->
                                                    <div class="row mb-6">
                                                        <!--begin::Label-->
                                                        <label class="col-lg-4 col-form-label required fw-semibold fs-6">Shift Timing</label>
                                                        <!--end::Label-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-8">
                                                            <!--begin::Row-->
                                                            <div class="row">
                                                                <!--begin::Col-->
                                                                <div class="col-lg-6 fv-row">
                                                                    <input type="text" name="emp_frm_shift_start_time" id="emp_frm_shift_start_time" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" value="{$EmployeeTblRow['shift_start_time']}" required/>
                                                                    <div class="form-text">Shift Start Time</div>
                                                                </div>
                                                                <!--end::Col-->
                                                                <!--begin::Col-->
                                                                <div class="col-lg-6 fv-row">
                                                                    <input type="text" name="emp_frm_shift_end_time" id="emp_frm_shift_end_time" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" value="{$EmployeeTblRow['shift_end_time']}" required/>
                                                                    <div class="form-text">Shift End Time</div>
                                                                </div>
                                                                <!--end::Col-->
                                                            </div>
                                                            <!--end::Row-->
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--end::Input group-->


                                                    <!--begin::Input group-->
                                                    <div class="row mb-6">
                                                        <!--begin::Label-->
                                                        <label class="col-lg-4 col-form-label required fw-semibold fs-6">Current resident address</label>
                                                        <!--end::Label-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-8 fv-row">
                                                            <input type="text" name="emp_frm_home_address" id="emp_frm_home_address"class="form-control form-control-lg form-control-solid" placeholder="Enter resident address" value="{$EmployeeTblRow['home_address']}" required/>
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--end::Input group-->

                                                    <!--begin::Input group-->
                                                    <div class="row mb-6">
                                                        <!--begin::Label-->
                                                        <label class="col-lg-4 col-form-label required fw-semibold fs-6">Phone Number</label>
                                                        <!--end::Label-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-8 fv-row">
                                                            <input type="text" name="emp_frm_phn_number" id="emp_frm_phn_number"class="form-control form-control-lg form-control-solid" placeholder="Enter Phone Number" value="{$EmployeeTblRow['phn_number']}" required/>
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--end::Input group-->

                                                    <!--begin::Input group-->
                                                    <div class="row mb-6">
                                                        <!--begin::Label-->
                                                        <label class="col-lg-4 col-form-label required fw-semibold fs-6">Email address</label>
                                                        <!--end::Label-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-8 fv-row">
                                                            <input type="email" name="emp_frm_email_address" id="emp_frm_email_address"class="form-control form-control-lg form-control-solid" placeholder="Enter Email" value="{$EmployeeTblRow['email_address']}" required/>
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--end::Input group-->

                                                    <!--begin::Input group-->
                                                    <div class="row mb-6">
                                                        <!--begin::Label-->
                                                        <label class="col-lg-4 col-form-label required fw-semibold fs-6">CNIC Number</label>
                                                        <!--end::Label-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-8 fv-row">
                                                            <input type="text" name="emp_frm_cnic_number" id="emp_frm_cnic_number"class="form-control form-control-lg form-control-solid" placeholder="Enter CNIC" value="{$EmployeeTblRow['cnic_number']}" minlength="13" maxlength="13" required/>
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--end::Input group-->


                                                    <!--begin::Input group-->
                                                    <div class="row mb-6">
                                                        <!--begin::Label-->
                                                        <label class="col-lg-4 col-form-label required fw-semibold fs-6">Salary / Allowances</label>
                                                        <!--end::Label-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-8">
                                                            <!--begin::Row-->
                                                            <div class="row">
                                                                <!--begin::Col-->
                                                                <div class="col-lg-6 fv-row pb-2">
                                                                    <input type="text" name="emp_frm_basic_salary" id="emp_frm_basic_salary" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"  value="{$EmployeeTblRow['basic_salary']}" required/>
                                                                    <div class="form-text">Basic Salary</div>
                                                                </div>
                                                                <!--end::Col-->
                                                                <!--begin::Col-->
                                                                <div class="col-lg-6 fv-row pb-2">
                                                                    <input type="text" name="emp_frm_house_rent_allowance" id="emp_frm_house_rent_allowance" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"  value="{$EmployeeTblRow['house_rent_allowance']}" required/>
                                                                    <div class="form-text">House Rent Allowance</div>
                                                                </div>
                                                                <!--end::Col-->
                                                                <!--begin::Col-->
                                                                <div class="col-lg-6 fv-row pb-2">
                                                                    <input type="text" name="emp_frm_special_allowance" id="emp_frm_special_allowance" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"  value="{$EmployeeTblRow['special_allowance']}" required/>
                                                                    <div class="form-text">Special Allowance</div>
                                                                </div>
                                                                <!--end::Col-->
                                                                <!--begin::Col-->
                                                                <div class="col-lg-6 fv-row pb-2">
                                                                    <input type="text" name="emp_frm_conveyance_allowance" id="emp_frm_conveyance_allowance" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"  value="{$EmployeeTblRow['conveyance_allowance']}" required/>
                                                                    <div class="form-text">Conveyance Allowance</div>
                                                                </div>
                                                                <!--end::Col-->
                                                                <!--begin::Col-->
                                                                <div class="col-lg-6 fv-row pb-2">
                                                                    <input type="text" name="emp_frm_educational_allowance" id="emp_frm_educational_allowance" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"  value="{$EmployeeTblRow['educational_allowance']}" required/>
                                                                    <div class="form-text">Educational Allowance</div>
                                                                </div>
                                                                <!--end::Col-->
                                                                <!--begin::Col-->
                                                                <div class="col-lg-6 fv-row pb-2">
                                                                    <input type="text" name="emp_frm_medical_allowance" id="emp_frm_medical_allowance" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"  value="{$EmployeeTblRow['medical_allowance']}" required/>
                                                                    <div class="form-text">Medical Allowance</div>
                                                                </div>
                                                                <!--end::Col-->
                                                                <!--begin::Col-->
                                                                <div class="col-lg-6 fv-row">
                                                                    <input type="text" name="emp_frm_food_allowance" id="emp_frm_food_allowance" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"  value="{$EmployeeTblRow['food_allowance']}" required/>
                                                                    <div class="form-text">Food Allowance</div>
                                                                </div>
                                                                <!--end::Col-->


                                                            </div>
                                                            <!--end::Row-->
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--end::Input group-->

                                                    <!--begin::Input group-->
                                                    <div class="row mb-6">
                                                        <!--begin::Label-->
                                                        <label class="col-lg-4 col-form-label fw-semibold fs-6">
                                                            <span class="required">Employment Status</span>
                                                        </label>
                                                        <!--end::Label-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-8 fv-row">
                                                            <select name="emp_frm_employment_status" id="emp_frm_employment_status"  class="form-select form-select-solid form-select-lg fw-semibold" required>
                                                            <option value="{$EmployeeTblRow['employment_status']}" selected>{$EmployeeTblRow['employment_status']}</option>
                                                            <option value="OnBoard">OnBoard</option>
                                                            <option value="WFH">WFH(Work From Home)</option>
                                                            <option value="Resigned">Resigned</option>
                                                            <option value="Left">Left</option>
                                                            <option value="Terminated">Terminated</option>
                                                            </select>
                                                        </div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--end::Input group-->

                                                </div>
                                                <!--end::Card body-->
                                                <input type="hidden" name="emp_frm_uid_hid" id="emp_frm_uid_hid" value="{$EmployeeTblRow['user_id']}">
                                                <!--begin::Actions-->
                                                <div class="card-footer d-flex justify-content-end py-6 px-9">
                                                    <button type="submit" class="btn btn-primary" id="emp_details_edit_frm_submit">Save Changes</button>
                                                </div>
                                                <!--end::Actions-->
                                            </form>
                                            <!--end::Form-->
                                        </div>
                                        <!--end::Content-->
                                    </div>
                                    <!--end::emp info-->

                                </div>

                            </div>
                            <!--end::Container-->
                        </div>
                        <!--end::Post-->

                        <script>
                            $(document).ready(function(){

                                //if click on profile overview in profile page
                                $(document).on('click', '#ProfileOverView', function(){
                                    //hide section
                                    $(".account-settings-view").hide();
                                    $(".employment-settings-view").hide();
                                    //remove class
                                    $("#AccountSettings").removeClass("active");
                                    $("#EmploymentProfileSettings").removeClass("active");

                                    //show section
                                    $(".profile-details-view").show();
                                    //add class
                                    $("#ProfileOverView").addClass("active");
                                });

                                //if click on account settings in profile page
                                $(document).on('click', '#AccountSettings', function(){
                                    //hide section
                                    $(".profile-details-view").hide();
                                    $(".employment-settings-view").hide();
                                    //remove active class
                                    $("#ProfileOverView").removeClass("active");
                                    $("#EmploymentProfileSettings").removeClass("active");
                                    //show section
                                    $(".account-settings-view").show();
                                    //add class
                                    $("#AccountSettings").addClass("active");
                                });

                                //if click on employment settings in profile page
                                $(document).on('click', '#EmploymentProfileSettings', function(){
                                    //hide section
                                    $(".profile-details-view").hide();
                                    $(".account-settings-view").hide();

                                    //remove active class
                                    $("#ProfileOverView").removeClass("active");
                                    $("#AccountSettings").removeClass("active");
                                    //show section
                                    $(".employment-settings-view").show();
                                    //add class
                                    $("#EmploymentProfileSettings").addClass("active");
                                });


                                //text only and digits on user name input
                                $('#frm_user_name').bind('keyup blur', function() {
                                    $(this).val(function(i, val) {
                                        return val.replace(/[^a-z0-9]/gi,'');
                                    });
                                });
                                // end text only on user name input

                                //filter dupe in select options
                                var usedNames = {};
                                $("select > option").each(function () {
                                    if (usedNames[this.value]) {
                                        $(this).remove();
                                    } else {
                                        usedNames[this.value] = this.text;
                                    }
                                });


                                //text only on full Name input
                                $('#emp_frm_full_name').bind('keyup blur', function() {
                                    $(this).val(function(i, val) {
                                        return val.replace(/[^a-zA-Z ]/gi,'');
                                    });
                                });
                                // end text only on full Name input


                                //date picker on joing date
                                $("#emp_frm_joining_date").flatpickr({
                                    dateFormat: "Y-m-d",
                                });

                                // Mask input on shift start time input
                                Inputmask({
                                    "mask" : "99:99:99"
                                }).mask("#emp_frm_shift_start_time");

                                // Mask input on shift end time input
                                Inputmask({
                                    "mask" : "99:99:99"
                                }).mask("#emp_frm_shift_end_time");

                                // Mask input on phone number
                                Inputmask({
                                    "mask" : "9999999999"
                                }).mask("#emp_frm_phn_number");



                                //Number only on allowence inputs
                                $('#emp_frm_basic_salary').bind('keyup blur', function() {
                                    $(this).val(function(i, val) {
                                        return val.replace(/[^0-9]/gi,'');
                                    });
                                });
                                $('#emp_frm_house_rent_allowance').bind('keyup blur', function() {
                                    $(this).val(function(i, val) {
                                        return val.replace(/[^0-9]/gi,'');
                                    });
                                });
                                $('#emp_frm_special_allowance').bind('keyup blur', function() {
                                    $(this).val(function(i, val) {
                                        return val.replace(/[^0-9]/gi,'');
                                    });
                                });
                                $('#emp_frm_conveyance_allowance').bind('keyup blur', function() {
                                    $(this).val(function(i, val) {
                                        return val.replace(/[^0-9]/gi,'');
                                    });
                                });
                                $('#emp_frm_educational_allowance').bind('keyup blur', function() {
                                    $(this).val(function(i, val) {
                                        return val.replace(/[^0-9]/gi,'');
                                    });
                                });
                                $('#emp_frm_medical_allowance').bind('keyup blur', function() {
                                    $(this).val(function(i, val) {
                                        return val.replace(/[^0-9]/gi,'');
                                    });
                                });
                                $('#emp_frm_food_allowance').bind('keyup blur', function() {
                                    $(this).val(function(i, val) {
                                        return val.replace(/[^0-9]/gi,'');
                                    });
                                });
                                // end Number only on allowence inputs


                                //toggle password visible
                                $(document).on('click', '.toggle-password', function() {

                                    $(this).toggleClass("bi-eye-slash bi-eye");

                                    var input = $("#frm_new_password");
                                    input.attr('type') === 'password' ? input.attr('type','text') : input.attr('type','password')
                                });



                                //on company select fetch department list
                                $(document).on('change', '#emp_frm_company', function(e){
                                    e.preventDefault();
                                    var compnayid = $(this).val();

                                    //call ajax
                                    $.ajax({
                                        type: "POST",
                                        url: 'inc/actions/events/dropdown/fetch-department-dropdown-options.php',
                                        data: {
                                            compnayid:compnayid
                                        },
                                        success: function (html) {
                                            $('#emp_frm_department_name').html(html);
                                        },
                                        error: function(html){
                                            alert('There is an error fetching department list');
                                        }
                                    });
                                    //end call ajax

                                });


                                //get company name for select option text
                                $(document).on("change", "#emp_frm_company", function() {
                                    var com_name = $(this).find("option:selected").text();
                                    $('#hid_emp_frm_company').val(com_name);
                                });


                                //get department name for select option text
                                $(document).on("change", "#emp_frm_department_name", function() {
                                    var dep_name = $(this).find("option:selected").text();
                                    $('#hid_emp_frm_department_name').val(dep_name);
                                });



                            });
                        </script>



                    HTML;


        }else{
            $output = <<<HTML
                        <!--begin::Toolbar-->
                        <div class="toolbar" id="kt_toolbar">
                            <!--begin::Container-->
                            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                                <!--begin::Page title-->
                                <div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center me-3 flex-wrap mb-5 mb-lg-0 lh-1">
                                    <!--begin::Title-->
                                    <h1 class="d-flex align-items-center text-dark fw-bold my-1 fs-3">Employee Account Profile Page</h1>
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
                                                    </span></span><br />You dont have a permission to access this page</div>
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
        }
    }

}
 echo json_encode($output);

?>

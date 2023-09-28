<?php
/*
File Name account-creation-model.php
Dir: /template-parts/models
Author: Hamza khan (magic.ha2001@gmail.com)
Desc: account creation model
*/
?>


<!--begin::Modal - Create account-->
<div class="modal fade" id="new_emp_account_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-fullscreen p-9">
        <!--begin::Modal content-->
        <div class="modal-content modal-rounded">
            <!--begin::Modal header-->
            <div class="modal-header">
                <!--begin::Title-->
                <h2>Create New Employee Account</h2>
                <!--end::Title-->
                <!--begin::Close-->
                <div class="btn btn-sm btn-icon btn-active-color-primary close-new-acc-modal" data-bs-dismiss="modal">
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
            <div class="modal-body scroll-y m-5">
                <!--begin::Stepper-->
                <div class="stepper stepper-links d-flex flex-column" id="kt_create_account_stepper">
                    <!--begin::Nav-->
                    <div class="stepper-nav py-5">
                        <!--begin::Step 1-->
                        <div class="stepper-item current" data-kt-stepper-element="nav">
                            <h3 class="stepper-title">Basic Account Details</h3>
                        </div>
                        <!--end::Step 1-->
                        <!--begin::Step 2-->
                        <div class="stepper-item" data-kt-stepper-element="nav">
                            <h3 class="stepper-title">Account Permissions</h3>
                        </div>
                        <!--end::Step 2-->

                        <!--begin::Step 3-->
                        <div class="stepper-item" data-kt-stepper-element="nav">
                            <h3 class="stepper-title">Employment Details</h3>
                        </div>
                        <!--end::Step 3-->

                        <!--begin::Step 4-->
                        <div class="stepper-item" data-kt-stepper-element="nav">
                            <h3 class="stepper-title">Completed</h3>
                        </div>
                        <!--end::Step 4-->
                    </div>
                    <!--end::Nav-->
                    <!--begin::Form-->
                    <form class="mx-auto mw-600px w-100 py-10" novalidate="novalidate" id="kt_create_account_form">
                        <!--begin::Step 1-->
                        <div class="current" data-kt-stepper-element="content">
                            <!--begin::Wrapper-->
                            <div class="w-100">
                                <!--begin::Heading-->
                                <div class="pb-10 pb-lg-15">
                                    <!--begin::Title-->
                                    <h2 class="fw-bold d-flex align-items-center text-dark">Enter Basic Account Details
                                    </h2>
                                    <!--end::Title-->
                                    <!--begin::Notice-->
                                    <div class="text-muted fw-semibold fs-6">these settings use for authentication of employee account. double check before submit.
                                    </div>
                                    <!--end::Notice-->
                                </div>
                                <!--end::Heading-->
                                <!--begin::Input group-->
                                <div class="fv-row">
                                    <!--begin::Row-->
                                    <div class="row">
                                        <!--begin::Col-->
                                        <div class="col-lg-6">
                                            <!--begin::Option-->
                                            <input type="radio" class="btn-check" name="user_type" value="User" id="kt_create_account_form_account_type_personal" />
                                            <label class="btn btn-outline btn-outline-dashed btn-active-light-primary p-7 d-flex align-items-center mb-10" for="kt_create_account_form_account_type_personal">
                                                <!--begin::Svg Icon | path: icons/duotune/communication/com005.svg-->
                                                <span class="svg-icon svg-icon-3x me-5">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M20 14H18V10H20C20.6 10 21 10.4 21 11V13C21 13.6 20.6 14 20 14ZM21 19V17C21 16.4 20.6 16 20 16H18V20H20C20.6 20 21 19.6 21 19ZM21 7V5C21 4.4 20.6 4 20 4H18V8H20C20.6 8 21 7.6 21 7Z" fill="currentColor" />
                                                        <path opacity="0.3" d="M17 22H3C2.4 22 2 21.6 2 21V3C2 2.4 2.4 2 3 2H17C17.6 2 18 2.4 18 3V21C18 21.6 17.6 22 17 22ZM10 7C8.9 7 8 7.9 8 9C8 10.1 8.9 11 10 11C11.1 11 12 10.1 12 9C12 7.9 11.1 7 10 7ZM13.3 16C14 16 14.5 15.3 14.3 14.7C13.7 13.2 12 12 10.1 12C8.10001 12 6.49999 13.1 5.89999 14.7C5.59999 15.3 6.19999 16 7.39999 16H13.3Z" fill="currentColor" />
                                                    </svg>
                                                </span>
                                                <!--end::Svg Icon-->
                                                <!--begin::Info-->
                                                <span class="d-block fw-semibold text-start">
                                                    <span class="text-dark fw-bold d-block fs-4 mb-2">Simple User Account</span>
                                                    <span class="text-muted fw-semibold fs-6">Simple user account with limited privileges </span>
                                                </span>
                                                <!--end::Info-->
                                            </label>
                                            <!--end::Option-->
                                        </div>
                                        <!--end::Col-->
                                        <!--begin::Col-->
                                        <div class="col-lg-6">
                                            <!--begin::Option-->
                                            <input type="radio" class="btn-check" name="user_type" value="Admin" id="kt_create_account_form_account_type_corporate" />
                                            <label class="btn btn-outline btn-outline-dashed btn-active-light-primary p-7 d-flex align-items-center" for="kt_create_account_form_account_type_corporate">
                                                <!--begin::Svg Icon | path: icons/duotune/finance/fin006.svg-->
                                                <span class="svg-icon svg-icon-3x me-5">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path opacity="0.3" d="M20 15H4C2.9 15 2 14.1 2 13V7C2 6.4 2.4 6 3 6H21C21.6 6 22 6.4 22 7V13C22 14.1 21.1 15 20 15ZM13 12H11C10.5 12 10 12.4 10 13V16C10 16.5 10.4 17 11 17H13C13.6 17 14 16.6 14 16V13C14 12.4 13.6 12 13 12Z" fill="currentColor" />
                                                        <path d="M14 6V5H10V6H8V5C8 3.9 8.9 3 10 3H14C15.1 3 16 3.9 16 5V6H14ZM20 15H14V16C14 16.6 13.5 17 13 17H11C10.5 17 10 16.6 10 16V15H4C3.6 15 3.3 14.9 3 14.7V18C3 19.1 3.9 20 5 20H19C20.1 20 21 19.1 21 18V14.7C20.7 14.9 20.4 15 20 15Z" fill="currentColor" />
                                                    </svg>
                                                </span>
                                                <!--end::Svg Icon-->
                                                <!--begin::Info-->
                                                <span class="d-block fw-semibold text-start">
                                                    <span class="text-dark fw-bold d-block fs-4 mb-2">Admin Account</span>
                                                    <span class="text-muted fw-semibold fs-6">Admin user account with full privileges</span>
                                                </span>
                                                <!--end::Info-->
                                            </label>
                                            <!--end::Option-->
                                        </div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Row-->
                                </div>
                                <!--end::Input group-->

                                <!--begin::Input group-->
                                <div class="mb-10 fv-row">
                                    <!--begin::Label-->
                                    <label class="form-label required">User Name</label>
                                    <!--end::Label-->
                                    <!--begin::Input-->
                                    <input type="text" class="form-control form-control-sm" name="user_name" id="user_name" placeholder="" value=""/>
                                    <!--end::Input-->
                                    <!--begin::Hint-->
                                    <div class="form-text">Enter user name with no space or digits and special char</div>
                                    <!--end::Hint-->
                                </div>
                                <!--end::Input group-->

                                <!--begin::Password wrapper-->
                                <div class="fv-row" data-kt-password-meter="true">
                                    <!--begin::Wrapper-->
                                    <div class="mb-1">
                                        <!--begin::Label-->
                                        <label class="form-label fw-semibold fs-6 mb-2 required">
                                            User Password
                                        </label>
                                        <!--end::Label-->

                                        <!--begin::Password wrapper-->
                                        <div class="position-relative mb-3">
                                            <input class="form-control form-control-sm"
                                                type="password" placeholder="" name="user_password" id="user_password" autocomplete="off" />

                                            <!--begin::Visibility toggle-->
                                            <span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-n2"
                                                data-kt-password-meter-control="visibility">
                                                <i class="bi bi-eye-slash fs-2"></i>

                                                <i class="bi bi-eye fs-2 d-none"></i>
                                            </span>
                                            <!--end::Visibility toggle-->
                                        </div>
                                        <!--end::Password wrapper-->

                                        <!--begin::Highlight meter-->
                                        <div class="d-flex align-items-center mb-3" data-kt-password-meter-control="highlight">
                                            <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px me-2"></div>
                                            <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px me-2"></div>
                                            <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px me-2"></div>
                                            <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px"></div>
                                        </div>
                                        <!--end::Highlight meter-->
                                    </div>
                                    <!--end::Wrapper-->

                                    <!--begin::Hint-->
                                    <div class="text-muted">
                                        Use 8 or more characters with a mix of letters, numbers & symbols.
                                    </div>
                                    <!--end::Hint-->
                                </div>
                                <!--end::Main wrapper-->



                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Step 1-->

                        <!--begin::Step 2-->
                        <div data-kt-stepper-element="content">
                            <!--begin::Wrapper-->
                            <div class="w-100">
                                <!--begin::Heading-->
                                <div class="pb-10 pb-lg-15">
                                    <!--begin::Title-->
                                    <h2 class="fw-bold text-dark">Account Permissions</h2>
                                    <!--end::Title-->
                                    <!--begin::Notice-->
                                    <div class="text-danger fw-semibold fs-6">
                                        <span id="checked-msg"></span>
                                    </div>
                                    <!--end::Notice-->
                                </div>
                                <!--end::Heading-->
                                <!--begin::Input group-->
                                <div class="mb-10 fv-row">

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
                                                            <input class="form-check-input check-here" type="checkbox" value="Yes" name="task_project_create_check[0]" id="task_project_create_check" />
                                                            <label class="form-check-label ps-2" for="task_project_create_check">Create</label>
                                                        </div>
                                                    </td>
                                                    <td class="w-125px">
                                                        <div class="form-check form-check-solid">
                                                            <input class="form-check-input" type="hidden" value="No" name="task_project_read_check[0]" />
                                                            <input class="form-check-input check-here" type="checkbox" value="Yes" name="task_project_read_check[0]" id="task_project_read_check" />
                                                            <label class="form-check-label ps-2" for="task_project_read_check">Read</label>
                                                        </div>
                                                    </td>
                                                    <td class="w-125px">
                                                        <div class="form-check form-check-solid">
                                                            <input class="form-check-input" type="hidden" value="No" name="task_project_update_check[0]" />
                                                            <input class="form-check-input check-here" type="checkbox" value="Yes" name="task_project_update_check[0]" id="task_project_update_check" />
                                                            <label class="form-check-label ps-2" for="task_project_update_check">Update</label>
                                                        </div>
                                                    </td>
                                                    <td class="w-125px">
                                                        <div class="form-check form-check-solid">
                                                            <input class="form-check-input" type="hidden" value="No" name="task_project_delete_check[0]" />
                                                            <input class="form-check-input check-here" type="checkbox" value="Yes" name="task_project_delete_check[0]" id="task_project_delete_check" />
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

                                                            <input class="form-check-input check-here" type="checkbox" value="Yes" name="work_progress_create_check[0]" id="work_progress_create_check" />
                                                            <label class="form-check-label ps-2" for="work_progress_create_check">Create</label>
                                                        </div>
                                                    </td>
                                                    <td class="w-125px">
                                                        <div class="form-check form-check-solid">
                                                            <input class="form-check-input" type="hidden" value="No" name="work_progress_read_check[0]" />

                                                            <input class="form-check-input check-here" type="checkbox" value="Yes" name="work_progress_read_check[0]" id="work_progress_read_check" />
                                                            <label class="form-check-label ps-2" for="work_progress_read_check">Read</label>
                                                        </div>
                                                    </td>
                                                    <td class="w-125px">
                                                        <div class="form-check form-check-solid">
                                                            <input class="form-check-input" type="hidden" value="No" name="work_progress_update_check[0]" />

                                                            <input class="form-check-input check-here" type="checkbox" value="Yes" name="work_progress_update_check[0]" id="work_progress_update_check" />
                                                            <label class="form-check-label ps-2" for="work_progress_update_check">Update</label>
                                                        </div>
                                                    </td>
                                                    <td class="w-125px">
                                                        <div class="form-check form-check-solid">
                                                            <input class="form-check-input" type="hidden" value="No" name="work_progress_delete_check[0]" />

                                                            <input class="form-check-input check-here" type="checkbox" value="Yes" name="work_progress_delete_check[0]" id="work_progress_delete_check" />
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

                                                            <input class="form-check-input check-here" type="checkbox" value="Yes" name="attendance_create_check[0]" id="attendance_create_check" />
                                                            <label class="form-check-label ps-2" for="attendance_create_check">Create</label>
                                                        </div>
                                                    </td>
                                                    <td class="w-125px">
                                                        <div class="form-check form-check-solid">
                                                            <input class="form-check-input" type="hidden" value="No" name="attendance_read_check[0]" />

                                                            <input class="form-check-input check-here" type="checkbox" value="Yes" name="attendance_read_check[0]" id="attendance_read_check" />
                                                            <label class="form-check-label ps-2" for="attendance_read_check">Read</label>
                                                        </div>
                                                    </td>
                                                    <td class="w-125px">
                                                        <div class="form-check form-check-solid">
                                                            <input class="form-check-input" type="hidden" value="No" name="attendance_update_check[0]" />

                                                            <input class="form-check-input check-here" type="checkbox" value="Yes" name="attendance_update_check[0]" id="attendance_update_check" />
                                                            <label class="form-check-label ps-2" for="attendance_update_check">Update</label>
                                                        </div>
                                                    </td>
                                                    <td class="w-125px">
                                                        <div class="form-check form-check-solid">
                                                            <input class="form-check-input" type="hidden" value="No" name="attendance_delete_check[0]" />

                                                            <input class="form-check-input check-here" type="checkbox" value="Yes" name="attendance_delete_check[0]" id="attendance_delete_check" />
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

                                                            <input class="form-check-input check-here" type="checkbox" value="Yes" name="users_account_management_create_check[0]" id="users_account_management_create_check" />
                                                            <label class="form-check-label ps-2" for="users_account_management_create_check">Create</label>
                                                        </div>
                                                    </td>
                                                    <td class="w-125px">
                                                        <div class="form-check form-check-solid">
                                                            <input class="form-check-input" type="hidden" value="No" name="users_account_management_read_check[0]" />

                                                            <input class="form-check-input check-here" type="checkbox" value="Yes" name="users_account_management_read_check[0]" id="users_account_management_read_check" />
                                                            <label class="form-check-label ps-2" for="users_account_management_read_check">Read</label>
                                                        </div>
                                                    </td>
                                                    <td class="w-125px">
                                                        <div class="form-check form-check-solid">
                                                            <input class="form-check-input" type="hidden" value="No" name="users_account_management_update_check[0]" />

                                                            <input class="form-check-input check-here" type="checkbox" value="Yes" name="users_account_management_update_check[0]" id="users_account_management_update_check" />
                                                            <label class="form-check-label ps-2" for="users_account_management_update_check">Update</label>
                                                        </div>
                                                    </td>
                                                    <td class="w-125px">
                                                        <div class="form-check form-check-solid">
                                                            <input class="form-check-input" type="hidden" value="No" name="users_account_management_delete_check[0]" />

                                                            <input class="form-check-input check-here" type="checkbox" value="Yes" name="users_account_management_delete_check[0]" id="users_account_management_delete_check" />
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

                                                            <input class="form-check-input check-here" type="checkbox" value="Yes" name="payroll_management_create_check[0]" id="payroll_management_create_check" />
                                                            <label class="form-check-label ps-2" for="payroll_management_create_check">Create</label>
                                                        </div>
                                                    </td>
                                                    <td class="w-125px">
                                                        <div class="form-check form-check-solid">
                                                            <input class="form-check-input" type="hidden" value="No" name="payroll_management_read_check[0]" />

                                                            <input class="form-check-input check-here" type="checkbox" value="Yes" name="payroll_management_read_check[0]" id="payroll_management_read_check" />
                                                            <label class="form-check-label ps-2" for="payroll_management_read_check">Read</label>
                                                        </div>
                                                    </td>
                                                    <td class="w-125px">
                                                        <div class="form-check form-check-solid">
                                                            <input class="form-check-input" type="hidden" value="No" name="payroll_management_update_check[0]" />

                                                            <input class="form-check-input check-here" type="checkbox" value="Yes" name="payroll_management_update_check[0]" id="payroll_management_update_check" />
                                                            <label class="form-check-label ps-2" for="payroll_management_update_check">Update</label>
                                                        </div>
                                                    </td>
                                                    <td class="w-125px">
                                                        <div class="form-check form-check-solid">
                                                            <input class="form-check-input" type="hidden" value="No" name="payroll_management_delete_check[0]" />

                                                            <input class="form-check-input check-here" type="checkbox" value="Yes" name="payroll_management_delete_check[0]" id="payroll_management_delete_check" />
                                                            <label class="form-check-label ps-2" for="payroll_management_delete_check">Delete</label>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <!--begin::Table row-->

                                            </tbody>
                                        </table>
                                    </div>
                                    <!--end::Table-->
                                    <input type="hidden" name="hidden_step_2_check" value="Yes" id="hidden_step_2_check" />
                                </div>
                                <!--end::Input group-->

                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Step 2-->

                        <!--begin::Step 3-->
                        <div data-kt-stepper-element="content">
                            <!--begin::Wrapper-->
                            <div class="w-100">
                                <!--begin::Heading-->
                                <div class="pb-10 pb-lg-12">
                                    <!--begin::Title-->
                                    <h2 class="fw-bold text-dark">Employment Details</h2>
                                    <!--end::Title-->
                                    <!--begin::Notice-->
                                    <div class="text-muted fw-semibold fs-6">
                                        Please fill out the employment details
                                    </div>
                                    <!--end::Notice-->
                                </div>
                                <!--end::Heading-->

                                <!--begin::Input group-->
                                <div class="row mb-10">
                                    <div class="col-md-4 fv-row">
                                        <!--begin::Label-->
                                        <label class="form-label required">Employee Full Name</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input type="text" name="full_name" id="full_name" class="form-control form-control-sm text-capitalize" value="" />
                                        <!--end::Input-->
                                    </div>
                                    <div class="col-md-4 fv-row">
                                        <!--begin::Label-->
                                        <label class="required fs-6 fw-semibold form-label mb-2">Select Gender</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <select name="gender" id="gender" class="form-select form-select-sm">
                                            <option value="">Choose</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                        </select>
                                        <!--end::Input-->
                                    </div>
                                    <div class="col-md-4 fv-row">
                                        <!--begin::Label-->
                                        <label class="required fs-6 fw-semibold form-label mb-2">Select Company</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <select name="company_name" id="company_name" class="form-select form-select-sm">
                                            <option value="">Choose</option>
                                            <?php echo fill_companies_list_with_id($conn); ?>
                                        </select>
                                        <input type="hidden" id="hid_company_name" name="hid_company_name">
                                        <!--end::Input-->
                                    </div>
                                </div>
                                <!--end::Input group-->

                                <!--begin::Input group-->
                                <div class="row mb-10">
                                    <div class="col-md-6 fv-row">
                                        <!--begin::Label-->
                                        <label class="required fs-6 fw-semibold form-label mb-2">Select Department</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <select name="department_name" id="department_name" class="form-select form-select-sm">
                                        </select>
                                        <input type="hidden" id="hid_department_name" name="hid_department_name">
                                        <!--end::Input-->
                                    </div>
                                    <div class="col-md-6 fv-row">
                                        <!--begin::Label-->
                                        <label class="required fs-6 fw-semibold form-label mb-2">Make Department Head</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <select name="department_head" id="department_head" class="form-select form-select-sm">
                                            <option value="">Choose</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                        <!--end::Input-->
                                    </div>
                                </div>
                                <!--end::Input group-->

                                <!--begin::Input group-->
                                <div class="row mb-10">
                                    <div class="col-md-6 fv-row">
                                        <!--begin::Label-->
                                        <label class="form-label required">Designation</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input type="text" name="designation" id="designation" class="form-control form-control-sm" value="" />
                                        <!--end::Input-->
                                    </div>
                                    <div class="col-md-6 fv-row">
                                        <!--begin::Label-->
                                        <label class="form-label required">Job Description(JD)</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input type="text" name="job_description" id="job_description" class="form-control form-control-sm" value="" />
                                        <!--end::Input-->
                                    </div>
                                </div>
                                <!--end::Input group-->


                                <!--begin::Input group-->
                                <div class="row mb-10">
                                    <div class="col-md-4 fv-row">
                                        <!--begin::Label-->
                                        <label class="required fs-6 fw-semibold form-label mb-2">Employment Type</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <select name="employment_type" id="employment_type" class="form-select form-select-sm" >
                                            <option value="">Choose</option>
                                            <option value="Full-time">Full-time</option>
                                            <option value="Part-time">Part-time</option>
                                            <option value="Contract">Contract</option>
                                            <option value="Temporary">Temporary</option>
                                            <option value="Interim">Interim</option>
                                            <option value="Volunteer">Volunteer</option>
                                        </select>
                                        <!--end::Input-->
                                    </div>

                                    <div class="col-md-4 fv-row">
                                        <!--begin::Label-->
                                        <label class="required fs-6 fw-semibold form-label mb-2">Employment Status</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <select name="employment_status" id="employment_status" class="form-select form-select-sm">
                                            <option value="">Choose</option>
                                            <option value="OnBoard">OnBoard</option>
                                            <option value="WFH">WFH(Work From Home)</option>
                                        </select>
                                        <!--end::Input-->
                                    </div>

                                    <div class="col-md-4 fv-row">
                                        <!--begin::Label-->
                                        <label class="required fs-6 fw-semibold mb-2">Joining Date</label>
                                        <!--end::Label-->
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
                                            <input class="form-control ps-12" placeholder="Pick a date" name="joining_date" id="joining_date"/>
                                            <!--end::Input-->
                                        </div>
                                        <!--end::Wrapper-->
                                    </div>

                                </div>
                                <!--end::Input group-->

                                <!--begin::Input group-->
                                <div class="row mb-10">
                                    <div class="col-md-4 fv-row">
                                        <!--begin::Label-->
                                        <label class="required fs-6 fw-semibold form-label mb-2">Work Shift Type</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <select name="work_shift" id="work_shift" class="form-select form-select-sm">
                                            <option value="">Choose</option>
                                            <option value="First Shift">First Shift</option>
                                            <option value="Second Shift">Second Shift</option>
                                            <option value="Third Shift">Third Shift</option>
                                        </select>
                                        <!--end::Input-->
                                    </div>
                                    <div class="col-md-4 fv-row">
                                        <!--begin::Label-->
                                        <label class="form-label required">Shift Start Time</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input name="shift_start_time" id="shift_start_time" class="form-control form-control-sm" value="" />
                                        <!--end::Input-->
                                    </div>

                                    <div class="col-md-4 fv-row">
                                        <!--begin::Label-->
                                        <label class="form-label required">Shift End Time</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input name="shift_end_time" id="shift_end_time" class="form-control form-control-sm" value="" />
                                        <!--end::Input-->
                                    </div>

                                </div>
                                <!--end::Input group-->

                                <!--begin::Input group-->
                                <div class="row mb-10">
                                    <div class="col-md-12 fv-row">
                                        <!--begin::Label-->
                                        <label class="form-label required">Current resident address</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input type="text" name="home_address" id="home_address" class="form-control form-control-sm" value="" placeholder="Enter Full Address e.g House#, Street#, Town, City" />
                                        <!--end::Input-->
                                    </div>
                                </div>
                                <!--end::Input group-->

                                <!--begin::Input group-->
                                <div class="row mb-10">
                                    <div class="col-md-4 fv-row">
                                        <!--begin::Label-->
                                        <label class="form-label required">Phone / Whatsapp Number</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input name="phone_number" id="phone_number" class="form-control form-control-sm" value=""/>
                                        <!--end::Input-->
                                    </div>
                                    <div class="col-md-4 fv-row">
                                        <!--begin::Label-->
                                        <label class="form-label required">Email Address</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input type="email" name="email_address" id="email_address" class="form-control form-control-sm" value=""/>
                                        <!--end::Input-->
                                    </div>
                                    <div class="col-md-4 fv-row">
                                        <!--begin::Label-->
                                        <label class="form-label required">CNIC</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input name="cnic_number" id="cnic_number" class="form-control form-control-sm" value=""/>
                                        <!--end::Input-->
                                    </div>
                                </div>
                                <!--end::Input group-->

                                <!--begin::Input group-->
                                <div class="row mb-10">
                                    <div class="col-md-4 fv-row">
                                        <!--begin::Label-->
                                        <label class="form-label required">Basic Salary</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input name="basic_salary" id="basic_salary" class="form-control form-control-sm" value=""/>
                                        <!--end::Input-->
                                    </div>
                                    <div class="col-md-4 fv-row">
                                        <!--begin::Label-->
                                        <label class="form-label required">House Rent Allowance</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input name="house_rent_allowance" id="house_rent_allowance" class="form-control form-control-sm" value="0"/>
                                        <!--end::Input-->
                                    </div>
                                    <div class="col-md-4 fv-row">
                                        <!--begin::Label-->
                                        <label class="form-label required">Special Allowance</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input name="special_allowance" id="special_allowance" class="form-control form-control-sm" value="0"/>
                                        <!--end::Input-->
                                    </div>
                                </div>
                                <!--end::Input group-->

                                <!--begin::Input group-->
                                <div class="row mb-10">
                                    <div class="col-md-4 fv-row">
                                        <!--begin::Label-->
                                        <label class="form-label required">Conveyance Allowance</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input name="conveyance_allowance" id="conveyance_allowance" class="form-control form-control-sm" value="0"/>
                                        <!--end::Input-->
                                    </div>
                                    <div class="col-md-4 fv-row">
                                        <!--begin::Label-->
                                        <label class="form-label required">Educational Allowance</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input name="educational_allowance" id="educational_allowance" class="form-control form-control-sm" value="0"/>
                                        <!--end::Input-->
                                    </div>
                                    <div class="col-md-4 fv-row">
                                        <!--begin::Label-->
                                        <label class="form-label required">Medical Allowance</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input name="medical_allowance" id="medical_allowance" class="form-control form-control-sm" value="0"/>
                                        <!--end::Input-->
                                    </div>
                                </div>
                                <!--end::Input group-->
                                <!--begin::Input group-->
                                <div class="row mb-10">
                                    <div class="col-md-4 fv-row">
                                        <!--begin::Label-->
                                        <label class="form-label required">Food Allowance</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input name="food_allowance" id="food_allowance" class="form-control form-control-sm" value="0"/>
                                        <!--end::Input-->
                                    </div>
                                </div>
                                <!--end::Input group-->

                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Step 3-->

                        <!--begin::Step 4-->
                        <div data-kt-stepper-element="content">
                            <!--begin::Wrapper-->
                            <div class="w-100">
                                <!--begin::Heading-->
                                <div class="pb-12 text-center">
                                    <!--begin::Title-->
                                    <h1 class="fw-bold text-dark">Account Created!</h1>
                                    <!--end::Title-->
                                    <!--begin::Description-->
                                    <div class="fw-semibold text-muted fs-4">Employee account has been created successfully</div>
                                    <!--end::Description-->
                                </div>
                                <!--end::Heading-->
                                <!--begin::Actions-->
                                <div class="d-flex flex-center pb-20">
                                    <button id="CreateNewAccountsModelBtn" type="button" class="btn btn-lg btn-light me-3" >Create New Account</button>
                                    <a href="javascript:void(0)" class="btn btn-lg btn-primary" id="ManageAccountsModelBtn">Manage Accounts</a>
                                </div>
                                <!--end::Actions-->
                                <!--begin::Illustration-->
                                <div class="text-center px-4">
                                    <img src="assets/media/illustrations/unitedpalms-1/9.png" alt="" class="mww-100 mh-350px" />
                                </div>
                                <!--end::Illustration-->
                            </div>
                        </div>
                        <!--end::Step 4-->

                        <!--begin::Actions-->
                        <div class="d-flex flex-stack pt-15">
                            <!--begin::Wrapper-->
                            <div class="mr-2">
                                <button type="button" class="btn btn-lg btn-light-primary me-3" data-kt-stepper-action="previous">
                                <!--begin::Svg Icon | path: icons/duotune/arrows/arr063.svg-->
                                <span class="svg-icon svg-icon-4 me-1">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect opacity="0.5" x="6" y="11" width="13" height="2" rx="1" fill="currentColor" />
                                        <path d="M8.56569 11.4343L12.75 7.25C13.1642 6.83579 13.1642 6.16421 12.75 5.75C12.3358 5.33579 11.6642 5.33579 11.25 5.75L5.70711 11.2929C5.31658 11.6834 5.31658 12.3166 5.70711 12.7071L11.25 18.25C11.6642 18.6642 12.3358 18.6642 12.75 18.25C13.1642 17.8358 13.1642 17.1642 12.75 16.75L8.56569 12.5657C8.25327 12.2533 8.25327 11.7467 8.56569 11.4343Z" fill="currentColor" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->Back</button>
                            </div>
                            <!--end::Wrapper-->
                            <!--begin::Wrapper-->
                            <div>
                                <button type="button" class="btn btn-lg btn-primary me-3" data-kt-stepper-action="submit">
                                    <span class="indicator-label">Submit
                                    <!--begin::Svg Icon | path: icons/duotune/arrows/arr064.svg-->
                                    <span class="svg-icon svg-icon-3 ms-2 me-0">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect opacity="0.5" x="18" y="13" width="13" height="2" rx="1" transform="rotate(-180 18 13)" fill="currentColor" />
                                            <path d="M15.4343 12.5657L11.25 16.75C10.8358 17.1642 10.8358 17.8358 11.25 18.25C11.6642 18.6642 12.3358 18.6642 12.75 18.25L18.2929 12.7071C18.6834 12.3166 18.6834 11.6834 18.2929 11.2929L12.75 5.75C12.3358 5.33579 11.6642 5.33579 11.25 5.75C10.8358 6.16421 10.8358 6.83579 11.25 7.25L15.4343 11.4343C15.7467 11.7467 15.7467 12.2533 15.4343 12.5657Z" fill="currentColor" />
                                        </svg>
                                    </span>
                                    <!--end::Svg Icon--></span>
                                    <span class="indicator-progress">Please wait...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>
                                <button type="button" class="btn btn-lg btn-primary" data-kt-stepper-action="next">Continue
                                <!--begin::Svg Icon | path: icons/duotune/arrows/arr064.svg-->
                                <span class="svg-icon svg-icon-4 ms-1 me-0">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect opacity="0.5" x="18" y="13" width="13" height="2" rx="1" transform="rotate(-180 18 13)" fill="currentColor" />
                                        <path d="M15.4343 12.5657L11.25 16.75C10.8358 17.1642 10.8358 17.8358 11.25 18.25C11.6642 18.6642 12.3358 18.6642 12.75 18.25L18.2929 12.7071C18.6834 12.3166 18.6834 11.6834 18.2929 11.2929L12.75 5.75C12.3358 5.33579 11.6642 5.33579 11.25 5.75C10.8358 6.16421 10.8358 6.83579 11.25 7.25L15.4343 11.4343C15.7467 11.7467 15.7467 12.2533 15.4343 12.5657Z" fill="currentColor" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon--></button>
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Actions-->
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Stepper-->
            </div>
            <!--end::Modal body-->
        </div>
        <!--end::Modal content-->
    </div>
    <!--end::Modal dialog-->
</div>
<!--end::Modal - Create account-->

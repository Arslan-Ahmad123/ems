<?php
//user-accounts-page.php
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
                            <h1 class="d-flex align-items-center text-dark fw-bold my-1 fs-3">Employees (user) accounts list</h1>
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


    if (module_permission($conn, 'read_col', 'Users Account Management Module')) {

        $fill_companies_list = fill_companies_list($conn);
        $fill_departments_list = fill_departments_list($conn);

        $output = <<<HTML

            <!--begin::Toolbar-->
            <div class="toolbar" id="kt_toolbar">
                <!--begin::Container-->
                <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                    <!--begin::Page title-->
                    <div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center me-3 flex-wrap mb-5 mb-lg-0 lh-1">
                        <!--begin::Title-->
                        <h1 class="d-flex align-items-center text-dark fw-bold my-1 fs-3">Employees (user) accounts list</h1>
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

                        <!--begin::Filter Row-->
                        <div class="row g-5 g-xl-10 mb-5 mb-xl-10">

                            <div class="col-xxl-12">
                                <!--begin::Filters-->
                                <div class="card shadow-sm">
                                    <!--begin::Header-->
                                    <div class="card-header border-0 pt-5">
                                        <h3 class="card-title align-items-start flex-column">
                                            <span class="card-label fw-bold fs-3 mb-1">Employee Accounts (Filter)</span>
                                        </h3>
                                    </div>
                                    <!--end::Header-->
                                    <!--begin::Body-->
                                    <div class="card-body pt-0">


                                        <div class="container mb-5">
                                            <div class="row justify-content-md-center">

                                                <div class="row">
                                                    <div class="col col-lg-3">
                                                        <div class="d-flex align-items-center position-relative my-1 shadow-sm">
                                                            <!--begin::Svg Icon | path: icons/duotune/general/gen021.svg-->
                                                            <span class="svg-icon svg-icon-3 position-absolute ms-3">
                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor"></rect>
                                                                    <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor"></path>
                                                                </svg>
                                                            </span>
                                                            <!--end::Svg Icon-->
                                                            <input type="text" id="em_account_searchbox" class="form-control form-control-sm  ps-10" placeholder="Search by keywords">
                                                        </div>
                                                    </div>

                                                    <div class="col col-lg-3">
                                                        <div class="d-flex align-items-center position-relative my-1 shadow-sm">
                                                            <select name="em_emp_status_filter" id="em_emp_status_filter" class="form-select form-select-sm">
                                                                <option value="" disabled="" selected="" hidden="">Filter By Employment Status</option>
                                                                <option value="">Show All</option>
                                                                <option value="OnBoard">OnBoard</option>
                                                                <option value="WFH">WFH</option>
                                                                <option value="Resigned">Resigned</option>
                                                                <option value="Terminated">Terminated</option>
                                                                <option value="Left">Left</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col col-lg-3">
                                                        <div class="d-flex align-items-center position-relative my-1 shadow-sm">
                                                            <select name="em_acc_status_filter" id="em_acc_status_filter" class="form-select form-select-sm">
                                                                <option value="" disabled="" selected="" hidden="">Filter By Account Status</option>
                                                                <option value="">Show All</option>
                                                                <option value="Active">Active</option>
                                                                <option value="Disabled">Disabled</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col col-lg-3">
                                                        <div class="d-flex align-items-center position-relative my-1 shadow-sm">
                                                            <select name="em_acc_com_filter" id="em_acc_com_filter" class="form-select form-select-sm">
                                                                <option value="" disabled="" selected="" hidden="">Filter By Company</option>
                                                                <option value="">Show All</option>
                                                                {$fill_companies_list}
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col col-lg-3">
                                                        <div class="d-flex align-items-center position-relative my-1 shadow-sm">
                                                            <select name="em_acc_dep_filter" id="em_acc_dep_filter" class="form-select form-select-sm">
                                                                <option value="" disabled="" selected="" hidden="">Filter By Department</option>
                                                                <option value="">Show All</option>
                                                                {$fill_departments_list}
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>
                                        </div>

                                    </div>
                                    <!--begin::Body-->
                                </div>
                                <!--end::Filters-->
                            </div>

                        </div>
                        <!--end::Filter Row-->

                        <!--begin::Accounts Data Row-->
                        <div class="row g-5 g-xl-10 mb-5 mb-xl-10">

                            <div class="col-xxl-12">

                                <!--begin::Card-->
                                <div class="card shadow-lg">
                                    <!--begin::Card header-->
                                    <div class="card-header border-0 pt-6">
                                        <!--begin::Card title-->
                                        <div class="card-title">

                                        </div>
                                        <!--begin::Card title-->

                                        <!--begin::Card toolbar-->
                                        <div class="card-toolbar">
                                            <!--begin::Toolbar-->
                                            <div class="d-flex justify-content-end">
                                                <!--begin::Add customer-->
                                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#new_emp_account_modal">Add New Employee Account</button>
                                                <!--end::Add customer-->
                                            </div>
                                            <!--end::Toolbar-->
                                            <!--begin::Group actions-->
                                            <div class="d-flex justify-content-end align-items-center d-none" data-kt-customer-table-toolbar="selected">
                                                <div class="fw-bold me-5">
                                                <span class="me-2" data-kt-customer-table-select="selected_count"></span>Selected</div>
                                                <button type="button" class="btn btn-danger" data-kt-customer-table-select="delete_selected">Delete Selected</button>
                                            </div>
                                            <!--end::Group actions-->
                                        </div>
                                        <!--end::Card toolbar-->

                                    </div>
                                    <!--end::Card header-->
                                    <!--begin::Card body-->
                                    <div class="card-body pt-0">

                                        <!--begin::Accounts Data Row-->
                                        <div id="em_accounts_data">
                                        </div>
                                        <!--end::Accounts Data Row-->

                                    </div>
                                    <!--end::Card body-->
                                </div>
                                <!--end::Card-->


                            </div>

                        </div>
                        <!--end::Accounts Data Row->




                </div>
                <!--end::Content container-->
            </div>
            <!--end::Content-->

            <!--begin::Modals-->


            <!--end::Modals-->


            <script>
                $(document).ready(function(){

                    //load accounts data on accounts management page
                    function load_em_accounts_data(page_num) {
                        page_num = page_num?page_num:0;
                        var keywords = $('#em_account_searchbox').val();
                        var filterByEmpStatus = $('#em_emp_status_filter').val();
                        var filterByAccStatus = $('#em_acc_status_filter').val();
                        var filterByCom = $('#em_acc_com_filter').val();
                        var filterByDep = $('#em_acc_dep_filter').val();

                        $.ajax({
                            type: 'POST',
                            url: 'inc/fetch-data/accounts/fetch-em-accounts.php',
                            data:'page='+page_num+'&keywords='+keywords+'&filterByEmpStatus='+filterByEmpStatus+'&filterByAccStatus='+filterByAccStatus+'&filterByCom='+filterByCom+'&filterByDep='+filterByDep,
                            success: function (html) {
                                $('#em_accounts_data').html(html);
                            }
                        });
                    }
                    load_em_accounts_data('nop');
                    //end load accounts data on accounts management page


                    //accounts page filters
                    $(document).on('keyup', '#em_account_searchbox', function(){
                        load_em_accounts_data();
                    });
                    $(document).on('change', '#em_emp_status_filter', function(){
                        load_em_accounts_data();
                    });
                    $(document).on('change', '#em_acc_status_filter', function(){
                        load_em_accounts_data();
                    });
                    $(document).on('change', '#em_acc_com_filter', function(){
                        load_em_accounts_data();
                    });
                    $(document).on('change', '#em_acc_dep_filter', function(){
                        load_em_accounts_data();
                    });
                    // end account page filters


                    //account page pagination call
                    $(document).on('click', '.page-link', function(){
                        var pageid = $(this).attr("data-id");
                        load_em_accounts_data(pageid);
                    });
                    //end account page pagination call


                    //account creation

                    // Class definition
                    var KTCreateAccount = function () {
                        // Elements
                        var modal;
                        var modalEl;

                        var stepper;
                        var form;
                        var formSubmitButton;
                        var formContinueButton;

                        // Variables
                        var stepperObj;
                        var validations = [];

                        // Private Functions
                        var initStepper = function () {
                            // Initialize Stepper
                            stepperObj = new KTStepper(stepper);

                            // Stepper change event
                            stepperObj.on('kt.stepper.changed', function (stepper) {
                                if (stepperObj.getCurrentStepIndex() === 3) {
                                    formSubmitButton.classList.remove('d-none');
                                    formSubmitButton.classList.add('d-inline-block');
                                    formContinueButton.classList.add('d-none');
                                } else if (stepperObj.getCurrentStepIndex() === 4) {
                                    formSubmitButton.classList.add('d-none');
                                    formContinueButton.classList.add('d-none');
                                } else {
                                    formSubmitButton.classList.remove('d-inline-block');
                                    formSubmitButton.classList.remove('d-none');
                                    formContinueButton.classList.remove('d-none');
                                }
                            });

                            // Validation before going to next page
                            stepperObj.on('kt.stepper.next', function (stepper) {
                                console.log('stepper.next');

                                // Validate form before change stepper step
                                var validator = validations[stepper.getCurrentStepIndex() - 1]; // get validator for currnt step

                                if (validator) {
                                    validator.validate().then(function (status) {
                                        console.log('validated!');

                                        if (status == 'Valid') {
                                            stepper.goNext();

                                            KTUtil.scrollTop();
                                        } else {
                                            Swal.fire({
                                                text: "Sorry, looks like there are some errors detected, please try again.",
                                                icon: "error",
                                                buttonsStyling: false,
                                                confirmButtonText: "Ok, got it!",
                                                customClass: {
                                                    confirmButton: "btn btn-light"
                                                }
                                            }).then(function () {
                                                KTUtil.scrollTop();
                                            });
                                        }
                                    });
                                } else {
                                    stepper.goNext();

                                    KTUtil.scrollTop();
                                }
                            });

                            // Prev event
                            stepperObj.on('kt.stepper.previous', function (stepper) {
                                console.log('stepper.previous');

                                stepper.goPrevious();
                                KTUtil.scrollTop();
                            });
                        }

                        var handleForm = function() {
                            formSubmitButton.addEventListener('click', function (e) {
                                // Validate form before change stepper step
                                var validator = validations[2]; // get validator for last form

                                validator.validate().then(function (status) {
                                    console.log('validated!');

                                    if (status == 'Valid') {
                                        // Prevent default button action
                                        e.preventDefault();

                                        // Disable button to avoid multiple click
                                        formSubmitButton.disabled = true;

                                        // Show loading indication
                                        formSubmitButton.setAttribute('data-kt-indicator', 'on');




                                        //Call ajax
                                        $.ajax({
                                            url: 'inc/actions/forms/process-create-new-account.php',
                                            type: 'POST',
                                            data : new FormData(document.getElementById("kt_create_account_form")),
                                            dataType: "json",
                                            cache: false,
                                            contentType: false,
                                            processData:false,
                                            beforeSend: function() {
                                                swal.fire({
                                                    title: 'Please wait. account is being created...',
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

                                                // Hide loading indication
                                                formSubmitButton.removeAttribute('data-kt-indicator');

                                                // Enable button
                                                formSubmitButton.disabled = false;

                                                if (data.status == "success" && data.message == "Account has been created successfully.") {

                                                    swal.fire({
                                                        icon: 'info',
                                                        title: "Account Created!",
                                                        text: "New Employee account has been successfully created"
                                                    }).then(function() {

                                                        formSubmitButton.removeAttribute('data-kt-indicator');
                                                        formSubmitButton.disabled = false;
                                                        stepperObj.goNext();
                                                        document.getElementById("kt_create_account_form").reset();

                                                        const createbtn = document.querySelector("#CreateNewAccountsModelBtn");
                                                        const manageaccountsbtn = document.querySelector("#ManageAccountsModelBtn");
                                                        const clickonmanagepagebtn = document.querySelector(".close-new-acc-modal");

                                                        createbtn.addEventListener("click", gotofirststep);
                                                        manageaccountsbtn.addEventListener("click", gotomanageaccountspage);

                                                        function gotofirststep(){
                                                            stepperObj.goPrevious();
                                                            stepperObj.goPrevious();
                                                            stepperObj.goPrevious();
                                                        }

                                                        function gotomanageaccountspage(){

                                                            stepperObj.goPrevious();
                                                            stepperObj.goPrevious();
                                                            stepperObj.goPrevious();
                                                            clickonmanagepagebtn.dispatchEvent(new Event('click'));

                                                        }


                                                    });



                                                }
                                            }
                                        })
                                        //End Call ajax


                                    } else {
                                        Swal.fire({
                                            text: "Sorry, looks like there are some errors detected, please try again.",
                                            icon: "error",
                                            buttonsStyling: false,
                                            confirmButtonText: "Ok, got it!",
                                            customClass: {
                                                confirmButton: "btn btn-light"
                                            }
                                        }).then(function () {
                                            KTUtil.scrollTop();
                                        });
                                    }
                                });
                            });


                            $(form.querySelector('[name="gender"]')).on('change', function() {
                                // Revalidate the field when an option is chosen
                                validations[2].revalidateField('gender');
                            });

                            $(form.querySelector('[name="company_name"]')).on('change', function() {
                                // Revalidate the field when an option is chosen
                                validations[2].revalidateField('company_name');
                            });

                            $(form.querySelector('[name="department_name"]')).on('change', function() {
                                // Revalidate the field when an option is chosen
                                validations[2].revalidateField('department_name');
                            });

                            $(form.querySelector('[name="department_head"]')).on('change', function() {
                                // Revalidate the field when an option is chosen
                                validations[2].revalidateField('department_head');
                            });

                            $(form.querySelector('[name="employment_type"]')).on('change', function() {
                                // Revalidate the field when an option is chosen
                                validations[2].revalidateField('employment_type');
                            });

                            $(form.querySelector('[name="work_shift"]')).on('change', function() {
                                // Revalidate the field when an option is chosen
                                validations[2].revalidateField('work_shift');
                            });
                        }

                        var initValidation = function () {
                            // Init form validation rules. For more info check the FormValidation plugin's official documentation:https://formvalidation.io/
                            // Step 1
                            validations.push(FormValidation.formValidation(
                                form,
                                {
                                    fields: {
                                        user_type: {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Account type is required'
                                                }
                                            }
                                        },
                                        user_name: {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Username is required'
                                                }
                                            }
                                        },
                                        user_password: {
                                            validators: {
                                                notEmpty: {
                                                    message: 'User password is required'
                                                }
                                            }
                                        }
                                    },
                                    plugins: {
                                        trigger: new FormValidation.plugins.Trigger(),
                                        bootstrap: new FormValidation.plugins.Bootstrap5({
                                            rowSelector: '.fv-row',
                                            eleInvalidClass: '',
                                            eleValidClass: ''
                                        })
                                    }
                                }
                            ));

                            // Step 2
                            validations.push(FormValidation.formValidation(
                                form,
                                {
                                    fields: {
                                        hidden_step_2_check: {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Step 2 required'
                                                }
                                            }
                                        }
                                    },
                                    plugins: {
                                        trigger: new FormValidation.plugins.Trigger(),
                                        bootstrap: new FormValidation.plugins.Bootstrap5({
                                            rowSelector: '.fv-row',
                                            eleInvalidClass: '',
                                            eleValidClass: ''
                                        })
                                    }
                                }
                            ));

                            // Step 3
                            validations.push(FormValidation.formValidation(
                                form,
                                {
                                    fields: {
                                        'full_name': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Full Name is required'
                                                }
                                            }
                                        },
                                        'gender': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Gender is required'
                                                }
                                            }
                                        },
                                        'company_name': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Company is required'
                                                }
                                            }
                                        },
                                        'department_name': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Department is required'
                                                }
                                            }
                                        },
                                        'department_head': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Select department head'
                                                }
                                            }
                                        },
                                        'designation': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Designation is required'
                                                }
                                            }
                                        },
                                        'job_description': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Job Description is required'
                                                }
                                            }
                                        },
                                        'employment_type': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Employment Type is required'
                                                }
                                            }
                                        },
                                        'employment_status': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Employment Status is required'
                                                }
                                            }
                                        },
                                        'joining_date': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Joining date is required'
                                                }
                                            }
                                        },
                                        'work_shift': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Work Shift is required'
                                                }
                                            }
                                        },
                                        'shift_start_time': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Shift Start Time is required'
                                                }
                                            }
                                        },
                                        'shift_end_time': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Shift End Time is required'
                                                }
                                            }
                                        },
                                        'home_address': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Home Address is required'
                                                }
                                            }
                                        },
                                        'phone_number': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Phone Number is required'
                                                }
                                            }
                                        },
                                        'email_address': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Email is required'
                                                }
                                            }
                                        },
                                        'cnic_number': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'CNIC is required'
                                                }
                                            }
                                        },
                                        'basic_salary': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Basic Salary required'
                                                }
                                            }
                                        },
                                        'house_rent_allowance': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Must be 0 or Value'
                                                },
                                                digits: {
                                                    message: "Accepting only digit"
                                                }
                                            }
                                        },
                                        'special_allowance': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Must be 0 or Value'
                                                },
                                                digits: {
                                                    message: "Accepting only digit"
                                                }
                                            }
                                        },
                                        'conveyance_allowance': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Must be 0 or Value'
                                                },
                                                digits: {
                                                    message: "Accepting only digit"
                                                }
                                            }
                                        },
                                        'educational_allowance': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Must be 0 or Value'
                                                },
                                                digits: {
                                                    message: "Accepting only digit"
                                                }
                                            }
                                        },
                                        'medical_allowance': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Must be 0 or Value'
                                                },
                                                digits: {
                                                    message: "Accepting only digit"
                                                }
                                            }
                                        },
                                        'food_allowance': {
                                            validators: {
                                                notEmpty: {
                                                    message: 'Must be 0 or Value'
                                                },
                                                digits: {
                                                    message: "Accepting only digit"
                                                }
                                            }
                                        }
                                    },
                                    plugins: {
                                        trigger: new FormValidation.plugins.Trigger(),
                                        // Bootstrap Framework Integration
                                        bootstrap: new FormValidation.plugins.Bootstrap5({
                                            rowSelector: '.fv-row',
                                            eleInvalidClass: '',
                                            eleValidClass: ''
                                        })
                                    }
                                }
                            ));
                        }

                        return {
                            // Public Functions
                            init: function () {
                                // Elements
                                modalEl = document.querySelector('#kt_modal_create_account');

                                if ( modalEl ) {
                                    modal = new bootstrap.Modal(modalEl);
                                }

                                stepper = document.querySelector('#kt_create_account_stepper');

                                if ( !stepper ) {
                                    return;
                                }

                                form = stepper.querySelector('#kt_create_account_form');
                                formSubmitButton = stepper.querySelector('[data-kt-stepper-action="submit"]');
                                formContinueButton = stepper.querySelector('[data-kt-stepper-action="next"]');

                                initStepper();
                                initValidation();
                                handleForm();
                            }
                        };
                    }();

                    // On document ready
                    KTUtil.onDOMContentLoaded(function() {
                        KTCreateAccount.init();
                    });


                    //text only and digits on user name input
                    $('#user_name').bind('keyup blur', function() {
                        $(this).val(function(i, val) {
                            return val.replace(/[^a-z0-9]/gi,'');
                        });
                    });
                    // end text only on user name input

                    //text only on full Name input
                    $('#full_name').bind('keyup blur', function() {
                        $(this).val(function(i, val) {
                            return val.replace(/[^a-zA-Z ]/gi,'');
                        });
                    });
                    // end text only on user name input


                    //perm check boxes checked on if user or admin
                    var user_type_chk = $('input[name=user_type]').change(function () {
                        var value = user_type_chk.filter(':checked').val();

                        if ( value == 'User'){

                            $(".check-here").each(function(){
                                this.checked=false;
                                $(this).attr('disabled',false);
                                $("#checked-msg").html("You have selected simple user! Before you proceed to give permission please double check.");
                            })

                        }

                        if ( value == 'Admin'){

                            $(".check-here").each(function(){
                                this.checked=true;
                                $(this).attr('disabled', true);
                                $("#checked-msg").html("You have selected Admin user! Admin account have all permissions selected. cant be changed. select simple user if you want to give limited permissions");
                            })

                        }

                    });
                    //End perm check boxes checked on if user or admin

                    //flate picker date on joining date input
                    $("#joining_date").flatpickr({
                        dateFormat: "Y-m-d",
                    });

                    // Mask input on phone number
                    Inputmask({
                        "mask" : "9999999999"
                    }).mask("#phone_number");

                    //Number only on allowence inputs
                    $('#basic_salary').bind('keyup blur', function() {
                        $(this).val(function(i, val) {
                            return val.replace(/[^0-9]/gi,'');
                        });
                    });
                    $('#house_rent_allowance').bind('keyup blur', function() {
                        $(this).val(function(i, val) {
                            return val.replace(/[^0-9]/gi,'');
                        });
                    });
                    $('#special_allowance').bind('keyup blur', function() {
                        $(this).val(function(i, val) {
                            return val.replace(/[^0-9]/gi,'');
                        });
                    });
                    $('#conveyance_allowance').bind('keyup blur', function() {
                        $(this).val(function(i, val) {
                            return val.replace(/[^0-9]/gi,'');
                        });
                    });
                    $('#educational_allowance').bind('keyup blur', function() {
                        $(this).val(function(i, val) {
                            return val.replace(/[^0-9]/gi,'');
                        });
                    });
                    $('#medical_allowance').bind('keyup blur', function() {
                        $(this).val(function(i, val) {
                            return val.replace(/[^0-9]/gi,'');
                        });
                    });
                    $('#food_allowance').bind('keyup blur', function() {
                        $(this).val(function(i, val) {
                            return val.replace(/[^0-9]/gi,'');
                        });
                    });
                    // end Number only on allowence inputs




                    // Mask input on shift start time input
                    Inputmask({
                        "mask" : "99:99:99"
                    }).mask("#shift_start_time");

                    // Mask input on shift end time input
                    Inputmask({
                        "mask" : "99:99:99"
                    }).mask("#shift_end_time");

                    //on company select fetch department list
                    $(document).on('change', '#company_name', function(e){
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
                                $('#department_name').html(html);
                            },
                            error: function(html){
                                alert('There is an error fetching department list');
                            }
                        });
                        //end call ajax

                    });


                    //get company name for select option text
                    $(document).on("change", "#company_name", function() {
                        var com_name = $(this).find("option:selected").text();
                        $('#hid_company_name').val(com_name);
                    });


                    //get department name for select option text
                    $(document).on("change", "#department_name", function() {
                        var dep_name = $(this).find("option:selected").text();
                        $('#hid_department_name').val(dep_name);
                    });

                    //end account creation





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
                                <h1 class="d-flex align-items-center text-dark fw-bold my-1 fs-3">Employees (user) accounts list</h1>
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
                                                    <a href="javascript:void(0)" class="text-danger opacity-75-hover">Permission Denied</a>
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

echo json_encode($output);


?>

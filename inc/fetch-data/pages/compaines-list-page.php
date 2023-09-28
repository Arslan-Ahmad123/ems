<?php
//compaines-list-page.php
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
                            <h1 class="d-flex align-items-center text-dark fw-bold my-1 fs-3">Compaines List</h1>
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


    if ($_SESSION['UserType'] == 'Admin') {

        $output = <<<HTML

            <!--begin::Toolbar-->
            <div class="toolbar" id="kt_toolbar">
                <!--begin::Container-->
                <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                    <!--begin::Page title-->
                    <div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center me-3 flex-wrap mb-5 mb-lg-0 lh-1">
                        <!--begin::Title-->
                        <h1 class="d-flex align-items-center text-dark fw-bold my-1 fs-3">Compaines List</h1>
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

                                <!--begin::Card-->
                                <div class="card mb-5 shadow-lg">
                                    <!--begin::Card Body-->
                                    <div class="card-body">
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
                                                    <div class="text-gray-700 fw-bold fs-6 lh-lg">
                                                    Compaines List data, here you can Create, Delete Companies
                                                    </div>
                                                    <!--end::Description-->
                                                </div>
                                                <!--end::Notice-->
                                            </div>
                                            <!--end::Block-->
                                            <!--begin::CRUD-->
                                            <div class="py-2">
                                                <!--begin::Wrapper-->
                                                <div class="flex-wrap mb-2">
                                                    <!--begin::Toolbar-->
                                                    <div class="d-flex justify-content-end">
                                                        <button type="button" class="btn btn-primary" id="add_new_com_btn">
                                                        <!--begin::Svg Icon | path: icons/duotune/arrows/arr075.svg-->
                                                            <span class="svg-icon svg-icon-2">
                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="currentColor"></rect>
                                                                    <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="currentColor"></rect>
                                                                </svg>
                                                            </span>
                                                        <!--end::Svg Icon-->Add New Company</button>
                                                    </div>
                                                    <!--end::Toolbar-->
                                                </div>
                                                <!--end::Wrapper-->
                                                <!--begin::Datatable-->
                                                <div class="dt-container">
                                                    <div class="table-responsive">
                                                        <div id="comListTable"></div>
                                                    </div>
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
                        <!--end::Performance over view-->

                </div>
                <!--end::Content container-->
            </div>
            <!--end::Content-->

            <!--begin::Modals-->

            <!--begin::Modal - Add New Company-->
            <div class="modal fade" id="add_company_modal" tabindex="-1" aria-hidden="true">
                <!--begin::Modal dialog-->
                <div class="modal-dialog modal-dialog-centered mw-650px">
                    <!--begin::Modal content-->
                    <div class="modal-content">
                        <!--begin::Modal header-->
                        <div class="modal-header">
                            <!--begin::Modal title-->
                            <h2 class="modal-title">Add New Company</h2>
                            <!--end::Modal title-->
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
                        <!--end::Modal header-->
                        <!--begin::Modal body-->
                        <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                            <!--begin::Form-->
                            <form id="add_new_compnay_frm" class="form">

                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-7 fv-row">
                                    <!--begin::Label-->
                                    <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                                        <span class="required">Compnay Name</span>
                                    </label>
                                    <!--end::Label-->
                                    <input type="text" class="form-control text-capitalize" name="company_name" id="company_name" required/>
                                </div>
                                <!--end::Input group-->
                                <input type="hidden" name="event_action" id="event_action" value="">
                                <input type="hidden" name="hid_cid" id="hid_cid" value="">
                                <!--begin::Actions-->
                                <div class="text-center pt-15">
                                    <input type="submit" id="add_new_compnay_frm_btn" class="btn btn-primary" value="Create Company">
                                </div>
                                <!--end::Actions-->
                            </form>
                            <!--end::Form-->
                        </div>
                        <!--end::Modal body-->
                    </div>
                    <!--end::Modal content-->
                </div>
                <!--end::Modal dialog-->
            </div>
            <!--end::Modal - Add New Company-->

            <!--end::Modals-->


            <script>
                $(document).ready(function(){


                    //fetch companies list
                    function fetch_companies_list(){
                        $.ajax({
                            method: 'POST',
                            url: 'inc/fetch-data/datatable/companies-list.php',
                            dataType: 'json',
                            success: function(response){
                                $('#comListTable').html(response.data);
                            }
                        });
                    }
                    fetch_companies_list();

                    $(document).on('click', '#add_new_com_btn', function(){

                        $('#add_new_compnay_frm')[0].reset();
                        $('#event_action').val("NewCompany");
                        $('#add_company_modal').modal('show');

                    });

                    //Process add new compnay form
                    $(document).on("submit", "#add_new_compnay_frm", function (event) {

                        event.preventDefault();
                        event.stopImmediatePropagation();
                        var form = jQuery(this);
                        //ajax call
                        jQuery.ajax({
                            url: 'inc/actions/events/company/company-events.php',
                            data: form.serialize(),
                            type: 'POST',
                            dataType: 'JSON',
                            beforeSend: function() {
                                $('#add_new_compnay_frm_btn').attr('disabled', 'disabled');
                                swal.fire({
                                    title: 'Please wait sending request',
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
                                $('#add_new_compnay_frm_btn').attr('disabled', false);

                                if (data.status == "success") {
                                    swal.fire({
                                        title: "Action Done Successfully",
                                        text: data.message,
                                        icon: 'info',
                                        allowEscapeKey: false,
                                        allowOutsideClick: false
                                    }).then(function() {
                                        $("#add_new_compnay_frm").trigger("reset");
                                        fetch_companies_list();
                                        $('#add_company_modal').modal('hide');
                                    });
                                }


                            }
                        }); //end ajax call

                        return false;

                    });
                    //End Process add new compnay form


                    // edit Company name
                    $(document).on('click', '.edit-com', function(){
                        var CiD = $(this).attr("data-id");
                        var event_action = "FetchComData"
                        $.ajax({
                            url:"inc/actions/events/company/company-events.php",
                            method:"POST",
                            data:{CiD:CiD, event_action:event_action},
                            dataType:"json",
                            success:function(data)
                            {
                                $('#add_company_modal').modal('show');
                                $('#company_name').val(data.company_name);
                                $('.modal-title').html("Edit Company Name");
                                $('#hid_cid').val(CiD);
                                $('#event_action').val('UpdateCom');
                                $('#add_new_compnay_frm_btn').val("Update");
                            }
                        })
                    });
                    //edit Company name

                    // delete compnay
                    $(document).on('click', '.delete-com', function() {
                        var CiD = $(this).data('id');
                        var event_action = "DeleteCom"
                        swal.fire({
                            title: 'Are you sure?',
                            text: "You won't be able to revert this!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Yes, delete company!',
                        }).then((result) => {
                            if (result.value) {
                                $.ajax({
                                        url: 'inc/actions/events/company/company-events.php',
                                        type: 'POST',
                                        data: {
                                            CiD:CiD, event_action:event_action
                                        },
                                        dataType: 'json'
                                    })
                                    .done(function(response) {
                                        swal.fire('Deleted!', response.message, response.status);
                                        fetch_companies_list();
                                    })
                                    .fail(function() {
                                        swal.fire('Oops...', 'Something went wrong with ajax !',
                                            'error');
                                    });
                            }

                        })

                    });
                    // End delete compnay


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
                                <h1 class="d-flex align-items-center text-dark fw-bold my-1 fs-3">Compaines List</h1>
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

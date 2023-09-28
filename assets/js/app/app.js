/* =====================================
All  management JavaScript fuctions Start
======================================*/
(function ($) {

    'use strict';

    //fetch home dashboard page
    function fetch_home_page(){

        $.ajax({
            method: 'POST',
            url: 'inc/fetch-data/pages/home-dashboard-page.php',
            dataType: 'json',
            beforeSend: function() {
                swal.fire({
                    title: 'Please wait dashboard data',
                    allowEscapeKey: false,
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success: function(response){

                $("#d-page-content").empty();
                $("#d-page-content").hide();
                swal.close()

                if ($("#d-page-content").html() != response) {

                    $("#d-page-content").html(response);
                    $("#d-page-content").show();

                    //add nav class
                    $(".link-home").addClass("active");

                    $(".link-attendance").removeClass("active");
                    $(".link-wpm").removeClass("active");
                    $(".links-user-accounts").removeClass("active");
                    $(".link-prm").removeClass("active");
                    $(".link-companies-list").removeClass("active");
                    $(".link-departments-list").removeClass("active");
                    $(".link-vipa").removeClass("active");
                    $(".link-my-profile").removeClass("active");
                    $(".link-my-attendance-record").removeClass("active");
                    $(".sdf-link-my-work-progress-data").removeClass("active");
                    $(".link-my-salary-data").removeClass("active");

                }


            }
        });

    }
    //end home dashboard page


    //fetch attendance dash page
    function fetch_attendance_page(){

        $.ajax({
            method: 'POST',
            url: 'inc/fetch-data/pages/fetch-attendance-page.php',
            dataType: 'json',
            beforeSend: function() {
                swal.fire({
                    title: 'Please wait fetching data',
                    allowEscapeKey: false,
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success: function(response){

                $("#d-page-content").empty();
                $("#d-page-content").hide();
                swal.close()

                if ($("#d-page-content").html() != response) {

                    $("#d-page-content").html(response);
                    $("#d-page-content").show();



                    //add nav class
                    $(".link-attendance").addClass("active");

                    $(".link-home").removeClass("active");
                    $(".link-wpm").removeClass("active");
                    $(".links-user-accounts").removeClass("active");
                    $(".link-prm").removeClass("active");
                    $(".link-companies-list").removeClass("active");
                    $(".link-departments-list").removeClass("active");
                    $(".link-vipa").removeClass("active");
                    $(".link-my-profile").removeClass("active");
                    $(".link-my-attendance-record").removeClass("active");
                    $(".sdf-link-my-work-progress-data").removeClass("active");
                    $(".link-my-salary-data").removeClass("active");

                }

            }
        });

    }
    //end fetch attendance dash page


    //fetch daily work progress dash page
    function fetch_dwp_page(){

        $.ajax({
            method: 'POST',
            url: 'inc/fetch-data/pages/fetch-dwp-page.php',
            dataType: 'json',
            beforeSend: function() {
                swal.fire({
                    title: 'Please wait fetching data',
                    allowEscapeKey: false,
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success: function(response){

                $("#d-page-content").empty();
                $("#d-page-content").hide();
                swal.close()

                if ($("#d-page-content").html() != response) {

                    $("#d-page-content").html(response);
                    $("#d-page-content").show();



                    //add nav class
                    
                    $(".link-wpm").addClass("active");

                    $(".link-home").removeClass("active");
                    $(".link-attendance").removeClass("active");
                    $(".links-user-accounts").removeClass("active");
                    $(".link-prm").removeClass("active");
                    $(".link-companies-list").removeClass("active");
                    $(".link-departments-list").removeClass("active");
                    $(".link-vipa").removeClass("active");
                    $(".link-my-profile").removeClass("active");
                    $(".link-my-attendance-record").removeClass("active");
                    $(".sdf-link-my-work-progress-data").removeClass("active");
                    $(".link-my-salary-data").removeClass("active");

                }

            }
        });

    }
    //end daily work progress dash page


    //fetch fetch_user_accounts_page
    function fetch_user_accounts_page(){

        $.ajax({
            method: 'POST',
            url: 'inc/fetch-data/pages/user-accounts-page.php',
            dataType: 'json',
            beforeSend: function() {
                swal.fire({
                    title: 'Please wait fetching acccounts data',
                    allowEscapeKey: false,
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success: function(response){

                $("#d-page-content").empty();
                $("#d-page-content").hide();
                swal.close()

                if ($("#d-page-content").html() != response) {

                    $("#d-page-content").html(response);
                    $("#d-page-content").show();

                    //add nav class
                    
                    $(".links-user-accounts").addClass("active");

                    $(".link-home").removeClass("active");
                    $(".link-attendance").removeClass("active");
                    $(".link-wpm").removeClass("active");
                    $(".link-prm").removeClass("active");
                    $(".link-companies-list").removeClass("active");
                    $(".link-departments-list").removeClass("active");
                    $(".link-vipa").removeClass("active");
                    $(".link-my-profile").removeClass("active");
                    $(".link-my-attendance-record").removeClass("active");
                    $(".sdf-link-my-work-progress-data").removeClass("active");
                    $(".link-my-salary-data").removeClass("active");
                }

            }
        });

    }
    //end fetch_user_accounts_page


    //fetch payroll dash page
    function fetch_prm_page(){

        $.ajax({
            method: 'POST',
            url: 'inc/fetch-data/pages/fetch-dwp-page.php',
            dataType: 'json',
            beforeSend: function() {
                swal.fire({
                    title: 'Please wait fetching data',
                    allowEscapeKey: false,
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success: function(response){

                $("#d-page-content").empty();
                $("#d-page-content").hide();
                swal.close()

                if ($("#d-page-content").html() != response) {

                    $("#d-page-content").html(response);
                    $("#d-page-content").show();



                    //add nav class
                    
                    $(".link-prm").addClass("active");

                    $(".link-home").removeClass("active");
                    $(".link-attendance").removeClass("active");
                    $(".link-wpm").removeClass("active");
                    $(".links-user-accounts").removeClass("active");
                    $(".link-companies-list").removeClass("active");
                    $(".link-departments-list").removeClass("active");
                    $(".link-vipa").removeClass("active");
                    $(".link-my-profile").removeClass("active");
                    $(".link-my-attendance-record").removeClass("active");
                    $(".sdf-link-my-work-progress-data").removeClass("active");
                    $(".link-my-salary-data").removeClass("active");

                }

            }
        });

    }
    //end payroll dash page


    //fetch fetch_companies_list_page
    function fetch_companies_list_page(){

        $.ajax({
            method: 'POST',
            url: 'inc/fetch-data/pages/compaines-list-page.php',
            dataType: 'json',
            beforeSend: function() {
                swal.fire({
                    title: 'Please wait fetching companies list data',
                    allowEscapeKey: false,
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success: function(response){

                $("#d-page-content").empty();
                $("#d-page-content").hide();
                swal.close()

                if ($("#d-page-content").html() != response) {

                    $("#d-page-content").html(response);
                    $("#d-page-content").show();


                    //add nav class
                    $(".link-companies-list").addClass("active");

                    $(".link-home").removeClass("active");
                    $(".link-attendance").removeClass("active");
                    $(".link-wpm").removeClass("active");
                    $(".links-user-accounts").removeClass("active");
                    $(".link-prm").removeClass("active");
                    $(".link-departments-list").removeClass("active");
                    $(".link-vipa").removeClass("active");
                    $(".link-my-profile").removeClass("active");
                    $(".link-my-attendance-record").removeClass("active");
                    $(".sdf-link-my-work-progress-data").removeClass("active");
                    $(".link-my-salary-data").removeClass("active");

                }

            }
        });

    }
    //end fetch_companies_list_page

    //fetch fetch_departments_list_page
    function fetch_departments_list_page(){

        $.ajax({
            method: 'POST',
            url: 'inc/fetch-data/pages/departments-list-page.php',
            dataType: 'json',
            beforeSend: function() {
                swal.fire({
                    title: 'Please wait fetching departments list data',
                    allowEscapeKey: false,
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success: function(response){

                $("#d-page-content").empty();
                $("#d-page-content").hide();
                swal.close()

                if ($("#d-page-content").html() != response) {

                    $("#d-page-content").html(response);
                    $("#d-page-content").show();

                    //add nav class
                    
                    $(".link-departments-list").addClass("active");

                    $(".link-home").removeClass("active");
                    $(".link-attendance").removeClass("active");
                    $(".link-wpm").removeClass("active");
                    $(".links-user-accounts").removeClass("active");
                    $(".link-prm").removeClass("active");
                    $(".link-companies-list").removeClass("active");
                    $(".link-vipa").removeClass("active");
                    $(".link-my-profile").removeClass("active");
                    $(".link-my-attendance-record").removeClass("active");
                    $(".sdf-link-my-work-progress-data").removeClass("active");
                    $(".link-my-salary-data").removeClass("active");

                }
            }
        });

    }
    //end fetch_departments_list_page


    //fetch valid ip address
    function fetch_vipa_page(){

        $.ajax({
            method: 'POST',
            url: 'inc/fetch-data/pages/departments-list-page.php',
            dataType: 'json',
            beforeSend: function() {
                swal.fire({
                    title: 'Please wait fetching departments list data',
                    allowEscapeKey: false,
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success: function(response){

                $("#d-page-content").empty();
                $("#d-page-content").hide();
                swal.close()

                if ($("#d-page-content").html() != response) {

                    $("#d-page-content").html(response);
                    $("#d-page-content").show();

                    //add nav class
                    $(".link-vipa").addClass("active");

                    $(".link-home").removeClass("active");
                    $(".link-attendance").removeClass("active");
                    $(".link-wpm").removeClass("active");
                    $(".links-user-accounts").removeClass("active");
                    $(".link-prm").removeClass("active");
                    $(".link-companies-list").removeClass("active");
                    $(".link-departments-list").removeClass("active");
                    $(".link-my-profile").removeClass("active");
                    $(".link-my-attendance-record").removeClass("active");
                    $(".sdf-link-my-work-progress-data").removeClass("active");
                    $(".link-my-salary-data").removeClass("active");

                }
            }
        });

    }
    //end fetch valid ip address


    //fetch my profile page
    function fetch_my_profile_page(){

        $.ajax({
            method: 'POST',
            url: 'inc/fetch-data/pages/my-profile-page.php',
            dataType: 'json',
            beforeSend: function() {
                swal.fire({
                    title: 'Please wait fetching profile data',
                    allowEscapeKey: false,
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success: function(response){

                $("#d-page-content").empty();
                $("#d-page-content").hide();
                swal.close()

                if ($("#d-page-content").html() != response) {

                    $("#d-page-content").html(response);
                    $("#d-page-content").show();

                    //add nav class
                    $(".link-my-profile").addClass("active");

                    $(".link-home").removeClass("active");
                    $(".link-attendance").removeClass("active");
                    $(".link-wpm").removeClass("active");
                    $(".links-user-accounts").removeClass("active");
                    $(".link-prm").removeClass("active");
                    $(".link-companies-list").removeClass("active");
                    $(".link-departments-list").removeClass("active");
                    $(".link-vipa").removeClass("active");
                    $(".link-my-attendance-record").removeClass("active");
                    $(".sdf-link-my-work-progress-data").removeClass("active");
                    $(".link-my-salary-data").removeClass("active");

                }


            }
        });

    }
    //end fetch my profile page

    //fetch fetch_my_attendance_record_page
    function fetch_my_attendance_record_page(){

        $.ajax({
            method: 'POST',
            url: 'inc/fetch-data/pages/my-attendance-record-page.php',
            dataType: 'json',
            beforeSend: function() {
                swal.fire({
                    title: 'Please wait fetching attendance record data',
                    allowEscapeKey: false,
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success: function(response){

                $("#d-page-content").empty();
                $("#d-page-content").hide();
                swal.close()

                if ($("#d-page-content").html() != response) {

                    $("#d-page-content").html(response);
                    $("#d-page-content").show();

                    //add nav class
                    $(".link-my-attendance-record").addClass("active");

                    $(".link-home").removeClass("active");
                    $(".link-attendance").removeClass("active");
                    $(".link-wpm").removeClass("active");
                    $(".links-user-accounts").removeClass("active");
                    $(".link-prm").removeClass("active");
                    $(".link-companies-list").removeClass("active");
                    $(".link-departments-list").removeClass("active");
                    $(".link-vipa").removeClass("active");
                    $(".link-my-profile").removeClass("active");
                    $(".sdf-link-my-work-progress-data").removeClass("active");
                    $(".link-my-salary-data").removeClass("active");


                }
            }
        });

    }
    //end fetch_my_attendance_record_page

    //fetch fetch_my_daily_work_progress_data_page
    function fetch_my_daily_work_progress_data_page(){

        $.ajax({
            method: 'POST',
            url: 'inc/fetch-data/pages/my-daily-work-progress-data-page.php',
            dataType: 'json',
            beforeSend: function() {
                swal.fire({
                    title: 'Please wait fetching daily work progress data',
                    allowEscapeKey: false,
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success: function(response){

                $("#d-page-content").empty();
                $("#d-page-content").hide();
                swal.close()

                if ($("#d-page-content").html() != response) {

                    $("#d-page-content").html(response);
                    $("#d-page-content").show();

                    //add nav class      
                    $(".sdf-link-my-work-progress-data").addClass("active");

                    $(".link-home").removeClass("active");
                    $(".link-attendance").removeClass("active");
                    $(".link-wpm").removeClass("active");
                    $(".links-user-accounts").removeClass("active");
                    $(".link-prm").removeClass("active");
                    $(".link-companies-list").removeClass("active");
                    $(".link-departments-list").removeClass("active");
                    $(".link-vipa").removeClass("active");
                    $(".link-my-profile").removeClass("active");
                    $(".link-my-attendance-record").removeClass("active");
                    $(".link-my-salary-data").removeClass("active");

                }
            }
        });

    }
    //end fetch_my_daily_work_progress_data_page


    //fetch my salary data page
    function fetch_my_salary_data_data_page(){

        $.ajax({
            method: 'POST',
            url: 'inc/fetch-data/pages/my-daily-work-progress-data-page.php',
            dataType: 'json',
            beforeSend: function() {
                swal.fire({
                    title: 'Please wait fetching daily work progress data',
                    allowEscapeKey: false,
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success: function(response){

                $("#d-page-content").empty();
                $("#d-page-content").hide();
                swal.close()

                if ($("#d-page-content").html() != response) {

                    $("#d-page-content").html(response);
                    $("#d-page-content").show();

                    //add nav class
                    $(".link-my-salary-data").addClass("active");

                    $(".link-home").removeClass("active");
                    $(".link-attendance").removeClass("active");
                    $(".link-wpm").removeClass("active");
                    $(".links-user-accounts").removeClass("active");
                    $(".link-prm").removeClass("active");
                    $(".link-companies-list").removeClass("active");
                    $(".link-departments-list").removeClass("active");
                    $(".link-vipa").removeClass("active");
                    $(".link-my-profile").removeClass("active");
                    $(".link-my-attendance-record").removeClass("active");
                    $(".link-my-salary-data").removeClass("active");
                    $(".sdf-link-my-work-progress-data").removeClass("active");
                }
            }
        });

    }
    //end fetch my salary data page




    //load employee profile / account page
    function load_emp_account_profile(emp_uid){

        emp_uid = emp_uid;
        $.ajax({
            method: 'POST',
            data: {emp_uid:emp_uid},
            url: 'inc/fetch-data/pages/emp-account-profile-page.php',
            dataType: 'json',
            beforeSend: function() {
                swal.fire({
                    title: 'Please wait fetching profile data',
                    allowEscapeKey: false,
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            },
            success: function(response){

                $("#d-page-content").empty();
                $("#d-page-content").hide();
                swal.close()

                if ($("#d-page-content").html() != response) {

                    $("#d-page-content").html(response);
                    $("#d-page-content").show();

                    //remove active class form nav
                    //$(".account-settings-link").removeClass("here");
                    //$(".performance-report").removeClass("here");

                    //add nav class
                    $(".links-user-accounts").removeClass("active");
                    $(".link-departments-list").removeClass("active");
                    $(".link-companies-list").removeClass("active");
                    $(".link-my-work-progress-data").removeClass("active");
                    $(".link-my-attendance-record").removeClass("active");
                    $(".link-my-profile").removeClass("active");
                    $(".link-home").removeClass("active");

                    //hide sections
                    $(".account-settings-view").hide();
                    $(".employment-settings-view").hide()


                }

            }
        });

    }
    //end load employee profile / account page







    //attendance module start

    //Process atten_check_in_form Form
    $(document).on("submit", "#atten_check_in_form", function (event) {

        event.preventDefault();
        event.stopImmediatePropagation();
        var form = jQuery(this);
        //ajax call
        jQuery.ajax({
            url: 'inc/actions/forms/process-atten-check-in-form.php',
            data: form.serialize(),
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function() {
                $('#att_check_in_modal_submit').attr('disabled', 'disabled');
                swal.fire({
                    title: 'Please wait sending attendance data',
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
                $('#att_check_in_modal_submit').attr('disabled', false);

                if (data.status == "success") {
                    swal.fire({
                        title: "Attendence status updated successfully",
                        text: data.message,
                        icon: 'info',
                        allowEscapeKey: false,
                        allowOutsideClick: false
                    }).then(function() {
                        location.reload();
                    });
                }


            }
        }); //end ajax call

        return false;

    });
    //End Process atten_check_in_form Form

    //Process atten_check_out_form Form
    $(document).on("submit", "#atten_check_out_form", function (event) {

        event.preventDefault();
        event.stopImmediatePropagation();
        var form = jQuery(this);
        //ajax call
        jQuery.ajax({
            url: 'inc/actions/forms/process-atten-check-out-form.php',
            data: form.serialize(),
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function() {
                $('#att_check_out_modal_submit').attr('disabled', 'disabled');
                swal.fire({
                    title: 'Please wait checking out your shift',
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
                $('#att_check_in_modal_submit').attr('disabled', false);

                if (data.status == "success") {
                    swal.fire({
                        title: "Check-out successfully",
                        text: data.message,
                        icon: 'info',
                        allowEscapeKey: false,
                        allowOutsideClick: false
                    }).then(function() {
                        location.reload();
                    });
                }


            }
        }); //end ajax call

        return false;

    });
    //End Process atten_check_out_form Form

    //End attendance module start


    //submit global forms

    //Process account_setting_basic_frm Form
    $(document).on("submit", "#account_setting_basic_frm", function (event) {

        event.preventDefault();
        event.stopImmediatePropagation();

        var uid = $("#frm_user_id").val();
        var form = jQuery(this);
        //ajax call
        jQuery.ajax({
            url: 'inc/actions/forms/process-account-setting-basic.php',
            data: form.serialize(),
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function() {
                $('#account_setting_basic_frm_submit').attr('disabled', 'disabled');
                swal.fire({
                    title: 'Please wait updating settings',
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
                $('#account_setting_basic_frm_submit').attr('disabled', false);

                if (data.status == "success") {
                    swal.fire({
                        title: "Settings Successfully Updated",
                        text: data.message,
                        icon: 'info',
                        allowEscapeKey: false,
                        allowOutsideClick: false
                    }).then(function() {
                        $("#d-page-content").empty();
                        load_emp_account_profile(uid);
                    });
                }


            }
        }); //end ajax call

        return false;
    });
    //End Process account_setting_basic_frm Form

    //Process account password reset Form
    $(document).on("submit", "#account_setting_password_reset_frm", function (event) {

        event.preventDefault();
        event.stopImmediatePropagation();
        var uid = $("#frm_password_reset_hidden_user_id").val();
        var form = jQuery(this);
        //ajax call
        jQuery.ajax({
            url: 'inc/actions/forms/process-account-password-reset.php',
            data: form.serialize(),
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function() {
                $('#account_setting_password_reset_frm_submit').attr('disabled', 'disabled');
                swal.fire({
                    title: 'Please wait updating password',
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
                $('#account_setting_password_reset_frm_submit').attr('disabled', false);

                if (data.status == "success") {
                    swal.fire({
                        title: "Password Successfully Updated",
                        text: data.message,
                        icon: 'info',
                        allowEscapeKey: false,
                        allowOutsideClick: false
                    }).then(function() {
                        $("#d-page-content").empty();
                        load_emp_account_profile(uid);
                    });
                }


            }
        }); //end ajax call

        return false;

    });
    //End Process account password reset Form

    //Process user module permission form
    $(document).on("submit", "#module_permission_settings_frm", function (event) {

        event.preventDefault();
        event.stopImmediatePropagation();

        var form = jQuery(this);
        var uid = $("#module_prem_uid").val();
        const swalWithBootstrapButtons = Swal.mixin({
            customClass: {
                confirmButton: 'btn btn-success',
                cancelButton: 'btn btn-danger'
            },
            buttonsStyling: false,
        })

        swalWithBootstrapButtons.fire({
            title: "Are you sure?",
            text: "This action will update the user 'Module Permission Settings'",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: "Yes, Update it!",
            cancelButtonText: "No, cancel plz!"
        }).then((result) => {

            if (result.value) {

                //ajax call
                jQuery.ajax({
                    url: 'inc/actions/forms/process-account-module-permission.php',
                    data: form.serialize(),
                    type: 'POST',
                    dataType: 'JSON',
                    beforeSend: function() {
                    $('#module_premm_submit').attr('disabled', 'disabled');
                    swal.fire({
                        title: 'Please wait updating settings',
                        allowEscapeKey: false,
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    },
                    success: function (data) {
                    swal.fire(data.status, data.message, data.status);
                    $('#module_premm_submit').attr('disabled', false);
                    if (data.status == "success") {
                        swal.fire({
                            title: "Settings Successfully Updated",
                            text: data.message,
                            icon: 'info',
                            allowEscapeKey: false,
                            allowOutsideClick: false
                        }).then(function() {
                            $("#d-page-content").empty();
                            load_emp_account_profile(uid);
                        });
                    }
                    },

                });

            } else if(
                result.dismiss === Swal.DismissReason.cancel
            ){
                swalWithBootstrapButtons.fire(
                    'Canceled',
                    'Module Permission Settings Process Canceled',
                    'error'
                );
            }

            });

        return false;

    });
    //End Process user module permission form


    //Process emp_details_edit_frm Form
    $(document).on("submit", "#emp_details_edit_frm", function (event) {

        event.preventDefault();
        event.stopImmediatePropagation();

        var uid = $("#emp_frm_uid_hid").val();
        var form = jQuery(this);
        //ajax call
        jQuery.ajax({
            url: 'inc/actions/forms/process-emp-details-update.php',
            data: form.serialize(),
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function() {
                $('#emp_details_edit_frm_submit').attr('disabled', 'disabled');
                swal.fire({
                    title: 'Please wait updating employee profile',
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
                $('#emp_details_edit_frm_submit').attr('disabled', false);

                if (data.status == "success") {
                    swal.fire({
                        title: "Settings Successfully Updated",
                        text: data.message,
                        icon: 'info',
                        allowEscapeKey: false,
                        allowOutsideClick: false
                    }).then(function() {
                        $("#d-page-content").empty();
                        load_emp_account_profile(uid);
                    });
                }


            }
        }); //end ajax call

        return false;

    });
    //End Process emp_details_edit_frm Form


    // delete account
    $(document).on('click', '#kt_account_delete_emp', function(event) {

        event.preventDefault();
        var id = $(this).data('id');

        swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete account!',
        }).then((result) => {
            if (result.value) {
                $.ajax({
                        url: 'inc/actions/events/accounts/delete-emp-account.php?action=delete',
                        type: 'POST',
                        data: {
                            id: id
                        },
                        dataType: 'json'
                    })
                    .done(function(response) {
                        swal.fire('Deleted!', response.message, response.status);
                        fetch_user_accounts_page();
                    })
                    .fail(function() {
                        swal.fire('Oops...', 'Something went wrong with ajax !',
                            'error');
                    });
            }

        })

    });
    // End delete account




    //end submit global forms





    function showTime() {
        var date = new Date();
        var hr = date.getHours();
        var min = date.getMinutes();
        var sec = date.getSeconds();
        var session = "AM";

        hr = (hr === 0) ? 12 : hr;
        if (hr > 12) {
          hr = hr - 12;
          session = "PM";
        }
        hr = (hr < 10) ? "0" + hr : hr;
        min = (min < 10) ? "0" + min : min;
        sec = (sec < 10) ? "0" + sec : sec;

        var time = hr + ":" + min + ":" + sec + " " + session;

        var clock = document.querySelector('#clock');
        clock.innerHTML = time;

        setTimeout(showTime, 1000);
    }




    /*--------------------------------------------------------------------------------------------
        Start document.ready ALL FUNCTION START
    ---------------------------------------------------------------------------------------------*/
    jQuery(document).ready(function() {

        fetch_home_page();
        showTime();

        //home dashboard
        $(document).on('click', '.link-home', function(){
            fetch_home_page();
        });
        //end home dashboard

        //attendance dashboard
        $(document).on('click', '.link-attendance', function(){
            fetch_attendance_page();
        });
        //end attendance dashboard


        //my profile page click
        $(document).on('click', '.link-my-profile', function(){
            fetch_my_profile_page();
        });
        //end my profile page click

        //my-attendance-record
        $(document).on('click', '.link-my-attendance-record', function(){
            fetch_my_attendance_record_page();
        });
        //end my-attendance-record page click

        //link-my-work-progress-data
        $(document).on('click', '.link-my-work-progress-data', function(){
            fetch_my_daily_work_progress_data_page();
        });
        //end link-my-work-progress-data

        //attendance module start

        //hide some inputs on attendance check in modal form
        $(".chk_in_attendee_leave_type_div").hide();
        $(".chk_in_attendee_leave_remarks_div").hide();
        $(".chk_in_attendee_work_type_div").hide();
        $(".chk_in_attendee_remarks_div").hide();


        $('#atten_status').on('change', function(){

            if (this.value == 'On Leave') {

                $(".chk_in_attendee_work_type_div").hide();
                $(".chk_in_attendee_remarks_div").hide();

                $(".chk_in_attendee_leave_type_div").show();
                $(".chk_in_attendee_leave_remarks_div").show();
                //prop
                $("#leave_type").prop('required',true);
                $("#leave_remarks").prop('required',true);
                $("#work_type").prop('required',false);


            }

            if (this.value == 'Present') {

                $(".chk_in_attendee_work_type_div").show(500);
                $(".chk_in_attendee_remarks_div").show(500);

                $(".chk_in_attendee_leave_type_div").hide(500);
                $(".chk_in_attendee_leave_remarks_div").hide(500);
                //prop
                $("#leave_type").prop('required',false);
                $("#leave_remarks").prop('required',false);
                $("#work_type").prop('required',true);


            }

        });


        $("#check_in_mdl_opn_btn").click(function () { //user clicks button
            if ("geolocation" in navigator){ //check geolocation available
                //try to get user current location using getCurrentPosition() method
                navigator.geolocation.getCurrentPosition(function(position){
                        var lat  =  position.coords.latitude;
                        var long = position.coords.longitude;
                        $("#chk_hid_latitude").val(lat);
                        $("#chk_hid_longitude").val(long);

                    });
            }else{
                console.log("Browser doesn't support geolocation!");
            }
        });


        //attendance break

        $(document).on('click', '.break-start-btn', function() {
            var event_action = 'break_start';
            swal.fire({
                title: 'Start Break?',
                text: "This action will start the break time!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, Start Break!',
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                            url: 'inc/actions/events/attendance/attendance-break-events.php',
                            type: 'POST',
                            data: {
                                event_action:event_action
                            },
                            dataType: 'json'
                        })
                        .done(function(response) {
                            swal.fire('Success!', response.message, response.status);
                            location.reload();
                        })
                        .fail(function() {
                            swal.fire('Oops...', 'Something went wrong with ajax !',
                                'error');
                        });
                }

            })

        });

        $(document).on('click', '.break-end-btn', function() {
            var event_action = 'break_end';
            swal.fire({
                title: 'End Break?',
                text: "This action will end the break time!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, End Break!',
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                            url: 'inc/actions/events/attendance/attendance-break-events.php',
                            type: 'POST',
                            data: {
                                event_action:event_action
                            },
                            dataType: 'json'
                        })
                        .done(function(response) {
                            swal.fire('Success!', response.message, response.status);
                            location.reload();
                        })
                        .fail(function() {
                            swal.fire('Oops...', 'Something went wrong with ajax !',
                                'error');
                        });
                }

            })

        });

        // end attendance break

        //end attendance module start


        //link-companies-list
        $(document).on('click', '.link-companies-list', function() {
            fetch_companies_list_page();
        });

        //link-departments-list
        $(document).on('click', '.link-departments-list', function() {
            fetch_departments_list_page();
        });

        //links-user-accounts
        $(document).on('click', '.links-user-accounts', function() {
            fetch_user_accounts_page();
        });


        //if click on edit view profile btn on employee accounts management page
        $(document).on('click', '#ViewEditEmpProfile', function(){
            var uid = $(this).attr("data-uid");
            load_emp_account_profile(uid);
        });


        //if click on Mangage Accounts on Account creation model
        $(document).on('click', '#ManageAccountsModelBtn', function(){
            fetch_user_accounts_page();
        });


    });
    /*--------------------------------------------------------------------------------------------
        End document.ready ALL FUNCTION START
    ---------------------------------------------------------------------------------------------*/


})(jQuery);

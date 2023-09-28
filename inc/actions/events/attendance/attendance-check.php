<?php

$check_shift = get_emp_data($conn, $_SESSION['UseriD'], 'work_shift');

//if first shift
if ($check_shift == 'First Shift') {


    $shift_end_time = get_emp_data($conn, $_SESSION['UseriD'], 'shift_end_time');

    //$dt = new DateTime("now", new DateTimeZone('Asia/Karachi'));
    $current_time           =  $default_timezone->format('H:i:s');
    $current_date           =  $default_timezone->format('Y-m-d');
    $shift_end_time_frmt    = new DateTime($shift_end_time);
    $current_time_frmt      = new DateTime($current_time);

    //check attendance if user didnt check in
    $today_date = date('Y-m-d');
    $user_id = $_SESSION['UseriD'];

    $sql = "SELECT check_in_t, check_out_t, atten_status, atten_date FROM attendance_tbl WHERE user_id = ? AND atten_date = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $param_user_id, $param_atten_date);
    $param_user_id 		= $user_id;
    $param_atten_date 	= $today_date;
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $check_in_t, $check_out_t, $atten_status, $atten_date);
    mysqli_stmt_fetch($stmt);

    //check if user didnt check-in today
    if (mysqli_stmt_num_rows($stmt) == 0) {

        if (!($current_time_frmt  > $shift_end_time_frmt)) {
            echo '
                <!--begin::Post-->
                <div class="post d-flex flex-column-fluid" id="kt_post">
                    <!--begin::Container-->
                    <div id="kt_content_container" class="container-xxl">

                        <!--begin::Row-->
                        <div class="row g-5 g-xl-10 mb-5 mb-xl-10">

                            <!--begin::Col-->
                            <div class="col-xxl-6">
                                <!--begin::Engage widget 10-->
                                <div class="card card-flush h-md-100 shadow-lg">
                                    <!--begin::Body-->
                                    <div class="card-body d-flex flex-column justify-content-between mt-9 bgi-no-repeat bgi-size-cover bgi-position-x-center pb-0">
                                        <!--begin::Wrapper-->
                                        <div class="mb-10">
                                            <!--begin::Title-->
                                            <div class="fs-2hx fw-bold text-gray-800 text-center mb-13">
                                                <span class="me-2 text-danger">Attendance Notice</span>
                                            </div>
                                            <div class="fs-2 fw-bold text-gray-800 text-center mb-13">
                                            Hello '.$_SESSION['FullName'].',<br>You did not Mark your attendance. ❗<br>You will be considered Absent or Late in(Tardy), if you do not mark check-in at the right time.
                                            </div>
                                            <!--end::Title-->
                                            <!--begin::Action-->
                                            <div class="text-center">
                                                <a href="javascript:void(0)" class="btn btn-sm btn-dark fw-bold" data-bs-toggle="modal" data-bs-target="#att_check_in_modal" id="check_in_mdl_opn_btn">Take Attendance (Check-in)</a>
                                            </div>
                                            <!--begin::Action-->
                                        </div>
                                        <!--begin::Wrapper-->
                                        <!--begin::Illustration-->
                                        <img class="mx-auto h-150px h-lg-200px theme-light-show" src="assets/media/illustrations/unitedpalms-1/4.png" alt="" />
                                        <img class="mx-auto h-150px h-lg-200px theme-dark-show" src="assets/media/illustrations/unitedpalms-1/4-dark.png" alt="" />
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
                    <!--end::Container-->
                </div>
                <!--end::Post-->
            ';
        }

    }

    if ($current_time_frmt  > $shift_end_time_frmt) {

        if (!empty($check_in_t) && $check_in_t != NULL && empty($check_out_t) || $check_out_t == NULL){

            if ($atten_status == "Present") {

                echo '
                    <!--begin::Post-->
                    <div class="post d-flex flex-column-fluid" id="kt_post">
                        <!--begin::Container-->
                        <div id="kt_content_container" class="container-xxl">

                            <!--begin::Row-->
                            <div class="row g-5 g-xl-10 mb-5 mb-xl-10">

                                <!--begin::Col-->
                                <div class="col-xxl-6">
                                    <!--begin::Engage widget 10-->
                                    <div class="card card-flush h-md-100 shadow-lg">
                                        <!--begin::Body-->
                                        <div class="card-body d-flex flex-column justify-content-between mt-9 bgi-no-repeat bgi-size-cover bgi-position-x-center pb-0">
                                            <!--begin::Wrapper-->
                                            <div class="mb-10">
                                                <!--begin::Title-->
                                                <div class="fs-2hx fw-bold text-gray-800 text-center mb-13">
                                                    <span class="me-2 text-danger">Attendance Notice</span>
                                                </div>
                                                <div class="fs-2hx fw-bold text-gray-800 text-center mb-13">
                                                Hello! Your shift is end please check-out to complete your today attendance
                                                </div>
                                                <!--end::Title-->
                                                <!--begin::Action-->
                                                <div class="text-center">
                                                    <a href="javascript:void(0)" class="btn btn-sm btn-dark fw-bold" data-bs-toggle="modal" data-bs-target="#att_check_out_modal" id="check_out_mdl_opn_btn">Check-out Now</a>
                                                </div>
                                                <!--begin::Action-->
                                            </div>
                                            <!--begin::Wrapper-->
                                            <!--begin::Illustration-->
                                            <img class="mx-auto h-150px h-lg-200px theme-light-show" src="assets/media/illustrations/unitedpalms-1/4.png" alt="" />
                                            <img class="mx-auto h-150px h-lg-200px theme-dark-show" src="assets/media/illustrations/unitedpalms-1/4-dark.png" alt="" />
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
                        <!--end::Container-->
                    </div>
                    <!--end::Post-->
                ';

            }



        }
    }


}
//end if first shift

//if second shift
if ($check_shift == 'Second Shift') {

    $user_id = $_SESSION['UseriD'];

    //current date time
    $current_date = $default_timezone->format('Y-m-d');
    $current_time =  $default_timezone->format('H:i:s');

    $shift_start_time   = get_emp_data($conn, $_SESSION['UseriD'], 'shift_start_time');
    $shift_end_time     = get_emp_data($conn, $_SESSION['UseriD'], 'shift_end_time');

    $current_time_frmt      = new DateTime($current_time);
    $shift_end_time_frmt    = new DateTime($shift_end_time);

    //get first chunk attendance data
    $chunk_sql = "SELECT id, chunk_uid, chunk_date, chunk_json_data, created_at FROM chunk_attendance WHERE chunk_uid = ?";
    $chunk_stmt = mysqli_prepare($conn, $chunk_sql);
    mysqli_stmt_bind_param($chunk_stmt, "s", $param_user_id);
    $param_user_id 		= $user_id;
    mysqli_stmt_execute($chunk_stmt);
    mysqli_stmt_store_result($chunk_stmt);
    mysqli_stmt_bind_result($chunk_stmt, $chunk_id, $chunk_uid, $chunk_date, $chunk_json_data, $created_at);
    mysqli_stmt_fetch($chunk_stmt);

    //check if chunk attendance data not exist
    if (mysqli_stmt_num_rows($chunk_stmt) == 0) {

        echo '
            <!--begin::Post-->
            <div class="post d-flex flex-column-fluid" id="kt_post">
                <!--begin::Container-->
                <div id="kt_content_container" class="container-xxl">

                    <!--begin::Row-->
                    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">

                        <!--begin::Col-->
                        <div class="col-xxl-6">
                            <!--begin::Engage widget 10-->
                            <div class="card card-flush h-md-100 shadow-lg">
                                <!--begin::Body-->
                                <div class="card-body d-flex flex-column justify-content-between mt-9 bgi-no-repeat bgi-size-cover bgi-position-x-center pb-0">
                                    <!--begin::Wrapper-->
                                    <div class="mb-10">
                                        <!--begin::Title-->
                                        <div class="fs-2hx fw-bold text-gray-800 text-center mb-13">
                                            <span class="me-2 text-danger">Attendance Notice</span>
                                        </div>
                                        <div class="fs-2 fw-bold text-gray-800 text-center mb-13">
                                        Hello '.$_SESSION['FullName'].',<br>You did not Mark your attendance. ❗<br>You will be considered Absent or Late in(Tardy), if you do not mark check-in at the right time.
                                        </div>
                                        <!--end::Title-->
                                        <!--begin::Action-->
                                        <div class="text-center">
                                            <a href="javascript:void(0)" class="btn btn-sm btn-dark fw-bold" data-bs-toggle="modal" data-bs-target="#att_check_in_modal" id="check_in_mdl_opn_btn">Take Attendance (Check-in)</a>
                                        </div>
                                        <!--begin::Action-->
                                    </div>
                                    <!--begin::Wrapper-->
                                    <!--begin::Illustration-->
                                    <img class="mx-auto h-150px h-lg-200px theme-light-show" src="assets/media/illustrations/unitedpalms-1/4.png" alt="" />
                                    <img class="mx-auto h-150px h-lg-200px theme-dark-show" src="assets/media/illustrations/unitedpalms-1/4-dark.png" alt="" />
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
                <!--end::Container-->
            </div>
            <!--end::Post-->
        ';


    } elseif (mysqli_stmt_num_rows($chunk_stmt) == 1) {

        //check if chunk data is not old
        $atten_chunk_data = json_decode($chunk_json_data, true);
        foreach ($atten_chunk_data as $chunk) {
        }

        $chunk_atten_date   = $chunk['ATTENDANCE_DATE'];
        $chunk_atten_status = $chunk['ATTEN_STATUS'];

        if(strtotime($chunk_atten_date) < strtotime('-2 day')){

            echo '
                <!--begin::Post-->
                <div class="post d-flex flex-column-fluid" id="kt_post">
                    <!--begin::Container-->
                    <div id="kt_content_container" class="container-xxl">

                        <!--begin::Row-->
                        <div class="row g-5 g-xl-10 mb-5 mb-xl-10">

                            <!--begin::Col-->
                            <div class="col-xxl-6">
                                <!--begin::Engage widget 10-->
                                <div class="card card-flush h-md-100 shadow-lg">
                                    <!--begin::Body-->
                                    <div class="card-body d-flex flex-column justify-content-between mt-9 bgi-no-repeat bgi-size-cover bgi-position-x-center pb-0">
                                        <!--begin::Wrapper-->
                                        <div class="mb-10">
                                            <!--begin::Title-->
                                            <div class="fs-2hx fw-bold text-gray-800 text-center mb-13">
                                                <span class="me-2 text-danger">Attendance Notice</span>
                                            </div>
                                            <div class="fs-2 fw-bold text-gray-800 text-center mb-13">
                                            Hello '.$_SESSION['FullName'].',<br>Your attendance, is invalid❗<br>Your shift check-in and check-out data is not found, refresh the page for re-take the attendance or contact with admin or department head for verfiy attendance.
                                            </div>
                                            <!--end::Title-->

                                        </div>
                                        <!--begin::Wrapper-->
                                        <!--begin::Illustration-->
                                        <img class="mx-auto h-150px h-lg-200px theme-light-show" src="assets/media/illustrations/unitedpalms-1/4.png" alt="" />
                                        <img class="mx-auto h-150px h-lg-200px theme-dark-show" src="assets/media/illustrations/unitedpalms-1/4-dark.png" alt="" />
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
                    <!--end::Container-->
                </div>
                <!--end::Post-->
            ';

            //delete the chunk data
            $delete_chunk_stmt = $conn->prepare("DELETE FROM chunk_attendance WHERE chunk_uid=?");
            $delete_chunk_stmt->bind_param("s", $user_id);
            $delete_chunk_stmt->execute();


        } elseif ($current_date >= $chunk_atten_date) {

            if ($current_time_frmt  > $shift_end_time_frmt) {

                if ($chunk_atten_status == 'Present') {

                    echo '
                        <!--begin::Post-->
                        <div class="post d-flex flex-column-fluid" id="kt_post">
                            <!--begin::Container-->
                            <div id="kt_content_container" class="container-xxl">

                                <!--begin::Row-->
                                <div class="row g-5 g-xl-10 mb-5 mb-xl-10">

                                    <!--begin::Col-->
                                    <div class="col-xxl-6">
                                        <!--begin::Engage widget 10-->
                                        <div class="card card-flush h-md-100 shadow-lg">
                                            <!--begin::Body-->
                                            <div class="card-body d-flex flex-column justify-content-between mt-9 bgi-no-repeat bgi-size-cover bgi-position-x-center pb-0">
                                                <!--begin::Wrapper-->
                                                <div class="mb-10">
                                                    <!--begin::Title-->
                                                    <div class="fs-2hx fw-bold text-gray-800 text-center mb-13">
                                                        <span class="me-2 text-danger">Attendance Notice</span>
                                                    </div>
                                                    <div class="fs-2hx fw-bold text-gray-800 text-center mb-13">
                                                    Hello! Your shift is end please check-out to complete your today attendance
                                                    </div>
                                                    <!--end::Title-->
                                                    <!--begin::Action-->
                                                    <div class="text-center">
                                                        <a href="javascript:void(0)" class="btn btn-sm btn-dark fw-bold" data-bs-toggle="modal" data-bs-target="#att_check_out_modal" id="check_out_mdl_opn_btn">Check-out Now</a>
                                                    </div>
                                                    <!--begin::Action-->
                                                </div>
                                                <!--begin::Wrapper-->
                                                <!--begin::Illustration-->
                                                <img class="mx-auto h-150px h-lg-200px theme-light-show" src="assets/media/illustrations/unitedpalms-1/4.png" alt="" />
                                                <img class="mx-auto h-150px h-lg-200px theme-dark-show" src="assets/media/illustrations/unitedpalms-1/4-dark.png" alt="" />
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
                            <!--end::Container-->
                        </div>
                        <!--end::Post-->
                    ';

                }


            }

        }

    }

}
//end if second shift









?>

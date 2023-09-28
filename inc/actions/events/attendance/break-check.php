<?php
$today_date = date('Y-m-d');
$user_id = $_SESSION['UseriD'];

$query = "SELECT * FROM attendance_tbl WHERE user_id = '$user_id ' AND atten_date = '$today_date'";
$stmt = $conn->prepare($query);
$stmt->execute();
$resultSet = $stmt->get_result();
$data = $resultSet->fetch_all(MYSQLI_ASSOC);
foreach($data as $row){



if ($row['atten_status'] == "Present") {

    if (!is_null($row['break_start_time']) && is_null($row['break_end_time'])) {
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
                                <div class="card-body d-flex flex-column justify-content-between bgi-no-repeat bgi-size-cover bgi-position-x-center pb-0">
                                    <!--begin::Wrapper-->
                                    <div class="mb-2">
                                        <!--begin::Title-->
                                        <div class="fs-2hx fw-bold text-gray-800 text-center mb-2">
                                            <span class="me-2 text-danger">Break Notice</span>
                                        </div>
                                        <div class="fs-2 fw-bold text-gray-800 text-center mb-3">
                                        Hello '.$_SESSION['FullName'].',<br>You are currently on the break ❗<br> if you want to end the break click the end break button
                                        </div>
                                        <!--end::Title-->
                                        <!--begin::Action-->
                                        <div class="text-center">
                                            <a href="javascript:void(0)" class="btn btn-sm btn-dark fw-bold break-end-btn">End Break</a>
                                        </div>
                                        <!--begin::Action-->
                                    </div>
                                    <!--begin::Wrapper-->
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

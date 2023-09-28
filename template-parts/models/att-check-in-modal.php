<?php

?>

<!--begin::Modal - New Target-->
<div class="modal fade" id="att_check_in_modal" tabindex="-1" aria-hidden="true">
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
                <form id="atten_check_in_form" class="form">
                    <!--begin::Heading-->
                    <div class="mb-13 text-center">
                        <!--begin::Title-->
                        <h1 class="mb-3">Attendance Form (Check-in)</h1>
                        <!--end::Title-->
                    </div>
                    <!--end::Heading-->
                    <!--begin::Input group-->
                    <div class="d-flex flex-column mb-8 fv-row">
                    <label class="required fs-6 fw-semibold mb-2">Select Attendance Status</label>
                            <select class="form-select" name="atten_status" id="atten_status" required>
                                <option value="">Select status...</option>
                                <option value="Present">Present</option>
                                <option value="On Leave">On Leave</option>
                            </select>
                    </div>
                    <!--end::Input group-->

                    <!--begin::Input group-->
                    <div class="chk_in_attendee_work_type_div">
                        <div class="d-flex flex-column mb-8 fv-row">
                        <label class="required fs-6 fw-semibold mb-2">Select Work Type</label>
                                <select class="form-select" name="work_type" id="work_type" required>
                                    <option value="">Select status...</option>
                                    <option value="OnBoard">OnBoard</option>
                                    <option value="WFH">WFH(Work From Home)</option>
                                    <option value="OnField">OnField</option>
                                </select>
                        </div>
                    </div>
                    <!--end::Input group-->

                    <!--begin::Input group-->
                    <div class="chk_in_attendee_leave_type_div">
                        <div class="d-flex flex-column mb-8 fv-row" id="chk_in_attendee_leave_type_div">
                                <label class="required fs-6 fw-semibold mb-2">Select Leave Type</label>
                                <select class="form-select" name="leave_type" id="leave_type" >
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
                    </div>
                    <!--end::Input group-->

                    <!--begin::Input group-->
                    <div class="chk_in_attendee_remarks_div">
                        <div class="d-flex flex-column mb-8">
                            <label class="fs-6 fw-semibold mb-2">Remarks / Note</label>
                            <textarea class="form-control form-control-solid" rows="3" name="attendee_remarks"  id="attendee_remarks" placeholder="Enter your notes or remarks"></textarea>
                        </div>
                    </div>
                    <!--end::Input group-->

                    <!--begin::Input group-->
                    <div class="chk_in_attendee_leave_remarks_div">
                        <div class="d-flex flex-column mb-8">
                            <label class="fs-6 fw-semibold mb-2 required">Leave Remarks / Note</label>
                            <textarea class="form-control form-control-solid" rows="3" name="leave_remarks"  id="leave_remarks" placeholder="Enter your leave notes or remarks"></textarea>
                        </div>
                    </div>
                    <!--end::Input group-->

                    <input type="hidden" name="chk_hid_latitude" id="chk_hid_latitude">
                    <input type="hidden" name="chk_hid_longitude" id="chk_hid_longitude">

                    <!--begin::Actions-->
                    <div class="text-center">
                        <button type="submit" id="att_check_in_modal_submit" class="btn btn-primary">Submit</button>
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
<!--end::Modal - New Target-->

<?php
//aside-menu.php
?>
<div class="hover-scroll-overlay-y my-2 py-2" id="kt_aside_menu_wrapper" data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_aside_logo, #kt_aside_footer" data-kt-scroll-wrappers="#kt_aside_menu" data-kt-scroll-offset="0">
    <!--begin::Menu-->
    <div class="menu menu-column menu-title-gray-800 menu-state-title-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-500" id="#kt_aside_menu" data-kt-menu="true">
        <!--begin:Menu item-->
        <div data-kt-menu-trigger="click" class="menu-item here show menu-accordion">
            <!--begin:Menu link-->
            <span class="menu-link">
                <span class="menu-icon">
                    <i class="bi bi-grid fs-3"></i>
                </span>
                <span class="menu-title">Dashboards</span>
                <span class="menu-arrow"></span>
            </span>
            <!--end:Menu link-->
            <!--begin:Menu sub-->
            <div class="menu-sub menu-sub-accordion">
                <!--begin:Menu item-->
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link active link-home" href="javascript:void(0)">
                        <span class="menu-bullet">
                            <span class="bullet bullet-dot"></span>
                        </span>
                        <span class="menu-title">Home</span>
                    </a>
                    <!--end:Menu link-->
                </div>
                <!--end:Menu item-->
                <?php
                    if (module_permission($conn, 'read_col', 'Attendance Module')) {
                ?>
                    <!--begin:Menu item-->
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="menu-link link-attendance" href="javascript:void(0)">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Attendance</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                    <!--end:Menu item-->
                <?php
                    }
                ?>


                <?php
                    if (module_permission($conn, 'read_col', 'Work Progress Module')) {
                ?>
                    <!--begin:Menu item-->
                    <div class="menu-item">
                        <!--begin:Menu link-->
                        <a class="menu-link link-wpm" href="javascript:void(0)">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Daily Work Progress</span>
                        </a>
                        <!--end:Menu link-->
                    </div>
                    <!--end:Menu item-->
                <?php
                    }
                ?>

            </div>
            <!--end:Menu sub-->
        </div>
        <!--end:Menu item-->


        <?php
            if (module_permission($conn, 'read_col', 'Users Account Management Module')) {
        ?>

            <!--begin:Menu item-->
            <div class="menu-item pt-5">
                <!--begin:Menu content-->
                <div class="menu-content">
                    <span class="menu-heading fw-bold text-uppercase fs-7">EMPLOYEE MANAGEMENT</span>
                </div>
                <!--end:Menu content-->
            </div>
            <!--end:Menu item-->

            <!--begin:Menu item-->
            <div class="menu-item">
                <!--begin:Menu link-->
                <a class="menu-link links-user-accounts" href="javascript:void(0)">
                    <span class="menu-icon">
                        <i class="bi bi-people-fill fs-3 fs-3"></i>
                    </span>
                    <span class="menu-title">User Accounts</span>
                </a>
                <!--end:Menu link-->
            </div>
            <!--end:Menu item-->

        <?php
            }
        ?>

        <?php
            if (module_permission($conn, 'read_col', 'Users Payroll Management Module')) {
        ?>

            <!--begin:Menu item-->
            <div class="menu-item pt-5">
                <!--begin:Menu content-->
                <div class="menu-content">
                    <span class="menu-heading fw-bold text-uppercase fs-7">PAYROLL MANAGEMENT</span>
                </div>
                <!--end:Menu content-->
            </div>
            <!--end:Menu item-->
            <!--begin:Menu item-->
            <div class="menu-item">
                <!--begin:Menu link-->
                <a class="menu-link link-prm" href="javascript:void(0)">
                    <span class="menu-icon">
                        <i class="bi bi-receipt fs-3 fs-3"></i>
                    </span>
                    <span class="menu-title">PayRoll</span>
                </a>
                <!--end:Menu link-->
            </div>
            <!--end:Menu item-->
        <?php
            }
        ?>



        <!--Start MISC Settings Menue-->
        <?php
            if ($_SESSION['UserType'] == 'Admin') {
        ?>

            <!--begin:Menu item-->
            <div class="menu-item pt-5">
                <!--begin:Menu content-->
                <div class="menu-content">
                    <span class="menu-heading fw-bold text-uppercase fs-7">MISC SETTINGS</span>
                </div>
                <!--end:Menu content-->
            </div>
            <!--end:Menu item-->

            <!--begin:Menu item-->
            <div class="menu-item">
                <!--begin:Menu link-->
                <a class="menu-link link-companies-list" href="javascript:void(0)">
                    <span class="menu-icon">
                        <i class="bi bi-list-stars fs-3 fs-3"></i>
                    </span>
                    <span class="menu-title">Companies List</span>
                </a>
                <!--end:Menu link-->
            </div>
            <!--end:Menu item-->

            <!--begin:Menu item-->
            <div class="menu-item">
                <!--begin:Menu link-->
                <a class="menu-link link-departments-list" href="javascript:void(0)">
                    <span class="menu-icon">
                        <i class="bi bi-list-task fs-3 fs-3"></i>
                    </span>
                    <span class="menu-title">Departments List</span>
                </a>
                <!--end:Menu link-->
            </div>
            <!--end:Menu item-->


            <!--begin:Menu item-->
            <div class="menu-item">
                <!--begin:Menu link-->
                <a class="menu-link link-vipa" href="javascript:void(0)">
                    <span class="menu-icon">
                        <i class="bi bi-receipt fs-3 fs-3"></i>
                    </span>
                    <span class="menu-title">Valid iP Address</span>
                </a>
                <!--end:Menu link-->
            </div>
            <!--end:Menu item-->


        <?php
            }
        ?>
        <!--End MISC Settings Menue-->

        <!--begin:Menu item-->
        <div class="menu-item pt-5">
            <!--begin:Menu content-->
            <div class="menu-content">
                <span class="menu-heading fw-bold text-uppercase fs-7">MY PROFILE</span>
            </div>
            <!--end:Menu content-->
        </div>
        <!--end:Menu item-->
        <!--begin:Menu item-->
        <div class="menu-item">
            <!--begin:Menu link-->
            <a class="menu-link link-my-profile" href="javascript:void(0)">
                <span class="menu-icon">
                    <i class="bi bi-people-fill fs-3 fs-3"></i>
                </span>
                <span class="menu-title">View / Edit Profile</span>
            </a>
            <!--end:Menu link-->
        </div>
        <!--end:Menu item-->
        <!--begin:Menu item-->
        <div class="menu-item">
            <!--begin:Menu link-->
            <a class="menu-link link-my-attendance-record" href="javascript:void(0)">
                <span class="menu-icon">
                    <i class="bi bi-receipt fs-3 fs-3"></i>
                </span>
                <span class="menu-title">Attendance Record</span>
            </a>
            <!--end:Menu link-->
        </div>
        <!--end:Menu item-->
        <!--begin:Menu item-->
        <div class="menu-item">
            <!--begin:Menu link-->
            <a class="menu-link sdf-link-my-work-progress-data" href="javascript:void(0)">
                <span class="menu-icon">
                    <i class="bi bi-receipt fs-3 fs-3"></i>
                </span>
                <span class="menu-title">Daily Work Progress Data</span>
            </a>
            <!--end:Menu link-->
        </div>
        <!--end:Menu item-->
        <!--begin:Menu item-->
        <div class="menu-item">
            <!--begin:Menu link-->
            <a class="menu-link link-my-salary-data" href="javascript:void(0)">
                <span class="menu-icon">
                    <i class="bi bi-receipt fs-3 fs-3"></i>
                </span>
                <span class="menu-title">Salary Data Record</span>
            </a>
            <!--end:Menu link-->
        </div>
        <!--end:Menu item-->

    </div>
    <!--end::Menu-->
</div>

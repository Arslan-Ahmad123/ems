<?php
//my-daily-work-progress-data-page.php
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
                            <h1 class="d-flex align-items-center text-dark fw-bold my-1 fs-3">My Daily Work Progress Data</h1>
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


    $user_id         = $_SESSION['UseriD'];
    $wpr_id          = generate_wpr_id();


    $output = <<<HTML

        <!--begin::Toolbar-->
        <div class="toolbar" id="kt_toolbar">
            <!--begin::Container-->
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <!--begin::Page title-->
                <div data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}" class="page-title d-flex align-items-center me-3 flex-wrap mb-5 mb-lg-0 lh-1">
                    <!--begin::Title-->
                    <h1 class="d-flex align-items-center text-dark fw-bold my-1 fs-3">My Daily Work Progress Data</h1>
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

                            <!--begin::Add new wpr card-->
                            <div id="addNewWprCard" class="card mb-5 shadow-lg d-none">
                                <!--begin::Card header-->
                                <div class="card-header border-0">
                                    <!--begin::Card title-->
                                    <div class="card-title m-0">
                                        <h3 id="cardHeading" class="fw-bolder m-0">Add new Associate Editor Account</h3>
                                    </div>
                                    <!--end::Card title-->
                                </div>
                                <!--begin::Card header-->
                                <!--begin::Content-->

                                    <!--begin::Form-->
                                    <form id="new_ass_editor_frm" method="POST" action="Forms/new-asseditor-process.php" class="form">
                                        <!--begin::Card body-->
                                        <div class="card-body border-top p-9">
                                            <!--begin::Input group-->
                                            <div class="row mb-6">
                                                <!--begin::Label-->
                                                <label class="col-lg-4 col-form-label required fw-bold fs-6">Full Name</label>
                                                <!--end::Label-->
                                                <!--begin::Col-->
                                                <div class="col-lg-8">
                                                    <!--begin::Row-->
                                                    <div class="row">
                                                        <!--begin::Col-->
                                                        <div class="col-lg-2 fv-row">
                                                            <select class="form-select form-select-solid" data-control="select2" data-hide-search="true" data-placeholder="Title" name="editor_title" id="editor_title" required>
                                                                <option value="">Title</option>
                                                                <option value="Dr.">Dr.</option>
                                                                <option value="Prof.">Prof.</option>
                                                                <option value="Mr">Mr</option>
                                                                <option value="Mrs">Mrs</option>
                                                                <option value="Ms">Ms</option>
                                                                <option value="Miss">Miss</option>
                                                            </select>
                                                        </div>
                                                        <!--end::Col-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-5 fv-row">
                                                            <input type="text" id="e_fname" name="e_fname" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="First name (Required)" required />
                                                        </div>
                                                        <!--end::Col-->
                                                        <!--begin::Col-->
                                                        <div class="col-lg-5 fv-row">
                                                            <input type="text" name="e_lname" name="e_lname" class="form-control form-control-lg form-control-solid" placeholder="Last name (Required)" required/>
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
                                                <label class="col-lg-4 col-form-label required fw-bold fs-6">Institution</label>
                                                <!--end::Label-->
                                                <!--begin::Col-->
                                                <div class="col-lg-8 fv-row">
                                                    <input type="text" id="editor_institution" name="editor_institution" class="form-control form-control-lg form-control-solid" placeholder="Institution name (Required)" required/>
                                                </div>
                                                <!--end::Col-->
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="row mb-6">
                                                <!--begin::Label-->
                                                <label class="col-lg-4 col-form-label fw-bold fs-6">
                                                    <span class="required">Department / Research Unit</span>
                                                </label>
                                                <!--end::Label-->
                                                <!--begin::Col-->
                                                <div class="col-lg-8 fv-row">
                                                    <input type="text" name="editor_department" name="editor_department" class="form-control form-control-lg form-control-solid" placeholder="Department / Research Unit (Required)" required/>
                                                </div>
                                                <!--end::Col-->
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="row mb-6">
                                                <!--begin::Label-->
                                                <label class="col-lg-4 col-form-label fw-bold fs-6">
                                                    <span class="required">Country</span>
                                                    <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Country of origination"></i>
                                                </label>
                                                <!--end::Label-->
                                                <!--begin::Col-->
                                                <div class="col-lg-8 fv-row">
                                                    <select id="editor_country" name="editor_country" aria-label="Select a Country" data-control="select2" data-placeholder="Select a country..." class="form-select form-select-solid form-select-lg fw-bold" required>
                                                    <option value="">Select a Country...</option>
                                                    <option value="Afghanistan">Afghanistan</option>
                                                    <option value="Aland Islands">Aland Islands</option>
                                                    <option value="Albania">Albania</option>
                                                    <option value="Algeria">Algeria</option>
                                                    <option value="American Samoa">American Samoa</option>
                                                    <option value="Andorra">Andorra</option>
                                                    <option value="Angola">Angola</option>
                                                    <option value="Anguilla">Anguilla</option>
                                                    <option value="Antarctica">Antarctica</option>
                                                    <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                                                    <option value="Argentina">Argentina</option>
                                                    <option value="Armenia">Armenia</option>
                                                    <option value="Aruba">Aruba</option>
                                                    <option value="Australia">Australia</option>
                                                    <option value="Austria">Austria</option>
                                                    <option value="Azerbaijan">Azerbaijan</option>
                                                    <option value="Bahamas">Bahamas</option>
                                                    <option value="Bahrain">Bahrain</option>
                                                    <option value="Bangladesh">Bangladesh</option>
                                                    <option value="Barbados">Barbados</option>
                                                    <option value="Belarus">Belarus</option>
                                                    <option value="Belgium">Belgium</option>
                                                    <option value="Belize">Belize</option>
                                                    <option value="Benin">Benin</option>
                                                    <option value="Bermuda">Bermuda</option>
                                                    <option value="Bhutan">Bhutan</option>
                                                    <option value="Bolivia">Bolivia</option>
                                                    <option value="Bonaire">Bonaire</option>
                                                    <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                                                    <option value="Botswana">Botswana</option>
                                                    <option value="Bouvet Island">Bouvet Island</option>
                                                    <option value="Brazil">Brazil</option>
                                                    <option value="British Indian Ocean Territory">British Indian Ocean Territory</option>
                                                    <option value="Brunei Darussalam">Brunei Darussalam</option>
                                                    <option value="Bulgaria">Bulgaria</option>
                                                    <option value="Burkina Faso">Burkina Faso</option>
                                                    <option value="Burundi">Burundi</option>
                                                    <option value="Cambodia">Cambodia</option>
                                                    <option value="Cameroon">Cameroon</option>
                                                    <option value="Canada">Canada</option>
                                                    <option value="Cape Verde">Cape Verde</option>
                                                    <option value="Cayman Islands">Cayman Islands</option>
                                                    <option value="Central African Republic">Central African Republic</option>
                                                    <option value="Chad">Chad</option>
                                                    <option value="Chile">Chile</option>
                                                    <option value="China">China</option>
                                                    <option value="Christmas Island">Christmas Island</option>
                                                    <option value="Cocos (Keeling) Islands">Cocos (Keeling) Islands</option>
                                                    <option value="Colombia">Colombia</option>
                                                    <option value="Comoros">Comoros</option>
                                                    <option value="Congo">Congo</option>
                                                    <option value="Cook Islands">Cook Islands</option>
                                                    <option value="Costa Rica">Costa Rica</option>
                                                    <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                                                    <option value="Croatia">Croatia</option>
                                                    <option value="Cuba">Cuba</option>
                                                    <option value="Curaçao">Curaçao</option>
                                                    <option value="Cyprus">Cyprus</option>
                                                    <option value="Czech Republic">Czech Republic</option>
                                                    <option value="Denmark">Denmark</option>
                                                    <option value="Djibouti">Djibouti</option>
                                                    <option value="Dominica">Dominica</option>
                                                    <option value="Dominican Republic">Dominican Republic</option>
                                                    <option value="Ecuador">Ecuador</option>
                                                    <option value="Egypt">Egypt</option>
                                                    <option value="El Salvador">El Salvador</option>
                                                    <option value="Equatorial Guinea">Equatorial Guinea</option>
                                                    <option value="Eritrea">Eritrea</option>
                                                    <option value="Estonia">Estonia</option>
                                                    <option value="Ethiopia">Ethiopia</option>
                                                    <option value="Falkland Islands (Malvinas)">Falkland Islands (Malvinas)</option>
                                                    <option value="Faroe Islands">Faroe Islands</option>
                                                    <option value="Fiji">Fiji</option>
                                                    <option value="Finland">Finland</option>
                                                    <option value="France">France</option>
                                                    <option value="French Guiana">French Guiana</option>
                                                    <option value="French Polynesia">French Polynesia</option>
                                                    <option value="French Southern Territories">French Southern Territories</option>
                                                    <option value="Gabon">Gabon</option>
                                                    <option value="Gambia">Gambia</option>
                                                    <option value="Georgia">Georgia</option>
                                                    <option value="Germany">Germany</option>
                                                    <option value="Ghana">Ghana</option>
                                                    <option value="Gibraltar">Gibraltar</option>
                                                    <option value="Greece">Greece</option>
                                                    <option value="Greenland">Greenland</option>
                                                    <option value="Grenada">Grenada</option>
                                                    <option value="Guadeloupe">Guadeloupe</option>
                                                    <option value="Guam">Guam</option>
                                                    <option value="Guatemala">Guatemala</option>
                                                    <option value="Guernsey">Guernsey</option>
                                                    <option value="Guinea">Guinea</option>
                                                    <option value="Guinea-Bissau">Guinea-Bissau</option>
                                                    <option value="Guyana">Guyana</option>
                                                    <option value="Haiti">Haiti</option>
                                                    <option value="Heard Island and McDonald Islands">Heard Island and McDonald Islands</option>
                                                    <option value="Holy See (Vatican City State)">Holy See (Vatican City State)</option>
                                                    <option value="Honduras">Honduras</option>
                                                    <option value="Hong Kong">Hong Kong</option>
                                                    <option value="Hungary">Hungary</option>
                                                    <option value="Iceland">Iceland</option>
                                                    <option value="India">India</option>
                                                    <option value="Indonesia">Indonesia</option>
                                                    <option value="Iran">Iran</option>
                                                    <option value="Iraq">Iraq</option>
                                                    <option value="Ireland">Ireland</option>
                                                    <option value="Isle of Man">Isle of Man</option>
                                                    <option value="Israel">Israel</option>
                                                    <option value="Italy">Italy</option>
                                                    <option value="Jamaica">Jamaica</option>
                                                    <option value="Japan">Japan</option>
                                                    <option value="Jersey">Jersey</option>
                                                    <option value="Jordan">Jordan</option>
                                                    <option value="Kazakhstan">Kazakhstan</option>
                                                    <option value="Kenya">Kenya</option>
                                                    <option value="Kiribati">Kiribati</option>
                                                    <option value="Korea">Korea</option>
                                                    <option value="Kuwait">Kuwait</option>
                                                    <option value="Kyrgyzstan">Kyrgyzstan</option>
                                                    <option value="Lao People's Democratic Republic">Lao People's Democratic Republic</option>
                                                    <option value="Latvia">Latvia</option>
                                                    <option value="Lebanon">Lebanon</option>
                                                    <option value="Lesotho">Lesotho</option>
                                                    <option value="Liberia">Liberia</option>
                                                    <option value="Libya">Libya</option>
                                                    <option value="Liechtenstein">Liechtenstein</option>
                                                    <option value="Lithuania">Lithuania</option>
                                                    <option value="Luxembourg">Luxembourg</option>
                                                    <option value="Macao">Macao</option>
                                                    <option value="Macedonia">Macedonia</option>
                                                    <option value="Madagascar">Madagascar</option>
                                                    <option value="Malawi">Malawi</option>
                                                    <option value="Malaysia">Malaysia</option>
                                                    <option value="Maldives">Maldives</option>
                                                    <option value="Mali">Mali</option>
                                                    <option value="Malta">Malta</option>
                                                    <option value="Marshall Islands">Marshall Islands</option>
                                                    <option value="Martinique">Martinique</option>
                                                    <option value="Mauritania">Mauritania</option>
                                                    <option value="Mauritius">Mauritius</option>
                                                    <option value="Mayotte">Mayotte</option>
                                                    <option value="Mexico">Mexico</option>
                                                    <option value="Micronesia">Micronesia</option>
                                                    <option value="Moldova">Moldova</option>
                                                    <option value="Monaco">Monaco</option>
                                                    <option value="Mongolia">Mongolia</option>
                                                    <option value="Montenegro">Montenegro</option>
                                                    <option value="Montserrat">Montserrat</option>
                                                    <option value="Morocco">Morocco</option>
                                                    <option value="Mozambique">Mozambique</option>
                                                    <option value="Myanmar">Myanmar</option>
                                                    <option value="Namibia">Namibia</option>
                                                    <option value="Nauru">Nauru</option>
                                                    <option value="Nepal">Nepal</option>
                                                    <option value="Netherlands">Netherlands</option>
                                                    <option value="New Caledonia">New Caledonia</option>
                                                    <option value="New Zealand">New Zealand</option>
                                                    <option value="Nicaragua">Nicaragua</option>
                                                    <option value="Niger">Niger</option>
                                                    <option value="Nigeria">Nigeria</option>
                                                    <option value="Niue">Niue</option>
                                                    <option value="Norfolk Island">Norfolk Island</option>
                                                    <option value="Northern Mariana Islands">Northern Mariana Islands</option>
                                                    <option value="Norway">Norway</option>
                                                    <option value="Oman">Oman</option>
                                                    <option value="Pakistan">Pakistan</option>
                                                    <option value="Palau">Palau</option>
                                                    <option value="Palestine">Palestine</option>
                                                    <option value="Panama">Panama</option>
                                                    <option value="Papua New Guinea">Papua New Guinea</option>
                                                    <option value="Paraguay">Paraguay</option>
                                                    <option value="Peru">Peru</option>
                                                    <option value="Philippines">Philippines</option>
                                                    <option value="Pitcairn">Pitcairn</option>
                                                    <option value="Poland">Poland</option>
                                                    <option value="Portugal">Portugal</option>
                                                    <option value="Puerto Rico">Puerto Rico</option>
                                                    <option value="Qatar">Qatar</option>
                                                    <option value="Réunion">Réunion</option>
                                                    <option value="Romania">Romania</option>
                                                    <option value="Russian Federation">Russian Federation</option>
                                                    <option value="Rwanda">Rwanda</option>
                                                    <option value="Saint Barthélemy">Saint Barthélemy</option>
                                                    <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                                                    <option value="LC">Saint Lucia</option>
                                                    <option value="Saint Martin (French part)">Saint Martin (French part)</option>
                                                    <option value="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
                                                    <option value="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option>
                                                    <option value="Samoa">Samoa</option>
                                                    <option value="San Marino">San Marino</option>
                                                    <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                                                    <option value="Saudi Arabia">Saudi Arabia</option>
                                                    <option value="Senegal">Senegal</option>
                                                    <option value="Serbia">Serbia</option>
                                                    <option value="Seychelles">Seychelles</option>
                                                    <option value="Sierra Leone">Sierra Leone</option>
                                                    <option value="Singapore">Singapore</option>
                                                    <option value="Sint Maarten (Dutch part)">Sint Maarten (Dutch part)</option>
                                                    <option value="Slovakia">Slovakia</option>
                                                    <option value="Slovenia">Slovenia</option>
                                                    <option value="Solomon Islands">Solomon Islands</option>
                                                    <option value="Somalia">Somalia</option>
                                                    <option value="South Africa">South Africa</option>
                                                    <option value="South Georgia">South Georgia</option>
                                                    <option value="South Korea">South Korea</option>
                                                    <option value="South Sudan">South Sudan</option>
                                                    <option value="Spain">Spain</option>
                                                    <option value="Sri Lanka">Sri Lanka</option>
                                                    <option value="Sudan">Sudan</option>
                                                    <option value="Suriname">Suriname</option>
                                                    <option value="Svalbard and Jan Mayen">Svalbard and Jan Mayen</option>
                                                    <option value="Swaziland">Swaziland</option>
                                                    <option value="Sweden">Sweden</option>
                                                    <option value="Switzerland">Switzerland</option>
                                                    <option value="Syrian">Syrian</option>
                                                    <option value="Taiwan">Taiwan</option>
                                                    <option value="Tajikistan">Tajikistan</option>
                                                    <option value="Tanzania">Tanzania</option>
                                                    <option value="Thailand">Thailand</option>
                                                    <option value="Timor-Leste">Timor-Leste</option>
                                                    <option value="Togo">Togo</option>
                                                    <option value="Tokelau">Tokelau</option>
                                                    <option value="Tonga">Tonga</option>
                                                    <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                                                    <option value="Tunisia">Tunisia</option>
                                                    <option value="Turkey">Turkey</option>
                                                    <option value="Turkmenistan">Turkmenistan</option>
                                                    <option value="Turks and Caicos Islands">Turks and Caicos Islands</option>
                                                    <option value="Tuvalu">Tuvalu</option>
                                                    <option value="Uganda">Uganda</option>
                                                    <option value="Ukraine">Ukraine</option>
                                                    <option value="United Arab Emirates">United Arab Emirates</option>
                                                    <option value="United Kingdom">United Kingdom</option>
                                                    <option value="United States">United States</option>
                                                    <option value="Uruguay">Uruguay</option>
                                                    <option value="Uzbekistan">Uzbekistan</option>
                                                    <option value="Vanuatu">Vanuatu</option>
                                                    <option value="Venezuela">Venezuela</option>
                                                    <option value="Vietnam">Vietnam</option>
                                                    <option value="Virgin Islands">Virgin Islands</option>
                                                    <option value="Wallis and Futuna">Wallis and Futuna</option>
                                                    <option value="Western Sahara">Western Sahara</option>
                                                    <option value="Yemen">Yemen</option>
                                                    <option value="Zambia">Zambia</option>
                                                    <option value="Zimbabwe">Zimbabwe</option>
                                                    </select>
                                                </div>
                                                <!--end::Col-->
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="row mb-6">
                                                <!--begin::Label-->
                                                <label class="col-lg-4 col-form-label fw-bold fs-6">State</label>
                                                <!--end::Label-->
                                                <!--begin::Col-->
                                                <div class="col-lg-8 fv-row">
                                                    <input type="text" id="editor_state_optional" name="editor_state_optional" class="form-control form-control-lg form-control-solid" placeholder="State name (Optional)" />
                                                </div>
                                                <!--end::Col-->
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="row mb-6">
                                                <!--begin::Label-->
                                                <label class="col-lg-4 col-form-label fw-bold fs-6">City</label>
                                                <!--end::Label-->
                                                <!--begin::Col-->
                                                <div class="col-lg-8 fv-row">
                                                    <input type="text" id="editor_city_optional" name="editor_city_optional" class="form-control form-control-lg form-control-solid" placeholder="City name (Optional)" />
                                                </div>
                                                <!--end::Col-->
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="row mb-6">
                                                <!--begin::Label-->
                                                <label class="col-lg-4 col-form-label fw-bold fs-6">Address line</label>
                                                <!--end::Label-->
                                                <!--begin::Col-->
                                                <div class="col-lg-8 fv-row">
                                                    <input type="text" id="editor_addressline_optional" name="editor_addressline_optional" class="form-control form-control-lg form-control-solid" placeholder="Address line (Optional)" />
                                                </div>
                                                <!--end::Col-->
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="row mb-6">
                                                <!--begin::Label-->
                                                <label class="col-lg-4 col-form-label fw-bold fs-6">Contact Phone</label>
                                                <!--end::Label-->
                                                <!--begin::Col-->
                                                <div class="col-lg-8 fv-row">
                                                    <input type="tel" id="editor_phoneno_optional" name="editor_phoneno_optional" class="form-control form-control-lg form-control-solid" placeholder="Contact Phone No (Optional)" />
                                                </div>
                                                <!--end::Col-->
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="row mb-6">
                                                <!--begin::Label-->
                                                <label class="col-lg-4 col-form-label required fw-bold fs-6">Email</label>
                                                <!--end::Label-->
                                                <!--begin::Col-->
                                                <div class="col-lg-8 fv-row">
                                                    <input type="email" id="email" name="email" class="form-control form-control-lg form-control-solid" placeholder="Enter email (Required)" required/>
                                                </div>
                                                <!--end::Col-->
                                            </div>
                                            <!--end::Input group-->

                                            <!--begin::Input group-->
                                            <div class="row mb-6">
                                                <!--begin::Label-->
                                                <label class="col-lg-4 col-form-label fw-bold fs-6">
                                                    <span class="required">Status</span>
                                                    <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Select a account status"></i>
                                                </label>
                                                <!--end::Label-->
                                                <!--begin::Col-->
                                                <div class="col-lg-8 fv-row">
                                                    <select id="status" name="status" aria-label="Select a status" data-control="select2" data-placeholder="Choose" class="form-select form-select-solid form-select-lg fw-bold" data-hide-search="true" required>
                                                    <option value="">Choose</option>
                                                    <option value="Active">Active</option>
                                                    <option value="Disabled">Disabled</option>
                                                    </select>
                                                </div>
                                                <!--end::Col-->
                                            </div>
                                            <!--end::Input group-->

                                            <!--begin::Input group-->
                                            <div class="row mb-6">
                                                <!--begin::Label-->
                                                <label class="col-lg-4 col-form-label fw-bold fs-6">Password</label>
                                                <!--end::Label-->
                                                <!--begin::Col-->
                                                <div class="col-lg-8 fv-row">
                                                    <input type="password" id="password" name="password" class="form-control form-control-lg form-control-solid" placeholder="Enter password (Optional)" />
                                                    <div class="form-text">If empty password will auto generated and sent to editor email</div>
                                                </div>
                                                <!--end::Col-->
                                            </div>
                                            <!--end::Input group-->
                                        </div>
                                        <!--end::Card body-->
                                        <input type="hidden" id="hid_action" name="hid_action">
                                        <!--begin::Actions-->
                                        <div class="card-footer d-flex justify-content-end py-6 px-9">
                                        <button id="wprDiscardbtn" type="reset" class="btn btn-white btn-active-light-primary me-2">Discard</button>
                                            <button type="submit" class="btn btn-primary" id="kt_editor_profile_details_submit">Create Account</button>
                                        </div>
                                        <!--end::Actions-->
                                    </form>
                                    <!--end::Form-->

                                <!--end::Content-->
                            </div>
                            <!--end::Add new wpr card-->

                            <!--begin::Card-->
                            <div id="WprListCard" class="card mb-5 shadow-lg">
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
                                                    Daily work progress data, here you can submit/review your daily work report, Note: daily work progress review by admin.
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
                                                    <input type="text" data-kt-attendance-table-search="search" class="form-control form-control-solid w-250px ps-15" placeholder="Search..." />
                                                </div>
                                                <!--end::Search-->
                                                <!--begin::Toolbar-->
                                                <div class="d-flex justify-content-end">
                                                    <!--begin::Filter-->
                                                    <button type="button" class="btn btn-light-primary me-3" data-bs-toggle="modal" data-bs-target="#datatable_attendance_filter_modal">
                                                    <!--begin::Svg Icon | path: icons/duotune/general/gen031.svg-->
                                                    <span class="svg-icon svg-icon-2">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M19.0759 3H4.72777C3.95892 3 3.47768 3.83148 3.86067 4.49814L8.56967 12.6949C9.17923 13.7559 9.5 14.9582 9.5 16.1819V19.5072C9.5 20.2189 10.2223 20.7028 10.8805 20.432L13.8805 19.1977C14.2553 19.0435 14.5 18.6783 14.5 18.273V13.8372C14.5 12.8089 14.8171 11.8056 15.408 10.964L19.8943 4.57465C20.3596 3.912 19.8856 3 19.0759 3Z" fill="currentColor" />
                                                        </svg>
                                                    </span>
                                                    <!--end::Svg Icon-->Filter</button>
                                                    <!--end::Filter-->
                                                    <button type="button" class="btn btn-primary" id="add_new_wpr_btn">
                                                    <!--begin::Svg Icon | path: icons/duotune/arrows/arr075.svg-->
                                                        <span class="svg-icon svg-icon-2">
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="currentColor"></rect>
                                                                <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="currentColor"></rect>
                                                            </svg>
                                                        </span>
                                                    <!--end::Svg Icon-->Add Today Work Report</button>
                                                </div>
                                                <!--end::Toolbar-->
                                            </div>
                                            <!--end::Wrapper-->
                                            <!--begin::Datatable-->
                                            <div class="dt-container">
                                            <table id="wp_datatable_1" class="table" style="text-shadow: 0px 0px 1px #000;">
                                                <thead class="pt-2">
                                                    <tr class="fw-bold fs-8 text-uppercase">
                                                        <th class="rounded-start ps-4">Date</th>
                                                        <th>Work Title</th>
                                                        <th>Work Description</th>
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
                    <!--end::Performance over view-->

            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->

        <!--begin::Modals-->


        <!--begin::Modal - Attendance Datatable filter-->
        <div class="modal fade" id="datatable_attendance_filter_modal" tabindex="-1" aria-hidden="true">
            <!--begin::Modal dialog-->
            <div class="modal-dialog modal-dialog-centered mw-650px">
                <!--begin::Modal content-->
                <div class="modal-content">
                    <!--begin::Modal header-->
                    <div class="modal-header">
                        <!--begin::Modal title-->
                        <h2 class="fw-bold">Filter Attendance Data</h2>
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
                    <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                            <!--begin::Input group-->
                            <div class="fv-row mb-10">
                                <!--begin::Label-->
                                <label class="fs-5 fw-semibold form-label mb-5">Select Date Range:</label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <input class="form-control" placeholder="Pick date rage" id="kt_daterangepicker_datatable" name="date_range"  />
                                <input type="hidden"  name="hid_datatable_date_range" id="hid_datatable_date_range" value="No"/>
                                <!--end::Input-->
                                <!--end::Input-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="fv-row mb-10">
                                <!--begin::Label-->
                                <label class="form-label fs-5 fw-semibold mb-3">Attendance Status:</label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <select class="form-control select2" name="atten_status" id="atten_status" multiple>
                                        <option value="Present">Present</option>
                                        <option value="Absent">Absent</option>
                                        <option value="On Leave">On Leave</option>
                                </select>
                                <input type="hidden" name="hidden_atten_status" id="hidden_atten_status" />
                                <!--end::Input-->
                            </div>
                            <!--end::Input group-->
                            <!--begin::Row-->
                            <div class="row fv-row mb-15">
                                <!--begin::Label-->
                                <label class="form-label fs-5 fw-semibold mb-3">Attendance Approval Status:</label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <select class="form-control select2" name="atten_approval_status" id="atten_approval_status" multiple>
                                        <option value="Approved">Approved</option>
                                        <option value="Pending">Pending</option>
                                        <option value="Decline">Decline</option>
                                </select>
                                <input type="hidden" name="hidden_approval_status" id="hidden_approval_status" />
                                <!--end::Input-->
                            </div>
                            <!--end::Row-->
                            <!--begin::Actions-->
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-light btn-active-light-primary me-2" id="datatable_attendance_reset_btn">Reset</button>
                                <button type="button" class="btn btn-primary" id="datatable_attendance_filter_btn">Apply</button>
                            </div>
                            <!--end::Actions-->
                    </div>
                    <!--end::Modal body-->
                </div>
                <!--end::Modal content-->
            </div>
            <!--end::Modal dialog-->
        </div>
        <!--end::Modal - Attendance Datatable filter-->


        <!--begin::Modal - Create Work Progress Report-->
        <div class="modal fade" id="kt_modal_create_app" tabindex="-1" aria-hidden="true">
            <!--begin::Modal dialog-->
            <div class="modal-dialog modal-dialog-centered mw-900px">
                <!--begin::Modal content-->
                <div class="modal-content">
                    <!--begin::Modal header-->
                    <div class="modal-header">
                        <!--begin::Modal title-->
                        <h2>Add Today Work Progress Report</h2>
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
                    <div class="modal-body py-lg-10 px-lg-10">
                        <!--begin::Stepper-->
                        <div class="stepper stepper-pills stepper-column d-flex flex-column flex-xl-row flex-row-fluid" id="kt_modal_create_app_stepper">
                            <!--begin::Aside-->
                            <div class="d-flex justify-content-center justify-content-xl-start flex-row-auto w-50 w-xl-200px">
                                <!--begin::Nav-->
                                <div class="stepper-nav ps-lg-2">
                                    <!--begin::Step 1-->
                                    <div class="stepper-item current" data-kt-stepper-element="nav">
                                        <!--begin::Wrapper-->
                                        <div class="stepper-wrapper">
                                            <!--begin::Icon-->
                                            <div class="stepper-icon w-40px h-40px">
                                                <i class="stepper-check fas fa-check"></i>
                                                <span class="stepper-number">1</span>
                                            </div>
                                            <!--end::Icon-->
                                            <!--begin::Label-->
                                            <div class="stepper-label">
                                                <h3 class="stepper-title">Details</h3>
                                                <div class="stepper-desc">Work Progress Report Details</div>
                                            </div>
                                            <!--end::Label-->
                                        </div>
                                        <!--end::Wrapper-->
                                        <!--begin::Line-->
                                        <div class="stepper-line h-40px"></div>
                                        <!--end::Line-->
                                    </div>
                                    <!--end::Step 1-->
                                    <!--begin::Step 2-->
                                    <div class="stepper-item" data-kt-stepper-element="nav">
                                        <!--begin::Wrapper-->
                                        <div class="stepper-wrapper">
                                            <!--begin::Icon-->
                                            <div class="stepper-icon w-40px h-40px">
                                                <i class="stepper-check fas fa-check"></i>
                                                <span class="stepper-number">2</span>
                                            </div>
                                            <!--begin::Icon-->
                                            <!--begin::Label-->
                                            <div class="stepper-label">
                                                <h3 class="stepper-title">Files</h3>
                                                <div class="stepper-desc">Add Work Progress Report Files</div>
                                            </div>
                                            <!--begin::Label-->
                                        </div>
                                        <!--end::Wrapper-->
                                        <!--begin::Line-->
                                        <div class="stepper-line h-40px"></div>
                                        <!--end::Line-->
                                    </div>
                                    <!--end::Step 2-->
                                    <!--begin::Step 3-->
                                    <div class="stepper-item" data-kt-stepper-element="nav">
                                        <!--begin::Wrapper-->
                                        <div class="stepper-wrapper">
                                            <!--begin::Icon-->
                                            <div class="stepper-icon w-40px h-40px">
                                                <i class="stepper-check fas fa-check"></i>
                                                <span class="stepper-number">5</span>
                                            </div>
                                            <!--end::Icon-->
                                            <!--begin::Label-->
                                            <div class="stepper-label">
                                                <h3 class="stepper-title">Completed</h3>
                                                <div class="stepper-desc">Review and Submit</div>
                                            </div>
                                            <!--end::Label-->
                                        </div>
                                        <!--end::Wrapper-->
                                    </div>
                                    <!--end::Step 3-->
                                </div>
                                <!--end::Nav-->
                            </div>
                            <!--begin::Aside-->
                            <!--begin::Content-->
                            <div class="flex-row-fluid py-lg-5 px-lg-5">
                                <!--begin::Form-->
                                <form class="form" novalidate="novalidate" id="kt_modal_create_app_form">
                                    <!--begin::Step 1-->
                                    <div class="current" data-kt-stepper-element="content">
                                        <div class="w-100">
                                            <!--begin::Input group-->
                                            <div class="fv-row mb-10">
                                                <!--begin::Label-->
                                                <label class="d-flex align-items-center fs-5 fw-semibold mb-2">
                                                    <span class="required">Work Title</span>
                                                    <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify your work report title"></i>
                                                </label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <input type="text" class="form-control form-control-lg" name="work_title" id="work_title" />
                                                <!--end::Input-->
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="fv-row">
                                                <!--begin::Label-->
                                                <label class="d-flex align-items-center fs-5 fw-semibold mb-4">
                                                    <span class="required">Work Details</span>
                                                    <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Write full details of work"></i>
                                                </label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <textarea id="work_details" name="work_details" class="form-control form-control-lg" rows="8" placeholder="Enter full details of today work"></textarea>
                                                <!--end::Input-->
                                            </div>
                                            <!--end::Input group-->
                                        </div>
                                    </div>
                                    <!--end::Step 1-->
                                    <!--begin::Step 2-->
                                    <div data-kt-stepper-element="content">
                                        <div class="w-100">
                                            <!--begin::Input group-->
                                            <div class="fv-row mb-5">
                                                <!--begin::Label-->
                                                <label class="d-flex align-items-center fs-5 fw-semibold mb-4">
                                                    <span class="required">File Title</span>
                                                    <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify your file title"></i>
                                                </label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <input type="text" class="form-control form-control-lg" name="file_title" id="file_title" />
                                                <!--end::Input-->
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="fv-row mb-10">
                                                <!--begin::Label-->
                                                <label class="d-flex align-items-center fs-5 fw-semibold mb-4">
                                                    <span class="required">Select File</span>
                                                    <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Upload your file"></i>
                                                </label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <input type="file" class="form-control form-control-lg" name="wpr_file" id="wpr_file"/>
                                                <!--end::Input-->
                                            </div>
                                            <!--end::Input group-->
                                            <button class="btn btn-primary mb-2 wpr_upload_btn">Upload File</button>
                                            <!--begin::Input group-->
                                            <div class="fv-row mb-10">
                                                <!--begin::Input-->
                                                <div class="wp-container">
                                                    <h3 class="p-2 text-center">Uploaded Files</h3>
                                                    <table width="100%">
                                                        <thead>
                                                            <tr>
                                                            <th>File Title</th>
                                                            <th>File Type</th>
                                                            <th>Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>Facebook Cover Page File Type: jpg</td>
                                                                <td>.JPG</td>
                                                                <td>Download</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <!--end::Input-->
                                            </div>
                                            <!--end::Input group-->
                                        </div>
                                    </div>
                                    <!--end::Step 2-->

                                    <!--begin::Step 5-->
                                    <div data-kt-stepper-element="content">
                                        <div class="w-100 text-center">
                                            <!--begin::Heading-->
                                            <h1 class="fw-bold text-dark mb-3">Submitted!</h1>
                                            <!--end::Heading-->
                                            <!--begin::Description-->
                                            <div class="text-muted fw-semibold fs-3">Your Work Progress Report Submitted Successfully.</div>
                                            <!--end::Description-->
                                            <!--begin::Illustration-->
                                            <div class="text-center px-4 py-15">
                                                <img src="assets/media/illustrations/unitedpalms-1/4.png" alt="" class="mw-100 mh-300px" />
                                            </div>
                                            <!--end::Illustration-->
                                        </div>
                                    </div>
                                    <!--end::Step 5-->
                                    <!--begin::Actions-->
                                    <div class="d-flex flex-stack pt-10">
                                        <!--begin::Wrapper-->
                                        <div class="me-2">
                                            <button type="button" class="btn btn-lg btn-light-primary me-3" data-kt-stepper-action="previous">
                                            <!--begin::Svg Icon | path: icons/duotune/arrows/arr063.svg-->
                                            <span class="svg-icon svg-icon-3 me-1">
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
                                            <button type="button" class="btn btn-lg btn-primary" data-kt-stepper-action="submit">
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
                                            <span class="svg-icon svg-icon-3 ms-1 me-0">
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
                            <!--end::Content-->
                        </div>
                        <!--end::Stepper-->
                    </div>
                    <!--end::Modal body-->
                </div>
                <!--end::Modal content-->
            </div>
            <!--end::Modal dialog-->
        </div>
        <!--end::Modal - Create Work Progress Report-->


        <script>
        $(document).ready(function(){


            //select2 call
            $('.select2').select2({
                placeholder: 'Choose...'
            });

            $('.select2[multiple]').siblings('.select2-container').append('<span class="select-all"></span>');

            $(document).on('click', '.select-all', function (e) {
                e.preventDefault();
                selectAllSelect2($(this).siblings('.selection').find('.select2-search__field'));
            });

            $(document).on("keyup", ".select2-search__field", function (e) {
                e.preventDefault();
                var eventObj = window.event ? event : e;
                if (eventObj.keyCode === 65 && eventObj.ctrlKey)
                    selectAllSelect2($(this));
            });


            function selectAllSelect2(that) {

                var selectAll = true;
                var existUnselected = false;
                var id = that.parents("span[class*='select2-container']").siblings('select[multiple]').attr('id');
                var item = $("#" + id);

                item.find("option").each(function (k, v) {
                    if (!$(v).prop('selected')) {
                        existUnselected = true;
                        return false;
                    }

                });

                selectAll = existUnselected ? selectAll : !selectAll;

                item.find("option").prop('selected', selectAll).trigger('change');
            }
            //select2 call end


            //put vals in hid inputs
            $('#atten_status').change(function(){
                $('#hidden_atten_status').val($('#atten_status').val());
            });
            $('#atten_approval_status').change(function(){
                $('#hidden_approval_status').val($('#atten_approval_status').val());
            });
            //end put vals in hid inputs


            //daterange pick
            // Class definition
            var dtStartDate;
            var dtEndDate;
            var KTApp = function () {

                var createDateRangePickers = function() {
                    // Check if jQuery included
                    if (typeof jQuery == 'undefined') {
                        return;
                    }

                    // Check if daterangepicker included
                    if (typeof $.fn.daterangepicker === 'undefined') {
                        return;
                    }

                    var elements = [].slice.call(document.querySelectorAll('[data-kt-daterangepicker="true"]'));
                    var start = moment();
                    var end = moment();

                    elements.map(function (element) {
                        if (element.getAttribute("data-kt-initialized") === "1") {
                            return;
                        }

                        var display = element.querySelector('div');
                        var attrOpens  = element.hasAttribute('data-kt-daterangepicker-opens') ? element.getAttribute('data-kt-daterangepicker-opens') : 'left';
                        var range = element.getAttribute('data-kt-daterangepicker-range');

                        var cb = function(start, end) {
                            var current = moment();

                            if (display) {
                                if ( current.isSame(start, "day") && current.isSame(end, "day") ) {
                                    display.innerHTML = start.format('D MMM YYYY') + ' - ' + end.format('D MMM YYYY');
                                } else {
                                    display.innerHTML = start.format('D MMM YYYY') + ' - ' + end.format('D MMM YYYY');
                                }
                            }
                            dtStartDate = start.format('YYYY-MM-DD');
                            dtEndDate   = end.format('YYYY-MM-DD');
                        }

                        if ( range === "today" ) {
                            start = moment();
                            end = moment();
                        }

                        $(element).daterangepicker({
                            startDate: start,
                            endDate: end,
                            opens: attrOpens,
                            ranges: {
                            'Today': [moment(), moment()],
                            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                            'This Month': [moment().startOf('month'), moment().endOf('month')],
                            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                            }

                        }, cb);

                        cb(start, end);

                        element.setAttribute("data-kt-initialized", "1");
                        $(elements).on('apply.daterangepicker', function(ev, picker) {
                            $('#hid_date_range').val('Yes');
                            //console.log(dtStartDate + ' - ' + dtEndDate);
                        });
                    });
                }

                return {
                    createInstances: function () {
                        createDateRangePickers();
                    }
                };
            }();

            // Initialize app on document ready
            KTUtil.onDOMContentLoaded(function () {
                KTApp.createInstances();
            });
            //end daterange pick

            //date range filter input for data table
            var datatableStartDate;
            var datatableEndDate;
            var data_tbl_start = moment();
            var data_tbl_end = moment();

            function data_tbl_cb(data_tbl_start, data_tbl_end) {
                $("#kt_daterangepicker_datatable").html(data_tbl_start.format("MMMM D, YYYY") + " - " + data_tbl_end.format("MMMM D, YYYY"));

                datatableStartDate = data_tbl_start.format('YYYY-MM-DD');
                datatableEndDate   = data_tbl_end.format('YYYY-MM-DD');
            }

            $("#kt_daterangepicker_datatable").daterangepicker({
                data_tbl_startDate: data_tbl_start,
                data_tbl_endDate: data_tbl_end,
                ranges: {
                "Today": [moment(), moment()],
                "Yesterday": [moment().subtract(1, "days"), moment().subtract(1, "days")],
                "Last 7 Days": [moment().subtract(6, "days"), moment()],
                "Last 30 Days": [moment().subtract(29, "days"), moment()],
                "This Month": [moment().startOf("month"), moment().endOf("month")],
                "Last Month": [moment().subtract(1, "month").startOf("month"), moment().subtract(1, "month").endOf("month")]
                }
            }, data_tbl_cb);

            data_tbl_cb(data_tbl_start, data_tbl_end);

            $('#kt_daterangepicker_datatable').on('apply.daterangepicker', function(ev, picker) {
                $('#hid_datatable_date_range').val('Yes');
                console.log(datatableStartDate);
                console.log(datatableEndDate);
            });
            //end date range filter input for data table


            //start datatable
            function fetch_attendance_datatable(is_date_range, start_date='', end_date='', attendance_status='', attendance_approval_status='') {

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
                            order: [],
                            //stateSave: true,
                            ajax: {
                                url: "inc/fetch-data/data-widgets/my-attendance-datatable.php",
                                type:"POST",
                                data:{is_date_range:is_date_range,start_date:start_date,end_date:end_date,attendance_status:attendance_status,attendance_approval_status:attendance_approval_status}
                            },
                            columns: [
                                { data: 'AttenDate' },
                                { data: 'AttenDay' },
                                { data: 'AttenStatus' },
                                { data: 'Tardy' },
                                { data: 'EarlyCheckOut' },
                                { data: 'ApprovalStatus' },
                                { data: 'Action' },
                            ],
                            columnDefs: [

                                { orderable: false, targets: 6 },

                            ],
                            // Add data-filter attribute
                            createdRow: function (row, data, dataIndex) {
                                //$(row).find('td:eq(2)').attr('data-filter', data.AttenStatus);
                                //$(row).find('td:eq(5)').attr('data-filter', data.ApprovalStatus);
                                var AttenStatusTd = data.AttenStatus;
                                var AttenAppStatusTd = data.ApprovalStatus;
                                switch(AttenStatusTd) {
                                    case "Present":
                                        $(row).find('td:eq(2)').html('<span class="chip success">PRESENT</span>');
                                        break;
                                    case "Absent":
                                        $(row).find('td:eq(2)').html('<span class="chip danger">ABSENT</span>');
                                        break;
                                    case "On Leave":
                                        $(row).find('td:eq(2)').html('<span class="chip warning">ON LEAVE</span>');
                                        break;
                                    case "Holiday":
                                        $(row).find('td:eq(2)').html('<span class="chip info">HOLIDAY</span>');
                                        break;
                                    case "Weekend":
                                        $(row).find('td:eq(2)').html('<span class="chip prup">WEEKEND</span>');
                                        break;
                                }
                                switch(AttenAppStatusTd) {
                                    case "Approved":
                                        $(row).find('td:eq(5)').html('<div class="icon-container third"> <div class="status-badge app"> <div class="status-icon"> <i class="fas fa-thumbs-up"></i> </div><div class="status-text"> <span>APPROVED</span> </div></div></div>');
                                        break;
                                    case "Pending":
                                        $(row).find('td:eq(5)').html('<div class="icon-container third"> <div class="status-badge hold"> <div class="status-icon"> <i class="fas fa-hand-paper"></i> </div><div class="status-text"> <span>PENDING</span> </div></div></div>');
                                        break;
                                    case "Decline":
                                        $(row).find('td:eq(5)').html('<div class="icon-container third"> <div class="status-badge final"> <div class="status-icon"> <i class="fa-regular fa-file-excel"></i> </div><div class="status-text"> <span>DECLINE</span> </div></div></div>');
                                        break;
                                }
                            },
                            "drawCallback": function(res) {
                                //console.log(res.json);
                                var jsondt = res.json;
                                //console.log(jsondt.adt_title);
                                $("#adt_title").html(jsondt.adt_title);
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
            fetch_attendance_datatable('No')




            //when attendance_filter_btn clicked
            $('#attendance_filter_btn').click(function(){

                var hid_date_range = $('#hid_date_range').val();

                if (hid_date_range == 'Yes') {

                    get_performance_data('Yes', dtStartDate, dtEndDate);
                    get_performance_chart('Yes', dtStartDate, dtEndDate);

                }else{

                    swal.fire({
                        title: "Filter Input Error",
                        text: "Select date range to filter attendance data",
                        icon: 'error',
                        allowEscapeKey: false,
                        allowOutsideClick: false
                    });

                }

            });



            //when datatable datatable_attendance_filter_btn clicked
            $('#datatable_attendance_filter_btn').click(function(){

                var hid_datatable_date_range    = $('#hid_datatable_date_range').val();
                var attendance_status           = $('#hidden_atten_status').val();
                var attendance_approval_status  = $('#hidden_approval_status').val();

                if (hid_datatable_date_range == 'Yes' && attendance_status !='' && attendance_approval_status !='') {

                    $('#attendance_datatable_1').DataTable().destroy();
                    fetch_attendance_datatable('Yes', datatableStartDate, datatableEndDate, attendance_status, attendance_approval_status);
                    $("#datatable_attendance_filter_modal").modal('hide');

                }else{

                    swal.fire({
                        title: "Filter Input Error",
                        text: "Some filters are missing please select all filter options",
                        icon: 'error',
                        allowEscapeKey: false,
                        allowOutsideClick: false
                    })
                }

            });
            //when datatable datatable_attendance_filter_btn clicked

            //when datatable datatable_attendance_reset_btn clicked
            $('#datatable_attendance_reset_btn').click(function(){

                $('#attendance_datatable_1').DataTable().destroy();
                fetch_attendance_datatable('No')
                $("#datatable_attendance_filter_modal").modal('hide');

            });
            //when datatable datatable_attendance_reset_btn clicked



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


            //call attendance single details modal
            $(document).on('click', '.view-atten-details', function(){
                var attendance_id = $(this).attr("data-id");
                var user_id = "{$user_id}"
                fetch_single_attendance_details(attendance_id, user_id);
            });

            //call steper




            $(document).on('click', '.wpr_upload_btn', function(){

                var file_title = $('#file_title').val();
                //first check if input are not empty
                if( document.getElementById("wpr_file").files.length == 0 && file_title ==''){

                    swal({
                        title: 'Input Error',
                        icon: 'error',
                        html: "File title & File Selected is Required for upload file" +
                            "<br>" +
                            '<button type="button" role="button" tabindex="0" class="btn btn-danger customSwalBtnok">' + 'Button1' + '</button>',
                        showCancelButton: false,
                        showConfirmButton: false
                    });

                }


            });



            $(document).on('click', '#add_new_wpr_btn', function(){

                $("#addNewWprCard").removeClass("d-none");
                $("#WprListCard").addClass("d-none");

            });

            $(document).on('click', '#wprDiscardbtn', function(){

                $("#WprListCard").removeClass("d-none");
                $("#addNewWprCard").addClass("d-none");

            });


        });
        </script>



    HTML;

}

echo json_encode($output);


?>

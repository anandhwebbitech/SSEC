 @extends('frontend.app')
 @section('content')

    <div id="smooth-scroll-js">


        <div class="pages-banner-area">

            <div class="container-wrapper">

                <div class="row">

                    <div class="col-lg-7">

                        <div class="pages-title">

                            <h2>Information Bullatien</h2>

                            <ul class="list-unstyled ps-0 mb-0">

                                <li class="d-inline-block">

                                    <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                        Home
                                    </a>
                                </li>

                                <li class="d-inline-block">
                                    Information Bullatien
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="pages-image">
                            <img src="assets/img/pages/pages-1.jpg" alt="pages-image">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="overiview-sec  ptb-30">
            <div class="container-wrapper">
                <div class="row">
                    <div class="col-md-8 order-md-0 order-1 ">
                        <div class="food-court">
                            <h3 class="spl-sub-title">Information Bullatien</h3>
                            <h5 class="text-bold">Overview</h5>
                            <p>The Office of the Controller of Examinations (COE) plays a pivotal role in maintaining the academic integrity and smooth conduct of all examinations in our autonomous institution. The COE office functions with utmost confidentiality and efficiency, supported by state-of-the-art infrastructure such as a Confidential Room, Strong Room, Dummy Numbering Section, Valuation Hall, and Examination Control Centre. The office is equipped with advanced COE management software to streamline all examination-related activities.
                            </p>
                            <p>The COE Office is entrusted with planning and executing the entire examination process—right from preparing the academic schedule, conducting examinations, evaluation of answer scripts, declaration of results, to issuing grade sheets. End-semester examinations are conducted twice every academic year (in November/December and April/May), while Continuous Internal Assessments (CIA) are also organized periodically for all students.
                            </p>

                            <h3 class="spl-sub-title">OBJECTIVES</h3>
                            <ul>
                                <li>To ensure smooth and efficient conduct of all examinations.</li>
                                <li>To maintain strict confidentiality and integrity in all examination and evaluation processes.</li>
                                <li>To promote transparency in assessment through the use of modern technology.</li>
                                <li>To declare results promptly within the shortest possible time.</li>
                            </ul>

                            <h3 class="spl-sub-title">ROLES AND RESPONSIBILITIES OF THE COE OFFICE </h3>
                            <ul>
                                <li>Collection and maintenance of student biodata for examination purposes.</li>
                                <li>Mapping of electives and registration of students for each semester.</li>
                                <li>Preparation and scheduling of Continuous Internal Assessments (CIA) for all UG and PG programs.</li>
                                <li>Collection, printing, and secure distribution of question papers for CIA tests.</li>
                                <li>Preparation of exam timetables, hall allocation, and seating arrangements.</li>
                                <li>Coordination of practical examinations, including scheduling and appointment of external examiners.</li>
                                <li>Monitoring student attendance and maintaining records of debarred/withdrawn candidates.</li>
                                <li>Preparation of end-semester examination schedules and hall arrangements.</li>
                                <li>Appointment of invigilators, squad members, evaluators, and chief examiners.</li>
                                <li>Conducting centralized valuation and ensuring timely publication of results.</li>
                                <li>Organizing malpractice committee meetings and implementing necessary actions.</li>
                                <li>Facilitating revaluation, photocopy of answer scripts, and publishing of revaluation results.</li>
                                <li>Conducting supplementary/special examinations for eligible students.</li>
                                <li>Printing and issuing official documents such as:
                                    <ul>
                                        <li>Grade Sheets</li>
                                        <li>Consolidated Grade Statements</li>
                                        <li>Duplicate Certificates</li>
                                        <li>Transcripts</li>
                                        <li>Medium of Instruction Certificates</li>
                                        <li>CGPA-to-Percentage Conversion Certificates</li>
                                        <li>WES Verification Reports</li>
                                    </ul>
                                </li>
                                <li>Organizing the Graduation Day ceremony and coordinating the issue of degree certificates.</li>
                                <li>Supporting student background verification requests from companies and higher education institutions.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-md-4  order-md-1 order-0 mb-md-0 mb-3">
                        @include('frontend.coe-details')

                    </div> 
                </div>
            </div>
        </div>


    </div>

 @endsection

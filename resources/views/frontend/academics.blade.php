 @extends('frontend.app')
 @section('content')

    <div class="pages-banner-area">

        <div class="container-wrapper">

            <div class="row">

                <div class="col-lg-7">

                    <div class="pages-title">

                        <h2>Academic Programs</h2>

                        <ul class="list-unstyled ps-0 mb-0">
                            <li class="d-inline-block">
                                <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                    Home
                                </a>
                            </li>

                            <li class="d-inline-block">
                                Academic Programs
                            </li>
                        </ul>
                    </div>

                </div>

                <div class="col-lg-5">

                    <div class="pages-image">

                        <img src="{{ asset('assets/img/pages/pages-1.jpg')}}" alt="pages-image">

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- End Pages Banner Area -->



    <!-- Start Pages Banner Area -->

    <div class="pt-60 pb-60">

        <div class="container-wrapper">

            <div class="department">
                <div class="clearfix">
                    <div class="row">
                        <div class="col-md-8 col-12 order-md-0 order-1 ">
                            <div class="department-features">
                                <div id="overview" class="content-section w-100">
                                    <div class="">
                                        <h4 class="spl-sub-title mt-3">UG Fees Structure / Undergraduate / B.E / B.Tech</h4>
                                        <div class="groups">
                                            <div class="fees_structure">
                                                <table class="mt-4">
                                                    <thead>
                                                        <tr>
                                                            <th>S. No.</th>
                                                            <th>Code</th>
                                                            <th>Programme</th>
                                                            <th>Branch</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>CE</td>
                                                            <td>B.E.</td>
                                                            <td>Civil Engineering</td>
                                                        </tr>
                                                        <tr>
                                                            <td>2</td>
                                                            <td>CS</td>
                                                            <td>B.E.</td>
                                                            <td>Computer Science and Engineering</td>
                                                        </tr>
                                                        <tr>
                                                            <td>3</td>
                                                            <td>EC</td>
                                                            <td>B.E.</td>
                                                            <td>Electronics and Communication Engineering</td>
                                                        </tr>
                                                        <tr>
                                                            <td>4</td>
                                                            <td>EE</td>
                                                            <td>B.E.</td>
                                                            <td>Electrical and Electronics Engineering</td>
                                                        </tr>
                                                        <tr>
                                                            <td>5</td>
                                                            <td>ME</td>
                                                            <td>B.E.</td>
                                                            <td>Mechanical Engineering</td>
                                                        </tr>
                                                        <tr>
                                                            <td>6</td>
                                                            <td>IT</td>
                                                            <td>B.Tech</td>
                                                            <td>Information Technology</td>
                                                        </tr>
                                                        <tr>
                                                            <td>7</td>
                                                            <td>AI</td>
                                                            <td>B.Tech</td>
                                                            <td>Artificial Intelligence and Data Science</td>
                                                        </tr>
                                                        <tr>
                                                            <td>8</td>
                                                            <td>AM</td>
                                                            <td>B.E.</td>
                                                            <td>Artificial Intelligence and Machine Learning</td>
                                                        </tr>
                                                        <tr>
                                                            <td>9</td>
                                                            <td>SC</td>
                                                            <td>B.E.</td>
                                                            <td>Computer Science and Engineering (Cyber Security)</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <h4 class="spl-sub-title mt-3">Postgraduate / ME / M.Tech </h4>
                                        <div class="groups">
                                            <div class="fees_structure">
                                                <table class="mt-4">
                                                    <thead>
                                                        <tr>
                                                            <th>S. No.</th>
                                                            <th>Code</th>
                                                            <th>Programme</th>
                                                            <th>Branch</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>2</td>
                                                            <td>CS</td>
                                                            <td>M.E.</td>
                                                            <td>Computer Science and Engineering</td>
                                                        </tr>
                                                        <tr>
                                                            <td>3</td>
                                                            <td>VD</td>
                                                            <td>M.E.</td>
                                                            <td>VLSI Design</td>
                                                        </tr>
                                                    </tbody>
                                                </table>


                                            </div>
                                        </div>
                                    </div>

                                </div>



                                <div id="vision" class="content-section">

                                    <h3 class="dept-title">Academic Council</h3>

                                    <div class="about-content main m-0 mt-4">
                                        <div class="title">
                                            <h4 class="sub-title"><span><i class="ri-graduation-cap-line fs-5 me-2"></i></span>About</h4>
                                            <p class="text-justify">The name of this organization shall be the "Academic Council" of Sree Sakthi Engineering College. The purpose of the Academic Council is to provide academic leadership and oversight, set academic policies, and ensure the highest standards of education within SSEC.</p>
                                        </div>
                                    </div>
                                    <h4 class="spl-sub-title mt-3">Responsibilities</h4>
                                    <p class="text-justify">To scrutinize and approve the proposals with or without modification of the Board of Studies with regard to courses of study, academic regulations, curricula, syllabi and modifications thereof, instructional and evaluation arrangements, methods, procedures relevant thereto, etc., provided that where the Academic Council differs on any proposal, it shall have the right to return the matter for reconsideration to the Board of Studies concerned or reject it, after giving reasons to do so.</p>
                                    <ul class="mission-list">
                                        <li>To make regulations regarding the admission of students to different programmes of study in the Autonomous College, keeping in view the policy of the Government.</li>
                                        <li>To make regulations for sports, extra-curricular activities, and proper maintenance and functioning of the playgrounds and hostels.</li>
                                        <li>To recommend to the Governing Body proposals for the institution of new programmes of study.</li>
                                        <li>To recommend to the Governing Body institution of scholarships, studentships, fellowships, prizes, and medals, and to frame regulations for the award of the same.</li>
                                        <li>To advise the Governing Body on suggestions(s) pertaining to academic affairs.</li>
                                        <li>To perform such other functions as may be assigned by the Governing Body.</li>
                                    </ul>
                                    <div class="mt-4">
                                        <h4 class="spl-sub-title mt-3">Members</h4>
                                        <div class="groups">
                                            <table class="mt-4">
                                                <thead>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Name of the Members & Address</th>
                                                        <th>Representation</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>Dr. A. CHITRA, Professor &amp; Head of the Dept.<br> Department of Computer Application, PSG College of Technology</td>
                                                        <td>University Nominee</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2</td>
                                                        <td>Dr. V. NAGARAJAN, Professor<br> Department of Civil Engineering, Coimbatore Institute of Technology</td>
                                                        <td>University Nominee</td>
                                                    </tr>
                                                    <tr>
                                                        <td>3</td>
                                                        <td>Dr. V. M. SIVAKUMAR, Associate Professor<br> Department of Chemical Engineering, Coimbatore Institute of Technology</td>
                                                        <td>University Nominee</td>
                                                    </tr>
                                                    <tr>
                                                        <td>4</td>
                                                        <td>Dr. Thirumoorthy, Professor<br> Department of Management Studies, Periyar University</td>
                                                        <td>Academician / Expert</td>
                                                    </tr>
                                                    <tr>
                                                        <td>5</td>
                                                        <td>Mr. P. SHANMUGAM, Senior Manager<br> Cognizant Technology Solutions Corp</td>
                                                        <td>Academician / Expert</td>
                                                    </tr>
                                                    <tr>
                                                        <td>6</td>
                                                        <td>Mr. SUNDARAVADIVELU N<br> Advocate &amp; Former Special Public Prosecutor - CBI</td>
                                                        <td>Academician / Expert</td>
                                                    </tr>
                                                    <tr>
                                                        <td>7</td>
                                                        <td>Dr. JAYAPRAKASH G, Principal</td>
                                                        <td>Academic Council Member</td>
                                                    </tr>
                                                    <tr>
                                                        <td>8</td>
                                                        <td>Dr. KARTHIKEYAN M, Head of the Department / ECE</td>
                                                        <td>Academic Council Member</td>
                                                    </tr>
                                                    <tr>
                                                        <td>9</td>
                                                        <td>Dr. NANDHAKUMAR E, Head of the Department / EEE</td>
                                                        <td>Academic Council Member</td>
                                                    </tr>
                                                    <tr>
                                                        <td>10</td>
                                                        <td>Dr. GOKULDEV S, Dean / CSE</td>
                                                        <td>Academic Council Member</td>
                                                    </tr>
                                                    <tr>
                                                        <td>11</td>
                                                        <td>Dr. VIJAYASHANTHY S, Head of the Department / Civil</td>
                                                        <td>Academic Council Member</td>
                                                    </tr>
                                                    <tr>
                                                        <td>12</td>
                                                        <td>Dr. VIJAYAKUMAR M, Head of the Department / Mechanical</td>
                                                        <td>Academic Council Member</td>
                                                    </tr>
                                                    <tr>
                                                        <td>13</td>
                                                        <td>Dr. GIBIN S R, Head of the Department / S &amp; H</td>
                                                        <td>Academic Council Member</td>
                                                    </tr>
                                                    <tr>
                                                        <td>14</td>
                                                        <td>Dr. MANIRAJ M, Controller of Examinations</td>
                                                        <td>Academic Council Member</td>
                                                    </tr>
                                                    <tr>
                                                        <td>15</td>
                                                        <td>Dr. POORNIMA S, Member Secretary</td>
                                                        <td>Academic Council Member</td>
                                                    </tr>
                                                    <tr>
                                                        <td>16</td>
                                                        <td>Ms. ROSHINI I, Assistant Professor / CSE</td>
                                                        <td>Academic Council Member</td>
                                                    </tr>
                                                    <tr>
                                                        <td>17</td>
                                                        <td>Mrs. PAVITHRA, Assistant Professor / DCT</td>
                                                        <td>Academic Council Member</td>
                                                    </tr>
                                                    <tr>
                                                        <td>18</td>
                                                        <td>Mr. MIDHUN R, Assistant Professor / Mechanical</td>
                                                        <td>Academic Council Member</td>
                                                    </tr>
                                                    <tr>
                                                        <td>19</td>
                                                        <td>Mr. SHIVASHANKAR R, Assistant Professor / Mechanical</td>
                                                        <td>Academic Council Member</td>
                                                    </tr>
                                                    <tr>
                                                        <td>20</td>
                                                        <td>Mrs. GAYATHREE K, ECR</td>
                                                        <td>Academic Council Member</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div id="program_educational" class="content-section">
                                    <h3 class="dept-title">PROGRAMME EDUCATIONAL OBJECTIVES</h3>
                                    <div class="paragraph mb-3 mt-4">
                                        <div class="important-content">
                                            <strong>PEO 1 :</strong>
                                            <p>To enable graduates to pursue higher education research.</p>
                                            <strong>PEO 2 :</strong>
                                            <p>Have a Successful career in industries associated with us.</p>
                                            <strong>PEO 3 :</strong>
                                            <p>To ensure that graduates will have the ability and attitude to adapt to emerging technological changes.</p>
                                        </div>
                                    </div>
                                </div>

                                <div id="program_outcomes" class="content-section active w-100">
                                    <div class="academic-calendar w-100">
                                        <div class="calendar-container  w-100">
                                            <h2 class="calendar-title">Academic Calendar</h2>

                                            <div class="academic-year">

                                                <div class="calendar-top">

                                                    <h3>2025 – 2026</h3>

                                                    <div class="text-end">

                                                        <a href="{{ asset('assets/documents/acedemic-calendar-2025-2026.pdf')}}" target="_blank" class="primary-btn">Brochure</a>

                                                    </div>

                                                </div>

                                                <ul>

                                                    <li><strong>July 7, 2025:</strong> New Academic Year Starts</li>

                                                    <li><strong>October 2, 2025:</strong> Gandhi Jayanti Holiday</li>

                                                    <li><strong>January 26, 2026:</strong> Republic Day Celebration</li>

                                                    <li><strong>May 10, 2026:</strong> End of Academic Year</li>

                                                </ul>

                                            </div>

                                        </div>

                                    </div>

                                </div>


                                <div id="bos" class="content-section w-100">

                                    <h3 class="dept-title">Board of Studies</h3>

                                    <div class="about-content main m-0 mt-4">
                                        <div class="title">
                                            <h4 class="sub-title"><span><i class="ri-graduation-cap-line fs-5 me-2"></i></span>About</h4>
                                            <p class="text-justify">The name of this organization shall be the "Board of Studies" of Sree Sakthi Engineering College.</p>
                                            <p class="text-justify">The purpose of the Board of Studies is to design, develop, and periodically revise the academic curriculum, recommend teaching methodologies, and ensure that the syllabi remain current, relevant, and aligned with the latest industry and academic trends.</p>
                                        </div>
                                    </div>
                                    <h4 class="spl-sub-title mt-3">Responsibilities</h4>
                                    <ul class="mission-list">
                                        <li>To frame, review, and update syllabi for various courses offered by the department in accordance with the objectives of the institution and industry requirements.</li>
                                        <li>To recommend panel of examiners for evaluation, question paper setting, and other academic assessments.</li>
                                        <li>To propose methodologies for innovative teaching, learning, and evaluation techniques.</li>
                                        <li>To recommend books, reference materials, journals, online resources, and other learning aids for each course.</li>
                                        <li>To advise on introduction of new courses, certificate programmes, electives, and specializations as per the emerging needs of industry and academia.</li>
                                        <li>To ensure that the curriculum promotes employability, entrepreneurship, research orientation, and holistic development of students.</li>
                                        <li>To suggest measures for bridging the gap between academics and industry, including industrial visits, internships, guest lectures, and collaborative projects.</li>
                                        <li>To recommend suitable value-added courses, skill-development training, and co-curricular activities to enhance student competency.</li>
                                        <li>To perform any other academic function assigned by the Academic Council.</li>
                                    </ul>
                                    <div class="mt-4">
                                        <h4 class="spl-sub-title mt-3">Members- ECE</h4>
                                        <div class="groups">
                                            <table class="mt-4">
                                                <thead>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Name of the Members & Address</th>
                                                        <th>Representation</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>Dr. M. KARTHIKEYAN <br> HoD - Sree Sakthi Engineering College</td>
                                                        <td>Chairperson</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2</td>
                                                        <td>Dr. R. VENKATESWARI <br> PSG College of Technology</td>
                                                        <td>University Nominee</td>
                                                    </tr>
                                                    <tr>
                                                        <td>3</td>
                                                        <td>Dr. S. PREETHI <br> Sathyabama Institute of Science and Technology</td>
                                                        <td>Academic Expert</td>
                                                    </tr>
                                                    <tr>
                                                        <td>4</td>
                                                        <td>Dr. D. DILEEPAN <br> Vel Tech Rangarajan Dr. Sagunthala R&amp;D Institute of Science and Technology</td>
                                                        <td>Academic Expert</td>
                                                    </tr>
                                                    <tr>
                                                        <td>5</td>
                                                        <td>Dr. T. GOWRISHANKAR <br> Bosch</td>
                                                        <td>Industry Expert</td>
                                                    </tr>
                                                    <tr>
                                                        <td>6</td>
                                                        <td>Mr. M. PANTHALA RAJAN <br> Salzar Electronics Limited (Plant - II)</td>
                                                        <td>Alumni</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <h4 class="spl-sub-title mt-3">MECHANICAL ENGINEERING</h4>
                                        <div class="groups">
                                            <table class="mt-4">
                                                <thead>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Name of the Members & Address</th>
                                                        <th>Representation</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>Mr. R. MIDHUN <br> HoD - Sree Sakthi Engineering College</td>
                                                        <td>Chairperson</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2</td>
                                                        <td>Dr. A. KAJAVALLI <br> Government College of Engineering, Bargur</td>
                                                        <td>University Nominee</td>
                                                    </tr>
                                                    <tr>
                                                        <td>3</td>
                                                        <td>Dr. T. RAMESH <br> National Institute of Technology, Tiruchirappalli</td>
                                                        <td>Academic Expert</td>
                                                    </tr>
                                                    <tr>
                                                        <td>4</td>
                                                        <td>Dr. S. RENOLD ELSEN <br> Vellore Institute of Technology</td>
                                                        <td>Academic Expert</td>
                                                    </tr>
                                                    <tr>
                                                        <td>5</td>
                                                        <td>Mr. S. SATHIYA NARAYANAN <br> Sree Sakthi Group of Companies</td>
                                                        <td>Industry Expert</td>
                                                    </tr>
                                                    <tr>
                                                        <td>6</td>
                                                        <td>Mr. E. GUNASEELAN (Alumni) <br> Salzar Electronics Limited (Unit II)</td>
                                                        <td>Alumni</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <h4 class="spl-sub-title mt-3">CIVIL</h4>
                                        <div class="groups">
                                            <table class="mt-4">
                                                <thead>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Name of the Members & Address</th>
                                                        <th>Representation</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>Dr. S. VIJAYASHANTHY <br> HoD - Sree Sakthi Engineering College</td>
                                                        <td>Chairperson</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2</td>
                                                        <td>Dr. M. MANIVANNAN <br> PSG College of Technology</td>
                                                        <td>University Nominee</td>
                                                    </tr>
                                                    <tr>
                                                        <td>3</td>
                                                        <td>Dr. S. T. RAMESH <br> National Institute of Technology, Tiruchirappalli</td>
                                                        <td>Academic Expert</td>
                                                    </tr>
                                                    <tr>
                                                        <td>4</td>
                                                        <td>Dr. THIRUGNANASAMBANDAM <br> Annamalai University</td>
                                                        <td>Academic Expert</td>
                                                    </tr>
                                                    <tr>
                                                        <td>5</td>
                                                        <td>Er. S. R. SATHISHKUMAR <br> S. R. Constructions</td>
                                                        <td>Industry Expert</td>
                                                    </tr>
                                                    <tr>
                                                        <td>6</td>
                                                        <td>Mr. R. KEVIN RUFUS <br> Stellar Information Technology</td>
                                                        <td>Alumni</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <h4 class="spl-sub-title mt-3">SCIENCE & HUMANITIES</h4>
                                        <div class="groups">
                                            <table class="mt-4">
                                                <thead>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Name of the Members & Address</th>
                                                        <th>Representation</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>Dr. S. VIJAYASHANTHY <br> HoD - Sree Sakthi Engineering College</td>
                                                        <td>Chairperson</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2</td>
                                                        <td>Dr. R. BALAJI <br> PSG College of Technology</td>
                                                        <td>University Nominee</td>
                                                    </tr>
                                                    <tr>
                                                        <td>3</td>
                                                        <td>Dr. A. MOHAN <br> Urumu Dhanalakshmi College</td>
                                                        <td>Academic Expert</td>
                                                    </tr>
                                                    <tr>
                                                        <td>4</td>
                                                        <td>Dr. ASHA SATHISH <br> Amrita Vishwa Vidyapeetham</td>
                                                        <td>Academic Expert</td>
                                                    </tr>
                                                    <tr>
                                                        <td>5</td>
                                                        <td>Ms. THARANI KUMAR <br> Tata Consultancy Services</td>
                                                        <td>Industry Expert</td>
                                                    </tr>
                                                    <tr>
                                                        <td>6</td>
                                                        <td>Ms. R. JAMUNA</td>
                                                        <td>Alumni</td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <h4 class="spl-sub-title mt-3">EEE</h4>
                                        <div class="groups">
                                            <table class="mt-4">
                                                <thead>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Name of the Members & Address</th>
                                                        <th>Representation</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>Dr. M. KARTHIKEYAN, HoD <br> Sree Sakthi Engineering College</td>
                                                        <td>Chairperson</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2</td>
                                                        <td>Dr. D. ANGELINE VIJULA <br> PSG College of Technology</td>
                                                        <td>University Nominee</td>
                                                    </tr>
                                                    <tr>
                                                        <td>3</td>
                                                        <td>Dr. P. CHANDRASEKAR <br> Vel Tech University</td>
                                                        <td>Academic Expert</td>
                                                    </tr>
                                                    <tr>
                                                        <td>4</td>
                                                        <td>Dr. A. RATHINAM <br> SRM University</td>
                                                        <td>Academic Expert</td>
                                                    </tr>
                                                    <tr>
                                                        <td>5</td>
                                                        <td>Dr. T. ANBALAGAN <br> Bosch</td>
                                                        <td>Industry Expert</td>
                                                    </tr>
                                                    <tr>
                                                        <td>6</td>
                                                        <td>Mr. S. GOKULNATH <br> Sree Sakthi Engineering Company</td>
                                                        <td>Alumni</td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <h4 class="spl-sub-title mt-3">CSE, IT, AIML, AIDS & CYBER SECURITY</h4>
                                        <div class="groups">
                                            <table class="mt-4">
                                                <thead>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Name of the Members & Address</th>
                                                        <th>Representation</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>Dr. S. GOKULDEV, Dean - CSE <br> Sree Sakthi Engineering College</td>
                                                        <td>Chairperson</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2</td>
                                                        <td>Dr. D. SUDHA DEVI <br> Coimbatore Institute of Technology</td>
                                                        <td>University Nominee</td>
                                                    </tr>
                                                    <tr>
                                                        <td>3</td>
                                                        <td>Dr. M. BASKAR <br> SRM Institute of Science and Technology</td>
                                                        <td>Academic Expert</td>
                                                    </tr>
                                                    <tr>
                                                        <td>4</td>
                                                        <td>Dr. S. INDRA PRIYADHARSHINI <br> Vellore Institute of Technology, Chennai</td>
                                                        <td>Academic Expert</td>
                                                    </tr>
                                                    <tr>
                                                        <td>5</td>
                                                        <td>Mr. SHRIRAM KRIS VASUDEVAN <br> Intel Solutions and Services India Private Limited</td>
                                                        <td>Industry Expert</td>
                                                    </tr>
                                                    <tr>
                                                        <td>6</td>
                                                        <td>Ms. K. NITHYADHARSHINI</td>
                                                        <td>Alumni</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div id="lab_equipments" class="content-section w-100 regulatuon">
                                    <div class="my-4 mb-5">
                                        <h3 class="dept-title">SSEC Regulation 2024</h3>
                                        <div class="groups">
                                            <div>
                                                <table class="mt-4">
                                                    <thead>
                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Post Graduate</th>
                                                            <th>View</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>CHOICE BASED CREDIT SYSTEM</td>
                                                            <td><a href="{{ asset('assets/img/pdf/SSEC-PG-Regulation-2024.pdf')}}" target="_blank" class="primary-btn">Brochure</a></td>
                                                        </tr>
                                                    </tbody>

                                                </table>

                                            </div>

                                        </div>


                                        <div class="groups mt-5">

                                            <div>

                                                <table class="mt-4">
                                                    <thead>
                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Under Graduate</th>
                                                            <th>View</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>CHOICE BASED CREDIT SYSTEM</td>
                                                            <td><a href="{{ asset('assets/img/pdf/SSEC-UG-Regulation-2024.pdf')}}" target="_blank" class="primary-btn">Brochure</a></td>
                                                        </tr>
                                                    </tbody>

                                                </table>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <div id="group" class="content-section">

                                    <h3 class="dept-title">Head of the Department</h3>


                                    <div class="faculty-profile">

                                        <div class="faculty-img">

                                            <img src="{{ asset('assets/img/new-images/empty-profile.webp')}}" />

                                        </div>

                                        <div class="faculty-profile-content">

                                            <h3 class="text-white">N. Mahalingam M.E, (Phd).,</h3 class="text-white">

                                            <span>Head of the Department </span><br>

                                            <h4 class="mt-4">10 Years of expierience</h4>

                                            <p><a href="mailto:mahalingamofficial@gmail.com">mahalingamofficial@gmail.com</a></p>

                                        </div>

                                    </div>


                                </div>

                                <div id="faculty_details" class="content-section w-100">

                                    <h3 class="dept-title">AI & DS Teaching Facultie's </h3>

                                    <div class="my-4 w-100">

                                        <div class="groups">

                                            <div>

                                                <table class="mt-4">

                                                    <thead>

                                                        <tr>

                                                            <th>S.No</th>

                                                            <th>Name</th>

                                                            <th>Designation</th>

                                                        </tr>

                                                    </thead>

                                                    <tbody>

                                                        <tr>

                                                            <td>1</td>

                                                            <td>Mr. G. Silambarasan</td>

                                                            <td>Professor & Head</td>

                                                        </tr>

                                                        <tr>

                                                            <td>2</td>

                                                            <td>Mrs. S. Narmadha</td>

                                                            <td>Associate Professor</td>

                                                        </tr>

                                                        <tr>

                                                            <td>3</td>

                                                            <td>Dr. M. Archana</td>

                                                            <td>Assistant Professor</td>

                                                        </tr>

                                                        <tr>

                                                            <td>4</td>

                                                            <td>Mrs. M. Nithya</td>

                                                            <td>Assistant Professor</td>

                                                        </tr>

                                                        <tr>

                                                            <td>5</td>

                                                            <td>Mrs. R. Suganya</td>

                                                            <td>Assistant Professor</td>

                                                        </tr>

                                                        <tr>

                                                            <td>6</td>

                                                            <td>Mr. Elayarasu</td>

                                                            <td>Assistant Professor</td>

                                                        </tr>

                                                        <tr>

                                                            <td>7</td>

                                                            <td>Mr. N. Gokulnath</td>

                                                            <td>Assistant Professor</td>

                                                        </tr>

                                                        <tr>

                                                            <td>8</td>

                                                            <td>Mr. M. Vigneshwaran</td>

                                                            <td>Assistant Professor</td>

                                                        </tr>

                                                        <tr>

                                                            <td>9</td>

                                                            <td>Mr. P. Ranganathan</td>

                                                            <td>Assistant Professor</td>

                                                        </tr>

                                                        <tr>

                                                            <td>10</td>

                                                            <td>Ms. S. P. PoojaShanmathi</td>

                                                            <td>Assistant Professor</td>

                                                        </tr>

                                                        <tr>

                                                            <td>11</td>

                                                            <td>Ms. N. Yasmin</td>

                                                            <td>Assistant Professor</td>

                                                        </tr>

                                                        <tr>

                                                            <td>12</td>

                                                            <td>Mr. M. Rajkumar</td>

                                                            <td>Assistant Professor</td>

                                                        </tr>

                                                    </tbody>

                                                </table>
                                            </div>
                                        </div>

                                    </div>

                                </div>

                                <div id="chairman" class="content-section w-100">

                                    <h3 class="dept-title">Laboratory Details</h3>

                                    <div class="row mt-4">

                                        <div class="col-sm-6 col-12 mb-4">

                                            <div class="lap-facilities">

                                                <div>

                                                    <img src="{{ asset('assets/img/new-images/creative.webp')}}" />

                                                </div>

                                                <div class="content">

                                                    <h4><a href="javascript:void(0)">Computer Aided Building Drawing Lab </a></h4>

                                                    <p>Industry-ready training programs to boost technical and soft skills.</p>

                                                    <div class="text-end">

                                                        <a class="details" href="javascript:void(0)">View details --- </a>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-sm-6 col-12 mb-4">

                                            <div class="lap-facilities">

                                                <div>

                                                    <img src="{{ asset('assets/img/new-images/creative.webp')}}" />

                                                </div>

                                                <div class="content">

                                                    <h4><a href="javascript:void(0)">Computer Aided Building Drawing Lab</a></h4>

                                                    <p>Industry-ready training programs to boost technical and soft skills.</p>

                                                    <div class="text-end">

                                                        <a class="details" href="javascript:void(0)">View details --- </a>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-sm-6 col-12 mb-4">

                                            <div class="lap-facilities">

                                                <div>

                                                    <img src="{{ asset('assets/img/new-images/creative.webp')}}" />

                                                </div>

                                                <div class="content">

                                                    <h4><a href="javascript:void(0)">Computer Aided Building Drawing Lab </a></h4>

                                                    <p>Industry-ready training programs to boost technical and soft skills.</p>

                                                    <div class="text-end">

                                                        <a class="details" href="javascript:void(0)">View details --- </a>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-sm-6 col-12 mb-4">

                                            <div class="lap-facilities">

                                                <div>

                                                    <img src="{{ asset('assets/img/new-images/creative.webp')}}" />

                                                </div>

                                                <div class="content">

                                                    <h4><a href="javascript:void(0)">Computer Aided Building Drawing Lab</a></h4>

                                                    <p>Industry-ready training programs to boost technical and soft skills.</p>

                                                    <div class="text-end">

                                                        <a class="details" href="javascript:void(0)">View details --- </a>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <div id="board" class="content-section">

                                    <h3 class="dept-title mt-5">Advance Labs</h3>

                                    <div class="paragraph">

                                        <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Omnis a, cum voluptatum magni modi officia accusantium delectus ab maiores amet architecto natus doloribus libero deleniti vel distinctio earum provident corporis?</p>

                                    </div>

                                    <div class="row mt-4">

                                        <div class="col-sm-6 col-12 mb-4">

                                            <div class="lap-facilities">

                                                <div>

                                                    <img src="{{ asset('assets/img/new-images/creative.webp')}}" />

                                                </div>

                                                <div class="content">

                                                    <h4><a href="javascript:void(0)">Computer Aided Building Drawing Lab </a></h4>

                                                    <p>Industry-ready training programs to boost technical and soft skills.</p>

                                                    <div class="text-end">

                                                        <a class="details" href="javascript:void(0)">View details --- </a>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-sm-6 col-12 mb-4">

                                            <div class="lap-facilities">

                                                <div>

                                                    <img src="{{ asset('assets/img/new-images/creative.webp')}}" />

                                                </div>

                                                <div class="content">

                                                    <h4><a href="javascript:void(0)">Computer Aided Building Drawing Lab</a></h4>

                                                    <p>Industry-ready training programs to boost technical and soft skills.</p>

                                                    <div class="text-end">

                                                        <a class="details" href="javascript:void(0)">View details --- </a>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-sm-6 col-12 mb-4">

                                            <div class="lap-facilities">

                                                <div>

                                                    <img src="{{ asset('assets/img/new-images/creative.webp')}}" />

                                                </div>

                                                <div class="content">

                                                    <h4><a href="javascript:void(0)">Computer Aided Building Drawing Lab </a></h4>

                                                    <p>Industry-ready training programs to boost technical and soft skills.</p>

                                                    <div class="text-end">

                                                        <a class="details" href="javascript:void(0)">View details --- </a>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-sm-6 col-12 mb-4">

                                            <div class="lap-facilities">

                                                <div>

                                                    <img src="{{ asset('assets/img/new-images/creative.webp')}}" />

                                                </div>

                                                <div class="content">

                                                    <h4><a href="javascript:void(0)">Computer Aided Building Drawing Lab</a></h4>

                                                    <p>Industry-ready training programs to boost technical and soft skills.</p>

                                                    <div class="text-end">

                                                        <a class="details" href="javascript:void(0)">View details --- </a>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <div id="mandatory" class="content-section">

                                    <h3 class="dept-title">Mandatory Disclosure</h3>

                                    <div class="paragraph">

                                        <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Omnis a, cum voluptatum magni modi officia accusantium delectus ab maiores amet architecto natus doloribus libero deleniti vel distinctio earum provident corporis?</p>

                                    </div>

                                    <div class="my-4 placements">

                                        <div id="imageCarousel" class="carousel slide" data-bs-ride="carousel">

                                            <div class="carousel-inner">

                                                <div class="carousel-item active">

                                                    <img src="https://dgct.ac.in/placementstatus/2023/civil-2023.jpg" class="d-block w-100" alt="Image 1">

                                                </div>

                                                <div class="carousel-item">

                                                    <img src="https://dgct.ac.in/placement-review/civil2022.jpg" class="d-block w-100" alt="Image 2">

                                                </div>

                                            </div>

                                            <!-- Controls -->

                                            <button class="carousel-control-prev" type="button" data-bs-target="#imageCarousel" data-bs-slide="prev">

                                                <span class="carousel-control-prev-icon" aria-hidden="true"><i class="fa-solid fa-chevron-left"></i></span>

                                                <span class="visually-hidden">Previous</span>

                                            </button>

                                            <button class="carousel-control-next" type="button" data-bs-target="#imageCarousel" data-bs-slide="next">

                                                <span class="carousel-control-next-icon" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></span>

                                                <span class="visually-hidden">Next</span>

                                            </button>

                                        </div>

                                    </div>

                                </div>

                                <div id="achivements" class="content-section w-100 ">


                                    <div class="upcoming-area ptb-60 latest-news">

                                        <div class="">

                                            <div class="row align-items-center">

                                                <div class="upcoming-content">

                                                    <div class="title">

                                                        <h4 class="sub-title"><span><i class="ri-graduation-cap-line fs-5 me-2"></i></span>Sports & Activities</h4>

                                                        <h2 class="mb-3">Medal's & Achivements</h2>

                                                    </div>

                                                    <div class="row">

                                                        <div class="swiper testimonial-slider-4">

                                                            <div class="swiper-wrapper">

                                                                <div class="swiper-slide">

                                                                    <div class="image-gallery">

                                                                        <img src="{{ asset('assets/img/new-images/sports.webp')}}" />

                                                                    </div>

                                                                </div>

                                                                <div class="swiper-slide">

                                                                    <div class="image-gallery">

                                                                        <img src="{{ asset('assets/img/new-images/sports-2.webp')}}" />

                                                                    </div>

                                                                </div>

                                                                <div class="swiper-slide">

                                                                    <div class="image-gallery">

                                                                        <img src="{{ asset('assets/img/new-images/sports-3.webp')}}" />

                                                                    </div>

                                                                </div>

                                                                <div class="swiper-slide">

                                                                    <div class="image-gallery">

                                                                        <img src="{{ asset('assets/img/new-images/sports-4.webp')}}" />

                                                                    </div>

                                                                </div>

                                                                <div class="swiper-slide">

                                                                    <div class="image-gallery">

                                                                        <img src="{{ asset('assets/img/new-images/sports-2.webp')}}" />

                                                                    </div>

                                                                </div>

                                                                <div class="swiper-slide">

                                                                    <div class="image-gallery">

                                                                        <img src="{{ asset('assets/img/new-images/sports-3.webp')}}" />

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div> 
                        <div class="col-md-4 col-12 order-md-1 order-0 mb-md-0 mb-3">
                            <div class="list-sec">
                                <h4 class="text-center">Academic Programs</h4>
                                <ul id="menu-list">
                                    <li><a onclick="showSection('overview')">Program Offered</a></li>
                                    <li><a onclick="showSection('vision')">Academic Council</a></li>
                                    <li><a onclick="showSection('bos')">Board of Studies</a></li>
                                    <li class="active"><a onclick="showSection('program_outcomes')">Academic Calendar</a></li>
                                    <li><a onclick="showSection('lab_equipments')">Regulation</a></li>
                                    <li><a href="{{ route('curriculm-syllabus') }}" >Curriculum and Syllabus</a></li>
                                </ul>
                            </div>
                        </div>  
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const tableContainer = document.querySelector(".groups div:first-child");
            
            tableContainer.addEventListener("wheel", function(e) {
                const atTop = tableContainer.scrollTop === 0;
                const atBottom = tableContainer.scrollHeight - tableContainer.scrollTop === tableContainer.clientHeight;
                
                if ((atTop && e.deltaY < 0) || (atBottom && e.deltaY > 0)) {
                    // Allow page scroll
                    e.preventDefault();
                    window.scrollBy({
                        top: e.deltaY,
                        behavior: "auto"
                    });
                }
            }, {
                passive: false
            });
        });
        </script>

@endsection
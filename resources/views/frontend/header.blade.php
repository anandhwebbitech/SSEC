 <!-- Start Top Header Area -->

 <div class="top-header-area">
     <div class="container-wrapper">
         <div class="row align-items-center">
             <div class="col-lg-3 col-md-12">
                 <div class="top-header-list">
                     <ul class="list-unstyled ps-0 mb-0">
                         <li class="d-inline-block">
                             <a class="text-decoration-none d-flex align-items-center" href="tel:9244504444">
                                 <i class="flaticon-call"></i>
                                 +9244504444
                             </a>
                         </li>
                         <li class="d-inline-block header-top-link d-flex">
                             <a class="text-decoration-none d-flex align-items-center" href="https://templates.hibotheme.com/cdn-cgi/l/email-protection#b5ddd0d9d9dad4d1d8d4f5d2d8d4dcd99bd6dad8">
                                 <i class="ri-graduation-cap-line fs-5"></i>
                                 <span><a  href="{{ route('campus-virtual-tour') }}" >Campus Life</a></span>
                             </a>
                         </li>
                     </ul>
                 </div>
             </div>

             <div class="col-lg-9 col-md-12">
                 <div class="top-marquee">
                     <div class="marquee-parent me-5">
                         <!-- Top Header Marquee Section -->
                         <div style=" color: white;  font-size: 15px;">
                             <marquee behavior="scroll" direction="left" scrollamount="5" onmouseover="this.stop();" onmouseout="this.start();">

                                 SREE SAKTHI ENGINEERING COLLEGE -

                                 <a href="{{ route('naac') }}" >NAAC</a> |

                                 <a  href="{{ route('nirf') }}" >NIRF</a> |

                                 <a href="{{ route('nba') }}">NBA</a> |

                                 <a href="{{ route('clubs-cells') }}">CLUBS AND CELLS </a> |

                                 <a href="{{ route('online-payment') }}">ONLINE FEE </a> |

                                 <a href="{{ route('exam-shedule') }}">Exam Schedule</a>

                             </marquee>

                         </div>

                     </div>



                     <div class="top-header-social-list text-end">
                         <ul class="list-unstyled ps-0 mb-0">
                             <li class="d-inline-block">
                                 <ul class="list-unstyled ps-0 mb-0 pages-link">
                                     <li class="d-inline-block">
                                         <a class="text-decoration-none" href="javascript:void(0)">Careers</a>
                                     </li>

                                     <li class="d-inline-block">
                                         <a class="text-decoration-none" href="index.php#social_presence">Community</a>
                                     </li>
                                 </ul>
                             </li>

                             <li class="d-inline-block">
                                 <ul class="list-unstyled ps-0 mb-0 social-link">
                                     <li class="d-inline-block">
                                         <a class="text-decoration-none" href="https://www.facebook.com/" target="_blank">

                                             <i class="flaticon-facebook-app-symbol"></i>

                                         </a>

                                     </li>

                                     <li class="d-inline-block">

                                         <a class="text-decoration-none" href="https://www.pinterest.com/" target="_blank">

                                             <i class="flaticon-pinterest"></i>

                                         </a>

                                     </li>

                                     <li class="d-inline-block">

                                         <a class="text-decoration-none" href="https://www.instagram.com/" target="_blank">

                                             <i class="flaticon-instagram"></i>

                                         </a>

                                     </li>

                                     <li class="d-inline-block">

                                         <a class="text-decoration-none" href="https://twitter.com/" target="_blank">

                                             <i class="flaticon-twitter"></i>

                                         </a>

                                     </li>

                                 </ul>

                             </li>

                         </ul>

                     </div>

                 </div>

             </div>
         </div>
     </div>
 </div>

 <!-- End Top Header Area -->



 <!-- Start Navbar Area -->

 <nav class="navbar navbar-expand-lg pb-0" id="navbar">

     <div class="header-top-end">

         <div class="container-wrapper">

             <div class="headtop">
                 <div class="logo-top-content">

                     <div class="top-log0-left">

                         <a class="navbar-brand" href="{{ route('sakthiindex') }}">
                             <div class="main-logo">
                                 <img class="black-logo" src="{{ asset('assets/img/new-images/logo-full.webp')}}" alt="black-logo">
                             </div>
                             <div class="logo-content">
                                 <h2 class="fw-2">SREE SAKTHI </h2>
                                 <p class="mb-0"><span>ENGINEERING COLLEGE</span></p>
                                 <p class="autonomous ">An Autonomous Institution</p>
                             </div>
                         </a>
                         <div class="logo-sub-content">
                             <p>Approved by AICTE, New Delhi,Affiliated to Anna University, Chennai,An NAAC Accredited Institution</p>
                         </div>
                     </div>

                     <div class="top-logo-content text-end">
                         <ul>
                             <li class="brand-logo"><img src="{{ asset('assets/img/new-images/1st.webp')}}" /></li>
                             <li class="brand-logo"><img src="{{ asset('assets/img/new-images/37.webp')}}" /></li>
                             <li><a class="primary-btn me-2" href="{{ asset('assets/img/pdf/admission-brochure-new-2025.pdf')}}" Download>Brochure</a></li>
                             <!--<li><a class="primary-btn">Apply Now</a></li>-->
                             <li>
                                <a href="{{ route('apply') }}" class="primary-btn " id="openApplyForm">
                                Apply Now
                                </a>
                                </li>
                         </ul>
                     </div>
                 </div>

                 <div class="hamburger-icon">
                     <a class="navbar-toggler text-decoration-none" data-bs-toggle="offcanvas" href="#navbarOffcanvas" role="button" aria-controls="navbarOffcanvas">
                         <span class="burger-menu">
                             <span class="top-bar"></span>
                             <span class="middle-bar"></span>
                             <span class="bottom-bar"></span>
                         </span>
                     </a>
                 </div>
             </div>
         </div>

         <div class="header-main-menu w-100 mt-2 pb-2">
             <div class="container-wrapper">
                 <div class="collapse navbar-collapse mt-3 pb-1">
                     <ul class="navbar-nav m-auto">
                         <li class="nav-item">
                             <a href="{{ route('index') }}" class="nav-link active">

                                 Home

                             </a>

                         </li>

                         <li class="nav-item">

                             <a href="{{ route('about') }}" class="nav-link">

                                 About Us

                             </a>

                         </li>

                         <li class="nav-item">

                             <a href="javascript:void(0)" class="dropdown-toggle nav-link">

                                 Departments

                             </a>

                             <ul class="dropdown-menu">
                                 <li class="nav-item">

                                     <a href="{{ route('electronic-communication') }}" class="nav-link">

                                         Electronics & Communication (ECE)

                                     </a>

                                 </li>
                                 <li class="nav-item">

                                     <a href="{{ route('electrical-electronics') }}" class="nav-link">

                                         Electrical & Electronics (EEE)

                                     </a>

                                 </li>

                                 <li class="nav-item">

                                     <a href="{{ route('mechanical-department') }}" class="nav-link">

                                         Mechanical Engineering (ME)

                                     </a>

                                 </li>
                                 <li class="nav-item">

                                     <a href="{{ route('civil-engineering') }}"class="nav-link">
                                         Civil Engineering (CE)
                                     </a>

                                 </li>
                                 <li class="nav-item">

                                     <a href="{{ route('computer-science') }}"  class="nav-link">

                                         Computer Science Engineering (CSE)

                                     </a>

                                 </li>
                                 <li class="nav-item">

                                     <a  href="{{ route('ai_ds') }}" class="nav-link">
                                         Artificial Intelligence & Data Science (AI & DS)
                                     </a>

                                 </li>

                                 <li class="nav-item">

                                     <a href="{{ route('information-technology') }}" class="nav-link">

                                         Information Technology (IT)

                                     </a>

                                 </li>


                                 <li class="nav-item">
                                     <a href="{{ route('aiml') }}"  class="nav-link">
                                         Artificial Intelligence & Machine Learning (AI & ML)
                                     </a>
                                 </li>


                                 <li class="nav-item">

                                     <a href="{{ route('cyber-security') }}"  class="nav-link">

                                         Cyber Security

                                     </a>

                                 </li>

                                 <li class="nav-item">
                                     <a href="{{ route('s_and_h') }}"  class="nav-link">
                                         S & H
                                     </a>
                                 </li>

                                 <li class="nav-item">
                                     <a href="{{ route('diploma_courses') }}"  class="nav-link">
                                         Diploma Courses
                                     </a>
                                 </li>
                             </ul>
                         </li>

                         <li class="nav-item">
                             <a  href="{{ route('academics') }}" class="nav-link">
                                 Academics
                             </a>
                         </li>

                         <li class="nav-item">

                             <a  href="{{ route('placement') }}" class="nav-link">Placements</span>

                             </a>

                         </li>

                         <li class="nav-item">
                             <a href="javascript:void(0)" class="dropdown-toggle nav-link">
                                 Accreditation
                             </a>
                             <ul class="dropdown-menu">
                                 <li class="nav-item"><a href="{{ route('iqac-accredi') }}" class="nav-link">IQAC</a></li>
                                 <!-- <li class="nav-item"><a href="iqac-main.php" class="nav-link">Overview</a></li>
                                 <li class="nav-item"><a href="iqac-constitution.php" class="nav-link">Constitution</a></li>
                                 <li class="nav-item"><a href="javascript:void(0)" class="nav-link">MOM</a></li> -->
                                 <li class="nav-item"><a href="{{ route('nba') }}" class="nav-link">NBA</a></li>
                                 <li class="nav-item"><a href="{{ route('naac') }}" class="nav-link"> NAAC</a> </li>
                                 <li class="nav-item"><a href="{{ route('nirf') }}"class="nav-link">NIRF</a></li>
                                 <li class="nav-item"><a href="{{ route('aicte') }}"  class="nav-link">AICTE Approval Copy</a></li>
                                 <li class="nav-item"><a  href="javascript:void(0)" class="nav-link">Best Practices</a></li>
                             </ul>
                         </li>

                         <li class="nav-item">
                             <a  href="{{ route( 'research') }}" class="nav-link">Research & Innovation</span>
                             </a>
                         </li>

                         <li class="nav-item contact-us">
                             <a href="javascript:void(0)" class="dropdown-toggle nav-link">
                                 COE
                             </a>
                             <ul class="dropdown-menu">
                                 <li class="nav-item">
                                     <a href="{{ route('coe-profile') }}"  class="nav-link">COE Profile</a>
                                 </li>
                                 <li class="nav-item">
                                     <a href="{{ route('information-bullatien') }}"  class="nav-link">Information Bullatien</a>
                                 </li>
                                 <li class="nav-item">
                                     <a href="{{ route('core-team') }}"  class="nav-link">Our Core Team</a>
                                 </li>
                                 <li class="nav-item"><a href="#"  class="nav-link">Regulation<i class="fa-solid fa-chevron-right" style="margin-left:6px; font-size:12px;"></i> </a>
                                     <ul class="submenu">
                                         <li><a href="{{ asset('assets/documents/regulation/ssec-pg-regulation-2024.pdf')}}" target="_blank" class="nav-link">SSEC 2024</a></li>
                                         <li><a href="{{ asset('assets/documents/regulation/au-ug-2021.pdf')}}" target="_blank" class="nav-link">AU 2021</a></li>
                                     </ul>
                                 </li>
                                 <li class="nav-item"><a href="#"  class="nav-link">Curriculam & Syllabus<i class="fa-solid fa-chevron-right" style="margin-left:6px; font-size:12px;"></i> </a>
                                     <ul class="submenu">
                                         <li><a href="curriculm-syllabus.php" class="nav-link">SSEC 2024 – Department Wise</a></li>
                                         <li><a href="curriculm-syllabus.php" class="nav-link">AU 2021 – Departmentwise</a></li>
                                     </ul>
                                 </li>
                                 <li class="nav-item">
                                     <a href="{{ route('exam-shedule') }}"  class="nav-link">Exam Schedules (Year Wise)</a>
                                 </li>
                                 <li class="nav-item">
                                     <a href="#" class="nav-link">Result</a>
                                 </li>
                             </ul>
                         </li>

                         <!-- <li class="nav-item">

                             <a href="javascript:void(0)" class="dropdown-toggle nav-link">

                                 Campus Life

                             </a>

                             <ul class="dropdown-menu">

                                 <li class="nav-item ">

                                     <a href="programs.html" class="nav-link">

                                         Clubs & Events

                                     </a>

                                 </li>

                                 <li class="nav-item ">

                                     <a href="program-details.html" class="nav-link">

                                         Cultural Fest

                                     </a>

                                 </li>

                                 <li class="nav-item ">

                                     <a href="events.html" class="nav-link">

                                         Sports

                                     </a>

                                 </li>

                                 <li class="nav-item ">

                                     <a href="event-details.html" class="nav-link">

                                         NCC / NSS

                                     </a>

                                 </li>

                             </ul>

                         </li> -->

                         <li class="nav-item">
                             <a href="javascript:void(0)" class="dropdown-toggle nav-link">
                                 Admissions
                             </a>
                             <ul class="dropdown-menu">
                                 <li class="nav-item ">
                                     <a href="{{ route('courses-intake') }}" class="nav-link">
                                         Courses Intake
                                     </a>
                                 </li>
                                 <li class="nav-item ">
                                     <a href="{{ route('eligiblity') }}" class="nav-link">
                                         Admission Norms
                                     </a>
                                 </li>

                                 <li class="nav-item ">
                                     <a href="{{ route('fee') }}" class="nav-link">
                                         Tution Fees
                                     </a>
                                 </li>

                                 <li class="nav-item ">
                                     <a href="{{ route('scholarship') }}" class="nav-link">
                                         Scholarship
                                     </a>
                                 </li>

                                 <li class="nav-item ">
                                     <a href="{{ route('cutoff') }}" class="nav-link">
                                         Cut off
                                     </a>
                                 </li>

                                 <li class="nav-item ">
                                     <a href="{{ route('how_to_apply') }}" class="nav-link">
                                         How to Apply
                                     </a>
                                 </li>

                             </ul>
                         </li>

                         <li class="nav-item campus_life">
                             <a href="javascript:void(0)" class="dropdown-toggle nav-link">
                                 Campus Life
                             </a>

                             <ul class="dropdown-menu">
                                 <li class="nav-item">
                                     <a href="{{ route('campus-virtual-tour') }}"  class="nav-link">Campus Virtual Tour</a>
                                 </li>

                                 <!-- <li class="nav-item">
                                     <a href="#" class="nav-link">Infrastructure</a>
                                 </li> -->

                                 <li class="nav-item">
                                     <a href="{{ route('library') }}"  class="nav-link">Library</a>
                                 </li>

                                 <li class="nav-item">
                                     <a href="{{ route('food-court') }}" class="nav-link">Food Court</a>
                                 </li>

                                 <li class="nav-item">
                                     <a  href="{{ route('hostel') }}"  class="nav-link">Hostel</a>
                                 </li>

                                 <li class="nav-item">
                                     <a href="{{ route('transport') }}"  class="nav-link">Transport</a>
                                 </li>
                                 <li class="nav-item">
                                     <a  href="{{ route('clubs-cells') }}" class="nav-link">Clubs & Cells</a>
                                 </li>
                                 <li class="nav-item">
                                     <a  href="{{ route('fitness-centre') }}"  class="nav-link">Fitness Center</a>
                                 </li>

                                 <li class="nav-item">
                                     <a  href="{{ route('campus-sports') }}"  class="nav-link">Sports</a>
                                 </li>
                                 <li class="nav-item">
                                     <a href="{{ route('atm') }}"  class="nav-link">ATM</a>
                                 </li>
                             </ul>


                         </li>

                         <!-- <li class="nav-item">

                             <a href="contact.html" class="nav-link">Research & Innovation </span>
                             </a>

                         </li> -->

                         <li class="nav-item contact-us">
                             <a href="javascript:void(0)" class="dropdown-toggle nav-link">
                                 Contact Us
                             </a>
                             <ul class="dropdown-menu">
                                 <li class="nav-item">
                                     <a href="{{ route('contact-us') }}"  class="nav-link">Reach Us</a>
                                 </li>
                                 <li class="nav-item">
                                     <a href="{{ route('students-grievance') }}" class="nav-link">Students Grievance Form </a>
                                     <!-- <ul class="submenu">
                                         <li><a href="javascript:void(0)">Complaint Cum Redressal Committee</a></li>
                                         <li><a href="javascript:void(0)">Students Grievance Form</a></li>
                                         <li><a href="javascript:void(0)">Faculty Grievance Form</a></li>
                                         <li><a href="javascript:void(0)">Parent’s Feedback Form</a></li>
                                         <li><a href="javascript:void(0)">Alumni Feedback</a></li>
                                         <li><a href="javascript:void(0)">Employer Feedback Form</a></li>
                                         <li><a href="javascript:void(0)">Students Academic Feedback Form</a></li>
                                         <li><a href="javascript:void(0)">SSEC Feedback</a></li>
                                     </ul> -->
                                 </li>
                                 <li class="nav-item">
                                     <a href="{{ route('faculty-grievance') }}" class="nav-link">Faculty Grievance Form</a>
                                 </li>
                                 <li class="nav-item">
                                     <a href="{{ route('parents-grievance') }}"  class="nav-link">Parent's Feedback Form</a>
                                 </li>
                                 <li class="nav-item">
                                     <a href="{{ route('alumni') }}" class="nav-link">Alumni Feedback</a>
                                 </li>
                                 <li class="nav-item">
                                     <a href="{{ route('employer-feedback') }}"  class="nav-link">Employer Feedback Form</a>
                                 </li>
                                 <li class="nav-item">
                                     <a href="{{ route('students-academic-feedback') }}"  class="nav-link">Students Academic Feedback Form</a>
                                 </li>
                                 <li class="nav-item">
                                     <a href="{{ route('aicte-feedback') }}"  class="nav-link">AICTE Feedback</a>
                                 </li>
                             </ul>
                         </li>
                     </ul>
                 </div>
             </div>
         </div>
     </div>
 </nav>

 <!-- End Navbar Area -->



 <!-- Start Search Modal -->

 <div class="modal fade searchModal" id="searchModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">

     <div class="modal-dialog">

         <div class="modal-content">

             <form class="position-relative">

                 <input type="text" class="input-search d-block w-100 bg-transparent" placeholder="Search here....">

                 <button type="submit" class="border-0 p-0">

                     <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">

                         <g clip-path="url(#clip0_12_4315)">

                             <path d="M11 2C15.968 2 20 6.032 20 11C20 15.968 15.968 20 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2ZM11 18C14.867 18 18 14.867 18 11C18 7.132 14.867 4 11 4C7.132 4 4 7.132 4 11C4 14.867 7.132 18 11 18ZM19.485 18.071L22.314 20.899L20.899 22.314L18.071 19.485L19.485 18.071Z" fill="white" />

                         </g>

                     </svg>

                 </button>

             </form>

             <button type="button" class="btn-close rounded-0 p-0 w-auto h-auto" data-bs-dismiss="modal" aria-label="Close">

                 <i class="ri-close-fill"></i>

             </button>

         </div>

     </div>

 </div>

 <!-- End Search Modal -->



 <!-- Start Responsive Navbar Area -->

 <div class="responsive-navbar offcanvas offcanvas-end border-0" data-bs-backdrop="static" tabindex="-1" id="navbarOffcanvas">

     <div class="offcanvas-header">

         <a href="{{ route('sakthiindex') }}" class="logo d-inline-block">

             <img src="{{ asset('assets/img/new-images/logo-full.webp')}}" style="width: 70px; border-radius: 50%;" alt="logo">

         </a>

         <button type="button" class="close-btn bg-transparent position-relative lh-1 p-0 border-0" data-bs-dismiss="offcanvas" aria-label="Close">

             <i class="ri-close-fill"></i>

         </button>

     </div>

     <div class="offcanvas-body">
         <ul class="responsive-menu">

             <li class="without-list">
                 <a href="{{ route('index') }}">Home</a>
             </li>

             <li class="without-list">
                 <a href="{{ route('about') }}">About Us</a>
             </li>

             <li class="responsive-menu-list">
                 <a href="javascript:void(0);">Departments</a>
                 <ul class="responsive-menu-items">
                     <li class="nav-item"><a href="{{ route('electronic-communication') }}" class="nav-link">Electronic Communication (ECE)</a></li>
                     <li class="nav-item"><a href="{{ route('electrical-electronics') }}" class="nav-link">Electrical and Electronics (EEE)</a></li>
                     <li class="nav-item"><a href="{{ route('mechanical-department') }}" class="nav-link">Mechanical Engineering (ME)</a></li>
                     <li class="nav-item"><a href="{{ route('civil-engineering') }}" class="nav-link">Civil Engineering (CE)</a></li>
                     <li class="nav-item"><a href="{{ route('computer-science') }}" class="nav-link">Computer Science Engineering (CSE)</a></li>
                     <li class="nav-item"><a href="{{ route('ai_ds') }}" class="nav-link">Artificial Intelligence and Data Science (AI & DS)</a></li>
                     <li class="nav-item"><a href="{{ route('information-technology') }}" class="nav-link">Information Technology (IT)</a></li>
                     <li class="nav-item"><a href="{{ route('aiml') }}" class="nav-link">Artificial Intelligence and Machine Learning (AI & ML)</a></li>
                     <li class="nav-item"><a href="{{ route('cyber-security') }}" class="nav-link">Cyber Security</a></li>
                     <li class="nav-item"><a href="{{ route('diploma_courses') }}" class="nav-link">Diploma Courses</a></li>
                 </ul>

             </li>

             <li class="without-list">
                 <a href="{{ route('academics') }}">Academics</a>
             </li>

             <li class="without-list">
                 <a href="{{ route('placement') }}">Placements</a>
             </li>

             <li class="responsive-menu-list">
                 <a href="javascript:void(0);">IQAC</a>
                 <ul class="responsive-menu-items">
                     <li class="nav-item"><a href="programs.html" class="nav-link">Overview</a></li>
                     <li class="nav-item"><a href="programs.html" class="nav-link">Constitution</a></li>
                     <li class="nav-item"><a href="programs.html" class="nav-link">MOM</a></li>
                     <li class="nav-item"><a href="{{ route('nba') }}"  class="nav-link">NBA</a></li>
                     <li class="nav-item"><a href="{{ route('naac') }}" class="nav-link">NAAC</a></li>
                     <li class="nav-item"><a href="{{ route('nirf') }}" class="nav-link">NIRF</a></li>
                     <li class="nav-item"><a href="programs.html" class="nav-link">BEST PRACTICES</a></li>
                 </ul>
             </li>

             <li class="without-list">
                 <a href="{{ route( 'research') }}" >Research & Innovation</a>
             </li>

             <li class="responsive-menu-list">
                 <a href="javascript:void(0);">Campus Life</a>
                 <ul class="responsive-menu-items">
                     <li class="nav-item"><a href="programs.html" class="nav-link">Clubs & Events</a></li>
                     <li class="nav-item"><a href="program-details.html" class="nav-link">Cultural Fest</a></li>
                     <li class="nav-item"><a href="events.html" class="nav-link">Sports</a></li>
                     <li class="nav-item"><a href="event-details.html" class="nav-link">NCC / NSS</a></li>
                     <li class="nav-item"><a href="#" class="nav-link">Infrastructure</a></li>
                     <li class="nav-item"><a href="{{ route('food-court') }}"  class="nav-link">Food Court</a></li>
                     <li class="nav-item"><a href="{{ route('hostel') }}" class="nav-link">Hostel</a></li>
                     <li class="nav-item"><a href="{{ route('library') }}" class="nav-link">Library</a></li>
                     <li class="nav-item"><a href="{{ route('transport') }}" class="nav-link">Transport</a></li>
                     <li class="nav-item"><a href="#" class="nav-link">Computer Centres</a></li>
                     <li class="nav-item"><a href="{{ route('clubs-cells') }}" class="nav-link">Clubs & Cells</a></li>
                     <li class="nav-item"><a href="{{ route('fitness-centre') }}" class="nav-link">Fitness Centre</a></li>
                     <li class="nav-item"><a href="{{ route('campus-sports') }}" class="nav-link">Sports</a></li>
                     <li class="nav-item"><a href="#" class="nav-link">NSS</a></li>
                     <li class="nav-item"><a href="#" class="nav-link">Women Empowerment Cell</a></li>
                     <li class="nav-item"><a href="#" class="nav-link">Knowledge Hunt</a></li>
                     <li class="nav-item"><a href="{{ route('campus-virtual-tour') }}" class="nav-link">Campus Virtual Tour</a></li>
                 </ul>
             </li>

             <li class="responsive-menu-list">
                 <a href="javascript:void(0);">Admissions</a>
                 <ul class="responsive-menu-items">
                     <li class="nav-item"><a href="{{ route('courses-intake') }}" class="nav-link">Courses Intake</a></li>
                     <li class="nav-item"><a href="{{ route('eligiblity') }}" class="nav-link">Admission Norms</a></li>
                     <li class="nav-item"><a href="{{ route('fee') }}" class="nav-link">Tuition Fees</a></li>
                     <li class="nav-item"><a href="{{ route('scholarship') }}" class="nav-link">Scholarship</a></li>
                     <li class="nav-item"><a href="{{ route('cutoff') }}" class="nav-link">Cut off</a></li>
                     <li class="nav-item"><a href="{{ route('how_to_apply') }}" class="nav-link">How to Apply</a></li>
                 </ul>
             </li>

             <li class="responsive-menu-list">
                 <a href="javascript:void(0);">COE</a>
                 <ul class="responsive-menu-items">
                     <li class="nav-item"><a href="{{ route('coe-profile') }}" class="nav-link">About CoE</a></li>
                     <li class="nav-item"><a href="{{ route('information-bullatien') }}" class="nav-link">Information Bulletin</a></li>
                     <li class="nav-item"><a href="{{ route('core-team') }}" class="nav-link">Our Core Team</a></li>
                     <li class="nav-item"><a href="#" class="nav-link">Results</a></li>
                     <li class="nav-item"><a href="{{ route('exam-shedule') }}" class="nav-link">Exam Timetable</a></li>
                     <li class="nav-item"><a href="#" class="nav-link">Curriculum & Syllabus</a></li>
                     <li class="nav-item"><a href="#" class="nav-link">Regulations</a></li>
                     <li class="nav-item"><a href="#" class="nav-link">Downloads</a></li>
                 </ul>
             </li>

             <li class="responsive-menu-list">
                 <a href="javascript:void(0);">Contact Us</a>
                 <ul class="responsive-menu-items">
                     <li class="nav-item"><a href="{{ route('contact-us') }}" class="nav-link">Reach Us</a></li>
                     <li class="nav-item has-submenu">
                         <a href="javascript:void(0);" class="nav-link">Students Grievance Form ▾</a>
                         <ul class="">
                             <li><a href="grievance-online.php">Submit Online</a></li>
                             <li><a href="grievance-offline.php">Download Form</a></li>
                             <li><a href="grievance-status.php">Check Status</a></li>
                         </ul>
                     </li>
                     <li class="nav-item"><a href="{{ route('faculty-grievance') }}" class="nav-link">Faculty Grievance Form</a></li>
                     <li class="nav-item"><a href="{{ route('parents-grievance') }}" class="nav-link">Parent’s Feedback Form</a></li>
                     <li class="nav-item"><a href="{{ route('alumni') }}" class="nav-link">Alumni Feedback</a></li>
                     <li class="nav-item"><a href="{{ route('employer-feedback') }}" class="nav-link">Employer Feedback Form</a></li>
                     <li class="nav-item"><a href="{{ route('students-academic-feedback') }}" class="nav-link">Students Academic Feedback Form</a></li>
                     <li class="nav-item"><a href="{{ route('aicte-feedback') }}"  class="nav-link">AICTE Feedback</a></li>
                 </ul>
             </li>
         </ul>
         <ul class="top-logo-content-nav">
             <li><a class="primary-btn me-2" href="{{ asset('assets/img/pdf/admission-brochure-2025.pdf')}}" Download>Brochure</a></li>
             <!--<li><a class="primary-btn">Apply Now</a></li>-->
             <li>
                <a href="{{ route('apply') }}" class="primary-btn " id="openApplyForm">
                Apply Now
                </a>
            </li>
         </ul>
     </div>
 </div>
 @extends('frontend.app')
 @section('content')

    <div id="smooth-scroll-js">


        <div class="pages-banner-area">

            <div class="container-wrapper">

                <div class="row">

                    <div class="col-lg-7">

                        <div class="pages-title">

                            <h2>COE Profile</h2>

                            <ul class="list-unstyled ps-0 mb-0">

                                <li class="d-inline-block">

                                    <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                        Home
                                    </a>
                                </li>

                                <li class="d-inline-block">
                                    COE Profile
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

        <div class="overiview-sec  ptb-30">
            <div class="container-wrapper">
                <div class="row">
                        
                    <div class="col-md-8 order-md-0 order-1 ">
                        <div class="food-court campus-sports">
                            <h3 class="spl-sub-title">COE Profile</h3>
                            <div class="faculty-profile">
                                <div class="faculty-img">
                                    <img src="{{ asset('assets/img/new-images/facultys/maniraj.webp')}}" />
                                </div>
                                <div class="faculty-profile-content">

                                    <h3 class="text-white">Dr. Maniraj M </h3 class="text-white">

                                    <div class="mb-3"><b>B.E., M.E., MHRM., Ph.D. </b><br></div>

                                    <span>Controller of Examinations</span><br>

                                    <p><a href="mailto: coe@sreesakthi.edu.in"> coe@sreesakthi.edu.in</a> 
                                    </p>
                                    
                                </div>
                            </div>



                            <h5 class="text-bold mt-4">Experience and Expertise</h5>
                            <p>Dr. Maniraj M brings over 23 years of rich experience in teaching, research and examinations in which 10 years of experience in universities at various levels. As a Deputy Controller of Examinations, conducted examinations for various programmes namely B.Tech., B.Sc (Nursing), B.Pharm., BPT, BHM., B.Sc. in Allied Health Sciences, B.L., MCA, MBA, and M.B.B.S.</p>


                            <h3 class="spl-sub-title">Research and Publications </h3>
                            <ul>
                                <li>Published 11 research papers in reputed international journals
                                </li>
                                <li>Presented 6 research papers at international conferences
                                </li>
                            </ul>

                            <h3 class="spl-sub-title">Awards and Recognition </h3>
                            <ul>
                                <li>MHRD fellowship for Ph.D., programme during 2010-2014 at National Institute of Technology, Tiruchirappalli
                                </li>
                                <li>Attained h-index of 3 and i10-index of 2
                                </li>
                            </ul>

                            <h3 class="spl-sub-title">Professional Contributions </h3>
                            <ul>
                                <li>Project Coordinator for B. Tech. (MECH/Auto) programmes</li>
                                <li>Dissertation Coordinator for M. Tech. programmes</li>
                                <li>NBA Criteria 4 Coordinator</li>
                                <li>Member of Lab Vigilance Committee</li>
                                <li>Member of Board of Studies and Academic Council</li>
                                <li>LMS/Moodle Coordinator</li>
                                <li>Timetable and ERP Coordinator</li>
                                <li>Certified for Teaching and Learning in Engineering</li>
                                <li>Certified for Accreditation and Outcome based learning</li>
                                <li>Trained for Outcome Based Education</li>
                                <li>Organized Webinars/Workshop</li>
                            </ul>

                            <div class="mt-4">
                                <p class="style-italic text-center"><strong>“Education is a character-making, life-building, man-making and assimilation of ideas.”
                                    </strong></p>
                                <p class="style-italic text-end me-3"><strong>— Swami Vivekananda </strong></p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 order-md-1 order-0 mb-md-0 mb-3">
                        @include('frontend.coe-details')

                    </div>

                </div>
            </div>
        </div>


    </div>

 @endsection

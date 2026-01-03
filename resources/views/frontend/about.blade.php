 @extends('frontend.app')
 @section('content')

        <div class="pages-banner-area">

            <div class="container-wrapper">

                <div class="row">

                    <div class="col-lg-7">

                        <div class="pages-title">

                            <h2>About Us</h2>

                            <ul class="list-unstyled ps-0 mb-0">

                                <li class="d-inline-block">

                                    <a class="text-decoration-none"  href="{{ route('sakthiindex') }}">

                                        Home

                                    </a>

                                </li>

                                <li class="d-inline-block">

                                    About Us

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

        <div class="overiview-sec ptb-30">
            <div class="container-wrapper">
                <div class="row">
                    <div class="col-md-8 order-md-0 order-1">
                        <div class="about-area pt-0 ptb-60 ">

                            <div class="">

                                <div class="row align-items-center">

                                    <div class="col-lg-12">

                                        <div class="about-content main">

                                            <div class="title">

                                                <h4 class="sub-title"><span><i class="ri-graduation-cap-line fs-5 me-2"></i></span>About</h4>

                                                <h2 class="d-flex align-items-center">Sree Sakthi Engineering College </h2>

                                                <div class="about-image mt-5">

                                                    <img src="{{ asset('assets/img/new-images/about.webp')}}" style="height: 250px;" alt="about-image">

                                                </div>

                                                <p class="text-justify">Sree Sakthi Engineering College (Autonomous) was established in the year 2010 by Shri. N. Dharmalingam, Chairman, and Dr. S. Karthikeyan, Correspondent of Sree Sakthi Charitable Trust, with a noble vision to provide value-based, high-quality technical education to aspiring students from both urban and rural backgrounds. From its humble beginnings, the institution has grown steadily into one of the most promising centers for engineering education in Tamil Nadu, known for academic rigor, innovation, and a deep commitment to excellence.</p>

                                                <p class="text-justify">Situated in the scenic foothills of the Western Ghats, the college is located at Karamadai, just 25 kilometers from Coimbatore, along the Coimbatore–Ooty National Highway. The sprawling 13.5-acre campus, with its modern architecture and eco-friendly design, provides a peaceful and stimulating environment for learning and personal growth.</p>

                                                <p class="text-justify">The college offers a wide range of programs, including five Diploma courses, nine Undergraduate engineering programs, 2 Postgraduate program (ME), and Doctoral research programs, all affiliated to Anna University and approved by the All India Council for Technical Education (AICTE), New Delhi. SSEC is also accredited by the National Assessment and Accreditation Council (NAAC), reflecting its consistent pursuit of quality in education and institutional effectiveness.</p>

                                                <p class="text-justify">Sree Sakthi Engineering College fosters a vibrant academic culture, encouraging students to explore, innovate, and lead. The college promotes outcome-based education, supported by highly qualified faculty, well-equipped laboratories, advanced computing facilities, and a comprehensive digital library. It provides ample opportunities for students to participate in research, technical events, project exhibitions, and industry collaborations, shaping them into skilled professionals and responsible citizens.</p>

                                                <p class="text-justify">Beyond academics, the college offers a rich blend of sports, cultural activities, and co-curricular engagements, ensuring holistic development of students. A strong emphasis is placed on discipline, leadership, communication, and teamwork—qualities essential for success in today’s global environment.</p>

                                                <p class="text-justify">The Skill Development and Placement Cell at SSEC plays a pivotal role in enhancing the employability of students. Through Skill Gap Assessments, hands-on training, mock interviews, and company-specific coaching, students are prepared to meet the expectations of top recruiters and industry partners.

                                                    Over the years, Sree Sakthi Engineering College has emerged as a nurturing ground for technically competent, ethically grounded, and socially responsible professionals. The dedicated management continues to uphold the legacy of excellence by investing in academic innovation, infrastructure development, and institutional progress—ensuring that every student finds the path to success and service to society.

                                                </p>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>
                    </div>
                    <div class="col-md-4 order-md-1 order-0 mb-md-0 mb-3">
                        @include('frontend.aboutinstitute')
                        
                    </div>
                </div>
            </div>
        </div>
 @endsection


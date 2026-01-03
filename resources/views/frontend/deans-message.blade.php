@extends('frontend.app')
 @section('content')


    <div id="smooth-scroll-js">

        <!-- Start Pages Banner Area -->

        <div class="pages-banner-area">

            <div class="container-wrapper">

                <div class="row">

                    <div class="col-lg-7">

                        <div class="pages-title">

                            <h2>About Us</h2>

                            <ul class="list-unstyled ps-0 mb-0">

                                <li class="d-inline-block">

                                    <a class="text-decoration-none" href="{{ route('sakthiindex') }}">

                                        Home

                                    </a>

                                </li>

                                <li class="d-inline-block">

                                    <a class="text-decoration-none" href="{{ route('about') }}" >

                                        About Us

                                    </a>

                                </li>

                                <li class="d-inline-block">

                                    Dean’s Message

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



        <div class="overiview-sec ptb-30 mb-5">

            <div class="container-wrapper">

                <div class="row">

                    <div class="col-md-8 order-md-0 order-1 ">

                        <section class="chairman-message">

                            <div class="section-title">

                                <h2>Dean’s Message</h2>

                                <p>Words from our visionary leader</p>

                            </div>

                            <div class="content">

                                <div class="photo">

                                    <img src="{{ asset('assets/img/new-images/facultys/bom/dean.webp')}}" alt="Chairman Photo">

                                </div>

                                <div class="text">

                                    <div class="mb-3">

                                        <div class="name">Prof. P. Malarvizhi</div>

                                        <div class="designation">Dean </div>

                                    </div>

                                    <p class="text-justify">At the heart of every great institution lies a deep commitment to academics. At Sree Sakthi Engineering College, we believe that true education goes beyond classrooms — it is about igniting curiosity, fostering critical thinking, and nurturing a lifelong passion for learning.</p>



                                </div>

                            </div>

                            <div class="text">

                                <p class="mt-5 text-justify">Under the academic leadership of Prof. P. Malarvizhi, Dean , the institution has strengthened its academic ecosystem with structured processes, innovative pedagogies, and student-centered approaches. With an unwavering focus on quality teaching, academic discipline, and continuous assessment, we strive to ensure that every student attains academic success and professional clarity.</p>

                                <p class="text-justify">Our vision is to cultivate an environment where knowledge meets values and where intellectual pursuits are encouraged, supported, and celebrated. Through rigorous curriculum design, faculty development, and research-driven initiatives, we aim to shape graduates who are not only industry-ready but also ethically grounded and socially responsible.</p>

                                <p class="text-justify">Academic excellence is not a destination — it is a continuous journey. At SSEC, this journey is guided by commitment, collaboration, and the constant pursuit of higher standards.</p>

                                <p class="text-justify">Let us learn, grow, and succeed — together.</p>

                            </div>

                            <div class="text-center mt-4">

                                <i><b>"Success is the result of preparation, hard work, and learning from failure."</b></i>

                            </div>

                        </section>

                    </div>



                    <div class="col-md-4 order-md-1 order-0 mb-md-0 mb-3">

                        @include('frontend.aboutinstitute')

                    </div>

                </div>

            </div>

        </div>


    </div>
@endsection
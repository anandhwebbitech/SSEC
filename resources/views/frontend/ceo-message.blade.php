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

                                    CEO's Message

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

                                <h2>CEO's Message</h2>

                                <p>Welcome to a Destination of Excellence and Empowerment,</p>

                            </div>

                            <div class="content">

                                <div class="photo">

                                    <img src="{{ asset('assets/img/new-images/facultys/bom/ceo.webp')}}" alt="Chairman Photo">

                                </div>

                                <div class="text">

                                    <div class="mb-3">

                                        <div class="name">Dr. N. Prasannan</div>

                                        <div class="designation">Chief Executive Officer</div>

                                    </div>

                                    <p class="text-justify">At Sree Sakthi Engineering College, we believe that every individual is born with unique potential. It is through education, environment, and encouragement that this potential blossoms into purpose. The role of an institution is not merely to impart knowledge but to inspire transformation — academically, professionally, and socially.</p>



                                </div>

                            </div>

                            <div class="text">

                                <p class="mt-5 text-justify">Our campus is not just a place of learning, but a space where innovation meets integrity. With a focus on value-based education, skill development, and leadership grooming, we aim to shape future-ready professionals who can contribute meaningfully to the world around them.</p>

                                <p class="text-justify">We at SSEC are committed to excellence in all forms — from curriculum to character, from research to responsibility. Our team of experienced faculty, industry-aligned programs, and vibrant campus culture together create an ecosystem that nurtures curiosity, confidence, and competence.</p>

                                <p class="text-justify">If your dream is to stand out, make an impact, and lead with vision, then Sree Sakthi Engineering College is your platform. Together, let’s craft a future where knowledge empowers and success is driven by values.</p>

                            </div>

                            <div class="text-center mt-4">

                                <i><b>"Think Big-Start Small-Grow Fast"</b></i>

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
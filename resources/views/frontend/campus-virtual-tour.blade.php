@extends('frontend.app')
 @section('content')



    <div class="pages-banner-area">
        <div class="container-wrapper">
            <div class="row">

                <div class="col-lg-7">
                    <div class="pages-title">
                        <h2>Campus Virtual Tour</h2>
                        <ul class="list-unstyled ps-0 mb-0">
                            <li class="d-inline-block">
                                <a class="text-decoration-none"  href="{{ route('sakthiindex') }}">
                                    Home
                                </a>
                            </li>
                            <li class="d-inline-block">
                                Campus Virtual Tour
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

    <div class="about-area pt-100 ptb-60">
        <div class="container-wrapper">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="titlemb-0">
                        <div class="d-md-none d-block ">
                            <h4 class="sub-title mb-0"><span><i class="ri-graduation-cap-line fs-5 me-2"></i></span>About</h4>
                            <h2 class="d-flex align-items-center">Sree Sakthi Engineering College </h2>
                        </div>
                    </div>
                    <div class="about-img jarallax parallax-section" data-jarallax data-speed="0.5">
                        <div class="about-image">
                            <img src="{{ asset('assets/img/new-images/about.webp')}}" alt="about-image">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-content">
                        <div class="title">
                            <div class="d-md-block d-none">
                                <h4 class="sub-title"><span><i class="ri-graduation-cap-line fs-5 me-2"></i></span>About</h4>
                                <h2 class="d-flex align-items-center">Sree Sakthi Engineering College </h2>
                            </div>
                            <p class="text-justify">Sree Sakthi Engineering College (Autonomous) was established in the year 2010 by Shri. N. Dharmalingam, Chairman, and Dr. S. Karthikeyan, Correspondent of Sree Sakthi Charitable Trust, with a noble vision to provide value-based, high-quality technical education to aspiring students from both urban and rural backgrounds. From its humble beginnings, the institution has grown steadily into one of the most promising centers for engineering education in Tamil Nadu, known for academic rigor, innovation, and a deep commitment to excellence.</p>
                        </div>
                        <a class="text-decoration-none arrow-btn" href="{{ route('about') }}" > Overview <i class="flaticon-right-arrow"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="youtube-section">
        <div class="container">
            <iframe width="100%" height="315px" src="https://www.youtube.com/embed/B7r2DXwVGc8?si=GAJFUcedyz6iPO-v" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
    </section>
    
    <section class="my-4 campus-map">
        <div class="container-wrapper">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3913.536086753459!2d76.9482144!3d11.221919699999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba8f1c37f32e4a1%3A0x10d44690373ac442!2sSREE%20SAKTHI%20ENGINEERING%20COLLEGE!5e0!3m2!1sen!2sin!4v1762170806684!5m2!1sen!2sin" width="100%" height="480" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>

 @endsection

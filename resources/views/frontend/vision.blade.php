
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

                                    <a class="text-decoration-none" href="{{ route('about') }}">

                                        About Us

                                    </a>

                                </li>

                                <li class="d-inline-block">

                                    Vision & Mission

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

        <!-- End Pages Banner Area -->

        <div class="overiview-sec ptb-30">
            <div class="container-wrapper"> 
                <div class="row">
                    <div class="col-md-8 order-md-0 order-1">
                        <div>
                            <div class="adma-about-area ptb-30">
                                <div class="">
                                    <div class="adma-about-content">
                                        <div class="title">
                                            <h2 class="d-flex align-items-center section-title">
                                                Guiding Our Purpose
                                            </h2>
                                        </div>

                                        <!-- Tabs Navigation -->
                                        <div class="adma-tab-nav mb-4">
                                            <ul class="nav nav-tabs" id="admaTab" role="tablist">

                                                <li class="nav-item" role="presentation">

                                                    <button class="nav-link active" id="vission-tab" data-bs-toggle="tab" data-bs-target="#vission" type="button" role="tab">Our Vision</button>

                                                </li>

                                                <li class="nav-item" role="presentation">

                                                    <button class="nav-link" id="mission-tab" data-bs-toggle="tab" data-bs-target="#mission" type="button" role="tab">Our Mission</button>

                                                </li>

                                            </ul>

                                        </div>



                                        <!-- Tabs Content -->

                                        <div class="tab-content" id="admaTabContent">

                                            <div class="tab-pane fade show active" id="vission" role="tabpanel" aria-labelledby="vission-tab">

                                                <div class="row">

                                                    <div class="col-12 ">

                                                        <div class="adma-about-card main">

                                                            <h3 class="d-flex align-items-center mb-4">

                                                                <i class="flaticon-globe-1"></i> Our Vision

                                                            </h3>

                                                            <p>To be a premier institution of higher learning that excels in education, interdisciplinary research, and industry engagement, empowering innovation in emerging technologies, sustainable development, and socially relevant solutions.</p>

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="tab-pane fade" id="mission" role="tabpanel" aria-labelledby="mission-tab">

                                                <div class="row">

                                                    <div class="adma-about-card">

                                                        <h3 class="d-flex align-items-center">

                                                            <i class="flaticon-trophy"></i> Our Mission

                                                        </h3>

                                                        <ul class="mission-list">

                                                            <li>To deliver transformative education through learner-centric, outcome-based pedagogy and experiential learning.</li>

                                                            <li>To promote cutting-edge research and innovation in emerging technologies for addressing societal and industrial needs.</li>

                                                            <li>To instill ethical leadership, professional values, and environmental consciousness in all learners.</li>

                                                            <li>To enable interdisciplinary collaboration among academia, industry, and research organizations for real-world impact.</li>

                                                            <li>To support structured incubation, entrepreneurship, and product development aligned with national and global priorities.</li>

                                                        </ul>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>
                        </div>
                        <!-- End vission mission -->
                    </div>


                    <div class="col-md-4 order-md-1 order-0 mb-md-0 mb-3">

                        @include('frontend.aboutinstitute')
                        
                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection
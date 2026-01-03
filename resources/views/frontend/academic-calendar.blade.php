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

                                    Academic Calendar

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

                        <!-- Academic Calendar Section -->

                        <div class="academic-calendar">

                            <div class="calendar-container">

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



                    <div class="col-md-4  order-md-1 order-0 mb-md-0 mb-3">

                        @include('frontend.aboutinstitute')

                    </div>

                </div>

            </div>

        </div>






    </div>

@endsection
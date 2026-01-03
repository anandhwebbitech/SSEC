@extends('frontend.app')
 @section('content')

    <div id="smooth-scroll-js">


        <div class="pages-banner-area">

            <div class="container-wrapper">

                <div class="row">

                    <div class="col-lg-7">

                        <div class="pages-title">

                            <h2>ATM Facility</h2>

                            <ul class="list-unstyled ps-0 mb-0">

                                <li class="d-inline-block">

                                    <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                        Home
                                    </a>
                                </li>

                                <li class="d-inline-block">
                                    ATM Facility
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
                    <div class="col-md-8 order-md-0 order-1 ">
                        <div class="food-court">
                            <h3 class="spl-sub-title">ATM Facility </h3>
                            <h5 class="text-bold">Overview</h5>
                            <p>SSEC provides quick access to banking for staff and students by setting up the ATM which is installed by ICICI in the college premises. This ATM facility provides round-the-clock service to its users. It saves the precious time of the students and helps them to tackle their finance urgency in an easy way. As a part of societal commitment, the public also can make use of this facility.
                            </p>
                            <h3 class="spl-sub-title">Photo Gallery</h3>
                            <div class="gallery-images">
                                <div class="gallery">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="{{ asset('assets/img/new-images/photos/facility/atm.webp')}}" alt="Image 1" onclick="openLightbox(this)">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 order-md-1 order-0 mb-md-0 mb-3">
                        @include('frontend.campus-life')

                    </div>
                </div>
            </div>
        </div>


    </div>

 @endsection

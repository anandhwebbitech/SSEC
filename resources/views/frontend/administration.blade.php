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

                                    Administrative Leaders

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

                        <div class="academic-calendar">

                            <div class="calendar-container">

                                <h2 class="calendar-title">Administrative Leaders</h2>

                                <div class="committee-table p-3">

                                    <div class="faculty-section">

                                        <div class="row">

                                            <div class="col-md-4 col-sm-6 col-12">

                                                <div class="faculty-card">

                                                    <img src="{{ asset('assets/img/new-images/facultys/bom/principal.webp')}}" alt="Faculty 1">

                                                    <div class="faculty-content">

                                                        <h4>Dr.G.Jayaprakash</h4>

                                                        <p>PRINCIPAL</p>

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="col-md-4 col-sm-6 col-12">

                                                <div class="faculty-card">

                                                    <img src="{{ asset('assets/img/new-images/facultys/bom/ceo.webp')}}" alt="Faculty 2">

                                                    <div class="faculty-content">

                                                        <h4>Dr.N.Prasannan</h4>

                                                        <p>CEO</p>

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="col-md-4 col-sm-6 col-12">

                                                <div class="faculty-card">

                                                    <img src="{{ asset('assets/img/new-images/facultys/bom/dean.webp')}}" alt="Faculty 3">

                                                    <div class="faculty-content">

                                                        <h4>DEAN</h4>

                                                        <p>Prof.P.Malarvizhi</p>

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="col-md-4 col-sm-6 col-12">

                                                <div class="faculty-card">

                                                    <img src="{{ asset('assets/img/new-images/facultys/maniraj.webp')}}" alt="Faculty 1">
                                                    <div class="faculty-content">

                                                        <h4>Dr.M.Maniraj</h4>

                                                        <p>CONTROLLER OF EXAMINATION</p>

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="col-md-4 col-sm-6 col-12">

                                                <div class="faculty-card">

                                                    <img src="{{ asset('assets/img/new-images/facultys/dean_cse.webp')}}" alt="Faculty 2">

                                                    <div class="faculty-content">

                                                        <h4>Dr.S.Gokuldev</h4>

                                                        <p>DEAN-CSE</p>

                                                    </div>

                                                </div>

                                            </div>


                                            <!-- <div class="col-md-4 col-sm-6 col-12">

                                                <div class="faculty-card">

                                                    <img src="assets/img/new-images/empty-profile.webp" alt="Faculty 3">

                                                    <div class="faculty-content">

                                                        <h4>Mr.M.Srinivasan</h4>

                                                        <p>DIPLOMA-Principal</p>

                                                    </div>

                                                </div>

                                            </div> -->


                                            <div class="col-md-4 col-sm-6 col-12">

                                                <div class="faculty-card">

                                                    <img src="{{ asset('assets/img/new-images/facultys/hod_ece.webp')}}" alt="Faculty 3">

                                                    <div class="faculty-content">

                                                        <h4>Dr.M.Karthikeyan</h4>

                                                        <p>HOD-ECE</p>

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="col-md-4 col-sm-6 col-12">

                                                <div class="faculty-card">

                                                    <img src="{{ asset('assets/img/new-images/facultys/hod_eee.webp')}}" alt="Faculty 3">

                                                    <div class="faculty-content">

                                                        <h4>Dr.E.Nandakumar</h4>

                                                        <p>HOD-EEE</p>

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="col-md-4 col-sm-6 col-12">

                                                <div class="faculty-card">

                                                    <img src="{{ asset('assets/img/new-images/facultys/hod_mech.webp')}}" alt="Faculty 3">

                                                    <div class="faculty-content">

                                                        <h4>Dr.M.Vijayakumar</h4>

                                                        <p>HOD-MECH</p>

                                                    </div>

                                                </div>

                                            </div>
                                            <div class="col-md-4 col-sm-6 col-12">

                                                <div class="faculty-card">

                                                    <img src="{{ asset('assets/img/new-images/facultys/hod_civil.webp')}}" alt="Faculty 3">

                                                    <div class="faculty-content">

                                                        <h4>Dr.S.Vijayashanthy</h4>

                                                        <p>HOD-CIVIL</p>

                                                    </div>

                                                </div>

                                            </div>


                                            <div class="col-md-4 col-sm-6 col-12">

                                                <div class="faculty-card">

                                                    <img src="{{ asset('assets/img/new-images/facultys/hod_s&h.webp')}}" alt="Faculty 3">

                                                    <div class="faculty-content">

                                                        <h4>Dr.S.R.Gibin</h4>

                                                        <p>HOD-S&H</p>

                                                    </div>

                                                </div>

                                            </div>



                                        </div>

                                    </div>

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
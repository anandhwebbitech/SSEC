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

                                    <a class="text-decoration-none" href="{{ route('sakthiindex') }}" >

                                        Overview

                                    </a>

                                </li>

                                <li class="d-inline-block">

                                    Group of Companies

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
                    <div class="col-md-8 order-md-0 order-1 ">
                        <div>
                            <div class="group-companies main">
                                <div class="title">
                                    <h2 class="d-flex align-items-center section-title">
                                        Group of Companies
                                    </h2>
                                </div>

                                <div class="container mt-4 companies-list">
                                    <div class="list-group shadow rounded">
                                        <li><a href="javascript:void(0)" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center">
                                                <span class="badge bg-primary rounded-pill me-3">1</span>
                                                Tokyu Japan
                                            </a></li>
                                        <li><a href="javascript:void(0)" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center">
                                                <span class="badge bg-primary rounded-pill me-3">2</span>
                                                Sree Sakthi Engineering Company
                                            </a></li>
                                        <li><a href="javascript:void(0)" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center">
                                                <span class="badge bg-primary rounded-pill me-3">3</span>
                                                SSEC Foundry Equipment
                                            </a></li>
                                        <li><a href="javascript:void(0)" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center">
                                                <span class="badge bg-primary rounded-pill me-3">4</span>
                                                Belloi Sakthi Engineering
                                            </a></li>
                                        <li><a href="javascript:void(0)" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center">
                                                <span class="badge bg-primary rounded-pill me-3">5</span>
                                                Perfect Foundry Machinery
                                            </a></li>
                                        <li><a href="javascript:void(0)" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center">
                                                <span class="badge bg-primary rounded-pill me-3">6</span>
                                                Sree Sakthi Equipments Company
                                            </a></li>
                                        <li><a href="javascript:void(0)" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center">
                                                <span class="badge bg-primary rounded-pill me-3">7</span>
                                                Siva Sakthi Equipments
                                            </a></li>
                                        <li><a href="javascript:void(0)" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center">
                                                <span class="badge bg-primary rounded-pill me-3">8</span>
                                                Sree Sakthi Engineering Components
                                            </a></li>
                                        <li><a href="javascript:void(0)" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center">
                                                <span class="badge bg-primary rounded-pill me-3">9</span>
                                                Sree Sakthi Medical Centre
                                            </a></li>
                                        <li><a href="javascript:void(0)" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center">
                                                <span class="badge bg-primary rounded-pill me-3">10</span>
                                                Bilichi Melt & Cast Alloys
                                            </a></li>
                                        <li><a href="javascript:void(0)" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center">
                                                <span class="badge bg-primary rounded-pill me-3">11</span>
                                                Arun Hi-Tech Engineering
                                            </a></li>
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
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

                                    Organogram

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



        <div class="overiview-sec ptb-30 mb-5 organogram">

            <div class="container-wrapper">

                <div class="row">

                    <div class="col-md-8 order-md-0 order-1">

                        <div class="">

                            <div class="calendar-container">

                                <h2 class="calendar-title">Organogram</h2>

                                <img src="assets/documents/organgram.jpg" />

                                <!-- <p class="text-ceontent">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusantium non quod aut deserunt fugit possimus molestiae quasi amet, corporis, explicabo facere dolores quam nam inventore, dolor assumenda officia. Error, harum.

                                    Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusantium non quod aut deserunt fugit possimus molestiae quasi amet, corporis, explicabo facere dolores quam nam inventore, dolor assumenda officia. Error, harum.

                                </p>

                                <div class="committee-table">

                                    <div class="organogram-section">

                                        <div class="tree">

                                            <div class="node">Chairman</div>

                                            <div class="children">

                                                <div class="node">Principal</div>

                                                <div class="node">Director</div>

                                            </div>

                                            <div class="children">

                                                <div class="node">Vice Principal</div>

                                                <div class="node">HOD - Science</div>

                                                <div class="node">HOD - Engineering</div>

                                                <div class="node">HOD - Management</div>

                                            </div>

                                            <div class="children">

                                                <div class="node">Faculty Members</div>

                                                <div class="node">Admin Staff</div>

                                                <div class="node">Support Staff</div>

                                            </div>

                                        </div>

                                    </div>

                                </div> -->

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
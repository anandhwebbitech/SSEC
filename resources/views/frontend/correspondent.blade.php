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

                                    Correspondent Message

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

                    <div class="col-md-8 order-md-0 order-1">

                        <section class="chairman-message">

                            <div class="section-title">

                                <h2>Correspondent Message</h2>

                                <p>Words from our visionary leader</p>

                            </div>

                            <div class="content">

                                <div class="photo">

                                    <img src="{{ asset('assets/img/new-images/facultys/bom/correspondent.webp')}}" alt="Chairman Photo">

                                </div>

                                <div class="text">

                                    <div class="mb-3">

                                        <div class="name">Dr. S. Karthikeyan</div>

                                        <div class="designation">Correspondent</div>

                                    </div>

                                    <p class="text-justify">Translating the vision of our Founder into meaningful progress, Dr. S. Karthikeyan, Correspondent of Sree Sakthi Engineering College, has played a pivotal role in driving the institution toward academic excellence and societal relevance. With his dynamic leadership and unwavering commitment, the institution has witnessed consistent growth in infrastructure, innovation, and intellectual capital, placing itself among the most reputed technical institutions in the region.</p>

                                    

                                </div>

                            </div>

                            <div class="text">

                                <p class="mt-5 text-justify">In today’s fast-evolving world, engineering education is not just about imparting technical knowledge—it is about nurturing innovation, responsibility, and a spirit of lifelong learning. At Sree Sakthi Engineering College, we strongly believe in developing students not only as skilled professionals but also as individuals who can contribute meaningfully to society and the nation.</p>

                                <p class="text-justify">Over the years, our students have showcased outstanding performance in university examinations, national-level competitions, research, entrepreneurship, and placements. This success is a reflection of the collaborative efforts of our dedicated faculty, committed staff, and goal-oriented students under the nurturing academic ecosystem shaped by our leadership.</p>

                                <p class="text-justify">We remain focused on providing a learner-centric environment with state-of-the-art facilities, industry-driven curriculum, and values-based education. With a vision to create global leaders, our institution continues its forward march—upholding the legacy, embracing innovation, and inspiring excellence in every endeavor.</p>

                                <p class="text-justify">Let our pursuit of knowledge be driven by purpose, and our achievements be guided by integrity.</p>



                                <div class="text-center mt-4">

                                    <i><b>"Education is the most powerful weapon which you can use to change the world."</b></i>

                                </div>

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

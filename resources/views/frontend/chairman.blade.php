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

                                    About Us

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
                                <h2>Chairman's Message</h2>
                                <p>Words from our visionary leader</p>
                            </div>

                            <div class="content">
                                <div class="photo">
                                    <img src="{{ asset('assets/img/new-images/facultys/bom/chairman.webp')}}" alt="Chairman Photo">
                                </div>
                                <div class="text">
                                    <div class="text-start mb-3">
                                        <div class="name">Shri. N. Dharmalingam</div>
                                        <div class="designation">Chairman</div>
                                    </div>
                                    <p class="text-justify">At Sree Sakthi Engineering College, we believe that education is the most powerful tool for transforming individuals and shaping a stronger, more responsible society. Our journey has been guided by a deep commitment to quality education, innovation, and character building. It is our vision to create an academic environment where values and knowledge go hand in hand, nurturing young minds to become not only competent professionals but also conscientious citizens.</p>

                                </div>

                            </div>

                            <div class="text">

                                <p class="mt-5 text-justify">We are rooted in a culture that respects hard work, integrity, and continuous growth. With a firm emphasis on hands-on learning, real-world relevance, and ethical responsibility, we prepare our students to take on challenges beyond classrooms and contribute meaningfully to the nation and the world.</p>

                                <p class="text-justify">Our institution thrives on the strength of a dedicated team, modern infrastructure, and a spirit of collaboration that empowers every student to rise with confidence. I invite you to be a part of our vibrant campus at Karamadai – a space where dreams are nurtured, and futures are built. </p>

                                <p class="text-justify">Let us work together to shape a generation that not only excels in technology and innovation but also carries forward the values of our rich heritage.</p>



                                <div class="text-center mt-4">

                                    <i><b>"Education is not the learning of facts, but the training of the mind to think."</b></i>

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
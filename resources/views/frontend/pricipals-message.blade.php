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

                                    <a class="text-decoration-none" href="{{ route('sakthiindex') }}" >

                                        Home

                                    </a>

                                </li>

                                 <li class="d-inline-block">

                                    <a class="text-decoration-none" href="{{ route( 'about') }}">

                                        About Us

                                    </a>

                                </li>

                                <li class="d-inline-block">

                                    Principal’s Message 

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



        <div class="overiview-sec ptb-30 mb-5">

            <div class="container-wrapper">

                <div class="row">

                    <div class="col-md-8 order-md-0 order-1">

                        <div class="chairman-message">

                            <div class="section-title">

                                <h2>Principal’s Message</h2>

                                <p>Words from our visionary leader</p>

                            </div>

                            <div class="content">

                                <div class="photo">
                                    <img src="assets/img/new-images/facultys/bom/principal.webp" alt="Chairman Photo">
                                </div>
                                <div class="text">
                                    <div class="mb-3">
                                        <div class="name">Dr. G. Jayaprakash</div>
                                        <div class="designation">Principal</div>
                                    </div>
                                    <p class="text-justify">Welcome to a Destination of Excellence and Empowerment</p>
                                    <p class="text-justify">Education is a sacred mission—one that shapes the intellect, refines the spirit, and builds the foundation for a purposeful life. At Sree Sakthi Engineering College, we believe that education should not only impart knowledge but also awaken the conscience of students to become responsible contributors to society.</p>
                                </div>

                            </div>

                            <div class="text">

                                <p class="mt-5 text-justify">Under the academic leadership of Dr. G. Jayaprakash, the institution has been advancing with a balanced vision of excellence in education, discipline, values, and innovation. A passionate academician and committed leader, our Principal fosters a culture of academic rigor integrated with character development, nurturing students to rise as leaders of tomorrow.</p>

                                <p class="text-justify">In an era defined by rapid change and technological evolution, our aim is to equip students with critical thinking, creativity, and adaptability—ensuring their relevance and success in a competitive world. We encourage experiential learning, research, entrepreneurship, and ethical living as core pillars of our educational practice.</p>
                                <p class="text-justify">Sree Sakthi Engineering College is not just a center of learning—it is a transformative space where young minds are shaped into professionals with vision and responsibility. With teamwork, continuous improvement, and a shared passion for excellence, we strive to uphold the legacy and look beyond horizons.</p>
                                <p class="text-justify">Let our pursuit of knowledge be driven by purpose, and our achievements be guided by integrity.</p>

                            </div>
                            <div class="text-center mt-4">

                                <i><b>"A good education is a foundation for a better future."</b></i>
                            </div>

                        </div>

                    </div>



                    <div class="col-md-4 order-md-1 order-0 mb-md-0 mb-3">

                        @include('frontend.aboutinstitute')


                    </div>

                </div>

            </div>

        </div>






    </div>
@endsection
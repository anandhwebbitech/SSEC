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

                                        About

                                    </a>

                                </li>

                                <li class="d-inline-block">

                                    Core Values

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



        <div class="overiview-sec ptb-30">

            <div class="container-wrapper">

                <div class="row">

                    <div class="col-md-8 order-md-0 order-1">

                        <div class="core-values main">

                            <h2>Our Core Values</h2>

                            <p class="subtitle">What drives us forward every day</p>

                            <div class="values-grid">

                                <div class="value-card">

                                    <i class="fas fa-handshake"></i>

                                    <h4>Excellence in Education</h4>

                                    <p>We are committed to delivering quality education that empowers students to reach their full potential through innovation, creativity, and continuous learning.</p>

                                </div>

                                <div class="value-card">

                                    <i class="fas fa-users"></i>

                                    <h4>Integrity and Ethics</h4>

                                    <p>We uphold honesty, transparency, and strong moral principles in all our actions—academic, administrative, and interpersonal.</p>

                                </div>

                                <div class="value-card">

                                    <i class="fas fa-lightbulb"></i>

                                    <h4>Innovation and Research</h4>
                                    <p>We nurture a culture of curiosity, critical thinking, and discovery by encouraging innovative approaches to solve real-world problems.</p>

                                </div>

                                <div class="value-card">

                                    <i class="fas fa-award"></i>

                                    <h4>Student-Centric Approach</h4>

                                    <p>We focus on holistic student development by offering mentorship, academic support, career readiness, and emotional well-being.</p>

                                </div>



                                <div class="value-card">

                                    <i class="fas fa-handshake"></i>

                                    <h4>Inclusivity and Diversity</h4>

                                    <p>We respect every individual, embrace diversity, and create an inclusive environment where everyone is valued and has equal opportunities to grow.</p>

                                </div>

                                <div class="value-card">

                                    <i class="fa-solid fa-group-arrows-rotate"></i>

                                    <h4>Community Engagement</h4>

                                    <p>We believe in giving back to society through outreach programs, social service, sustainability efforts, and rural development initiatives.</p>

                                </div>

                                <div class="value-card">

                                    <i class="fa-solid fa-crown"></i>

                                    <h4>Leadership and Discipline</h4>

                                    <p>We cultivate leadership skills and personal discipline, empowering students to lead with confidence and purpose in their professional and personal lives.</p>

                                </div>

                                <div class="value-card">

                                    <i class="fa-solid fa-users"></i>

                                    <h4>Collaboration and Teamwork</h4>

                                    <p>We encourage interdisciplinary collaboration, teamwork, and partnerships with industries and institutions for mutual growth and learning.</p>

                                </div>



                                <div class="value-card">

                                    <i class="fa-solid fa-file-invoice"></i>

                                    <h4>Accountability and Responsibility</h4>

                                    <p>We take ownership of our actions, strive for excellence in outcomes, and remain committed to our vision and mission.</p>

                                </div>

                                <div class="value-card">

                                    <i class="fa-solid fa-circle-exclamation"></i>

                                    <h4>Sustainability and Social Responsibility</h4>

                                    <p>We promote environmentally responsible practices and educate our students on the importance of sustainable living for a better future.</p>

                                </div>

                            </div>



                            <div class="my-4">

                                <p><b>"At SSEC, our values are not just statements—they are lived experiences that shape the character and success of every student, faculty, and staff member."</b></p>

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
@extends('frontend.app')
 @section('content')


    <div id="smooth-scroll-js">


        <!-- Start Pages Banner Area -->

        <div class="pages-banner-area">

            <div class="container-wrapper">

                <div class="row">

                    <div class="col-lg-7">

                        <div class="pages-title">

                            <h2>Reach Us</h2>

                            <ul class="list-unstyled ps-0 mb-0">

                                <li class="d-inline-block">

                                    <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                        Home
                                    </a>

                                </li>

                                <li class="d-inline-block">

                                    Reach Us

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

                    <div class="col-md-8 order-md-0 order-1 ">

                        <!-- Start Contact Area -->
                        <div class="contact-area">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="contact-information">
                                            <div class="text-center mb-4">
                                                <h1>Contact Information</h1>
                                            </div>
                                            <div class="information-card d-flex align-items-center">
                                                <div class="icon">
                                                    <i class="ri-phone-line"></i>
                                                </div>
                                                <div class="content">
                                                    <span>Call Us:</span>
                                                    <a class="d-block text-decoration-none" href="tel:9244504444">9244504444</a>
                                                    <a class="d-block text-decoration-none" href="tel:9244502222">9244502222</a>
                                                </div>
                                            </div>
                                            <div class="information-card d-flex align-items-center">
                                                <div class="icon">
                                                    <i class="ri-message-line"></i>
                                                </div>
                                                <div class="content">
                                                    <span>Mail Us:</span>
                                                    <a class="d-block text-decoration-none" href="mailto:ceo@sreesakthi.edu.in">ceo@sreesakthi.edu.in</a>
                                                </div>
                                            </div>
                                            <div class="information-card d-flex align-items-center">
                                                <div class="icon">
                                                    <i class="ri-calendar-2-line"></i>
                                                </div>
                                                <div class="content">
                                                    <span class="d-block">Opening Hours:</span>
                                                    <p>Mon - Sat: 09.00am to 18.00pm</p>
                                                </div>
                                            </div>
                                            <div class="information-card d-flex align-items-center">
                                                <div class="icon">
                                                    <i class="ri-map-pin-line"></i>
                                                </div>
                                                <div class="content">
                                                    <span class="d-block">Location:</span>
                                                    <p><a href="https://maps.app.goo.gl/7gM5WDt97yGBk5wbA" target="_blank">
                                                            Sree Sakthi Engineering College,
                                                            Ooty Main Road,
                                                            Karamadai,
                                                            Coimbatore-641104
                                                        </a>
                                                    </p>
                                                </div>
                                            </div>

                                            <!-- Reach Us Section -->
                                            <div class="reach-us-section">
                                                <div class="container text-center">
                                                    <h2 class="">Reach Us</h2>

                                                    <div class="reach-card">
                                                        <h3>By Train</h3>
                                                        <ul class="text-start">
                                                            <li><i class="fa-solid fa-train-subway"></i>Coimbatore Junction – 15 Kms from our College</li>
                                                            <li><i class="fa-solid fa-train-subway"></i>Mettupalayam Railway Station – 10 Kms from our College</li>
                                                            <li><i class="fa-solid fa-train-subway"></i>Karamadai Railway Station – 5 Kms from our College</li>
                                                        </ul>
                                                    </div>

                                                    <div class="reach-card">
                                                        <h3>By Flight</h3>
                                                        <ul class="text-start">
                                                            <li><i class="fa-solid fa-plane-departure"></i>Coimbatore International Airport (CJB) – 25 Kms from our College</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="contact-form">
                                            <div class="text-center">
                                                <h2 class="mb-3">Enquiry Form</h2>
                                            </div>
                                            <form>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <input type="text" required class="form-control" placeholder="Your name" pattern="[A-Za-z\s]+" oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '')">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <input type="tel" required class="form-control" placeholder="Your phone" pattern="[0-9]{10,13}" minlength="10" maxlength="13" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <input type="email" required class="form-control" placeholder="Your email" style="text-transform: lowercase;" oninput="this.value = this.value.toLowerCase();">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <input type="text" required class="form-control" placeholder="Your subject">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <textarea class="form-control textarea" placeholder="Your comments..."></textarea>
                                                </div>
                                                <button type="submit" class="default-btn border-0">
                                                    Send Message
                                                    <i class="flaticon-right-arrow"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- End Contact Area -->

                    </div>

                    <div class="col-md-4  order-md-1 order-0 mb-md-0 mb-3">
                        <div class="list-sec">
                            <h4 class="text-center">Reach Us</h4>
                            <div class="list-overview">
                                <ul>
                                    <li class="active"><a href="{{ route('contact-us') }}" >Reach Us</a></li>
                                    <li><a href="{{ route('students-grievance') }}" >Students Grievance Form</a></li>
                                    <li><a href="{{ route('faculty-grievance') }}" >Faculty Grievance Form</a></li>
                                    <li><a href="{{ route('parents-grievance') }}" >Parent’s Feedback Form</a></li>
                                    <li><a href="{{ route('alumni') }}" >Alumni Feedback</a></li>
                                    <li><a href="{{ route('employer-feedback') }}" >Employer Feedback Form</a></li>
                                    <li><a href="{{ route('students-academic-feedback') }}" >Students Academic Feedback Form</a></li>
                                    <li><a href="{{ route('aicte-feedback') }}" >AICTE Feedback</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>

 @endsection

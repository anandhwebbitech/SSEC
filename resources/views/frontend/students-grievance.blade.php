@extends('frontend.app')
 @section('content')


    <div id="smooth-scroll-js">


        <!-- Start Pages Banner Area -->

        <div class="pages-banner-area">
            <div class="container-wrapper">
                <div class="row">
                    <div class="col-lg-7">
                        <div class="pages-title">
                            <h2>Students Grievance Form</h2>
                            <ul class="list-unstyled ps-0 mb-0">
                                <li class="d-inline-block">
                                    <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                        Home
                                    </a>
                                </li>
                                <li class="d-inline-block">
                                    Students Grievance Form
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


        <div class="greviency">
            <div class="container-wrapper">
                <div class="row">
                    <div class="col-md-9">
                        <div class="form-section">
                            <p>
                                This Student Grievance Form provides guidance for students in following the grievance process
                                for academic and non-academic grievances, and complaints of unlawful discrimination or unfair treatment.
                                Use this form to document your grievance.
                            </p>

                            <label>Name of the Student</label>
                            <input type="text" name="student_name">

                            <label>Registration No.</label>
                            <input type="text" name="reg_no">

                            <label>Email address</label>
                            <input type="email" name="email">

                            <label>Mobile No.</label>
                            <input type="text" name="mobile">

                            <label>Gender</label>
                            <div class="radio-group">
                                <label><input type="radio" name="gender"> Male</label>
                                <label><input type="radio" name="gender"> Female</label>
                                <!-- <label><input type="radio" name="gender"> Transgender</label> -->
                            </div>

                            <label>Department</label>
                            <div class="radio-group">
                                <label><input type="radio" name="dept"> CSE</label>
                                <label><input type="radio" name="dept"> ECE</label>
                                <label><input type="radio" name="dept"> EEE</label>
                                <label><input type="radio" name="dept"> MECH</label>
                                <label><input type="radio" name="dept"> CIVIL</label>
                                <label><input type="radio" name="dept"> BIOTECH</label>
                                <label><input type="radio" name="dept"> MBA</label>
                                <label><input type="radio" name="dept"> MCA</label>
                                <label><input type="radio" name="dept"> IT</label>
                            </div>

                            <label>Year</label>
                            <div class="radio-group">
                                <label><input type="radio" name="year"> First Year</label>
                                <label><input type="radio" name="year"> Second Year</label>
                                <label><input type="radio" name="year"> Pre-Final Year</label>
                                <label><input type="radio" name="year"> Final Year</label>
                            </div>

                            <label>Grievance Column</label>
                            <textarea name="grievance"></textarea>
                            <small>Please explain your grievance in detail. Be as specific as possible.</small>

                            <label>Please indicate the type of grievance</label>
                            <div class="radio-group">
                                <label><input type="radio" name="grievance_type"> Academic</label>
                                <label><input type="radio" name="grievance_type"> Non-Academic</label>
                                <label><input type="radio" name="grievance_type"> Discrimination</label>
                            </div>

                            <label>Type the characters</label>
                            <div class="captcha">
                                <span>f g @ 5 m</span>
                                <input type="text" name="captcha">
                            </div>
                            <div class="text-center w-100 mt-4">
                                <a class="primary-btn me-2">SUBMIT</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="sidebar">
                            <h3>CONTACTS</h3>
                             <ul>
                                <li><a href="students-grievance.php">Students Grievance Form</a></li>
                                <li><a href="parents-grievance.php">Parents Feedback Form</a></li>
                                <li><a href="alumni.php">Alumni Feedback</a></li>
                                <li><a href="employer-feedback.php">Employer Feedback Form</a></li>
                                <li><a href="email-directory.php">Email Directory</a></li>
                                <li><a href="contact-us.php">Contact Us</a></li>
                            </ul>

                            <div class="admission-box">
                                <p>For Admissions contact:</p>
                                <span>+91 92445 04444</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>

 @endsection

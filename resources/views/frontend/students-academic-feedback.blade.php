@extends('frontend.app')
 @section('content')


    <div id="smooth-scroll-js">


        <!-- Start Pages Banner Area -->

        <div class="pages-banner-area">
            <div class="container-wrapper">
                <div class="row">
                    <div class="col-lg-7">
                        <div class="pages-title">
                            <h2>Students Academic Feedback Form</h2>
                            <ul class="list-unstyled ps-0 mb-0">
                                <li class="d-inline-block">
                                    <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                        Home
                                    </a>
                                </li>
                                <li class="d-inline-block">
                                    Students Academic Feedback Form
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
                                Students Academic Feedback Form <br>
                                Dear Students, kindly use this form to provide your valuable feedback on teaching, learning,
                                and overall academic experience. Your responses will help us improve the quality of education.
                            </p>

                            <!-- Student Information -->
                            <h3>Student Information</h3>

                            <label>Name of the Student</label>
                            <input type="text" name="student_name">

                            <label>Registration Number</label>
                            <input type="text" name="reg_no">

                            <label>Department</label>
                            <select name="department">
                                <option value="">-- Select Department --</option>
                                <option value="CSE">CSE</option>
                                <option value="ECE">ECE</option>
                                <option value="EEE">EEE</option>
                                <option value="MECH">MECH</option>
                                <option value="CIVIL">CIVIL</option>
                                <option value="IT">IT</option>
                                <option value="MBA">MBA</option>
                                <option value="MCA">MCA</option>
                                <option value="BIOTECH">Biotech</option>
                            </select>

                            <label>Year of Study</label>
                            <div class="radio-group">
                                <label><input type="radio" name="year"> First Year</label>
                                <label><input type="radio" name="year"> Second Year</label>
                                <label><input type="radio" name="year"> Third Year</label>
                                <label><input type="radio" name="year"> Final Year</label>
                            </div>

                            <!-- Feedback on Faculty -->
                            <h3>Feedback on Faculty</h3>

                            <label>Teaching Effectiveness</label>
                            <div class="radio-group">
                                <label><input type="radio" name="teaching_effectiveness"> Excellent</label>
                                <label><input type="radio" name="teaching_effectiveness"> Good</label>
                                <label><input type="radio" name="teaching_effectiveness"> Average</label>
                                <label><input type="radio" name="teaching_effectiveness"> Poor</label>
                            </div>

                            <label>Subject Knowledge</label>
                            <div class="radio-group">
                                <label><input type="radio" name="subject_knowledge"> Excellent</label>
                                <label><input type="radio" name="subject_knowledge"> Good</label>
                                <label><input type="radio" name="subject_knowledge"> Average</label>
                                <label><input type="radio" name="subject_knowledge"> Poor</label>
                            </div>

                            <label>Communication Skills</label>
                            <div class="radio-group">
                                <label><input type="radio" name="communication"> Excellent</label>
                                <label><input type="radio" name="communication"> Good</label>
                                <label><input type="radio" name="communication"> Average</label>
                                <label><input type="radio" name="communication"> Poor</label>
                            </div>

                            <label>Punctuality & Regularity</label>
                            <div class="radio-group">
                                <label><input type="radio" name="punctuality"> Excellent</label>
                                <label><input type="radio" name="punctuality"> Good</label>
                                <label><input type="radio" name="punctuality"> Average</label>
                                <label><input type="radio" name="punctuality"> Poor</label>
                            </div>

                            <label>Student Interaction & Guidance</label>
                            <div class="radio-group">
                                <label><input type="radio" name="interaction"> Excellent</label>
                                <label><input type="radio" name="interaction"> Good</label>
                                <label><input type="radio" name="interaction"> Average</label>
                                <label><input type="radio" name="interaction"> Poor</label>
                            </div>

                            <!-- Overall Feedback -->
                            <h3>Overall Academic Experience</h3>

                            <label>How do you rate your overall academic experience?</label>
                            <div class="radio-group">
                                <label><input type="radio" name="overall_experience"> Excellent</label>
                                <label><input type="radio" name="overall_experience"> Good</label>
                                <label><input type="radio" name="overall_experience"> Average</label>
                                <label><input type="radio" name="overall_experience"> Poor</label>
                            </div>

                            <label>Suggestions for Improvement</label>
                            <textarea name="suggestions"></textarea>

                            <!-- Captcha -->
                            <label>Type the characters</label>
                            <div class="captcha">
                                <img src="captcha.png" alt="CAPTCHA image" style="border:1px solid #ccc; padding:5px;">
                                <input type="text" name="captcha">
                            </div>

                            <!-- Submit Button -->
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

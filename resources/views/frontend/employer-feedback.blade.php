@extends('frontend.app')
 @section('content')


    <div id="smooth-scroll-js">


        <!-- Start Pages Banner Area -->

        <div class="pages-banner-area">
            <div class="container-wrapper">
                <div class="row">
                    <div class="col-lg-7">
                        <div class="pages-title">
                            <h2>Employer Feedback</h2>
                            <ul class="list-unstyled ps-0 mb-0">
                                <li class="d-inline-block">
                                    <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                        Home
                                    </a>
                                </li>
                                <li class="d-inline-block">
                                    Employer Feedback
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
                                Employee (SCT Alumni) Performance Review <br>
                                Dear Employer's, use this form to structure our alumni (your employee) performance evaluation process.
                            </p>

                            <!-- Reviewer Information -->
                            <h3>Reviewer Information</h3>

                            <label>Name of the Company</label>
                            <input type="text" name="company_name">

                            <label>Place / Location</label>
                            <input type="text" name="company_location">

                            <label>Name of the Reviewer</label>
                            <input type="text" name="reviewer_name">

                            <label>Designation</label>
                            <input type="text" name="reviewer_designation">

                            <!-- Alumni Information -->
                            <h3>Alumni Information</h3>

                            <label>Name of our Alumni</label>
                            <input type="text" name="alumni_name">

                            <label>Designation</label>
                            <input type="text" name="alumni_designation">

                            <!-- Performance Review -->
                            <h3>State your Review</h3>

                            <label>Honesty</label>
                            <div class="radio-group">
                                <label><input type="radio" name="honesty"> Excellent</label>
                                <label><input type="radio" name="honesty"> Good</label>
                                <label><input type="radio" name="honesty"> Fair</label>
                                <label><input type="radio" name="honesty"> Poor</label>
                            </div>

                            <label>Productivity</label>
                            <div class="radio-group">
                                <label><input type="radio" name="productivity"> Excellent</label>
                                <label><input type="radio" name="productivity"> Good</label>
                                <label><input type="radio" name="productivity"> Fair</label>
                                <label><input type="radio" name="productivity"> Poor</label>
                            </div>

                            <label>Work Quality</label>
                            <div class="radio-group">
                                <label><input type="radio" name="work_quality"> Excellent</label>
                                <label><input type="radio" name="work_quality"> Good</label>
                                <label><input type="radio" name="work_quality"> Fair</label>
                                <label><input type="radio" name="work_quality"> Poor</label>
                            </div>

                            <label>Technical Skills</label>
                            <div class="radio-group">
                                <label><input type="radio" name="technical_skills"> Excellent</label>
                                <label><input type="radio" name="technical_skills"> Good</label>
                                <label><input type="radio" name="technical_skills"> Fair</label>
                                <label><input type="radio" name="technical_skills"> Poor</label>
                            </div>

                            <label>Cooperation</label>
                            <div class="radio-group">
                                <label><input type="radio" name="cooperation"> Excellent</label>
                                <label><input type="radio" name="cooperation"> Good</label>
                                <label><input type="radio" name="cooperation"> Fair</label>
                                <label><input type="radio" name="cooperation"> Poor</label>
                            </div>

                            <label>Attitude</label>
                            <div class="radio-group">
                                <label><input type="radio" name="attitude"> Excellent</label>
                                <label><input type="radio" name="attitude"> Good</label>
                                <label><input type="radio" name="attitude"> Fair</label>
                                <label><input type="radio" name="attitude"> Poor</label>
                            </div>

                            <label>Working Relations</label>
                            <div class="radio-group">
                                <label><input type="radio" name="working_relations"> Excellent</label>
                                <label><input type="radio" name="working_relations"> Good</label>
                                <label><input type="radio" name="working_relations"> Fair</label>
                                <label><input type="radio" name="working_relations"> Poor</label>
                            </div>

                            <label>Creativity</label>
                            <div class="radio-group">
                                <label><input type="radio" name="creativity"> Excellent</label>
                                <label><input type="radio" name="creativity"> Good</label>
                                <label><input type="radio" name="creativity"> Fair</label>
                                <label><input type="radio" name="creativity"> Poor</label>
                            </div>

                            <label>Punctuality</label>
                            <div class="radio-group">
                                <label><input type="radio" name="punctuality"> Excellent</label>
                                <label><input type="radio" name="punctuality"> Good</label>
                                <label><input type="radio" name="punctuality"> Fair</label>
                                <label><input type="radio" name="punctuality"> Poor</label>
                            </div>

                            <label>Communication Skills</label>
                            <div class="radio-group">
                                <label><input type="radio" name="communication"> Excellent</label>
                                <label><input type="radio" name="communication"> Good</label>
                                <label><input type="radio" name="communication"> Fair</label>
                                <label><input type="radio" name="communication"> Poor</label>
                            </div>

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

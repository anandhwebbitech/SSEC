
@extends('frontend.app')
 @section('content')

    <div id="smooth-scroll-js">

        <!-- Start Pages Banner Area -->

        <div class="pages-banner-area">
            <div class="container-wrapper">
                <div class="row">
                    <div class="col-lg-7">
                        <div class="pages-title">
                            <h2>Email Directory</h2>
                            <ul class="list-unstyled ps-0 mb-0">
                                <li class="d-inline-block">
                                    <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                        Home
                                    </a>
                                </li>
                                <li class="d-inline-block">
                                    Email Directory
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
                        <div id="faculty_details" class="content-section w-100">

                            <h3 class="dept-title">Faculty list</h3>

                            <div class="my-4">

                                <div class="groups">

                                    <div>

                                        <table class="mt-4">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Contact Number</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>Mr. G. Silambarasan</td>
                                                    <td>silambarasan@example.com</td>
                                                    <td>9876543210</td>
                                                </tr>
                                                <tr>
                                                    <td>2</td>
                                                    <td>Mrs. S. Narmadha</td>
                                                    <td>narmadha@example.com</td>
                                                    <td>9876543211</td>
                                                </tr>
                                                <tr>
                                                    <td>3</td>
                                                    <td>Dr. M. Archana</td>
                                                    <td>archana@example.com</td>
                                                    <td>9876543212</td>
                                                </tr>
                                                <tr>
                                                    <td>4</td>
                                                    <td>Mrs. M. Nithya</td>
                                                    <td>nithya@example.com</td>
                                                    <td>9876543213</td>
                                                </tr>
                                                <tr>
                                                    <td>5</td>
                                                    <td>Mrs. R. Suganya</td>
                                                    <td>suganya@example.com</td>
                                                    <td>9876543214</td>
                                                </tr>
                                                <tr>
                                                    <td>6</td>
                                                    <td>Mr. Elayarasu</td>
                                                    <td>elayarasu@example.com</td>
                                                    <td>9876543215</td>
                                                </tr>
                                                <tr>
                                                    <td>7</td>
                                                    <td>Mr. N. Gokulnath</td>
                                                    <td>gokulnath@example.com</td>
                                                    <td>9876543216</td>
                                                </tr>
                                                <tr>
                                                    <td>8</td>
                                                    <td>Mr. M. Vigneshwaran</td>
                                                    <td>vigneshwaran@example.com</td>
                                                    <td>9876543217</td>
                                                </tr>
                                                <tr>
                                                    <td>9</td>
                                                    <td>Mr. P. Ranganathan</td>
                                                    <td>ranganathan@example.com</td>
                                                    <td>9876543218</td>
                                                </tr>
                                                <tr>
                                                    <td>10</td>
                                                    <td>Ms. S. P. PoojaShanmathi</td>
                                                    <td>pooja@example.com</td>
                                                    <td>9876543219</td>
                                                </tr>
                                                <tr>
                                                    <td>11</td>
                                                    <td>Ms. N. Yasmin</td>
                                                    <td>yasmin@example.com</td>
                                                    <td>9876543220</td>
                                                </tr>
                                                <tr>
                                                    <td>12</td>
                                                    <td>Mr. M. Rajkumar</td>
                                                    <td>rajkumar@example.com</td>
                                                    <td>9876543221</td>
                                                </tr>
                                            </tbody>
                                        </table> 
                                    </div>

                                </div>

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
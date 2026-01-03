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



    <div class="overiview-sec board-of-management ptb-30 mb-5">

        <div class="container-wrapper">

            <div class="row">

                <div class="col-md-8 order-md-0 order-1 ">

                    <!-- Governing Body Members -->

                    <h2 class="calendar-title">BOARD OF MANAGEMENT</h2>

                    <div class="committee-table p-3">

                        <div class="faculty-section">

                            <div class="row">

                                <div class="col-md-6 col-12">

                                    <div class="faculty-card">

                                        <img src="{{ asset('assets/img/new-images/facultys/bom/chairman.webp')}}" alt="Faculty 1">

                                        <div class="faculty-content">

                                            <h4>Shri. N. Dharmalingam</h4>

                                            <p>Chairman</p>

                                        </div>

                                    </div>

                                </div>

                                <div class="col-md-6 col-12">

                                    <div class="faculty-card">

                                        <img src="{{ asset('assets/img/new-images/facultys/bom/correspondent.webp')}}" alt="Faculty 2">

                                        <div class="faculty-content">

                                            <h4>Dr. S. Karthikeyan</h4>

                                            <p>Correspondent</p>

                                        </div>

                                    </div>

                                </div>

                                <div class="col-md-6 col-12">

                                    <div class="faculty-card">

                                        <img src="{{ asset('assets/img/new-images/facultys/bom/secretary.webp')}}" alt="Faculty 3">

                                        <div class="faculty-content">

                                            <h4>Smt. K. Punithavalli</h4>

                                            <p>Secretary</p>

                                        </div>

                                    </div>

                                </div>

                                <div class="col-md-6 col-12">

                                    <div class="faculty-card">

                                        <img src="{{ asset('assets/img/new-images/facultys/bom/murugan.jpg')}}" alt="Faculty 1">

                                        <div class="faculty-content">

                                            <h4>Shri. S. Murugan</h4>

                                            <p>Trustee</p>

                                        </div>

                                    </div>

                                </div>

                                <div class="col-md-6 col-12">

                                    <div class="faculty-card">

                                        <img src="{{ asset('assets/img/new-images/facultys/bom/savitri.webp')}}" alt="Faculty 2">

                                        <div class="faculty-content">

                                            <h4>Smt. D. Savithri</h4>

                                            <p>Trustee</p>

                                        </div>

                                    </div>

                                </div>

                                <div class="col-md-6 col-12">

                                    <div class="faculty-card">

                                        <img src="{{ asset('assets/img/new-images/facultys/bom/joint-correspondent.webp')}}" alt="Faculty 3">

                                        <div class="faculty-content">

                                            <h4>Mr.K.Akileshwaran</h4>

                                            <p>Joint Correspondent</p>

                                        </div>

                                    </div>

                                </div>



                                <div class="col-md-6 col-12">

                                    <div class="faculty-card">

                                        <img src="{{ asset('assets/img/new-images/facultys/bom/joint-secretary.webp')}}" alt="Faculty 3">

                                        <div class="faculty-content">

                                            <h4>Ms.V.Vidhya</h4>

                                            <p>Joint Secretary</p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- <div class="section governing-body main">

                            <h2>Board of Management</h2>

                            <p class="text text-justify">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Sapiente fugiat nisi corrupti repellendus dolorum eaque nemo culpa vitae architecto repudiandae quo quidem, fuga inventore veniam amet ipsam, magni officia aliquid. Lorem ipsum dolor sit amet consectetur adipisicing elit. Odit consequatur debitis cumque minus a. Aperiam at adipisci nihil neque! Odio quaerat animi ducimus sit quis autem, minima voluptate minus illo! Lorem ipsum dolor sit amet consectetur adipisicing elit. Quaerat rerum magni ipsam expedita, voluptates corporis non quasi suscipit ipsa dolore! Quae explicabo ullam cumque architecto obcaecati, dolores delectus maxime debitis.</p>

                            <table class="my-5">

                                <thead>

                                    <tr>

                                        <th>S.No.</th>

                                        <th>Name/Designation</th>

                                        <th>Address</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    <tr>

                                        <td data-label="S.No.">1</td>

                                        <td data-label="Name">Dr. Sai Prakash Leo Muthu Chairman / Trustee</td>

                                        <td data-label="Role">“Sai Bhavan”, No.31 B, Madley Road, T.Nagar, Chennai - 600017.</td>

                                    </tr>

                                    <tr>

                                        <td data-label="S.No.">2</td>

                                        <td data-label="Name"> Smt. J. Kalaiselvi Vice-Chairman / Trustee</td>

                                        <td data-label="Role">“Sai Bhavan”, No.31 B, Madley Road, T.Nagar, Chennai – 600017.</td>

                                    </tr>

                                    <tr>

                                        <td data-label="S.No.">3</td>
<li><a href="AICTE_Statutory.php">AICTE Statutory Committees</a></li> 
                                        <td data-label="Name"> Shri. A. Veeraiyan

                                            Secretary / Trustee</td>

                                        <td data-label="Role">No.1/159, Ottiampakkam Main Road, Sithalapakkam,

                                            Chennai – 600 073.</td>

                                    </tr>

                                    <tr>

                                        <td data-label="S.No.">4</td>

                                        <td data-label="Name"> Smt. J. Sharmila

                                            Treasurer / Trustee</td>

                                        <td data-label="Role">No.16, Krishna Street, T.Nagar, Chennai – 600 017.</td>

                                    </tr>

                                </tbody>

                            </table>

                        </div> -->



                    <!-- Patrons and Advisory Committee -->

                    <!-- <div class="section advisory-committee">

                            <h3>Governing Body Members</h3>

                            <table class="mb-5">

                                <thead>

                                    <tr>

                                        <th>S.No.</th>

                                        <th>Name</th>

                                        <th>Role</th>

                                        <th>Mail Id</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    <tr>

                                        <td data-label="S.No.">1</td>

                                        <td data-label="Name"> Ln. Dr. Sai Prakash LeoMuthu, B.Tech., MBA

                                            CEO / Managing Trustee

                                            Sairam Institutions</td>

                                        <td data-label="Role">Chairman</td>

                                        <td data-label="Contact">suresh@univ.edu</td>

                                    </tr>

                                    <tr>

                                        <td data-label="S.No.">2</td>

                                        <td data-label="Name">Dr.V. R. Giridev, Ph.D.,

                                            Dept. of Textile Technology

                                            Anna University

                                            Chennai – 600025</td>

                                        <td data-label="Role">Anna University Nominee</td>

                                        <td data-label="Contact">vrgiridev@yahoo.com</td>

                                    </tr>

                                    <tr>

                                        <td data-label="S.No.">3</td>

                                        <td data-label="Name">Prof. Dr. L. Mangaleswaran

                                            Associate Professor / Dept. of Civil Engineering

                                            Govt. College of Engineering, Srirangam</td>

                                        <td data-label="Role">State Government Nominee</td>

                                        <td data-label="Contact">iitmangal@yahoo.com</td>

                                    </tr>

                                    <tr>

                                        <td data-label="S.No.">4</td>

                                        <td data-label="Name">Mr. J. Sujith Kumar, MSW

                                            HR / Location Head, Infosys Ltd.,

                                            Chennai</td>

                                        <td data-label="Role">Member</td>

                                        <td data-label="Contact">sujith.hr@gmail.com</td>

                                    </tr>

                                </tbody>

                            </table>

                        </div> -->



                    <!-- Executive Committee -->



                    <!-- <div class="section executive-committee patrons mt-5">

                            <h3>Patrons and Advisory Committee</h3>

                            <div class="tp-grid my-4">

                                <div class="tp-card">

                                    <h4>Dr. T.C. Mohan</h4>

                                    <p>Former Vice-Chancellor,</p>

                                    <hr>

                                    <p>Annamalai University, Tamil Nadu</p>

                                </div>

                                <div class="tp-card">

                                    <h4>Dr.A.Kalanidhi</h4>

                                    <p>Vice-Chairman,</p>

                                    <hr>

                                    <p>Commonwealth Science and Technology Academy For Research (C-STAR)</p>

                                </div>

                            </div>

                        </div> -->



                    <!-- <div class="section executive-committee mt-5">

                            <h3>Executive Committee</h3>

                            <table>

                                <thead>

                                    <tr>

                                        <th>S.No.</th>

                                        <th>Name</th>

                                        <th>Designation</th>

                                    </tr>

                                </thead>



                                <tbody>

                                    <tr>

                                        <td data-label="S.No.">1</td>

                                        <td data-label="Name">Mr. Prakash Jain</td>

                                        <td data-label="Designation">President</td>

                                    </tr>

                                    <tr>

                                        <td data-label="S.No.">2</td>

                                        <td data-label="Name">Mrs. Anita George</td>

                                        <td data-label="Designation">Vice President</td>

                                    </tr>

                                    <tr>

                                        <td data-label="S.No.">3</td>

                                        <td data-label="Name">Mrs. Anita George</td>

                                        <td data-label="Designation">Vice President</td>

                                    </tr>

                                    <tr>

                                        <td data-label="S.No.">4</td>

                                        <td data-label="Name">Mrs. Anita George</td>

                                        <td data-label="Designation">Vice President</td>

                                    </tr>

                                </tbody>

                            </table>

                        </div> -->

                </div>



                <div class="col-md-4  order-md-1 order-0 mb-md-0 mb-3">

                    <div class="list-sec">

                        <h4 class="text-center">About Institute</h4>

                        <div class="list-overview">

                            <ul>

                                <li><a href="about.php">An Overview</a></li>

                                <li><a href="vision.php">Vision & Mission</a></li>

                                <li><a href="group-companies.php">Group of Companies</a></li>

                                <li><a href="core-values.php">Core Values</a></li>

                                <li><a href="chairman.php">Chairman’s Message</a></li>

                                <li><a href="correspondent.php">Correspondent Message</a></li>

                                <li><a href="pricipals-message.php">Principal’s Message</a></li>

                                <li><a href="ceo-message.php">CEO’s Message</a></li>

                                <li><a href="deans-message.php">Dean’s Message</a></li>

                                <li><a href="correspondent.php">Correspondent Message</a></li>

                                <li class="active"><a href="board-of-management.php">Board of Management</a></li>

                                <li><a href="mandatory.php">Mandatory Disclosure</a></li>

                                <li><a href="committee.php">Committee</a></li>

                                <li><a href="academic-calendar.php">Academic Calendar</a></li>

                                <li><a href="aicte.php">AICTE Statutory Committees</a></li>

                                <li><a href="administration.php">Administration</a></li>

                                <li><a href="organogram.php">Organogram </a></li>

                            </ul>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


</div>
@endsection
@extends('frontend.app')
 @section('content')

    <div id="smooth-scroll-js">


        <div class="pages-banner-area">

            <div class="container-wrapper">

                <div class="row">

                    <div class="col-lg-7">

                        <div class="pages-title">

                            <h2>Curriculam & Syllabus</h2>

                            <ul class="list-unstyled ps-0 mb-0">

                                <li class="d-inline-block">

                                    <a class="text-decoration-none"  href="{{ route('sakthiindex') }}">
                                        Home
                                    </a>
                                </li>

                                <li class="d-inline-block">
                                    Curriculam & Syllabus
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

        <div class="overiview-sec  ptb-30">
            <div class="container-wrapper">
                <div class="row">
                    <div class="col-md-8 order-md-0 order-1 ">
                        <div class="food-court">
                            <h3 class="spl-sub-title">Curriculam & Syllabus</h3>

                            <div id="vision" class="content-section">

                                <div class="adma-about-content">


                                    <!-- Tabs Navigation -->
                                    <div class="adma-tab-nav mb-4">
                                        <ul class="nav nav-tabs" id="admaTab" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link active" id="au-tab" data-bs-toggle="tab" data-bs-target="#au" type="button" role="tab">AU 2021</button>
                                            </li>

                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="ssec-tab" data-bs-toggle="tab" data-bs-target="#ssec" type="button" role="tab">SSEC 2024</button>
                                            </li>
                                        </ul>
                                    </div>

                                    <!-- Tabs Content -->
                                    <div class="tab-content" id="admaTabContent">
                                        <div class="tab-pane fade show active" id="au" role="tabpanel" aria-labelledby="au-tab">
                                            <div class="my-5">
                                                <div class="groups">
                                                    <div class="fees_structure ">
                                                        <table class="mt-4">
                                                            <thead>
                                                                <tr>
                                                                    <th>S.No</th>
                                                                    <th>Department</th>
                                                                    <th>Document</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>1</td>
                                                                    <td>B.E EEE</td>
                                                                    <td><a target="_blank" href="{{ asset('assets/documents/syllabus/B.E-EEE.pdf')}}">View</a></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>2</td>
                                                                    <td>B.E.CSE</td>
                                                                    <td><a target="_blank" href="{{ asset('assets/documents/syllabus/B.E.CSE.pdf')}}">View</a></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>3</td>
                                                                    <td>B.E.ECE</td>
                                                                    <td><a target="_blank" href="{{ asset('assets/documents/syllabus/B.E.ECE.pdf')}}">View</a></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>4</td>
                                                                    <td>B.E.Mech</td>
                                                                    <td><a target="_blank" href="{{ asset('assets/documents/syllabus/B.E.Mech.pdf')}}">View</a></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>5</td>
                                                                    <td>BE.Civil</td>
                                                                    <td><a target="_blank" href="{{ asset('assets/documents/syllabus/BE.Civil.pdf')}}">View</a></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="ssec" role="tabpanel" aria-labelledby="ssec-tab">
                                            <div class="my-5">
                                                <div class="groups">
                                                    <div class="fees_structure ">
                                                        <table class="mt-4">
                                                            <thead>
                                                                <tr>
                                                                    <th>S.No</th>
                                                                    <th>Department</th>
                                                                    <th>Document</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>1</td>
                                                                    <td>SSEC PG Regulation 2024</td>
                                                                    <td><a target="_blank" href="{{ asset('assets/documents/regulation/ssec-pg-regulation-2024.pdf')}}">View</a></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>2</td>
                                                                    <td>SSEC UG Regulation 2024</td>
                                                                    <td><a target="_blank" href="{{ asset('assets/documents/regulation/ssec-ug-regulation-2024.pdf')}}">View</a></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>

                    <div class="col-md-4  order-md-1 order-0 mb-md-0 mb-3">
                        <div class="list-sec">
                            <h4 class="text-center">COE Details</h4>
                            <div class="list-overview">
                                <ul>
                                    <li><a href="coe-profile.php">COE Profile</a></li>
                                    <li><a href="information-bullatien.php">Information Bullatien</a></li>
                                    <li><a href="core-team.php">Our Core Team</a></li>
                                    <li class="active"><a href="curriculm-syllabus.php">Curriculam & Syllabus</a></li>
                                    <li><a href="exam-shedule.php">Exam Shedules</a></li>
                                    <li><a href="javascript:void(0)">Result</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>


    </div>
@endsection
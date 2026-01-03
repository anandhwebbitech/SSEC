@extends('frontend.app')
@section('content')


<div class="pages-banner-area">
    <div class="container-wrapper">
        <div class="row">
            <div class="col-lg-7">
                <div class="pages-title">
                    <h2>Center of Excellence</h2>
                    <ul class="list-unstyled ps-0 mb-0">
                        <li class="d-inline-block">
                            <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                Home
                            </a>
                        </li>
                        <li class="d-inline-block">
                            Center of Excellence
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

<!-- Start Pages Banner Area -->
<div class="pt-60 pb-60">
    <div class="container-wrapper">
        <div class="department">
            <div class="clearfix">
                <div class="row">
                    <div class="col-md-8 col-12 order-md-0 order-1">
                        <div class="department-features">
                            <div id="overview" class="content-section w-100 active">
                                <div class="title">
                                    <h4 class="sub-title mb-3"><span><i class="ri-graduation-cap-line fs-5 me-2"></i></span>Overview</h4>
                                    <h2 class="d-flex align-items-center mt-3 mb-4">Center of Excellence – SSEC </h2>
                                    <p>The Center of Excellence (CoE) at SSEC is established to provide a state-of-the-art platform for advanced research, skill development, and technological innovation. It serves as a hub for fostering interdisciplinary learning, industry collaboration, and high-impact projects, enabling students and faculty to stay at the forefront of emerging trends and technologies.</p>
                                    <h5 class="mb-4">The CoE focuses on:</h5>
                                    <ul class="mission-list">
                                        <li><strong>Advanced Training:</strong> Equipping students and faculty with cutting-edge skills in specialized domains.</li>
                                        <li><strong>Research & Innovation:</strong> Encouraging high-quality research, prototype development, and innovative solutions.
                                        </li>
                                        <li><strong>Industry Collaboration:</strong> Partnering with leading organizations to bridge academic learning with practical, real-world applications.
                                        </li>
                                        <li><strong>Skill Enhancement Programs:</strong> Conducting workshops, seminars, and certification courses to develop professional competence.
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div id="vision" class="content-section">
                                <div class="adma-about-content">
                                    <div class="title mt-5">
                                        <h2 class="d-flex align-items-center section-title">
                                            Guiding Our Purpose
                                        </h2>
                                    </div>
                                    <!-- Tabs Navigation -->
                                    <div class="adma-tab-nav mb-4">
                                        <ul class="nav nav-tabs" id="admaTab" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link active" id="vission-tab" data-bs-toggle="tab" data-bs-target="#vission" type="button" role="tab">Our Vision</button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="mission-tab" data-bs-toggle="tab" data-bs-target="#mission" type="button" role="tab">Our Mission</button>
                                            </li>
                                        </ul>
                                    </div>

                                    <!-- Tabs Content -->

                                    <div class="tab-content" id="admaTabContent">

                                        <div class="tab-pane fade show active" id="vission" role="tabpanel" aria-labelledby="vission-tab">

                                            <div class="row">

                                                <div class="col-12 ">

                                                    <div class="adma-about-card main">

                                                        <h3 class="d-flex align-items-center mb-4">

                                                            <i class="flaticon-globe-1"></i> Our Vision

                                                        </h3>

                                                        <p>To emerge as a recognized center for technological excellence, innovation, and industry-oriented research that prepares students to excel in a global environment.
                                                        </p>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                        <div class="tab-pane fade" id="mission" role="tabpanel" aria-labelledby="mission-tab">

                                            <div class="row">

                                                <div class="adma-about-card">

                                                    <h3 class="d-flex align-items-center">

                                                        <i class="flaticon-trophy"></i> Our Mission

                                                    </h3>

                                                    <ul class="mission-list">

                                                        <li>Provide an advanced learning ecosystem with world-class infrastructure and resources.
                                                        </li>

                                                        <li>Foster innovation, creativity, and entrepreneurship among students and faculty.
                                                        </li>

                                                        <li>Promote collaboration with industry, academia, and research organizations for practical exposure and impactful outcomes.
                                                        </li>

                                                        <li>Nurture talent to meet evolving technological challenges and professional standards.
                                                        </li>
                                                    </ul>

                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>
                            <div id="objectives" class="content-section">
                                <h3 class="spl-sub-title">Objectives</h3>
                                <p>Facilitate hands-on training, workshops, and research projects in specialized domains.</p>
                                <p>Encourage interdisciplinary and industry-oriented research initiatives.
                                </p>
                                <p>Create a platform for students to develop innovative solutions, start-ups, and entrepreneurial ventures.
                                </p>
                                <p>Strengthen partnerships with national and international organizations to enhance knowledge exchange and practical learning.
                                </p>
                            </div>
                            <div id="cse" class="content-section w-100">
                                <h4 class="spl-sub-title mb-3"><span><i class="ri-graduation-cap-line fs-5 me-2"></i></span>CSE</h4>
                                <div class="my-5">
                                    <div class="groups">
                                        <div class="fees_structure ">
                                            <table class="mt-4">
                                                <thead>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Report</th>
                                                        <th>Document</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>C-DAC Final report ED</td>
                                                        <td><a target="_blank" href="{{ asset('assets/documents/coe/cse/C-DAC-final-report-ED.pdf')}}">View</a></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="eee" class="content-section w-100">
                                <h4 class="spl-sub-title mb-3"><span><i class="ri-graduation-cap-line fs-5 me-2"></i></span>EEE</h4>
                                <div class="my-5">
                                    <div class="groups">
                                        <div class="fees_structure ">
                                            <table class="mt-4">
                                                <thead>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Report</th>
                                                        <th>Document</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>Fuji Electric Centre Excellence EEE</td>
                                                        <td><a target="_blank" href="assets/documents/coe/eee/fuji-electric-centre-excellence-EEE.docx">View</a></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="iit" class="content-section w-100">
                                <h4 class="spl-sub-title mb-3"><span><i class="ri-graduation-cap-line fs-5 me-2"></i></span>IIT Bombay</h4>
                                <div class="my-5">
                                    <div class="groups">
                                        <div class="fees_structure">
                                            <table class="mt-4">
                                                <thead>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Report</th>
                                                        <th>Document</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>IIT BOMBAY ONE PAGE</td>
                                                        <td><a target="_blank" href="{{ asset('assets/documents/coe/iit/IIT-bombay.docx')}}">View</a></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="oracle_acedemy" class="content-section w-100">
                                <h4 class="spl-sub-title mb-3"><span><i class="ri-graduation-cap-line fs-5 me-2"></i></span>Oracle Acedemy</h4>
                                <div class="my-5">
                                    <div class="groups">
                                        <div class="fees_structure">
                                            <table class="mt-4">
                                                <thead>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Report</th>
                                                        <th>Document</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>Oracle Acedemy</td>
                                                        <td><a target="_blank" href="{{ asset('assets/documents/coe/oracle/oracle-acedemy.docx')}}">View</a></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <h3 class="spl-sub-title">Photo Gallery</h3>
                                <div class="gallery-images">
                                    <div class="gallery">
                                        <div class="row">
                                            <div class="col-lg-4 col-md-6 col-12">
                                                <img class="w-100 m-auto mb-3 mx-2" src="{{ asset('assets/documents/coe/oracle/1.jpeg')}}" alt="Image 1" onclick="openLightbox(this)">
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-12">
                                                <img class="w-100 m-auto mb-3 mx-2" src="{{ asset('assets/documents/coe/oracle/2.jpeg')}}" alt="Image 2" onclick="openLightbox(this)">
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-12">
                                                <img class="w-100 m-auto mb-3 mx-2" src="{{ asset('assets/documents/coe/oracle/4.jpeg')}}" alt="Image 4" onclick="openLightbox(this)">
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-12">
                                                <img class="w-100 m-auto mb-3 mx-2" src="{{ asset('assets/documents/coe/oracle/6.jpeg')}}" alt="Image 6" onclick="openLightbox(this)">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-12 order-md-1 order-0 mb-md-0 mb-3">
                        <div class="list-sec">
                            <h4 class="text-center">Center of Excellence</h4>
                            <ul id="menu-list">
                                <li class="active"><a onclick="showSection('overview')">Overview</a></li>
                                <!-- <li><a onclick="showSection('vision')">Vision & Mission</a></li>
                                    <li><a onclick="showSection('objectives')">Objectives</a></li> -->
                                <li><a onclick="showSection('cse')">CSE</a></li>
                                <li><a onclick="showSection('eee')">EEE</a></li>
                                <li><a onclick="showSection('iit')">IIT Bombay</a></li>
                                <li><a onclick="showSection('oracle_acedemy')">Oracle Academy</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
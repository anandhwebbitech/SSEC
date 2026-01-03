 @extends('frontend.app')
 @section('content')



    <div class="pages-banner-area">

        <div class="container-wrapper">

            <div class="row">

                <div class="col-lg-7">

                    <div class="pages-title">

                        <h2>NBA</h2>

                        <ul class="list-unstyled ps-0 mb-0">
                            <li class="d-inline-block">
                                <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                    Home
                                </a>
                            </li>

                            <li class="d-inline-block">
                                National Board of Accreditation (NBA)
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

    <!-- Start Pages Banner Area -->

    <div class="pt-60 pb-60">

        <div class="container-wrapper">
            <div class="department">
                <div class="clearfix">
                    <div class="row">
                        <div class="col-md-8 col-12 order-md-0 order-1">
                            <div class="department-features">
                                <div id="overview" class="content-section active">
                                    <h3 class="mb-3">National Board of Accreditation (NBA)</h3>
                                    <div class="paragraph">
                                        <p class="text-justify">The <b>National Board of Accreditation (NBA)</b>, established in <b>1994</b>, aims to evaluate and ensure the qualitative competence of programs offered by technical institutions across the country. In alignment with this national quality initiative, <b>Sree Sakthi Engineering College (SSEC)</b> has adopted systematic quality assurance practices to meet and exceed the standards set by NBA.</p>
                                        <p>Demonstrating its commitment to academic excellence and continuous improvement, SSEC has submitted the Self-Assessment Reports (SAR) for accreditation of its key undergraduate programs — Electronics and Communication Engineering (ECE), Electrical and Electronics Engineering (EEE), Mechanical Engineering, and Civil Engineering. This milestone reflects SSEC’s ongoing dedication to providing outcome-based education and aligning its programs with globally recognized quality benchmarks.
                                        </p>
                                    </div>
                                </div>

                                <div id="others" class="content-section active  w-100">
                                    <h3 class="mb-3">Added in Future</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-12  order-md-1 order-0 mb-md-0 mb-3">
                            <div class="list-sec">
                                <h4 class="text-center">Section of NBA</h4>
                                <ul id="menu-list">
                                    <li class="active"><a onclick="showSection('overview')">Overview</a></li>
                                    <li><a onclick="showSection('others')">Others</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

  @endsection

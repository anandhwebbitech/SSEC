 @extends('frontend.app')
 @section('content')



    <div class="pages-banner-area">

        <div class="container-wrapper">

            <div class="row">

                <div class="col-lg-7">

                    <div class="pages-title">

                        <h2>NIRF</h2>

                        <ul class="list-unstyled ps-0 mb-0">
                            <li class="d-inline-block">
                                <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                    Home
                                </a>
                            </li>

                            <li class="d-inline-block">
                                NIRF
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

                                    <h3 class="mb-3">National Institutional Ranking Framework (NIRF)</h3>

                                    <div class="paragraph">
                                        <p class="text-justify">The <b>National Institutional Ranking Framework (NIRF)</b> was launched by the <b>Ministry of Human Resource Development on 29 September 2015</b> to assess and rank higher education institutions across India. The ranking system evaluates institutions based on five key parameters: </p>
                                        <ul class="star-list">
                                            <li>Teaching, Learning, and Resources</li>
                                            <li>Research and Professional Practices</li>
                                            <li>Graduation Outcomes</li>
                                            <li>Outreach and Inclusivity</li>
                                            <li>Perception</li>
                                        </ul>
                                        <p>In alignment with these national benchmarks, <b>Sree Sakthi Engineering College (SSEC)</b> actively participates in the NIRF ranking process. The institution continuously strives to strengthen its academic ecosystem, research culture, and student outcomes, positioning itself as a progressive center of excellence committed to holistic education and quality improvement.
                                        </p>
                                    </div>

                                </div>
                                <div id="report" class="content-section w-100">
                                    <h3 class="mb-3">Report – NIRF pdf </h3>
                                    <div class="groups">
                                        <div class="fees_structure">
                                            <table class="mt-4" border="1" cellspacing="0" cellpadding="8" style="width:100%; border-collapse:collapse; text-align:center;">
                                                <thead>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Year</th>
                                                        <th>Brochure</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>NIRF 2025</td>
                                                        <td>
                                                            <a href="assets/documents/iqac/NIRF.pdf" target="_blank"> <i class="fa-solid fa-eye"></i> PDF </a>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-12  order-md-1 order-0 mb-md-0 mb-3">
                            <div class="list-sec">
                                <h4 class="text-center">Section of NIRF</h4>
                                <ul id="menu-list">
                                    <li class="active"><a onclick="showSection('overview')">Overview</a></li>
                                    <li><a onclick="showSection('report')">Report – nirf pdf</a></li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

   @endsection

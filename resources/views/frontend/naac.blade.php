 @extends('frontend.app')
 @section('content')

    <div id="smooth-scroll-js">


        <div class="pages-banner-area">

            <div class="container-wrapper">

                <div class="row">

                    <div class="col-lg-7">

                        <div class="pages-title">

                            <h2>NAAC</h2>

                            <ul class="list-unstyled ps-0 mb-0">

                                <li class="d-inline-block">

                                    <a class="text-decoration-none" href="{{ route('sakthiindex') }}">

                                        Home

                                    </a>

                                </li>

                                <li class="d-inline-block">

                                    NAAC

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


        <div class="pt-60 pb-60">

            <div class="container-wrapper">

                <div class="department">

                    <div class="clearfix">

                        <div class="row">

                            <div class="col-md-8 col-12 order-md-0 order-1">
                                <div class="department-features">
                                    <div id="overview" class="content-section active">
                                        <h3 class="mb-3">NAAC Accreditation</h3>
                                        <p class="text-justify">The National Assessment and Accreditation Council (NAAC) provides a robust framework for institutions to plan, implement, and sustain quality initiatives on a continuous basis. Embracing this vision, <b>Sree Sakthi Engineering College (SSEC)</b> has adopted a systematic approach to ensure quality enhancement and assurance across all its academic and administrative functions.
                                        </p>
                                        <p class="text-justify">Reflecting its commitment to excellence, Sree Sakthi Engineering College has been <b>accredited with a B++ Grade</b> by NAAC. This recognition underscores the institution’s ongoing efforts toward maintaining academic quality, fostering innovation, and delivering value-driven education that contributes meaningfully to students’ success and societal development.
                                        </p>
                                        <ul class="mission-list">
                                            <li>NAAC 2021 – 2022</li>
                                            <li>NAAC 2022 – 2023</li>
                                            <li>NAAC 2023 – 2024</li>
                                        </ul>
                                    </div>

                                    <div id="overview" class="content-section active">

                                    </div>

                                    <div id="naac_ssr" class="content-section w-100">
                                        <div class="">
                                            <h4 class="spl-sub-title mt-3">NAAC SSR</h4>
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
                                                                <td>NAAC - SSEC (2017)</td>
                                                                <td>
                                                                    <a href="assets/documents/ssr/NAAC_SSEC_2017.pdf" target="_blank"> <i class="fa-solid fa-eye"></i> PDF </a>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>2</td>
                                                                <td>NAAC - SSEC (2021)</td>
                                                                <td>
                                                                    <a href="assets/documents/ssr/NAAC_SSEC_2021.pdf" target="_blank"> <i class="fa-solid fa-eye"></i> PDF </a>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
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
                                        <li><a onclick="showSection('certificate')">NAAC certificate</a></li>
                                        <li><a href="{{ route('naac-21') }}">Naac 2021 - 2022</a></li>
                                        <li><a href="{{ route('naac-22') }}">Naac 2022 - 2023</a></li>
                                        <li><a href="{{ route('naac-23') }}">Naac 2023 - 2024</a></li>
                                        <li><a onclick="showSection('naac_ssr')">Naac SSR</a></li>
                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>



    </div>
 @endsection

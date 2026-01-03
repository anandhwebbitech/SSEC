@extends('frontend.app')
 @section('content')

    <div id="smooth-scroll-js">


        <div class="pages-banner-area">

            <div class="container-wrapper">

                <div class="row">

                    <div class="col-lg-7">

                        <div class="pages-title">

                            <h2>Exam Schedules</h2>

                            <ul class="list-unstyled ps-0 mb-0">

                                <li class="d-inline-block">

                                    <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                        Home
                                    </a>
                                </li>

                                <li class="d-inline-block">
                                    Exam Schedules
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

        <div class="overiview-sec  ptb-30">
            <div class="container-wrapper">
                <div class="row">
                    <div class="col-md-8 order-md-0 order-1 ">
                        <div class="food-court">
                            <h3 class="spl-sub-title">End Semester Examination schedule - Nov/Dec 2025</h3>
                            <div class="my-5">
                                <!-- <div class="groups">
                                    <div class="fees_structure ">
                                        <table class="mt-4">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Year</th>
                                                    <th>Document</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>Schedule of MSE-I_August 2025_II, III and IV year (1)</td>
                                                    <td><a target="_blank" href="assets/documents/coe/1.pdf">View</a></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div> -->
                                <div class="groups">
                                    <div class="fees_structure ">
                                        <table class="mt-4">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Year</th>
                                                    <th>Document</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>I YEAR_BATCH 2024-28_ESE_TT</td>
                                                    <td><a target="_blank" href="assets/documents/research/I-YEAR_BATCH 2024-28_ESE_TT.pdf">View</a></td>
                                                </tr>
                                                 <tr>
                                                    <td>2</td>
                                                    <td>II YEAR_BATCH 2024-28_ESE_TT</td>
                                                    <td><a target="_blank" href="assets/documents/research/II-YEAR_BATCH 2024-28_ESE_TT.pdf">View</a></td>
                                                </tr>
                                                 <tr>
                                                    <td>3</td>
                                                    <td>IV YEAR_BATCH_2022-26 & III YEAR_BATCH_2023-27_ESE_TT</td>
                                                    <td><a target="_blank" href="assets/documents/research/IV-YEAR_BATCH_2022-26 & III YEAR_BATCH_2023-27_ESE_TT.pdf">View</a></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 order-md-1 order-0 mb-md-0 mb-3">
                        @include('frontend.coe-details')

                    </div>

                </div>
            </div>
        </div>


    </div>
 @endsection

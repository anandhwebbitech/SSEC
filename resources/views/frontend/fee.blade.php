@extends('frontend.app')
 @section('content')

    <div class="pages-banner-area">
        <div class="container-wrapper">
            <div class="row">
                <div class="col-lg-7">
                    <div class="pages-title">
                        <h2>Fees Structure</h2>
                        <ul class="list-unstyled ps-0 mb-0">
                            <li class="d-inline-block">
                                <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                    Home
                                </a>
                            </li>
                            <li class="d-inline-block">
                                Fees Structure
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

                        <div class="col-md-8 col-12 order-md-0 order-1 ">
                            <div class="department-features">
                                <div id="lab_facilities" class="content-section active w-100">

                                    <div class="">
                                        <h4 class="spl-sub-title mt-3">Provisional Fees Structure - Engineering</h4>
                                        <div class="groups">
                                            <div class="fees_structure">
                                                <table class="mt-4" border="1" cellspacing="0" cellpadding="8" style="width:100%; border-collapse:collapse; text-align:center;">
                                                    <thead>
                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Details</th>
                                                            <th>Brochure</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>I Year B.E./B.Tech</td>
                                                            <td rowspan="4" style="vertical-align:middle;">
                                                                <a href="assets/documents/fees-engineering.pdf" target="_blank">
                                                                    <i class="fa-solid fa-eye"></i> PDF
                                                                </a>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>2</td>
                                                            <td>II Year B.E./B.Tech</td>
                                                        </tr>
                                                        <tr>
                                                            <td>3</td>
                                                            <td>III Year B.E./B.Tech</td>
                                                        </tr>
                                                        <tr>
                                                            <td>4</td>
                                                            <td>IV Year B.E./B.Tech</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="mt-5">
                                        <h4 class="spl-sub-title mt-3">Provisional Fees Structure - Diploma </h4>
                                        <div class="groups">
                                            <div class="fees_structure">
                                                <table class="mt-4" border="1" cellspacing="0" cellpadding="8" style="width:100%; border-collapse:collapse; text-align:center;">
                                                    <thead>
                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Details</th>
                                                            <th>Download</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>I Year B.E./B.Tech</td>
                                                            <td rowspan="2" style="vertical-align:middle;">
                                                                <a href="assets/documents/fees-diploma.pdf" target="_blank">
                                                                    <i class="fa-solid fa-eye"></i> PDF
                                                                </a>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>2</td>
                                                            <td>II Year B.E./B.Tech</td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="mt-5">
                                        <h4 class="spl-sub-title mt-3">Doctoral / Research Degrees </h4>
                                        <div class="groups">
                                            <div class="fees_structure">
                                                <table class="mt-4">
                                                    <thead>
                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Details</th>
                                                            <th>Download</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>I Year B.E./B.Tech</td>
                                                            <td><a href="assets/documents/acedemic-calendar-2025-2026.pdf" target="_blank" class=""><i class="fa-solid fa-eye"></i> PDF</a></td>
                                                        </tr>
                                                        <tr>
                                                            <td>2</td>
                                                            <td>II Year B.E./B.Tech</td>
                                                            <td><a href="assets/documents/acedemic-calendar-2025-2026.pdf" target="_blank" class=""><i class="fa-solid fa-eye"></i> PDF</a></td>
                                                        </tr>
                                                        <tr>
                                                            <td>3</td>
                                                            <td>III Year B.E./B.Tech</td>
                                                            <td><a href="assets/documents/acedemic-calendar-2025-2026.pdf" target="_blank" class=""><i class="fa-solid fa-eye"></i> PDF</a></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div> -->
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-12 order-md-1 order-0 mb-md-0 mb-3">
                            @include('frontend.admissioninformation')

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

 @endsection

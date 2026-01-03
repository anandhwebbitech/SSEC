@extends('frontend.app')
 @section('content')


    <div class="pages-banner-area">
        <div class="container-wrapper">
            <div class="row">
                <div class="col-lg-7">
                    <div class="pages-title">
                        <h2>IQAC</h2>
                        <ul class="list-unstyled ps-0 mb-0">
                            <li class="d-inline-block">
                                <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                    Home
                                </a>
                            </li>
                            <li class="d-inline-block">
                                INTERNAL QUALITY ASSURANCE CELL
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
    <div class="pt-60 pb-60 aicte-committe">
        <div class="container-wrapper">
            <div class="department">
                <div class="clearfix">
                    <div class="row">
                        <div class="col-md-8 col-12 order-md-0 order-1 ">
                            <div class="department-features">
                                <div id="overview" class="content-section active w-100">
                                    <div class="">
                                        <h4 class="spl-sub-title mt-3">INTERNAL QUALITY ASSURANCE CELL</h4>
                                        <p class="text-indent-40">In compliance of directives of All India council for Technical Education, New Delhi, being the principal of this institution hereby constitutes a standing committee known as NAAC/NBA COMMITTEE comprising the following.</p>
                                        <div class="groups">
                                            <div class="fees_structure">
                                                <table class="mt-4">
                                                    <thead>
                                                        <tr>
                                                            <th>S. No.</th>
                                                            <th>Name</th>
                                                            <th>Position</th>
                                                            <th>Designation</th>
                                                            <th>Department</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>Dr. G. Jayaprakash</td>
                                                            <td>Chairman</td>
                                                            <td>Principal</td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td>2</td>
                                                            <td>Mr. N. Prasannan</td>
                                                            <td>Member</td>
                                                            <td>CEO</td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td>3</td>
                                                            <td>Ms. P. Malarvizhi</td>
                                                            <td>Member</td>
                                                            <td>Dean</td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td>4</td>
                                                            <td>Dr. R. Deepa</td>
                                                            <td>Member</td>
                                                            <td>Head / IQAC</td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td>5</td>
                                                            <td>Mrs. K. Gayathree</td>
                                                            <td>Member</td>
                                                            <td>Coordinator</td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td>6</td>
                                                            <td>Mrs. G. Bharani</td>
                                                            <td>Member</td>
                                                            <td>Coordinator</td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td>7</td>
                                                            <td>Ms. J. Sworna Jo Lija</td>
                                                            <td>Member</td>
                                                            <td>Assistant Professor</td>
                                                            <td>ECE</td>
                                                        </tr>
                                                        <tr>
                                                            <td>8</td>
                                                            <td>Mr. N. Vellingiri</td>
                                                            <td>Member</td>
                                                            <td>Assistant Professor</td>
                                                            <td>Civil</td>
                                                        </tr>
                                                        <tr>
                                                            <td>9</td>
                                                            <td>Mrs. J. Jayasathya</td>
                                                            <td>Member</td>
                                                            <td>Assistant Professor</td>
                                                            <td>EEE</td>
                                                        </tr>
                                                        <tr>
                                                            <td>10</td>
                                                            <td>Mr. R. Shivashankar</td>
                                                            <td>Member</td>
                                                            <td>Assistant Professor</td>
                                                            <td>Mech</td>
                                                        </tr>
                                                        <tr>
                                                            <td>11</td>
                                                            <td>Mr. K. Sureshkumar</td>
                                                            <td>Member</td>
                                                            <td>Assistant Professor</td>
                                                            <td>S&H</td>
                                                        </tr>
                                                        <tr>
                                                            <td>12</td>
                                                            <td>Mrs. P. Prema</td>
                                                            <td>Member</td>
                                                            <td>Assistant Professor</td>
                                                            <td>CSE</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-12 aicte_lis order-md-1 order-0 mb-md-0 mb-3">
                            @include('frontend.AICTE-our-commitees')

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@extends('frontend.app')
 @section('content')


    <div class="pages-banner-area">

        <div class="container-wrapper">

            <div class="row">

                <div class="col-lg-7">

                    <div class="pages-title">

                        <h2>Grievance Redressal Mechanism</h2>

                        <ul class="list-unstyled ps-0 mb-0">
                            <li class="d-inline-block">
                                <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                    Home
                                </a>
                            </li>

                            <li class="d-inline-block">
                                Grievance Redressal Mechanism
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
                                        <h4 class="spl-sub-title mt-3">Grievance Redressal Mechanism</h4>
                                        <div class="groups">
                                            <div class="fees_structure">
                                                <table class="mt-4">
                                                    <thead>
                                                        <tr>
                                                            <th>S. No.</th>
                                                            <th>Name</th>
                                                            <th>Position</th>
                                                            <th>Designation</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>Dr. G. Jayaprakash</td>
                                                            <td>Chairman</td>
                                                            <td>Principal</td>
                                                        </tr>
                                                        <tr>
                                                            <td>2</td>
                                                            <td>Mr. N. Prasannan</td>
                                                            <td>Member</td>
                                                            <td>CEO</td>
                                                        </tr>
                                                        <tr>
                                                            <td>3</td>
                                                            <td>Mrs. P. Malarvizhi</td>
                                                            <td>Member</td>
                                                            <td>Dean</td>
                                                        </tr>
                                                        <tr>
                                                            <td>4</td>
                                                            <td>Dr. Saravanan P</td>
                                                            <td>Member</td>
                                                            <td>Professor</td>
                                                        </tr>
                                                        <tr>
                                                            <td>5</td>
                                                            <td>Dr. Saravanan S</td>
                                                            <td>Member</td>
                                                            <td>Professor</td>
                                                        </tr>
                                                        <tr>
                                                            <td>6</td>
                                                            <td>Dr. Karthikayen M</td>
                                                            <td>Member</td>
                                                            <td>Professor</td>
                                                        </tr>
                                                        <tr>
                                                            <td>7</td>
                                                            <td>Dr. S. Poornima</td>
                                                            <td>Member</td>
                                                            <td>Professor</td>
                                                        </tr>
                                                        <tr>
                                                            <td>8</td>
                                                            <td>Mr. D. Sachin Kumar</td>
                                                            <td>Member</td>
                                                            <td>Assistant Professor</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-12 aicte_list order-md-1 order-0 mb-md-0 mb-3">
                            @include('frontend.AICTE-our-commitees')
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
    
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const tableContainer = document.querySelector(".groups div:first-child");

            tableContainer.addEventListener("wheel", function(e) {
                const atTop = tableContainer.scrollTop === 0;
                const atBottom = tableContainer.scrollHeight - tableContainer.scrollTop === tableContainer.clientHeight;

                if ((atTop && e.deltaY < 0) || (atBottom && e.deltaY > 0)) {
                    // Allow page scroll
                    e.preventDefault();
                    window.scrollBy({
                        top: e.deltaY,
                        behavior: "auto"
                    });
                }
            }, {
                passive: false
            });
        });
    </script>

@endsection
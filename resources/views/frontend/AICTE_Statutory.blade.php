@extends('frontend.app')
 @section('content')



    <div class="pages-banner-area">

        <div class="container-wrapper">

            <div class="row">

                <div class="col-lg-7">

                    <div class="pages-title">

                        <h2>AICTE Committee Details</h2>

                        <ul class="list-unstyled ps-0 mb-0">
                            <li class="d-inline-block">
                                <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                    Home
                                </a>
                            </li>

                            <li class="d-inline-block">
                                AICTE Committee Details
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

    <div class="pt-60 pb-60 aicte-committe">
        <div class="container-wrapper">
            <div class="department">
                <div class="clearfix">
                    <div class="row">

                        <div class="col-md-8 col-12 order-md-0 order-1 ">
                            <div class="department-features">
                                <div id="overview" class="content-section active w-100">
                                    <div class="">
                                        <h4 class="spl-sub-title mt-3">ANTI RAGGING COMMITTEE</h4>
                                        <p class="text-indent-40">In compliance of directives of All India council for Technical Education, New Delhi, being the principal of this institution hereby constitutes a standing committee known as ANTI RAGGING COMMITTEE comprising the following.</p>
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
                                                            <td>Mrs. Malarvizhi P</td>
                                                            <td>Member</td>
                                                            <td>Dean</td>
                                                        </tr>
                                                        <tr>
                                                            <td>4</td>
                                                            <td>Mr. Karthikeyan M</td>
                                                            <td>Member</td>
                                                            <td>HOD / ECE</td>
                                                        </tr>
                                                        <tr>
                                                            <td>5</td>
                                                            <td>Mr. Saravana P</td>
                                                            <td>Member</td>
                                                            <td>HOD / EEE</td>
                                                        </tr>
                                                        <tr>
                                                            <td>6</td>
                                                            <td>Mr. P. Rajesh Kannan</td>
                                                            <td>Member</td>
                                                            <td>Police Inspector</td>
                                                        </tr>
                                                        <tr>
                                                            <td>7</td>
                                                            <td>Mr. Babu</td>
                                                            <td>Member</td>
                                                            <td>Media</td>
                                                        </tr>
                                                        <tr>
                                                            <td>8</td>
                                                            <td>Mr. Chevel</td>
                                                            <td>Member</td>
                                                            <td>NGO</td>
                                                        </tr>
                                                        <tr>
                                                            <td>9</td>
                                                            <td>Mr. Kalyan Kumar</td>
                                                            <td>Member</td>
                                                            <td>Non Teaching</td>
                                                        </tr>
                                                        <tr>
                                                            <td>10</td>
                                                            <td>Mr. Shanthanu J</td>
                                                            <td>Member</td>
                                                            <td>Student</td>
                                                        </tr>
                                                        <tr>
                                                            <td>11</td>
                                                            <td>Ms. Akshaya</td>
                                                            <td>Member</td>
                                                            <td>Student</td>
                                                        </tr>
                                                        <tr>
                                                            <td>12</td>
                                                            <td>Mr. Nagarajan N</td>
                                                            <td>Member</td>
                                                            <td>Parents</td>
                                                        </tr>
                                                        <tr>
                                                            <td>13</td>
                                                            <td>Mr. Vetrivel S</td>
                                                            <td>Member</td>
                                                            <td>Parents</td>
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
                            <!--  -->
                            <!-- Include -->
                                @include('frontend.AICTE-our-commitees')
                            <!--  -->
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>



@endsection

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

</body>



</html>
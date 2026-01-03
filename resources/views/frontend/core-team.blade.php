@extends('frontend.app')
 @section('content')

    <div id="smooth-scroll-js">


        <div class="pages-banner-area">

            <div class="container-wrapper">

                <div class="row">

                    <div class="col-lg-7">

                        <div class="pages-title">

                            <h2>Our Core Team</h2>

                            <ul class="list-unstyled ps-0 mb-0">

                                <li class="d-inline-block">

                                    <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                        Home
                                    </a>
                                </li>

                                <li class="d-inline-block">
                                    Our Core Team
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
                            <h3 class="spl-sub-title">OUR CORE TEAM</h3>

                            <div class="my-5">

                                <div class="groups">

                                    <div>

                                        <table class="mt-4">

                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Name</th>
                                                    <th>Designation</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>Mr.B.Logesh M.E., (Ph.D)</td>
                                                    <td>Deputy Controller of Examinations- I</td>
                                                </tr>
                                                <tr>
                                                    <td>2</td>
                                                    <td>Mr.R.Manikandan, M.E., (Ph.D)</td>
                                                    <td>Deputy Controller of Examinations- II</td>
                                                </tr>
                                                <tr>
                                                    <td>3</td>
                                                    <td>Mr.S.Suresh Kumar</td>
                                                    <td>Assistant Controller of Examinations</td>
                                                </tr>
                                                <tr>
                                                    <td>4</td>
                                                    <td>Mr.S.Vivek</td>
                                                    <td>COE/ Co-Ordinator</td>
                                                </tr>
                                                <tr>
                                                    <td>5</td>
                                                    <td>Mr.R.Neethesh Kumar</td>
                                                    <td>Executive -Controller of Examinations</td>
                                                </tr>
                                                <tr>
                                                    <td>6</td>
                                                    <td>Mr.R.Sivakumar</td>
                                                    <td>Executive -Controller of Examinations</td>
                                                </tr>
                                            </tbody>

                                        </table>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div> 

                    <div class="col-md-4  order-md-1 order-0 mb-md-0 mb-3">
                        @include('frontend.coe-details')

                    </div>

                </div>
            </div>
        </div>


    </div>

 @endsection

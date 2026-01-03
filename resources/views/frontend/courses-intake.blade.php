@extends('frontend.app')
 @section('content')



    <div class="pages-banner-area">
        <div class="container-wrapper">
            <div class="row">
                <div class="col-lg-7">
                    <div class="pages-title">
                        <h2>Courses Intake</h2>
                        <ul class="list-unstyled ps-0 mb-0">
                            <li class="d-inline-block">
                                <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                    Home
                                </a>
                            </li>
                            <li class="d-inline-block">
                                Courses Intake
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

    <div class="pt-60 pb-60">

        <div class="container-wrapper">
            <div class="department">
                <div class="clearfix">
                    <div class="row">
                        <div class="col-md-8 col-12 order-md-0 order-1 ">
                            <div class="department-features mb-5">
                                <div class="">
                                    <h4 class="dept-title">Courses & Intake </h4>
                                    <h4 class="spl-sub-title mt-3">Undergraduate - B.E / B.Tech</h4>
                                    <div class="groups">
                                        <div class="fees_structure scholarship">
                                            <table class="mt-4">
                                                <thead>
                                                    <tr>
                                                        <th>S. No.</th>
                                                        <th>Code</th>
                                                        <th>Programme</th>
                                                        <th>Branch</th>
                                                        <th>Intake</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>CE</td>
                                                        <td>B.E.</td>
                                                        <td>Civil Engineering</td>
                                                        <td>30</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2</td>
                                                        <td>CS</td>
                                                        <td>B.E.</td>
                                                        <td>Computer Science and Engineering</td>
                                                        <td>120</td>
                                                    </tr>
                                                    <tr>
                                                        <td>3</td>
                                                        <td>EC</td>
                                                        <td>B.E.</td>
                                                        <td>Electronics and Communication Engineering</td>
                                                        <td>120</td>
                                                    </tr>
                                                    <tr>
                                                        <td>4</td>
                                                        <td>EE</td>
                                                        <td>B.E.</td>
                                                        <td>Electrical and Electronics Engineering</td>
                                                        <td>60</td>
                                                    </tr>
                                                    <tr>
                                                        <td>5</td>
                                                        <td>ME</td>
                                                        <td>B.E.</td>
                                                        <td>Mechanical Engineering</td>
                                                        <td>60</td>
                                                    </tr>
                                                    <tr>
                                                        <td>6</td>
                                                        <td>IT</td>
                                                        <td>B.Tech</td>
                                                        <td>Information Technology</td>
                                                        <td>90</td>
                                                    </tr>
                                                    <tr>
                                                        <td>7</td>
                                                        <td>AI</td>
                                                        <td>B.Tech</td>
                                                        <td>Artificial Intelligence and Data Science</td>
                                                        <td>120</td>
                                                    </tr>
                                                    <tr>
                                                        <td>8</td>
                                                        <td>AM</td>
                                                        <td>B.E.</td>
                                                        <td>Artificial Intelligence and Machine Learning</td>
                                                        <td>60</td>
                                                    </tr>
                                                    <tr>
                                                        <td>9</td>
                                                        <td>SC</td>
                                                        <td>B.E.</td>
                                                        <td>Computer Science and Engineering (Cyber Security)</td>
                                                        <td>90</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                </div>
                                <div class="">
                                    <h4 class="spl-sub-title mt-4">Postgraduate</h4>
                                    <div class="groups">
                                        <div class="fees_structure scholarship">
                                            <table class="mt-4">
                                                <thead>
                                                    <tr>
                                                        <th>S. No.</th>
                                                        <th>Code</th>
                                                        <th>Programme</th>
                                                        <th>Branch</th>
                                                        <th>Intake</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>CS</td>
                                                        <td>M.E.</td>
                                                        <td>Computer Science and Engineering</td>
                                                        <td>18</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2</td>
                                                        <td>VD</td>
                                                        <td>M.E.</td>
                                                        <td>VLSI Design</td>
                                                        <td>6</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="">
                                    <h4 class="spl-sub-title mt-4">Diploma Courses</h4>
                                    <div class="groups">
                                        <div class="fees_structure scholarship">
                                            <table class="mt-4">
                                                <thead>
                                                    <tr>
                                                        <th>S. No.</th>
                                                        <th>Code</th>
                                                        <th>Programme</th>
                                                        <th>Branch</th>
                                                        <th>Intake</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td></td>
                                                        <td>Diploma</td>
                                                        <td>Automobile</td>
                                                        <td>60</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2</td>
                                                        <td></td>
                                                        <td>Diploma</td>
                                                        <td>Computer Science</td>
                                                        <td>60</td>
                                                    </tr>
                                                    <tr>
                                                        <td>3</td>
                                                        <td></td>
                                                        <td>Diploma</td>
                                                        <td>Electrical and Electronics</td>
                                                        <td>30</td>
                                                    </tr>
                                                    <tr>
                                                        <td>4</td>
                                                        <td></td>
                                                        <td>Diploma</td>
                                                        <td>Electronics and Communication</td>
                                                        <td>30</td>
                                                    </tr>
                                                    <tr>
                                                        <td>5</td>
                                                        <td></td>
                                                        <td>Diploma</td>
                                                        <td>Mechanical</td>
                                                        <td>60</td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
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

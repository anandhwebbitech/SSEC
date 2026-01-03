@extends('frontend.app')
 @section('content')

    <div class="pages-banner-area">
        <div class="container-wrapper">
            <div class="row">
                <div class="col-lg-7">
                    <div class="pages-title">
                        <h2>Eligibility Criteria</h2>
                        <ul class="list-unstyled ps-0 mb-0">
                            <li class="d-inline-block">
                                <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                    Home
                                </a>
                            </li>
                            <li class="d-inline-block">
                                Eligibility Criteria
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
                                <div id="lab_facilities" class="content-section active w-100">

                                    <h3 class="dept-title">Admission Eligibility Criteria</h3>

                                    <div class="my-5">
                                        <h4 class="spl-sub-title mt-3">Admission norms </h4>
                                        <div class="groups">
                                            <div>
                                                <table class="mt-4">
                                                    <thead>
                                                        <tr>
                                                            <th>Board of Study</th>
                                                            <th>Subject</th>
                                                            <th>Cut-off Calculation</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td rowspan="3">STATE BOARD/CBSE</td>
                                                            <td>Mathematics (M)</td>
                                                            <td>M1 = Maths Reduced to 100</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Physics (P)</td>
                                                            <td>P1 = Physics Reduced to 50</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Chemistry (C)</td>
                                                            <td>C1 = Chemistry Reduced to 50</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3">
                                                                <strong>Engineering Cut-Off Calculation :</strong>
                                                                Cut-Off Mark = M1 + P1/2 + C1/2
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="my-5">
                                        <h4 class="spl-sub-title mt-3">Eligibility for BE Admissions</h4>
                                        <div class="groups">
                                            <div>
                                                <table class="mt-4">
                                                    <thead>
                                                        <tr>
                                                            <th rowspan="2">S.No</th>
                                                            <th rowspan="2">Community</th>
                                                            <th colspan="3">% of Marks Eligible for B.E Programs</th>
                                                        </tr>
                                                        <tr>
                                                            <th>HSC Academic<br>(Avg of Mat, Phy, Che)</th>
                                                            <th>HSC Vocational<br>(Avg of Voc T&amp;P*)</th>
                                                            <th>Lateral<br>(Overall % in Diploma)</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>General</td>
                                                            <td>50%</td>
                                                            <td>50%</td>
                                                            <td>55%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>2</td>
                                                            <td>BC / BCM</td>
                                                            <td>45%</td>
                                                            <td>45%</td>
                                                            <td>50%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>3</td>
                                                            <td>MBC / DNC</td>
                                                            <td>40%</td>
                                                            <td>40%</td>
                                                            <td>45%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>4</td>
                                                            <td>SC / SCA / ST</td>
                                                            <td>40%</td>
                                                            <td>40%</td>
                                                            <td>Pass</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>

                                    </div>

                                    <div class="my-5">

                                        <h4 class="spl-sub-title mt-3">Eligibility for M.E Programs</h4>

                                        <div class="groups">

                                            <div>

                                                <table class="mt-4">
                                                    <thead>
                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Course</th>
                                                            <th>Eligibility</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>M.E</td>
                                                            <td>
                                                                A Pass in a recognized Bachelor's degree or equivalent in the relevant field
                                                                and obtained at least 50% (45% in the case of candidates belonging to
                                                                reserved category) in the qualifying degree examination
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>


                                            </div>

                                        </div>

                                    </div>

                                    <div class="my-5">

                                        <h4 class="spl-sub-title mt-3">Eligibility of various UG programs for M.E admission</h4>

                                        <div class="groups">

                                            <div>

                                                <table class="mt-4">
                                                    <thead>
                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>M.E Specialization</th>
                                                            <th>Eligible B.E/ B.Tech Programs</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>Computer Science & Engineering</td>
                                                            <td>
                                                                1. Computer Science & Engineering <br>
                                                                2. Electronics & Communication Engineering <br>
                                                                3. Information Technology <br>
                                                                4. Computer Hardware & Software <br>
                                                                5. Electronics Engineering <br>
                                                                6. Software Engineering
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>2</td>
                                                            <td>VLSI Design</td>
                                                            <td>
                                                                1. Electrical & Electronics Engineering <br>
                                                                2. Electronics & Communication Engineering <br>
                                                                3. Computer Science & Engineering <br>
                                                                4. Instrumentation & Control Engineering <br>
                                                                5. Electronics & Instrumentation Engineering <br>
                                                                6. Information Technology <br>
                                                                7. Electronics Engineering <br>
                                                                8. Instrumentation Engineering
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>

                                    </div>

                                    <div class="my-5">

                                        <h4 class="spl-sub-title mt-3">Eligibility of various UG programs for M.E admission </h4>

                                        <div class="groups">

                                            <div>

                                                <table class="mt-4">
                                                    <thead>
                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Reserved Category</th>
                                                            <th>Percentage of Reservation</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>Backward Class</td>
                                                            <td>30%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>2</td>
                                                            <td>Most Backward Class and Denotified Communities</td>
                                                            <td>20%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>3</td>
                                                            <td>Scheduled Caste</td>
                                                            <td>18%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>4</td>
                                                            <td>Scheduled Tribes</td>
                                                            <td>1%</td>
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
                            @include('frontend.admissioninformation')

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
 @endsection

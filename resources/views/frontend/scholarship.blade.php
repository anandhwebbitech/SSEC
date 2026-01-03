@extends('frontend.app')
 @section('content')

    <div class="pages-banner-area">
        <div class="container-wrapper">
            <div class="row">
                <div class="col-lg-7">
                    <div class="pages-title">
                        <h2>Scholarship</h2>
                        <ul class="list-unstyled ps-0 mb-0">
                            <li class="d-inline-block">
                                <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                    Home
                                </a>
                            </li>
                            <li class="d-inline-block">
                                Scholarship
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
                            <div class="department-features mb-5">                              
                                <div class="">
                                    <h4 class="spl-sub-title mt-3">Scholorships Provided By Govt. of Tamilnadu / Govt. of India</h4>
                                    <div class="groups">
                                        <div class="fees_structure scholarship">
                                            <table class="mt-4">
                                                <thead>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Name of the Scholarship</th>
                                                        <th>Eligibility</th>
                                                        <th>Annual income limit of Parents</th>
                                                        <th colspan="2">Scholarship Amount</th>
                                                    </tr>
                                                    <tr>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th>Day-scholar</th>
                                                        <th>Hosteller</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>Tamil Nadu Government First Graduate Scholarship</td>
                                                        <td>
                                                            1. Students admitted through TNEA Anna University counselling <br>
                                                            2. First graduate in the family
                                                        </td>
                                                        <td>No Limit</td>
                                                        <td>Rs. 25,000 / year</td>
                                                        <td>Rs. 25,000 / year</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2</td>
                                                        <td>Tamil Nadu Government BC & MBC Scholarship</td>
                                                        <td>Students admitted through TNEA Anna University counselling</td>
                                                        <td>Less than 2 Lakhs</td>
                                                        <td>
                                                            Rs. 5000 - 6000 / year <br>
                                                            <small>(Credited directly into student’s bank account)</small>
                                                        </td>
                                                        <td>
                                                            Rs. 7000 - 8000 / year <br>
                                                            <small>(Credited directly into student’s bank account)</small>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td rowspan="2">3</td>
                                                        <td rowspan="2">Tamil Nadu Government SC & ST Scholarship</td>
                                                        <td>Students admitted through TNEA Anna University counselling</td>
                                                        <td>
                                                            1. Less than 2.5 lakhs for SC <br>
                                                            2. Less than 2 lakhs for SCC (converted Christian)
                                                        </td>
                                                        <td>
                                                            Rs. 50,000 / year Tuition fees <br>
                                                            <small>(Credited into college Account directly)</small><br><br>
                                                            Rs. 4,500 / year Maintenance allowance <br>
                                                            <small>(Credited directly into student’s bank account)</small>
                                                        </td>
                                                        <td>
                                                            Rs.10,500 / year <br>
                                                            <small>(Credited directly into student’s bank account)</small>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Students admitted through Management Quota (MQ)</td>
                                                        <td>
                                                            1. Less than 2.5 lakhs for SC <br>
                                                            2. Less than 2 lakhs for SCC (converted Christian)
                                                        </td>
                                                        <td>
                                                            Rs. 70,000 / year Tuition fees <br>
                                                            <small>(Credited into college Account directly)</small><br><br>
                                                            Rs. 4,500 / year Maintenance allowance <br>
                                                            <small>(Credited directly into student’s bank account)</small>
                                                        </td>
                                                        <td>
                                                            Rs.10,000 / year <br>
                                                            <small>(Credited directly into student’s bank account)</small>
                                                        </td>
                                                    </tr>
                                                    <!-- 4th Scholarship -->
                                                    <tr>
                                                        <td>4</td>
                                                        <td>Tamil Nadu Government Farmer Scholarship</td>
                                                        <td>Sons/Daughters of Farmers <br> (Father of the student should have Farmer ID Card)</td>
                                                        <td>--</td>
                                                        <td>
                                                            Rs. 6,500 / year <br>
                                                            <small>(Credited directly into Father’s bank account)</small>
                                                        </td>
                                                        <td>
                                                            Rs. 6,500 / year <br>
                                                            <small>(Credited directly into Father’s bank account)</small>
                                                        </td>
                                                    </tr>
                                                    <!-- 5th Scholarship -->
                                                    <tr>
                                                        <td>5</td>
                                                        <td>National Scholarship</td>
                                                        <td>Students belong to Minority communities (Muslims, Christians etc.)</td>
                                                        <td>Less than 2 Lakhs</td>
                                                        <td>
                                                            Rs. 25,000 / year <br>
                                                            <small>(Rs.20,000 credited into college account, Rs. 5,000 into student account)</small>
                                                        </td>
                                                        <td>
                                                            Rs. 25,000 / year <br>
                                                            <small>(Rs.20,000 credited into college account, Rs. 5,000 into student account)</small>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                    <div class="groups">
                                        <div class="fees_structure scholarship">
                                            <!-- Government Scholarships -->
                                            <h3 class="spl-sub-title mb-3 mt-5">Students Benefited by Government Scholarships</h3>
                                            <table class="mt-4">
                                                <thead>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Academic Years</th>
                                                        <th>No. of Students Benefited</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>2024-2025</td>
                                                        <td>382</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2</td>
                                                        <td>2023-2024</td>
                                                        <td>278</td>
                                                    </tr>
                                                    <tr>
                                                        <td>3</td>
                                                        <td>2022-2023</td>
                                                        <td>192</td>
                                                    </tr>
                                                    <tr>
                                                        <td>4</td>
                                                        <td>2021-2022</td>
                                                        <td>176</td>
                                                    </tr>
                                                    <tr>
                                                        <td>5</td>
                                                        <td>2020-2021</td>
                                                        <td>167</td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <!-- Institution Scholarships -->
                                            <h3 class="spl-sub-title mt-5 mb-3">Students Benefited by Scholarships Provided by Institution</h3>
                                            <table class="mt-4">
                                                <thead>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Academic Years</th>
                                                        <th>No. of Students Benefited</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>2024-2025</td>
                                                        <td>189</td>
                                                    </tr>
                                                    <tr>
                                                        <td>2</td>
                                                        <td>2023-2024</td>
                                                        <td>176</td>
                                                    </tr>
                                                    <tr>
                                                        <td>3</td>
                                                        <td>2022-2023</td>
                                                        <td>154</td>
                                                    </tr>
                                                    <tr>
                                                        <td>4</td>
                                                        <td>2021-2022</td>
                                                        <td>124</td>
                                                    </tr>
                                                    <tr>
                                                        <td>5</td>
                                                        <td>2020-2021</td>
                                                        <td>98</td>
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

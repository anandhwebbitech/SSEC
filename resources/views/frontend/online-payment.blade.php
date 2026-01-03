@extends('frontend.app')
 @section('content')


    <div id="smooth-scroll-js">


        <!-- Start Pages Banner Area -->

        <div class="pages-banner-area">

            <div class="container-wrapper">

                <div class="row">

                    <div class="col-lg-7">

                        <div class="pages-title">

                            <h2>Online Payment</h2>

                            <ul class="list-unstyled ps-0 mb-0">

                                <li class="d-inline-block">

                                    <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                        Home
                                    </a>

                                </li>

                                <li class="d-inline-block">

                                    Online Fee Payment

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

        <div class="greviency">
            <div class="container-wrapper">
                <div class="row">
                    <div class="col-md-9">
                        <div class="form-section">
                            <div class="text-center mb-4">
                                <h4 class="text-bold">Dear Students and Parents, all the fee payments can be done digitally through the following options</h4>
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-12">
                                    <div class="payment-card mx-auto">
                                        <h4 class="mt-3">Option 1: UPI Payment Method</h4>
                                        <div class="mt-4">
                                            <img class="m-auto" src="assets/img/new-images/qr.webp" />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-12">
                                    <div class="payment-card mx-auto">
                                        <h4 class="mt-3">Option 2: NEFT/RTGS/IMPS</h4>
                                        <div class="bank-details-container mt-5">
                                            <table class="bank-details-table">
                                                <tr>
                                                    <th>A/c Name</th>
                                                    <td>Principal Sree Sakthi Engineering College</td>
                                                </tr>
                                                <tr>
                                                    <th>A/c Number</th>
                                                    <td>003301014641</td>
                                                </tr>
                                                <tr>
                                                    <th>Bank Name</th>
                                                    <td>ICICI Bank</td>
                                                </tr>
                                                <tr>
                                                    <th>Branch</th>
                                                    <td>Perianaickenpalayam</td>
                                                </tr>
                                                <tr>
                                                    <th>IFSC Code</th>
                                                    <td>ICIC0000033</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="sidebar">
                            <h3>CONTACTS</h3>
                            <div class="admission-box">
                                <p>For Admissions </p>
                                <span>+91 92445 04444</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>


    </div>

@endsection
@extends('frontend.app')
 @section('content')

    <div class="pages-banner-area">
        <div class="container-wrapper">
            <div class="row">
                <div class="col-lg-7">
                    <div class="pages-title">
                        <h2>How to Apply</h2>
                        <ul class="list-unstyled ps-0 mb-0">
                            <li class="d-inline-block">
                                <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                    Home
                                </a>
                            </li>
                            <li class="d-inline-block">
                                How to Apply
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
                                <div class="content-section active w-100">
                                    <div class="apply-section how-to-apply">
                                        <h4 class="spl-sub-title mt-3">How to Apply</h4>
                                        <div class="apply-steps">
                                            <div class="step-card">
                                                <div class="step-number">Step 1</div>
                                                <h3>Online Registration</h3>
                                                <p>Visit the official college website and fill in the online application form with personal, academic, and contact details.</p>
                                            </div>

                                            <div class="step-card">
                                                <div class="step-number">Step 2</div>
                                                <h3>Upload Documents</h3>
                                                <p>Upload scanned copies of mark sheets, certificates, ID proof, and passport size photograph as per instructions.</p>
                                            </div>

                                            <div class="step-card">
                                                <div class="step-number">Step 3</div>
                                                <h3>Application Fee</h3>
                                                <p>Pay the application fee online using credit/debit card, net banking, or UPI. Save the transaction receipt.</p>
                                            </div>

                                            <div class="step-card">
                                                <div class="step-number">Step 4</div>
                                                <h3>Submit Application</h3>
                                                <p>Check all the details carefully and submit the application. Take a printout for future reference.</p>
                                            </div>
                                        </div>
                                        <!-- <div class="text-center mt-4">
                                            <a href="apply.pdf" class="primary-btn" target="_blank">Download Application Guide (PDF)</a>
                                        </div> -->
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

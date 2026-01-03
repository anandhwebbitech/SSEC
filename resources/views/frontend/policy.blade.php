@extends('frontend.app')
 @section('content')



    <div class="pages-banner-area">
        <div class="container-wrapper">
            <div class="row">
                <div class="col-lg-7">
                    <div class="pages-title">
                        <h2>Policy</h2>
                        <ul class="list-unstyled ps-0 mb-0">
                            <li class="d-inline-block">
                                <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                    Home
                                </a>
                            </li>
                            <li class="d-inline-block">
                                Policy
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

    <div class="pt-60 pb-60">
        <div class="container-wrapper">

            <div class="department">

                <div class="clearfix">

                    <div class="row">

                        <div class="col-md-10 col-12 order-md-0 order-1 m-auto">
                            <div class="department-features">
                                <div id="lab_facilities" class="content-section active w-100">
                                    <div class="mt-5">
                                        <h4 class="spl-sub-title mt-3">Policy Categories</h4>
                                        <div class="groups">
                                            <div class="fees_structure">
                                                <table class="mt-4" border="1" cellspacing="0" cellpadding="8" style="width:100%; border-collapse:collapse; text-align:center;">
                                                    <thead>
                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Name of Policy</th>
                                                            <th>Download</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>Green Campus Policy</td>
                                                            <td style="vertical-align:middle;">
                                                                <a href="assets/documents/policy/GREEN-CAMPUS-POLICY.pdf" target="_blank">
                                                                    <i class="fa-solid fa-eye"></i> PDF
                                                                </a>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>2</td>
                                                            <td>Barrier Free Environment</td>
                                                            <td style="vertical-align:middle;">
                                                                <a href="assets/documents/policy/BARRIER-FREE-ENVIRONMENT-POLICY.pdf" target="_blank">
                                                                    <i class="fa-solid fa-eye"></i> PDF
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
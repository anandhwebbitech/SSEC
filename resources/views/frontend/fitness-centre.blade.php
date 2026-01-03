@extends('frontend.app')
 @section('content')

    <div id="smooth-scroll-js">


        <div class="pages-banner-area">

            <div class="container-wrapper">

                <div class="row">

                    <div class="col-lg-7">

                        <div class="pages-title">

                            <h2>Fitness Center</h2>

                            <ul class="list-unstyled ps-0 mb-0">

                                <li class="d-inline-block">

                                    <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                        Home
                                    </a>
                                </li>

                                <li class="d-inline-block">
                                    Fitness Center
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

        <div class="overiview-sec ptb-30">
            <div class="container-wrapper">
                <div class="row">
                    <div class="col-md-8 order-md-0 order-1 ">
                        <div class="food-court">
                            <h3 class="spl-sub-title">Fitness Center </h3>
                            <h5 class="text-bold">Overview</h5>
                            <p>The SSEC Fitness Center encourages students to maintain a fit and healthy lifestyle through a combination of modern facilities and structured exercise opportunities. The center is well-equipped with state-of-the-art gym equipment and offers a spacious, well-ventilated workout area that ensures a comfortable and motivating environment. A mini refreshment spot within the center allows students to relax and recharge after intense workouts.
                            </p>
                            <p>The facility includes treadmills, exercise bikes, and the latest bodybuilding equipment, providing students with the resources for comprehensive, power-packed training sessions. Students can access the center during morning and evening hours, making it convenient to fit workouts into their daily routines.
                            </p>
                            <p>Regular exercise at the Fitness Center offers numerous health benefits, including enhanced focus and concentration, reduced stress, improved brain function, and stronger muscles and bones. Engaging consistently in fitness activities not only boosts physical health but also promotes positivity, confidence, and overall well-being among students.
                            </p>
                            <h3 class="spl-sub-title">Photo Gallery</h3>
                            <div class="gallery-images">
                                <div class="gallery">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/gym/1.webp" alt="Image 1" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/gym/2.webp" alt="Image 2" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/gym/3.webp" alt="Image 3" onclick="openLightbox(this)">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 order-md-1 order-0 mb-md-0 mb-3">
                        @include('frontend.campus-life')

                    </div>
                </div>
            </div>
        </div>


    </div>
 @endsection

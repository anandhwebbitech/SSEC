@extends('frontend.app')
 @section('content')

    <div id="smooth-scroll-js">


        <div class="pages-banner-area">

            <div class="container-wrapper">

                <div class="row">

                    <div class="col-lg-7">

                        <div class="pages-title">

                            <h2>Food Court</h2>

                            <ul class="list-unstyled ps-0 mb-0">

                                <li class="d-inline-block">

                                    <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                        Home
                                    </a>
                                </li>

                                <li class="d-inline-block">
                                    Food Court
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
                            <h3 class="spl-sub-title">Food Court </h3>
                            <h5 class="text-bold">Overview</h5>
                            <p>The SSEC Food Court is a modern and well-maintained facility designed to provide a comfortable and enjoyable dining experience for students, faculty, and staff. It offers a wide variety of food options to cater to diverse tastes and dietary preferences, including both vegetarian and non-vegetarian dishes, healthy snacks, fresh beverages, and desserts.
                            </p>
                            <p>The food court is designed with spacious seating arrangements that encourage social interaction, group discussions, and relaxation between classes or after academic activities. Hygiene, cleanliness, and quality are given the highest priority, ensuring that all meals served meet strict safety and nutritional standards.
                            </p>
                            <p>The facility operates efficiently to provide timely service during peak hours and special events. It also hosts seasonal menus, cultural food festivals, and occasional themed meals, enhancing the overall campus experience. By combining convenience, variety, and a welcoming ambiance, the SSEC Food Court serves as an integral space for nourishment, socializing, and building a vibrant campus community.
                            </p>
                            <h5 class="text-bold">Overview</h5>
                            <p>The Food Court is open every day from 7:00 AM to 7:00 PM, providing convenient access to meals and refreshments throughout the day.
                            </p>


                            <h3 class="spl-sub-title">Photo Gallery</h3>
                            <div class="gallery-images">
                                <div class="gallery">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/fc/1.webp" alt="Image 1" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/fc/2.webp" alt="Image 2" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/fc/3.webp" alt="Image 3" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/fc/4.webp" alt="Image 4" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/fc/5.webp" alt="Image 5" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/fc/6.webp" alt="Image 5" onclick="openLightbox(this)">
                                        </div>

                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/fc/7.webp" alt="Image 5" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/fc/8.webp" alt="Image 5" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/fc/9.webp" alt="Image 5" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/fc/10.webp" alt="Image 5" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/fc/11.webp" alt="Image 5" onclick="openLightbox(this)">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4  order-md-1 order-0 mb-md-0 mb-3">
                        @include('frontend.campus-life')
                    </div>
                </div>

            </div>

        </div>


    </div>

 @endsection

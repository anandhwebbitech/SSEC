@extends('frontend.app')
 @section('content')


    <div class="pages-banner-area">
        <div class="container-wrapper">
            <div class="row">
                <div class="col-lg-7">
                    <div class="pages-title">
                        <h2>Campus Map</h2>
                        <ul class="list-unstyled ps-0 mb-0">
                            <li class="d-inline-block">
                                <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                    Home
                                </a>
                            </li>
                            <li class="d-inline-block">
                                Campus Map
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

    <section class="my-4 campus-map">
        <div class="container-wrapper">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3913.536086753459!2d76.9482144!3d11.221919699999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba8f1c37f32e4a1%3A0x10d44690373ac442!2sSREE%20SAKTHI%20ENGINEERING%20COLLEGE!5e0!3m2!1sen!2sin!4v1762170806684!5m2!1sen!2sin" width="100%" height="480" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>
@endsection
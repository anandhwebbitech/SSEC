 @extends('frontend.app')
 @section('content')
 <!-- Popup Modal -->
 <div id="imagePopup" class="popup">
     <div class="popup-content">
         <!-- <span class="close-btn">&times;</span> -->
         <img src="{{ asset('assets/img/new-images/new-events/popup-2.jpeg')}}" alt="Popup Image" />
     </div>
 </div>


 <div class="hero-slider-new">
     <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
         <div class="carousel-inner">
             <div class="carousel-item active">
                 <div class="banner-main">
                     <div class="banner-content-main">
                         <div>
                             <h4>Honoring Success and New Beginnings</h4>
                             <p>SSEC Graduation Day 2K24 is a celebration of accomplishments, memories, and milestones achieved. A proud occasion where knowledge meets opportunity and futures take flight.</p>
                         </div>
                     </div>
                     <div class="banner-img">
                         <img src="{{ asset('assets/img/new-images/banner-five.webp')}}" class="d-block w-100" alt="...">
                     </div>
                 </div>
             </div>
             <div class="carousel-item">
                 <div class="banner-main">
                     <div class="banner-content-main">
                         <div>
                             <h4>Patriotism, Pride, and Togetherness at SSEC</h4>
                             <p>SSEC salutes the tricolor with joy and reverence, Celebrating Independence Day 2025 with patriotism, pride, and togetherness</p>
                         </div>
                     </div>
                     <div class="banner-img">
                         <img src="{{ asset('assets/img/new-images/one.webp')}}" class="d-block w-100" alt="...">
                     </div>
                 </div>
             </div>
             <div class="carousel-item">
                 <div class="banner-main">
                     <div class="banner-content-main">
                         <div>
                             <h4>Onam Celebration 2K25 at SSEC</h4>
                             <p>Blooming with happiness, bonding with harmony – Onam Celebration 2K25 at SSEC. Where tradition meets festivity in its grandest form. </p>
                         </div>
                     </div>
                     <div class="banner-img">
                         <img src="{{ asset('assets/img/new-images/banner-three.webp')}}" class="d-block w-100" alt="...">
                     </div>
                 </div>
             </div>
             <div class="carousel-item">
                 <div class="banner-main">
                     <div class="banner-content-main">
                         <div>
                             <h4>Celebrating Excellence and Dedication</h4>
                             <p>With great pride and joy, we gather today to honor excellence and dedication through the Sree Sakthi Vidhya Bhusan and Vidhya Sri Award 2025.</p>
                         </div>
                     </div>
                     <div class="banner-img">
                         <img src="{{ asset('assets/img/new-images/two.webp')}}" class="d-block w-100" alt="...">
                     </div>
                 </div>
             </div>
             <div class="carousel-item">
                 <div class="banner-main">
                     <div class="banner-content-main">
                         <div>
                             <h4>Honoring Excellence – SSEC Visionary Award 2024</h4>
                             <p>Honoring excellence through the SSEC Visionary Award 2K24, a tribute on behalf of our respected Visionary Correspondent’s birthday. </p>
                         </div>
                     </div>
                     <div class="banner-img">
                         <img src="{{ asset('assets/img/new-images/banner-four.webp')}}" class="d-block w-100" alt="...">
                     </div>
                 </div>
             </div>
             <div class="carousel-item">
                 <div class="banner-main">
                     <div class="banner-content-main">
                         <div>
                             <h4>A Legacy of Leadership, A Life of Inspiration</h4>
                             <p>Celebrating Our Beloved Chairman Sir’s Birthday.</p>
                         </div>
                     </div>
                     <div class="banner-img">
                         <img src="{{ asset('assets/img/new-images/banner/banner-4.jpg')}}" class="d-block w-100" alt="...">
                     </div>
                 </div>
             </div>
             <div class="carousel-item">
                 <div class="banner-main">
                     <div class="banner-content-main">
                         <div>
                             <h4>A Milestone of Innovation</h4>
                             <p>Product Launch by Our Correspondent Sir @ SSEC Visionary Day 2K25</p>
                         </div>
                     </div>
                     <div class="banner-img">
                         <img src="{{ asset('assets/img/new-images/banner/banner-5.jpg')}}" class="d-block w-100" alt="...">
                     </div>
                 </div>
             </div>
             <div class="carousel-item">
                 <div class="banner-main">
                     <div class="banner-content-main">
                         <div>
                             <h4>Saluting the Vision That Shapes Our Future</h4>
                             <p>Celebrating Our Beloved Correspondent Sir’s Birthday as SSEC Visionary Day 2K25.</p>
                         </div>
                     </div>
                     <div class="banner-img">
                         <img src="{{ asset('assets/img/new-images/banner/banner-6.jpg')}}" class="d-block w-100" alt="...">
                     </div>
                 </div>
             </div>
         </div>
         <div class="arrow-btns">
             <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                 <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                 <span class="visually-hidden">Previous</span>
             </button>
             <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                 <span class="carousel-control-next-icon" aria-hidden="true"></span>
                 <span class="visually-hidden">Next</span>
             </button>
         </div>
     </div>
 </div>

 <!-- Start About Area -->
 <div class="about-area pt-100 ptb-60">
     <div class="container-wrapper">
         <div class="row align-items-center" data-cues="slideInUp">
             <div class="col-lg-6">
                 <div class="titlemb-0">
                     <div class="d-md-none d-block ">
                         <h4 class="sub-title mb-0"><span><i class="ri-graduation-cap-line fs-5 me-2"></i></span>About</h4>
                         <h2 class="d-flex align-items-center">Sree Sakthi Engineering College </h2>
                     </div>
                 </div>
                 <div class="about-img jarallax parallax-section" data-jarallax data-speed="0.5">
                     <div class="about-image">
                         <img src="{{ asset('assets/img/new-images/about.webp')}}" alt="about-image">
                     </div>
                 </div>
             </div>

             <div class="col-lg-6">
                 <div class="about-content">
                     <div class="title">
                         <div class="d-md-block d-none">
                             <h4 class="sub-title"><span><i class="ri-graduation-cap-line fs-5 me-2"></i></span>About</h4>
                             <h2 class="d-flex align-items-center">Sree Sakthi Engineering College </h2>
                         </div>
                         <p class="text-justify">Sree Sakthi Engineering College (Autonomous) was established in the year 2010 by Shri. N. Dharmalingam, Chairman, and Dr. S. Karthikeyan, Correspondent of Sree Sakthi Charitable Trust, with a noble vision to provide value-based, high-quality technical education to aspiring students from both urban and rural backgrounds. From its humble beginnings, the institution has grown steadily into one of the most promising centers for engineering education in Tamil Nadu, known for academic rigor, innovation, and a deep commitment to excellence.</p>
                     </div>
                     <a class="text-decoration-none arrow-btn" href="{{ route('about') }}"> Overview <i class="flaticon-right-arrow"></i>
                     </a>
                 </div>
             </div>
         </div>
     </div>
 </div>
 <!-- End About Area -->

 <!-- Start Programs Area -->
 <div class="programs-area ptb-60 bg-brand-linear">
     <div class="container-wrapper">
         <div class="programs-section-title">
             <div class="row align-items-center">
                 <div class="col-lg-12 text-center">
                     <div class="title">
                         <h2 class="">Board of Management</h2>
                     </div>
                 </div>
             </div>
         </div>

         <div class="swiper programs-slider staffs">
             <div class="swiper-wrapper">
                 <div class="swiper-slide">
                     <div class="single-programs-card">
                         <div class="image">
                             <a class="text-decoration-none" href="javascript:void(0)">
                                 <img src="{{ asset('assets/img/new-images/facultys/bom/chairman.webp')}}" alt="programs-image">
                             </a>
                         </div>
                         <div class="content text-center">
                             <h3>
                                 <a class="text-decoration-none" href="javascript:void(0)">Shri. N. Dharmalingam</a>
                                 <span>CHAIRMAN</span>
                             </h3>
                         </div>
                     </div>
                 </div>

                 <div class="swiper-slide">
                     <div class="single-programs-card">
                         <div class="image">
                             <a class="text-decoration-none" href="javascript:void(0)">
                                 <img src="{{ asset('assets/img/new-images/facultys/bom/correspondent.webp')}}" alt="programs-image">
                             </a>
                         </div>
                         <div class="content text-center">
                             <h3>
                                 <a class="text-decoration-none" href="javascript:void(0)">Dr. S. Karthikeyan</a>
                                 <span>Correspondent</span>
                             </h3>
                         </div>
                     </div>
                 </div>

                 <div class="swiper-slide">

                     <div class="single-programs-card">

                         <div class="image">

                             <a class="text-decoration-none" href="javascript:void(0)">

                                 <img src="{{ asset('assets/img/new-images/facultys/bom/secretary.webp')}}" alt="programs-image">

                             </a>

                         </div>

                         <div class="content text-center">

                             <h3>

                                 <a class="text-decoration-none" href="javascript:void(0)">Smt. K. Punithavalli</a>

                                 <span>Secretary</span>

                             </h3>

                         </div>

                     </div>

                 </div>

                 <div class="swiper-slide">

                     <div class="single-programs-card">

                         <div class="image">

                             <a class="text-decoration-none" href="javascript:void(0)">

                                 <img src="{{ asset('assets/img/new-images/facultys/bom/murugan.jpg')}}" alt="programs-image">

                             </a>

                         </div>

                         <div class="content text-center">

                             <h3>

                                 <a class="text-decoration-none" href="javascript:void(0)">Shri. S. Murugan</a>

                                 <span>Trustee</span>

                             </h3>

                         </div>

                     </div>

                 </div>

                 <div class="swiper-slide">

                     <div class="single-programs-card">

                         <div class="image">

                             <a class="text-decoration-none" href="javascript:void(0)">

                                 <img src="{{ asset('assets/img/new-images/facultys/bom/savitri.webp')}}" alt="programs-image">

                             </a>

                         </div>

                         <div class="content text-center">

                             <h3>

                                 <a class="text-decoration-none" href="javascript:void(0)">Smt. D. Savithri</a>

                                 <span>Trustee</span>

                             </h3>

                         </div>

                     </div>

                 </div>

                 <div class="swiper-slide">

                     <div class="single-programs-card">

                         <div class="image">

                             <a class="text-decoration-none" href="javascript:void(0)">

                                 <img src="{{ asset('assets/img/new-images/facultys/bom/joint-correspondent.webp')}}" alt="programs-image">

                             </a>

                         </div>

                         <div class="content text-center">

                             <h3>

                                 <a class="text-decoration-none" href="javascript:void(0)">Mr.K.Akileshwaran</a>

                                 <span>Joint Correspondent</span>

                             </h3>

                         </div>

                     </div>

                 </div>

                 <div class="swiper-slide">

                     <div class="single-programs-card">

                         <div class="image">

                             <a class="text-decoration-none" href="javascript:void(0)">

                                 <img src="{{ asset('assets/img/new-images/facultys/bom/joint-secretary.webp')}}" alt="programs-image">

                             </a>

                         </div>

                         <div class="content text-center">

                             <h3>

                                 <a class="text-decoration-none" href="javascript:void(0)">Ms.V.Vidhya</a>

                                 <span>Joint Secretary</span>

                             </h3>

                         </div>

                     </div>

                 </div>

             </div>

         </div>

     </div>

 </div>
 <!-- End Programs Area -->

 <!-- News and Events -->
 <div class="ptb-60">
     <div class="container-wrapper">
         <div class="row align-items-center">
             <div class="row">
                 <div class="col-md-8 col-12">
                     <div class="col-lg-12">
                         <div class="section-title">
                             <h4 class="sub-title"><span><i class="ri-graduation-cap-line fs-5 me-2"></i></span>Department Updates</h4>
                             <h2>News and events</h2>
                         </div>
                     </div>
                     <div class="swiper news_events me-auto">
                         <div class="swiper-wrapper">

                             @foreach($news_and_events as $item)
                             <div class="swiper-slide">
                                 <div class="news-slider">
                                     <div class="news-event-card">
                                         <img src="{{ asset('public/uploads/events/' . $item->image) }}" alt="news image" />

                                         <span class="date-sticker">
                                             {{ \Carbon\Carbon::parse($item->date)->format('M d') }}
                                         </span>

                                         <h3>
                                             <a href="{{ route('news-details', $item->id) }}">
                                                 {{ $item->title }}
                                             </a>
                                         </h3>

                                         <!-- <div class="mb-4">
                                             <a href="{{ route('news-details', $item->id) }}" class="primary-btn">
                                                 View Details
                                             </a>
                                         </div> -->
                                         <form action="{{ route('newsexplore') }}" method="POST">
                                             @csrf
                                             <input type="hidden" name="newsid" value="{{ $item->id }}">
                                             <button type="submit" class="primary-btn">View Details</button>
                                         </form>
                                     </div>
                                 </div>
                             </div>
                             @endforeach

                         </div>
                     </div>
                 </div>

                 <div class="col-md-4 col-12">
                     <div class="text-center mt-3">
                         <h4 class="highlight-topic">Recent Updates</h4>
                     </div>
                     <div class="recent-update">
                         <div class="related-news">
                             <div class="related-news-inner">
                                 <div class="related-news-div">
                                     <div class="news-profile">
                                         <a href="{{ route('news-details') }}">
                                             <img src="{{ asset('assets/img/new-images/new-events/alumni-meet.jpg')}}" />
                                         </a>
                                     </div>
                                     <div>
                                         <h5 class="mb-0"><a href="{{ route('news-details') }}">Alumni Meet</h5></a>
                                         <div class="recent-news-bottom">
                                             <a class="text-decoration-none arrow-btn" href="{{ route('news-details') }}"> Overview <i class="flaticon-right-arrow"></i>
                                             </a>
                                             <span>25-12-2025</span>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="related-news-div">
                                     <div class="news-profile">
                                         <a href="{{ route('news-details') }}">
                                             <img src="{{ asset('assets/img/new-images/new-events/baradam.jpg')}}" />
                                         </a>
                                     </div>
                                     <div>
                                         <h5 class="mb-0"><a href="{{ route('news-details') }}">Sakthi Camp</h5></a>
                                         <div class="recent-news-bottom">
                                             <a class="text-decoration-none arrow-btn" href="{{ route('news-details') }}"> Overview <i class="flaticon-right-arrow"></i>
                                             </a>
                                             <span>24 to 29-11-25</span>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="related-news-div">
                                     <div class="news-profile">
                                         <a href="{{ route('news-details') }}">
                                             <img src="{{ asset('assets/img/new-images/new-events/india-marathon.jpg')}}" />
                                         </a>
                                     </div>
                                     <div>
                                         <h5 class="mb-0"><a href="{{ route('news-details') }}">India Marathon</h5></a>
                                         <div class="recent-news-bottom">
                                             <a class="text-decoration-none arrow-btn" href="{{ route('news-details') }}"> Overview <i class="flaticon-right-arrow"></i>
                                             </a>
                                             <span>01-02-2026</span>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="related-news-div">
                                     <div class="news-profile">
                                         <a href="{{ route('news-details') }}">
                                             <img src="{{ asset('assets/img/new-images/new-events/onam.JPG')}}" />
                                         </a>
                                     </div>
                                     <div>
                                         <h5 class="mb-0"><a href="{{ route('news-details') }}">Onam Celebration</h5></a>
                                         <div class="recent-news-bottom">
                                             <a class="text-decoration-none arrow-btn" href="{{ route('news-details') }}"> Overview <i class="flaticon-right-arrow"></i>
                                             </a>
                                             <span>24-09-2025</span>
                                         </div>
                                     </div>
                                 </div>

                                 <div class="related-news-div">
                                     <div class="news-profile">
                                         <a href="{{ route('news-details') }}">
                                             <img src="{{ asset('assets/img/new-images/new-events/sangamam.JPG')}}" />
                                         </a>
                                     </div>
                                     <div>
                                         <h5 class="mb-0"><a href="{{ route('news-details') }}">Sangamam</h5></a>
                                         <div class="recent-news-bottom">
                                             <a class="text-decoration-none arrow-btn" href="{{ route('news-details') }}"> Overview <i class="flaticon-right-arrow"></i></a>
                                             <span>24-09-2025</span>
                                         </div>
                                     </div>
                                 </div>

                                 <div class="related-news-div">
                                     <div class="news-profile">
                                         <a href="{{ route('news-details') }}">
                                             <img src="{{ asset('assets/img/new-images/new-events/teachers.JPG')}}" />
                                         </a>
                                     </div>
                                     <div>
                                         <h5 class="mb-0"><a href="{{ route('news-details') }}">Teachers’ Day Celebration</h5></a>
                                         <div class="recent-news-bottom">
                                             <a class="text-decoration-none arrow-btn" href="{{ route('news-details') }}"> Overview <i class="flaticon-right-arrow"></i>
                                             </a>
                                             <span>24-09-2025</span>
                                         </div>
                                     </div>
                                 </div>

                                 <div class="related-news-div">
                                     <div class="news-profile">
                                         <a href="{{ route('news-details') }}">
                                             <img src="{{ asset('assets/img/new-images/new-events/independence-day.jpg')}}" />
                                         </a>
                                     </div>
                                     <div>

                                         <h5 class="mb-0"><a href="{{ route('news-details') }}">Independence Day Celebration</h5></a>
                                         <div class="recent-news-bottom">
                                             <a class="text-decoration-none arrow-btn" href="{{ route('news-details') }}"> Overview <i class="flaticon-right-arrow"></i>

                                             </a>

                                             <span>24-09-2025</span>

                                         </div>

                                     </div>

                                 </div>

                                 <div class="related-news-div">

                                     <div class="news-profile">
                                         <a href="{{ route('news-details') }}">
                                             <img src="{{ asset('assets/img/new-images/new-events/correspondent.JPG')}}" />
                                         </a>
                                     </div>

                                     <div>

                                         <h5 class="mb-0"><a href="{{ route('news-details') }}">Correspondent Birthday</h5></a>

                                         <div class="recent-news-bottom">

                                             <a class="text-decoration-none arrow-btn" href="{{ route('news-details') }}"> Overview <i class="flaticon-right-arrow"></i>

                                             </a>

                                             <span>24-09-2025</span>

                                         </div>

                                     </div>

                                 </div>

                                 <div class="related-news-div">

                                     <div class="news-profile">
                                         <a href="{{ route('news-details') }}">
                                             <img src="{{ asset('assets/img/new-images/new-events/ayudha-pooja.JPG')}}" />
                                         </a>
                                     </div>

                                     <div>

                                         <h5 class="mb-0"><a href="{{ route('news-details') }}">Ayudha Pooja Celebration</h5></a>
                                         <div class="recent-news-bottom">
                                             <a class="text-decoration-none arrow-btn" href="{{ route('news-details') }}"> Overview <i class="flaticon-right-arrow"></i>
                                             </a>

                                             <span>24-09-2025</span>

                                         </div>

                                     </div>

                                 </div>

                                 <div class="related-news-div">

                                     <div class="news-profile">
                                         <a href="{{ route('news-details') }}">
                                             <img src="{{ asset('assets/img/new-images/new-events/1st_innagu.JPG')}}" />
                                         </a>

                                     </div>

                                     <div>

                                         <h5 class="mb-0"><a href="{{ route('news-details') }}">1st Year Inaguration</h5></a>

                                         <div class="recent-news-bottom">

                                             <a class="text-decoration-none arrow-btn" href="{{ route('news-details') }}"> Overview <i class="flaticon-right-arrow"></i>

                                             </a>

                                             <span>24-09-2025</span>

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
 <!-- End News and Events -->

 <!-- Start Programs Area -->
 <div class="programs-area ptb-60 all-departments">

     <div class="container-wrapper">

         <div class="programs-section-title">

             <div class="row align-items-center">

                 <div class="col-lg-6">

                     <div class="title">

                         <h4 class="sub-title"><span><i class="ri-graduation-cap-line fs-5 me-2"></i></span>Course Catalog</h4>

                         <h2>All Programs For Student</h2>

                     </div>

                 </div>

                 <div class="col-lg-6">

                     <div class="department-courses">

                         <div class="programs-nav-tab ms-auto">

                             <ul class="nav nav-pills mb-0 align-items-end justify-content-end" id="pills-tab" role="tablist">

                                 <li class="nav-item" role="presentation">

                                     <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Undergraduates Programs</button>

                                 </li>

                                 <li class="nav-item" role="presentation">

                                     <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Postgraduates Programs</button>

                                 </li>

                             </ul>

                         </div>

                     </div>

                 </div>

             </div>

         </div>

         <div class="programs-tab-content">

             <div class="tab-content" id="pills-tabContent">

                 <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">

                     <div class="swiper programs-slider_2">

                         <div class="swiper-wrapper">

                             <div class="swiper-slide">

                                 <div class="single-programs-card">

                                     <div class="image">

                                         <a class="text-decoration-none" href="{{ route('mechanical-department') }}">

                                             <img src="{{ asset('assets/img/new-images/mechanical.webp')}}" alt="programs-image">

                                         </a>

                                     </div>

                                     <div class="content">

                                         <h3>

                                             <a class="text-decoration-none" href="{{ route('mechanical-department') }}">Mechanical</a>

                                         </h3>

                                         <p>Designing and analyzing mechanical systems.
                                             Applying physics and materials for practical solutions....</p>

                                         <a class="text-decoration-none arrow-btn mb-3" href="{{ route('mechanical-department') }}">

                                             Know More

                                             <i class="flaticon-right-arrow"></i>

                                         </a>

                                     </div>

                                 </div>

                             </div>

                             <div class="swiper-slide">

                                 <div class="single-programs-card">

                                     <div class="image">

                                         <a class="text-decoration-none" href="{{ route('civil-engineering') }}">

                                             <img src="{{ asset('assets/img/new-images/dept/civil.webp')}}" alt="programs-image">

                                         </a>



                                     </div>

                                     <div class="content">

                                         <h3>

                                             <a class="text-decoration-none" href="{{ route('civil-engineering') }}">Civil</a>

                                         </h3>

                                         <p>Planning and maintaining infrastructure projects.
                                             Ensuring safety and sustainability in construction....</p>

                                         <a class="text-decoration-none arrow-btn mb-3" href="{{ route('civil-engineering') }}">

                                             Know More

                                             <i class="flaticon-right-arrow"></i>

                                         </a>

                                     </div>

                                 </div>

                             </div>

                             <div class="swiper-slide">

                                 <div class="single-programs-card">

                                     <div class="image">

                                         <a class="text-decoration-none" href="{{ route('electronic-communication') }}">

                                             <img src="{{ asset('assets/img/new-images/ece.webp')}}" alt="programs-image">

                                         </a>



                                     </div>

                                     <div class="content">

                                         <h3>

                                             <a class="text-decoration-none" href="{{ route('electronic-communication') }}">ECE</a>

                                         </h3>

                                         <p>Designing electronic devices and communication systems.
                                             Working with signals, embedded systems, and networks....</p>

                                         <a class="text-decoration-none arrow-btn mb-3" href="{{ route('electronic-communication') }}">

                                             Know More

                                             <i class="flaticon-right-arrow"></i>

                                         </a>

                                     </div>

                                 </div>

                             </div>

                             <div class="swiper-slide">

                                 <div class="single-programs-card">

                                     <div class="image">

                                         <a class="text-decoration-none" href="{{ route('electrical-electronics') }}">

                                             <img src="{{ asset('assets/img/new-images/csc.webp')}}" alt="programs-image">

                                         </a>



                                     </div>

                                     <div class="content">

                                         <h3>

                                             <a class="text-decoration-none" href="{{ route('electrical-electronics') }}">EEE</a>

                                         </h3>

                                         <p>Managing electrical power and electronic systems.
                                             Focusing on energy, control, and renewable technologies....</p>

                                         <a class="text-decoration-none arrow-btn mb-3" href="{{ route('electrical-electronics') }}">

                                             Know More

                                             <i class="flaticon-right-arrow"></i>

                                         </a>

                                     </div>

                                 </div>

                             </div>

                             <div class="swiper-slide">

                                 <div class="single-programs-card">

                                     <div class="image">

                                         <a class="text-decoration-none" href="{{ route('cyber-security') }}">
                                             <img src="{{ asset('assets/img/new-images/cyber-security.webp')}}" alt="programs-image">
                                         </a>

                                     </div>

                                     <div class="content">

                                         <h3>

                                             <a class="text-decoration-none" href="{{ route('cyber-security') }}">Cyber Security</a>

                                         </h3>

                                         <p>Protecting systems and networks from cyber threats.
                                             Ensuring data privacy, security, and ethical hacking practices...</p>

                                         <a class="text-decoration-none arrow-btn mb-3" href="{{ route('cyber-security') }}">

                                             Know More

                                             <i class="flaticon-right-arrow"></i>

                                         </a>

                                     </div>

                                 </div>

                             </div>


                             <div class="swiper-slide">
                                 <div class="single-programs-card">
                                     <div class="image">
                                         <a class="text-decoration-none" href="{{ route('aiml') }}">
                                             <img src="{{ asset('assets/img/new-images/aiml.webp')}}" alt="programs-image">
                                         </a>
                                     </div>
                                     <div class="content">
                                         <h3><a class="text-decoration-none" href="{{ route('aiml') }}">AIML</a></h3>
                                         <p>Artificial Intelligence & Machine Learning (AIML) focuses on designing intelligent systems that learn from data to solve...</p>
                                         <a class="text-decoration-none arrow-btn mb-3" href="{{ route('aiml') }}">
                                             Know More
                                             <i class="flaticon-right-arrow"></i>
                                         </a>
                                     </div>
                                 </div>
                             </div>
                             <div class="swiper-slide">

                                 <div class="single-programs-card">

                                     <div class="image">

                                         <a class="text-decoration-none" href="{{ route('ai_ds') }}">

                                             <img src="{{ asset('assets/img/new-images/aids.webp')}}" alt="programs-image">

                                         </a>



                                     </div>

                                     <div class="content">

                                         <h3>

                                             <a class="text-decoration-none" href="{{ route('ai_ds') }}">AIDS</a>

                                         </h3>

                                         <p>Artificial Intelligence & Data Science (AIDS) focuses on AI and analytics to create smart, data-driven solutions...</p>

                                         <a class="text-decoration-none arrow-btn mb-3" href="{{ route('ai_ds') }}">

                                             Know More

                                             <i class="flaticon-right-arrow"></i>

                                         </a>

                                     </div>

                                 </div>

                             </div>
                             <div class="swiper-slide">

                                 <div class="single-programs-card">

                                     <div class="image">

                                         <a class="text-decoration-none" href="{{ route('computer-science') }}">

                                             <img src="{{ asset('assets/img/new-images/cse.webp')}}" alt="programs-image">

                                         </a>



                                     </div>

                                     <div class="content">

                                         <h3>

                                             <a class="text-decoration-none" href="{{ route('computer-science') }}">CSE</a>

                                         </h3>

                                         <p>Computer Science and Engineering (CSE) focuses on computing, programming, and emerging technologies to develop innovative software and systems...</p>

                                         <a class="text-decoration-none arrow-btn mb-3" href="{{ route('computer-science') }}">

                                             Know More

                                             <i class="flaticon-right-arrow"></i>

                                         </a>

                                     </div>

                                 </div>

                             </div>
                             <div class="swiper-slide">

                                 <div class="single-programs-card">

                                     <div class="image">

                                         <a class="text-decoration-none" href="{{ route('information-technology') }}">

                                             <img src="{{ asset('assets/img/new-images/it.webp')}}" alt="programs-image">

                                         </a>



                                     </div>

                                     <div class="content">

                                         <h3>

                                             <a class="text-decoration-none" href="{{ route('information-technology') }}">IT </a>

                                         </h3>

                                         <p>Information Technology (IT) emphasizes software, networks, and digital technologies to manage and secure information systems...</p>

                                         <a class="text-decoration-none arrow-btn mb-3" href="{{ route('information-technology') }}">

                                             Know More

                                             <i class="flaticon-right-arrow"></i>

                                         </a>

                                     </div>

                                 </div>

                             </div>

                         </div>
                     </div>
                 </div>

                 <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">

                     <div class="swiper programs-slider_2">

                         <div class="swiper-wrapper">

                             <div class="swiper-slide">

                                 <div class="single-programs-card">

                                     <div class="image">

                                         <a class="text-decoration-none" href="javascvript:void(0)">

                                             <img src="{{ asset('assets/img/new-images/vlsi.jpg')}}" alt="programs-image">

                                         </a>

                                     </div>

                                     <div class="content">

                                         <h3>

                                             <a class="text-decoration-none" href="javascvript:void(0)">M.E. VLSI DESIGN</a>

                                         </h3>

                                         <p>M.E. VLSI Design focuses on VLSI circuits and digital system design, preparing students for chip and embedded system development...</p>

                                         <a class="text-decoration-none arrow-btn mb-3" href="javascvript:void(0)">

                                             Know More

                                             <i class="flaticon-right-arrow"></i>

                                         </a>

                                     </div>

                                 </div>

                             </div>

                             <div class="swiper-slide">

                                 <div class="single-programs-card">

                                     <div class="image">

                                         <a class="text-decoration-none" href="javascvript:void(0)">

                                             <img src="{{ asset('assets/img/new-images/me-csc.webp')}}" alt="programs-image">

                                         </a>



                                     </div>

                                     <div class="content">

                                         <h3>

                                             <a class="text-decoration-none" href="javascvript:void(0)">M.E. CSE</a>

                                         </h3>

                                         <p>M.E. CSE focuses on advanced computing, algorithms, and software development, preparing students for careers in AI,...</p>

                                         <a class="text-decoration-none arrow-btn mb-3" href="javascvript:void(0)">

                                             Know More

                                             <i class="flaticon-right-arrow"></i>

                                         </a>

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
 <!-- End Programs Area -->


 <!-- Start Funfact Area -->
 <div class="funfact-area">

     <div class="round-one">

         <img src="{{ asset('assets/img/new-images/count-round.webp')}}">

     </div>

     <div class="round-two">

         <img src="{{ asset('assets/img/new-images/count-round.webp')}}">

     </div>

     <div class="container-wrapper">

         <div class="row g-0 justify-content-center count-parent py-5" data-cues="slideInUp">

             <div class="col-lg-3 col-sm-6 col-md-4 count-card">

                 <div class="single-funfact-info text-start">

                     <h2 class="mb-0"><i class="flaticon-mortarboard"></i></h2>

                     <h2 class="d-flex align-items-center justify-content-start mb-0">

                         <span class="counter">2400</span> +

                     </h2>

                     <p>Students Enrolled</p>

                 </div>

             </div>

             <div class="col-lg-3 col-sm-6 col-md-4 count-card">

                 <div class="single-funfact-info text-start">

                     <h2 class="mb-0"><i class="flaticon-book"></i></h2>

                     <h2 class="d-flex align-items-center justify-content-start mb-0">

                         <span class="counter">9</span> +

                     </h2>

                     <p>Overall Course</p>

                 </div>

             </div>

             <div class="col-lg-3 col-sm-6 col-md-4 count-card">

                 <div class="single-funfact-info text-start">

                     <h2 class="mb-0"><i class="flaticon-graduate"></i></h2>

                     <h2 class="d-flex align-items-center justify-content-start mb-0">

                         <span class="counter">10</span> +

                     </h2>

                     <p>Centre of Excellence</p>

                 </div>

             </div>

             <div class="col-lg-3 col-sm-6 col-md-4 count-card">

                 <div class="single-funfact-info text-start">

                     <h2 class="mb-0"><i class="flaticon-graduate"></i></h2>

                     <h2 class="d-flex align-items-center justify-content-start mb-0">

                         <span class="counter">10000</span> +

                     </h2>

                     <p>Students Graduated</p>

                 </div>

             </div>

         </div>

     </div>

 </div>
 <!-- End Funfact Area -->

 <!-- Start Blog Area -->
 <div class="blog-area ptb-60">

     <div class="container-wrapper">
         <div class="section-title text-center m-auto mb-3">
             <h4 class="sub-title"><span><i class="ri-graduation-cap-line fs-5 me-2"></i></span>Blog</h4>
             <h2>Read Our Latest News</h2>
         </div>

         <div class="row justify-content-center">

             @foreach($blog as $item)
             <div class="col-lg-4 col-md-6">

                 <div class="single-blog-card">

                     <div class="image">
                         <a class="text-decoration-none" >
                             <img src="{{ asset('public/uploads/blogs/' . $item->image) }}"
                                 alt="{{ $item->title }}"
                                 class="img-fluid">
                         </a>
                     </div>

                     <div class="content">

                         <div class="d-flex justify-content-between align-items-center">
                             <h4 class="mb-0">
                                 <form action="{{ route('blog-detail') }}" method="GET">
                                     <input type="hidden" name="id" value="{{ $item->id }}">
                                     <button type="submit" class="text-decoration-none border-0 bg-transparent p-0">
                                         {{ Str::limit($item->title, 60) }}
                                     </button>
                                 </form>
                             </h4>

                             <form action="{{ route('blog-detail') }}" method="GET">
                                 <input type="hidden" name="id" value="{{ $item->id }}">
                                 <button type="submit" class="border-0 bg-transparent p-0">
                                     <i class="flaticon-right-arrow"></i>
                                 </button>
                             </form>
                         </div>

                     </div>




                 </div>

             </div>
             @endforeach

         </div>

     </div>

 </div>
 <!-- End Blog Area -->

 <div class="training-placement ptb-60 bg-brand-linear">

     <div class="container-wrapper">

         <div class="training-section-header" data-cue="slideInUp">

             <h2 class="text-white">Training & Placements</h2>

             <p class="text-white">Empowering students with the skills and opportunities for a successful career.</p>

         </div>

         <div class="tp-grid">

             <div class="tp-card">

                 <div class="tp-icon">

                     <i class="fas fa-chalkboard-teacher"></i>

                 </div>

                 <h4>Skill Training</h4>

                 <p>Industry-ready training programs to boost technical and soft skills.</p>

             </div>

             <div class="tp-card">

                 <div class="tp-icon">

                     <i class="fas fa-briefcase"></i>

                 </div>

                 <h4>Placement Drives</h4>

                 <p>Regular on-campus drives with top MNCs and startups.</p>

             </div>

             <div class="tp-card">

                 <div class="tp-icon">

                     <i class="fas fa-user-graduate"></i>

                 </div>

                 <h4>Career Support</h4>

                 <p>Resume building, mock interviews, and career counseling.</p>

             </div>

         </div>

     </div>

 </div>


 <div class="ptb-60" id="social_presence">
     <div class="container-wrapper">
         <div class="section-title m-auto mb-4">
             <h4 class="sub-title"><span><i class="ri-graduation-cap-line fs-5 me-2"></i></span>Digital Reach</h4>
             <h2>Social Presence</h2>
         </div>

         <div class="row">
             <div class="col-lg-4 marg-btm-20">

                 <div id="fb-root" class="fb_reset">
                     <div style="position: absolute; top: -10000px; width: 0px; height: 0px;">
                         <div></div>
                     </div>
                 </div>

                 <div class="fb-like-box fb_iframe_widget"
                     data-href="https://www.facebook.com/SAKTHICOLLEGE"
                     data-width="100%" data-show-faces="false" data-header="true" data-stream="true"
                     data-show-border="true" fb-xfbml-state="rendered">

                     <span style="vertical-align: bottom; width: 100%; height: 395px;">
                         <iframe
                             width="100%" height="1000px"
                             title="fb:like_box Facebook Social Plugin"
                             frameborder="0" allowtransparency="true"
                             allowfullscreen="true" scrolling="no" allow="encrypted-media"
                             src="https://www.facebook.com/plugins/like_box.php?href=https%3A%2F%2Fwww.facebook.com%2FSAKTHICOLLEGE&amp;width=400&amp;height=395&amp;show_faces=false&amp;colorscheme=light&amp;stream=true&amp;show_border=true&amp;header=true"
                             style="border: none; visibility: visible; width: 100%; height: 395px;">
                         </iframe>
                     </span>
                 </div>


             </div>
             <div class="col-lg-4 marg-btm-20" style="max-height: 400px; overflow-y: auto;">
                 <blockquote class="twitter-tweet" data-theme="dark">
                     <p lang="ta" dir="ltr">
                         <a href="https://x.com/Scarletpimper20/status/1877340850625155382">#SreeSakthiEngineeringCollege</a><br>
                         Sree Sakthi Engineering College provides quality education, modern infrastructure, and skill development programs for students.
                         Our campus fosters innovation, research, and overall personality development.
                     </p>
                     &mdash; Sree Sakthi Engineering College (@SreeSakthiEC)
                     <a href="https://x.com/Scarletpimper20/status/1877340850625155382">September 26, 2025</a>
                 </blockquote>
                 <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>
             </div>
             <div class="col-lg-4 marg-btm-20">
                 <iframe
                     src="https://www.instagram.com/ssec_karamadai_official/embed"
                     width="100%"
                     height="400"
                     frameborder="0"
                     scrolling="no"
                     allowtransparency="true">
                 </iframe>
             </div>
         </div>
     </div>
 </div>
 <!-- Start Testimonial Area -->

 <div class="testimonial-area ptb-60 ">

     <div class="container-wrapper">

         <div class="col-12">

             <div class="testimonial-slider-info-2">

                 <div class="row">

                     <div class="col-md-4 col-12">

                         <div class="section-title text-start m-auto">

                             <h2 class="text-white">Student Feedback</h2>

                         </div>

                         <div>

                             <p class="text-white">Sree Sakthi Engineering College offers excellent learning opportunities with supportive faculty, industry-oriented curriculum, and hands-on labs. I feel well-prepared for my career.</p>

                         </div>

                         <div class="swiper-btn mt-4">

                             <div class="swiper-button-next"></div>

                             <div class="swiper-button-prev"></div>

                         </div>

                     </div>

                     <div class="col-md-8 col-12">

                         <div class="swiper testimonial-slider-2">

                             <div class="swiper-wrapper">

                                 <div class="swiper-slide">

                                     <div class="testimonial-slider-item">

                                         <ul class="list-unstyled ps-0 star-icon">

                                             <li class="d-inline-block"><i class="flaticon-star-1"></i></li>

                                             <li class="d-inline-block"><i class="flaticon-star-1"></i></li>

                                             <li class="d-inline-block"><i class="flaticon-star-1"></i></li>

                                             <li class="d-inline-block"><i class="flaticon-star-1"></i></li>

                                             <li class="d-inline-block"><i class="flaticon-star-1"></i></li>

                                         </ul>

                                         <p>The faculty at Sree Sakthi Engineering College are highly supportive, and the labs provide excellent hands-on experience. The curriculum prepares us well for industry challenges.</p>

                                         <div class="d-flex align-items-center justify-content-between">

                                             <div class="user d-flex align-items-center">

                                                 <div class="image">

                                                     <img src="{{ asset('assets/img/new-images/profile')}}.jpg" alt="testimonial-image">

                                                 </div>

                                                 <div class="content">

                                                     <h3>John Kumar</h3>

                                                     <span>CSE – IV Year </span>

                                                 </div>

                                             </div>

                                             <div class="quote-icon">

                                                 <i class="flaticon-quote"></i>

                                             </div>

                                         </div>

                                     </div>

                                 </div>

                                 <div class="swiper-slide">

                                     <div class="testimonial-slider-item">

                                         <ul class="list-unstyled ps-0 star-icon">

                                             <li class="d-inline-block"><i class="flaticon-star-1"></i></li>

                                             <li class="d-inline-block"><i class="flaticon-star-1"></i></li>

                                             <li class="d-inline-block"><i class="flaticon-star-1"></i></li>

                                             <li class="d-inline-block"><i class="flaticon-star-1"></i></li>

                                             <li class="d-inline-block"><i class="flaticon-star-1"></i></li>

                                         </ul>

                                         <p>I appreciate the practical approach to learning here. The workshops and seminars helped me gain confidence in electronics and communication projects.</p>

                                         <div class="d-flex align-items-center justify-content-between">

                                             <div class="user d-flex align-items-center">

                                                 <div class="image">

                                                     <img src="{{ asset('assets/img/new-images/profile.jpg')}}" alt="testimonial-image">

                                                 </div>

                                                 <div class="content">

                                                     <h3>Anita Ramesh</h3>

                                                     <span>ECE – III Year</span>

                                                 </div>

                                             </div>

                                             <div class="quote-icon">

                                                 <i class="flaticon-quote"></i>

                                             </div>

                                         </div>

                                     </div>

                                 </div>

                                 <div class="swiper-slide">

                                     <div class="testimonial-slider-item">

                                         <ul class="list-unstyled ps-0 star-icon">

                                             <li class="d-inline-block"><i class="flaticon-star-1"></i></li>

                                             <li class="d-inline-block"><i class="flaticon-star-1"></i></li>

                                             <li class="d-inline-block"><i class="flaticon-star-1"></i></li>

                                             <li class="d-inline-block"><i class="flaticon-star-1"></i></li>

                                             <li class="d-inline-block"><i class="flaticon-star-1"></i></li>

                                         </ul>

                                         <p>The college encourages research and innovation. The guidance from professors has been invaluable in completing my projects and internships.</p>

                                         <div class="d-flex align-items-center justify-content-between">

                                             <div class="user d-flex align-items-center">

                                                 <div class="image">

                                                     <img src="{{ asset('assets/img/new-images/profile.jpg')}}" alt="testimonial-image">

                                                 </div>

                                                 <div class="content">

                                                     <h3>Vignesh S</h3>

                                                     <span>Mechanical – IV Year </span>

                                                 </div>

                                             </div>

                                             <div class="quote-icon">

                                                 <i class="flaticon-quote"></i>

                                             </div>

                                         </div>

                                     </div>

                                 </div>

                                 <div class="swiper-slide">

                                     <div class="testimonial-slider-item">

                                         <ul class="list-unstyled ps-0 star-icon">

                                             <li class="d-inline-block"><i class="flaticon-star-1"></i></li>

                                             <li class="d-inline-block"><i class="flaticon-star-1"></i></li>

                                             <li class="d-inline-block"><i class="flaticon-star-1"></i></li>

                                             <li class="d-inline-block"><i class="flaticon-star-1"></i></li>

                                             <li class="d-inline-block"><i class="flaticon-star-1"></i></li>

                                         </ul>

                                         <p>The learning environment is excellent. I have developed both technical and soft skills through various activities and support from the faculty</p>

                                         <div class="d-flex align-items-center justify-content-between">

                                             <div class="user d-flex align-items-center">

                                                 <div class="image">

                                                     <img src="{{ asset('assets/img/new-images/profile.jpg')}}" alt="testimonial-image">

                                                 </div>

                                                 <div class="content">

                                                     <h3>Priya K</h3>

                                                     <span>IT – II Year </span>

                                                 </div>

                                             </div>

                                             <div class="quote-icon">

                                                 <i class="flaticon-quote"></i>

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

 </div>
 <!-- End Testimonial Area -->

 <!-- Start Upcoming Area -->
 <div class="upcoming-area ptb-60 latest-news">

     <div class="container-wrapper">

         <div class="row align-items-center">

             <div class="upcoming-content">

                 <div class="title">

                     <h4 class="sub-title"><span><i class="ri-graduation-cap-line fs-5 me-2"></i></span>Sports & Activities</h4>

                     <h2 class="mb-3">Medal's & Achivements</h2>

                 </div>

                 <div class="row">

                     <div class="swiper testimonial-slider-3">

                         <div class="swiper-wrapper">

                             <div class="swiper-slide">

                                 <div class="image-gallery">

                                     <img src="{{ asset('assets/img/new-images/sports.webp')}}" />

                                 </div>

                             </div>

                             <div class="swiper-slide">

                                 <div class="image-gallery">

                                     <img src="{{ asset('assets/img/new-images/sports-2.webp')}}" />

                                 </div>

                             </div>

                             <div class="swiper-slide">

                                 <div class="image-gallery">

                                     <img src="{{ asset('assets/img/new-images/sports-3.webp')}}" />

                                 </div>

                             </div>

                             <div class="swiper-slide">

                                 <div class="image-gallery">

                                     <img src="{{ asset('assets/img/new-images/sports-4.webp')}}" />

                                 </div>

                             </div>

                             <div class="swiper-slide">

                                 <div class="image-gallery">

                                     <img src="{{ asset('assets/img/new-images/sports-2.webp')}}" />

                                 </div>

                             </div>

                             <div class="swiper-slide">

                                 <div class="image-gallery">

                                     <img src="{{ asset('assets/img/new-images/sports-3.webp')}}" />

                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </div>
 <script defer>
     document.addEventListener("DOMContentLoaded", () => {
         const menuItems = document.querySelectorAll(".responsive-menu-list");

         menuItems.forEach((item, index) => {

             item.addEventListener("click", function() {
                 if (this.classList.contains("active")) {
                     // If already active → remove it
                     this.classList.remove("active");
                 } else {
                     // Otherwise → remove from all, then activate only this
                     menuItems.forEach(li => li.classList.remove("active"));
                     this.classList.add("active");
                 }
             });
         });
     });
 </script>
 @endsection
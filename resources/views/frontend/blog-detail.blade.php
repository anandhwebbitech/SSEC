@extends('frontend.app')
 @section('content')

    <section class="event-details py-5">
        <div class="container-wrapper">
            <div class="row">
                <!-- <div class="col-lg-8">
                    <div class="event-image">
                        <img src="assets/img/new-images/blog/blog-detail.webp" class="img-fluid mb-4" alt="Event Image">
                    </div>
                    <div class="blog-detail-header">
                        <h2 class="event-title mb-3">Cultural Exchange</h2>
                        <ul class="event-meta mb-4">
                            <li><strong>Date:</strong> 25 January 2025</li>
                        </ul>
                    </div>
                    <p class="event-desc">The day began with the Onam festivities, celebrating Kerala’s vibrant harvest festival. The campus exuded traditional charm with a magnificent Pookkalam (floral carpet) adorning the main entrance, beautifully crafted by students and faculty members together. Both students and staff embraced the festive spirit by wearing traditional Kerala attire—set mundu and kasavu saree—adding authenticity and grace to the occasion.</p>
                    <p class="event-desc">The cultural events featured Thiruvathira and Kaikottikali performances, Chenda melam (traditional drum ensemble), and fun-filled activities such as payasam-making competitions. A lively procession of King Mahabali, portrayed by a student, captivated everyone’s attention. The celebration culminated in a grand Onam Sadhya, a traditional Kerala feast served on banana leaves, symbolizing unity, joy, and togetherness across the SSEC community.</p>
                    <blockquote class="event-quote mt-4 p-3 rounded">
                        “A celebration of talent, creativity, and togetherness.”
                    </blockquote>
                </div> -->
                <div class="col-lg-8">

                    <div class="event-image">
                        <img src="{{ asset('public/uploads/blogs/' . $blog->image) }}" 
                            class="img-fluid mb-4" 
                            alt="{{ $blog->title }}">
                    </div>

                    <div class="blog-detail-header">
                        <h2 class="event-title mb-3">{{ $blog->title }}</h2>

                        <ul class="event-meta mb-4">
                            <li><strong>Date:</strong>
                                {{ \Carbon\Carbon::parse($blog->created_at)->format('d F Y') }}
                            </li>
                        </ul>
                    </div>

                    <p class="event-desc">
                        {{ $blog->description}}
                    </p>

                </div>
                <div class="col-lg-4">
                    <div class="side-card p-3 mb-4">
                        <h5 class="mb-3">Related Blogs</h5>
                        <div class="side-item mb-3">
                            <h6 class="mb-1">Literary Voices</h6>
                            <small>10 Feb 2025</small>
                        </div>
                        <div class="side-item mb-3">
                            <h6 class="mb-1">Bridging Cultures</h6>
                            <small>18 Feb 2025</small>
                        </div>
                        <div class="side-item">
                            <h6 class="mb-1">Global Perspectives</h6>
                            <small>25 Mar 2025</small>
                        </div>
                    </div>
                </div>
            </div> 
        </div>
    </section>

  @endsection

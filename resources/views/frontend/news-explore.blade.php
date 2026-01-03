@extends('frontend.app')
@section('content')

<section class="event-details py-5">
    <div class="container-wrapper">

        <div class="row">
            <div class="col-lg-8">

                <div class="event-image">
                    <img  src="{{ asset('public/uploads/events/' . $Newsandevent->image) }}"
                        class="img-fluid mb-4"
                        alt="Event Image">
                </div>

                <div class="blog-detail-header">
                    <h2 class="event-title mb-3">{{ $Newsandevent->title }}</h2>

                    <ul class="event-meta mb-4">
                        <li><strong>Date:</strong>
                            {{ \Carbon\Carbon::parse($Newsandevent->date)->format('d F Y') }}
                        </li>
                    </ul>
                </div>

                <p class="event-desc">{{ $Newsandevent->description }}</p>

            </div>
            <div class="col-lg-4">
                <div class="side-card p-3 mb-4">
                    <h5 class="mb-3">Upcoming Events</h5>
                    <div class="side-item mb-3">
                        <h6 class="mb-1">Teachers’ Day Celebration</h6>
                        <small>10 Feb 2025</small>
                    </div>
                    <div class="side-item mb-3">
                        <h6 class="mb-1">SSEC Sangamam 2K25 – Fresher’s Day</h6>
                        <small>18 Feb 2025</small>
                    </div>
                    <div class="side-item">
                        <h6 class="mb-1">Alumni Meet</h6>
                        <small>25 Mar 2025</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <h3 class="spl-sub-title mb-3">Photo Gallery</h3>
            <div class="gallery-images">
                <div class="gallery">
                    <div class="row">
                        @forelse($eventImages as $key => $image)
                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                <img 
                                    class="w-100 m-auto mb-3 mx-2"
                                    src="{{ asset('public/uploads/event_images/'.$image->image) }}"
                                    alt="Event Image {{ $key + 1 }}"
                                    onclick="openLightbox(this)">
                            </div>
                        @empty
                            <div class="col-12">
                                <p class="text-center text-muted">No images available</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
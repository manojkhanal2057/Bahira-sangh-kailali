@extends('frontend.layouts.master')

@section('content')
    <!-- Page Title -->
    <div class="page-title light-background">
        <div class="background-image-wrapper">
            <div class="overlay"></div>
            <div class="container">
                <h1 class="display-4 fw-bold text-white mb-2">BAHIRA SANGH KAILALI</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ url('/') }}"><i class="fas fa-home me-1"></i> Home</a></li>
                        <li class="current">Image Gallery</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!-- Main Gallery Section -->
    <section class="py-5 premium-gallery-section" style="background-color: #f8faff;">
        <div class="container py-5 mt-3">

            <!-- Section Header -->
            <div class="text-center mb-5 pb-3">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 fw-bold text-uppercase" style="letter-spacing: 1.5px; font-size: 0.8rem;">
                    Our Memories
                </span>
                <h2 class="display-5 fw-bold text-dark mb-3">Image Gallery</h2>
                <p class="text-secondary mx-auto" style="max-width: 600px; font-size: 1.1rem;">
                    Explore the moments, events, and the impact we are creating together in the deaf community.
                </p>
            </div>

            <!-- Premium Thumbnail Grid -->
            <div class="premium-gallery-grid">
                @forelse ($galleries as $index => $gallery)
                    <div class="gallery-item shadow-sm rounded-4"
                         data-index="{{ $index }}"
                         data-src="{{ asset($gallery->image) }}"
                         data-caption="{{ $gallery->title ?? 'Gallery Image' }}">

                        <img src="{{ asset($gallery->image) }}" alt="{{ $gallery->title ?? 'Gallery Image' }}" loading="lazy">

                        <!-- Hover Overlay -->
                        <div class="gallery-overlay rounded-4">
                            <div class="overlay-content text-center">
                                <div class="zoom-icon-box bg-white text-primary rounded-circle mb-2 mx-auto d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="fas fa-search-plus fs-4"></i>
                                </div>
                                <h6 class="text-white fw-bold mb-0 px-3 text-truncate">{{ $gallery->title ?? 'View Image' }}</h6>
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- Empty State -->
                    <div class="col-12 text-center py-5">
                        <div class="empty-gallery-box p-5 bg-white rounded-4 shadow-sm border border-light mx-auto" style="max-width: 500px;">
                            <div class="bg-light text-secondary rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                                <i class="fas fa-images fs-1"></i>
                            </div>
                            <h4 class="fw-bold text-dark">No Images Found</h4>
                            <p class="text-muted mb-0">We are currently updating our gallery. Please check back later!</p>
                        </div>
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    <!-- Premium Lightbox -->
    <div class="premium-lightbox" id="customLightbox">
        <!-- Close Button -->
        <button class="lightbox-close btn btn-link text-white shadow-none" id="lightboxClose" title="Close (Esc)">
            <i class="fas fa-times fs-2"></i>
        </button>

        <!-- Main Content -->
        <div class="lightbox-content-wrapper text-center">
            <img class="lightbox-img shadow-lg rounded-3" id="lightboxImage" src="" alt="Enlarged Image">
            <div class="lightbox-caption mt-3 fw-medium text-white fs-5" id="lightboxCaption"></div>
        </div>

        <!-- Navigation Buttons -->
        <button class="lightbox-nav-btn lightbox-prev" id="lightboxPrev" title="Previous (Left Arrow)">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button class="lightbox-nav-btn lightbox-next" id="lightboxNext" title="Next (Right Arrow)">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>

@endsection



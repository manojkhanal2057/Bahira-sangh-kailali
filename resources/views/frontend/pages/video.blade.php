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
                        <li class="current">Video Gallery</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!-- Premium Video Gallery Section -->
    <section class="py-5" style="background-color: #f8faff;">
        <div class="container py-4">

{{-- 
<span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 fw-bold text-uppercase tracking-wide"><font dir="auto" style="vertical-align: inherit;"><font dir="auto" style="vertical-align: inherit;">
                        हाम्रो यात्रा
                    </font></font></span> --}}

            <!-- Section Header -->
            <div class="text-center mb-5 pb-2">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 fw-bold text-uppercase tracking-wide" style="letter-spacing: 1.5px; font-size: 0.8rem;">
                    <i class="fas fa-play-circle me-1"></i> Watch & Learn
                </span>
                <h2 class="display-6 fw-bold text-dark">Our Video Gallery</h2>
                <p class="text-muted mx-auto mt-2" style="max-width: 600px;">
                    Explore our collection of videos, events, and awareness campaigns.
                </p>
            </div>

            <div class="row g-4">

                <!-- Main Video Player (Left Side) -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden premium-player-card">
                        <!-- 16:9 Responsive Iframe Container -->
                        <div class="ratio ratio-16x9 bg-dark">
                            <iframe id="mainVideoPlayer" src="{{ $video['url'] ?? '' }}" allowfullscreen frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
                        </div>
                        <div class="card-body p-4 bg-white">
                            <h4 class="fw-bold text-dark mb-1" id="mainVideoTitle">Featured Video</h4>
                            <p class="text-muted mb-0 small">Now Playing</p>
                        </div>
                    </div>
                </div>

                <!-- Scrollable Playlist (Right Side) -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 premium-playlist-card h-100 bg-white">
                        <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4">
                            <h5 class="fw-bold text-dark mb-0">
                                <i class="fas fa-list-ul me-2 text-primary"></i> More Videos
                            </h5>
                        </div>

                        <!-- Playlist Body with Custom Scrollbar -->
                        <div class="card-body p-3 custom-scrollbar" style="max-height: 520px; overflow-y: auto;">
                            <div class="playlist-wrapper d-flex flex-column gap-2">

                                @forelse ($othervideos as $vid)
                                    @php
                                        // Image Fallback Logic
                                        $imgSrc = !empty($vid['image']) ? asset('upload/images/videos/'.$vid['image']) : '//img.youtube.com/vi/1TYl3jhfEDA/default.jpg';
                                    @endphp

                                    <div class="playlist-item p-2 rounded-3 d-flex gap-3 align-items-center"
                                         data-video-url="{{ $vid['url'] }}"
                                         data-video-title="{{ $vid['title'] ?? 'Watch Video' }}">

                                        <!-- Thumbnail -->
                                        <div class="position-relative thumbnail-wrapper" style="width: 120px; flex-shrink: 0;">
                                            <img src="{{ $imgSrc }}" alt="Video Thumbnail" class="img-fluid rounded-3 object-fit-cover w-100" style="height: 75px;">
                                            <div class="play-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center rounded-3">
                                                <i class="fas fa-play text-white fs-5 drop-shadow"></i>
                                            </div>
                                        </div>

                                        <!-- Video Details -->
                                        <div class="d-flex flex-column justify-content-center pe-2">
                                            <h6 class="fw-bold text-dark mb-1 text-clamp-2" style="font-size: 0.95rem; line-height: 1.4;">
                                                {{ $vid['title'] ?? 'DAOK Campaign Video' }}
                                            </h6>
                                            <span class="badge bg-light text-secondary border px-2 py-1 rounded-pill" style="font-size: 0.7rem; width: fit-content;">
                                                <i class="fas fa-play me-1"></i> Play
                                            </span>
                                        </div>

                                    </div>
                                @empty
                                    <!-- Empty Playlist State -->
                                    <div class="text-center py-5">
                                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                            <i class="fas fa-video-slash text-secondary fs-3"></i>
                                        </div>
                                        <p class="text-muted fw-medium mb-0">No more videos available.</p>
                                    </div>
                                @endforelse

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection






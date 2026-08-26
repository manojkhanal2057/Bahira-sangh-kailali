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
                        <li class="current">Notice Board</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!-- Main Notice Section -->
    <section class="py-5 premium-notice-section" style="background-color: #f8faff;">
        <div class="container py-4">

            <!-- Section Header -->
            <div class="text-center mb-5 pb-3">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 fw-bold text-uppercase tracking-wide">
                    Updates & Announcements
                </span>
                <h2 class="display-5 fw-bold text-dark mb-3">Notice Board</h2>
                <p class="text-secondary mx-auto" style="max-width: 600px; font-size: 1.1rem;">
                    Stay updated with the latest news, events, and opportunities in the Deaf community.
                </p>
            </div>

            <!-- Notices Grid -->
            <div class="row g-4">
                <!-- Forelse loop handles both Data and Empty State -->
                @forelse($notices as $notice)
                    <div class="col-md-6 col-lg-4">
                        <div class="card premium-notice-card h-100 border-0 rounded-4 shadow-sm bg-white overflow-hidden transition-hover">

                            <!-- Top Accent Line -->
                            <div class="card-accent-top bg-primary"></div>

                            <div class="card-body p-4 d-flex flex-column">
                                <!-- Meta Info: Date & Badge -->
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom border-light">
                                    <div class="text-muted fw-medium small d-flex align-items-center">
                                        <i class="far fa-calendar-alt text-primary me-2 fs-6"></i>
                                        {{ $notice->created_at ? $notice->created_at->format('d M Y') : 'Recent' }}
                                    </div>
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 fw-semibold">Notice</span>
                                </div>

                                <!-- Title -->
                                <h4 class="card-title fw-bold text-dark mb-3 text-clamp-2" title="{{ $notice->title }}">
                                    {{ $notice->title }}
                                </h4>

                                <!-- Description (HTML Tags Stripped for clean UI) -->
                                <div class="card-text text-muted small mb-4 text-clamp-3" style="line-height: 1.6;">
                                    {!! strip_tags($notice->description) !!}
                                </div>

                                <!-- Read More Button -->
                                <div class="mt-auto pt-2">
                                    <!-- Replace '#' with your actual route e.g., route('notice.show', $notice->id) -->
                                    <a href="#" class="btn btn-outline-primary rounded-pill w-100 fw-semibold btn-hover-lift py-2">
                                        Read Details <i class="fas fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- Empty State (When no notices are available) -->
                    <div class="col-12 text-center py-5">
                        <div class="p-5 bg-white rounded-4 shadow-sm border border-light mx-auto" style="max-width: 500px;">
                            <div class="bg-light text-secondary rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                                <i class="fas fa-bullhorn fs-1 text-primary"></i>
                            </div>
                            <h4 class="fw-bold text-dark">No Notices Available</h4>
                            <p class="text-muted mb-0">There are currently no active notices. Please check back later.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Premium Pagination -->
            <div class="d-flex justify-content-center mt-5 pt-3">
                <nav aria-label="Page navigation">
                    <ul class="pagination premium-pagination mb-0">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1"><i class="fas fa-chevron-left"></i></a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#"><i class="fas fa-chevron-right"></i></a>
                        </li>
                    </ul>
                </nav>
            </div>

        </div>
    </section>
@endsection



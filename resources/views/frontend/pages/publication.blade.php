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
                        <li class="current">Publications</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!-- Main Content Section -->
    <section class="py-5" style="background-color: #f8faff;">
        <div class="container py-4">

            <!-- Section Header -->
            <div class="text-center mb-5 pb-3">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 fw-bold text-uppercase tracking-wide">
                    Knowledge Hub
                </span>
                <h2 class="display-5 fw-bold text-dark mb-3">Community Publications</h2>
                <p class="text-secondary mx-auto" style="max-width: 650px; font-size: 1.1rem;">
                    Discover research, educational resources, reports, and stories published for and by the Deaf community.
                </p>
            </div>

            <!-- ==========================================
                 FEATURED PUBLICATION CARD
            =========================================== -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden featured-pub-card">
                        <div class="row g-0">
                            <!-- Left: Image -->
                            <div class="col-lg-4 col-md-5 position-relative">
                                <img src="https://images.unsplash.com/photo-1589998059171-988d887df646?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                                     class="w-100 h-100 object-fit-cover" alt="Featured Publication" style="min-height: 280px;">
                                <div class="position-absolute top-0 start-0 m-3">
                                    <span class="badge bg-primary px-3 py-2 rounded-pill shadow-sm fw-bold">
                                        <i class="fas fa-star me-1 text-warning"></i> Featured
                                    </span>
                                </div>
                            </div>

                            <!-- Right: Content -->
                            <div class="col-lg-8 col-md-7">
                                <div class="card-body p-4 p-lg-5 d-flex flex-column justify-content-between h-100 bg-white">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold px-3 py-1 rounded-pill">
                                                Comprehensive Guide
                                            </span>
                                            <small class="text-muted fw-medium">
                                                <i class="far fa-calendar-alt me-1 text-primary"></i> June 15, 2023
                                            </small>
                                        </div>

                                        <h3 class="fw-bold text-dark mb-3">Deaf Culture: A Comprehensive Guide</h3>

                                        <p class="text-secondary mb-4" style="line-height: 1.7;">
                                            This groundbreaking publication explores the rich history, traditions, and contemporary issues of Deaf culture worldwide. The comprehensive volume includes contributions from Deaf scholars and community advocates.
                                        </p>

                                        <div class="d-flex flex-wrap gap-2 mb-4">
                                            <span class="badge bg-light text-secondary border px-3 py-1 rounded-pill">Education</span>
                                            <span class="badge bg-light text-secondary border px-3 py-1 rounded-pill">Culture</span>
                                            <span class="badge bg-light text-secondary border px-3 py-1 rounded-pill">History</span>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                        <small class="text-muted fw-semibold">
                                            <i class="fas fa-user-edit me-1 text-primary"></i> Dr. Sarah Johnson
                                        </small>
                                        <a href="#" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm btn-hover-lift">
                                            <i class="fas fa-file-pdf me-2"></i> Download PDF
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ==========================================
                 PUBLICATIONS GRID (Loop from Database)
            =========================================== -->
            <div class="row g-4">
                @forelse ($publications as $key => $value)
                    <div class="col-lg-4 col-md-6">
                        <div class="card pub-card h-100 border-0 rounded-4 overflow-hidden shadow-sm bg-white transition-hover">

                            <!-- Thumbnail with Category Badge -->
                            <div class="position-relative overflow-hidden pub-img-wrapper" style="height: 220px;">
                                <img src="{{ asset('upload/images/publications/'.$value->image) }}" class="w-100 h-100 object-fit-cover" alt="{{ $value->title }}">
                                <div class="position-absolute top-0 start-0 m-3">
                                    <span class="badge bg-white text-dark shadow-sm px-3 py-1 rounded-pill fw-semibold" style="font-size: 0.75rem;">
                                        <i class="fas fa-book me-1 text-primary"></i> Publication
                                    </span>
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="card-body p-4 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <small class="text-muted fw-medium">
                                            <i class="far fa-clock me-1 text-primary"></i> {{ $value->created_at ? $value->created_at->format('M d, Y') : 'Recent' }}
                                        </small>
                                    </div>

                                    <h5 class="fw-bold text-dark mb-2 text-clamp-2" title="{{ $value->title }}">
                                        {{ $value->title }}
                                    </h5>

                                    <div class="text-muted small mb-4 text-clamp-3" style="line-height: 1.6;">
                                        {!! strip_tags($value->description) !!}
                                    </div>
                                </div>

                                <!-- Action Button -->
                                <div class="pt-3 border-top mt-auto">
                                    <a href="{{ asset('upload/images/publications/' . $value->file) }}"
                                       class="btn btn-outline-primary rounded-pill w-100 py-2 fw-semibold btn-hover-lift d-flex align-items-center justify-content-center" download>
                                        <i class="fas fa-arrow-down me-2"></i> Download Document
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- Empty State -->
                    <div class="col-12 text-center py-5">
                        <div class="p-5 bg-white rounded-4 shadow-sm border border-light mx-auto" style="max-width: 500px;">
                            <div class="bg-light text-secondary rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                                <i class="fas fa-book-open fs-1 text-primary"></i>
                            </div>
                            <h4 class="fw-bold text-dark">No Publications Yet</h4>
                            <p class="text-muted mb-0">We are preparing new materials. Please check back soon!</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- ==========================================
                 PREMIUM PAGINATION
            =========================================== -->
            <div class="d-flex justify-content-center mt-5 pt-4">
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



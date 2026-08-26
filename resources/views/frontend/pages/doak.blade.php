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
                        <li class="current">DOAK Profile</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!-- Main Profile Section -->
    <section class="py-5 premium-profile-section" style="background-color: #f8faff;">
        <div class="container py-4">

            <!-- Section Header -->
            <div class="text-center mb-5 pb-2">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 fw-bold text-uppercase" style="letter-spacing: 1.5px; font-size: 0.8rem;">
                    Organization Overview
                </span>
                <h2 class="display-5 fw-bold text-dark">DOAK Profile</h2>
                <p class="text-muted mx-auto mt-2" style="max-width: 600px;">
                    Read our official profile document below to learn more about our history, objectives, and impact.
                </p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <!-- Document Toolbar -->
                    <div class="d-flex justify-content-between align-items-end mb-4 px-2">
                        <div>
                            <h5 class="fw-bold text-dark mb-1"><i class="fas fa-file-word text-primary me-2"></i>Official Profile Document</h5>
                            <span class="text-muted small">Auto-generated from Word Document</span>
                        </div>
                        <div>
                          <a href="{{ asset('daok-profile.docx') }}" class="btn btn-outline-primary rounded-pill px-4 fw-semibold shadow-sm btn-hover-lift" download>
    <i class="fas fa-download me-2"></i> Download (.docx)
</a>
                        </div>
                    </div>

                    <!-- Premium Document Viewer Card -->
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden document-viewer-card bg-white">
                        <div class="card-body p-4 p-md-5">

                            <!-- Premium Loading Spinner -->
                            <div id="docLoader" class="text-center py-5 my-5">
                                <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
                                <h5 class="fw-bold text-dark mt-4">Loading Document...</h5>
                                <p class="text-muted small">Please wait while we prepare the profile.</p>
                            </div>

                            <!-- Document Content (Hidden until loaded) -->
                            <div id="docPreview" class="premium-document-content d-none">
                                <!-- Mammoth JS will inject HTML here -->
                            </div>

                            <!-- Error State (Hidden by default) -->
                            <div id="docError" class="text-center py-5 my-5 d-none">
                                <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                                    <i class="fas fa-exclamation-triangle fs-2"></i>
                                </div>
                                <h5 class="fw-bold text-dark">Failed to load document</h5>
                                <p class="text-muted mb-4">We couldn't load the profile document at this time.</p>
                                <a href="{{ asset('DAOK Profile.docx') }}" class="btn btn-primary rounded-pill px-4" download>
                                    Download Directly
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

@endsection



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
                        <li class="current">VMGS of DAOK</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!-- Main Document Viewer Section -->
    <section class="py-5 premium-document-section" style="background-color: #f8faff;">
        <div class="container py-4">

            <!-- Section Header -->
            <div class="text-center mb-5 pb-2">
                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill mb-3 fw-bold text-uppercase" style="letter-spacing: 1.5px; font-size: 0.8rem;">
                    Our Direction
                </span>
                <h2 class="display-5 fw-bold text-dark">Vision, Mission, Goal & Strategy</h2>
                <p class="text-muted mx-auto mt-2" style="max-width: 650px;">
                    Explore the core foundations that guide our organization towards creating an inclusive and empowered Deaf community.
                </p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <!-- Document Toolbar -->
                    <div class="d-flex justify-content-between align-items-end mb-4 px-2">
                        <div>
                            <h5 class="fw-bold text-dark mb-1"><i class="fas fa-bullseye text-success me-2"></i>Official VMGS Document</h5>
                            <span class="text-muted small">Auto-generated from Word Document</span>
                        </div>
                        <div>
                            <!-- Rename your file to vmgs-of-daok.docx in the public folder -->
                            <a href="{{ asset('vmgs-of-daok.docx') }}" class="btn btn-outline-success rounded-pill px-4 fw-semibold shadow-sm btn-hover-lift" download>
                                <i class="fas fa-download me-2"></i> Download (.docx)
                            </a>
                        </div>
                    </div>

                    <!-- Premium Document Viewer Card -->
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden document-viewer-card bg-white">
                        <div class="card-body p-4 p-md-5">

                            <!-- Premium Loading Spinner -->
                            <div id="docLoader" class="text-center py-5 my-5">
                                <div class="spinner-border text-success" role="status" style="width: 3rem; height: 3rem;"></div>
                                <h5 class="fw-bold text-dark mt-4">Loading Document...</h5>
                                <p class="text-muted small">Please wait while we prepare the content.</p>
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
                                <p class="text-muted mb-4">We couldn't load the VMGS document at this time.</p>
                                <a href="{{ asset('vmgs-of-daok.docx') }}" class="btn btn-success rounded-pill px-4" download>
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



@push('scripts')
<!-- Mammoth JS CDN -->
<script src="https://unpkg.com/mammoth/mammoth.browser.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const docLoader = document.getElementById('docLoader');
    const docPreview = document.getElementById('docPreview');
    const docError = document.getElementById('docError');

    
    const fileUrl = "{{ asset('vmgs-of-daok.docx') }}";

    fetch(fileUrl)
        .then(response => {
            if (!response.ok) {
                throw new Error("Network response was not ok");
            }
            return response.arrayBuffer();
        })
        .then(arrayBuffer => mammoth.convertToHtml({ arrayBuffer: arrayBuffer }))
        .then(result => {
            // Hide Loader
            docLoader.classList.add('d-none');

            // Show Content
            docPreview.innerHTML = result.value;
            docPreview.classList.remove('d-none');
        })
        .catch(error => {
            console.error("Error loading document:", error);
            // Hide Loader
            docLoader.classList.add('d-none');
            // Show Error State
            docError.classList.remove('d-none');
        });
});
</script>
@endpush

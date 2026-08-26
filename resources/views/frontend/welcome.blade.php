@extends('frontend.layouts.master')

@section('content')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- ==========================================
         PREMIUM HERO CAROUSEL
)
=========================================== -->
<section class="premium-hero-section position-relative">
    <div id="heroCarousel" class="carousel slide carousel-fade h-100" data-bs-ride="carousel" data-bs-pause="false">

        <!-- Indicators (Sleek Dash Style) -->
        <div class="carousel-indicators premium-indicators">
            @foreach ($sliders as $key => $slider)
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $key }}"
                    class="{{ $key == 0 ? 'active' : '' }}" aria-current="{{ $key == 0 ? 'true' : 'false' }}"></button>
            @endforeach
        </div>

        <!-- Carousel Items -->
        <div class="carousel-inner h-100">
            @foreach ($sliders as $key => $slider)
                <div class="carousel-item h-100 {{ $key == 0 ? 'active' : '' }}">
                    <!-- Image & Gradient Overlay -->
                    <div class="premium-hero-bg" style="background-image: url('{{ asset('upload/images/sliders/' . $slider['image']) }}');"></div>
                    <div class="premium-hero-overlay"></div>

                    <!-- Caption -->
                    <div class="carousel-caption premium-caption container text-start d-flex align-items-center h-100">
                        <div class="row w-100">
                            <div class="col-lg-8 col-md-10 animate-fade-up">

                                <span class="badge bg-white   bg-opacity-25 text-white px-4 py-2 rounded-pill mb-4 border border-white border-opacity-25" style="letter-spacing: 2px; font-weight: 500; backdrop-filter: blur(4px);">
                                    EMPOWERING COMMUNITIES
                                </span>

                                <h1 class="display-4 fw-bolder text-white mb-4 hero-title text-shadow-sm">
                                    {{ $slider['title'] }}
                                </h1>

                                <!-- Restricted Description (Limits to 3 lines) -->
                                <div class="lead text-light mb-5 fw-normal hero-description text-opacity-75">
                                    {!! $slider['short_description'] !!}
                                </div>

                                <div class="d-flex flex-wrap gap-3">
                                    <a href="{{ route('frontend.donate') }}" class="btn btn-primary btn-lg rounded-pill px-5 py-3 shadow-lg fw-bold btn-hover-lift">
                                        Donate Now <i class="fas fa-heart ms-2"></i>
                                    </a>
                                    <a href="{{ route('frontend.volunter') }}" class="btn btn-outline-light btn-lg rounded-pill px-5 py-3 fw-bold btn-hover-lift" style="border-width: 2px;">
                                        Join Us
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Controls (Modern Glassmorphism) -->
        <button class="carousel-control-prev premium-control" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <div class="control-icon-wrapper">
                <i class="fas fa-arrow-left"></i>
            </div>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next premium-control" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <div class="control-icon-wrapper">
                <i class="fas fa-arrow-right"></i>
            </div>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</section>


<!-- ==========================================
     ABOUT US SECTION (Left Text + Right Image with X-Axis Shadow)
=========================================== -->
<section class="py-5 bg-white overflow-hidden about-section-premium position-relative">
    <div class="container py-5">
        <div class="row align-items-center g-5">

            <!-- Left Side: Text Content -->
            <div class="col-lg-6">
                <div class="pe-lg-4">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 fw-bold text-uppercase" style="letter-spacing: 1.5px; font-size: 0.8rem;">
                        Who We Are
                    </span>
                    <h2 class="display-5 fw-bold text-dark mb-4" style="line-height: 1.2;">
                        Dedicated to Empowering the Deaf Community
                    </h2>

                    <div class="lead text-secondary mb-4" style="line-height: 1.85; font-size: 1.1rem; text-align: justify;">
                        {!! $profile->introduction !!}
                    </div>

                    <div class="d-flex flex-wrap gap-3 pt-2">
                        <a href="{{ route('frontend.volunter') }}" class="btn btn-primary btn-lg px-5 py-3 rounded-pill fw-semibold shadow-sm btn-hover-lift">
                            Join Our Cause <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                        <a href="{{ route('frontend.donate') }}" class="btn btn-outline-primary btn-lg px-5 py-3 rounded-pill fw-semibold btn-hover-lift">
                            Support Us
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Side: Image with X-Axis Shadow & Floating Card -->
            <div class="col-lg-6">
                <div class="about-img-showcase position-relative">

                    <!-- X-Axis Extended Background Plate -->
                    <div class="about-backdrop-plate"></div>

                    <!-- Main Image Frame -->
                    <div class="about-image-card">
                        <img src="{{ asset('frontend/images/deaf-association-about.jpeg') }}" alt="About Deaf Association" class="img-fluid rounded-4 w-100 object-fit-cover">
                    </div>

                    <!-- Floating Badge (Bottom-Left overlap) -->
                    <div class="about-floating-card shadow-lg p-3 p-md-4 rounded-4 bg-white d-flex align-items-center gap-3">
                        <div class="floating-icon-box bg-primary text-white rounded-3 d-flex align-items-center justify-content-center">
                            <i class="fas fa-hands-helping fs-4"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold text-dark mb-0 fs-5">14+ Years</h4>
                            <p class="text-muted small mb-0 fw-semibold">Of Dedicated Service</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

    <!-- ==========================================
         OUR STORY SECTION (Image Offset Layout)
    =========================================== -->
    <section class="py-5" style="background-color: #f8faff;">
        <div class="container py-5">
            <div class="row align-items-center g-5">
                <!-- Image Side -->
                <div class="col-lg-6 position-relative">
                    <div class="position-absolute bg-primary rounded-4 opacity-10" style="top: -20px; left: -20px; right: 20px; bottom: 20px; z-index: 0;"></div>
                    <img src="{{ asset('frontend/images/hero1.jpg') }}" alt="Deaf community gathering" class="img-fluid rounded-4 shadow-lg position-relative" style="z-index: 1; object-fit: cover; height: 500px; width: 100%;">
                </div>

                <!-- Text Side -->
                <div class="col-lg-6">
                    <div class="ps-lg-4">
                        <h6 class="text-primary fw-bold text-uppercase tracking-wide mb-2">Our Journey</h6>
                        <h2 class="display-6 fw-bold text-dark mb-4">Our Story</h2>

                        <div class="story-content text-secondary">
                            <p class="mb-4" style="line-height: 1.8;">
                                Founded in 2010, Silent Voices began as a small community initiative by a group of deaf activists and hearing allies who recognized the systemic barriers faced by the deaf community in our society.
                            </p>
                            <p class="mb-4" style="line-height: 1.8;">
                                What started as sign language classes in a community center has grown into a nationwide movement with programs in education, employment, accessibility advocacy, and cultural preservation.
                            </p>
                            <div class="p-4 bg-white rounded-4 shadow-sm border-start border-4 border-primary mt-4">
                                <p class="mb-0 fw-semibold text-dark" style="font-style: italic;">
                                    "Today, we serve over 50,000 individuals annually through our various programs and initiatives, making us one of the leading organizations for deaf empowerment in the country."
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         CORE VALUES SECTION (Grid Cards)
    =========================================== -->
    <section class="py-5" style="background-color: #ffffff;">
        <div class="container py-5">
            <div class="text-center mb-5 pb-3">
                <h6 class="text-primary fw-bold text-uppercase tracking-wide mb-2">What Drives Us</h6>
                <h2 class="display-6 fw-bold text-dark">Our Core Values</h2>
            </div>

            <div class="row g-4">
                <!-- Value 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="value-card p-4 rounded-4 h-100 bg-light border-0 transition-hover">
                        <div class="icon-box mb-4 bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; font-size: 1.5rem;">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">Inclusion</h4>
                        <p class="text-muted mb-0">We believe in a society where deaf individuals fully participate in all aspects of life without barriers.</p>
                    </div>
                </div>

                <!-- Value 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="value-card p-4 rounded-4 h-100 bg-light border-0 transition-hover">
                        <div class="icon-box mb-4 bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; font-size: 1.5rem;">
                            <i class="fas fa-balance-scale"></i>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">Equality</h4>
                        <p class="text-muted mb-0">We advocate for equal rights and opportunities for deaf people in education, employment, and social participation.</p>
                    </div>
                </div>

                <!-- Value 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="value-card p-4 rounded-4 h-100 bg-light border-0 transition-hover">
                        <div class="icon-box mb-4 bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; font-size: 1.5rem;">
                            <i class="fas fa-globe"></i>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">Cultural Pride</h4>
                        <p class="text-muted mb-0">We celebrate deaf culture and sign language as vital and beautiful parts of human diversity.</p>
                    </div>
                </div>

                <!-- Value 4 -->
                <div class="col-lg-4 col-md-6">
                    <div class="value-card p-4 rounded-4 h-100 bg-light border-0 transition-hover">
                        <div class="icon-box mb-4 bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; font-size: 1.5rem;">
                            <i class="fas fa-fist-raised"></i>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">Empowerment</h4>
                        <p class="text-muted mb-0">We equip deaf individuals with the skills, knowledge, and confidence to advocate for themselves.</p>
                    </div>
                </div>

                <!-- Value 5 -->
                <div class="col-lg-4 col-md-6">
                    <div class="value-card p-4 rounded-4 h-100 bg-light border-0 transition-hover">
                        <div class="icon-box mb-4 bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; font-size: 1.5rem;">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">Collaboration</h4>
                        <p class="text-muted mb-0">We work in partnership with the deaf community, hearing allies, and organizations to create systemic change.</p>
                    </div>
                </div>

                <!-- Value 6 -->
                <div class="col-lg-4 col-md-6">
                    <div class="value-card p-4 rounded-4 h-100 bg-light border-0 transition-hover">
                        <div class="icon-box mb-4 bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; font-size: 1.5rem;">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">Innovation</h4>
                        <p class="text-muted mb-0">We develop creative and modern solutions to address the unique challenges faced by the deaf community.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         IMPACT STATS SECTION (Clean Counter Cards)
    =========================================== -->
    <section class="py-5" style="background-color: #f8faff;">
        <div class="container py-5">
            <div class="text-center mb-5 pb-2">
                <h6 class="text-primary fw-bold text-uppercase tracking-wide mb-2">Our Achievements</h6>
                <h2 class="display-6 fw-bold text-dark">Our Impact in Numbers</h2>
            </div>

            <div class="row g-4 text-center">
                <div class="col-lg-3 col-sm-6">
                    <div class="stat-card p-4 bg-white rounded-4 shadow-sm h-100 border transition-hover">
                        <div class="display-5 fw-bold text-primary mb-2">15K+</div>
                        <h6 class="fw-bold text-dark mb-1">Sign Language Students</h6>
                        <p class="text-muted small mb-0">Taught since 2010</p>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="stat-card p-4 bg-white rounded-4 shadow-sm h-100 border transition-hover">
                        <div class="display-5 fw-bold text-primary mb-2">2.5K</div>
                        <h6 class="fw-bold text-dark mb-1">Deaf Individuals</h6>
                        <p class="text-muted small mb-0">Placed in jobs last year</p>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="stat-card p-4 bg-white rounded-4 shadow-sm h-100 border transition-hover">
                        <div class="display-5 fw-bold text-primary mb-2">200+</div>
                        <h6 class="fw-bold text-dark mb-1">Schools Partnered</h6>
                        <p class="text-muted small mb-0">For inclusive education</p>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="stat-card p-4 bg-white rounded-4 shadow-sm h-100 border transition-hover">
                        <div class="display-5 fw-bold text-primary mb-2">45</div>
                        <h6 class="fw-bold text-dark mb-1">Advocacy Wins</h6>
                        <p class="text-muted small mb-0">Policy changes achieved</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         CALL TO ACTION (Gradient Banner)
    =========================================== -->
    <section class="cta-section position-relative py-5 overflow-hidden">
        <div class="cta-bg-gradient position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(135deg, #0d6efd 0%, #004494 100%); z-index: -1;"></div>
        <!-- Decorative Circles -->
        <div class="position-absolute bg-white opacity-10 rounded-circle" style="width: 300px; height: 300px; top: -100px; right: -50px; z-index: 0;"></div>
        <div class="position-absolute bg-white opacity-10 rounded-circle" style="width: 200px; height: 200px; bottom: -50px; left: -50px; z-index: 0;"></div>

        <div class="container py-5 text-center position-relative" style="z-index: 1;">
            <h2 class="display-5 fw-bold text-white mb-4">Join Us in Creating Change</h2>
            <p class="lead text-white text-opacity-75 mb-5 mx-auto" style="max-width: 700px;">
                Whether you're deaf, a hearing ally, or an organization looking to make a difference, we have opportunities for you to get involved.
            </p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="{{ route('frontend.volunter') }}" class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-bold text-primary shadow-lg btn-hover-lift">Volunteer With Us</a>
                <a href="{{ route('frontend.volunter') }}" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill fw-bold btn-hover-lift border-2">Partner With Us</a>
            </div>
        </div>
    </section>

    <!-- ==========================================
         NOTICE MODAL
    =========================================== -->
    <div class="modal fade" id="noticeModal" tabindex="-1" aria-labelledby="noticeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header bg-primary text-white border-0 py-3">
                    <h5 class="modal-title fw-bold" id="noticeModalTitle"><i class="fas fa-bell me-2"></i> Notice</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <div id="noticeModalContent" class="mb-4 text-secondary"></div>
                    <a id="noticeImageLink" href="#" target="_blank" class="d-inline-block text-decoration-none transition-hover">
                        <img id="noticeImage" src="" title="View Attachment" alt="Notice Image" class="img-fluid rounded-3 shadow-sm" style="max-height: 250px; display: none; object-fit: contain;">
                        <div id="viewAttachmentText" class="mt-2 text-primary fw-semibold" style="display: none;">
                            <i class="fas fa-external-link-alt me-1"></i> View Full Attachment
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        fetchNotice();

        function fetchNotice() {
            $.ajax({
                url: "{{ route('fetch.notice') }}",
                method: "GET",
                dataType: "json",
                success: function(response) {
                    if (response && response.title) {
                        document.getElementById("noticeModalTitle").innerHTML = `<i class="fas fa-bell me-2"></i> ${response.title}`;
                        document.getElementById("noticeModalContent").innerHTML = response.content;

                        const noticeImage = document.getElementById("noticeImage");
                        const noticeImageLink = document.getElementById("noticeImageLink");
                        const viewAttachmentText = document.getElementById("viewAttachmentText");

                        if (response.image_url) {
                            noticeImageLink.href = response.image_url;
                            noticeImage.src = response.image_url;
                            noticeImage.style.display = "block";
                            viewAttachmentText.style.display = "block";
                        } else {
                            noticeImage.style.display = "none";
                            viewAttachmentText.style.display = "none";
                        }

                        const noticeModal = new bootstrap.Modal(document.getElementById("noticeModal"));
                        noticeModal.show();
                    } else {
                        console.log("No active notice found.");
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Failed to fetch the notice:", error);
                },
            });
        }
    });
</script>
@endpush



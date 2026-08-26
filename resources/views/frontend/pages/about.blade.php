@extends('frontend.layouts.master')
@section('content')

   <div class="page-title light-background">
    <div class="background-image-wrapper">
        <div class="overlay"></div>
        <div class="container">
            <h1>BAHIRA SANGH KAILALI</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ url('/') }}"><i class="fas fa-home"></i> Home</a></li>
                    <li class="current">About</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
    <!-- About Hero Section -->
<!-- About Hero Section -->
<section class="about-hero py-5">
    <div class="container py-4">
        <div class="row align-items-center">

            <!-- Left Side: Text Content -->
            <div class="col-lg-6 mb-5 mb-lg-0 pe-lg-4">
                <h1 class="display-6 fw-bold mb-4" style="color: #0d6efd;">About DAOK</h1>
                <p class="lead mb-4 text-secondary" style="font-size: 1.1rem; line-height: 1.8; text-align: justify;">
                    Deaf Association of Kailali (DAOK) is a non-profit Non Governmental Organization. It is registered with District Administration Office Kailali with the registration number 1736 / 069 and Social Welfare Council Kathmandu. DAOK is established in the initiation and leadership of deaf youths aiming to achieve social justice developing and strengthening deaf people to ensure deaf right and overall development of their educational, economic and social aspect. We work by right based approach in coordination, collaboration and partnership to uplift deaf people through capacity building, empowerment and advocacy.
                </p>
                <div class="d-flex gap-3">
                    <a href="{{route('frontend.contact')}}" class="btn btn-primary btn-lg px-4 rounded-pill shadow-sm">Join Our Cause</a>
                    <a href="{{route('frontend.donate')}}" class="btn btn-outline-primary btn-lg px-4 rounded-pill">Donate Now</a>
                </div>
            </div>

            <!-- Right Side: Year Founded Card -->
            <div class="col-lg-6 d-flex justify-content-center justify-content-lg-end">
                <div class="daok-info-card shadow-lg">

                    <!-- Top Floating Icon -->
                    <div class="daok-card-icon-top">
                        <i class="far fa-clock"></i>
                    </div>

                    <!-- Year Section -->
                    <div class="text-center mb-5">
                        <h2 class="daok-year-text mb-0">2010</h2>
                        <p class="text-muted fw-bold mb-0" style="letter-spacing: 2.5px; font-size: 0.85rem;">YEAR FOUNDED</p>
                    </div>

                    <!-- Affiliation List -->
                    <div class="daok-info-list">

                        <!-- List Item 1 -->
                        <div class="daok-info-item d-flex align-items-center mb-3 p-3 rounded-4">
                            <div class="daok-item-icon bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center me-3">
                                <i class="fas fa-building"></i>
                            </div>
                            <div>
                                <span class="d-block text-muted small fw-bold text-uppercase" style="font-size: 0.75rem;">DAO Registration</span>
                                <strong class="d-block text-dark fs-5">1736 / 069</strong>
                            </div>
                        </div>

                        <!-- List Item 2 -->
                        <div class="daok-info-item d-flex align-items-center mb-3 p-3 rounded-4">
                            <div class="daok-item-icon bg-success bg-opacity-10 text-success rounded-3 d-flex align-items-center justify-content-center me-3">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div>
                                <span class="d-block text-muted small fw-bold text-uppercase" style="font-size: 0.75rem;">SWC Affiliation</span>
                                <strong class="d-block text-dark fs-5">Kathmandu</strong>
                            </div>
                        </div>

                        <!-- List Item 3 -->
                        <div class="daok-info-item d-flex align-items-center p-3 rounded-4">
                            <div class="daok-item-icon bg-warning bg-opacity-10 text-warning rounded-3 d-flex align-items-center justify-content-center me-3">
                                <i class="fas fa-hands-helping"></i>
                            </div>
                            <div>
                                <span class="d-block text-muted small fw-bold text-uppercase" style="font-size: 0.75rem;">Organization Type</span>
                                <strong class="d-block text-dark fs-5">Non-Profit NGO</strong>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

   <!-- ==========================================
         OUR STORY SECTION
    =========================================== -->
    <section class="py-5 bg-white overflow-hidden">
        <div class="container py-5 mt-4">
            <div class="row align-items-center g-5">
                <!-- Text Content -->
                <div class="col-lg-6 pe-lg-5">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 fw-bold text-uppercase tracking-wide">
                        Our Journey
                    </span>
                    <h2 class="display-5 fw-bold text-dark mb-4">How It All Started</h2>

                    <div class="story-content text-secondary" style="font-size: 1.1rem; line-height: 1.8;">
                        <p class="mb-4">
                            Founded in 2010, Silent Voices began as a small community initiative by a group of deaf activists and hearing allies who recognized the systemic barriers faced by the deaf community in our society.
                        </p>
                        <p class="mb-4">
                            What started as sign language classes in a community center has grown into a nationwide movement with programs in education, employment, accessibility advocacy, and cultural preservation.
                        </p>
                        <div class="p-4 bg-light rounded-4 shadow-sm border-start border-4 border-primary mt-4">
                            <p class="mb-0 fw-semibold text-dark" style="font-style: italic;">
                                "Today, we serve over 50,000 individuals annually through our various programs and initiatives, making us one of the leading organizations for deaf empowerment in the country."
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Image Side -->
                <div class="col-lg-6 position-relative">
                    <div class="about-image-wrapper">
                        <!-- Decorative Backdrop -->
                        <div class="position-absolute bg-primary rounded-4 opacity-10" style="top: 20px; left: 20px; right: -20px; bottom: -20px; z-index: 0;"></div>
                        <!-- Main Image -->
                        <img src="{{ asset('frontend/images/hero1.jpg') }}" alt="Deaf community gathering" class="img-fluid rounded-4 shadow-lg position-relative" style="z-index: 1; object-fit: cover; height: 500px; width: 100%;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         MISSION & VISION SECTION
    =========================================== -->
    <section class="py-5" style="background-color: #f8faff;">
        <div class="container py-5">
            <div class="text-center mb-5 pb-3">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 fw-bold text-uppercase tracking-wide">
                    Our Purpose
                </span>
                <h2 class="display-6 fw-bold text-dark">Mission & Vision</h2>
            </div>

            <div class="row g-4">
                <!-- Mission Card -->
                <div class="col-md-6">
                    <div class="premium-mission-card p-5 rounded-4 h-100 position-relative overflow-hidden bg-white shadow-sm transition-hover">
                        <!-- Large Background Icon -->
                        <i class="fas fa-bullseye position-absolute text-primary opacity-5" style="font-size: 15rem; top: -20px; right: -30px; z-index: 0;"></i>

                        <div class="position-relative z-1">
                            <div class="icon-box mb-4 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 70px; height: 70px; font-size: 1.8rem;">
                                <i class="fas fa-bullseye"></i>
                            </div>
                            <h3 class="fw-bold text-dark mb-4">Our Mission</h3>
                            <div class="text-muted" style="line-height: 1.8; font-size: 1.05rem;">
                                {!! $profile->mission !!}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Vision Card -->
                <div class="col-md-6">
                    <div class="premium-mission-card p-5 rounded-4 h-100 position-relative overflow-hidden bg-white shadow-sm transition-hover">
                        <!-- Large Background Icon -->
                        <i class="fas fa-eye position-absolute text-success opacity-5" style="font-size: 15rem; bottom: -20px; right: -30px; z-index: 0;"></i>

                        <div class="position-relative z-1">
                            <div class="icon-box mb-4 bg-success text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 70px; height: 70px; font-size: 1.8rem;">
                                <i class="fas fa-eye"></i>
                            </div>
                            <h3 class="fw-bold text-dark mb-4">Our Vision</h3>
                            <div class="text-muted" style="line-height: 1.8; font-size: 1.05rem;">
                                {!! $profile->vision !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         CORE VALUES SECTION
    =========================================== -->
    <section class="py-5 bg-white">
        <div class="container py-5">
            <div class="text-center mb-5 pb-3">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 fw-bold text-uppercase tracking-wide">
                    What Drives Us
                </span>
                <h2 class="display-6 fw-bold text-dark">Our Core Values</h2>
            </div>

            <div class="row g-4">
                <!-- Value 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="value-card p-4 rounded-4 h-100 bg-light border-0 transition-hover">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm me-3" style="width: 50px; height: 50px; font-size: 1.3rem;">
                                <i class="fas fa-users"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-0">Inclusion</h5>
                        </div>
                        <p class="text-muted mb-0">We believe in a society where deaf individuals fully participate in all aspects of life without barriers.</p>
                    </div>
                </div>

                <!-- Value 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="value-card p-4 rounded-4 h-100 bg-light border-0 transition-hover">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm me-3" style="width: 50px; height: 50px; font-size: 1.3rem;">
                                <i class="fas fa-balance-scale"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-0">Equality</h5>
                        </div>
                        <p class="text-muted mb-0">We advocate for equal rights and opportunities for deaf people in education, employment, and social participation.</p>
                    </div>
                </div>

                <!-- Value 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="value-card p-4 rounded-4 h-100 bg-light border-0 transition-hover">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm me-3" style="width: 50px; height: 50px; font-size: 1.3rem;">
                                <i class="fas fa-globe"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-0">Cultural Pride</h5>
                        </div>
                        <p class="text-muted mb-0">We celebrate deaf culture and sign language as vital parts of human diversity.</p>
                    </div>
                </div>

                <!-- Value 4 -->
                <div class="col-lg-4 col-md-6">
                    <div class="value-card p-4 rounded-4 h-100 bg-light border-0 transition-hover">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm me-3" style="width: 50px; height: 50px; font-size: 1.3rem;">
                                <i class="fas fa-fist-raised"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-0">Empowerment</h5>
                        </div>
                        <p class="text-muted mb-0">We equip deaf individuals with the skills, knowledge, and confidence to advocate for themselves.</p>
                    </div>
                </div>

                <!-- Value 5 -->
                <div class="col-lg-4 col-md-6">
                    <div class="value-card p-4 rounded-4 h-100 bg-light border-0 transition-hover">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm me-3" style="width: 50px; height: 50px; font-size: 1.3rem;">
                                <i class="fas fa-handshake"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-0">Collaboration</h5>
                        </div>
                        <p class="text-muted mb-0">We work in partnership with the deaf community, hearing allies, and other organizations to create systemic change.</p>
                    </div>
                </div>

                <!-- Value 6 -->
                <div class="col-lg-4 col-md-6">
                    <div class="value-card p-4 rounded-4 h-100 bg-light border-0 transition-hover">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm me-3" style="width: 50px; height: 50px; font-size: 1.3rem;">
                                <i class="fas fa-lightbulb"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-0">Innovation</h5>
                        </div>
                        <p class="text-muted mb-0">We develop creative solutions to address the unique challenges faced by the deaf community.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         IMPACT STATS SECTION
    =========================================== -->
    <section class="py-5" style="background-color: #0d6efd; background-image: linear-gradient(135deg, #0d6efd 0%, #004494 100%);">
        <div class="container py-5">
            <div class="row g-4 text-center">
                <div class="col-md-3 col-sm-6">
                    <div class="p-4 text-white">
                        <div class="display-4 fw-bold mb-2">15K+</div>
                        <h6 class="fw-bold text-white text-opacity-75 mb-1 text-uppercase tracking-wide">Sign Language Students</h6>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="p-4 text-white">
                        <div class="display-4 fw-bold mb-2">2.5K</div>
                        <h6 class="fw-bold text-white text-opacity-75 mb-1 text-uppercase tracking-wide">Deaf Individuals Placed</h6>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="p-4 text-white">
                        <div class="display-4 fw-bold mb-2">200+</div>
                        <h6 class="fw-bold text-white text-opacity-75 mb-1 text-uppercase tracking-wide">Schools Partnered</h6>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="p-4 text-white">
                        <div class="display-4 fw-bold mb-2">45</div>
                        <h6 class="fw-bold text-white text-opacity-75 mb-1 text-uppercase tracking-wide">Advocacy Wins</h6>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         TEAM / LEADERSHIP SECTION
    =========================================== -->
    <section class="py-5" style="background-color: #f8faff;">
        <div class="container py-5">
            <div class="text-center mb-5 pb-3">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 fw-bold text-uppercase tracking-wide">
                    The People Behind
                </span>
                <h2 class="display-6 fw-bold text-dark">Our Leadership</h2>
            </div>

            <div class="row g-4 justify-content-center">
                @foreach($teams as $team)
                <div class="col-lg-4 col-md-6">
                    <div class="team-premium-card bg-white rounded-4 overflow-hidden shadow-sm text-center h-100 transition-hover">
                        <div class="team-img-wrapper position-relative" style="height: 280px;">
                            <img src="{{ asset('upload/images/teams/'.$team['image']) }}" alt="{{ $team['name'] }}" class="w-100 h-100 object-fit-cover">
                        </div>
                        <div class="p-4">
                            <h4 class="fw-bold text-dark mb-1">{{ $team['name'] }}</h4>
                            <p class="text-primary fw-semibold mb-3">{{ $team['designation'] }}</p>
                            <div class="text-muted small text-clamp-3">
                                {!! $team['introduction'] !!}
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="text-center mt-5">
                <a href="#" class="btn btn-outline-primary btn-lg rounded-pill px-5 fw-bold btn-hover-lift">Meet Our Full Team</a>
            </div>
        </div>
    </section>

    <!-- ==========================================
         MESSAGE FROM DIRECTOR
    =========================================== -->
    <section class="py-5 bg-white">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-12 col-xl-10">

                    <div class="card shadow-lg border-0 overflow-hidden rounded-4">
                        <div class="row g-0 flex-column-reverse flex-lg-row">
                            <!-- Text Content -->
                            <div class="col-lg-7">
                                <div class="card-body p-4 p-md-5 d-flex flex-column justify-content-center h-100" style="background-color: #f8faff;">
                                    <span class="badge bg-primary text-white mb-4 align-self-start px-3 py-2 rounded-pill shadow-sm tracking-wide">
                                        <i class="fas fa-bullhorn me-2"></i> Director's Message
                                    </span>

                                    <blockquote class="blockquote mb-4 position-relative z-1">
                                        <i class="fas fa-quote-left text-primary opacity-25 position-absolute" style="font-size: 3rem; top: -15px; left: -15px; z-index: -1;"></i>
                                        <p class="fs-4 fw-medium text-dark" style="line-height: 1.6;">
                                            "Our mission is to break communication barriers and create a world where sign language connects everyone. Every hand movement tells a story, and we're here to amplify those voices."
                                        </p>
                                    </blockquote>

                                    <div class="text-secondary" style="font-size: 1.05rem; line-height: 1.7;">
                                        <p class="mb-3">
                                            Our responsibility goes beyond accessibility. It is about creating respectful, inclusive spaces where sign language users are heard, valued, and empowered.
                                        </p>
                                        <p class="mb-4 fw-semibold text-dark">
                                            Let's continue learning, listening, and signing our way to a more inclusive future.
                                        </p>
                                    </div>

                                    <div class="mt-auto pt-3">
                                        <a href="{{ route('frontend.contact') }}" class="btn btn-primary px-4 py-3 rounded-pill fw-bold shadow-sm btn-hover-lift">
                                            <i class="fas fa-envelope me-2"></i> Leave a Message
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Image Content -->
                            <div class="col-lg-5 position-relative">
                                <div class="h-100 position-relative" style="background: linear-gradient(135deg, #0d6efd 0%, #00d2ff 100%); min-height: 400px;">
                                    <!-- Decorative overlay circles -->
                                    <div class="position-absolute top-0 end-0 bg-white opacity-10 rounded-circle" style="width: 250px; height: 250px; transform: translate(30%, -30%);"></div>
                                    <div class="position-absolute bottom-0 start-0 bg-white opacity-10 rounded-circle" style="width: 300px; height: 300px; transform: translate(-30%, 30%);"></div>

                                    <!-- Director Image -->
                                    <div class="position-absolute w-100 h-100 d-flex align-items-end justify-content-center p-0">
                                        <img src="{{ asset('frontend/images/ceo1.png') }}" alt="CEO Profile Photo" class="img-fluid position-relative z-1" style="max-height: 100%; object-fit: contain; object-position: bottom;">
                                    </div>
                                </div>
                            </div>
                        </div>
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

        <div class="container py-5 text-center position-relative" style="z-index: 1;">
            <h2 class="display-5 fw-bold text-white mb-4">Join Us in Creating Change</h2>
            <p class="lead text-white text-opacity-75 mb-5 mx-auto" style="max-width: 700px;">
                Whether you're deaf, a hearing ally, or an organization looking to make a difference, we have opportunities for you to get involved.
            </p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="{{ route('frontend.volunter') }}" class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-bold text-primary shadow-lg btn-hover-lift">Volunteer</a>
                <a href="{{ route('frontend.contact') }}" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill fw-bold btn-hover-lift border-2">Partner With Us</a>
            </div>
        </div>
    </section>

@endsection


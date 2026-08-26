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
                        <li class="current">Contact Us</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!-- Main Contact Section -->
    <section class="premium-contact-section py-5" style="background-color: #f8faff;">
        <div class="container py-5 mt-3">
            <div class="row g-5">

                <!-- Left Column: Contact Information -->
                <div class="col-lg-5 pe-lg-5">
                    <div class="contact-info-wrapper h-100">
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 fw-bold text-uppercase" style="letter-spacing: 1.5px; font-size: 0.8rem;">
                            Get In Touch
                        </span>
                        <h2 class="display-5 fw-bold text-dark mb-4">Let's Start a Conversation</h2>
                        <p class="text-secondary mb-5" style="font-size: 1.1rem; line-height: 1.8;">
                            Have questions, want to volunteer, or need support? We are here to help. Reach out to us using the details below.
                        </p>

                        <!-- Info Card: Address -->
                        <div class="contact-info-card d-flex align-items-center mb-4 p-4 rounded-4 shadow-sm bg-white transition-hover">
                            <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-4" style="width: 65px; height: 65px; font-size: 1.6rem; flex-shrink: 0;">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold text-dark mb-1">Our Location</h5>
                                <p class="text-muted mb-0 fw-medium">{{ $contact->company_address }}</p>
                            </div>
                        </div>

                        <!-- Info Card: Phone -->
                        <div class="contact-info-card d-flex align-items-center mb-4 p-4 rounded-4 shadow-sm bg-white transition-hover">
                            <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-4" style="width: 65px; height: 65px; font-size: 1.6rem; flex-shrink: 0;">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold text-dark mb-1">Call Us</h5>
                                <p class="text-muted mb-0 fw-medium">{{ $contact->company_phone }}</p>
                            </div>
                        </div>

                        <!-- Info Card: Email -->
                        <div class="contact-info-card d-flex align-items-center p-4 rounded-4 shadow-sm bg-white transition-hover">
                            <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-4" style="width: 65px; height: 65px; font-size: 1.6rem; flex-shrink: 0;">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold text-dark mb-1">Email Us</h5>
                                <p class="text-muted mb-0 fw-medium">{{ $contact->company_email }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Contact Form -->
                <div class="col-lg-7">
                    <div class="contact-form-card p-4 p-md-5 rounded-4 shadow-lg bg-white position-relative overflow-hidden h-100">
                        <!-- Decorative Background Elements -->
                        <div class="position-absolute bg-primary rounded-circle opacity-10" style="width: 300px; height: 300px; top: -100px; right: -100px; z-index: 0;"></div>

                        <h3 class="fw-bold text-dark mb-4 position-relative z-1">Send Us a Message</h3>

                        <form action="{{ route('inquires.store') }}" method="POST" class="position-relative z-1">
                            @csrf
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label for="name" class="form-label fw-semibold text-secondary">Your Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-lg bg-light border-0 px-4" id="name" name="name" required placeholder="John Doe">
                                </div>
                                <div class="col-md-6">
                                    <label for="contact" class="form-label fw-semibold text-secondary">Phone Number</label>
                                    <input type="tel" class="form-control form-control-lg bg-light border-0 px-4" id="contact" name="contact" placeholder="+977 ...">
                                </div>
                                <div class="col-md-12">
                                    <label for="email" class="form-label fw-semibold text-secondary">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control form-control-lg bg-light border-0 px-4" id="email" name="email" required placeholder="john@example.com">
                                </div>
                                <div class="col-md-12">
                                    <label for="subject" class="form-label fw-semibold text-secondary">Subject <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-lg bg-light border-0 px-4" id="subject" name="subject" required placeholder="How can we help you?">
                                </div>
                                <div class="col-md-12">
                                    <label for="message" class="form-label fw-semibold text-secondary">Message <span class="text-danger">*</span></label>
                                    <textarea class="form-control bg-light border-0 px-4 py-3" id="message" name="message" rows="5" required placeholder="Write your message here..."></textarea>
                                </div>
                                <div class="col-12 mt-4 pt-2">
                                    <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 py-3 fw-bold w-100 shadow-sm btn-hover-lift">
                                        Send Message <i class="fas fa-paper-plane ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Full-Width Premium Map Section -->
    <section class="pb-5" style="background-color: #f8faff;">
        <div class="container pb-5">
            <div class="text-center mb-4">
                <h3 class="fw-bold text-dark">Find Us on the Map</h3>
            </div>
            <!-- Map Container -->
            <div class="map-premium-container rounded-4 overflow-hidden shadow-sm border border-white border-4 position-relative" style="height: 500px; background-color: #e9ecef;">
                {!! $contact->map ?? '<div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted"><i class="fas fa-map-marker-alt fs-1 me-2"></i> Map Not Available</div>' !!}
            </div>
        </div>
    </section>

@endsection



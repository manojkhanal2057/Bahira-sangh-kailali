
@extends('frontend.layouts.master')

@section('content')
    <!-- Page Title -->
    <div class="page-title light-background">
        <div class="background-image-wrapper">
            <div class="overlay"></div>
            <div class="container">
                <h1>BAHIRA SANGH KAILALI</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ url('/') }}"><i class="fas fa-home"></i> Home</a></li>
                        <li class="current">Donate</li>
                    </ol>
                    <p class="text-light mt-2">Help today because tomorrow you might be the one who needs more help!</p>
                </nav>
            </div>
        </div>
    </div>

    <!-- Main Section -->
    <main class="py-5" style="background-color: #f8faff;">
        <div class="container py-4">

            <!-- ==========================================
                 MODERN & CLEAN 3 CARDS SECTION
            =========================================== -->
            <section class="mb-5 pb-5 border-bottom">
                <div class="text-center mb-5">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 fw-semibold">Support Our Cause</span>
                    <h2 class="fw-bold" style="color: #1e293b; font-size: 2.5rem;">Your Donation Makes a Difference</h2>
                    <p class="text-muted mt-2">Choose the most convenient way for you to make a contribution.</p>
                </div>

                <div class="row justify-content-center g-4">
                    <!-- Card 1: Bank Transfer -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card clean-donate-card h-100">
                            <div class="card-body p-4 p-xl-5">
                                <div class="clean-icon-wrapper mb-4">
                                    <i class="fas fa-university"></i>
                                </div>
                                <h4 class="fw-bold mb-4 text-dark">Bank Transfer</h4>

                                <div class="donate-detail-group">
                                    <span class="detail-label">Bank Name</span>
                                    <span class="detail-value text-primary">{{ $bank->bank_name }}</span>
                                </div>
                                <div class="donate-detail-group">
                                    <span class="detail-label">Branch</span>
                                    <span class="detail-value">{{ $bank->bank_branch }}</span>
                                </div>
                                <div class="donate-detail-group">
                                    <span class="detail-label">Account Name</span>
                                    <span class="detail-value" style="font-size: 0.9rem; line-height: 1.4;">{{ $bank->account_name }}</span>
                                </div>
                                <div class="donate-detail-group">
                                    <span class="detail-label">Account Number</span>
                                    <span class="detail-value font-monospace fs-5">{{ $bank->account_number }}</span>
                                </div>
                                <div class="donate-detail-group mb-0 border-0">
                                    <span class="detail-label">Swift Code</span>
                                    <span class="detail-value">{{ $bank->swift_code }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Online Payment (QR Code) -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card clean-donate-card h-100 border-primary shadow-sm" style="border-width: 2px;">
                            <div class="card-body p-4 p-xl-5 d-flex flex-column align-items-center text-center">
                                <div class="clean-icon-wrapper mb-4 bg-primary text-white shadow">
                                    <i class="fas fa-qrcode"></i>
                                </div>
                                <h4 class="fw-bold mb-3 text-dark">Online Payment</h4>
                                <p class="text-muted small mb-4">Scan the QR code below using your mobile banking app or digital wallet.</p>

                                <div class="qr-scanner-frame mt-auto mb-auto p-3">
                                    <!-- यहाँ आफ्नो QR Code को वास्तविक तस्बिर राख्नुहोस् -->
                                    <img src="{{ asset('backend/uploads/banks/' . $bank->qr_image) }}" alt="QR Code" width="80"
                                height="80" style="object-fit: cover;" class="image-fluid">
                                </div>

                                <div class="d-flex align-items-center justify-content-center gap-2 mt-4 text-muted small fw-bold">
                                    <i class="fas fa-shield-alt text-success"></i> Secure Payment
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Contact for Donation -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card clean-donate-card h-100">
                            <div class="card-body p-4 p-xl-5">
                                <div class="clean-icon-wrapper mb-4">
                                    <i class="fas fa-headset"></i>
                                </div>
                                <h4 class="fw-bold mb-4 text-dark">Contact Us</h4>

                                <div class="donate-detail-group">
                                    <span class="detail-label">Phone</span>
                                    <span class="detail-value">{{ $value->contact }}</span>
                                </div>
                                <div class="donate-detail-group">
                                    <span class="detail-label">Mobile</span>
                                    <span class="detail-value">{{ $value->contact }}</span>
                                </div>
                                <div class="donate-detail-group">
                                    <span class="detail-label">Email</span>
                                    <span class="detail-value text-primary">{{ $value->email }}</span>
                                </div>
                                <div class="donate-detail-group mb-0 border-0">
                                    <span class="detail-label">Website</span>
                                    <span class="detail-value">https://deafkailali.org.np/</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>


            <!-- ==========================================
                 OLD EXISTING SECTION: FORM & IMAGE
            =========================================== -->
            <section id="donate-now" class="mb-5 pt-4">
                <div class="row justify-content-center align-items-stretch g-4">
                    <!-- Donation Form -->
                    <div class="col-lg-6">
                        <!-- FORM starts -->
                        <form action="{{ route('donation.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Form Card -->
                            <div class="card donation-card shadow h-100 border-0">
                                <div class="card-body p-4 p-xl-5">
                                    <h5 class="card-title text-center mb-4 fw-bold text-success" style="font-size: 1.8rem;">Make a Difference</h5>

                                    <!-- Personal Info -->
                                    <div class="mb-4">
                                        <h6 class="mb-4 text-center text-muted">Fill out your personal information</h6>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control form-control-lg bg-light border-0" id="firstName" name="first_name" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control form-control-lg bg-light border-0" id="lastName" name="last_name" required>
                                            </div>
                                            <div class="col-md-12">
                                                <label class="form-label fw-semibold">Email</label>
                                                <input type="email" class="form-control form-control-lg bg-light border-0" id="email" name="email">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label fw-semibold">Message</label>
                                                <textarea class="form-control bg-light border-0" id="message" rows="4" name="message" placeholder="Leave a message with your donation..."></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Open Modal Button -->
                                    <div class="d-grid mt-auto pt-3">
                                        <button id="completeDonationBtn" class="btn btn-success btn-lg rounded-pill py-3 fw-bold shadow-sm">
                                            <i class="fas fa-lock me-2"></i> Complete Donation
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal Inside the Form -->
                            <div class="modal fade" id="confirmationModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content border-0 shadow-lg">
                                        <div class="modal-header border-bottom-0 pt-4 pb-0 px-4">
                                            <h4 class="modal-title text-success fw-bold">Confirm Your Donation</h4>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body p-4">
                                            <div class="row g-4">
                                                <div class="col-md-6">
                                                    <div class="bg-light p-4 rounded-4 h-100">
                                                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-university me-2"></i>Bank Details</h6>
                                                        <p class="mb-1 text-muted small">Bank Name</p>
                                                        <p class="fw-semibold mb-3">NMB Bank</p>
                                                        <p class="mb-1 text-muted small">Branch</p>
                                                        <p class="fw-semibold mb-3">Dhangadhi, Kailali</p>
                                                        <p class="mb-1 text-muted small">Account Number</p>
                                                        <p class="fw-semibold mb-0 font-monospace">89987415565412</p>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="bg-light p-4 rounded-4 h-100">
                                                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-user me-2"></i>Personal Details</h6>
                                                        <p class="mb-1 text-muted small">Name</p>
                                                        <p class="fw-semibold mb-3"><span id="confirmName"></span></p>
                                                        <p class="mb-1 text-muted small">Email</p>
                                                        <p class="fw-semibold mb-3"><span id="confirmEmail"></span></p>
                                                        <p class="mb-1 text-muted small">Message</p>
                                                        <p class="fw-semibold mb-0"><span id="confirmMessage"></span></p>
                                                    </div>
                                                </div>

                                                <div class="col-12 mt-4">
                                                    <label class="form-label fw-bold"><i class="fas fa-receipt me-2"></i>Upload Donation Receipt</label>
                                                    <input type="file" class="form-control form-control-lg" name="receipt" required>
                                                    <div class="form-text">Please upload a screenshot or photo of your payment receipt.</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal-footer border-top-0 pb-4 px-4">
                                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-success rounded-pill px-5 fw-bold shadow-sm">
                                                Confirm & Submit
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Image Section -->
                    <div class="col-lg-6">
                        <div class="donation-image-container position-relative h-100">
                            <div class="donation-image-overlay rounded-4"></div>
                            <img class="donation-image rounded-4 shadow-lg w-100 h-100 object-fit-cover"
                                src="frontend/images/UNI460319.txt" alt="Donation impact image">
                            <div class="donation-image-content position-absolute text-white p-4 p-xl-5">
                                <h3 class="fw-bold mb-3 display-6">Your Donation Makes a Difference</h3>
                                <p class="lead mb-4">Every contribution helps us change lives and build brighter futures for those in need.</p>
                                <ul class="list-unstyled donation-impact-list fs-5">
                                    <li class="mb-3"><i class="fas fa-check-circle text-success me-3"></i> Provides meals</li>
                                    <li class="mb-3"><i class="fas fa-check-circle text-success me-3"></i> Supports education programs</li>
                                    <li><i class="fas fa-check-circle text-success me-3"></i> Funds medical supplies</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ==========================================
                 OLD EXISTING SECTION: YOUR IMPACT
            =========================================== -->
            <section class="mb-5 pb-5">
                <div class="text-center mb-5">
                    <h2 class="fw-bold text-dark">Your Impact</h2>
                </div>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="impact-item text-center shadow-sm p-5 rounded-4 h-100 bg-white border-0 transition-hover">
                            <div class="impact-icon display-4 mb-4 text-primary bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <h4 class="fw-bold mb-3">Education</h4>
                            <p class="text-muted">Fund sign language classes and training programs for students, families, and professionals.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="impact-item text-center shadow-sm p-5 rounded-4 h-100 bg-white border-0 transition-hover">
                            <div class="impact-icon display-4 mb-4 text-primary bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                <i class="fas fa-accessible-icon"></i>
                            </div>
                            <h4 class="fw-bold mb-3">Accessibility</h4>
                            <p class="text-muted">Support captioning and ASL interpretation services for public events and media.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="impact-item text-center shadow-sm p-5 rounded-4 h-100 bg-white border-0 transition-hover">
                            <div class="impact-icon display-4 mb-4 text-primary bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                <i class="fas fa-hands-helping"></i>
                            </div>
                            <h4 class="fw-bold mb-3">Community</h4>
                            <p class="text-muted">Help build community centers and social programs for Deaf individuals and families.</p>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </main>
@endsection

@push('scripts')
<script>
    document.getElementById('completeDonationBtn').addEventListener('click', function(e) {
        e.preventDefault();

        const firstName = document.getElementById('firstName').value.trim();
        const lastName = document.getElementById('lastName').value.trim();
        const email = document.getElementById('email').value.trim();
        const message = document.getElementById('message').value.trim();

        if (firstName === '' || lastName === '') {
            alert('Please fill in all required fields (First Name and Last Name).');
            return;
        }

        document.getElementById('confirmName').textContent = `${firstName} ${lastName}`;
        document.getElementById('confirmEmail').textContent = email !== '' ? email : 'Not Provided';
        document.getElementById('confirmMessage').textContent = message !== '' ? message : 'No Message';

        const myModal = new bootstrap.Modal(document.getElementById('confirmationModal'));
        myModal.show();
    });
</script>
@endpush



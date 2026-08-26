<!-- ==========================================
         PREMIUM FOOTER SECTION
    =========================================== -->
    @php
        $profile = \Modules\Setting\Entities\CompanyProfile::first();
    @endphp

    <footer class="premium-footer position-relative pt-5">
        <!-- Decorative Top Border -->
        <div class="footer-top-border position-absolute top-0 start-0 w-100" style="height: 4px; background: linear-gradient(90deg, #0d6efd, #00d2ff, #0d6efd);"></div>

        <!-- Subtle Background Pattern (Optional) -->
        <div class="footer-bg-pattern position-absolute top-0 start-0 w-100 h-100 opacity-5"></div>

        <div class="container position-relative z-1 pt-4">
            <div class="row g-5 mb-5">

                <!-- About Column -->
                <div class="col-lg-4 col-md-6">
                    <div class="footer-widget">
                        <h4 class="footer-title fw-bold text-white mb-4">About Us</h4>
                        <div class="footer-text text-muted mb-4" style="line-height: 1.8; font-size: 0.95rem;">
                            {!! $profile['footer_text'] !!}
                        </div>
                        <a href="{{ route('frontend.about') }}" class="btn btn-link text-primary p-0 text-decoration-none fw-semibold footer-read-more">
                            Discover More <i class="fas fa-arrow-right ms-2 fs-6"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links Column -->
                <div class="col-lg-2 col-md-6">
                    <div class="footer-widget">
                        <h4 class="footer-title fw-bold text-white mb-4">Quick Links</h4>
                        <ul class="footer-links list-unstyled p-0 m-0">
                            <li><a href="{{ url('/') }}"><i class="fas fa-chevron-right me-2"></i> Home</a></li>
                            <li><a href="{{ route('frontend.about') }}"><i class="fas fa-chevron-right me-2"></i> About Us</a></li>
                            <li><a href="{{ route('frontend.images') }}"><i class="fas fa-chevron-right me-2"></i> Image Gallery</a></li>
                            <li><a href="{{ route('frontend.video') }}"><i class="fas fa-chevron-right me-2"></i> Video Gallery</a></li>
                            <li><a href="{{ route('frontend.contact') }}"><i class="fas fa-chevron-right me-2"></i> Contact Us</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Contact Info Column -->
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">
                        <h4 class="footer-title fw-bold text-white mb-4">Contact Info</h4>
                        <ul class="footer-contact-list list-unstyled p-0 m-0">
                            <li class="d-flex mb-3 align-items-start">
                                <div class="footer-icon-box bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3 mt-1" style="width: 35px; height: 35px; flex-shrink: 0;">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <span class="" style="line-height: 1.6; color: white">{{ $profile['company_address'] }}</span>
                            </li>
                            <li class="d-flex mb-3 align-items-center">
                                <div class="footer-icon-box bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px; flex-shrink: 0;">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <span class="" style="color:white">{{ $profile['company_phone'] }}</span>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="footer-icon-box bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px; flex-shrink: 0;">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <span class="" style="color:white">{{ $profile['company_email'] }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Newsletter & Social Column -->
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">
                        <h4 class="footer-title fw-bold text-white mb-4">Newsletter</h4>
                        <p class="text-muted mb-4" style="font-size: 0.95rem;">Subscribe to our newsletter to receive updates and exclusive news.</p>

                        <!-- Modern Newsletter Form -->
                        <form class="footer-newsletter-form mb-4">
                            <div class="input-group">
                                <input type="email" class="form-control premium-input shadow-none" placeholder="Enter your email" required>
                                <button class="btn btn-primary px-3 premium-submit-btn" type="submit" title="Subscribe">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                        </form>

                        <!-- Social Icons -->
                        <h6 class="text-white mb-3 fw-bold fs-6">Follow Us</h6>
                        <div class="footer-social-wrapper d-flex gap-2">
                            <a href="{{ $profile['facebook'] }}" target="_blank" class="social-icon facebook" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="{{ $profile['twitter'] }}" target="_blank" class="social-icon twitter" title="Twitter"><i class="fab fa-twitter"></i></a>
                            <a href="{{ $profile['instagram'] }}" target="_blank" class="social-icon instagram" title="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="{{ $profile['youtube'] }}" target="_blank" class="social-icon youtube" title="YouTube"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Footer Bottom (Copyright) -->
        <div class="footer-bottom border-top border-secondary border-opacity-25 py-4 position-relative z-1" style="background-color: rgba(0,0,0,0.2);">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        <p class="mb-0  small" style="color:white">
                            &copy; {{ date('Y') }} <span class=" fw-bold text-primary">DAOK</span>. All Rights Reserved.
                        </p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                      <p class="mb-0 small" style="color:white">
    Designed and Developed by <a href="#" class="text-primary text-decoration-none fw-bold hover-white transition-all">BG-Infotechs</a>
</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('frontend/abc.js') }}"></script>
    <script src="https://unpkg.com/mammoth/mammoth.browser.min.js"></script>

</body>
</html>

@php
$profile = \Modules\Setting\Entities\CompanyProfile::first();
@endphp

<body>
    <!-- Top Bar -->
@php
    $profile = \Modules\Setting\Entities\CompanyProfile::first();
@endphp

<!-- Top Bar -->
<div class="top-bar bg-primary text-white py-2">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left Side: Phone & Email -->
            <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                <div class="d-inline-flex gap-4 small fw-semibold">
                    <span><i class="fas fa-phone-alt me-1"></i> {{ $profile['company_phone'] ?? '091-523820' }}</span>
                    <span><i class="fas fa-envelope me-1"></i> {{ $profile['company_email'] ?? 'deafkailali@gmail.com' }}</span>
                </div>
            </div>

            <!-- Right Side: Translate Button & Social Icons -->
            <div class="col-md-6 text-center text-md-end">
                <div class="d-flex align-items-center justify-content-center justify-content-md-end gap-3">

                    <!-- Premium Translate Button -->
                    <div class="custom-translate-btn">
                        <i class="fas fa-globe"></i>
                        <div id="google_translate_element"></div>
                    </div>

                    <!-- Social Icons -->
                    <div class="social-icons d-inline-flex gap-3 ps-3 border-start border-light border-opacity-25">
                        <a target="_blank" href="{{ $profile['facebook'] ?? '#' }}" class="text-white"><i class="fab fa-facebook-f"></i></a>
                        <a target="_blank" href="{{ $profile['twitter'] ?? '#' }}" class="text-white"><i class="fab fa-twitter"></i></a>
                        <a target="_blank" href="{{ $profile['instagram'] ?? '#' }}" class="text-white"><i class="fab fa-instagram"></i></a>
                        <a target="_blank" href="{{ $profile['youtube'] ?? '#' }}" class="text-white"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm py-2">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
            <img src="{{ asset('upload/images/settings/'.$profile['logo']) }}" alt="Logo" class="nav-brand-img" style="height: 50px;">
            <div class="brand-text-wrapper ms-2 text-primary fw-bold" style="line-height: 1.2;">
                <span class="fs-5">{!! $profile['company_name'] ?? 'Deaf Association<br>Of Kailali (DAOK)' !!}</span>
            </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center fw-semibold">
                <li class="nav-item"><a class="nav-link text-dark" href="{{ url('/') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link text-dark" href="{{ route('frontend.about') }}">About</a></li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-dark" href="#" data-bs-toggle="dropdown">Activity</a>
                    <ul class="dropdown-menu shadow-sm border-0">
                        <li><a class="dropdown-item" href="{{ route('frontend.publication') }}">Publication</a></li>
                        <li><a class="dropdown-item" href="{{ route('frontend.notice') }}">Notice</a></li>
                        <li><a class="dropdown-item" href="{{ route('frontend.news.index') }}">News</a></li>
                        <li><a class="dropdown-item" href="{{ route('frontend.doak.profile') }}">DOAK Profile</a></li>
                        <li><a class="dropdown-item" href="{{ route('frontend.vmgs.of.aok') }}">VMGS of DAOK</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-dark" href="#" data-bs-toggle="dropdown">Gallery</a>
                    <ul class="dropdown-menu shadow-sm border-0">
                        <li><a class="dropdown-item" href="{{ route('frontend.images') }}">Images</a></li>
                        <li><a class="dropdown-item" href="{{route('frontend.video')}}">Videos</a></li>
                    </ul>
                </li>

                <li class="nav-item"><a class="nav-link text-dark" href="{{route('frontend.contact')}}">Contact</a></li>
            </ul>

            <!-- Actions & Translate Dropdown -->
            <div class="nav-action-btns d-flex align-items-center mt-3 mt-lg-0 ms-lg-3 gap-2">

                <!-- Google Translate Dropdown (Right here!) -->
                <div id="google_translate_element" class="me-1"></div>

                <a href="{{ route('frontend.grievance') }}" class="btn btn-primary rounded-pill px-3 fw-bold shadow-sm">
                    <i class="fas fa-comment-dots me-1"></i> Grievance
                </a>

                <a href="{{route('frontend.donate')}}" class="btn btn-primary rounded-pill px-3 fw-bold shadow-sm">
                    <i class="fas fa-heart me-1"></i> Donate
                </a>
            </div>
        </div>
    </div>
</nav>

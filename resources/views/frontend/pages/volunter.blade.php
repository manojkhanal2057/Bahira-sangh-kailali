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
                        <li class="current">Be a volunteer</li>
                    </ol>
                    <p>Help today because tomorrow you might be the one who needs more help!</p>
                </nav>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="main-container">
                    <div class="row g-0">
                        <!-- Form Column -->
                        <div class="col-lg-7 form-container">
                            <div class="form-header">
                                <h5>Join our community and help bridge the communication gap</h5>
                            </div>

                            <div class="form-body">
                                {{-- Store Pending --}}
                                <form method="POST" action="{{ route('volunteer.store') }}">
                                    @csrf
                                    <div class="card shadow-sm mb-4">
                                        <div class="card-header bg-primary text-white">
                                            <h5 class="mb-0">Personal Information</h5>
                                        </div>
                                        <div class="card-body row g-3">
                                            <div class="col-md-6">
                                                <label for="firstName" class="form-label">First Name <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="first_name" class="form-control" id="firstName"
                                                    required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="lastName" class="form-label">Last Name <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="last_name" class="form-control" id="lastName"
                                                    required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="email" class="form-label">Email Address <span
                                                        class="text-danger">*</span></label>
                                                <input type="email" name="email" class="form-control" id="email"
                                                    required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="phone" class="form-label">Phone Number</label>
                                                <input type="tel" name="phone" class="form-control" id="phone">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="location" class="form-label">Location (City/Country)</label>
                                                <input type="text" name="location" class="form-control" id="location">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card shadow-sm mb-4">
                                        <div class="card-header bg-success text-white">
                                            <h5 class="mb-0">Proficiency & Availability</h5>
                                        </div>
                                        <div class="card-body row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Sign Language Proficiency <span
                                                        class="text-danger">*</span></label>
                                                @foreach (['beginner', 'intermediate', 'advanced', 'native'] as $level)
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="proficiency"
                                                            id="{{ $level }}" value="{{ $level }}" required>
                                                        <label class="form-check-label text-capitalize"
                                                            for="{{ $level }}">{{ str_replace('_', ' ', $level) }}</label>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <div class="col-md-6">
                                                <label for="availability" class="form-label">Availability</label>
                                                <select class="form-select" name="availability" id="availability">
                                                    <option disabled selected value="">Select Availability</option>
                                                    <option value="weekdays">Weekdays</option>
                                                    <option value="weekends">Weekends</option>
                                                    <option value="evenings">Evenings</option>
                                                    <option value="flexible">Flexible</option>
                                                    <option value="varies">Varies</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card shadow-sm mb-4">
                                        <div class="card-header bg-warning text-dark">
                                            <h5 class="mb-0">Volunteer Role Preferences</h5>
                                        </div>
                                        <div class="card-body">
                                            <label class="form-label">Select Roles <span
                                                    class="text-danger">*</span></label>
                                            <div class="row">
                                                @php
                                                    $roles = [
                                                        'interpreter' => 'Live Interpreter',
                                                        'tutor' => 'Sign Language Tutor',
                                                        'content' => 'Content Creator',
                                                        'event' => 'Event Volunteer',
                                                        'other' => 'Other (please specify)',
                                                    ];
                                                @endphp
                                                @foreach ($roles as $key => $label)
                                                    <div class="col-md-6 mb-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" name="roles[]"
                                                                id="{{ $key }}" value="{{ $key }}">
                                                            <label class="form-check-label"
                                                                for="{{ $key }}">{{ $label }}</label>
                                                        </div>
                                                        @if ($key === 'other')
                                                            <input type="text" class="form-control mt-2 d-none"
                                                                name="roles[]" id="otherInput"
                                                                placeholder="Please specify">
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card shadow-sm mb-4">
                                        <div class="card-header bg-info text-white">
                                            <h5 class="mb-0">Background & Motivation</h5>
                                        </div>
                                        <div class="card-body row g-3">
                                            <div class="col-12">
                                                <label for="experience" class="form-label">Experience/Background</label>
                                                <textarea class="form-control" name="experience" id="experience" rows="3"
                                                    placeholder="Tell us about your experience with sign language or volunteering"></textarea>
                                            </div>
                                            <div class="col-12">
                                                <label for="whyVolunteer" class="form-label">Why do you want to volunteer
                                                    with us?</label>
                                                <textarea class="form-control" name="why_volunteer" id="whyVolunteer" rows="3"
                                                    placeholder="Share your motivation for joining our community"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-check mb-4">
                                        <input type="checkbox" class="form-check-input" name="agree_terms"
                                            id="agreeTerms" required>
                                        <label class="form-check-label" for="agreeTerms">
                                            I agree to the <a href="#">terms and conditions</a> and <a
                                                href="#">privacy policy</a>
                                        </label>
                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-lg btn-primary">
                                            <i class="fas fa-paper-plane me-2"></i>Submit Volunteer Application
                                        </button>
                                    </div>
                                </form>


                                <!-- <div class="volunteer-perks mt-4">
                                        <h5><i class="fas fa-gift"></i> Volunteer Perks</h5>
                                        <div class="perk-item"><i class="fas fa-check-circle"></i> Free sign language training sessions</div>
                                        <div class="perk-item"><i class="fas fa-check-circle"></i> Community recognition and certificates</div>
                                        <div class="perk-item"><i class="fas fa-check-circle"></i> Exclusive volunteer events</div>
                                        <div class="perk-item"><i class="fas fa-check-circle"></i> Make a meaningful difference</div>
                                        <div class="perk-item"><i class="fas fa-check-circle"></i> Join a supportive global community</div>
                                    </div> -->
                            </div>
                        </div>

                        <!-- Image Column -->
                        <div class="col-lg-5 image-container d-none d-lg-flex">
                            <div class="image-content">
                                <h3>Together We Can Make a Difference</h3>
                                <p>Your skills can help create a more inclusive world for the deaf and hard-of-hearing
                                    community.</p>
                                <div style="font-size: 3rem;">
                                    <i class="fas fa-hands-helping"></i>
                                    <i class="fas fa-sign-language mx-4"></i>
                                    <i class="fas fa-heart"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
<script>
    document.getElementById('other').addEventListener('change', function () {
        const input = document.getElementById('otherInput');
        input.classList.toggle('d-none', !this.checked);
        if (!this.checked) input.value = '';
    });
</script>

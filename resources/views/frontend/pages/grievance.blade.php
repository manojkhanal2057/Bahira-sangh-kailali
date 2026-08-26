@extends('frontend.layouts.master')

@section('content')

   <div class="page-title light-background">
    <div class="background-image-wrapper">
        <div class="overlay"></div>
        <div class="container">
            <h1 class="display-4 fw-bold text-white mb-2">BAHIRA SANGH KAILALI</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ url('/') }}"><i class="fas fa-home me-1"></i> Home</a></li>
                    <li class="current">Grievance</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <!-- Premium Grievance Page Wrapper -->
            <div class="grv-page-wrapper shadow-lg rounded-4 bg-white overflow-hidden border border-light">

                <!-- Page Header (Premium Gradient) -->
                <div class="grv-page-header p-5 text-center text-white" style="background: linear-gradient(135deg, #0d6efd 0%, #004494 100%);">
                    <i class="fas fa-file-signature fa-3x mb-3 opacity-75"></i>
                    <h2 class="grv-title fw-bold mb-2">Grievance Form (गुनासो फारम)</h2>
                    <p class="grv-subtitle mb-0 text-white-50" style="font-size: 1.1rem;">
                        Note: You may submit anonymously.<br>(यदि तपाई चाहनुहुन्न भने नाम नखुलाई बुझाउन सक्नुहुन्छ।)
                    </p>
                </div>

                <!-- Page Body -->
                <div class="grv-page-body p-4 p-md-5">

                    <!-- ==========================================
                         SUCCESS & ERROR MESSAGES
                    =========================================== -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-5 shadow-sm p-4 border-success border-start border-4" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle fs-3 text-success me-3"></i>
                                <div>
                                    <h5 class="alert-heading fw-bold mb-1">Thank You! (धन्यवाद!)</h5>
                                    <p class="mb-0">{{ session('success') }}</p>
                                </div>
                            </div>
                            <button type="button" class="btn-close mt-2 me-2" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-5 shadow-sm p-4 border-danger border-start border-4" role="alert">
                            <div class="d-flex">
                                <i class="fas fa-exclamation-triangle fs-3 text-danger me-3 mt-1"></i>
                                <div>
                                    <h5 class="alert-heading fw-bold mb-2">Oops! Please check the errors:</h5>
                                    <ul class="mb-0 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <button type="button" class="btn-close mt-2 me-2" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- ==========================================
                         DYNAMIC FORM
                    =========================================== -->
                    <form action="{{ route('grievance.store') }}" method="POST" class="grv-form">
                        @csrf

                        <!-- Section 1: Personal Details -->
                        <h4 class="grv-section-title fw-bold text-dark mb-4 border-bottom pb-2">
                            <i class="fas fa-user-circle me-2 text-primary"></i> Personal Details (व्यक्तिगत विवरण)
                        </h4>
                        <div class="row g-4 mb-5">
                            <div class="col-md-6">
                                <label class="grv-label fw-semibold text-secondary mb-2">Organization Name (संस्थाको नाम)</label>
                                <input type="text" class="form-control form-control-lg bg-light border-0" name="organization_name" value="{{ old('organization_name') }}" placeholder="Enter organization name">
                            </div>
                            <div class="col-md-6">
                                <label class="grv-label fw-semibold text-secondary mb-2">Full Name (पूरा नाम)</label>
                                <input type="text" class="form-control form-control-lg bg-light border-0" name="full_name" value="{{ old('full_name') }}" placeholder="Leave blank to remain anonymous">
                            </div>

                            <div class="col-md-4">
                                <label class="grv-label fw-semibold text-secondary mb-2">Gender (लिङ्ग)</label>
                                <select class="form-select form-select-lg bg-light border-0" name="gender">
                                    <option value="" selected disabled>Select Gender</option>
                                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male (पुरुष)</option>
                                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female (महिला)</option>
                                    <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other (अन्य)</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="grv-label fw-semibold text-secondary mb-2">Age (उमेर)</label>
                                <input type="number" class="form-control form-control-lg bg-light border-0" name="age" value="{{ old('age') }}" placeholder="Age">
                            </div>
                            <div class="col-md-4">
                                <label class="grv-label fw-semibold text-secondary mb-2">Contact Number (फोन नम्बर)</label>
                                <input type="tel" class="form-control form-control-lg bg-light border-0" name="contact_number" value="{{ old('contact_number') }}" placeholder="Enter contact number">
                            </div>

                            <div class="col-md-12">
                                <label class="grv-label fw-semibold text-secondary mb-2">Address (ठेगाना)</label>
                                <input type="text" class="form-control form-control-lg bg-light border-0" name="address" value="{{ old('address') }}" placeholder="Enter your address">
                            </div>

                            <div class="col-md-12">
                                <label class="grv-label fw-semibold text-secondary mb-2">Relationship to Organization (संस्थासँगको सम्बन्ध)</label>
                                <div class="d-flex flex-wrap gap-4 mt-2">
                                    <div class="form-check grv-radio">
                                        <input class="form-check-input" type="radio" name="relationship" id="relStaff" value="staff" {{ old('relationship') == 'staff' ? 'checked' : '' }}>
                                        <label class="form-check-label cursor-pointer" for="relStaff">Staff (कर्मचारी)</label>
                                    </div>
                                    <div class="form-check grv-radio">
                                        <input class="form-check-input" type="radio" name="relationship" id="relCommunity" value="community" {{ old('relationship') == 'community' ? 'checked' : '' }}>
                                        <label class="form-check-label cursor-pointer" for="relCommunity">Community Member (समुदाय सदस्य)</label>
                                    </div>
                                    <div class="form-check grv-radio">
                                        <input class="form-check-input" type="radio" name="relationship" id="relBeneficiary" value="beneficiary" {{ old('relationship') == 'beneficiary' ? 'checked' : '' }}>
                                        <label class="form-check-label cursor-pointer" for="relBeneficiary">Beneficiary (लाभार्थी)</label>
                                    </div>
                                    <div class="form-check grv-radio">
                                        <input class="form-check-input" type="radio" name="relationship" id="relOther" value="other" {{ old('relationship') == 'other' ? 'checked' : '' }}>
                                        <label class="form-check-label cursor-pointer" for="relOther">Other (अन्य)</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Grievance Details -->
                        <h4 class="grv-section-title fw-bold text-dark mb-4 border-bottom pb-2">
                            <i class="fas fa-exclamation-circle me-2 text-warning"></i> Grievance Details (गुनासोको विवरण)
                        </h4>
                        <div class="row g-4 mb-4">
                            <div class="col-md-12">
                                <label class="grv-label fw-semibold text-secondary d-block mb-1">Type of Grievance (गुनासो/उजुरीको प्रकार)</label>
                                <span class="grv-hint text-muted small d-block mb-3">Please tick all that apply. (कृपया लागू हुनेमा टिक गर्नुहोस् ।)</span>

                                <div class="row g-3">
                                    <div class="col-md-6 form-check grv-checkbox ps-4">
                                        <input class="form-check-input" type="checkbox" name="grievance_type[]" id="gType1" value="misbehaviour" {{ (is_array(old('grievance_type')) && in_array('misbehaviour', old('grievance_type'))) ? 'checked' : '' }}>
                                        <label class="form-check-label cursor-pointer" for="gType1">Misbehaviour / Verbal Abuse (दुव्यवहार)</label>
                                    </div>
                                    <div class="col-md-6 form-check grv-checkbox ps-4">
                                        <input class="form-check-input" type="checkbox" name="grievance_type[]" id="gType2" value="discrimination" {{ (is_array(old('grievance_type')) && in_array('discrimination', old('grievance_type'))) ? 'checked' : '' }}>
                                        <label class="form-check-label cursor-pointer" for="gType2">Discrimination (भेदभाव)</label>
                                    </div>
                                    <div class="col-md-6 form-check grv-checkbox ps-4">
                                        <input class="form-check-input" type="checkbox" name="grievance_type[]" id="gType3" value="corruption" {{ (is_array(old('grievance_type')) && in_array('corruption', old('grievance_type'))) ? 'checked' : '' }}>
                                        <label class="form-check-label cursor-pointer" for="gType3">Corruption / Misuse of Funds (भ्रष्टाचार)</label>
                                    </div>
                                    <div class="col-md-6 form-check grv-checkbox ps-4">
                                        <input class="form-check-input" type="checkbox" name="grievance_type[]" id="gType4" value="harassment" {{ (is_array(old('grievance_type')) && in_array('harassment', old('grievance_type'))) ? 'checked' : '' }}>
                                        <label class="form-check-label cursor-pointer" for="gType4">Harassment (यौनजन्य वा अन्य दुर्व्यवहार)</label>
                                    </div>
                                    <div class="col-md-6 form-check grv-checkbox ps-4">
                                        <input class="form-check-input" type="checkbox" name="grievance_type[]" id="gType5" value="delay" {{ (is_array(old('grievance_type')) && in_array('delay', old('grievance_type'))) ? 'checked' : '' }}>
                                        <label class="form-check-label cursor-pointer" for="gType5">Service Not Provided / Delay (ढिलाइ)</label>
                                    </div>
                                    <div class="col-md-6 form-check grv-checkbox ps-4">
                                        <input class="form-check-input" type="checkbox" name="grievance_type[]" id="gType6" value="violation" {{ (is_array(old('grievance_type')) && in_array('violation', old('grievance_type'))) ? 'checked' : '' }}>
                                        <label class="form-check-label cursor-pointer" for="gType6">Violation of Rights (अधिकार उल्लंघन)</label>
                                    </div>
                                    <div class="col-md-6 form-check grv-checkbox ps-4">
                                        <input class="form-check-input" type="checkbox" name="grievance_type[]" id="gType7" value="others" {{ (is_array(old('grievance_type')) && in_array('others', old('grievance_type'))) ? 'checked' : '' }}>
                                        <label class="form-check-label cursor-pointer" for="gType7">Others (अन्य)</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-4">
                                <label class="grv-label fw-semibold text-secondary mb-1">Description of the Issue (गुनासोको विवरण) <span class="text-danger">*</span></label>
                                <span class="grv-hint text-muted small d-block mb-2">Please provide as much detail as possible. (सक्दो विवरण दिनुहोस्।)</span>
                                <textarea class="form-control bg-light border-0 p-3" name="description" rows="5" required placeholder="Describe what happened...">{{ old('description') }}</textarea>
                            </div>

                            <div class="col-md-4">
                                <label class="grv-label fw-semibold text-secondary mb-2">Date of Incident (घटना भएको मिति)</label>
                                <input type="date" class="form-control form-control-lg bg-light border-0" name="incident_date" value="{{ old('incident_date') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="grv-label fw-semibold text-secondary mb-2">Time of Incident (समय)</label>
                                <input type="time" class="form-control form-control-lg bg-light border-0" name="incident_time" value="{{ old('incident_time') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="grv-label fw-semibold text-secondary mb-2">Place of Incident (घटना भएको स्थान)</label>
                                <input type="text" class="form-control form-control-lg bg-light border-0" name="incident_place" value="{{ old('incident_place') }}" placeholder="Location">
                            </div>

                            <div class="col-md-12 mt-4">
                                <label class="grv-label fw-semibold text-secondary mb-2">Have you reported this before? (अघिल्लो पटक रिपोर्ट गर्नुभएको थियो?)</label>
                                <div class="d-flex gap-4 mt-2">
                                    <div class="form-check grv-radio">
                                        <input class="form-check-input" type="radio" name="reportedBefore" id="repYes" value="yes" {{ old('reportedBefore') == 'yes' ? 'checked' : '' }}>
                                        <label class="form-check-label cursor-pointer" for="repYes">Yes (हो)</label>
                                    </div>
                                    <div class="form-check grv-radio">
                                        <input class="form-check-input" type="radio" name="reportedBefore" id="repNo" value="no" {{ old('reportedBefore') == 'no' ? 'checked' : '' }}>
                                        <label class="form-check-label cursor-pointer" for="repNo">No (होइन)</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-4">
                                <label class="grv-label fw-semibold text-secondary mb-1">Desired Resolution (तपाईको चाहेको समाधान)</label>
                                <span class="grv-hint text-muted small d-block mb-2">What action would you like us to take? (यहाँले निड्स नेपालबाट कस्तो कारवाहीको अपेक्षा राख्नुभएको छ?)</span>
                                <textarea class="form-control bg-light border-0 p-3" name="desired_resolution" rows="3" placeholder="Expected action...">{{ old('desired_resolution') }}</textarea>
                            </div>
                        </div>

                        <!-- Consent Text -->
                        <div class="grv-consent-box mt-5 p-4 rounded-4" style="background-color: #f8faff; border: 1px solid #e3f2fd;">
                            <p class="mb-0 text-muted">
                                <i class="fas fa-shield-alt me-2 text-primary fs-4 align-middle"></i>
                                By submitting this complaint, you acknowledge and accept our Safeguarding Policy and Procedure under which your grievance will be processed. <br>
                                <span class="fst-italic small mt-2 d-block text-secondary">(यो गुनासो दर्ता गरेर तपाइले संस्थाको संरक्षण नीति तथा प्रक्रियामा रहेर आफ्नो गुनासोलाई अगाडि बढाउन स्वीकार्नु हुन्छ ।)</span>
                            </p>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-center mt-5">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 py-3 shadow-lg grv-submit-btn transition-hover w-100 w-md-auto fw-bold" style="min-width: 250px;">
                                <i class="fas fa-paper-plane me-2"></i> Submit Grievance (बुझाउनुहोस्)
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
/* Add a pointer cursor to all labels linked to radio/checkboxes for better UX */
.cursor-pointer {
    cursor: pointer;
}
.transition-hover {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.transition-hover:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 25px rgba(13, 110, 253, 0.25) !important;
}
</style>
@endpush

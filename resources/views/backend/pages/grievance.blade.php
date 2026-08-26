@extends('setting::layouts.master') <!-- तपाईंको Admin Layout को नाम राख्नुहोस् -->

@section('content')
<div class="content-wrapper">
    <div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-list text-primary me-2"></i> Grievance List (गुनासो सूची)
                    </h5>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="text-center" width="5%">S.N.</th>
                                    <th scope="col" width="15%">Date Submitted</th>
                                    <th scope="col" width="20%">Submitted By</th>
                                    <th scope="col" width="15%">Contact</th>
                                    <th scope="col" width="25%">Grievance Types</th>
                                    <th scope="col" width="10%">Reported Before</th>
                                    <th scope="col" class="text-center" width="10%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($grievances as $key => $grievance)
                                    <tr>
                                        <td class="text-center">{{ $key + 1 }}</td>

                                        <td>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary border">
                                                {{ $grievance->created_at->format('d M, Y') }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="d-flex flex-column">
                                                <strong class="text-dark">
                                                    {{ $grievance->full_name ? $grievance->full_name : 'Anonymous (नाम नखुलाइएको)' }}
                                                </strong>
                                                <small class="text-muted">{{ $grievance->organization_name ?? 'N/A' }}</small>
                                            </div>
                                        </td>

                                        <td>
                                            @if($grievance->contact_number)
                                                <a href="tel:{{ $grievance->contact_number }}" class="text-decoration-none text-primary">
                                                    {{ $grievance->contact_number }}
                                                </a>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if(is_array($grievance->grievance_type) && count($grievance->grievance_type) > 0)
                                                <div class="d-flex flex-wrap gap-1">
                                                    @foreach($grievance->grievance_type as $type)
                                                        <span class="badge bg-warning bg-opacity-10 text-dark border border-warning" style="font-size: 0.75rem;">
                                                            {{ ucfirst($type) }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-muted small">Not Specified</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if($grievance->reported_before == 'yes')
                                                <span class="badge bg-danger">Yes</span>
                                            @elseif($grievance->reported_before == 'no')
                                                <span class="badge bg-success">No</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <!-- View Button -->
                                                <button type="button" class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#viewModal{{ $grievance->id }}" title="View Full Details">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- ==========================================
                                         FULL DETAILS MODAL (सबै डाटा यहाँ छ)
                                    =========================================== -->
                                    <div class="modal fade" id="viewModal{{ $grievance->id }}" tabindex="-1" aria-labelledby="viewModalLabel{{ $grievance->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <div class="modal-header bg-primary text-white">
                                                    <h5 class="modal-title fw-bold" id="viewModalLabel{{ $grievance->id }}">
                                                        <i class="fas fa-file-signature me-2"></i> Full Grievance Details
                                                    </h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>

                                                <div class="modal-body bg-light">

                                                    <!-- Section 1: Personal Info -->
                                                    <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">1. Personal Information</h6>
                                                    <div class="row g-3 mb-4 bg-white p-3 rounded shadow-sm border">
                                                        <div class="col-md-6">
                                                            <span class="text-muted small d-block">Full Name:</span>
                                                            <strong class="text-dark">{{ $grievance->full_name ?? 'Anonymous' }}</strong>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <span class="text-muted small d-block">Organization:</span>
                                                            <strong class="text-dark">{{ $grievance->organization_name ?? 'N/A' }}</strong>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <span class="text-muted small d-block">Gender:</span>
                                                            <strong class="text-dark">{{ ucfirst($grievance->gender) ?? 'N/A' }}</strong>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <span class="text-muted small d-block">Age:</span>
                                                            <strong class="text-dark">{{ $grievance->age ?? 'N/A' }}</strong>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <span class="text-muted small d-block">Contact Number:</span>
                                                            <strong class="text-dark">{{ $grievance->contact_number ?? 'N/A' }}</strong>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <span class="text-muted small d-block">Address:</span>
                                                            <strong class="text-dark">{{ $grievance->address ?? 'N/A' }}</strong>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <span class="text-muted small d-block">Relationship to Org:</span>
                                                            <strong class="text-dark">{{ ucfirst($grievance->relationship) ?? 'N/A' }}</strong>
                                                        </div>
                                                    </div>

                                                    <!-- Section 2: Incident Details -->
                                                    <h6 class="fw-bold text-danger border-bottom pb-2 mb-3">2. Incident Details</h6>
                                                    <div class="row g-3 mb-4 bg-white p-3 rounded shadow-sm border">
                                                        <div class="col-md-4">
                                                            <span class="text-muted small d-block">Incident Date:</span>
                                                            <strong class="text-dark">{{ $grievance->incident_date ? \Carbon\Carbon::parse($grievance->incident_date)->format('d M, Y') : 'N/A' }}</strong>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <span class="text-muted small d-block">Incident Time:</span>
                                                            <strong class="text-dark">{{ $grievance->incident_time ? \Carbon\Carbon::parse($grievance->incident_time)->format('h:i A') : 'N/A' }}</strong>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <span class="text-muted small d-block">Incident Place:</span>
                                                            <strong class="text-dark">{{ $grievance->incident_place ?? 'N/A' }}</strong>
                                                        </div>
                                                    </div>

                                                    <!-- Section 3: Grievance Description -->
                                                    <h6 class="fw-bold text-success border-bottom pb-2 mb-3">3. Grievance Description</h6>
                                                    <div class="bg-white p-3 rounded shadow-sm border mb-4">
                                                        <span class="text-muted small d-block mb-2">Detailed Issue:</span>
                                                        <p class="text-dark mb-0" style="white-space: pre-line;">{{ $grievance->description }}</p>
                                                    </div>

                                                    <!-- Section 4: Resolution & History -->
                                                    <h6 class="fw-bold text-info border-bottom pb-2 mb-3">4. Resolution & History</h6>
                                                    <div class="row g-3 bg-white p-3 rounded shadow-sm border">
                                                        <div class="col-md-12 mb-2">
                                                            <span class="text-muted small d-block">Reported Before?</span>
                                                            <strong class="text-dark">{{ ucfirst($grievance->reported_before) ?? 'N/A' }}</strong>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <span class="text-muted small d-block mb-2">Desired Resolution:</span>
                                                            <p class="text-dark mb-0" style="white-space: pre-line;">{{ $grievance->desired_resolution ?? 'N/A' }}</p>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close Window</button>
                                                    <!-- Optional Print Button -->
                                                    <button type="button" class="btn btn-primary" onclick="window.print()">
                                                        <i class="fas fa-print me-1"></i> Print Details
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Modal -->

                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                                                <h5>No Grievances Found</h5>
                                                <p>There are currently no records in the database.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pagination -->
                @if(method_exists($grievances, 'links'))
                <div class="card-footer bg-white border-top py-3">
                    <div class="d-flex justify-content-center">
                        {{ $grievances->links() }}
                    </div>
                </div>
                @endif

            </div>
        </div>
    </div>
</div>
</div>
@endsection

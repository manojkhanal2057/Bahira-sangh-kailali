<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Grievance;

class GrievanceController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validate the form data
        $validatedData = $request->validate([
            'organization_name'  => 'nullable|string|max:255',
            'full_name'          => 'nullable|string|max:255',
            'gender'             => 'nullable|string|in:male,female,other',
            'age'                => 'nullable|integer|min:1|max:120',
            'contact_number'     => 'nullable|string|max:20',
            'address'            => 'nullable|string|max:255',
            'relationship'       => 'nullable|string|in:staff,community,beneficiary,other',
            'grievance_type'     => 'nullable|array',
            'description'        => 'required|string',
            'incident_date'      => 'nullable|date',
            'incident_time'      => 'nullable|date_format:H:i',
            'incident_place'     => 'nullable|string|max:255',
            'reported_before'    => 'nullable|string|in:yes,no',
            'desired_resolution' => 'nullable|string',
        ], [
            'description.required' => 'कृपया गुनासोको विवरण अनिवार्य खुलाउनुहोस्।'
        ]);

        // Note: Checkbox input names in blade are 'grievance_type[]',
        // Radio button for reported is 'reportedBefore', let's map it:
        $validatedData['reported_before'] = $request->reportedBefore;

        // 2. Save to Database
        Grievance::create($validatedData);

        // 3. Redirect back with Success Message
        return redirect()->back()->with('success', 'तपाईंको गुनासो सफलतापूर्वक दर्ता भयो। (Your grievance has been submitted successfully.)');
    }
    // Admin Panel मा सबै गुनासो देखाउन
    public function index()
    {
        $grievances = \App\Models\Grievance::latest()->get();
        return view('backend.pages.grievance', compact('grievances'));
    }
}

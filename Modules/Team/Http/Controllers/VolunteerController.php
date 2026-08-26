<?php

namespace Modules\Team\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Team\Entities\VolunteerForm;
use Modules\Team\Entities\VolunteerRole;

class VolunteerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('team::index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('team::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'    => 'required|string|max:255',
            'last_name'     => 'required|string|max:255',
            'email'         => 'required|email|unique:volunteer_forms,email',
            'phone'         => 'nullable|string|max:20',
            'location'      => 'nullable|string|max:255',
            'proficiency'   => 'required|in:beginner,intermediate,advanced,native',
            'availability'  => 'nullable|string',
            'experience'    => 'nullable|string',
            'why_volunteer' => 'nullable|string',
            'roles'         => 'required|array|min:1',
            'roles.*'       => 'string|max:255',
            'agree_terms'   => 'accepted',
        ]);

        $form = VolunteerForm::create($validated);

        foreach ($validated['roles'] as $role) {
            VolunteerRole::create([
                'volunteer_form_id' => $form->id,
                'role' => $role,
            ]);
        }

        return redirect()->back()->with('success', 'Volunteer data saved successfully!');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('team::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('team::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}

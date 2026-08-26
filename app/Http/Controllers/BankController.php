<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use Illuminate\Http\Request;

class BankController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $banks = Bank::all();

        return view('backend.pages.banks.index', compact('banks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.pages.banks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'bank_name' => 'nullable|string|max:255',
            'bank_branch' => 'nullable|string|max:255',
            'account_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:255',
            'swift_code' => 'nullable|string|max:50',
            'qr_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $bank = new Bank;

        $bank->bank_name = $request->bank_name;
        $bank->bank_branch = $request->bank_branch;
        $bank->account_name = $request->account_name;
        $bank->account_number = $request->account_number;
        $bank->swift_code = $request->swift_code;

        // Upload QR image
        if ($request->hasFile('qr_image')) {

            $image = $request->file('qr_image');

            $imageName = time().'_image.'.$image->getClientOriginalExtension();

            $image->move(
                public_path('backend/uploads/banks'),
                $imageName
            );

            // Save ONLY filename in database
            $bank->qr_image = $imageName;
        }

        $bank->save();

        return redirect()
            ->route('banks.index')
            ->with('success', 'Bank created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Bank $bank)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bank $bank)
    {
        return view('backend.pages.banks.edit',compact('bank'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Bank $bank)
    {
        $request->validate([
            'bank_name' => 'string|max:255',
            'bank_branch' => 'string|max:255',
            'account_name' => 'string|max:255',
            'account_number' => 'string|max:255',
            'swift_code' => 'string|max:50',
            'qr_image' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);



        $bank->bank_name = $request->bank_name;
        $bank->bank_branch = $request->bank_branch;
        $bank->account_name = $request->account_name;
        $bank->account_number = $request->account_number;
        $bank->swift_code = $request->swift_code;

        // Upload QR image
        if ($request->hasFile('qr_image')) {

            $image = $request->file('qr_image');

            $imageName = time().'_image.'.$image->getClientOriginalExtension();

            $image->move(
                public_path('backend/uploads/banks'),
                $imageName
            );

            // Save ONLY filename in database
            $bank->qr_image = $imageName;
        }

        $bank->save();

        return redirect()
            ->route('banks.index')
            ->with('success', 'Bank Update successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bank $bank)
    {
        if ($bank) {
            $bank->delete();

            return redirect()->route('banks.index')->with('success', 'Payment Deletet Successfully!');
        } else {
            return redirect()->route('banks.index')->with('error', 'Payment Not Found!');
        }
    }
}

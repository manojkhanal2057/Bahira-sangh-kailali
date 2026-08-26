<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donation;

class DonationController extends Controller
{

    public function index()
    {
        $donations = Donation::all();
        return view('backend.pages.donation', compact('donations'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'nullable|email',
            'message' => 'nullable|string',
            'amount' => 'nullable|numeric|min:1',
            'receipt' => 'nullable|image|max:2048',

        ]);

        // if ($request->hasFile('receipt')) {
        //     $data['receipt_path'] = $request->file('receipt')->store('receipts', 'public');
        // }
    if ($request->receipt) {
            $imageName = time() . '.' . $request->receipt->extension();

            $request->receipt->move(public_path('upload/images/receipt'), $imageName);
        }


        $donate = new Donation();
        $donate->first_name = $request->first_name;
        $donate->last_name = $request->last_name;
        $donate->email = $request->email;
        $donate->message = $request->message;
        $donate->amount = $request->amount;
        $donate->receipt_path = $imageName ?? null;
        $donate->status = 'active'; // Default status, can be changed later
        $donate->save();

        return redirect()->back()->with('success', 'Thank you for your donation!');
    }
    public function destroy(string $id)
    {
        $donate = Donation::findOrfail($id);
        $donate->delete();
        return back()->with('success', 'Successfully deleted');
    }
}

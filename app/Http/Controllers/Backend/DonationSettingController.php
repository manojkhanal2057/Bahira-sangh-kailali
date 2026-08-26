<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DonationSetting;
use File;

class DonationSettingController extends Controller
{

    public function index(){
        return view('backend.pages.donation.edit');
    }
    // Admin लाई फर्म देखाउन
    public function edit()
    {
        // पहिलो रेकर्ड ल्याउने, नभए खाली मोडल पठाउने
        $donation = DonationSetting::first() ?? new DonationSetting();
        return view('backend.donation.edit', compact('donation'));
    }

    // फर्मको डाटा अपडेट गर्न
    public function update(Request $request)
    {
        $donation = DonationSetting::first();

        // यदि डाटाबेसमा पहिल्यै रेकर्ड छैन भने नयाँ बनाउने
        if (!$donation) {
            $donation = new DonationSetting();
        }

        $donation->bank_name = $request->bank_name;
        $donation->bank_branch = $request->bank_branch;
        $donation->account_name = $request->account_name;
        $donation->account_number = $request->account_number;
        $donation->swift_code = $request->swift_code;

        // QR Image Upload Logic
        if ($request->hasFile('qr_image')) {
            // पुरानो फोटो छ भने डिलिट गर्ने
            if ($donation->qr_image && file_exists(public_path('upload/donation/' . $donation->qr_image))) {
                unlink(public_path('upload/donation/' . $donation->qr_image));
            }

            // नयाँ फोटो सेभ गर्ने
            $file = $request->file('qr_image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('upload/donation/'), $filename);
            $donation->qr_image = $filename;
        }

        $donation->save();

        return redirect()->back()->with('success', 'Donation settings updated successfully!');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Setting\Entities\CompanyProfile;
use App\Models\Bank;
use App\Models\Contact;
use Modules\Slider\Entities\Slider;
use Modules\Team\Entities\Team;
use Modules\Gallery\Entities\Gallery;
use Modules\Gallery\Entities\GalleryCategory;
use Modules\Gallery\Entities\Video;
use Modules\Team\Entities\Publication;
use Modules\Notice\Entities\Notice;
use App\Models\Donation;


use Modules\News\Entities\News;

class FrontendController extends Controller
{
    public function welcome()
    {
        $sliders = Slider::where('status', 'on')->get();
        $profile = CompanyProfile::first();
        // dd($sliders);
        return view('frontend.welcome', compact('sliders', 'profile'));
    }
    public function about()
    {
        $profile = CompanyProfile::first();
        $teams = Team::where('status', 'on')->get();
        // dd($teams);
        return view('frontend.pages.about', compact('profile', 'teams'));
    }

    public function gallery()
    {
        $galleries = Gallery::with('category')->where('status','on')->get();
        $categories = GalleryCategory::where('status', 'on')->get();
        return view('frontend.pages.gallery', compact('galleries', 'categories'));
    }
    public function video()
    {
        $video = Video::where('status', 'on')->first(); // just one (first match)
        $othervideos = Video::where('status', 'on')->get();
        // dd($videos);
        return view('frontend.pages.video', compact('video','othervideos'));
    }

    public function contact()
    {
        $contact = Companyprofile::first();
        return view('frontend.pages.contact', compact('contact'));
    }

    // public function contactstore()
    // {
    //     $contact = Companyprofile::first();
    //     return view('frontend.pages.contact', compact('contact'));
    // }

    public function publication()
    {
        $publications = Publication::where('status', 'on')->get(); // or add pagination/order if needed
        return view('frontend.pages.publication', compact('publications'));
    }

    public function notice()
    {
        $notices = Notice::where('status', 'on')->get(); // or add pagination/order if needed
        return view('frontend.pages.notice', compact('notices'));
    }
    public function donate()
    {
        $donate = Donation::all();
        $bank = Bank::first();
        $value = Contact::first();// or add pagination/order if needed
        return view('frontend.pages.donate', compact('donate','bank','value'));
    }
    public function volunter()
    {
        $volunter = Team::where('status', 'on')->get(); // or add pagination/order if needed
        return view('frontend.pages.volunter', compact('volunter'));
    }
    public function news()
    {
        $news = News::where('status', 'published')->get();

        return view('frontend.pages.news', compact('news'));
    }
     public function doak()
    {

        return view('frontend.pages.doak');
    }
     public function vmgs()
    {

        return view('frontend.pages.vmgs');
    }
   public function newsdetail()
{
    // Fetch published news
    $newsdetail = News::where('status', 'published')->get();

    $profile = CompanyProfile::all(); // if you need all profile rows
    $news = News::where('status', 'published')->get();

    return view('frontend.pages.newsdetail', compact('newsdetail','news', 'profile'));
}
public function fetchNotice()
{
    $notice = Notice::where('status', 'on')->latest()->first();
    // dd($notice);
    if ($notice) {
        return response()->json([
            'title' => $notice->title,
            'content' => $notice->description,
            'image_url' => $notice->image ? asset('upload/images/notice/' . $notice->image) : null,
        ]);
    }

    return response()->json(null);
}
public function gunaso(){
    return view('frontend.pages.grievance');
}
}

<?php

namespace Modules\News\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\News\Entities\News;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $news = News::orderBy('created_at', 'desc')->paginate(10);

        return view('news::news.index', compact('news'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('news::create');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $request->validate([
        'type'               => 'required|string|max:255',
        'title'              => 'required|string|max:255',
        // 'icon'               => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        // 'image'              => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        'video'              => 'nullable|string|max:255', // video URL
        'video_description' => 'nullable|string|max:500',
        'short_description' => 'nullable|string|max:500',
        'description'        => 'nullable|string',
        'status'             => 'nullable|string|in:published,draft',
    ]);

    // Handle icon upload
    $iconName = null;
    if ($request->hasFile('icon')) {
        $iconFile = $request->file('icon');
        $iconName = time() . '_icon.' . $iconFile->getClientOriginalExtension();
        $iconFile->move(public_path('news/icons'), $iconName);
    }

    // Handle image upload
    $imageName = null;
    if ($request->hasFile('image')) {
        $imageFile = $request->file('image');
        $imageName = time() . '.' . $imageFile->getClientOriginalExtension();
        $imageFile->move(public_path('news'), $imageName);
    }

    \DB::table('news')->insert([
        'type'               => $request->type,
        'title'              => $request->title,
        'icon'               => $iconName,
        'image'              => $imageName,
        'video'              => $request->video ?? null, // store video URL
        'video_description' => $request->video_description ?? null,
        'short_description' => $request->short_description ?? null,
        'description'        => $request->description ?? null,
        'status'             => $request->status ?? 'draft',
        'created_at'         => now(),
        'updated_at'         => now(),
    ]);

    return redirect()->route('updates.index')->with('success', 'News created successfully.');
}


    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('news::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('news::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'type'               => 'required|string|max:255',
            'title'              => 'required|string|max:255',
            'icon'               => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'image'              => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'video'              => 'nullable|string', // allow URL
            'video_description' => 'nullable|string|max:500',
            'short_description' => 'nullable|string|max:500',
            'description'       => 'nullable|string',
            'status'            => 'nullable|string|in:published,draft',
        ]);

        $data = $request->all();
        $data['status'] = $request->has('status') ? 'published' : 'draft';

        $news = \DB::table('news')->where('id', $id)->first();

        // Icon
        if ($request->hasFile('icon')) {
            $iconFile = $request->file('icon');
            $iconName = time() . '_icon.' . $iconFile->getClientOriginalExtension();
            $iconFile->move(public_path('news/icons'), $iconName);
        } else {
            $iconName = $news->icon;
        }

        // Image
        if ($request->hasFile('image')) {
            $imageFile = $request->file('image');
            $imageName = time() . '.' . $imageFile->getClientOriginalExtension();
            $imageFile->move(public_path('news'), $imageName);
        } else {
            $imageName = $news->image;
        }

        \DB::table('news')->where('id', $id)->update([
            'type'               => $data['type'],
            'title'              => $data['title'],
            'icon'               => $iconName,
            'image'              => $imageName,
            'video'              => $request->video ?? $news->video,
            'video_description' => $request->video_description ?? $news->video_description,
            'short_description' => $data['short_description'],
            'description'        => $data['description'],
            'status'             => $data['status'],
            'updated_at'        => now(),
        ]);

        return redirect()->route('updates.index')->with('success', 'News updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Find news
        $news = \DB::table('news')->where('id', $id)->first();

        if (!$news) {
            return redirect()->route('updates.index')->with('error', 'News not found.');
        }

        // Delete image file if exists
        if ($news->image && file_exists(public_path('news/' . $news->image))) {
            unlink(public_path('news/' . $news->image));
        }

        // Delete news record
        \DB::table('news')->where('id', $id)->delete();

        return redirect()->route('updates.index')->with('success', 'News deleted successfully.');
    }
}

<?php

namespace Modules\Gallery\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Gallery\Entities\Video;

class VideoController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $videos = Video::all();

        return view('gallery::videos.index', compact('videos'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('gallery::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        if ($request->image)
        {
            $imageName = time().'.'.$request->image->extension();

            $request->image->move(public_path('upload/images/videos'), $imageName);

        }
       
        $video = new Video();
        $video->url = $request['title'];
        $video->status = $request['status'] ?? 'active';
        $video->image = $imageName ?? null;
        $video->save();
        return back()->with('success','Video Added Successfully');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('gallery::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('gallery::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $video = Video::find($id);
        $video->delete();
        return back()->with('success','Video Deleted Successfully');
    }
    public function status($id)
    {
        // dd($id);
        $video = Video::findOrfail($id);
        if ($video->status == 'on') {
            $status = 'off';
        } else {
            $status = 'on';
        }
        $video->update([
            'status' => $status
        ]);
        return redirect()->back()->with('success', 'Video Status Updated!');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::paginate(10);


        return view('backend.video.video-index', compact('videos'));
    }
    public function create()
    {
        return view('backend.video.video-create');
    }

    public function store(Request $request)
    {

        $data = $request->all();

        Video::create($data);
        toastr()->success('Video added successfully!', 'Congrats');
        return redirect()->route('video.index');
    }

    public function delete($id)
    {
        $video =  Video::where('id', $id)->first();

        if ($video->pdf) {
            $this->unlink($video->pdf);
        }
        
        $video->delete();
        toastr()->error('Video deleted!', 'Delete');
        return redirect()->back();
    }


    public function edit($id)
    {
        $video = Video::find($id);

        return view('backend.video.video-edit', compact('video'));
    }

    public function info($id)
    {
        $video = Video::find($id);

        return view('backend.video.video-info', compact('video'));
    }


    public function update(Request $request, $id)
    {

        $data = $request->except('_token');

        Video::where('id', $id)->update($data);
        toastr()->success('Video updated successfully!', 'Congrats');
        return redirect()->route('video.index');
    }

    public function uploadImage($title, $image)
    {

        $file_name = time() . '-' . $title . '.' . $image->getClientOriginalExtension();

        $image->move('storage/policy', $file_name);

        return $file_name;
    }

    private function unlink($image)
    {
        $pathToUpload = storage_path() . '/app/public/policy/';
        if ($image != '' && file_exists($pathToUpload . $image)) {
            @unlink($pathToUpload . $image);
        }
    }
}

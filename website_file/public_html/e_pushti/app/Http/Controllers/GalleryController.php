<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    // courses


    public function index()
    {
        $gallerys = Gallery::paginate(10);
        $sl = !is_null(\request()->page) ? (\request()->page - 1) * 10 : 0;
        return view('backend.gallery.gallery-index', compact('gallerys', 'sl'));
    }

    public function create()
    {
        return view('backend.gallery.gallery-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|mimes:jpeg,png,jpg,gif',
        ]);
        
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $data = $request->all();

        if ($request->image) {
            $image = $this->uploadImage($request->name, $request->image);
            $data['image'] = $image;
        }
        Gallery::create($data);

        toastr()->success('Image uploaded successfully!', 'Congrats');
        return redirect()->route('gallery.index');
    }

    public function delete($id)
    {
        $gallery = Gallery::find($id);

        if ($gallery->image) {
            $this->unlink($gallery->image);
        }
        $gallery->delete();

        toastr()->error('Image deleted!', 'Delete');
        return redirect()->back();
    }

    public function edit($id)
    {
        $gallery = Gallery::find($id);
        return view('backend.gallery.gallery-edit', compact('gallery'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $data = $request->except('_token');
        if ($request->hasFile('image')) {
            $gallery = Gallery::where('id', $id)->first();

            $this->unlink($gallery->image);

            $data['image'] = $this->uploadImage($request->name, $request->image);
        }
        $gallery = gallery::where('id', $id)->update($data);
        toastr()->success('Image updated successfully!', 'Congrats');
        return redirect()->route('gallery.index');
    }

    //image function
    public function uploadImage($title, $image)
    {
        $file_name = time() . '-' . $title . '.' . $image->getClientOriginalExtension();
        $image->move('storage/gallery', $file_name);
        return $file_name;
    }

    private function unlink($image)
    {
        $pathToUpload = storage_path() . '/app/public/gallery/';
        if ($image != '' && file_exists($pathToUpload . $image)) {
            @unlink($pathToUpload . $image);
        }
    }
}

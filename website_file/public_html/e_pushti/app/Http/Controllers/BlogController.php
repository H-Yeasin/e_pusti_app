<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::paginate(10);


        return view('backend.blog.blog-index', compact('blogs'));
    }
    public function create()
    {
        return view('backend.blog.blog-create');
    }

    public function store(Request $request)
    {
        // $flag = 0;
        $request->validate([
            'name' => 'required',
            'link' => 'required'
        ]);
        
        // $link = $request->link;
        // if (preg_match('/<iframe[^>]+src="([^"]+)"/', $link, $matches)) {
        //     $src = $matches[1];
        //     $flag++;
        // } else {
        //     return redirect()->back();
        // }
        
        $data = $request->all();
        // if($flag > 0){
        //     $data['link'] = $src;
        // }
        

        if ($request->hasFile('image')) {
            $image = $this->uploadImage($request->name, $request->image);
            $data['image'] = $image;
        }

        // if ($request->video) {
        //     $video = $this->uploadImage($request->name, $request->video);
        //     $data['video'] = $video;
        // }


        $data['user_id'] = auth()->user()->id;
        $data['is_approve'] = true;

        Blog::create($data);
        toastr()->success('Vlog created successfully!', 'Congrats');
        return redirect()->route('blog.index');
    }

    public function delete($id)
    {
        $blog =  Blog::where('id', $id)->first();


        if ($blog->image) {
            $this->unlink($blog->image);
        }

        // if ($blog->video) {
        //     $this->unlink($blog->video);
        // }

        $blog->delete();
        toastr()->error('Vlog deleted!', 'Delete');
        return redirect()->back();
    }

    public function info($id)
    {
        $blog = Blog::find($id);
        return view('backend.blog.blog-info', compact('blog'));
    }

    public function edit($id)
    {
        $blog = Blog::find($id);

        return view('backend.blog.blog-edit', compact('blog'));
    }


    public function update(Request $request, $id)
    {

        $data = $request->except('_token');
        // $flag = 0;

        // if ($request->hasFile('image')) {
        //     $blog = Blog::where('id', $id)->first();

        //     $this->unlink($blog->image);

        //     $data['image'] = $this->uploadImage($request->name, $request->image);
        // }

        // $link = $request->link;
        // if (preg_match('/<iframe[^>]+src="([^"]+)"/', $link, $matches)) {
        //     $src = $matches[1];
        //     $flag++;
        // } else {
        //     return redirect()->back();
        // }
        
        
        $data = $request->only(['name', 'link']);
        // if($flag > 0){
        //     $data['link'] = $src;
        // }

        // if ($request->hasFile('video')) {
        //     $blog = Blog::where('id', $id)->first();

        //     $this->unlink($blog->video);

        //     $data['video'] = $this->uploadImage($request->name, $request->video);
        // }
        $data['user_id'] = auth()->user()->id;


        Blog::where('id', $id)->update($data);
        toastr()->success('Vlog updated successfully!', 'Congrats');
        return redirect()->route('blog.index');
    }

    public function uploadImage($title, $image)
    {

        $file_name = time() . '-' . $title . '.' . $image->getClientOriginalExtension();

        $image->move('storage/blog', $file_name);

        return $file_name;
    }

    private function unlink($image)
    {
        $pathToUpload = storage_path() . '/app/public/blog/';
        if ($image != '' && file_exists($pathToUpload . $image)) {
            @unlink($pathToUpload . $image);
        }
    }

    public function approve($id)
    {
        $blog = Blog::findOrFail($id);

        if ($blog->is_approve) {
            toastr()->error('This blog is already approved.!', 'Error');
            return response()->json(['success' => false, 'message' => 'This blog is already approved.']);
        }

        $blog->is_approve = true;
        $blog->save();

        toastr()->success('Vlog updated successfully!', 'Congrats');
        return response()->json(['success' => true, 'message' => 'Blog approved successfully.']);
    }
}

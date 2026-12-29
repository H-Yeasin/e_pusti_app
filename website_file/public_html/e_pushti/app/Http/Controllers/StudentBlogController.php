<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class StudentBlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::where('user_id', auth()->user()->id)->get();


        return view('frontend.student-blog.blog-index', compact('blogs'));
    }
    public function create()
    {
        return view('frontend.student-blog.blog-create');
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
        

        // if ($request->video) {
        //     $video = $this->uploadImage($request->name, $request->video);
        //     $data['video'] = $video;
        // }


        $data['user_id'] = auth()->user()->id;
        $data['is_approve'] = false;

        Blog::create($data);
        toastr()->success('ভ্লগটি সফলভাবে তৈরি হয়েছে। অ্যাডমিন অনুমোদনের পর ভ্লগটি প্রকাশ করা হবে।!', 'Congrats');
        return redirect()->route('blog.frontend.index');
    }

    public function delete($id)
    {
        $blog =  Blog::where('id', $id)->where('user_id', auth()->user()->id)->first();

        $blog->delete();
        toastr()->error('ভ্লগটি সফলভাবে মুছে ফেলা হয়েছে!', 'Delete');
        return redirect()->back();
    }

    // public function info($id)
    // {
    //     $blog = Blog::find($id);
    //     return view('frontend.student-blog.blog-info', compact('blog'));
    // }

    public function edit($id)
    {
        $blog = Blog::find($id);

        return view('frontend.student-blog.blog-edit', compact('blog'));
    }


    public function update(Request $request, $id)
    {
        $data = $request->except('_token');
        
        $data = $request->only(['name', 'link']);
       
        $data['user_id'] = auth()->user()->id;


        Blog::where('id', $id)->update($data);
        toastr()->success('ভ্লগটি সফলভাবে আপডেট করা হয়েছে৷!', 'Congrats');
        return redirect()->route('blog.frontend.index');
    }
}

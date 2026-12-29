<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\Overview;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Image;

class ChapterController extends Controller
{
    // courses
    public function courses()
    {
        $courses = Chapter::all();
        if (!Overview::where('user_id', auth()->user()->id)->first()) {

            if(Lesson::all()->first()) {
                $current_lesson_id = Lesson::all()->first()->id;
                $current_lesson = Lesson::find($current_lesson_id);
                $current_chapter_id = $current_lesson->chapter->id;
                Overview::create([
                    'user_id' => auth()->user()->id,
                    'current_chapter_id' => $current_chapter_id,
                    'current_lesson_id' => $current_lesson_id,
                    'marks' => 0,
                ]);
            } else {
                toastr()->error('Something is wrong, Please try again later!', 'Failed');
                return redirect()->back();
            }
        }

        return view('frontend.courses__lessons.course_chapter', compact('courses'));
    }

    public function courses_name($id)
    {
        $chapters = Chapter::all();
        $lesson = Lesson::find($id);
        $chapter_id = $id;
        

        return view('frontend.courses__lessons.course_2', compact('chapters', 'lesson', 'chapter_id'));
    }
    public function courses_view($id)
    {
        $chapters = Chapter::all();
        $lesson = Lesson::find($id);
        $chapter_id = $lesson->chapter->id;
        

        return view('frontend.courses__lessons.course_view', compact('lesson', 'chapters', 'chapter_id'));
    }

    public function index()
    {
        $chapters = Chapter::paginate(10);
        $sl = !is_null(\request()->page) ? (\request()->page - 1) * 10 : 0;
        return view('backend.chapter.chapter-index', compact('chapters', 'sl'));
    }

    public function create()
    {
        return view('backend.chapter.chapter-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|mimes:jpeg,png,jpg',
            'thumbnail_image' => 'nullable|max:2048|dimensions:width=50,height=50',
        ], [
            'image.mimes' => 'Only png, jpg, jpeg format are supported',
        ]);
        $data = $request->all();
        
        if ($request->image) {
            $image = $this->uploadImage($request->name, $request->image);
            $data['image'] = $image;
        }
        if ($request->thumbnail_image) {
            $thumbnail_image = $this->uploadThumbnail($request->name, $request->thumbnail_image);
            $data['thumbnail_image'] = $thumbnail_image;
        }
        Chapter::create($data);

        toastr()->success('Chapter created successfully!', 'Congrats');
        return redirect()->route('chapter.index');
    }

    public function delete($id)
    {
        $chapter = Chapter::find($id);

        if ($chapter->image) {
            $this->unlink($chapter->image);
        }
        if ($chapter->thumbnail_image) {
            $this->unlinkThumbnail($chapter->thumbnail_image);
        }
        $chapter->delete();

        toastr()->error('Chapter deleted!', 'Delete');
        return redirect()->back();
    }

    public function edit($id)
    {
        $chapter = Chapter::find($id);
        return view('backend.chapter.chapter-edit', compact('chapter'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'thumbnail_image' => 'nullable|max:2048|dimensions:width=50,height=50',
        ]);
        $data = $request->except('_token');
        if ($request->hasFile('image')) {
            $category = Chapter::where('id', $id)->first();

            $this->unlink($category->image);

            $data['image'] = $this->uploadImage($request->name, $request->image);
        }
        if ($request->hasFile('thumbnail_image')) {
            $lesson = Chapter::where('id', $id)->first();

            $this->unlinkThumbnail($lesson->thumbnail_image);

            $data['thumbnail_image'] = $this->uploadThumbnail($request->name, $request->thumbnail_image);
        }
        $category = Chapter::where('id', $id)->update($data);
        toastr()->success('Chapter updated successfully!', 'Congrats');
        return redirect()->route('chapter.index');
    }

    //image function
    public function uploadImage($title, $image)
    {
        $uuid = Str::random(6);
        $file_name =   $uuid . '-' . $title . '.' . $image->getClientOriginalExtension();
        
        $image->move('storage/chapter', $file_name);
        return $file_name;
    }
    public function uploadThumbnail($title, $image)
    {
        $uuid = Str::random(6);

        $file_name = $uuid  . '-' . $title . '.' . $image->getClientOriginalExtension();

        $pathToUpload = 'storage/chapter/';  // image  upload application save korbo
        
        if (!is_dir($pathToUpload)) {

            mkdir($pathToUpload, 0755, true);
        }
        $image->move('storage/chapter', $file_name);
        // Image::make($image)->resize(50, 50)->save($pathToUpload . $file_name);
        return $file_name;
    }
    

        // try {
        //     Image::make($image)->resize(50, 50)->save($pathToUpload . $file_name);
        // } catch (Exception $e) {
        //     // echo 'Caught exception: ',  $e->getMessage(), "\n";
        // }


    private function unlink($image)
    {
        $pathToUpload = 'storage/chapter/';
        if ($image != '' && file_exists(public_path($pathToUpload . $image))) {
            @unlink(public_path($pathToUpload . $image));
        }
    }
    private function unlinkThumbnail($image)
    {
        $pathToUpload = 'storage/chapter/';
        if ($image != '' && file_exists(public_path($pathToUpload . $image))) {
            @unlink(public_path($pathToUpload . $image));
        }
    }
}

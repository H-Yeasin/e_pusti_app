<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LessonController extends Controller
{
    public function index()
    {
        $lessons = Lesson::orderBy('chapter_id', 'asc')->paginate(10);

        $sl = !is_null(\request()->page) ? (\request()->page - 1) * 10 : 0;
        return view('backend.lesson.lesson-index', compact('lessons', 'sl'));
    }

    public function create()
    {
        $chapters = Chapter::all();
        return view('backend.lesson.lesson-create', compact('chapters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'chapter_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'header_description' => 'nullable|string',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'thumbnail_image' => 'nullable|max:2048',
            'audio' => 'nullable|mimes:mp3,wav|max:2048',
            'video' => 'nullable|mimes:mp4,avi,mov|max:2048',
        ]);

        $data = $request->all();

        if ($request->image) {
            $image = $this->uploadImage($request->name, $request->image);
            $data['image'] = $image;
        }
        if ($request->thumbnail_image) {
            $thumbnail_image = $this->uploadImage($request->name, $request->thumbnail_image);
            $data['thumbnail_image'] = $thumbnail_image;
        }
        if ($request->video) {
            $video = $this->uploadImage($request->name, $request->video);
            $data['video'] = $video;
        }

        if ($request->audio) {
            $audio = $this->uploadImage($request->name, $request->audio);
            $data['audio'] = $audio;
        }
        $data['chapter_id'] = $request->chapter_id;



        Lesson::create($data);
        toastr()->success('Lesson created successfully!', 'Congrats');
        return redirect()->route('lesson.index');
    }

    public function delete($id)
    {
        $lesson =  Lesson::where('id', $id)->first();


        if ($lesson->image) {
            $this->unlink($lesson->image);
        }
        if ($lesson->thumbnail_image) {
            $this->unlink($lesson->thumbnail_image);
        }
        if ($lesson->video) {
            $this->unlink($lesson->video);
        }
        if ($lesson->audio) {
            $this->unlink($lesson->audio);
        }
        $lesson->delete();
        toastr()->error('Lesson deleted!', 'Delete');
        return redirect()->back();
    }

    public function edit($id)
    {
        $lesson = Lesson::find($id);
        $chapters = Chapter::all();
        return view('backend.lesson.lesson-edit', compact('lesson', 'chapters'));
    }
    public function update(Request $request, $id)
    {

        $request->validate([
            'chapter_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'header_description' => 'nullable|string',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'thumbnail_image' => 'nullable|max:2048',
            'audio' => 'nullable|mimes:mp3,wav|max:2048',
            'video' => 'nullable|mimes:mp4,avi,mov|max:2048',
        ]);

        $data = $request->except('_token');


        if ($request->hasFile('image')) {
            $lesson = Lesson::where('id', $id)->first();

            $this->unlink($lesson->image);

            $data['image'] = $this->uploadImage($request->name, $request->image);
        }

        if ($request->hasFile('thumbnail_image')) {
            $lesson = Lesson::where('id', $id)->first();

            $this->unlink($lesson->thumbnail_image);

            $data['thumbnail_image'] = $this->uploadImage($request->name, $request->thumbnail_image);
        }

        if ($request->hasFile('video')) {
            $lesson = Lesson::where('id', $id)->first();

            $this->unlink($lesson->video);

            $data['video'] = $this->uploadImage($request->name, $request->video);
        }
        if ($request->hasFile('audio')) {
            $lesson = Lesson::where('id', $id)->first();

            $this->unlink($lesson->audio);

            $data['audio'] = $this->uploadImage($request->name, $request->audio);
        }

        $data['chapter_id'] = $request->chapter_id;



        Lesson::where('id', $id)->update($data);
        toastr()->success('Lesson updated successfully!', 'Congrats');
        return redirect()->route('lesson.index');
    }
    public function info($id)
    {
        $lesson = Lesson::find($id);
        return view('backend.lesson.lesson-info', compact('lesson'));
    }
     // search method
    public function lesson_search(Request $request)
    {

        $query = $request->input('query');

        $lessons = Lesson::where('name', 'LIKE', "%$query%")
            ->paginate(10);
        if ($lessons->count() > 0) {
            $sl = !is_null(\request()->page) ? (\request()->page - 1) * 10 : 0;
            return view('backend.lesson.lesson-index', compact('lessons', 'sl'));
        } else {
            toastr()->error('Lesson not found', 'Error');
            // $lessons = Lesson::paginate(10);
            // $sl = !is_null(\request()->page) ? (\request()->page - 1) * 10 : 0;
            return redirect()->route('lesson.index');
        }
    }
    //image function

    public function uploadImage($title, $image)
    {

        // $timestamp = str_replace([' ', ':'], '-', Carbon::now()->toDateTimeString());


        // $file_name = $timestamp . '-' . $title . '.' . $image->getClientOriginalExtension();

        // $pathToUpload = storage_path() . '/app/public/lesson/';

        // if (!is_dir($pathToUpload)) {

        //     mkdir($pathToUpload, 0755, true);
        // }

        // Image::make($image)->resize(650, 342)->save($pathToUpload . $file_name);
        $uuid = $uuid = Str::random(6);
        $file_name =   $uuid . '-' . $title . '.' . $image->getClientOriginalExtension();

        $image->move('storage/lesson', $file_name);

        return $file_name;
    }

    private function unlink($image)
    {
        $pathToUpload = 'storage/lesson/';
        if ($image != '' && file_exists(public_path($pathToUpload . $image))) {
            @unlink(public_path($pathToUpload . $image));
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\Result;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;



class StudentController extends Controller
{
    public function profile()
    {
        return view('frontend.student.student-profile');
    }
    public function update(Request $request, $id)
    {

        $data = $request->except('_token');


        if ($request->hasFile('image')) {
            $student = User::where('id', $id)->first();

            $this->unlink($student->image);

            $data['image'] = $this->uploadImage($request->name, $request->image);
        }
        User::where('id', $id)->update($data);
        return redirect()->route('student.profile');
    }
    public function delete($id)
    {
        $student =  User::where('id', $id)->first();


        if ($student->image) {
            $this->unlink($student->image);
        }
        $student->image = null;
        $student->save();



        return redirect()->back();
    }
    public function certificate()
    {
        if(!Result::where('user_id', auth()->user()->id)->first()){
            return redirect()->route('courses');
        } 
        elseif (Result::where("user_id", auth()->user()->id)->max("lesson_id") == Lesson::select("id")->max("id")) {
            
            $user_average_chapter_marks = Result::where('user_id', auth()->user()->id)
                ->select('chapter_id', DB::raw('AVG(correct_ans) as average_correct_ans'))
                ->groupBy('chapter_id')
                ->get();
            $marks_array = [];

            foreach ($user_average_chapter_marks as $mark) {

                $marks_array[] = round($mark->average_correct_ans);
            }



            $completed_lessons = Result::where('user_id', auth()->user()->id)->get()->count();
            $completed_chapters = Result::where('user_id', auth()->user()->id)
                ->distinct()
                ->select('chapter_id')->get()->count();


            $total_lessons = Lesson::all()->count();
            $total_chapters = Chapter::all()->count();
            $total_star = $total_lessons * 5;
            $acheived_star = Result::where('user_id', auth()->user()->id)->get()->sum('star');
            $lesson_com = Result::where('user_id', auth()->user()->id)->count();
            if($lesson_com <= 0){
                $lesson_com = 1;
            }
            $avg_star = floor($acheived_star/$lesson_com);
            return view('frontend.certificate', compact('avg_star', 'acheived_star', 'total_star'));
        } else {
            $courses = Chapter::all();
            return view('frontend.courses__lessons.course_chapter', compact('courses'));
        }
    }


    public function profile_password_update(Request $request, $id)
    {

        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);


        $user = User::find($id);


        if (!Hash::check($request->old_password, $user->password)) {
            toastr()->error('Oops! Old password is incorrect!', 'Oops!');
            return redirect()->back();
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);
        toastr()->success('Password has been updated successfully!', 'Congrats');
        return redirect()->route('student.profile');
    }

    //image function
    public function uploadImage($title, $image)
    {

        $file_name = time() . '-' . $title . '.' . $image->getClientOriginalExtension();

        $image->move('storage/student', $file_name);

        return $file_name;
    }


    private function unlink($image)
    {
        $pathToUpload = storage_path() . '/app/public/student/';
        if ($image != '' && file_exists($pathToUpload . $image)) {
            @unlink($pathToUpload . $image);
        }
    }
}

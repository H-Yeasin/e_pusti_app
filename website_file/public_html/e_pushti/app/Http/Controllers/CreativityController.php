<?php

namespace App\Http\Controllers;

use App\Models\Overview;
use App\Models\Result;
use App\Models\Task;
use Illuminate\Http\Request;

class CreativityController extends Controller
{
    public function creativity()
    {
        $abc = Result::where('user_id', auth()->user()->id)->get('lesson_id');
        if ($abc->count() > 0) {
            $tasks = Task::whereIn('lesson_id', $abc)->paginate(10);
            $sl = !is_null(\request()->page) ? (\request()->page - 1) * 10 : 0;
            return view('frontend.creativity.creativity-index', compact('tasks', 'sl'));
        } else {
            return view('frontend.creativity.creativity-null');
        }
    }
    public function creativity_update(Request $request, $id)
    {

        $request->validate([
            'task_file' => 'required',
        ]);

        $data = $request->except('_token');
        $task_id = Task::where('lesson_id', $id)->first()->id;
        $data['task_id'] = $task_id;
        $result = Result::where('lesson_id', $id)->where('user_id', auth()->user()->id)->first();

        if ($result != null) {

            if ($request->hasFile('task_file')) {

                $data['task_file'] = $this->uploadImage(auth()->user()->name, $request->task_file);
                if ($result->correct_ans != 100) {
                    $data['correct_ans'] = $result->correct_ans + 10;
                }
            }
            Result::where('lesson_id', $id)->where('user_id', auth()->user()->id)->update($data);
            $overview = Overview::where('user_id', auth()->user()->id)->first();
            $correct_answers = Result::where('user_id', auth()->user()->id)
                ->select('correct_ans')
                ->get();

            $total_percentage = 0;

            foreach ($correct_answers as $correct_answer) {
                $total_percentage += $correct_answer->correct_ans;
            }
            $average_percentage = $total_percentage / count($correct_answers);
            $overview->update([
                'marks' => $average_percentage,
            ]);






            toastr()->success('আপনি সফলভাবে টাস্ক জমা দিয়েছেন!', 'অভিনন্দন');

            return redirect()->back();
        }
        if ($result == null) {
            toastr()->error("আপনি এই কোর্সটি এখনো সম্পন্ন করেননি!", 'ভুল হয়েছে');
            return redirect()->back();
        }
    }

    //image function
    public function uploadImage($title, $image)
    {


        $file_name = time() . '-' . $title . '.' . $image->getClientOriginalExtension();

        $image->move('storage/task', $file_name);

        return $file_name;
    }
    private function unlink($image)
    {
        $pathToUpload = storage_path() . '/app/public/task/';
        if ($image != '' && file_exists($pathToUpload . $image)) {
            @unlink($pathToUpload . $image);
        }
    }
}

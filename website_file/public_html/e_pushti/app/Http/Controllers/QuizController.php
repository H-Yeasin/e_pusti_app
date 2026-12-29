<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\Overview;
use App\Models\Quiz;
use App\Models\Result;
use App\Models\Task;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index(Request $request)
    {
        $sl = 0; // Initialize the serial number
        $query = $request->input('query');
        $chapter_id = $request->input('chapter');
        $lesson_id = $request->input('lesson');

        // Start with the base query
        $quizzes = Quiz::query();

        // Apply search query filter
        if ($query) {
            $quizzes->where('question', 'like', '%' . $query . '%');
        }

        // Apply chapter filter
        if ($chapter_id) {
            $quizzes->where('chapter_id', $chapter_id);
        }

        // Apply lesson filter
        if ($lesson_id) {
            $quizzes->where('lesson_id', $lesson_id);
        }

        // Paginate the results
        $quizzes = $quizzes->paginate(10);

        return view('backend.quiz.quiz-index', compact('quizzes', 'sl', 'chapter_id', 'lesson_id'));
    }

    public function create()
    {
        $chapters = Chapter::all();
        $lessons = Lesson::all();
        return view('backend.quiz.quiz-create', compact('chapters', 'lessons'));
    }
    public function store(Request $request)
    {
      
        $chapter_id = Lesson::where('id', $request->lesson_id)->first()->chapter->id;
       
        $request->validate([
            'question' => 'required|string|max:255',
            'option_1' => 'required|string|max:255',
            'option_2' => 'required|string|max:255',
            'option_3' => 'required|string|max:255',
            'option_4' => 'required|string|max:255',
            'correct_answer' => 'required|string|max:255',
        ]);
       $quiz =  Quiz::create([
            'lesson_id' => $request->lesson_id,
            'chapter_id' => $chapter_id,
            'question' => $request->question,
            'option_1' => $request->option_1,
            'option_2' => $request->option_2,
            'option_3' => $request->option_3,
            'option_4' => $request->option_4,
            'correct_answer' => $request->correct_answer,
        ]);
      
       
        toastr()->success('Quiz created successfully!', 'Congrats');
        return redirect()->route('quiz.index');
    }
    public function info($id)
    {
        $quiz = Quiz::where('id', $id)->first();
        return view('backend.quiz.quiz-info', compact('quiz'));
    }
    public function edit($id)
    {
        $quiz = Quiz::find($id);
        $chapters = Chapter::all();
        $lessons = Lesson::all();
        return view('backend.quiz.quiz-edit', compact('quiz', 'chapters', 'lessons'));
    }
    public function update(Request $request, $id)
    {
        $chapter_id = Lesson::where('id', $request->lesson_id)->first()->chapter->id;
        // dd($chapter_id);
        $request->validate([
            'question' => 'required|string|max:255',
            'option_1' => 'required|string|max:255',
            'option_2' => 'required|string|max:255',
            'option_3' => 'required|string|max:255',
            'option_4' => 'required|string|max:255',
            'correct_answer' => 'required|string|max:255',
        ]);
        $quiz = Quiz::where('id', $id)->first();
        $quiz->update([
            'lesson_id' => $request->lesson_id,
            'chapter_id' => $chapter_id,
            'question' => $request->question,
            'option_1' => $request->option_1,
            'option_2' => $request->option_2,
            'option_3' => $request->option_3,
            'option_4' => $request->option_4,
            'correct_answer' => $request->correct_answer,
        ]);
        toastr()->success('Quiz updated successfully!', 'Congrats');
        return redirect()->route('quiz.index');
    }

    public function delete($id)
    {
        Quiz::find($id)->delete();
        toastr()->error('Quiz deleted!', 'Delete');
        return redirect()->back();
    }
    public function quiz_view($chapter_id, $lesson_id)
    {
        $completed_chapter = Result::where('user_id', auth()->user()->id)
            ->where('chapter_id', $chapter_id)
            ->where('lesson_id', $lesson_id)
            ->first();
            
        if ($completed_chapter) {
            if (
                $completed_chapter = Result::where('user_id', auth()->user()->id) ## Avoid This --rafi (start)
                ->where('chapter_id', $chapter_id)
                ->where('lesson_id', $lesson_id)
                ->where('correct_ans', null)
                ->where('wrong_ans', null)
                ->where('skip_ans', null)
                ->first()
            ) {
                $current_lesson_id = $lesson_id;
                $quizzes = Quiz::where('lesson_id', $current_lesson_id)->get();
                $chapters = Chapter::all();
                $lesson = Lesson::all();
                return view('frontend.courses__lessons.quiz', compact('quizzes', 'chapters', 'lesson', 'current_lesson_id'));
            } ## Avoid This --rafi (end)
            $current_lesson_id = $lesson_id;
            $quizzes = Quiz::where('lesson_id', $current_lesson_id)->get();
            $chapters = Chapter::all();
            $lesson = Lesson::all();
            return view('frontend.courses__lessons.quiz', compact('quizzes', 'chapters', 'lesson', 'current_lesson_id'));
            // return view('frontend.courses__lessons.return_course');
        }

        $current_lesson_id = auth()->user()->overview->current_lesson_id;
        $quizzes = Quiz::where('lesson_id', $current_lesson_id)->get();
        $chapters = Chapter::all();
        $lesson = Lesson::all();
        return view('frontend.courses__lessons.quiz', compact('quizzes', 'chapters', 'lesson', 'current_lesson_id'));
    }
    public function quiz_answer_store(Request $request)
    {
        $chapters = Chapter::all();
        $user_id = auth()->user()->id;
        $lesson_id = $request->lesson_id;
        $task_lesson_id = $request->lesson_id; // this is only for task

        $chapter_id = Lesson::where('id', $lesson_id)->first()->chapter->id;

        $submitted_answers = $request->quiz;

        $existing_result = Result::where('user_id', auth()->user()->id)
            ->where('lesson_id', $lesson_id)
            ->first();
        if ($existing_result == null) {
            $result = Result::create([
                'user_id' => $user_id,
                'lesson_id' => $lesson_id,
                'chapter_id' => $chapter_id,
            ]);
        } else {
            $existing_result->update([
                'user_id' => $user_id,
                'lesson_id' => $lesson_id,
                'chapter_id' => $chapter_id,
            ]);
        }

        $quizzes = Quiz::where('lesson_id', $lesson_id)->get();

        $correct_ans = 0;
        $wrong_ans = 0;
        $skip_ans = 0;

        if (!empty($submitted_answers)) {
            foreach ($submitted_answers as $key => $submitted_answer) {
                $db_ans = Quiz::where('id', $key)->first()->correct_answer;
                if ($submitted_answer == $db_ans) {
                    $correct_ans++;
                } elseif ($submitted_answer != $db_ans) {
                    $wrong_ans++;
                }
            }
        }


        if (!empty($submitted_answers)) {

            $skip_ans = count($quizzes) - count($submitted_answers);
        } else {
            $skip_ans = count($quizzes);
        }
        $total_answers = $correct_ans + $wrong_ans + $skip_ans;
        $correct_percentage = round(($correct_ans / $total_answers) * 100);
        $wrong_percentage = round(($wrong_ans / $total_answers) * 100);
        $skip_percentage = round(($skip_ans / $total_answers) * 100);

        // if ($correct_percentage = 0.0) {
        //     $correct_percentage = 0;
        // }
        // dd($correct_percentage, $wrong_percentage, $skip_percentage);

        $result = Result::where('user_id', $user_id)
            ->where('lesson_id', $lesson_id)
            ->first();
        $is_task = Task::where('lesson_id', $lesson_id)->first();
        if (!$is_task) {
            $star = 0;
            if ($correct_percentage >= 90 && $correct_percentage <= 100) {
                $star = 5;
            } elseif ($correct_percentage >= 80 && $correct_percentage <= 89) {
                $star = 4;
            } elseif ($correct_percentage >= 70 && $correct_percentage <= 79) {
                $star = 3;
            } elseif ($correct_percentage >= 60 && $correct_percentage <= 69) {
                $star = 2;
            } elseif ($correct_percentage >= 50 && $correct_percentage <= 59) {
                $star = 1;
            } else {
                $star = 0;
            }
            $task_done = 0;
        } else {
            $star = 0;
            if ($correct_percentage >= 80 && $correct_percentage <= 100) {
                $star = 4;
            } elseif ($correct_percentage >= 70 && $correct_percentage <= 79) {
                $star = 3;
            } elseif ($correct_percentage >= 60 && $correct_percentage <= 69) {
                $star = 2;
            } elseif ($correct_percentage >= 50 && $correct_percentage <= 59) {
                $star = 1;
            } else {
                $star = 0;
            }
            $task_done = 0;
        }
        $not_update = 0;
        if($result->correct_ans < $correct_percentage){
            $result->update([
                'correct_ans' => $correct_percentage,
                'wrong_ans' => $wrong_percentage,
                'skip_ans' => $skip_percentage,
                'star' => $star
            ]);
            $not_update = 2;
        }
        else{
            $not_update = 1;
        }
        // dd($result->correct_ans < $correct_percentage, $not_update, $result, $correct_percentage);

        // dd($result);


        $lesson = Lesson::where('id', '>', $lesson_id)
            ->where('chapter_id', $chapter_id)
            ->first(); // Next lesson id with chapter_id

        # Rafi (Avoid This)
        if (is_null($lesson) && ($correct_percentage >= 50)) {
            $next_chapter = Chapter::where('id', '>', $chapter_id)->first();
            if (!empty($next_chapter)) {
                $next_lesson = Lesson::where('chapter_id', $next_chapter->id)->first();
                if ($next_lesson) {
                    $overview = Overview::where('user_id', $user_id)
                        ->first();

                    if ($overview) {
                        $correct_answers = Result::where('user_id', $user_id)
                            ->select('correct_ans')
                            ->get();

                        $total_percentage = 0;

                        foreach ($correct_answers as $correct_answer) {
                            $total_percentage += $correct_answer->correct_ans;
                        }
                        $average_percentage = $total_percentage / count($correct_answers);

                        $overview->update([
                            'marks' => $average_percentage,
                            'current_lesson_id' => $next_lesson->id,
                            'current_chapter_id' => $next_chapter->id,
                        ]);
                    }
                }
            }
        } # rafi end
        else {
            if (isset($lesson) && ($correct_percentage >= 50)) {
                $overview = Overview::where('user_id', $user_id)
                    ->first();

                $overview->update([
                    'marks' => $correct_percentage, //$correct_ans
                    'current_lesson_id' => $lesson->id,
                    'current_chapter_id' => $lesson->chapter_id,
                ]);
            }
        }
        $fail = Result::where('user_id', $user_id)
                ->where('lesson_id', $lesson_id)
                ->get();
        foreach($fail as $f) {
            if ($f->correct_ans == null && $f->wrong_ans == null && $f->skip_ans == null) {
                $f->delete();
            }
        }
        // dd($star, $correct_percentage, $wrong_percentage, $skip_percentage, $task_done, $not_update, $task_lesson_id);
        return redirect()->route('quiz.result', ['star' => $star, 'correct_percentage' => $correct_percentage, 'wrong_percentage' => $wrong_percentage, 'skip_percentage' => $skip_percentage, 'task_done' => $task_done, 'not_update' => $not_update, 'task_lesson_id' => $task_lesson_id]);
    }

    public function quiz_result(Request $request)
    {
        $chapters = Chapter::all();
        $star = $request->input('star', 0);
        $correct_percentage = $request->input('correct_percentage', 0);
        $wrong_percentage = $request->input('wrong_percentage', 0);
        $skip_percentage = $request->input('skip_percentage', 0);
        $task_done = $request->input('task_done', 0);
        $task_lesson_id = $request->input('task_lesson_id');
        $result = Result::where('lesson_id', $task_lesson_id)
            ->where('user_id', auth()->user()->id)
            ->whereNotNull('task_file')
            ->first();

        if ($result) {
            $star = $request->star + 1;
            $result->update([
                'star' => $star,
            ]);
        }

        $is_task = Task::where('lesson_id', $task_lesson_id)->first();
        $task_null = Result::where('lesson_id', $task_lesson_id)->where('user_id', auth()->user()->id)
            ->whereNull('task_file')
            ->first();

        return view('frontend.courses__lessons.result', compact('star', 'correct_percentage', 'wrong_percentage', 'skip_percentage', 'task_done', 'chapters', 'task_lesson_id', 'task_null', 'is_task'));
    }
}

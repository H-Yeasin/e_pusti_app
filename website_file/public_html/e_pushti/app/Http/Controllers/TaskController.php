<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Result;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::orderBy('lesson_id', 'asc')->paginate(10);

        $sl = !is_null(\request()->page) ? (\request()->page - 1) * 10 : 0;
        return view('backend.task.task-index', compact('tasks', 'sl'));
    }

    public function create()
    {
        $lessons = Lesson::all();
        return view('backend.task.task-create', compact('lessons'));
    }

    public function store(Request $request)
    {


        $request->validate([
            'name' => 'required',
        ]);

        $data = $request->all();
        Task::create($data);
        toastr()->success('Task created successfully!', 'Congrats');
        return redirect()->route('task.index');
    }

    public function delete($id)
    {
        $task =  task::where('id', $id)->first();
        $task->delete();
        toastr()->error('Task deleted!', 'Delete');
        return redirect()->back();
    }

    public function edit($id)
    {
        $task = Task::find($id);
        $lessons = Lesson::all();
        return view('backend.task.task-edit', compact('task', 'lessons'));
    }
    public function update(Request $request, $id)
    {

        $data = $request->except('_token');
        Task::where('id', $id)->update($data);
        toastr()->success('Task updated successfully!', 'Congrats');
        return redirect()->route('task.index');
    }
    public function info($id)
    {
        $task = Task::find($id);
        return view('backend.task.task-info', compact('task'));
    }
    public function all_task(){
        $submitted_task = Result::where('task_file','!=',null)->get();
        return view('backend.task.view_tasks', compact('submitted_task'));
    }
}

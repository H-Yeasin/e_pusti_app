<?php

namespace App\Http\Controllers;

use App\Models\CaseStory;
use Illuminate\Http\Request;

class CaseStoryController extends Controller
{
    public function index()
    {
        $case_stories = CaseStory::paginate(10);


        return view('backend.case-story.case-story-index', compact('case_stories'));
    }
    public function create()
    {
        return view('backend.case-story.case-story-create');
    }

    public function store(Request $request)
    {

        $data = $request->all();
        $data['user_id'] = auth()->user()->id;
        CaseStory::create($data);
        toastr()->success('Case & Story created successfully!', 'Congrats');
        return redirect()->route('case-story.index');
    }

    public function delete($id)
    {
        $case_story =  CaseStory::where('id', $id)->first();
        $case_story->delete();
        toastr()->error('Case & Story deleted!', 'Delete');
        return redirect()->back();
    }

    public function info($id)
    {
        $case_story = CaseStory::find($id);
        return view('backend.case-story.case-story-info', compact('case_story'));
    }

    public function edit($id)
    {
        $case_story = CaseStory::find($id);

        return view('backend.case-story.case-story-edit', compact(var_name: 'case_story'));
    }


    public function update(Request $request, $id)
    {

        $data = $request->except('_token');
        $data['user_id'] = auth()->user()->id;
        CaseStory::where('id', $id)->update($data);
        toastr()->success('Case & Story updated successfully!', 'Congrats');
        return redirect()->route('case-story.index');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::paginate(10);


        return view('backend.report.report-index', compact('reports'));
    }
    public function create()
    {
        return view('backend.report.report-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'pdf' => 'required|mimes:pdf',
        ]);

        $data = $request->all();

        if ($request->pdf) {
            $pdf = $this->uploadImage($request->name, $request->pdf);
            $data['pdf'] = $pdf;
        }

        Report::create($data);
        toastr()->success('Reports are created successfully!', 'Congrats');
        return redirect()->route('report.index');
    }

    public function delete($id)
    {
        $report =  Report::where('id', $id)->first();

        if ($report->pdf) {
            $this->unlink($report->pdf);
        }

        $report->delete();
        toastr()->error('Reports are deleted!', 'Delete');
        return redirect()->back();
    }

    public function info($id)
    {
        $report = Report::find($id);
        return view('backend.report.report-info', compact('report'));
    }

    public function edit($id)
    {
        $report = Report::find($id);

        return view('backend.report.report-edit', compact('report'));
    }


    public function update(Request $request, $id)
    {

        $data = $request->except('_token');

        if ($request->hasFile('pdf')) {
            $report = Report::where('id', $id)->first();

            $this->unlink($report->pdf);

            $data['pdf'] = $this->uploadImage($request->name, $request->pdf);
        }

        Report::where('id', $id)->update($data);
        toastr()->success('Reports are updated successfully!', 'Congrats');
        return redirect()->route('report.index');
    }

    public function uploadImage($title, $image)
    {

        $file_name = time() . '-' . $title . '.' . $image->getClientOriginalExtension();

        $image->move('storage/report', $file_name);

        return $file_name;
    }

    private function unlink($image)
    {
        $pathToUpload = storage_path() . '/app/public/report/';
        if ($image != '' && file_exists($pathToUpload . $image)) {
            @unlink($pathToUpload . $image);
        }
    }
}

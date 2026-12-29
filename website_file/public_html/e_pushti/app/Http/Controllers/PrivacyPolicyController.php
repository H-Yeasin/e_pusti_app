<?php

namespace App\Http\Controllers;

use App\Models\PrivacyPolicy;
use Illuminate\Http\Request;

class PrivacyPolicyController extends Controller
{
    public function index()
    {
        $privacy_policys = PrivacyPolicy::paginate(10);


        return view('backend.privacy_policy.privacy_policy-index', compact('privacy_policys'));
    }
    public function create()
    {
        return view('backend.privacy_policy.privacy_policy-create');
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

        PrivacyPolicy::create($data);
        toastr()->success('Privacy Policy created successfully!', 'Congrats');
        return redirect()->route('privacy_policy.index');
    }

    public function delete($id)
    {
        $privacy_policy =  PrivacyPolicy::where('id', $id)->first();

        if ($privacy_policy->pdf) {
            $this->unlink($privacy_policy->pdf);
        }

        $privacy_policy->delete();
        toastr()->error('Privacy Policy deleted!', 'Delete');
        return redirect()->back();
    }

    public function info($id)
    {
        $privacy_policy = PrivacyPolicy::find($id);
        return view('backend.privacy_policy.privacy_policy-info', compact('privacy_policy'));
    }

    public function edit($id)
    {
        $privacy_policy = PrivacyPolicy::find($id);

        return view('backend.privacy_policy.privacy_policy-edit', compact('privacy_policy'));
    }


    public function update(Request $request, $id)
    {

        $data = $request->except('_token');

        if ($request->hasFile('pdf')) {
            $privacy_policy = PrivacyPolicy::where('id', $id)->first();

            $this->unlink($privacy_policy->pdf);

            $data['pdf'] = $this->uploadImage($request->name, $request->pdf);
        }

        PrivacyPolicy::where('id', $id)->update($data);
        toastr()->success('Privacy policy updated successfully!', 'Congrats');
        return redirect()->route('privacy_policy.index');
    }

    public function uploadImage($title, $image)
    {

        $file_name = time() . '-' . $title . '.' . $image->getClientOriginalExtension();

        $image->move('storage/policy', $file_name);

        return $file_name;
    }

    private function unlink($image)
    {
        $pathToUpload = storage_path() . '/app/public/policy/';
        if ($image != '' && file_exists($pathToUpload . $image)) {
            @unlink($pathToUpload . $image);
        }
    }
}

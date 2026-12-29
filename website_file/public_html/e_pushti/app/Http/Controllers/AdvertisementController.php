<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdvertisementController extends Controller
{
    public function index()
    {
        $advertisements = Advertisement::paginate(10);

        $sl = !is_null(\request()->page) ? (\request()->page - 1) * 10 : 0;
        return view('backend.advertisement.advertisement-index', compact('advertisements', 'sl'));
    }

    public function create()
    {
        return view('backend.advertisement.advertisement-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string',
            'link' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if ($request->image) {
            $name = preg_replace('/\s+/', '', $request->name);
            $image = $this->uploadImage($name, $request->image);
            $data['image'] = $image;
        }

        Advertisement::create($data);
        toastr()->success('Advertisement created successfully!', 'Congrats');
        return redirect()->route('advertisement.index');
    }

    public function delete($id)
    {
        $advertisement =  Advertisement::where('id', $id)->first();


        if ($advertisement->image) {
            $this->unlink($advertisement->image);
        }
        
        $advertisement->delete();
        toastr()->error('Advertisement deleted!', 'Delete');
        return redirect()->back();
    }

    public function edit($id)
    {
        $advertisement = Advertisement::find($id);
        return view('backend.advertisement.advertisement-edit', compact('advertisement'));
    }
    public function update(Request $request, $id)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string',
            'link' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('_token');


        if ($request->hasFile('image')) {
            $advertisement = Advertisement::where('id', $id)->first();

            $this->unlink($advertisement->image);

            $name = preg_replace('/\s+/', '', $request->name);
            $data['image'] = $this->uploadImage($name, $request->image);
        }

        Advertisement::where('id', $id)->update($data);
        toastr()->success('Advertisement updated successfully!', 'Congrats');
        return redirect()->route('advertisement.index');
    }

    public function uploadImage($title, $image)
    {

        // $timestamp = str_replace([' ', ':'], '-', Carbon::now()->toDateTimeString());


        // $file_name = $timestamp . '-' . $title . '.' . $image->getClientOriginalExtension();

        // $pathToUpload = storage_path() . '/app/public/advertisement/';

        // if (!is_dir($pathToUpload)) {

        //     mkdir($pathToUpload, 0755, true);
        // }

        // Image::make($image)->resize(650, 342)->save($pathToUpload . $file_name);
        $uuid = $uuid = Str::random(6);
        $file_name =   $uuid . '-' . $title . '.' . $image->getClientOriginalExtension();

        $image->move('storage/advertisement', $file_name);

        return $file_name;
    }

    private function unlink($image)
    {
        $pathToUpload = 'storage/advertisement/';
        if ($image != '' && file_exists(public_path($pathToUpload . $image))) {
            @unlink(public_path($pathToUpload . $image));
        }
    }

    public function toggleActive($id)
    {
        // Find the selected advertisement
        $advertisement = Advertisement::findOrFail($id);

        // Determine the position of the selected advertisement (Header or Footer)
        $position = $advertisement->position;

        if ($advertisement->status) {
            // If already active, deactivate it
            $advertisement->status = false;
            $advertisement->save();

            toastr()->success('Advertisement has been deactivated successfully!', 'Deactivated');
            return response()->json(['success' => true, 'message' => 'Advertisement deactivated successfully.']);
        } else {
            // Deactivate all other advertisements with the same position (Header or Footer)
            Advertisement::where('status', true)
                ->where('position', $position)
                ->update(['status' => false]);

            // Activate the selected advertisement
            $advertisement->status = true;
            $advertisement->save();

            toastr()->success('Advertisement activated successfully!', 'Activated');
            return response()->json(['success' => true, 'message' => 'Advertisement activated successfully.']);
        }
    }


}

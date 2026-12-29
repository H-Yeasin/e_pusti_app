<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function register()
    {
        return view('frontend.user.register');
    }

    public function registerStore(Request $request)
    {
        $request->validate(
            [
                'name' => 'required|string|max:255',
                'email' => 'nullable|unique:users',
                'image' => 'nullable|mimes:jpeg,png,jpg',
                'phone_no' => 'unique:users',

                // 'dob' => 'required',
                // 'school_name' => 'required|string',
                // 'class' => 'required|string',
                // 'profession' => 'required',
                // 'district' => 'required',
                // 'sub_district' => 'required',
                // 'gender' => 'required',
                // 'password' => 'required|string|min:8',
                // 'present_address' => 'required|string',
                // 'division' => 'required',
                // 'is_club_member' => 'required',
            ],
            [
                //     'name.required' => 'আপনার নাম দিয়ে ঘরটি পূরণ করুন',
                //     'email.required' => 'আপনার ইমেইল দিয়ে ঘরটি পূরণ করুন',
                'email.unique' => 'আপনার ইমেইলটি আগে ব্যবহৃত হয়েছে। নতুন ইমেইল দিন।',
                //     'dob.required' => 'আপনার জন্মতারিখ দিয়ে ঘরটি পূরণ করুন',
                //     'school_name.required' => 'আপনার বিদ্যালয়ের নাম দিয়ে ঘরটি পূরণ করুন',
                //     'class.required' => 'আপনার শ্রেণীর নাম দিয়ে ঘরটি পূরণ করুন',
                //     'profession.required' => 'আপনার পেশা চিহ্নিত করতে ভুলে গেছেন',
                //     'district.required' => 'আপনার জেলার নাম দিয়ে ঘরটি পূরণ করুন',
                //     'sub_district.required' => 'আপনার উপজেলার নাম দিয়ে ঘরটি পূরণ করুন',
                'image.required' => 'আপনার নিজস্ব ছবি দিতে ভুলে গেছেন',
                'image.mimes' => 'ছবি ব্যতিত অন্য কোন ফাইল দেয়া যাবে না',
                //     'gender.required' => 'আপনার লিঙ্গ চিহ্নিত করতে ভুলে গেছেন',
                //     'phone_no.required' => 'আপনার মোবাইল নম্বর দিয়ে ঘরটি পূরণ করুন',
                //     'phone_no.max' => 'আপনার সঠিক মোবাইল নম্বর দিন',
                'phone_no.unique' => 'আপনার মোবাইল নম্বরটি আগে ব্যবহৃত হয়েছে। নতুন মোবাইল নম্বর দিন।',
                //     'password.required' => 'আপনার পাসওয়ার্ড দিয়ে ঘরটি পূরণ করুন',
                //     'password.min' => 'পাসওয়ার্ড সর্বনিম্ন ৮ সংখ্যার হতে হবে',
                //     'present_address.required' => 'আপনার বর্তমান ঠিকানা দিয়ে ঘরটি পূরণ করুন',
                //     'division.required' => 'আপনার বিভাগের নাম দিয়ে ঘরটি পূরণ করুন',
                //     'is_club_member.required' => 'আপনি নিউট্রিশন ক্লাবের সদস্য কি না, এখানে ক্লিক করুন',
            ]
        );



        try {

            if ($request->profession == 'শিক্ষক-শিক্ষিকা') {
                $request->merge(['type' => 'teacher']);
            }

            $data = $request->all();


            if ($request->has('image')) {
                $image = $this->uploadImage($request->name, $request->image);
                $data['image'] = $image;
            }
            else{
                $data['image'] = null;
            }

            
            User::create($data);
            return redirect()->route('login')->with('register', 'success');
        } catch (Exception $e) {
            dd($e->getMessage());
        }
    }

    public function login()
    {
        return view('frontend.user.login');
    }

    public function loginStore(Request $request)
    {
        $request->validate([
            'phone_no' => 'required|string|max:20',
            'password' => 'required|string|min:8',
        ], [
            'phone_no.required' => 'আপনার মোবাইল নম্বরটি দিয়ে ঘরটি পূরণ করুন',
            'password.required' => 'আপনার পাসওয়ার্ডটি দিয়ে ঘরটি পূরণ করুন',
        ]);

        $credentials = $request->only('phone_no', 'password');

        try {
            if (Auth::attempt(['phone_no' => $request->input('phone_no'), 'password' => $request->input('password')])) {
                if (auth()->user()->type === 'student' || auth()->user()->type === 'teacher') {
                    return redirect()->intended('dashboard');
                } else {
                    return redirect()->route('admin');
                }
            } else {
                toastr()->error('আপনার একাউন্টের তথ্য সঠিক নয়!', 'দুঃখিত');
                return redirect()->back();
            }
        } catch (Exception $e) {
            dd($e->getMessage());
        }
    }

    public function logout()
    {
        Auth::logout();

        return redirect()->route('home_page');
    }

    public function index()
    {
        $sl = !is_null(\request()->page) ? (\request()->page - 1) * 10 : 0;
        $users = User::paginate(10);
        // $completed_lesson = Result::where('user_id',auth()->count();
        // $total_marks = Result::sum('correct_ans');
        // // $average_marks = Overview::all()->first()->marks;
        // $average_marks = Overview::value('marks');
        return view('backend.user.user-index', compact('users', 'sl'));
    }

    public function student()
    {
        $sl = !is_null(\request()->page) ? (\request()->page - 1) * 10 : 0;
        $students = User::where('type', 'student')->paginate(10);
        // $completed_lesson = Result::where('user_id',auth()->count();
        // $total_marks = Result::sum('correct_ans');
        // // $average_marks = Overview::all()->first()->marks;
        // $average_marks = Overview::value('marks');
        return view('backend.student.student-index', compact('students', 'sl'));
    }

    public function delete($id)
    {
        User::find($id)->delete();
        toastr()->error('User deleted!', 'Delete');
        return redirect()->back();
    }

    public function edit($id)
    {
        $user = User::find($id);
        return view('backend.user.user-edit', compact('user'));
    }

    public function update(Request $request, $id)
    {

        $user = User::where('id', $id)->first();

        $data = $request->except('_token');

        if ($request->password == null) {
            $data['password'] = $user->password;
        }
        if ($request->hasFile('image')) {

            $this->unlink($user->image);

            $data['image'] = $this->uploadImage($request->name, $request->image);
        }
        $user->update($data);
        toastr()->success('User updated successfully!', 'Congrats');
        return redirect()->route('user.index');
    }
    public function create()
    {
        return view('backend.user.user-create');
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:users',
            'dob' => 'required',
            'school_name' => 'required|string',
            'class' => 'required|string',
            'profession' => 'required',
            'district' => 'required',
            'sub_district' => 'required',
            'gender' => 'required',
            'phone_no' => 'required|string|max:20|unique:users',
            'password' => 'required|string|min:8',
            'present_address' => 'required|string',
            'division' => 'required',
            'is_club_member' => 'required',
            'image' => 'nullable|mimes:jpeg,png,jpg',
        ], [
            'image.mimes' => 'Only png, jpg, jpeg format are supported',
        ]);

        try {
            $data = $request->all();


            if ($request->image) {
                $image = $this->uploadImage($request->name, $request->image);
                $data['image'] = $image;
            }

            User::create($data);

            toastr()->success('User created successfully!', 'Congrats');
            return redirect()->route('user.index');
        } catch (Exception $e) {
            dd($e->getMessage());
        }
    }

    public function search(Request $request)
    {
        $division = '';

        if($request->divsearch != ""){
            // dd($request->divsearch);
            $division = $request->divsearch;

            $query = $request->input('query');

            $users = User::where('name', 'LIKE', "%$query%")->where('division', $division)->paginate(10);

            $sl = !is_null(\request()->page) ? (\request()->page - 1) * 10 : 0;
            return view('backend.user.user-index', compact('users', 'sl'));
        }
        else{
            $query = $request->input('query');

            $users = User::where('name', 'LIKE', "%$query%")->paginate(10);

            $sl = !is_null(\request()->page) ? (\request()->page - 1) * 10 : 0;
            return view('backend.user.user-index', compact('users', 'sl'));
        }
    }
    // public function e_pushti_register()
    // {
    //     return view('frontend.auth.e_pushti_registration_form');
    // }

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

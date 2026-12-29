<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Webinar;
use Illuminate\Http\Request;
use App\Models\WebinarRegistration;
use Illuminate\Support\Facades\Mail;
use App\Mail\WebinarRegistrationSuccessEmail;

class WebinarRegistrationController extends Controller
{
    public function store(Request $request, $id)
    {

        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'gender' => 'required',
            'email' => 'required|email|unique:webinar_registrations,email',
            'whatsapp_number' => 'nullable',
            'facebook_id' => 'nullable',
            'linkedin_id' => 'nullable',
            'occupation' => 'nullable',
            'designation' => 'nullable',
            'institution' => 'nullable',
            'purpose' => 'nullable',
            'expectation' => 'nullable',
        ], [
            'name.required' => 'আপনার নাম দিয়ে ঘরটি পূরণ করুন',
            'address.required' => 'আপনার বর্তমান ঠিকানা দিয়ে ঘরটি পূরণ করুন',
            'gender.required' => 'আপনার লিঙ্গ চিহ্নিত করতে ভুলে গেছেন',
            'email.required' => 'আপনার ইমেইল দিয়ে ঘরটি পূরণ করুন',
            'email.email' => 'আপনার ভেলিড ইমেইল দিয়ে ঘরটি পূরণ করুন',
        ]);
        try {
            $data = $request->all();
            $webinar = Webinar::find($id);
            $data['webinar_id'] = $id;
            $data['date'] = $webinar->date;

            $mail_data = [
                'name' => $request->name,
                'email' => $request->email,
            ];
            
            WebinarRegistration::create($data);
            
            Mail::to($request->email)->send(new WebinarRegistrationSuccessEmail($mail_data));
            toastr()->success('Webinar registration completed successfully!', 'Congrats');
            return redirect()->back();
        } catch (Exception $e) {
            dd($e->getMessage());
            toastr()->error('Oops! Something went wrong! Try again', 'Oops!');
            return redirect()->back();
        }
    }
}

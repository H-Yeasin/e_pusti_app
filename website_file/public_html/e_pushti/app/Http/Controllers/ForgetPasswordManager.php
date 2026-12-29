<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use Illuminate\Routing\Route;

class ForgetPasswordManager extends Controller
{
    public function forget_password()
    {
        return view('frontend.user.forget_password.forgetPass');
    }

    public function forget_password_post(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users'
        ]);

        $token = Str::random(64);

        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);

        Mail::send('frontend.user.forget_password.forgetPassEmail', ['token' => $token], function ($message) use ($request) {
            $message->to($request->email);
            $message->subject('Reset Password');
        });

        return redirect()->to(route('forget.password'))->with('success', "পাসওয়ার্ড রিসেট করার জন্য আপনাকে একটি ইমেইল পাঠানো হয়েছে");
    }

    public function resetPassword($token)
    {
        return view('frontend.user.forget_password.new-password', compact('token'));
    }

    public function resetPasswordPost(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users',
            'new_password' => 'required|string|min:8',
        ]);

        $update_password = DB::table('password_reset_tokens')->where([
                "email" => $request->email,
                "token" => $request->token,
            ])->first();

        // dd($update_password);

        if (!$update_password) {
            echo 'wrong password';
            return redirect()->to(route('reset.password'))->with("error", "আবার নতুন পাসওয়ার্ড সেট করুন");
        }

        User::where("email", $request->email)->update(["password" => Hash::make($request->new_password)]);

        DB::table('password_reset_tokens')->where(['email' => $request->email])->delete();

        return redirect()->to(route('login'))->with('success',"পাসওয়ার্ড সঠিকভাবে রিসেট হয়ে গিয়েেছে। এখন নতুন পাসওয়ার্ড দিয়ে লগিন করুন");
    }
}

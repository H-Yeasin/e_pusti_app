<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;



class MessageController extends Controller
{
    public function message()
    {


        if (auth()->user()) {
            return view('frontend.dashboard');
        }
        return view('frontend.message.message-create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);
        Message::create($request->all());
        toastr()->success('আপনার বার্তা পাঠানো হয়েছে।', 'অভিনন্দন');
        return redirect()->route('home_page');
    }
   public function newsletter(Request $request)
    {

        $request->validate([
            'email' => 'required|email'
        ]);
        Message::create([
            'name' => 'newsletter',
            'email' => $request->email,
            'message' => 'newsletter',
            'message_type' => $request->message_type
        ]);
        toastr()->success('আপনার সাবসক্রিপশন সম্পন্ন হয়েছে', 'অভিনন্দন');
        return redirect()->route('home_page');
    }

    public function index()
    {
        // $messages = Message::paginate(10);
        $messages = Message::where('message_type', 'contact_us')->latest()->paginate(10);
        $news_letters = Message::where('message_type', 'news_letter')->latest()->paginate(10);
        $sl = !is_null(\request()->page) ? (\request()->page - 1) * 10 : 0;
        return view('backend.message.message-index', compact('sl', 'messages', 'news_letters'));
    }
    public function info($id)
    {

        $message = Message::where('id', $id)->first();
        return view('backend.message.message-info', compact('message'));
    }
}

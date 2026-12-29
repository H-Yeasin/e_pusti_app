<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use App\Models\Blog;
use App\Models\CaseStory;
use App\Models\Chapter;
use App\Models\Gallery;
use App\Models\Lesson;
use App\Models\PrivacyPolicy;
use App\Models\HomeContent;
use App\Models\Result;
use App\Models\Seminar;
use App\Models\Team;
use App\Models\User;
use App\Models\Webinar;
use Illuminate\Support\Facades\DB;


class FrontendController extends Controller
{
    public function index()
    {
        $chapters = Chapter::all();
        $dhaka = User::where('division', 'ঢাকা')->count();
        $chittagang = User::where('division', 'চট্রগ্রাম')->orWhere('division', 'চট্টগ্রাম')->count();
        $rajshahi = User::where('division', 'রাজশাহী')->count();
        $khulna = User::where('division', 'খুলনা')->count();
        $sylhet = User::where('division', 'সিলেট')->count();
        $barisal = User::where('division', 'বরিশাল')->count();
        $rangpur = User::where('division', 'রংপুর')->count();
        $mymensingh = User::where('division', 'ময়মনসিংহ')->count();
        $upodeshtas = Team::where('designation', 'উপদেষ্টা')->get();
        $teams = Team::where('designation', '!=', 'উপদেষ্টা')->get();
        $webinars = Webinar::orderBy('created_at', 'desc')->get();
        $gallarys = Gallery::orderBy('created_at', 'desc')->get();
        $blogs = Blog::orderBy('created_at', 'desc')->get();
        $case_stories = CaseStory::orderBy('created_at', 'desc')->get();
        $header_ad = Advertisement::where('status', true)->where('position', 'Header')->first();
        $footer_ad = Advertisement::where('status', true)->where('position', 'Footer')->first();

        // if (auth()->user()) {
        //     return view('frontend.dashboard');
        // }
        
        return view(
            'home_page.home_page',
            compact(
                'chapters',
                'dhaka',
                'chittagang',
                'rajshahi',
                'khulna',
                'sylhet',
                'barisal',
                'rangpur',
                'mymensingh',
                'upodeshtas',
                'teams',
                'webinars',
                'gallarys',
                'blogs',
                'case_stories',
                'header_ad',
                'footer_ad'
            )
        );
    }

    public function home_faq()
    {
        return view('home_page.home_faq');
    }

    public function dashboard()
    {
        if(auth()->user()->type == 'admin'){
            return redirect()->route('admin');
        }
        $user_average_chapter_marks = Result::where('user_id', auth()->user()->id)
            ->select('chapter_id', DB::raw('AVG(correct_ans) as average_correct_ans'))
            ->groupBy('chapter_id')
            ->get();


        $marks_array = [];

        foreach ($user_average_chapter_marks as $mark) {

            $marks_array[] = round($mark->average_correct_ans);
        }



        $completed_lessons = Result::where('user_id', auth()->user()->id)->get()->count();
        $completed_chapters = Result::where('user_id', auth()->user()->id)
            ->distinct()
            ->select('chapter_id')->get()->count();


        $total_lessons = Lesson::all()->count();
        $total_chapters = Chapter::all()->count();
        $total_star = $total_lessons * 5;
        $acheived_star = Result::where('user_id', auth()->user()->id)->get()->sum('star');
        $lesson_com = Result::where('user_id', auth()->user()->id)->count();
        if($lesson_com <= 0){
            $lesson_com = 1;
        }
        $avg_star = floor($acheived_star/$lesson_com);

        $completed_percentage = $total_lessons > 0 ? ($completed_lessons / $total_lessons) * 100 : 0;
        $completed_percentage = round($completed_percentage);
        $remaining_percentage = 100 - $completed_percentage;


        // $marks = Overview::where('user_id', auth()->user()->id)->first()->marks;

        // $star = 0;
        // if ($marks >= 80 && $marks <= 100) {
        //     $star = 4;
        // } elseif ($marks >= 70 && $marks <= 79) {
        //     $star = 3;
        // } elseif ($marks >= 60 && $marks <= 69) {
        //     $star = 2;
        // } elseif ($marks >= 50 && $marks <= 59) {
        //     $star = 1;
        // } else {
        //     $star = 0;
        // }


        return view('frontend.dashboard', compact('completed_lessons', 'completed_chapters', 'total_lessons', 'total_chapters', 'completed_percentage', 'remaining_percentage', 'marks_array', 'total_star', 'acheived_star', 'avg_star'));
    }

    public function about_us()
    {
        return view('frontend.about_us');
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function webinar()
    {
        $webinars = Webinar::all();
        return view('frontend.layouts.webinar', compact('webinars'));
    }

    public function video()
    {
        // $blogs = Blog::paginate(10);
        $blogs = Blog::where('is_approve', true)->get();
        return view('frontend.video', compact('blogs'));
    }

    public function home()
    {
        return view('home');
    }

    public function certificate()
    {
        $user_average_chapter_marks = Result::where('user_id', auth()->user()->id)
            ->select('chapter_id', DB::raw('AVG(correct_ans) as average_correct_ans'))
            ->groupBy('chapter_id')
            ->get();


        $marks_array = [];

        foreach ($user_average_chapter_marks as $mark) {

            $marks_array[] = round($mark->average_correct_ans);
        }



        $completed_lessons = Result::where('user_id', auth()->user()->id)->get()->count();
        $completed_chapters = Result::where('user_id', auth()->user()->id)
            ->distinct()
            ->select('chapter_id')->get()->count();


        $total_lessons = Lesson::all()->count();
        $total_chapters = Chapter::all()->count();
        $total_star = $total_lessons * 5;
        $acheived_star = Result::where('user_id', auth()->user()->id)->get()->sum('star');
        $lesson_com = Result::where('user_id', auth()->user()->id)->count();
        if($lesson_com <= 0){
            $lesson_com = 1;
        }
        $avg_star = floor($acheived_star/$lesson_com);
        return view('frontend.certificate', compact('avg_star', 'acheived_star', 'total_star'));
    }
    public function demo()
    {
        $chapters = Chapter::all();
        $result = Result::where('user_id', auth()->user()->id)->where('chapter_id', 1)->where('lesson_id', 1)->first(); //chapter_id,lesson_id dia search kora lagbe
        return view('frontend.courses__lessons.result', compact('chapters', 'result'));
    }

    public function seminar_index()
    {

        $seminars = Seminar::all();
        return view('frontend.seminar.seminar-frontend-index', compact('seminars'));
    }

    public function case_story_details($id)
    {
        $case_story = CaseStory::findOrFail($id);
        return view('frontend.case_story.case-story-frontend-details', compact('case_story'));
    }

    public function seminar_show($id)
    {
        $seminar = Seminar::find($id);
        return view('frontend.seminar.seminar-frontend-show', compact('seminar'));
    }
    public function privacy_policy()
    {
        $privacy_policy = HomeContent::where('name', 'privacy_policy')->first();
        return view('home_page.privacy_policy', compact('privacy_policy'));
    }
}

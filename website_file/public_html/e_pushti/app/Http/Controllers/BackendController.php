<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class BackendController extends Controller
{
    public function admin()
    {
        $users = User::all();
        $chapters = Chapter::all();
        $lessons = Lesson::all();
        $quizzes = Quiz::all();
        $totalStudents = User::where('type', 'student')->count();

        $totalTeachers = User::where('type', 'teacher')->count();

        $totalMaleStudents = User::where('type', 'student')
            ->where('gender', 'পুরুষ') // Assuming "পুরুষ" is the value for male
            ->count();

        $totalFemaleStudents = User::where('type', 'student')
            ->where('gender', 'মহিলা') // Assuming "মহিলা" is the value for female
            ->count();
        
        $activeUsersCount = User::all()->filter(function ($user) {
            return Cache::has('user-is-online-' . $user->id);
        })->count();

        $activeGuestsCount = DB::table('sessions')
            ->where('last_activity', '>=', now()->subMinutes(5)->timestamp)
            ->count();

        $students = User::with('result')->where('type', 'student')->orderBy('created_at', 'DESC')->limit(10)->get();

        // Division wise student count
        // Get division-wise student count
        $divisionWiseStudentCount = DB::table('users')
            ->selectRaw('division, COUNT(*) as student_count')
            ->where('type', 'student') // Filter only students
            ->groupBy('division')
            ->get();

            return view('backend.admin', compact(
            'users',
            'chapters',
            'lessons',
            'quizzes',
            'totalStudents',
            'totalTeachers',
            'activeUsersCount',
            'activeGuestsCount',
            'totalMaleStudents',
            'totalFemaleStudents',
            'students',
            'divisionWiseStudentCount'
        ));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\ActivitySheet;
use App\Models\Other;
use App\Models\Svcc;
use App\Models\PrivacyPolicy;
use App\Models\Report;

class ResourceController extends Controller
{
    public function library()
    {
        $sbccs = Svcc::all();
        $activity_sheets = ActivitySheet::all();
        $policys = PrivacyPolicy::all();
        $reports = Report::all();
        $others = Other::all();

        return view('frontend.resource.library', compact('sbccs', 'activity_sheets', 'policys', 'reports', 'others'));
    }

    public function svcc_index()
    {
        $svccs = Svcc::paginate(15);


        return view('frontend.resource.svcc-frontend-index', compact('svccs'));
    }
    public function activity_sheet_index()
    {
        $sl = !is_null(\request()->page) ? (\request()->page - 1) * 20 : 0;
        $activity_sheets = ActivitySheet::paginate(20);
        return view('frontend.resource.activity_sheet-frontend-index', compact('sl', 'activity_sheets'));
    }

    public function others_index()
    {

        $others = Other::all();
        return view('frontend.resource.other-frontend-index', compact('others'));
    }

    public function others_show($id)
    {
        $other = Other::find($id);
        return view('frontend.resource.other-frontend-show', compact('other'));
    }
}

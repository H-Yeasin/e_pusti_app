<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Webinar;
use App\Models\WebinarRegistration;
use App\Models\User;
use Mpdf\Mpdf;


class PdfController extends Controller
{
    public function userPdfReport()
    {
        $users = User::all();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
        ]);


        $fontPath = public_path('fonts/pdf_font.ttf');


        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont = true;
        $mpdf->SetFont('customfont', '', 12);
        $mpdf->fontdata['customfont'] = [
            'R' => $fontPath,
            'useOTL' => 0xFF,
            'useKashida' => 75,
        ];
        
        $html = view('backend.pdf.user-pdf-report', compact('users'))->render();
        return $html;
        $mpdf->WriteHTML($html);

        $mpdf->Output('user-report.pdf', 'I');
    }

    public function chapterPdfReport()
    {
        $chapters = Chapter::all();


        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
        ]);


        $fontPath = public_path('assets/font/solaimanlipi.ttf');


        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont = true;
        $mpdf->SetFont('customfont', '', 12);
        $mpdf->fontdata['customfont'] = [
            'R' => $fontPath,
            'useOTL' => 0xFF,
            'useKashida' => 75,
        ];

        $html = view('backend.pdf.chapter-pdf-report', compact('chapters'))->render();


        $mpdf->WriteHTML($html);

        $mpdf->Output('chapter-report.pdf', 'I');
    }
    
    public function webinarUsersPdfReport($id)
    {
        $webinar = Webinar::find($id);
        $webinar_users = WebinarRegistration::where('webinar_id', $id)->orderByDesc('id')->get();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
        ]);


        $fontPath = public_path('fonts/pdf_font.ttf');


        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont = true;
        $mpdf->SetFont('customfont', '', 12);
        $mpdf->fontdata['customfont'] = [
            'R' => $fontPath,
            'useOTL' => 0xFF,
            'useKashida' => 75,
        ];
        
        $title = $webinar->name;

        $html = view('backend.pdf.webinar-users-pdf-report', compact('webinar_users', 'webinar'))->render();

        $mpdf->WriteHTML($html);

        $mpdf->Output($title.'-registered-users-report.pdf', 'I');
    }


    public function studentPdfCertificate()
    {
        dd('ok');
        $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];
        $path = public_path() . "/assets/font/certificate_name";
// font
        $fontData = [
            'solaimanlipi' => [
                'R' => 'SolaimanLipi.ttf',
                'useOTL' => 0xFF,
            ],
            'name3' => [
                'R' => 'name3.ttf',
            ],
        ];


        $banglaUnicodeRange = '\x{0980}-\x{09FF}';


        if (preg_match("/[$banglaUnicodeRange]/u", auth()->user()->name)) {
            $defaultFont = 'solaimanlipi';
        } else {
            $defaultFont = 'name3';
        }

        $mpdf = new \Mpdf\Mpdf([
            'format' => 'A4',
            'orientation' => 'L',
            'fontDir' => array_merge($fontDirs, [$path]),
            'fontdata' => [
                'solaimanlipi' => [
                    'R' => 'solaimanlipi.ttf',
                ],
                'name3' => [
                    'R' => 'name3.ttf',
                ],
            ],
            'default_font' => $defaultFont,
        ]);

        $html = view('frontend.pdf.student-pdf-certificate')->render();

        $mpdf->WriteHTML($html);

        $mpdf->Output('student-certificate.pdf', 'I');
    }
}
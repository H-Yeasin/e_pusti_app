<?php

namespace App\Http\Controllers;

use App\Models\User;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Csv;
use Illuminate\Http\Response;

class ExcelController extends Controller
{
    public function exportExcel()
    {
        // Create a new Spreadsheet object
        $spreadsheet = new Spreadsheet();

        // Set active sheet and add header row
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'Sl No')
              ->setCellValue('B1', 'User Type')
              ->setCellValue('C1', 'Name')
              ->setCellValue('D1', 'Age')
              ->setCellValue('E1', 'Division')
              ->setCellValue('F1', 'Zila')
              ->setCellValue('G1', 'Upazila')
              ->setCellValue('H1', 'Union')
              ->setCellValue('I1', 'Gender')
              ->setCellValue('J1', 'Email')
              ->setCellValue('K1', 'Phone')
              ->setCellValue('L1', 'Institute')
              ->setCellValue('M1', 'Completed Lesson')
              ->setCellValue('N1', 'Total Mark')
              ->setCellValue('O1', 'Average Mark');

        // Fetch users in chunks to handle large data
        $row = 2; // Start filling data from row 2
        $sl = 1;

        User::chunk(1000, function ($users) use ($sheet, &$row, &$sl) {
            foreach ($users as $user) {
                // Calculate completed lessons and marks
                $completedCourse = \App\Models\Result::where('user_id', $user->id)->count();
                $totalMarks = \App\Models\Result::where('user_id', $user->id)->sum('correct_ans');
                $averageMark = $completedCourse > 0 ? round($totalMarks / $completedCourse, 2) : 0;

                // Add user data to the spreadsheet
                $sheet->setCellValue('A' . $row, $sl++)
                      ->setCellValue('B' . $row, $user->type ?? '')
                      ->setCellValue('C' . $row, $user->name ?? '')
                      ->setCellValue('D' . $row, $user->dob ?? '')
                      ->setCellValue('E' . $row, $user->division ?? '')
                      ->setCellValue('F' . $row, $user->district ?? '')
                      ->setCellValue('G' . $row, $user->sub_district ?? '')
                      ->setCellValue('H' . $row, $user->eunion ?? '')
                      ->setCellValue('I' . $row, $user->gender ?? '')
                      ->setCellValue('J' . $row, $user->email ?? '')
                      ->setCellValue('K' . $row, $user->phone_no ?? '')
                      ->setCellValue('L' . $row, $user->school_name ?? '')
                      ->setCellValue('M' . $row, $completedCourse)
                      ->setCellValue('N' . $row, $totalMarks)
                      ->setCellValue('O' . $row, max($averageMark, 0));

                $row++;
            }
        });

        // Set the writer (Excel or CSV)
        $writer = new Xlsx($spreadsheet);

        // Prepare the response with the Excel file
        $fileName = 'users.xlsx';
        $tempFilePath = storage_path($fileName);
        $writer->save($tempFilePath);

        return response()->download($tempFilePath)->deleteFileAfterSend(true);
    }
}


<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Log;
use PhpOffice\PhpWord\PhpWord;
use Illuminate\Support\Facades\Storage;

class ExportController extends Controller
{
    public function export()
    {
        $logs = Log::all();

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        foreach ($logs as $log) {
            $section->addText("Action : {$log->action}");
            $section->addText("Email : {$log->user_email}");
            $section->addText("Date : {$log->created_at}");
            $section->addTextBreak();
        }

        $filePath = storage_path('app/public/logs.docx');
        $phpWord->save($filePath, 'Word2007');

        return response()->download($filePath)->deleteFileAfterSend();
    }
}

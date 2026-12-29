<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function __invoke(): View
    {
        $studyPrograms = StudyProgram::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('pages.programs.index', compact('studyPrograms'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Product;
use App\Models\Startup;
use App\Models\StudyProgram;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __invoke(): View
    {
        $studyPrograms = StudyProgram::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $facilities = Facility::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->take(6)
            ->get();

        $stats = [
            'startups' => Startup::count(),
            'products' => Product::count(),
            'programs' => StudyProgram::count(),
            'facilities' => Facility::count(),
        ];

        return view('pages.profile', compact('studyPrograms', 'facilities', 'stats'));
    }
}

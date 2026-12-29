<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function __invoke(Request $request): View
    {
        $query = Facility::query()->orderBy('sort_order')->orderBy('id');

        if ($category = trim((string) $request->query('kategori'))) {
            $query->where('category', $category);
        }

        $facilities = $query->paginate(6)->withQueryString();
        $categories = Facility::query()->distinct()->orderBy('category')->pluck('category');

        return view('pages.facilities.index', compact('facilities', 'categories'));
    }
}

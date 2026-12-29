<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Startup;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StartupController extends Controller
{
    public function index(Request $request): View
    {
        $query = Startup::query()->withCount('products')->orderByDesc('is_featured')->orderByDesc('id');

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('founder_team', 'like', "%{$search}%");
            });
        }

        if ($category = trim((string) $request->query('kategori'))) {
            $query->where('category', $category);
        }

        if ($status = trim((string) $request->query('status'))) {
            $query->where('status', $status);
        }

        $startups = $query->paginate(6)->withQueryString();
        $categories = Startup::query()->distinct()->orderBy('category')->pluck('category');
        $statuses = ['Komersial', 'Tahap MVP', 'Inkubasi Awal'];

        $totalStartups = Startup::count();
        $totalProducts = Product::count();

        return view('pages.startups.index', compact(
            'startups',
            'categories',
            'statuses',
            'totalStartups',
            'totalProducts',
        ));
    }

    public function show(Startup $startup): View
    {
        $startup->load(['products' => fn ($query) => $query->orderByDesc('is_featured')->orderBy('name')]);

        $otherStartups = Startup::query()
            ->where('id', '!=', $startup->id)
            ->orderByDesc('is_featured')
            ->take(3)
            ->get();

        return view('pages.startups.show', compact('startup', 'otherStartups'));
    }
}

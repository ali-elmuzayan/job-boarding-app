<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Vacancy;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ExploreController extends Controller
{
    public function index(Request $request): View
    {
        $vacancies = Vacancy::query()
            ->with(['company', 'category'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim((string) $request->input('search'));

                $query->where(function ($builder) use ($search) {
                    $builder->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhereHas('company', function ($company) use ($search) {
                            $company->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->input('category'));
            })
            ->when($request->filled('type'), function ($query) use ($request) {
                $query->where('type', $request->input('type'));
            })
            ->when($request->input('sort') === 'oldest', function ($query) {
                $query->oldest();
            }, function ($query) {
                $query->latest();
            })
            ->paginate(12)
            ->withQueryString();

        return view('explore.index', [
            'vacancies' => $vacancies,
            'categories' => Category::orderBy('name', 'asc')->get(),
            'types' => ['full-time', 'part-time', 'contract', 'hybrid', 'remote'],
            'filters' => [
                'search' => $request->input('search'),
                'category' => $request->input('category'),
                'type' => $request->input('type'),
                'sort' => $request->input('sort', 'latest'),
            ],
        ]);
    }
}

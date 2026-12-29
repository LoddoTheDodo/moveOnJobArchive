<?php

namespace App\Http\Controllers;

use App\elasticsearch\Filter;
use App\elasticsearch\Search;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request, Search $search, Filter $filter)
    {
        $validated = $request->validate([
            'page' => ['sometimes', 'integer', 'min:1'],
        ]);

        $results = $search->getArchivedJobs((int) ($validated['page'] ?? 1), $filter->build($request->only(['q', 'education', 'jobtype', 'area', 'period'])));

        return view('welcome', compact('results'));
    }
}

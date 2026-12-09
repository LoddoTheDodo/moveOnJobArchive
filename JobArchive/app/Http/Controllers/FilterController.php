<?php

namespace App\Http\Controllers;

use App\elasticsearch\Filter;
use Illuminate\Http\Request;
use App\elasticsearch\Search;

class FilterController extends Controller
{
    // Filter laver forespørgslen, Search står for Elasticsearch
    public function index(Request $request, Search $search, Filter $filter)
    {
        // Sidetal fra URL'en, aldrig under 1
        $page = max(1, $request->integer('page', 1));

        // Formularens valg lavet tik Elasticsearch query
        $query = $filter->build($request->only(['q', 'education', 'period']));

        // Firmalisten hentes gennem Search
        $companies = $search->getArchivedJobs($page, $query);

        // Sidelinks bevarer filtrene i URL
        $companies->setPath($request->url())->withQueryString();

        return view('welcome', ['companies' => $companies]);
    }
}

// Martas feedback-
// Elastic search skal gå gennem search client --> get archive jobs
// class filter, maybe inject client?
// Metoder til at build quary
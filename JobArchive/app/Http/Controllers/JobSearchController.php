<?php

namespace App\Http\Controllers;

use App\elasticsearch\Filter;
use App\elasticsearch\Indexer;
use App\elasticsearch\Search;
use Elastic\Elasticsearch\Client;
use Illuminate\Http\Request;

class JobSearchController extends Controller
{
    public function search(Request $request, Client $client, Search $companySearch, Filter $filter)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:200'],
        ]);
        $query = trim($validated['q'] ?? '');
        $results = [];

        $searchQuery = $query === ''
            ? ['match_all' => new \stdClass()]
            : [
                        'multi_match' => [
                            'query' => $query,
                            'fields' => [
                                'title^4',
                                'companyName^2',
                                'extractedContent',
                                'companyPrimaryAddressCity',
                            ],
                            'operator' => 'and',
                        ],
                    ];

        $response = $client->search([
            'index' => Indexer::INDEX_NAME,
            'body' => [
                'size' => 20,
                'query' => $searchQuery,
                'sort' => $query === '' ? [['found' => ['order' => 'desc']]] : [],
            ],
        ])->asArray();

        foreach ($response['hits']['hits'] ?? [] as $hit) {
            $job = $hit['_source'];
            $job['id'] = (string) $hit['_id'];
            $results[] = $job;
        }

        $companies = $companySearch->getArchivedJobs(1, $filter->build($request->only(['q', 'education', 'period'])));

        return view('firms', compact('query', 'results', 'companies'));
    }
}

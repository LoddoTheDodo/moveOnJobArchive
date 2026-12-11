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
            'search' => ['nullable', 'array']
        ]);

        $query = trim($validated['q'] ?? '');
        $should = array_values(array_filter([
            $filter->text($validated['search']['q'] ?? null),
        ]));
        $filters = array_values(array_filter([
            $filter->education($validated['search']['education'] ?? []),
            $filter->period($validated['search']['period'] ?? null),
        ]));

        $results = [];

        $searchQuery = $query === ''
            ? ['match_all' => new \stdClass()]
            : [
                'bool' => [
                    'must' => [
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
                    ],
                    'should' => [],
                    'filter' => $filters
                ]
            ];

        if ($should) {
            $searchQuery['bool']['should'] = $should[0];
            $searchQuery['bool']['minimum_should_match'] = 1;
        }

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

        $companies = $companySearch->getArchivedJobs(1, $filter->build([]));

        return view('firms', compact('query', 'results', 'companies'));
    }
}

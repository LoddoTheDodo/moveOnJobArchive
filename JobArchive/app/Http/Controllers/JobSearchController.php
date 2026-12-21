<?php

namespace App\Http\Controllers;

use App\elasticsearch\Filter;
use App\elasticsearch\Indexer;
use App\elasticsearch\Search;
use Elastic\Elasticsearch\Client;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class JobSearchController extends Controller
{
    public function search(Request $request, Client $client, Search $companySearch, Filter $filter)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:200'],
            'search' => ['nullable', 'array'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $query = trim($validated['q'] ?? '');
        $perPage = 20;
        $page = (int) ($validated['page'] ?? 1);
        $should = array_values(array_filter([
            $filter->text($validated['search']['q'] ?? null),
        ]));
        $filters = array_values(array_filter([
            $filter->categories($validated['search']['education'] ?? []),
            $filter->categories($validated['search']['jobtype'] ?? []),
            $filter->area($validated['search']['area'] ?? []),
            $filter->period($validated['search']['period'] ?? null),
        ]));

        $searchQuery = $query === ''
            ? ['match_all' => new \stdClass]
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
                    'filter' => $filters,
                ],
            ];

        if ($should) {
            $searchQuery['bool']['should'] = $should[0];
            $searchQuery['bool']['minimum_should_match'] = 1;
        }

        $response = $client->search([
            'index' => Indexer::INDEX_NAME,
            'body' => [
                'from' => ($page - 1) * $perPage,
                'size' => $perPage,
                'track_total_hits' => true,
                'query' => $searchQuery,
                'sort' => $query === '' ? [['found' => ['order' => 'desc']]] : [],
            ],
        ])->asArray();

        $jobs = [];
        foreach ($response['hits']['hits'] ?? [] as $hit) {
            $job = $hit['_source'];
            $job['id'] = (string) $hit['_id'];
            $jobs[] = $job;
        }

        $results = (new LengthAwarePaginator(
            $jobs,
            $response['hits']['total']['value'],
            $perPage,
            $page,
            ['path' => $request->url()]
        ))->withQueryString();

        $companies = $companySearch->getArchivedJobs(1, $filter->build([]));

        return view('firms', compact('query', 'results', 'companies'));
    }
}

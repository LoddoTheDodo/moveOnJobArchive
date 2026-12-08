<?php

namespace App\Http\Controllers;

use App\elasticsearch\Indexer;
use App\elasticsearch\Search;
use Elastic\Elasticsearch\Client;
use Illuminate\Http\Request;

class ArchivedJobController extends Controller
{
    public function index(Request $request, Client $client, Search $search)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:200'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ]);
        $query = trim($validated['q'] ?? '');

        if ($query === '') {
            $results = $search->getArchivedJobs((int) ($validated['page'] ?? 1));

            return view('welcome', compact('query', 'results'));
        }

        $response = $client->search([
            'index' => Indexer::INDEX_NAME,
            'body' => [
                'size' => 20,
                'query' => [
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
            ],
        ])->asArray();

        $results = [];
        foreach ($response['hits']['hits'] ?? [] as $hit) {
            $job = $hit['_source'];
            $job['id'] = (string) $hit['_id'];
            $results[] = $job;
        }

        return view('welcome', compact('query', 'results'));
    }

    public function show(string $job, Client $client)
    {
        $jobResponse = $client->search([
            'index' => Indexer::INDEX_NAME,
            'body' => [
                'size' => 1,
                'query' => [
                    'ids' => [
                        'values' => [$job],
                    ],
                ],
            ],
        ])->asArray();

        $jobHit = $jobResponse['hits']['hits'][0] ?? null;
        abort_if($jobHit === null, 404);

        $job = $jobHit['_source'];
        $job['id'] = (string) $jobHit['_id'];

        $recommendationResponse = $client->search([
            'index' => Indexer::INDEX_NAME,
            'body' => [
                'size' => 5,
                'query' => [
                    'bool' => [
                        'must' => [
                            [
                                'more_like_this' => [
                                    'fields' => ['title', 'extractedContent'],
                                    'like' => [
                                        [
                                            '_index' => Indexer::INDEX_NAME,
                                            '_id' => $job['id'],
                                        ],
                                    ],
                                    'min_term_freq' => 1,
                                    'min_doc_freq' => 2,
                                    'max_query_terms' => 25,
                                ],
                            ],
                        ],
                        'must_not' => [
                            [
                                'ids' => [
                                    'values' => [$job['id']],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ])->asArray();

        $recommended = [];
        foreach ($recommendationResponse['hits']['hits'] ?? [] as $hit) {
            $recommendedJob = $hit['_source'];
            $recommendedJob['id'] = (string) $hit['_id'];
            $recommended[] = $recommendedJob;
        }

        return view('jobs.show', compact('job', 'recommended'));
    }
}

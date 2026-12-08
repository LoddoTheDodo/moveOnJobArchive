<?php

namespace App\Http\Controllers;

use App\elasticsearch\Indexer;
use Elastic\Elasticsearch\Client;
use Illuminate\Http\Request;

class JobSearchController extends Controller
{
    public function search(Request $request, Client $client)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:200'],
        ]);
        $query = trim($validated['q'] ?? '');
        $results = [];

        if ($query !== '') {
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

            foreach ($response['hits']['hits'] ?? [] as $hit) {
                $job = $hit['_source'];
                $job['id'] = (string) $hit['_id'];
                $results[] = $job;
            }
        }

        return view('jobs.search', compact('query', 'results'));
    }
}

<?php

namespace App\elasticsearch;

use Elastic\Elasticsearch\Client;
use Illuminate\Pagination\LengthAwarePaginator;

class Search {
    public function __construct(private Client $client) {}

    public function getArchivedJobs(int $iPage) {

        $I_PER_PAGE = 20;
        $I_MAX_BUCKETS = 20000;

        $aSearchQuery = [
            "index" => "archived_jobs",
            "body" => [
                "from" => ($iPage - 1) * $I_PER_PAGE,
                "size" => 0,
                "query" => ['match_all' => new \stdClass()],
                "aggregations" => [
                    "companies" => [
                        "terms" => [
                            "field" => "companyId",
                            "size" => $I_MAX_BUCKETS
                        ],
                        "aggregations" => [
                            "hits" => [
                                "top_hits" => [
                                    "_source" => [
                                        "companyName",
                                        "companyUrl",
                                        "companyUnsolicitedApplications",
                                        "companyPrimaryAddress",
                                        "companyPrimaryAddressZip",
                                        "companyPrimaryAddressCity",
                                    ],
                                    "size" => 1
                                ]
                            ],
                            "jobs_dates" => [
                                "date_histogram" => [
                                    "field" => "found",
                                    'calendar_interval' => 'day',
                                    'format' => 'yyyy-MM-dd',
                                    'min_doc_count' => 1,
                                ]
                            ],
                            "sorted_buckets" => [
                                "bucket_sort" => [
                                    "sort" => ["_count" => "desc"],
                                    "from" => ($iPage - 1) * $I_PER_PAGE,
                                    "size" => $I_PER_PAGE
                                ]
                            ]
                        ]
                    ],
                    "bucket_count" => [
                        'cardinality' => ['field' => 'companyName.raw'],
                    ]
                ]
            ]
        ];

        $aResponse = $this->client->search($aSearchQuery);

        $buckets = collect($aResponse["aggregations"]["companies"]["buckets"]);

        return new LengthAwarePaginator($buckets, $aResponse['aggregations']['bucket_count']['value'], $I_PER_PAGE, $iPage);
    }

}

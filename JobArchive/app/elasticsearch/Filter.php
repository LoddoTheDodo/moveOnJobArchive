<?php
namespace App\elasticsearch;
// Bygger  forespørgslen. Går gennem search.php
class Filter
{
    // Valg i periode
    private const PERIODS = [
        '1' => 'now-1y/d',
        '2' => 'now-2y/d',
        '3' => 'now-3y/d',
        '5' => 'now-5y/d',
    ];
    // Periode når intet er valgt, og nøglen for hele arkivet
    private const DEFAULT_PERIOD = '1';
    private const ALL_PERIODS = 'all';
    private const AREAS = [
        'Storkøbenhavn' => ['minLat' => 55.55, 'maxLat' => 55.85, 'minLon' => 12.15, 'maxLon' => 12.80],
        'Nordsjælland' => ['minLat' => 55.75, 'maxLat' => 56.13, 'minLon' => 11.85, 'maxLon' => 12.62],
        'Østsjælland' => ['minLat' => 55.20, 'maxLat' => 55.75, 'minLon' => 11.85, 'maxLon' => 12.47],
        'Vestsjælland' => ['minLat' => 55.20, 'maxLat' => 56.02, 'minLon' => 10.85, 'maxLon' => 11.90],
        'Sydsjælland & Øer' => ['minLat' => 54.55, 'maxLat' => 55.40, 'minLon' => 10.95, 'maxLon' => 12.56],
        'Fyn' => ['minLat' => 54.72, 'maxLat' => 55.63, 'minLon' => 9.68,  'maxLon' => 10.98],
        'Sønderjylland' => ['minLat' => 54.80, 'maxLat' => 55.45, 'minLon' => 8.40,  'maxLon' => 10.10],
        'Sydvestjylland (Esbjerg)' => ['minLat' => 55.30, 'maxLat' => 55.82, 'minLon' => 8.07,  'maxLon' => 9.30],
        'Vestjylland' => ['minLat' => 55.80, 'maxLat' => 56.72, 'minLon' => 8.09,  'maxLon' => 9.05],
        'Sydøstjylland' => ['minLat' => 55.40, 'maxLat' => 56.00, 'minLon' => 8.90,  'maxLon' => 10.15],
        'Midtjylland' => ['minLat' => 55.95, 'maxLat' => 56.86, 'minLon' => 8.60,  'maxLon' => 9.90],
        'Østjylland (Aarhus)' => ['minLat' => 55.75, 'maxLat' => 56.75, 'minLon' => 9.75,  'maxLon' => 11.70],
        'Nordjylland' => ['minLat' => 56.55, 'maxLat' => 57.76, 'minLon' => 8.20,  'maxLon' => 11.20],
        'Bornholm' => ['minLat' => 54.98, 'maxLat' => 55.33, 'minLon' => 14.68, 'maxLon' => 15.20],
        'Øresundsregionen' => ['minLat' => 55.33, 'maxLat' => 56.52, 'minLon' => 12.00, 'maxLon' => 14.60],
        'Grønland & Færøerne' => ['minLat' => 59.70, 'maxLat' => 83.70, 'minLon' => -73.10, 'maxLon' => -6.20],
        'Udlandet (Sverige)' => ['minLat' => 55.33, 'maxLat' => 69.07, 'minLon' => 10.95, 'maxLon' => 24.17],
        'Udlandet (Norge)' => ['minLat' => 57.95, 'maxLat' => 71.20, 'minLon' => 4.50,  'maxLon' => 31.20],
        'Udlandet (øvrige)' => ['minLat' => -90.0, 'maxLat' => 90.0, 'minLon' => -180.0, 'maxLon' => 180.0],
    ];

    // Samler filtrene forespørgsel til Search
    public function build(array $input): array
    {
        // Krav der påvirker rækkefølge
        $must = array_values(array_filter([
            $this->text($input['q'] ?? null),
        ]));

        $should = array_key_exists("q", $input) ? [
            'match' => ['extractedContent' => trim($input['q'])]
        ] : null;

        // Krav uddannelse, periode sorter
        $filter = array_values(array_filter([
            $this->categories($input['education'] ?? []),
            $this->categories($input['jobtype'] ?? []),
            $this->area($input['area'] ?? []),
            $this->period($input['period'] ?? null),
        ]));

        // Ingen valg = vis alt
        if (!$must && !$filter) {
            return ['match_all' => new \stdClass()];
        }

        $elasticQuery = ['bool' => [
            'must' => $must ?: [['match_all' => new \stdClass()]],
            'filter' => $filter,
        ]];

        if ($should) {
            $elasticQuery["bool"]["should"] = $should;
        }

        return $elasticQuery;
    }

    // Søgeord "citat" giver frase søgning
    public function text(mixed $text): ?array
    {
        $text = is_string($text) ? trim($text) : '';

        if ($text === '') {
            return null;
        }

        return ['simple_query_string' => [
            'query' => $text,
            'fields' => ['title'],
        ]];
    }

    // Uddannelse job eller job types med valgte kategori(er)
    public function categories(mixed $labels): ?array
    {
        $labels = array_values(array_filter(
            (array) $labels,
            fn ($label) => is_string($label) && $label !== ''
        ));

        if (!$labels) {
            return null;
        }

        return ['nested' => [
            'path' => 'categories',
            'query' => ['terms' => ['categories.title' => $labels]],
        ]];
    }

    // område
    public function area(mixed $areas): ?array {

        $areas = array_values(array_filter(
            (array) $areas,
            fn ($area) => is_string($area) && isset(self::AREAS[$area])
        ));

        if (!$areas) {
            return null;
        }

        $bboxes = array_map(fn ($area) => self::AREAS[$area], $areas);

        $minLon = min(array_map(fn ($box) => $box["minLon"], $bboxes));
        $maxLon = max(array_map(fn ($box) => $box["maxLon"], $bboxes));
        $minLat = min(array_map(fn ($box) => $box["minLat"], $bboxes));
        $maxLat = max(array_map(fn ($box) => $box["maxLat"], $bboxes));

        return ["bool" => [
            "must" => [
                ["range" => [
                    "companyLon" => [
                        "gte" => $minLon, "lte" => $maxLon
                    ]
                ]],
                ["range" => [
                    "companyLat" => [
                        "gte" => $minLat, "lte" => $maxLat
                    ]
                ]],
            ]
        ]];
    }

    // Periode kun jobs indenfor valgt tid
    public function period(mixed $period): ?array
    {
        // Hele arkivet ingen tidsgrænse
        if ($period === self::ALL_PERIODS) {
            return null;
        }

        // Intet eller ugyldigt valg: seneste år
        if (!is_string($period) || !isset(self::PERIODS[$period])) {
            $period = self::DEFAULT_PERIOD;
        }

        return ['range' => ['found' => ['gte' => self::PERIODS[$period]]]];
    }
}

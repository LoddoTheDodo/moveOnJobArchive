<?php

namespace App\elasticsearch;

// Bygger  forespørgslen. Går gennem search.php
class Filter
{
    // Felter, søgeordet leder
    private const TEXT_FIELDS = ['title^2', 'extractedContent', 'jobData.resume'];

    // Valg i periode
    private const PERIODS = [
        '1' => 'now-1y/d',
        '2' => 'now-2y/d',
        '3' => 'now-3y/d',
        '5' => 'now-5y/d',
    ];

    // Samler filtrene forespørgsel til Search
    public function build(array $input): array
    {
        // Krav der påvirker rækkefølge
        $must = array_values(array_filter([
            $this->text($input['q'] ?? null),
        ]));

        // Krav uddannelse, periode sorter
        $filter = array_values(array_filter([
            $this->categories($input['education'] ?? []),
            $this->categories($input['jobtype'] ?? []),
            $this->period($input['period'] ?? null),
        ]));

        // Ingen valg = vis alt
        if (!$must && !$filter) {
            return ['match_all' => new \stdClass()];
        }

        return ['bool' => [
            'must' => $must ?: [['match_all' => new \stdClass()]],
            'filter' => $filter,
        ]];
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
            'fields' => self::TEXT_FIELDS,
            'default_operator' => 'and',
        ]];
    }

    // Uddannelse job med valgte kategori(er)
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

    // Periode kun jobs indenfor valgt tid
    public function period(mixed $period): ?array
    {
        if (!is_string($period) || !isset(self::PERIODS[$period])) {
            return null;
        }

        return ['range' => ['found' => ['gte' => self::PERIODS[$period]]]];
    }
}

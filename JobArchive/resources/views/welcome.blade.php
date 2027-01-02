@use('Maantje\Charts\Chart')
@use('Maantje\Charts\Line\Line')
@use('Maantje\Charts\Line\Lines')
@use('Maantje\Charts\Line\Point')
@use('Maantje\Charts\XAxis')
@use('Maantje\Charts\YAxis')
@use('Maantje\Charts\Formatter')
@use('Maantje\Charts\Grid')
@use('Maantje\Charts\Annotations\XAxis\XAxisLineAnnotation')

@php
    $filters = [
        [
            'label' => 'Din uddannelse',
            'name' => 'education',
            'type' => 'checkbox',
            'options' => [
                'Administration',
                'Anlæg, Byggeri & Konstruktion',
                'Arkitektur, Kunst & Design',
                'Elektro & Telekommunikation',
                'Fødevarer & Veterinær',
                'Human Resources',
                'Humaniora',
                'IT',
                'Jura',
                'Kemi, Biotek & Materialer',
                'Klima, Miljø & Energi',
                'Landbrug & Natur',
                'Marketing & Business',
                'Maskin & Design',
                'Matematik, Fysik & Nano',
                'Medicinal & Sundhed',
                'Naturvidenskab',
                'Organisation & Ledelse',
                'Produktion, Logistik & Transport',
                'Samfundsvidenskab',
                'Sprog, Media & Kommunikation',
                'Teknik & Teknologi',
                'Undervisning & Pædagogik',
                'Økonomi & Revision',
            ],
        ],
        [
            'label' => 'Ønsket jobtype',
            'name' => 'jobtype',
            'type' => 'checkbox',
            'options' => [
                'Fuldtidsjob',
                'Graduate/trainee',
                'Deltidsjob',
                'Vikariat',
                'Ph.d. & Postdoc',
                'Freelance',
                'Iværksætterprojekt',
                'Studiejob',
                'Studieprojekt/speciale',
                'Praktikplads',
                'Event',
            ],
        ],
        [
            'label' => 'I området',
            'name' => 'area',
            'type' => 'checkbox',
            'options' => [
                'Storkøbenhavn',
                'Nordsjælland',
                'Østsjælland',
                'Vestsjælland',
                'Sydsjælland & Øer',
                'Fyn',
                'Sønderjylland',
                'Sydvestjylland (Esbjerg)',
                'Vestjylland',
                'Sydøstjylland',
                'Midtjylland',
                'Østjylland (Aarhus)',
                'Nordjylland',
                'Bornholm',
                'Øresundsregionen',
                'Grønland & Færøerne',
                'Udlandet (Sverige)',
                'Udlandet (Norge)',
                'Udlandet (øvrige)',
            ],
        ],
        [
            'label' => 'Søgeperiode',
            'name' => 'period',
            'type' => 'radio',
            'default' => '1',
            'options' => [
                '1' => 'Seneste år',
                '2' => 'Seneste 2 år',
                '3' => 'Seneste 3 år',
                '5' => 'Seneste 5 år',
                'all' => 'Hele arkivet',
            ],
        ],
    ];

    $groupNames = ['education' => 'Uddannelse', 'jobtype' => 'Jobtype', 'area' => 'Område', 'period' => 'Periode'];

    $query = request()->query();
    unset($query['page']);

    $without = function (array $params, string $name, ?string $value = null) {
        if ($value === null) {
            unset($params[$name]);
        } elseif (isset($params[$name]) && is_array($params[$name])) {
            $params[$name] = array_values(array_diff($params[$name], [$value]));

            if (!$params[$name]) {
                unset($params[$name]);
            }
        }

        return route('home', $params);
    };

    $chips = [];

    $searchText = request('q');

    if (is_string($searchText) && trim($searchText) !== '') {
        $chips[] = ['group' => 'Søgeord', 'label' => trim($searchText), 'url' => $without($query, 'q')];
    }

    foreach ($filters as $filter) {
        if ($filter['type'] === 'checkbox') {
            $chosenValues = array_filter((array) request($filter['name'], []), 'is_string');

            foreach (array_intersect($chosenValues, $filter['options']) as $value) {
                $chips[] = ['group' => $groupNames[$filter['name']], 'label' => $value, 'url' => $without($query, $filter['name'], $value)];
            }
        } else {
            $chosen = request($filter['name']);
            $chosen = is_string($chosen) && isset($filter['options'][$chosen]) ? $chosen : $filter['default'];

            $chips[] = [
                'group' => $groupNames[$filter['name']],
                'label' => $filter['options'][$chosen],
                'url' => (string) $chosen === (string) $filter['default'] ? null : $without($query, $filter['name']),
            ];
        }
    }

    $removable = collect($chips)->whereNotNull('url');
@endphp

<x-site title="Jobarkiv">
    <section class="bg-white border-bottom py-5">
        <div class="container" style="max-width: 900px;">
            <div class="text-center mb-4">
                <h1 class="fw-bold text-uppercase mb-3">Jobarkiv</h1>
                <p class="text-muted mb-0">
                    Søg relevante stillinger i vores arkiv og se trend i virksomheders jobhistorik.
                </p>
            </div>

            <h2 class="h4 text-center fw-normal mb-3">Søgning og filtering</h2>

            <form id="filter-form" method="GET" action="{{ route('home') }}#resultater">
                <div class="row g-3 mb-4">
                    @foreach ($filters as $filter)
                        @php
                            $selected = array_map('strval', array_filter((array) request($filter['name'], []), 'is_scalar'));
                            $buttonLabel = $filter['label'];

                            if ($filter['type'] === 'checkbox') {
                                $selected = array_values(array_intersect($selected, $filter['options']));
                                $isActive = count($selected) > 0;
                            } else {
                                $chosen = request($filter['name']);
                                $chosen = is_string($chosen) && isset($filter['options'][$chosen]) ? $chosen : ($filter['default'] ?? '');
                                $selected = [(string) $chosen];
                                $buttonLabel = $filter['options'][$chosen] ?? $filter['label'];
                                $isActive = (string) $chosen !== (string) ($filter['default'] ?? '');
                            }

                            $buttonTitle = $buttonLabel === $filter['label'] ? $filter['label'] : $filter['label'] . ': ' . $buttonLabel;
                        @endphp
                        <div class="col-6 col-md-3">
                            <div class="dropdown" data-default="{{ $filter['default'] ?? '' }}">
                                <button type="button" class="filter-btn btn btn-jobbank-green rounded-pill w-100 dropdown-toggle d-flex align-items-center justify-content-center gap-2 {{ $isActive ? 'is-active' : '' }}" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" title="{{ $buttonTitle }}">
                                    <span class="text-truncate" style="min-width: 0;" data-button-label>{{ $buttonLabel }}</span>
                                    @if ($filter['type'] === 'checkbox')
                                        <span class="badge rounded-pill bg-dark flex-shrink-0 {{ count($selected) ? '' : 'd-none' }}" data-filter-count="{{ $filter['name'] }}">{{ count($selected) }}</span>
                                    @endif
                                </button>
                                <ul class="dropdown-menu w-100 p-2" style="max-height: 320px; overflow-y: auto;">
                                    @foreach ($filter['options'] as $key => $label)
                                        @php
                                            $value = array_is_list($filter['options']) ? $label : $key
                                        @endphp
                                        <li>
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="{{ $filter['type'] }}"
                                                    name="{{ $filter['name'] }}{{ $filter['type'] === 'checkbox' ? '[]' : '' }}"
                                                    value="{{ $value }}"
                                                    id="{{ $filter['name'] }}-{{ $loop->index }}"
                                                    @checked(in_array((string) $value, $selected))
                                                >
                                                <label class="form-check-label small" for="{{ $filter['name'] }}-{{ $loop->index }}">
                                                    {{ $label }}
                                                </label>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="row g-3 align-items-center">
                    <div class="col-md-4 small text-muted">
                        Søg efter jobtitel, virksomhed eller ord fra jobannoncen.
                    </div>
                    <div class="col-md-8">
                        <div class="d-flex gap-3">
                            <input type="text" name="q" value="{{ request('q') }}" class="form-control rounded-pill border-success-subtle" placeholder="Søgeord til at indsnævre resultatet" aria-label="Søgeord">
                            <button type="submit" id="filter-submit" class="btn btn-jobbank-green rounded-pill px-4 flex-shrink-0" style="min-width: 7rem;">Søg</button>
                        </div>
                    </div>
                </div>
                <div id="filter-hint" class="small text-warning-emphasis text-center mt-2 invisible" role="status">
                    Du har ændret filtre. Tryk Søg for at opdatere resultaterne.
                </div>
            </form>
        </div>
    </section>

    <main id="resultater" class="container py-5" style="max-width: 780px; scroll-margin-top: 1rem;" aria-live="polite">
        <div class="results-bar {{ request()->query() ? 'results-flash' : '' }} rounded-3 border p-3 mb-4" style="background-color: #fff;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    @if ($results->count())
                        <strong>{{ number_format($results->total(), 0, ',', '.') }}</strong> firmaer
                        <span class="text-muted small">· viser {{ $results->firstItem() }}–{{ $results->lastItem() }}</span>
                    @else
                        <strong>Ingen firmaer</strong>
                    @endif
                </div>
                @if ($removable->isNotEmpty())
                    <a href="{{ route('home') }}#resultater" class="small">Ryd alle filtre</a>
                @endif
            </div>
            <div class="d-flex flex-wrap gap-2 mt-2">
                @foreach ($chips as $chip)
                    <span class="badge rounded-pill text-bg-light border d-inline-flex align-items-center gap-1 fw-normal">
                        <span class="text-muted">{{ $chip['group'] }}:</span> {{ $chip['label'] }}
                        @if ($chip['url'])
                            <a href="{{ $chip['url'] }}#resultater" class="text-decoration-none text-dark ms-1" aria-label="Fjern {{ $chip['label'] }}">&times;</a>
                        @endif
                    </span>
                @endforeach
            </div>
        </div>

        <div class="d-flex flex-column gap-4">
            @forelse ($results as $result)
                @php
                    // graph data
                    $selectedPeriod = request("period");
                    $selectedPeriod = is_string($selectedPeriod) ? $selectedPeriod : "";

                    $aPeriods = [
                        "1" => "-1 year",
                        "2" => "-2 years",
                        "3" => "-3 years",
                        "5" => "-5 years"
                    ];

                    if ($selectedPeriod === "all") {
                        $sStart = "0000-00-00";
                    } else {
                        $dStartDate = new DateTime();
                        $dStartDate->modify($aPeriods[$selectedPeriod] ?? $aPeriods["1"]);
                        $sStart = $dStartDate->format("Y-m-d");
                    }

                    $sEnd = date("Y-m-d");

                    $aLines = [];
                    $aDates = [];
                    $iMaxJobs = 1;

                    foreach($result["jobs_dates"]["buckets"] as $aJob) {
                        $sDate = $aJob["key_as_string"];

                        if ($sDate >= $sStart && $sDate <= $sEnd) {
                            $oPoint = new Point(x: count($aLines), y: $aJob['doc_count']);
                            array_push($aLines, $oPoint);
                            array_push($aDates, $sDate);
                            $iMaxJobs = max($iMaxJobs, $aJob["doc_count"]);
                        }
                    }

                    $iGridLines = min(3, $iMaxJobs);
                    $iYAxisMax = (int) ceil($iMaxJobs / $iGridLines) * $iGridLines;
                    $iLastX = max(1, count($aLines) - 1);

                    $oChart = new Chart(
                        width: 400,
                        height: 80,
                        topMargin: 0,
                        bottomMargin: 0,
                        leftMargin: 0,
                        rightMargin: 0,
                        viewBox: "-10 -5 500 115",
                        background: "none",
                        grid: new Grid(lines: $iGridLines),
                        xAxis: new XAxis(color: "#F8F9FA", maxValue: count($aLines), annotations: [
                            new XAxisLineAnnotation(x: 0, color: "transparent", label: $aDates[0] ?? "", labelColor: "#6C757D", labelOffsetX: -40, textTopMargin: 45),
                            new XAxisLineAnnotation(x: $iLastX, color: "transparent", label: $aDates[$iLastX] ?? "", labelColor: "#6C757D", labelOffsetX: -40, textTopMargin: 45)
                        ]),
                        yAxis: new YAxis(fontSize: 14, color: "#6C757D", title: "antal jobs", maxValue: $iYAxisMax),
                        series: [
                            new Lines(
                                lines: [
                                    new Line(
                                        size: 2,
                                        points: $aLines,
                                        color: "#88aa2b",
                                        curve: 2
                                    )
                                ]
                            )
                        ]
                    );

                    // company initials

                    $sCompany = $result["hits"]["hits"]["hits"][0]["_source"]['companyName'] ?? 'Ukendt Virksomhed';
                    preg_match_all('/\b\w+\b/iu', $sCompany, $matches);
                    $sInitials = mb_substr($matches[0][0], 0, 1);
                    if (isset($matches[0][1])) {
                        $sInitials .= mb_substr($matches[0][1], 0, 1);
                    }
                @endphp
                <div class="card border-0 shadow-sm overflow-hidden">
                    <div class="card-body p-4">
                        <div class="row align-items-center mb-4">
                            <div class="col-sm-5">
                                <span class="recommended-company-mark">{{ $sInitials }}</span>
                            </div>
                            <div class="col-sm-7 text-sm-end">
                                <h3 class="h5 fw-bold mb-0">{{ data_get($result, 'hits.hits.hits.0._source.companyName', 'Ukendt firma') }}</h3>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-sm-5">
                                <div class="jobs-stat-box h-100 d-flex flex-column justify-content-center">
                                    <div>{{ $result['doc_count'] }} inaktive jobs</div>
                                </div>
                            </div>
                            <div class="col-sm-7">
                                <div class="p-3 rounded bg-light border h-100">
                                    <div class="small text-uppercase text-muted fw-semibold mb-2">Trend i jobhistorik</div>
                                    <div class="chart-container rounded w-100">
                                        @php
                                            if (count($aDates) > 1) {
                                                echo $oChart->render();
                                            } elseif (count($aDates) === 1) {
                                                echo "1 job den {$aDates[0]}";
                                            } else {
                                                echo "Ingen jobs i perioden";
                                            }
                                        @endphp
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-center align-items-center gap-2">
                            <a href="{{ route('firms', ['q' => data_get($result, 'hits.hits.hits.0._source.companyName'), "search" => request(['education', 'jobtype', 'area', 'period', 'q'])]) }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Se alle jobs</a>
                            <span class="small text-muted">eller</span>
                            <a href="#" class="btn btn-jobbank-green btn-sm rounded-pill px-3">Ansøg uopfordret</a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">Ingen firmaer matcher din søgning.</p>
            @endforelse

            @if ($results->hasPages())
                <div class="d-flex justify-content-center">
                    {{ $results->fragment('resultater')->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </main>

<style>
        .filter-btn.is-active { box-shadow: 0 0 0 3px rgba(31, 41, 51, .45); }
        #resultater { transition: opacity .15s; }
        #resultater.is-loading { opacity: .45; pointer-events: none; }
        @keyframes results-flash { from { background-color: #fff3cd; } to { background-color: #fff; } }
        .results-flash { animation: results-flash 1.8s ease-out; }
        @media (prefers-reduced-motion: reduce) { .results-flash { animation: none; } }
    </style>

    <script>
        (function () {
            var form = document.getElementById('filter-form');
            var results = document.getElementById('resultater');
            var submit = document.getElementById('filter-submit');
            var hint = document.getElementById('filter-hint');

            if (!form || !submit) {
                return;
            }

            var submitText = submit.textContent;
            var applied = new URLSearchParams(new FormData(form)).toString();

            function refresh() {
                form.querySelectorAll('[data-filter-count]').forEach(function (badge) {
                    var count = form.querySelectorAll('input[name="' + badge.dataset.filterCount + '[]"]:checked').length;

                    badge.textContent = count;
                    badge.classList.toggle('d-none', count === 0);
                    badge.closest('button').classList.toggle('is-active', count > 0);
                });

                form.querySelectorAll('input[type="radio"]:checked').forEach(function (radio) {
                    var dropdown = radio.closest('.dropdown');

                    dropdown.querySelector('[data-button-label]').textContent = radio.nextElementSibling.textContent.trim();
                    dropdown.querySelector('button').classList.toggle('is-active', radio.value !== dropdown.dataset.default);
                });

                var changed = new URLSearchParams(new FormData(form)).toString() !== applied;

                hint.classList.toggle('invisible', !changed);
                submit.classList.toggle('btn-dark', changed);
                submit.classList.toggle('btn-jobbank-green', !changed);
            }

            form.addEventListener('input', refresh);
            form.addEventListener('change', refresh);

            form.addEventListener('submit', function () {
                submit.disabled = true;
                submit.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Søger';
                results.classList.add('is-loading');
                results.setAttribute('aria-busy', 'true');
            });

            window.addEventListener('pageshow', function (event) {
                if (event.persisted) {
                    submit.disabled = false;
                    submit.textContent = submitText;
                    results.classList.remove('is-loading');
                    results.removeAttribute('aria-busy');
                    refresh();
                }
            });
        })();
    </script>

</x-site>

@use('Maantje\Charts\Chart')
@use('Maantje\Charts\Line\Line')
@use('Maantje\Charts\Line\Lines')
@use('Maantje\Charts\Line\Point')
@use('Maantje\Charts\XAxis')
@use('Maantje\Charts\YAxis')
@use('Maantje\Charts\Formatter')
@use('Maantje\Charts\Grid')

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
            'options' => [
                '' => 'Alle perioder',
                '1' => 'Seneste år',
                '2' => 'Seneste 2 år',
                '3' => 'Seneste 3 år',
                '5' => 'Seneste 5 år',
            ],
        ],
    ];
@endphp

<x-site title="Jobarkiv">
    <section class="bg-white border-bottom py-5">
        <div class="container" style="max-width: 900px;">
            <div class="text-center mb-4">
                <h1 class="fw-bold text-uppercase mb-3">Jobarkiv</h1>
                <p class="text-muted mb-0">
                    Find inaktive jobs og find ud af, hvis virksomheder accepterer uopfordret ansøgning.
                    Gem firma, søg relevante stillinger op til 5 år tilbage og se trend i jobhistorik.
                </p>
            </div>

            <h2 class="h4 text-center fw-normal mb-3">Søgning og filtering</h2>

            <form method="GET" action="{{ route('home') }}">
                <div class="row g-3 mb-4">
                    @foreach ($filters as $filter)
                        <div class="col-6 col-md-3">
                            <div class="dropdown">
                                <button type="button" class="btn btn-jobbank-green rounded-pill w-100 dropdown-toggle" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                                    {{ $filter['label'] }}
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
                                                    @checked(in_array((string) $value, (array) request($filter['name'], [])))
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
                            <button type="submit" class="btn btn-jobbank-green rounded-pill px-4 flex-shrink-0">Søg</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <main class="container py-5" style="max-width: 780px;">
        <div class="d-flex flex-column gap-4">
            @forelse ($results as $result)
                @php
                    // // company data
                    // $companyInfo = $result["hits"]["hits"]["hits"][0]["_source"];

                    // graph data
                    $selectedPeriod = request("period");

                    $aPeriods = [
                        "Seneste år" => ["modify" => "-1 year", "max_value" => 366],
                        "Seneste 2 år" => ["modify" => "-2 years", "max_value" => 731],
                        "Seneste 3 år" => ["modify" => "-3 years", "max_value" => 1096],
                        "Seneste 4 år" => ["modify" => "-4 years", "max_value" => 1461],
                        "Seneste 5 år" => ["modify" => "-5 years", "max_value" => 1827]
                    ];

                    $dStartDate = new DateTime();
                    $dStartDate->modify($aPeriods[$selectedPeriod]["modify"] ?? $aPeriods["Seneste 5 år"]["modify"]);

                    $dEndDate = new DateTime();

                    $iInterval = new DateInterval('P1D');

                    $pPeriod = new DatePeriod($dStartDate, $iInterval, $dEndDate);

                    $aJobDates = array_map(fn ($aJob) => $aJob["key_as_string"], $result["jobs_dates"]["buckets"]);

                    $aLines = [];

                    foreach($pPeriod as $iIndex => $dDate) {
                        $sDate = $dDate->format('Y-m-d');
                        $sJobDate = array_search($sDate, $aJobDates);

                        if ($sJobDate) {
                            $oPoint = new Point(x: $iIndex, y: $result["jobs_dates"]["buckets"][$sJobDate]['doc_count']);
                        } else {
                            $oPoint = new Point(x: $iIndex, y: 0);
                        }
                        array_push($aLines, $oPoint);
                    }

                    $oChart = new Chart(
                        width: 370,
                        height: 64,
                        topMargin: 0,
                        bottomMargin: 0,
                        leftMargin: 0,
                        rightMargin: 0,
                        grid: new Grid(thickness: 0),
                        background: "none",
                        xAxis: new XAxis(formatter: Formatter::hidden(), color: "#F8F9FA", maxValue: $aPeriods[$selectedPeriod]["max_value"] ?? $aPeriods["Seneste 5 år"]["max_value"]),
                        yAxis: new YAxis(formatter: Formatter::hidden()),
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
                    )
                @endphp
                <div class="card border-0 shadow-sm overflow-hidden">
                    <div class="card-body p-4">
                        <div class="row align-items-center mb-4">
                            <div class="col-sm-5">
                                <div class="bg-black" style="width: 120px; height: 40px;"></div>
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
                                            echo $oChart->render();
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
                    {{ $results->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </main>

</x-site>

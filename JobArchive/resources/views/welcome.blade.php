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
                        "Seneste år" => "-1 year",
                        "Seneste 2 år" => "-2 years",
                        "Seneste 3 år" => "-3 years",
                        "Seneste 4 år" => "-4 years",
                        "Seneste 5 år" => "-5 years"
                    ];

                    $dStartDate = new DateTime();
                    $dStartDate->modify($aPeriods[$selectedPeriod] ?? $aPeriods["Seneste 5 år"]);

                    $sStart = $dStartDate->format("Y-m-d");
                    $sEnd = date("Y-m-d");

                    $aLines = [];
                    $aDates = [];

                    foreach($result["jobs_dates"]["buckets"] as $aJob) {
                        $sDate = $aJob["key_as_string"];

                        if ($sDate >= $sStart && $sDate <= $sEnd) {
                            $oPoint = new Point(x: count($aLines), y: $aJob['doc_count']);
                            array_push($aLines, $oPoint);
                            array_push($aDates, $sDate);
                        }
                    }

                    $oChart = new Chart(
                        width: 400,
                        height: 80,
                        topMargin: 0,
                        bottomMargin: 0,
                        leftMargin: 0,
                        rightMargin: 0,
                        viewBox: "-10 -5 500 115",
                        background: "none",
                        grid: new Grid(lines: 4),
                        xAxis: new XAxis(color: "#F8F9FA", maxValue: count($aLines), annotations: [
                            new XAxisLineAnnotation(x: 1, color: "transparent", label: $aDates[0], labelColor: "#6C757D", labelOffsetX: -40, textTopMargin: 45),
                            new XAxisLineAnnotation(x: count($aLines), color: "transparent", label: $aDates[count($aLines) - 1], labelColor: "#6C757D", labelOffsetX: -40, textTopMargin: 45)
                        ]),
                        yAxis: new YAxis(fontSize: 13, color: "#6C757D"),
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
                                            if (count($aDates) > 1) {
                                                echo $oChart->render();
                                            } else {
                                                echo "1 job den {$aDates[0]}";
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
                    {{ $results->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </main>

</x-site>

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
                'Seneste år',
                'Seneste 2 år',
                'Seneste 3 år',
                'Seneste 5 år',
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

            <form method="GET" action="#">
                <div class="row g-3 mb-4">
                    @foreach ($filters as $filter)
                        <div class="col-6 col-md-3">
                            <div class="dropdown">
                                <button type="button" class="btn btn-jobbank-green rounded-pill w-100 dropdown-toggle" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                                    {{ $filter['label'] }}
                                </button>
                                <ul class="dropdown-menu w-100 p-2" style="max-height: 320px; overflow-y: auto;">
                                    @foreach ($filter['options'] as $option)
                                        <li>
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="{{ $filter['type'] }}"
                                                    name="{{ $filter['name'] }}{{ $filter['type'] === 'checkbox' ? '[]' : '' }}"
                                                    value="{{ $option }}"
                                                    id="{{ $filter['name'] }}-{{ $loop->index }}"
                                                    @checked(in_array($option, (array) request($filter['name'], [])))
                                                >
                                                <label class="form-check-label small" for="{{ $filter['name'] }}-{{ $loop->index }}">
                                                    {{ $option }}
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
                    <form class="d-flex gap-2" method="GET" action="{{ route('home') }}">
                        <input
                            type="text"
                            name="q"
                            class="form-control"
                            value="{{ $query }}"
                            placeholder="Søgeord til at indsnævre resultatet"
                            aria-label="Søgeord"
                        >
                        <button type="submit" class="btn btn-dark px-3" aria-label="Søg">
                            Søg
                        </button>
                    </form>
                <div class="row g-3 align-items-center">
                    <div class="col-md-4 small text-muted">
                        Ord, som skal indgå i søgningen. Brug gåseøjne til et udtryk, fx "digital marketing".
                    </div>
                    <div class="col-md-8">
                        <div class="d-flex gap-3">
                            <input type="text" name="q" value="{{ request('q') }}" class="form-control rounded-pill border-success-subtle" placeholder="Søgeord til at indsnævre resultatet">
                            <button type="submit" class="btn btn-dark rounded-circle flex-shrink-0" style="width: 44px; height: 44px;" aria-label="Søg">
                                <svg width="14" height="14" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    @if ($query !== '')
        <main class="container py-5" style="max-width: 900px;">
            <div class="d-flex align-items-baseline justify-content-between gap-3 mb-4">
                <h2 class="h4 fw-bold mb-0">Søgeresultater</h2>
                <span class="text-muted small">
                    {{ count($results) }} resultater for "{{ $query }}"
                </span>
            </div>

            @if (empty($results))
                <div class="alert alert-light border">
                    Ingen jobs matcher din søgning. Prøv et andet søgeord.
                </div>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach ($results as $result)
                        <article class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
                                    <div>
                                        <p class="small text-muted mb-1">
                                            {{ $result['companyName'] ?? 'Ukendt virksomhed' }}
                                        </p>
                                        <h3 class="h5 fw-bold mb-2">{{ $result['title'] ?? 'Jobopslag' }}</h3>
                                        <p class="text-muted mb-2">
                                            {{ $result['companyPrimaryAddressZip'] ?? '' }}
                                            {{ $result['companyPrimaryAddressCity'] ?? '' }}
                                        </p>
                                        <p class="mb-0">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($result['extractedContent'] ?? ''), 240) }}
                                        </p>
                                    </div>
                                    <div class="d-flex align-items-md-end">
                                        <a href="{{ route('jobs.show', $result['id']) }}"
                                           class="btn btn-success btn-sm rounded-pill px-3">
                                            Se jobbet
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </main>
    @else
    <main class="container py-5" style="max-width: 780px;">
        <div class="d-flex flex-column gap-4">

            @foreach ($results as $result)

                @php
                    $companyInfo = $result["hits"]["hits"]["hits"][0]["_source"];
                @endphp
                <div class="card border-0 shadow-sm overflow-hidden">
                    <div class="card-body p-4">
                        <div class="row align-items-center mb-4">
                            <div class="col-sm-5">
                                <span class="fw-bold fs-4">{{$companyInfo["companyName"]}}</span>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-sm-5">
                                <div class="jobs-stat-box h-100 d-flex flex-column justify-content-center">
                                    <div>2 aktive jobs</div>
                                    <div>{{ $result["doc_count"] }} inaktive jobs</div>
                                </div>
                            </div>
                            <div class="col-sm-7">
                                <div class="p-3 rounded bg-light border h-100">
                                    <div class="small text-uppercase text-muted fw-semibold mb-2">Trend i jobhistorik</div>
                                    <div class="bg-black rounded w-100" style="height: 64px;"></div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-center align-items-center gap-2">
                            <a href="{{ route("jobs.show", ["job" => $companyInfo["companyName"]]) }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Se alle jobs</a>

                            @if ($companyInfo["companyUnsolicitedApplications"] === "1")
                                <span class="small text-muted">eller</span>
                                <a href="{{$companyInfo["companyUrl"]}}" target="_blank" class="btn btn-success btn-sm rounded-pill px-3">Ansøg uopfordret</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

            <x-pagination :results="$results" routeName="home" />
        </div>
    </main>
    @endif

</x-site>

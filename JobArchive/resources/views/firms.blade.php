<x-site title="Jobs og virksomheder">
    <section class="bg-white border-bottom py-5">
        <div class="container" style="max-width: 900px;">
            <div class="text-center mb-4">
                <h1 class="fw-bold mb-3">Find jobs i jobarkivet</h1>
                <p class="text-muted mb-0">
                    Søg i tidligere jobopslag, eller udforsk virksomheder og deres jobhistorik.
                </p>
            </div>

            <form method="GET" action="{{ route('firms') }}" class="d-flex gap-2">
                <input
                    type="search"
                    name="q"
                    class="form-control"
                    value="{{ $query }}"
                    placeholder="Jobtitel, virksomhed eller søgeord"
                    aria-label="Søg efter jobs"
                >
                <button type="submit" class="btn btn-jobbank-green px-4">Søg</button>
            </form>
        </div>
    </section>

    <section class="section-gray py-5">
        <div class="container" style="max-width: 900px;">
            <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-2 mb-4">
                <h2 class="h3 fw-bold mb-0">
                    {{ $query === '' ? 'Seneste jobopslag' : 'Søgeresultater' }}
                </h2>
                @if ($query !== '')
                    <span class="text-muted">{{ $results->total() }} jobs for "{{ $query }}"</span>
                @endif
            </div>

            @if ($results->isEmpty())
                <p class="card border-0 rounded-4 p-4 mb-0">
                    Ingen jobs matcher søgningen. Prøv et andet søgeord.
                </p>
            @else
                @foreach ($results as $job)
                    <article class="card border-0 rounded-4 p-4 mb-4">
                        <p class="small text-muted mb-1">
                            {{ $job['companyName'] ?? 'Ukendt virksomhed' }}
                        </p>
                        <h3 class="h5 fw-bold mb-2">{{ $job['title'] ?? 'Jobopslag' }}</h3>
                        @if (!empty($job['found']))
                            <small class="text-muted mb-2">
                                Oprettet: {{ \Illuminate\Support\Carbon::parse($job['found'])->format('d-m-Y') }}
                            </small>
                        @endif
                        <p class="small text-muted mb-3">
                            {{ $job['companyPrimaryAddress'] ?? '' }}
                            {{ $job['companyPrimaryAddressZip'] ?? '' }}
                            {{ $job['companyPrimaryAddressCity'] ?? '' }}
                        </p>
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($job['extractedContent'] ?? ''), 350) }}</p>
                        <div class="text-end">
                            <a href="{{ route('jobs.show', $job['id']) }}"
                               class="btn btn-jobbank-green rounded-pill px-4">
                                Vis jobbet
                            </a>
                        </div>
                    </article>
                @endforeach

                @if ($results->hasPages())
                    <div class="d-flex justify-content-center">
                        {{ $results->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            @endif
        </div>

        @if (request("search"))
            <div class="d-flex align-items-center justify-content-center">
            <a href="{{ route('firms', ['q' => $query]) }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Vis alle jobs for "{{ $query }}"</a>
        </div>
        @endif
    </section>

    <section class="section-green py-5">
        <div class="container" style="max-width: 1100px;">
            <h2 class="h3 fw-bold mb-2">Firmaer at udforske</h2>
            <p class="text-muted mb-4">Virksomhederne vises efter antal arkiverede jobopslag.</p>

            <div class="row g-4">
                @foreach ($companies as $company)
                    @php
                        $companyInfo = $company['hits']['hits']['hits'][0]['_source'] ?? [];
                    @endphp
                    @if (!empty($companyInfo['companyName']))
                        <div class="col-md-6 col-lg-4">
                            <article class="card border-0 rounded-4 overflow-hidden text-center h-100">
                                <div class="bg-dark text-white d-flex align-items-center justify-content-center"
                                     style="height: 90px;">
                                    <span class="h2 fw-bold mb-0">
                                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($companyInfo['companyName'], 0, 2)) }}
                                    </span>
                                </div>
                                <div class="p-4">
                                    <h3 class="h5 fw-bold">{{ $companyInfo['companyName'] }}</h3>
                                    <p class="small text-muted mb-3">
                                        {{ $companyInfo['companyPrimaryAddress'] ?? '' }}
                                        {{ $companyInfo['companyPrimaryAddressZip'] ?? '' }}
                                        {{ $companyInfo['companyPrimaryAddressCity'] ?? '' }}
                                    </p>
                                    <p class="small text-muted">
                                        {{ $company['doc_count'] }} arkiverede jobs
                                    </p>
                                    <a href="{{ route('firms', ['q' => $companyInfo['companyName']]) }}"
                                       class="btn btn-jobbank-green rounded-pill px-4">
                                        Se firmaets jobs
                                    </a>
                                </div>
                            </article>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
</x-site>

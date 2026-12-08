<x-site title="Søg jobs">
    <section class="bg-white border-bottom py-5">
        <div class="container" style="max-width: 900px;">
            <h1 class="h3 fw-bold mb-4">Søg i jobarkivet</h1>

            <form method="GET" action="{{ route('jobs.search') }}" class="d-flex gap-2">
                <input
                    type="search"
                    name="q"
                    class="form-control"
                    value="{{ $query }}"
                    placeholder="Søgeord til at indsnævre resultatet"
                    aria-label="Søgeord"
                >
                <button type="submit" class="btn btn-dark px-4">Søg</button>
            </form>
        </div>
    </section>

    <main class="container py-5" style="max-width: 900px;">
        @if ($query === '')
            <p class="text-muted">Skriv et søgeord for at finde jobs.</p>
        @else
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
                                        <h3 class="h5 fw-bold mb-2">
                                            {{ $result['title'] ?? 'Jobopslag' }}
                                        </h3>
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
                                           class="btn btn-jobbank-green btn-sm rounded-pill px-3">
                                            Se jobbet
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        @endif
    </main>
</x-site>

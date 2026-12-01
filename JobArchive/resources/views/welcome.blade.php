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

            <h2 class="h5 text-center fw-semibold mb-3">Søgning og filtering</h2>

            <div class="row g-2 mb-4">
                @foreach (['Din uddannelse', 'Ønsket jobtype', 'I området', 'Søgeperiode'] as $filter)
                    <div class="col-6 col-md-3">
                        <button type="button" class="btn btn-jobbank-green w-100">{{ $filter }}</button>
                    </div>
                @endforeach
            </div>

            <div class="row g-3 align-items-center">
                <div class="col-md-4 small text-muted">
                    Ord, som skal indgå i søgningen. Brug gåseøjne til et udtryk, fx "digital marketing".
                </div>
                <div class="col-md-8">
                    <form class="d-flex gap-2" method="GET" action="#">
                        <input type="text" name="q" class="form-control" placeholder="Søgeord til at indsnævre resultatet">
                        <button type="submit" class="btn btn-dark px-3" aria-label="Søg">Søg</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <main class="container py-5" style="max-width: 780px;">
        <div class="d-flex flex-column gap-4">
            @foreach ([
                ['name' => 'Sydbank ApS', 'short' => 'Sydbank', 'active' => 2, 'inactive' => 10, 'link' => route('firms')],
                ['name' => 'Aalborg Universitet (AAU)', 'short' => 'AAU', 'active' => 3, 'inactive' => 28, 'link' => '#'],
            ] as $firm)
                <div class="card border-0 shadow-sm overflow-hidden">
                    <div class="bg-black" style="height: 220px;"></div>
                    <div class="card-body p-4">
                        <div class="row align-items-center mb-4">
                            <div class="col-sm-5">
                                <span class="fw-bold fs-4">{{ $firm['short'] }}</span>
                            </div>
                            <div class="col-sm-7 text-sm-end">
                                <h3 class="h5 fw-bold mb-0">{{ $firm['name'] }}</h3>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-sm-5">
                                <div class="jobs-stat-box h-100 d-flex flex-column justify-content-center">
                                    <div>{{ $firm['active'] }} aktive jobs</div>
                                    <div>{{ $firm['inactive'] }} inaktive jobs</div>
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
                            <a href="{{ $firm['link'] }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Se alle jobs</a>
                            <span class="small text-muted">eller</span>
                            <a href="#" class="btn btn-jobbank-green btn-sm rounded-pill px-3">Ansøg uopfordret</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </main>
</x-site>
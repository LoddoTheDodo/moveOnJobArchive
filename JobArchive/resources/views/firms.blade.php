@php
    $jobs = [
        [
            'title' => 'Økonomimedarbejder - Koncernøkonomi',
            'date' => '01-10-2022',
            'text' => 'AL Sydbank søger en all-round økonomimedarbejder der kan lide at have mange bolde i luften. Da vi står midt i en fusion, vil det være en omskiftelig hverdag, som er præget af et mix af rutineopgaver og ad hoc-opgaver. Du vil være omgivet af dygtige og engagerede kolleger i et uformelt arbejdsmiljø.',
        ],
        [
            'title' => 'Overterapeut til sundheds- og omsorgspladser, Sygehus Lillebælt',
            'date' => '01-10-2022',
            'text' => 'Synes du, at udviklingen i sundhedsvæsenet lige nu byder på spændende muligheder og udfordringer? Har du evnerne og motivationen til at gå forrest, når det gælder rehabilitering og tværfagligt samarbejde – og vil du være med til at skabe de bedst mulige borgerforløb på sundheds- og omsorgspladserne? Så har vi en unik stilling til dig.',
        ],
    ];

    $companies = [
        ['name' => 'Aalborg Universitet (AAU)', 'city' => 'Aalborg'],
        ['name' => 'work-live-stay southern denmark', 'city' => 'Vejle'],
        ['name' => 'Wedio ApS', 'city' => 'Aalborg'],
    ];
@endphp

<x-site title="Sydbank ApS">
    <section class="bg-white py-5">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="bg-black" style="width: 380px; height: 80px;"></div>
            <h1 class="h2 fw-bold mb-0">Sydbank ApS</h1>
        </div>
    </section>

    <section class="section-gray py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h3 fw-bold mb-0">Inaktive jobs</h2>
                <a href="#" class="btn btn-outline-dark rounded-pill px-4">Skift til aktive jobs</a>
            </div>

            @foreach ($jobs as $job)
                <article class="card border-0 rounded-4 p-4 mb-4">
                    <h3 class="h5 fw-bold">{{ $job['title'] }}</h3>
                    <small class="text-muted mb-3">Oprettet: {{ $job['date'] }}</small>
                    <p>{{ $job['text'] }}</p>
                    <div class="text-end">
                        <a href="{{ $loop->first ? route('job') : '#' }}" class="btn btn-jobbank-green rounded-pill px-4">Vis jobbet</a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section-green py-5">
        <div class="container">
            <h2 class="h3 fw-bold mb-4">Anbefalede firma</h2>
            <div class="row g-4">
                @foreach ($companies as $company)
                    <div class="col-md-4">
                        <article class="card border-0 rounded-4 overflow-hidden text-center h-100">
                            <div class="bg-black" style="height: 120px;"></div>
                            <div class="bg-black mx-auto mt-4" style="width: 60px; height: 60px;"></div>
                            <h3 class="h6 fw-bold mt-3">{{ $company['name'] }}</h3>
                            <div class="d-flex justify-content-between small text-muted border-top mx-4 pt-2 mt-3">
                                <span>{{ $company['city'] }}</span>
                                <a href="#" class="text-muted">Profil</a>
                                <a href="#" class="text-muted">Talentefterspørgsel</a>
                            </div>
                            <div class="p-3">
                                <a href="#" class="btn btn-jobbank-green rounded-pill px-4">Vis jobs</a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-site>
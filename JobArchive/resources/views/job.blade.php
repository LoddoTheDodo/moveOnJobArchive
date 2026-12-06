<x-site title="Økonomimedarbejder - Koncernøkonomi">
    <section class="section-gray py-5 text-center">
        <div class="container">
            <h1 class="display-5 fw-bold mb-4">Økonomimedarbejder - Koncernøkonomi</h1>
            <div class="bg-black mx-auto" style="width: 210px; height: 40px;"></div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">
                    <p>AL Sydbank søger en all-round økonomimedarbejder der kan lide at have mange bolde i luften. Da vi står midt i en fusion, vil det være en omskiftelig hverdag, som er præget af et mix af rutineopgaver og ad hoc-opgaver. Du vil være omgivet af dygtige og engagerede kolleger i et uformelt arbejdsmiljø.</p>

                    <h2 class="h6 fw-bold">Om stillingen</h2>
                    <p>Koncernøkonomi består af 25 medarbejdere fordelt på vores lokationer i Herning, København og Aabenraa. Du bliver en del af teamet AL Sydbank Finans og får en central rolle i håndteringen af bogholderiet i AL Sydbank Finans. Dine primære arbejdsopgaver vil omfatte:</p>
                    <ul>
                        @foreach ([
                            'Kreditorbogholderi',
                            'Debitorbogholderi',
                            'Bankafstemninger',
                            'Fakturering af kunder',
                            'Afstemning af balancekonti',
                            'Administrative ad hoc-opgaver',
                        ] as $task)
                            <li>{{ $task }}</li>
                        @endforeach
                    </ul>
                    <p>Du vil indgå i teamets øvrige opgaver som bl.a. består i finansbogholderi, anlægsaktiver og månedsafslutning. Vi arbejder tæt sammen på tværs af afdelingen og lægger vægt på faglig sparring, fleksibilitet og et godt arbejdsmiljø.</p>
                    <p>Der vil kunne forventes enkelte rejsedage til Aabenraa.</p>

                    <h2 class="h6 fw-bold">Om dig</h2>
                    <p>Du er teamplayer og du sætter en ære i at være serviceminded overfor kunder, kollegaer og leverandører. Du har gode kommunikationsevner på dansk, både mundtlig og skriftligt. Du arbejder struktureret og effektivt.</p>
                    <p>Vi forestiller os, at du har erfaring med alle opgaver i et bogholderi. Du har erfaring med Excel og kendskab til D365 Business Central. Erfaring fra finans- eller leasingbranchen vil være en fordel, men ikke et krav.</p>
                    <p>Du bidrager med godt humør, og du trives i en - til tider - travl hverdag, hvor der er plads til gensidig fleksibilitet. Du arbejder selvstændigt, men forstår samtidig værdien af at bidrage positivt til samarbejdet på tværs af organisationen.</p>

                    <h2 class="h6 fw-bold">Bliv en del af noget nyt</h2>
                    <p>AL Sydbank er blandt Danmarks største banker med hovedsæde i Aabenraa. Vores mål er at skabe økonomisk tryghed og udvikling – for kunder, lokalsamfund og hinanden. Hos os bliver du en del af et fællesskab med mere end 4.000 kolleger i Danmark og Nordtyskland. Vi tror på, at stærke relationer skaber de bedste resultater, og derfor bygger vi vores kultur på samarbejde, korte beslutningsveje, høj faglighed og et fælles fokus på at gøre tingene effektivt og ordentligt.</p>
                    <p>AL Sydbank skal være mere for flere gennem relationer, engagerede medarbejdere og aktivt samfundsansvar. Det gør vi ved at være en nærværende og ansvarlig bank med en stærk fælleskultur, der kan mærkes blandt medarbejderne.</p>
                    <p>Vil du være med til at skabe AL Sydbank?</p>

                    <h2 class="h6 fw-bold">Spørgsmål</h2>
                    <p>Har du spørgsmål til stillingen, er du velkommen til at kontakte Afdelingschef, Hanne Kehr på tlf. 2117 7902 eller kehr@al-bank.dk.</p>
                </div>

                <aside class="col-lg-4">
                    <div class="jobs-stat-box">
                        <p class="mb-2">Oprettet: 01-10-2022</p>
                        <p class="mb-2">Mere end 100 ansøgere</p>
                        <p class="mb-2">Fultid</p>
                        <p class="mb-3">50 000DKK</p>
                        <a href="#" class="btn btn-outline-dark rounded-pill w-100 mb-2">Gem til senere</a>
                        <a href="#" class="btn btn-jobbank-green rounded-pill w-100">Ansøg uopfordret</a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-site>
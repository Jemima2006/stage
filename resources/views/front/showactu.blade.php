@extends('frontapp')

@section('content')

<div class="container-fluid">
    <div class="row align-items-center">
        
        <div class="blank py-5 col-12 d-flex justify-content-end align-items-center">
            
            <a href="{{ route('liste')}}">
                Gérer les actualités
            </a>

        </div>

    </div>
</div>

<section class="py-5 actusection">

    <div class="container mx-auto encontent">

        {{-- INTRODUCTION --}}
        <div class="row mb-5">

            <div class="col-12">

                <h1 class="enteactu">
                    Les thèmes d’actualités du pilotage d'entreprise
                </h1>

                <p>
                    <span class="w-700 text-muted">
                        Nous proposons ici notre sélection d’articles sur les tendances les
                        plus récentes en matière de pilotage économique et de contrôle de gestion.
                    </span>
                </p>

            </div>

        </div>


        {{-- TITRE --}}
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="text-center enteactu">
                    Actualités
                </h2>
            </div>
        </div>
        
        <div class="d-flex justify-content-end mb-4">
            <form action="" method="get">
                <select name="annee" onchange="this.form.submit()" class="actu-year-select">
                <option value="">Toutes les années</option>
                <option value="2026" {{ request('annee') == '2026' ? 'selected' : '' }}>2026</option>
                <option value="2025" {{ request('annee') == '2025' ? 'selected' : '' }}>2025</option>
                <option value="2024" {{ request('annee') == '2024' ? 'selected' : '' }}>2024</option>
                <option value="2023" {{ request('annee') == '2023' ? 'selected' : '' }}>2023</option>
                <option value="2022" {{ request('annee') == '2022' ? 'selected' : '' }}>2022</option>
                <option value="2021" {{ request('annee') == '2021' ? 'selected' : '' }}>2021</option>
                </select>
            </form>
        </div>

        <div class="row showcardactu">

            @foreach ($actualites as $actualite)

                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="actualite-card h-100">

                           <img 
                            src="{{ $actualite->randomImage }}"
                            class="actualite-image"
                        >

                        <div class="actualite-content">

                            <div class="actualite-date">
                                {{ $actualite->dateActu }}
                            </div>

                            <h3>{{ $actualite->titleActu }}</h3>

                            <a href="{{ $actualite->linkActu }}" class="actualite-button">
                                Lire la suite →
                            </a>

                        </div>
                    </div>
                </div>

            @endforeach

        </div>


        {{-- CONTACT --}}
        <div class="row mt-5 pt-4">

            <div class="col-md-6">

                <h4 class="enteactu">
                    Construisez le succès de votre projet dès maintenant,
                    contactez-nous !
                </h4>

            </div>

            <div class="col-md-6">

                <span class="enteactu fs-20 w-700">
                    Contactez-nous
                </span>

                <p class="my-3 text-danger w-700 fs-20">
                    contact@pilotagedentreprise.com
                </p>

            </div>

        </div>

    </div>

</section>

@endsection

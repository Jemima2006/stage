@extends('frontapp')

@section('content')

<div class="container modification-actualite">

    <h2>Ajouter une actualité</h2>


    <form action="{{ route('store') }}" method="POST">

        @csrf


        <div class="info">

            <label>Titre</label>

            <input 
                type="text" 
                name="titleActu"
                value="{{ old('titleActu') }}"
                placeholder="Entrez le titre de l'actualité"
            >

            @error('titleActu')
                <p style="color:red">
                    {{ $message }}
                </p>
            @enderror

        </div>



        <div class="info">

            <label>Lien de l'article</label>

            <input 
                type="url" 
                name="linkActu"
                value="{{ old('linkActu') }}"
                placeholder="https://exemple.com/article"
            >

            @error('linkActu')
                <p style="color:red">
                    {{ $message }}
                </p>
            @enderror

        </div>



        <div class="info">

            <label>Date de l'actualité</label>

            <input 
                type="date" 
                name="dateActu"
                value="{{ old('dateActu') }}"
            >

            @error('dateActu')
                <p style="color:red">
                    {{ $message }}
                </p>
            @enderror

        </div>



        <div class="buttons">

            <button type="submit">
                Ajouter
            </button>


            <a href="{{ route('liste') }}">
                Retour
            </a>

        </div>


    </form>

</div>

@endsection
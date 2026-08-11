@extends('frontapp')

@section('content')

<div class="container">

    <h2>Modifier l'actualité</h2>


    <form action="{{ route('update', $actualite->id) }}" method="POST">

        @csrf
        @method('PUT')


        <div class="info">

            <label>Titre</label>

            <input 
                type="text" 
                name="titleActu" 
                value="{{ old('titleActu', $actualite->titleActu) }}"
                placeholder="Entrez le titre de l'actualité"
            >

            @error('titleActu')
                <p style="color:red">{{ $message }}</p>
            @enderror

        </div>



        <div class="info">

            <label>Lien de l'article</label>

            <input 
                type="url" 
                name="linkActu"
                value="{{ old('linkActu', $actualite->linkActu) }}"
                placeholder="https://..."
            >

            @error('linkActu')
                <p style="color:red">{{ $message }}</p>
            @enderror

        </div>



        <div class="info">

            <label>Date de l'actualité</label>

            <input 
                type="date" 
                name="dateActu"
                value="{{ old('dateActu', $actualite->dateActu) }}"
            >

            @error('dateActu')
                <p style="color:red">{{ $message }}</p>
            @enderror

        </div>



        <div class="buttons">

            <button type="submit">
                Enregistrer
            </button>


            <a href="{{ route('liste') }}">
                Retour
            </a>

        </div>


    </form>

</div>


@endsection
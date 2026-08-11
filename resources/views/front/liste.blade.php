@extends('frontapp')

@section('content')

<div class="container-fluid">
    <div class="row align-items-center">
        
        <div class="blank py-5 col-12 d-flex justify-content-end align-items-center">
            
            <a href="{{ route('actu')}}">
                Voir les Actualites
            </a>

        </div>

    </div>
</div>



<div class="container py-5 gestion-actualites">

    {{-- EN-TÊTE --}}
    <div class="gestion-header">

        <div>
            <h1>Gestion des actualités</h1>

            <p>
                Consultez et gérez les actualités du site.
            </p>
        </div>

        <a href="{{ route('formulaire') }}" class="actualite-button">
            + Ajouter une actualité
        </a>

        
    </div>


    {{-- RECHERCHE --}}
    <div class="top-bar">

        <div class="search-container">

            <span class="search-icon">⌕</span>

            <input
                type="text"
                id="searchActualite"
                placeholder="Rechercher une actualité..."
            >

        </div>

    </div>


    {{-- TABLEAU --}}
    <div class="actualites-table-container">

        <div class="table-responsive">

            <table id="actualitesTable">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Lien</th>
                        <th>Date</th>
                        <th>Créée le</th>
                        <th>Modifiée le</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($actualites as $actualite)

                        <tr>

                            <td>
                                <span class="id-badge">
                                    {{ $actualite->id }}
                                </span>
                            </td>

                            <td class="title-cell">
                                {{ $actualite->titleActu }}
                            </td>

                            <td class="link-cell">

                                    <a
                                        href="{{ $actualite->linkActu }}"
                                        target="_blank"
                                    >
                                        Voir l'article →
                                    </a>

                            </td>

                            <td class="date-cell">
                                {{ $actualite->dateActu }}
                            </td>

                            <td class="date-cell">
                                {{ $actualite->created_at }}
                            </td>

                            <td class="date-cell">
                                {{ $actualite->updated_at }}
                            </td>

                            <td class="actions">

                                <a
                                    href="{{ route('edit', $actualite->id) }}"
                                    class="btn-edit"
                                >
                                    Modifier
                                </a>

                                <form
                                    action="{{ route('destroy', $actualite->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer cette actualité ?');"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn-delete"
                                    >
                                        Supprimer
                                    </button>

                                </form>

                            </td>

                        </tr>

                    
                    @endforeach
                </tbody>

            </table>

        </div>

    </div>

</div>

<script>
document.getElementById('searchActualite').addEventListener('input', function () {

    let recherche = this.value.toLowerCase();

    document.querySelectorAll('#actualitesTable tbody tr').forEach(function(row) {

        row.style.display = row.textContent.toLowerCase().includes(recherche)
            ? ''
            : 'none';

    });

});
</script>


@endsection


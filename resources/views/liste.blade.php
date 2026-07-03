<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des élèves</title>
    @vite(['resources/css/style.css'])
</head>
<body>

<div class="container">

    <h1>Liste des élèves</h1>

    <div class="top-bar">
        <input type="text" placeholder="Rechercher un élève...">

         <a href="{{ route("formulaire") }}">Ajouter</a>
    </div>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Classe</th>
                <th>Parents</th>
                <th>Clients</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($eleves as $eleve)
                <tr>
                    <td>{{ $eleve->id }}</td>
                    <td>{{ $eleve->nom }}</td>
                    <td>{{ $eleve->prenom }}</td>
                    <td>{{ $eleve->email }}</td>
                    <td>{{ $eleve->telephone }}</td>
                    <td>{{ $eleve->classroom_id}}</td>
                    <td>{{ $eleve->tuteur_id}}</td>
                    <td>{{ $eleve->client_id}}</td>

                    <td>
                        <a href="{{ route("update",$eleve->id) }}">Modifier</a>
                         <form action="{{ route("destroy", $eleve->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach

        </tbody>

    </table>

</div>

</body>
</html>
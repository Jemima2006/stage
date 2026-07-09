<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des parents</title>
    @vite(['resources/css/style.css'])
</head>
<body>

<div class="container">

    <h1>Liste des élèves</h1>

    <div class="top-bar">
        <input type="text" placeholder="Rechercher un parent..">

         <a href="{{ route("storetuteur") }}">Ajouter</a>
    </div>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Téléphone</th>
                <th>Email</th>
                <th>Profession</th>
                <th>Adresse</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($tuteurs as $tuteur)
                <tr>
                    <td>{{ $tuteur->id }}</td>
                    <td>{{ $tuteur->nom }}</td>
                    <td>{{ $tuteur->prenom }}</td>
                    <td>{{ $tuteur->telephone }}</td>
                    <td>{{ $tuteur->email }}</td>
                    <td>{{ $tuteur->profession}}</td>
                    <td>{{ $tuteur->adresse}}</td>
                         
                    </td>
                   
                    

                    <td class="actions">
                        <a href="{{ route("updatetuteur",$tuteur->id) }}">Modifier</a>
                    
                    
                         <form action="{{ route("destroy", $tuteur->id) }}" method="POST" style="display:inline;">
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
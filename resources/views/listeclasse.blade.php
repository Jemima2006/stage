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

    <h1>Liste des classes</h1>

    <div class="top-bar">
        <input type="text" placeholder="Rechercher une classe...">

         <a href="{{ route("storeclasse") }}">Ajouter</a>
    </div>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Series</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($classerooms as $classeroom)
                <tr>
                    <td>{{ $classeroom->id }}</td>
                    <td>{{$classeroom->nom}}</td>
                    <td>{{$classeroom->code_classe}}</td>
                    
                         
                    </td>
                   
                    

                    <td class="actions">
                        <a href="{{ route("updateclasse",$classeroom->id) }}">Modifier</a>
                    
                    
                         <form action="{{ route("destroyclasse", $classeroom->id) }}" method="POST" style="display:inline;">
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
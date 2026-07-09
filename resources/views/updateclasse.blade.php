<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Élève</title>
     @vite(['resources/css/formulaire.css'])
</head>
<body>

    <div class="container">
        <h2>Gestion des Élèves</h2>

        <form action="{{ route("updateclasse", $classeroom->id) }}" method="POST">
                @csrf
                @method('PUT')  

            <div class="info">
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" value="{{ old('nom',$classeroom->nom) }}">
            </div>
            

            <div class="info">
                <label for=prenom>Serie</label>
                <input type="text" name="code_classe" id="code_classe" value="{{ old('code_classe',$classeroom->code_classe) }}">
            </div>
            
            <div class="buttons">
                <button type="submit" class="Enregistrer">Modifier</button>
            </div>

        </form>
    </div>

</body>
</html>

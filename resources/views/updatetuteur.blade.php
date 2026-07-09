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
        <h2>Gestion des parents</h2>

        <form action="{{ route("updatetuteur", $tuteur->id) }}" method="POST">
                @csrf
                @method('PUT')  

            <div class="info">
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" value="{{ old('nom',$tuteur->nom) }}">
            </div>
            

            <div class="info">
                <label for=prenom>Prénom</label>
                <input type="text" name="prenom" id="prenom" value="{{ old('prenom',$tuteur->prenom) }}">
            </div>

            <div class="info">
                <label for="telephone">Téléphone</label>
                <input type="text" name="telephone" id="nom" value="{{ old('telephone',$tuteur->telephone) }}">
            </div>

            <div class="info">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email',$tuteur->email) }}">
            </div>

            <div class="info">
                <label for="profession">profession</label>
                <input type="text" name="profession" id="nom" value="{{ old('profession',$tuteur->profession) }}">
            </div>
            <div class="info">
                <label for="adresse">Adresse</label>
                <input type="text" name="adresse" id="nom" value="{{ old('adresse',$tuteur->adresse) }}">
            </div>

            

         
            
            <div class="buttons">
                <button type="submit" class="Enregistrer">Modifier</button>
            </div>

        </form>
    </div>

</body>
</html>
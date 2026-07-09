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

        <form action="{{ route("storetuteur") }}" method="POST">
            @csrf

            <div class="info">
                <label>Nom</label>
                <input type="text" name="nom" placeholder="Entrez votre nom">
                @error('nom')
                    <p style="color:red">
                        {{ $message }}
                    </p>
                @enderror
               
            </div>

            <div class="info">
                <label>Prénom</label>
                <input type="text" name="prenom" placeholder="Entrez votre prénom">
                @error('prenom')
                    <p style="color:red">
                        {{ $message }}
                    </p>
                @enderror
            </div>

             <div class="info">
                <label>Téléphone</label>
                <input type="text" name="telephone" placeholder="Entrez votre numéro de téléphone">
                @error('telephone')
                    <p style="color:red">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="info">
                <label>Email</label>
                <input type="email" name="email" placeholder="Entrez votre adresse mail">
                @error('email')
                    <p style="color:red">
                        {{ $message }}
                    </p>
                @enderror
            </div>

             <div class="info">
                <label>Profession</label>
                <input type="text" name="profession" placeholder="Entrez votre profession">
                @error('profession')
                    <p style="color:red">
                        {{ $message }}
                    </p>
                @enderror
            </div>

             <div class="info">
                <label>Adresse</label>
                <input type="text" name="adresse" placeholder="Entrez votre adresse">
                @error('adresse')
                    <p style="color:red">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="buttons">
                  <button type="submit">Terminer</button>
           
                <a href="{{ route ("listetuteur") }}">Retour</a>
            </div>

        </form>
    </div>

</body>
</html>

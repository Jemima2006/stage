<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Classe</title>
     @vite(['resources/css/formulaire.css'])
</head>
<body>


    <div class="container">
        <h2>Gestion des classes</h2>

        <form action="{{ route("storeclasse") }}" method="POST">
            @csrf

            <div class="info">
                <label>Nom</label>
                <input type="text" name="nom" placeholder="Entrez votre classe">
                @error('nom')
                    <p style="color:red">
                        {{ $message }}
                    </p>
                @enderror
               
            </div>

            <div class="info">
                <label>Serie</label>
                <input type="text" name="code_classe" placeholder="Entrez la serie de classe">
                @error('code_classe')
                    <p style="color:red">
                        {{ $message }}
                    </p>
                @enderror
            </div>

           
            <div class="buttons">
                  <button type="submit">Terminer</button>
           
                <a href="{{ route ("listeclasse") }}">Retour</a>
            </div>

        </form>
    </div>

</body>
</html>

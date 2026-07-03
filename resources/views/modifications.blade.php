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

        <form action="{{ route("update", $eleve->id) }}" method="POST">
                @csrf
                @method('PUT')  

            <div class="info">
                <label>Nom</label>
                <input type="text" name="nom" placeholder="Entrez votre nom">
            </div>

            <div class="info">
                <label>Prénom</label>
                <input type="text" name="prenom" placeholder="Entrez votre prénom">
            </div>

            <div class="info">
                <label>Email</label>
                <input type="email" name="email" placeholder="Entrez votre adresse mail">
            </div>

            <div class="info">
                <label>Téléphone</label>
                <input type="text" name="telephone" placeholder="Entrez votre numéro de téléphone">
            </div>

            <div class="info">
                <label>Parents</label>
                <input type="text" name="tuteur_id" placeholder="Entrez le nom de vos parents">
            </div>
            <div class="info">
                <label>Clients</label>
                <input type="text" name="client_id" placeholder="Entrez le nom de votre sponsor">
            </div>
            <div class="info">
                <label>Numeros de classe</label>
                <input type="text" name="classroom_id" placeholder="Entrez le numero de votre classe">
            </div>


            <div class="buttons">
                <button type="submit" class="Enregistrer">Modifier</button>
            </div>

        </form>
    </div>

</body>
</html>

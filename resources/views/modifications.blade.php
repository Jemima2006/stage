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
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" value="{{ old('nom',$eleve->nom) }}">
            </div>
            

            <div class="info">
                <label for=prenom>Prénom</label>
                <input type="text" name="prenom" id="prenom" value="{{ old('prenom',$eleve->prenom) }}">
            </div>

            <div class="info">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email',$eleve->email) }}">
            </div>

            <div class="info">
                <label for="telephone">Téléphone</label>
                <input type="text" name="telephone" id="nom" value="{{ old('telephone',$eleve->telephone) }}">
            </div>

            <div class="info">
                <label>parent</label>

                <select name="parent">
                    <option >Choisir un parent</option>
                    <option value="{{ $eleve->tuteur->id }}" selected>
                        {{ $eleve->tuteur->nom }} {{ $eleve->tuteur->prenom }}
                    </option>

                    @foreach($tuteur as $parent)
                        <option value="{{ $parent->id }}">
                            {{ $parent->nom }} {{ $parent->prenom }}
                        </option>
                    @endforeach

                </select>
            </div>
            
             <div class="info">
                <label>Classeroom</label>
                <select name="classe" >
                    <option>Entrez votre classe</option>
                    <option value="{{ $eleve->classeroom_id }}" selected>
                        {{ $eleve->classeroom->nom }} {{ $eleve->classeroom->code_classe }}
                    </option>
                    @foreach ($classeroom as $classe)
                        <option value={{ $classe ->id}}>
                            {{$classe->nom}} {{$classe->code_classe}}

                        </option>
                    @endforeach
                </select>
            
            <div class="buttons">
                <button type="submit" class="Enregistrer">Modifier</button>
            </div>

        </form>
    </div>

</body>
</html>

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

        <form action="{{ route("store") }}" method="POST">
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
                <label>Email</label>
                <input type="email" name="email" placeholder="Entrez votre adresse mail">
                @error('email')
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
                <label>Parents</label>
                <select name="tuteurs">
                <option value="">Selectionnez le nom de vos parents</option>
                    @foreach ($parents as $item)
                        <option value={{ $item ->id}}>
                            {{$item ->nom}} {{$item ->prenom}}

                        </option>
                    @endforeach
                       
                </select>
                @error('tuteurs')
                    <p style="color:red">
                        {{ $message }}
                    </p>
                @enderror
            </div>
           
            <div class="info">
                <label>Classeroom</label>
                <select name="classes" >
                    <option value="">Entrez votre classe</option>
                    @foreach ($classrooms as $classroom)
                        <option value={{ $classroom ->id}}>
                            {{$classroom->nom}} {{$classroom->prenom}}

                        </option>
                    @endforeach
                </select>
                @error('classes')
                    <p style="color:red">
                        {{ $message }}
                    </p>
                @enderror
             
            </div>
            <div class="buttons">
                  <button type="submit">Terminer</button>
           
                <a href="{{ route ("liste") }}">Retour</a>
            </div>

        </form>
    </div>

</body>
</html>

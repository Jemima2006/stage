<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assistance</title>
     @vite(['resources/css/faq.css'])
</head>
<body>
    
    <header>
        <div class="nav">
            <img src="{{ asset('storage/piloentretest3.webp') }}">
            <nav>
                <ul>
                    <li><a href="#">Accueil</a></li>
                    <li><a href="#">À propos</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Connexion</a></li>
                </ul>
            </nav>
        </div>
        
    </header>

    <main>
        <div class="title">
        <h1>Centre d'Assistance</h1>
        </div>
        <section class="question">

            <div class="elem">
                <h2>Questions fréquentes</h2>

                <h3>Comment créer un compte ?</h3>
                <p>Inscrivez-vous en utilisant votre adresse e-mail et choisissez un mot de passe sécurisé.</p>

                <h3>Mot de passe oublié ?</h3>
                <p>Utilisez l'option « Mot de passe oublié » sur la page de connexion.</p>

                <h3>Comment modifier mon profil ?</h3>
                <p>Accédez aux paramètres de votre compte puis mettez à jour vos informations.</p>
            </div>

            <div class="elem">
                <h2>Contacter le support</h2>

                <p><strong>Email :</strong> support@monsite.com</p>
                <p><strong>Téléphone :</strong> +33 1 23 45 67 89</p>
                <p><strong>Horaires :</strong> Lundi au Vendredi, 9h00 - 18h00</p>
            </div>
        </section>
    </main>
    <footer>
        <div class ="pied">
            <div class="foot1">
            <h1>Pilotagedentreprise</h1>
            <p>Plateforme francophone d'accompagnement au pilotage des organisations.
            Notre vocation est de vous accompagner sur le chemin du succès</p>
            </div>
            <div class ="foot1">
            <h1>Liens rapides</h1>
                <ul>
                    <li><a href="{{ route("assistance") }}">Assistance</a></li>
                    <li><a href="{{ route("services") }}">Services</a></li>
                    <li><a href="{{ route("faq") }}">FAQ</a></li>
                    <li><a href="#">Connexion</a></li>
                </ul>
            </div>
            <div class ="foot1">
            <h1>Liens utiles</h1>
                 <ul>
                    <li><a href="{{ route("rgpd") }}">RGPD</a></li>
                    <li><a href="{{ route("terms") }}">Terms and Conditions</a></li>
                    <li><a href="{{ route("privacies") }}">Privacies Policies</a></li>
                </ul>
            </div>
        </div>
        <div class="elm2">
        <p>Copyright © 2022 Design by Enooud 😊 Powered by New Digital's Road</p>
        </div>
    </footer>

</body>
</html>
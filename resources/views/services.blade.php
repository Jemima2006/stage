<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nos Services</title>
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
        <h1>Nos Services</h1>
        </div>
        <section class="details">

                <div class="elem">
                    <h2>Développement Web</h2>
                    <p>
                        Création de sites web modernes, rapides et sécurisés adaptés à vos besoins.
                    </p>
                </div>

                <div class="elem">
                    <h2>Applications Mobiles</h2>
                    <p>
                        Développement d'applications Android et iOS performantes.
                    </p>
                </div>

                <div class="elem">
                    <h2>Maintenance</h2>
                    <p>
                        Support technique, mises à jour et surveillance continue de vos projets.
                    </p>
                </div>

                <div class="elem">
                    <h2>Consulting</h2>
                    <p>
                        Accompagnement stratégique pour vos projets numériques.
                    </p>
                </div>

                <div class="elem">
                    <h2>Design UI/UX</h2>
                    <p>
                        Interfaces élégantes et expériences utilisateur optimisées.
                    </p>
                </div>

                <div class="elem">
                    <h2>Hébergement</h2>
                    <p>
                        Solutions d'hébergement fiables et sécurisées pour vos applications.
                    </p>
                </div>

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
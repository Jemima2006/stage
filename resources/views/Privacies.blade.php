<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Politique de Confidentialité</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/rgpd.css'])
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
        <section class="details">

            <h1>Politique de Confidentialité</h1>
                <p>Dernière mise à jour : 22/06/2026</p>

                    <h2>1. Informations collectées</h2>
                    <p>
                        Nous pouvons collecter certaines informations personnelles telles que votre nom, adresse e-mail et informations
                        de navigation.
                    </p>

                    <h2>2. Utilisation des données</h2>
                    <p>
                        Les données collectées sont utilisées pour améliorer nos services, répondre à vos demandes et assurer le bon
                        fonctionnement du site.
                    </p>

                    <h2>3. Cookies</h2>
                    <p>
                        Notre site utilise des cookies afin d'améliorer l'expérience utilisateur et d'analyser le trafic.
                    </p>

                    <h2>4. Protection des données</h2>
                    <p>
                        Nous mettons en œuvre des mesures de sécurité appropriées pour protéger vos données personnelles.
                    </p>

                    <h2>5. Partage des informations</h2>
                    <p>
                        Nous ne vendons ni ne louons vos informations personnelles à des tiers.
                    </p>

                    <h2>6. Vos droits</h2>
                    <p>
                        Conformément à la réglementation applicable (RGPD), vous disposez d'un droit d'accès, de rectification, de
                        suppression et de portabilité de vos données.
                    </p>

                    <h2>7. Contact</h2>
                    <p>
                        Pour toute question concernant cette politique de confidentialité :
                        <strong>contact@votresite.com</strong>
                    </p>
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
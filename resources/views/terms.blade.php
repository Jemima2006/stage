<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Conditions Générales d'Utilisation</title>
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

            <h1>Conditions Générales d'Utilisation</h1>
                <p>Dernière mise à jour : 22/06/2026</p>

                    <h2>1. Acceptation des conditions</h2>
                    <p>
                        En accédant à ce site web, vous acceptez d'être lié par les présentes conditions générales d'utilisation.
                    </p>

                    <h2>2. Utilisation du site</h2>
                    <p>
                        Vous vous engagez à utiliser ce site conformément aux lois applicables et à ne pas porter atteinte aux droits
                        des tiers.
                    </p>

                    <h2>3. Propriété intellectuelle</h2>
                    <p>
                        Tous les contenus présents sur ce site (textes, images, logos, etc.) sont protégés par les droits de propriété
                        intellectuelle.
                    </p>

                    <h2>4. Limitation de responsabilité</h2>
                    <p>
                        Nous ne pouvons être tenus responsables des dommages résultant de l'utilisation ou de l'impossibilité d'utiliser
                        ce site.
                    </p>

                    <h2>5. Liens vers des sites tiers</h2>
                    <p>
                        Notre site peut contenir des liens vers des sites externes dont nous ne contrôlons pas le contenu.
                    </p>

                    <h2>6. Modification des conditions</h2>
                    <p>
                        Nous nous réservons le droit de modifier ces conditions à tout moment sans préavis.
                    </p>

                    <h2>7. Contact</h2>
                    <p>
                        Pour toute question concernant ces conditions, contactez-nous à :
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
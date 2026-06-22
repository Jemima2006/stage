<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Politique de confidentialité</title>
    @vite(['resources/css/rgpd.css'])
    @vite(['storage/app/public'])
    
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

            <h1>Politique de confidentialité</h1>
            <h3><strong>SJA FORMATION</strong></h3>

            <h2>ARTICLE 1 : PRÉAMBULE</h2>
            <p>
            La présente politique de confidentialité a pour but d'informer les utilisateurs du site :
            </p>

            <ul>
                <li>Sur la manière dont sont collectées leurs données personnelles</li>
                <li>Sur les droits dont ils disposent concernant ces données</li>
                <li>Sur la personne responsable du traitement des données</li>
                <li>Sur les destinataires de ces données</li>
                <li>Sur la politique de cookies</li>
            </ul>

            <p>
            Cette politique complète les mentions légales et CGU disponibles sur le site.
            </p>

            <h2>ARTICLE 2 : PRINCIPES DU RGPD</h2>
            <p>
            Les données personnelles sont traitées de manière licite, loyale et transparente,
            collectées pour des finalités précises, limitées et sécurisées.
            </p>

            <p>
            Le traitement est basé sur :
            </p>

            <ul>
                <li>Le consentement de l'utilisateur</li>
                <li>L'exécution d'un contrat</li>
                <li>Une obligation légale</li>
                <li>L'intérêt légitime du responsable du traitement</li>
            </ul>

            <h2>ARTICLE 3 : DONNÉES COLLECTÉES</h2>

            <h3>Données collectées</h3>
            <p>
            Nom, prénom, email, téléphone (via formulaires de contact ou inscription).
            </p>

            <h3>Finalité</h3>
            <p>
            Gestion des demandes, relation client, envoi d'informations et services.
            </p>

            <h3>Durée de conservation</h3>
            <p>
            Les données sont conservées pour une durée maximale de 3 ans.
            </p>

            <h3>Hébergement</h3>
            <p>
            Le site est hébergé par : [Nom de l'hébergeur]
            </p>

            <h2>ARTICLE 4 : RESPONSABLE DU TRAITEMENT</h2>
            <p>
            Responsable : SJA FORMATION<br>
            Email : senajohnahyee@gmial.com<br>
            Adresse : 28 Rue du Clos Madelon 27000 Evreux
            </p>

            <h2>ARTICLE 5 : DROITS DES UTILISATEURS</h2>

            <ul>
                <li>Droit d'accès</li>
                <li>Droit de rectification</li>
                <li>Droit de suppression</li>
                <li>Droit d'opposition</li>
                <li>Droit à la portabilité</li>
            </ul>

            <p>
            Pour exercer vos droits : [ton email]
            </p>

            <h2>ARTICLE 6 : MODIFICATION</h2>
            <p>
            Cette politique peut être modifiée à tout moment.
            Dernière mise à jour : 17/06/2026
            </p>
        </section>
    </main>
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
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - Pilotage d'Entreprise</title>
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
        <h1>Foire Aux Questions</h1>
        <p>Retrouvez les réponses aux questions les plus fréquentes concernant nos formations.</p>
        </div>

        <section class="question">

            <details class="elem">>
                <summary>À qui s'adressent les formations ?</summary>
                <p>
                    Nos formations s'adressent aux dirigeants, managers,
                    entrepreneurs et toute personne souhaitant améliorer
                    ses compétences en gestion et pilotage d'entreprise.
                </p>
            </details>

            <details class="elem">>
                <summary>Les formations sont-elles accessibles à distance ?</summary>
                <p>
                    Oui, certaines formations sont disponibles en ligne
                    afin de permettre un apprentissage flexible.
                </p>
            </details>

            <details class="elem">>
                <summary>Comment s'inscrire à une formation ?</summary>
                <p>
                    Vous pouvez remplir le formulaire d'inscription disponible
                    sur le site ou contacter directement notre équipe.
                </p>
            </details>

            <details class="elem">>
                <summary>Les formations sont-elles certifiantes ?</summary>
                <p>
                    Selon le programme choisi, une attestation de participation
                    ou une certification peut être délivrée.
                </p>
            </details>

            <details class="elem">>
                <summary>Quels sont les modes de paiement acceptés ?</summary>
                <p>
                    Nous acceptons les virements bancaires ainsi que les paiements
                    par carte bancaire.
                </p>
            </details>

            <details class="elem">>
                <summary>Puis-je obtenir un accompagnement personnalisé ?</summary>
                <p>
                    Oui, nos consultants peuvent proposer un accompagnement
                    adapté aux besoins spécifiques de votre entreprise.
                </p>
            </details>
            <details class="elem">>
                <summary>Quelle est la durée moyenne d'une formation ?</summary>
                <p>
                    La durée varie selon le programme. Certaines formations durent quelques heures tandis que d'autres s'étendent sur plusieurs jours ou semaines.
                </p>
            </details>
            <details class="elem">>
                <summary>Les formations sont-elles adaptées aux débutants ?</summary>
                <p>
                    Oui, plusieurs de nos formations sont spécialement conçues pour les personnes débutant dans le domaine du management ou de la gestion.
                </p>
            </details>
            <details class="elem">>
                <summary>Recevrai-je des supports pédagogiques ?</summary>
                <p>
                    Oui, tous les participants reçoivent des supports pédagogiques pour faciliter leur apprentissage et conserver les notions essentielles.
                </p>
            </details>
            <details class="elem">>
                <summary>Puis-je annuler mon inscription ?</summary>
                <p>
                    Oui, sous certaines conditions. Les modalités d'annulation et de remboursement sont précisées lors de l'inscription.
                </p>
            </details>
            <details class="elem">>
                <summary>Comment contacter un formateur ou un conseiller ?</summary>
                <p>
                    Vous pouvez nous contacter via le formulaire de contact du site, par téléphone ou par e-mail afin d'obtenir une assistance personnalisée.
                </p>
            </details>
            <details class="elem">>
                <summary>Comment choisir la formation adaptée à mes besoins ?</summary>
                <p>
                    Nos conseillers peuvent vous accompagner dans l'identification de la formation la plus adaptée à vos objectifs et à votre niveau.
                </p>
            </details>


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
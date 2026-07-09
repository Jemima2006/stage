<!DOCTYPE html>
<html>
<head>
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
                    <li class="menu">
                        <a href="#">Services</a>
                            <div class="propositions">
                                <a href="{{ route("notion-sql") }}">SQL</a>
                                <a href="#">HTML</a>
                                <a href="{{ route("notion-eloquent") }}">ELOQUENT</a>
                            </div>
                    </li>
                    <li class="menu">
                        <a href="#">Plus+</a>
                            <div class="propositions">
                                <a href="{{  route("liste") }}">Eleves</a>
                                <a href="{{  route("listeclasse") }}">Classe</a>
                                <a href="{{ route("listetuteur") }}">Parents</a>
                            </div>
                    </li>
                    <li><a href="#">Connexion</a></li>
                </ul>
            </nav>
        </div>
        
    </header>

    @yield('content')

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
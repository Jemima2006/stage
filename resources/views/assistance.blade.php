@extends('layout.app')

@section('content')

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
@endsection

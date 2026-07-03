@extends('layout.app')

@section('content')
    <main>
        <section class="details">


            <h1>Les 15 requêtes SQL les plus utilisées</h1>

                <h2>1. Afficher toutes les données</h2>
                    <p>SELECT * FROM users;</p>

                <h2>2. Afficher des colonnes specifiques</h2>
                    <p>SELECT nom, email FROM users;</p>

                <h2>3. Rechercher un utilisateur avec un identifiant</h2>
                    <p>SELECT * FROM users WHERE id = 1;</p>

                <h2>4. Ajouter un utilisateur</h2>
                    <p>INSERT INTO users (nom, email) VALUES ('toto', 'toto@gmail.com');</p>

                <h2>5. Modifier un utilisateur</h2>
                    <p>UPDATE users SET nom = 'Ahmed' WHERE id = 1;</p>
                    //UPDATE users SET updated_at = NOW() order by id desc LIMIT 2;
                <h2>6. Supprimer un utilisateur</h2>
                    <p>DELETE FROM users WHERE id = 1;</p>
                    //ex:DELETE from users order by id limit 2

                <h2>7. Ranger les utilisateurs par nom</h2>
                    <p>SELECT * FROM users ORDER BY nom ASC;</p>

                <h2>8. Trier du plus récent au plus ancien</h2>
                    <p>SELECT * FROM users ORDER BY created_at DESC;</p>

                <h2>9. Definir la limite du résultat</h2>
                    <p>SELECT * FROM users LIMIT 5;</p>

                <h2>10. Compter les utilisateurs</h2>
                    <p>SELECT COUNT(*) AS total FROM users;</p>

                <h2>11. Rechercher avec LIKE</h2>
                    <p>SELECT * FROM users WHERE nom LIKE '%toto%';</p>
                    //SELECT * FROM users where name LIKE 'ami';

                <h2>12. INNER JOIN</h2>
                    <p>SELECT users.nom, commandes.montant FROM users INNER JOIN commandes ON users.id = commandes.user_id;</p>

                <h2>13. LEFT JOIN</h2>
                    <p>SELECT users.nom, commandes.montant FROM users LEFT JOIN commandes ON users.id = commandes.user_id;</p>

                <h2>14. Regrouper les données</h2>
                    <p>SELECT ville, COUNT(*) AS total FROM users GROUP BY ville;</p>

                <h2>15. Calculer la somme des montants</h2>
                    <p>SELECT SUM(montant) AS total FROM commandes;</p>
        </section>
    </main>

@endsection
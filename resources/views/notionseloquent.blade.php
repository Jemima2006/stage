@extends('layout.app')

@section('content')
    <main>
        <section class="details">

            <h1>Les Helpers d'Eloquent</h1>

            <h2>Les méthodes de lecture</h2>

            <ul>
                <li><strong>all()</strong> : récupère tous les enregistrements d'une table.</li>
                <li><strong>find(id)</strong> : recherche un enregistrement grâce à son identifiant.</li>
                <li><strong>findOrFail(id)</strong> : recherche un enregistrement ou affiche une erreur s'il n'existe pas.</li>
                <li><strong>first()</strong> : récupère le premier enregistrement.</li>
                <li><strong>firstOrFail()</strong> : récupère le premier enregistrement ou affiche une erreur.</li>
                <li><strong>where()</strong> : recherche avec une condition.</li>
                <li><strong>orWhere()</strong> : ajoute une condition OU.</li>
                <li><strong>get()</strong> : récupère tous les résultats correspondant à une recherche.</li>
            </ul>

            <h2>Les méthodes d'ajout</h2>

            <ul>
                <li><strong>create()</strong> : ajoute un nouvel enregistrement.</li>
                <li><strong>save()</strong> : enregistre un objet dans la base de données.</li>
            </ul>

            <h2>Les méthodes de modification</h2>

            <ul>
                <li><strong>update()</strong> : modifie un enregistrement existant.</li>
            </ul>

            <h2>Les méthodes de suppression</h2>

            <ul>
                <li><strong>delete()</strong> : supprime un enregistrement.</li>
                <li><strong>destroy()</strong> : supprime un ou plusieurs enregistrements grâce à leur identifiant.</li>
            </ul>

            <h2>Les méthodes de calcul</h2>

            <ul>
                <li><strong>count()</strong> : compte le nombre d'enregistrements.</li>
                <li><strong>max()</strong> : retourne la valeur maximale d'une colonne.</li>
                <li><strong>min()</strong> : retourne la valeur minimale d'une colonne.</li>
                <li><strong>sum()</strong> : calcule la somme d'une colonne.</li>
                <li><strong>avg()</strong> : calcule la moyenne d'une colonne.</li>
            </ul>

            <h2>Les méthodes de tri</h2>

            <ul>
                <li><strong>orderBy()</strong> : trie les données.</li>
                <li><strong>latest()</strong> : affiche les données de la plus récente à la plus ancienne.</li>
                <li><strong>oldest()</strong> : affiche les données de la plus ancienne à la plus récente.</li>
                <li><strong>limit()</strong> : limite le nombre de résultats.</li>
                <li><strong>paginate()</strong> : divise les résultats en plusieurs pages.</li>
            </ul>

            <h2>Les relations</h2>

            <ul>
                <li><strong>hasOne()</strong> : un élément possède un seul autre élément.</li>
                <li><strong>hasMany()</strong> : un élément possède plusieurs autres éléments.</li>
                <li><strong>belongsTo()</strong> : un élément appartient à un autre élément.</li>
                <li><strong>belongsToMany()</strong> : plusieurs éléments sont liés entre eux.</li>
            </ul>
         </section>
    </main>

@endsection

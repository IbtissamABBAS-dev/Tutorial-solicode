```php
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Blog Personnel</title>
</head>

<body>

<header>
    <h1>MonBlog.</h1>

    <nav>
        <a href="index.php">Accueil</a>
        <a href="#categories">Catégories</a>
        <a href="#apropos">À propos</a>
        <a href="#admin">Espace Admin</a>
    </nav>
</header>

<main>

    <section>
        <h2>Mon Blog Personnel : Développer & Partager</h2>

        <p>
            Découvrez mes derniers articles sur le développement web,
            l'architecture logicielle et les bonnes pratiques
            d'intégration UI/UX.
        </p>

        <a href="#articles">Lire les articles</a>
    </section>

    <section id="categories">
        <h2>Explorer par thème</h2>

        <ul>
            <li><a href="index.php">Tous les articles</a></li>

            <?php foreach ($categories as $categorie): ?>
                <li>
                    <?= htmlspecialchars($categorie['libelle']) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section id="articles">
        <h2>Dernières publications</h2>

        <p>Les articles les plus récents de la communauté.</p>

        <?php if (!empty($articles)): ?>

            <?php foreach ($articles as $article): ?>

                <article>
                    <h3>
                        <?= htmlspecialchars($article['titre']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($article['categorie_libelle']) ?>
                    </p>

                    <p>
                        <?= htmlspecialchars($article['contenu']) ?>
                    </p>

                    <p>
                        Publié le :
                        <?= htmlspecialchars($article['date_creation']) ?>
                    </p>
                </article>

                <hr>

            <?php endforeach; ?>

        <?php else: ?>

            <p>Aucun article disponible.</p>

        <?php endif; ?>

    </section>

    <section id="apropos">
        <h2>À propos de moi</h2>
        <p>Partager des connaissances et des découvertes sur le développement web.</p>
    </section>

</main>

<footer>
    <p>© 2026 Mon Blog Personnel.</p>
</footer>

</body>
</html>
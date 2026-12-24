<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ArtVault - Collection</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="header">
    <div class="container">
        <h1>ArtVault</h1>

        <nav>
            <a href="#accueil">Accueil</a>
            <a href="#collection">Collection</a>
            <a href="#apropos">À propos</a>
        </nav>
    </div>
</header>

<main>

    <section class="hero" id="accueil">
        <div class="container">
            <p class="subtitle">Bienvenue chez ArtVault</p>

            <h2>Découvrez votre collection</h2>

            <p>
                Une plateforme dédiée aux objets d'art
                et aux pièces de collection.
            </p>

            <a href="#collection" class="btn">
                Voir la collection
            </a>
        </div>
    </section>

    <section class="section" id="collection">
        <div class="container">

            <h2>Notre Collection</h2>

            <p class="collection-count">
                Nombre de pièces :
                <?= count($collection); ?>
            </p>

            <div class="collection-grid">

                <?php if (!empty($collection)): ?>

                    <?php foreach ($collection as $objet): ?>

                        <article class="collection-card">

                            <?php if (!empty($objet['image'])): ?>
                                <img
                                    src="<?= htmlspecialchars($objet['image']) ?>"
                                    alt="<?= htmlspecialchars($objet['titre']) ?>"
                                >
                            <?php endif; ?>

                            <div class="collection-content">

                                <span class="category">
                                    <?= htmlspecialchars($objet['categorie']) ?>
                                </span>

                                <h3>
                                    <?= htmlspecialchars($objet['titre']) ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars($objet['description']) ?>
                                </p>

                                <p class="value">
                                    Valeur :
                                    <?= htmlspecialchars($objet['valeur']) ?>
                                </p>

                                <?php
                                $classeStatut = ($objet['statut'] === 'Authentifié')
                                    ? 'authenticated'
                                    : 'verification';
                                ?>

                                <span class="status <?= $classeStatut ?>">
                                    <?= htmlspecialchars($objet['statut']) ?>
                                </span>

                            </div>

                        </article>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p class="empty-message">
                        Aucune pièce disponible.
                    </p>

                <?php endif; ?>

            </div>
        </div>
    </section>

    <section class="section about" id="apropos">
        <div class="container">
            <h2>À propos d'ArtVault</h2>

            <p>
                ArtVault est un projet dédié à la présentation
                et à la gestion des objets d'art et de collection.
            </p>
        </div>
    </section>

</main>

<footer class="footer">
    <p>&copy; 2026 ArtVault - Tous droits réservés.</p>
</footer>

</body>
</html>

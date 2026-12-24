<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - Ibrahim Taieb Imrani</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <div class="container">
        <h1>Ibrahim Taieb Imrani</h1>

        <nav>
            <a href="#accueil">Accueil</a>
            <a href="#apropos">À propos</a>
            <a href="#competences">Compétences</a>
            <a href="#projets">Projets</a>
            <a href="#contact">Contact</a>
        </nav>
    </div>
</header>

<main>

    <section class="hero" id="accueil">
        <div class="container">
            <p class="subtitle">Bienvenue sur mon Portfolio</p>
            <h2>Ibrahim Taieb Imrani</h2>
            <h3>Développeur Web Junior</h3>
            <p>Je crée des expériences web modernes et fonctionnelles.</p>
            <a href="#projets" class="btn">Découvrir mes projets</a>
        </div>
    </section>

    <section class="section" id="apropos">
        <div class="container">
            <h2>À propos de moi</h2>
            <p>
                Je m'appelle Ibrahim Taieb Imrani.
                Je suis étudiant en développement web à Solicode.
                Je suis passionné par la programmation et la création
                de sites web.
            </p>
        </div>
    </section>

    <section class="section skills" id="competences">
        <div class="container">
            <h2>Mes compétences</h2>

            <div class="skills-list">
                <span>HTML</span>
                <span>CSS</span>
                <span>JavaScript</span>
                <span>PHP</span>
            </div>
        </div>
    </section>

    <section class="section" id="projets">
        <div class="container">
            <h2>Mes projets</h2>

            <p class="project-count">
                Nombre de projets : <?= count($projets) ?>
            </p>

            <div class="projects-grid">

                <?php if (!empty($projets)): ?>

                    <?php foreach ($projets as $projet): ?>

                        <article class="project-card">

                            <?php if (!empty($projet['image'])): ?>
                                <img
                                    src="<?= htmlspecialchars($projet['image']) ?>"
                                    alt="<?= htmlspecialchars($projet['titre']) ?>"
                                >
                            <?php endif; ?>

                            <div class="project-content">

                                <span class="category">
                                    <?= htmlspecialchars($projet['categorie']) ?>
                                </span>

                                <h3>
                                    <?= htmlspecialchars($projet['titre']) ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars($projet['description']) ?>
                                </p>

                                <p class="technology">
                                    <strong>Technologies :</strong>
                                    <?= htmlspecialchars($projet['technologies']) ?>
                                </p>

                                <?php
                                $classeStatut = ($projet['statut'] === 'Terminé')
                                    ? 'completed'
                                    : 'in-progress';
                                ?>

                                <span class="status <?= $classeStatut ?>">
                                    <?= htmlspecialchars($projet['statut']) ?>
                                </span>

                            </div>
                        </article>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p class="empty-message">
                        Aucun projet disponible pour le moment.
                    </p>

                <?php endif; ?>

            </div>
        </div>
    </section>

    <section class="section contact" id="contact">
        <div class="container">
            <h2>Contact</h2>
            <p>Vous pouvez me contacter par email.</p>
            <a href="mailto:ibrahim.taiebimrani@gmail.com" class="btn">
                Me contacter
            </a>
        </div>
    </section>

</main>

<footer class="footer">
    <p>
        &copy; 2026 Ibrahim Taieb Imrani.
        Tous droits réservés.
    </p>
</footer>

</body>
</html>

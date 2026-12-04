<?php

require_once 'functions.php';

$competences = get_competences();
$formations = get_formations();
$projects = get_projets();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ibtissam-Portfolio</title>

    <link href="https://fonts.googleapis.com/css2?family=Newsreader:ital,wght@0,400;0,500;1,400&family=Inter:wght@400;500&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>

<main>

    <!-- PROFIL -->
    <section class="carte">

        <img src="photo (2).jpg" alt="mon-photo">

        <h1>ABBAS Ibtissam</h1>

        <p class="role">Étudiante en développement web</p>

        <ul class="role1">
            <li>Tanger, Maroc</li>
            <li>Étudiante à Solicode</li>
            <li>ibtissamabbas14@gmail.com</li>
        </ul>

        <hr>

        <nav>
            <a href="#about">À propos</a>
            <a href="#education">Formation</a>
            <a href="#expertise">Compétences</a>
            <a href="#projects">Projets</a>
        </nav>

    </section>

    <!-- À PROPOS -->
    <section class="carte" id="about">

        <h2>À propos</h2>

        <p class="lead">
            Je suis étudiante à Solicode, passionnée par le développement web et la création de sites modernes.
            J’apprends HTML et CSS pour concevoir des interfaces attractives et faciles à utiliser.
            Je cherche à développer mes compétences et à travailler sur des projets pratiques pour progresser dans le domaine du développement web.
        </p>

    </section>

    <!-- FORMATIONS -->
    <section class="carte" id="education">

        <h2>Formation</h2>

        <?php foreach ($formations as $formation): ?>

            <div class="item">

                <h3><?= htmlspecialchars($formation['titre']) ?></h3>

                <div class="when">
                    <?= htmlspecialchars($formation['periode']) ?>
                </div>

                <p class="where">
                    <?= htmlspecialchars($formation['lieu']) ?>
                </p>

                <p class="d">
                    <?= htmlspecialchars($formation['desc']) ?>
                </p>

            </div>

        <?php endforeach; ?>

    </section>

    <!-- COMPÉTENCES -->
    <section class="carte" id="expertise">

        <div class="tags">

            <h2>Compétences</h2>

            <?php foreach ($competences as $competence): ?>

                <span class="tag">
                    <?= htmlspecialchars($competence) ?>
                </span>

            <?php endforeach; ?>

        </div>

    </section>

    <!-- PROJETS -->
    <section class="carte" id="projects">

        <h2>Projets</h2>

        <?php foreach ($projects as $project): ?>

            <div class="item">

                <h3>
                    <?= htmlspecialchars($project['titre']) ?>
                </h3>

                <div class="when">
                    <?= htmlspecialchars($project['annee']) ?>
                </div>

                <p class="d">
                    <?= htmlspecialchars($project['description']) ?>
                </p>

                <div class="tags">

                    <?php foreach ($project['technologies'] as $technology): ?>

                        <span class="tag">
                            <?= htmlspecialchars($technology) ?>
                        </span>

                    <?php endforeach; ?>

                </div>

                <div class="links">

                    <a href="<?= htmlspecialchars($project['lien'], ENT_QUOTES, 'UTF-8') ?>"
                       target="_blank"
                       rel="noopener noreferrer">
                        Github ↗
                    </a>

                </div>

            </div>

        <?php endforeach; ?>

    </section>

</main>

<footer>
    © 2026 ABBAS Ibtissam
</footer>

</body>
</html>
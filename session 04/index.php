<?php
$data = require 'data.php';
$competences = $data['competences'];
$formations = $data['formations'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ibtissam-Portfolio</title>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:ital,wght@0,400;0,500;1,400&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <main>
        <section class="carte">
            <img src="photo (2).jpg" alt="mon-photo">
            <h1>ABBAS Ibtissam</h1>
            <p class="role">Étudiante en développement web</p>
            <ul class="role1">
                <li>Tanger,Maroc</li>
                <li>étudiante à Solicode</li>
                <li>ibtissamabbas14@gmail.com</li>
            </ul>
            <hr>
            <nav>

                <a href="#about">Àpropos</a>
                <a href="#education">Formation</a>
                <a href="#expertise">Compétences</a>
                <a href="#projects">Projets</a>
            </nav>
        </section>
        <section class="carte" id="aboute">
            <h2>À propos</h2>
            <p class="lead">Je suis étudiante à Solicode, passionnée par le développement web et la création de sites modernes. J’apprends HTML et CSS pour concevoir des interfaces attractives et faciles à utiliser. Je cherche à développer mes compétences et à travailler sur des projets pratiques pour progresser dans le domaine du développement web</p>
        </section>
        <section class="carte" id="education">
            
             <h2>Formation</h2>
             
           <?php foreach ($formations as $formation): ?> 
                
              <div class="item">  
                
                <h3><?= $formation['titre'] ?></h3>
                <div class="when"><?= $formation['periode'] ?></div>
                <p class="where">  <?= $formation['lieu'] ?></p>
                <p class="d"><?=$formation ['desc'] ?></p>
                
            </div>
           <?php endforeach; ?>
        </section>
        <section class="carte" id="expertise">
            
            <div class="tags">
                <h2>Compétences</h2>
                <?php foreach ($competences as $competence): ?>
                <span class="tag"><?= $competence ?></span>
                <?php endforeach; ?>
            </div>
        </section>
        <section class="carte" id="projects">
            
            <div class="item">
                <h2>Projets</h2>
                <h3>SKINMATCH</h3>
                <div class="when">2026</div>
                <p class="d">SkinMatch est une application qui aide les utilisateurs à trouver les produits de soin adaptés à leur type de peau et à leurs besoins</p>
                <div class="tags">
                    <span class="tag">HTML</span>
                    <span class="tag">CSS</span>
                    <span class="tag">JavaScript</span>
                </div>
                <div class="links">
                    <a href="https://github.com/IbtissamABBAS-dev" target="_blank">Github ↗</a>
                </div>
            </div>


        </section>
    </main>
    <footer>© 2026 ABBAS Ibtissam</footer>
</body>
</html>
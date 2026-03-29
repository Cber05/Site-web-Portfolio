<?php
function nav(int $i)
{
    echo'
    <header>
        <nav>
            <ul class="nav">
                <li><a ' . ($i == 0 ? 'class="selection"' : 'class="head"') . ' href="accueil.php">Accueil</a></li>
                <li><a ' . ($i == 1 ? 'class="selection"' : 'class="head"') . ' href="formation.php">Formation</a></li>
                <li><a ' . ($i == 2 ? 'class="selection"' : 'class="head"') . ' href="objectif_de_carriere.php">Objectif de carrière</a></li>
                <li><a ' . ($i == 3 ? 'class="selection"' : 'class="head"') . ' href="competences.php">Compétences</a></li>
                <li><a ' . ($i == 4 ? 'class="selection"' : 'class="head"') . ' href="realisations.php">Réalisation</a></li>
                <li><a ' . ($i == 5 ? 'class="selection"' : 'class="head"') . ' href="stage.php">Stage</a></li>
                <li><a ' . ($i == 6 ? 'class="selection"' : 'class="head"') . ' href="contact.php">Contact</a></li>
                <li><a ' . ($i == 7 ? 'class="selection"' : 'class="head"') . ' href="annexes.php">Annexes</a></li>
            </ul>
        </nav>
    </header>';
}
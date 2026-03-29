<?php
require_once("barre_nav.php");
session_start();
$_SESSION["real"]="0";
if(isset($_POST["1"])){
    $_SESSION["real"] = "1";
}elseif (isset($_POST["2"])){
    $_SESSION["real"] = "2";
}elseif (isset($_POST["3"])){
    $_SESSION["real"] = "3";
}elseif (isset($_POST["4"])){
    $_SESSION["real"] = "4";
}elseif (isset($_POST["5"])){
    $_SESSION["real"] = "5";
}elseif (isset($_POST["6"])){
    $_SESSION["real"] = "6";
}elseif (isset($_POST["7"])){
    $_SESSION["real"] = "7";
}elseif (isset($_POST["8"])){
    $_SESSION["real"] = "8";
}elseif (isset($_POST["9"])){
    $_SESSION["real"] = "9";
}
echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Réalisation</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>';
nav(4);
echo "
<table>
<tr>
<td><form action='' method='post'><button " . ($_SESSION["real"] == "1" ? "class='select_real'" : "class='real'") . " name='1' id='1'>Labyrinthe</button></form></td>
<td><form action='' method='post'><button " . ($_SESSION["real"] == "2" ? "class='select_real'" : "class='real'") . " name='2' id='2'>Site web de réalisation de travaux</button></form></td>
</tr>
<tr>
<td><form action='' method='post'><button " . ($_SESSION["real"] == "3" ? "class='select_real'" : "class='real'") . " name='3' id='3'>ESN War</button></form></td>
<td><form action='' method='post'><button " . ($_SESSION["real"] == "4" ? "class='select_real'" : "class='real'") . " name='4' id='4'>Implémentation d'une IA</button></form></td>
</tr>
<tr>
<td><form action='' method='post'><button " . ($_SESSION["real"] == "5" ? "class='select_real'" : "class='real'") . " name='5' id='5'>Apprenti Ordonnateur</button></form></td>
<td><form action='' method='post'><button " . ($_SESSION["real"] == "6" ? "class='select_real'" : "class='real'") . " name='6' id='6'>Installation d'un serveur LAMP</button></form></td>
</tr>
<tr>
<td><form action='' method='post'><button " . ($_SESSION["real"] == "7" ? "class='select_real'" : "class='real'") . " name='7' id='7'>Serveur web de type LAMP</button></form></td>
<td><form action='' method='post'><button " . ($_SESSION["real"] == "8" ? "class='select_real'" : "class='real'") . " name='8' id='8'>Serveur web de calcul distribué</button></form></td>
</tr>
<tr>
<td><form action='' method='post'><button " . ($_SESSION["real"] == "9" ? "class='select_real'" : "class='real'") . " name='9' id='9'>Refonte du serveur web de calcul distribué</button></form></td>
</tr>
</table>
<div class='conteneur' style='height: max-content;width: 886px;'>";
if($_SESSION["real"] == "0"){
    echo"<p class='contenu'>cliquer sur une compétence pour afficher son contenu.</p>
<p class='contenu'>Pour voir les détails des compétences, allez sur l'onglet <a href='competences.php'>Compétences</a></p>";
}elseif ($_SESSION["real"] == "1"){
    echo "<p class='contenu'>Objectif : Créer un jeu en Python utilisant la bibiotèque Pygame</p>
    <p class='contenu'>Description : J'ai crée un Labyrinthe avec un système de morceaux de clé à récupérer.<br>
    On peut générer un labyrinthe à parir d'un fichier prédéfini ou de façon aléatoire<br>
    Pour sortir du labyrinthe, il faut rcupérer tout les morceau de clé demandé qui sont représenté par des carrés jaune
    </p>
    <p class='contenu'>Formation où la réalisation a été faite : Lycée les Pièrre Vives</p>
    <p class='contenu'>Compétences utilisés dans la réalisation : </p>
<ul>
<li>Python</li>
</ul>
<img src='image/Labyrinthe.png' width='800' alt='labyrinthe' style='margin: 10px auto'>
    ";
}elseif ($_SESSION["real"] == "2"){
    echo "<p class='contenu'>Objectif : Réaliser un site web de planifiation de travaux à faire dans l'IUT</p>
<p class='contenu'>Formation où la réalisation a été faite : IUT de Vélizy</p>
<p class='contenu'>Compétences utilisés dans la réalisation : </p>
<ul>
<li>HTML 5</li>
<li>CSS 3</li>
</ul>
<img src='image/Travaux.png' alt='travaux' style='margin: 10px auto' width='800'>
    ";
}elseif ($_SESSION["real"] == "3"){
    echo "<p class='contenu'>Objectif : Réaliser un jeu où chaque joueur va réaliser une mission pour gagner de l'argent.</p>
<p class='contenu'>Description : On peut commencer un nouvelle partie ou reprende une partie qui a été sauvegardé.<br>
Dans le jeu, un anneau violet correspond à une mission.<br>
En haut à droite de l'image, la case indique si un joueur est dans la zone de repos qui est caractérisé par un carré rouge.<br>
Dans la deuxieme case, on a les informations d'une mission si on a cliqué sur une case correspondant à une mission, il y sont indiqué la difficulté <b>D</b> de la mission et du temps de travail restant <b>RW</b> pour la terminer. L'argent est calculé à partir du temps de travail et de la difficulté.<br>
Enfin dans la derniere case, on a les information du joueur qui doit jouer avec son énergie <b>E</b>, de sa capacié à faire plus de travail en meme temps <b>CL</b> et de son argent.<br>
</p>
<p class='contenu'>Formation où la réalisation a été faite : IUT de Vélizy</p>
<p class='contenu'>Compétences utilisés dans la réalisation : </p>
<ul>
<li>Python</li>
</ul>
<img src='image/ESN_WAR.png' alt='ESN_WAR' width='800' style='margin: 10px auto'>
    ";
}elseif ($_SESSION["real"] == "4") {
    echo "<p class='contenu'>Objectif : Réaliser une IA qui va jouer au jeu de la réalisation ESN WAR</p>
<p class='contenu'>Description : On doit réaliser une IA qui va participer à une compétition avec les IA de d'autres groupes</p>
<p class='contenu'>Formation où la réalisation a été faite : IUT de Vélizy</p>
<p class='contenu'>Compétences utilisés dans la réalisation : </p>
<ul>
<li>Python</li>
</ul>
<video width='800' playsinline autoplay muted loop style='margin: 10px auto'>
<source src='video/ESN_WAR_IA.mp4' type='video/mp4'>
</video>
";
}elseif ($_SESSION["real"] == "5") {
    echo "<p class='contenu'>Objectif : Créer un jeu où on doit remetre les cristaux de magies à leur temple correspondante en fonction de la couleur</p>
<p class='contenu'>Description : Le jeu se comporte de plusieurs scénario.<br>
On a une liste de temple qui n'ont pas leurs cristaux respectives contenant chacun un cristal où pas.<br>
Le personnage est aussi présent et indique s'il a un cristal ou pas.<br>
Il y a 4 manière de jouer :</p>
<ul>
<li>le mode Manuel : On clique sur une case de la carte pour déplacer le personnage, l'interaction avec les cristaux est automatique</li>
<li>le mode Heuristique : Le personnage va au temple le plus proche qui n'est pas terminé, prend son cristal et va au temple de la même couleur que le cristal l'echange contre un autre cristal et ainsi de suite j'usquà que tout les temple ont leur cristals respective</li>
<li>le mode Sélection : ce mode reprent l'algorithme du tri par sélection</li>
<li>le mode Bulle : ce mode reprent l'algorithme du tri à bulle</li>
</ul>
<p class='contenu'>Formation où la réalisation a été faite : IUT de Vélizy</p>
<p class='contenu'>Compétences utilisés dans la réalisation : </p>
<ul>
<li>Java</li>
</ul>
<img src='image/Ordonnateur.png' alt='Apprentie Ordonnateur' width='800' style='margin: 10px auto'>
    ";
}elseif ($_SESSION["real"] == "6") {
    echo "<p class='contenu'>Objectif : Réaliser l'installation d'un serveur LAMP</p>
<p class='contenu'>Description : Un serveur LAMP est un serveur incluant Linux, Apache, MySQL et PHP utilisé dans la réalisation de serveur web</p>
<p class='contenu'>Formation où la réalisation a été faite : IUT de Vélizy</p>
<p class='contenu'>Compétences utilisés dans la réalisation : </p>
<ul>
<li>Linux</li>
<li>SQL</li>
<li>PHP</li>
</ul>
<img src='image/LAMP.png' alt='Lamp' width='800' style='margin: 10px auto'>
";
} elseif ($_SESSION["real"] == "7") {
    echo "<p class='contenu'>Objectif : Réaliser un serveur web de type LAMP</p>
<p class='contenu'>Description : Nous devons réaliser un serveur web de module de calcul contenant un module de probabilité et un module de cryptage.<br>
Les utilisateur peuvent créer des comptes protégé par mot de passe, utilisé les modules et voir l'historique de leur activité</p>
<p class='contenu'>Formation où la réalisation a été faite : IUT de Vélizy</p>
<p class='contenu'>Compétences utilisés dans la réalisation : </p>
<ul>
<li>Linux</li>
<li>SQL</li>
<li>PHP</li>
<li>HTML 5</li>
<li>CSS 3</li>
</ul>
<img src='image/Serveur_web.png' alt='Lamp' width='800' style='margin: 10px auto'>
";
} elseif ($_SESSION["real"] == "8"){
    echo "<p class='contenu'>Objectif : Réaliser un serveur web de calcul distribué sur un RPI4 et 4 RPI0</p>
<p class='contenu'>Description : Nous devons réaliser un serveur web de calcul distribué contenant un module de calcul de nombre premier, un module de calcul de Pi utilisant la méthode de MonteCarlo et un module de calcul de l’intégrale de la loi normale.<br>
Les utilisateur peuvent créer des comptes protégé par mot de passe, utilisé les modules et voir la scalabilité des différents module.<br>
Les modules utilisent un ou plusieurs RPI 0 pour executer leur taches</p>
<p class='contenu'>Formation où la réalisation a été faite : IUT de Vélizy</p>
<p class='contenu'>Compétences utilisés dans la réalisation : </p>
<ul>
<li>Linux</li>
<li>SQL</li>
<li>PHP</li>
<li>HTML 5</li>
<li>CSS 3</li>
<li>Java</li>
<li>Python</li>
</ul>
<img src='image/calcul_distribue.png' alt='Lamp' width='800' style='margin: 10px auto'>
";
} elseif ($_SESSION["real"] == "9") {
    echo "<p class='contenu'>Objectif : Faire un refont du serveur web de calcul distribué realisé en php vers javascript</p>
<p class='contenu'>Description : Nous devons réaliser un serveur web de module de calcul contenant un module de probabilité et un module de cryptage.<br>
Les utilisateur peuvent créer des comptes protégé par mot de passe, utilisé les modules et voir l'historique de leur activité</p>
<p class='contenu'>Formation où la réalisation a été faite : IUT de Vélizy</p>
<p class='contenu'>Compétences utilisés dans la réalisation : </p>
<ul>
<li>JavaScript</li>
<li>Node.js</li>
<li>Express</li>
<li>HTML 5</li>
<li>CSS 3</li>
</ul>";
}
echo "</body></html>";
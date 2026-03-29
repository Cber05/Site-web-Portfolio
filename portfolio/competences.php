<?php
require_once("barre_nav.php");
session_start();
$_SESSION["competence"] = "0";
if(isset($_POST["1"])){
    $_SESSION["competence"] = "1";
}elseif (isset($_POST["2"])){
    $_SESSION["competence"] = "2";
}elseif (isset($_POST["3"])){
    $_SESSION["competence"] = "3";
}elseif (isset($_POST["4"])){
    $_SESSION["competence"] = "4";
}elseif (isset($_POST["5"])){
    $_SESSION["competence"] = "5";
}elseif (isset($_POST["6"])){
    $_SESSION["competence"] = "6";
}elseif (isset($_POST["7"])){
    $_SESSION["competence"] = "7";
}elseif (isset($_POST["8"])){
    $_SESSION["competence"] = "8";
}elseif (isset($_POST["9"])){
    $_SESSION["competence"] = "9";
}elseif (isset($_POST["10"])){
    $_SESSION["competence"] = "10";
}elseif (isset($_POST["11"])){
    $_SESSION["competence"] = "11";
}elseif (isset($_POST["12"])){
    $_SESSION["competence"] = "12";
}elseif (isset($_POST["13"])){
    $_SESSION["competence"] = "13";
}elseif (isset($_POST["14"])){
    $_SESSION["competence"] = "14";
}elseif (isset($_POST["15"])){
    $_SESSION["competence"] = "15";
}elseif (isset($_POST["16"])){
    $_SESSION["competence"] = "16";
}
echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Compétences</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>';
nav(3);
echo '
<table>
<tr>
<td><form action="" method="post"><button ' . ($_SESSION["competence"] == "1" ? 'class="select_comp"' : 'class="competence"') . ' name="1" id="1">Python</button></form></td>
<td><form action="" method="post"><button ' . ($_SESSION["competence"] == "2" ? 'class="select_comp"' : 'class="competence"') . ' name="2" id="2">HTML 5</button></form></td>
<td><form action="" method="post"><button ' . ($_SESSION["competence"] == "3" ? 'class="select_comp"' : 'class="competence"') . ' name="3" id="3">CSS 3</button></form></td>
</tr>
<tr>
<td><form action="" method="post"><button ' . ($_SESSION["competence"] == "4" ? 'class="select_comp"' : 'class="competence"') . ' name="4" id="4">Linux</button></form></td>
<td><form action="" method="post"><button ' . ($_SESSION["competence"] == "5" ? 'class="select_comp"' : 'class="competence"') . ' name="5" id="5">SQL</button></form></td>
<td><form action="" method="post"><button ' . ($_SESSION["competence"] == "6" ? 'class="select_comp"' : 'class="competence"') . ' name="6" id="6">Java</button></form></td>
</tr>
<tr>
<td><form action="" method="post"><button ' . ($_SESSION["competence"] == "7" ? 'class="select_comp"' : 'class="competence"') . ' name="7" id="7">PLSQL</button></form></td>
<td><form action="" method="post"><button ' . ($_SESSION["competence"] == "8" ? 'class="select_comp"' : 'class="competence"') . ' name="8" id="8">PHP</button></form></td>
<td><form action="" method="post"><button ' . ($_SESSION["competence"] == "9" ? 'class="select_comp"' : 'class="competence"') . ' name="9" id="9">Javascript</button></form></td>
</tr>
<tr>
<td><form action="" method="post"><button ' . ($_SESSION["competence"] == "10" ? 'class="select_comp"' : 'class="competence"') . ' name="10" id="10">Mobile Android Natif</button></form></td>
<td><form action="" method="post"><button ' . ($_SESSION["competence"] == "11" ? 'class="select_comp"' : 'class="competence"') . ' name="11" id="11">C</button></form></td>
<td><form action="" method="post"><button ' . ($_SESSION["competence"] == "12" ? 'class="select_comp"' : 'class="competence"') . ' name="12" id="12">R</button></form></td>
</tr>
<tr>
<td><form action="" method="post"><button ' . ($_SESSION["competence"] == "13" ? 'class="select_comp"' : 'class="competence"') . ' name="13" id="13">React</button></form></td>
<td><form action="" method="post"><button ' . ($_SESSION["competence"] == "14" ? 'class="select_comp"' : 'class="competence"') . ' name="14" id="14">Next.js</button></form></td>
<td><form action="" method="post"><button ' . ($_SESSION["competence"] == "15" ? 'class="select_comp"' : 'class="competence"') . ' name="15" id="15">Node.js</button></form></td>
</tr>
<tr>
<td><form action="" method="post"><button ' . ($_SESSION["competence"] == "16" ? 'class="select_comp"' : 'class="competence"') . ' name="16" id="16">Express</button></form></td>
</table>
<div class="conteneur" style="height: max-content;width: 700px;">';
if($_SESSION["competence"] == "0"){
    echo"<p class='contenu'>cliquer sur une compétence pour afficher son contenu.</p>
<p class='contenu'>Pour voir les détails des réalisations, allez sur l'onglet <a href='realisations.php'>Réalisation</a></p>";
}elseif ($_SESSION["competence"] == "1") {
    echo "<p class='contenu'>Description : language de programation impérative structurée, fonctionnelle et orientée objet.</p>
<p class='contenu'>Formation où la compétence a été apprise : Lycée les Pierres Vives</p>
<p class='contenu'>Réalisations où cette compétence a été utilisé :</p>
<ul>
<li>Labyrinthe</li>
<li>ESN War</li>
<li>Implémentation d'une IA</li>
</ul>
";
}elseif ($_SESSION["competence"] == "2") {
    echo "<p class='contenu'>Description : language font-end utilisé pour réaliser des sites webs</p>
<p class='contenu'>Formation où la compétence a été apprise : IUT de Vélizy</p>
<p class='contenu'>Réalisations où cette compétence a été utilisé :</p>
<ul>
<li>Site web de réalisation de travaux</li>
<li>Serveur web de type LAMP</li>
</ul>
";
}elseif ($_SESSION["competence"] == "3") {
    echo "<p class='contenu'>Description : language font-end utilisé pour mettre du style aux pages html</p>
<p class='contenu'>Formation où la compétence a été apprise : IUT de Vélizy</p>
<p class='contenu'>Réalisations où cette compétence a été utilisé :</p>
<ul>
<li>Site web de réalisation de travaux</li>
<li>Serveur web de type LAMP</li>
</ul>
";
}elseif ($_SESSION["competence"] == "4") {
    echo "<p class='contenu'>Description : Système d'exploitation</p>
<p class='contenu'>Formation où la compétence a été apprise : IUT de Vélizy</p>
<p class='contenu'>Réalisations où cette compétence a été utilisé :</p>
<ul>
<li>Installation d'un serveur LAMP</li>
<li>Serveur web de type LAMP</li>
</ul>
";
}elseif ($_SESSION["competence"] == "5") {
    echo "<p class='contenu'>Description : language de manipulation de base de données</p>
<p class='contenu'>Formation où la compétence a été apprise : IUT de Vélizy</p>
<p class='contenu'>Réalisations où cette compétence a été utilisé :</p>
<ul>
<li>Installation d'un serveur LAMP</li>
<li>Serveur web de type LAMP</li>
</ul>
    ";
}elseif ($_SESSION["competence"] == "6") {
    echo "<p class='contenu'>Description : language orienté objet</p>
<p class='contenu'>Formation où la compétence a été apprise : IUT de Vélizy</p>
<p class='contenu'>Réalisations où cette compétence a été utilisé :</p>
<ul>
<li>Apprenti Ordonnateur</li>
</ul>
    ";
}elseif ($_SESSION["competence"] == "7") {
    echo "<p class='contenu'>Description : extension de l'SQL</p>
    <p class='contenu'>Formation où la compétence a été apprise : IUT de Vélizy</p>";
}elseif ($_SESSION["competence"] == "8") {
    echo "<p class='contenu'>Description : langage de programation back-end utilisé pour les serveurs web</p>
<p class='contenu'>Formation où la compétence a été apprise : IUT de Vélizy</p>
<p class='contenu'>Réalisations où cette compétence a été utilisé :</p>
<ul>
<li>Installation d'un serveur LAMP</li>
<li>Serveur web de type LAMP</li>
</ul>
    ";
}elseif ($_SESSION["competence"] == "9") {
    echo "<p class='contenu'>Description : langage de programmation de scripts principalement employé dans les pages web interactives.</p>
<p class='contenu'>Formation où la compétence a été apprise : IUT de Vélizy</p>
";
}elseif ($_SESSION["competence"] == "10") {
    echo "<p class='contenu'>Description : langage utilisé dans la création d'applications android</p>
    <p class='contenu'>Formation où la compétence a été apprise : IUT de Vélizy</p>";
}elseif ($_SESSION["competence"] == "11") {
    echo "<p class='contenu'>Description : langage de programmation impératif, généraliste et de bas niveau</p>
<p class='contenu'>Formation où la compétence a été apprise : IUT de Vélizy</p>
    ";
}elseif ($_SESSION["competence"] == "12"){
    echo "<p class='contenu'>Description : langage interprété où les utilisateurs utilisent une interface en ligne de commande</p>
<p class='contenu'>Formation où la compétence a été apprise : IUT de Vélizy</p>";
}elseif ($_SESSION["competence"] == "13") {
    echo "<p class='contenu'>Description : bibliothèque JavaScript open-source développée par Facebook pour construire des interfaces utilisateurs</p>
<p class='contenu'>Formation où la compétence a été apprise : IUT de Vélizy (Stage chez la société Goupil Conseil)</p>
    ";
}elseif ($_SESSION["competence"] == "14"){
    echo "<p class='contenu'>Description : framework JavaScript open-source pour créer des applications web avec React</p>
<p class='contenu'>Formation où la compétence a été apprise : IUT de Vélizy (Stage chez la société Goupil Conseil)</p>
    ";
}elseif ($_SESSION["competence"] == "15") {
    echo "<p class='contenu'>Description : environnement d'exécution JavaScript gratuit, open-source et multiplateforme qui permet aux développeurs de créer des serveurs, des applications web, des outils en ligne de commande et des scripts.</p>
<p class='contenu'>Formation où la compétence a été apprise : IUT de Vélizy</p>
    ";
}elseif ($_SESSION["competence"] == "16"){
    echo "<p class='contenu'>Description : une infrastructure d'application (framework), écrit en JavaScript et hébergée dans l'environnement d'exécution node.</p>
<p class='contenu'>Formation où la compétence a été apprise : IUT de Vélizy</p>
    ";
}
echo'</div>
</body></html>';
$_SESSION["competence"] = "0";
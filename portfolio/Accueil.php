<?php
require_once("barre_nav.php");
echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>';
nav(0);
echo '    
    <h1>Bienvenue dans le portfolio de Clément Berard</h1>
    <table>
    <tr>
    <td class="tab"><a class="tab" href="formation.php">Formation</a></td>
    <td class="tab"><a class="tab" href="objectif_de_carriere.php">Objectif de carrière</a></td>
</tr>
<tr>
<td class="tab"><a class="tab" href="competences.php">Compétences</a></td>
<td class="tab"><a class="tab" href="realisations.php">Réalisation</a></td>
</tr>
<tr>
<td class="tab"><a class="tab" href="contact.php">Contact</a></td>
<td class="tab"><a class="tab" href="annexes.php">Annexes</a></td>
</tr>
</table>
</body>
</html>';
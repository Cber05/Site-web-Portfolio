<?php
require_once("barre_nav.php");
echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Formation</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>';
nav(1);
echo '
<div style="display: flex; justify-content: center;">
<div class="formation">
<h1>Lycée Les Pierres Vives</h1>
<img src="image/lycee_pierres_vives.jpg" alt="image du lycée les Pierres Vives" width="500" style="margin: auto">
<p>Lieu : 78124 Carrières-sur-Seine</p>
<p>Durée : 2020-2023</p>
<p>Diplome : BAC général</p>
</div>
<div class="formation">
<h1>IUT de Vélizy</h1>
<img src="image/IUT_de_Vélizy.jpg" alt="image de l IUT de vélizy" width="500" style="margin: auto">
<p>Lieu : 78140 Vélizy-Villacoublay</p>
<p>Durée : 2023-2026</p>
<p>Diplome : BUT Informatique</p>
</div>
</div>
</body></html>';
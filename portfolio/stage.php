<?php
require_once("barre_nav.php");
echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Stage</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>';
nav(5);
echo"<div class='conteneur' style='height: max-content;width: 886px;'>";
echo "<p class='contenu'>Objectif : Réaliser une application web de gestion et d'édition de factures</p>
<p class='contenu'>Description : Dans le cadre de mon stage de BUT2, j'ai réalisé une application web en utilisant React et Next.js pour le front-end et Java avec SpringBoot pour le back-end</p>
<p class='contenu'>Formation où la réalisation a été faite : IUT de Vélizy (Stage chez la société Goupil Conseil)</p>
<p class='contenu'>Compétences utilisés dans la réalisation : </p>
<ul style='align-self: center'>
<li>Java</li>
<li>Next.js</li>
<li>React</li>
<li>HTML 5</li>
<li>CSS 3</li>
</ul>
<video width='800' playsinline autoplay muted loop style='margin: 10px auto'>
<source src='video/Stage_app_web.mp4' type='video/mp4'>
</video>
</div></body></html>";
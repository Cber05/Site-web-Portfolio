<?php
require_once("barre_nav.php");
echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>';
nav(6);
echo '<table style="">
<tr>
<td><p style="text-align: center">Nom</p></td>
<td><p style="text-align: center">Berard</p></td>
</tr>
<tr>
<td><p style="text-align: center">Prénom</p></td>
<td><p style="text-align: center">Clément</p></td>
</tr>
<tr>
<td style="display: flex;"><img src="image/email.png" alt="email" width="20" style="margin: auto"></td>
<td><p style="text-align: center">clement.berard05@outlook.fr</p></td>
</tr>
<tr>
<td style="display: flex"><img src="image/telephone.webp" alt="phone" width="20" style="margin: auto"></td>
<td><p style="text-align: center">06.50.67.75.03</p></td>
</tr>
<tr>
<td style="display: flex"><img src="image/linkedIn.png " alt="linkedin" width="20" style="margin: auto"></td>
<td><p style="text-align: center">https://www.linkedin.com/in/clément-berard-914101344/</p></td>
</tr>
</table>
</body></html>';
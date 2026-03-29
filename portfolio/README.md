Avant de lancer ce portfolio, il vous faudra faire des prérequis
<ul>
<li>Installer le dossier sur l'ordinateur et conserver <b>l'adresse</b> du dossier principal</li>
<li>Installer <b>Xampp</b> : une application permetant de faire marcher des serveur web. Lors de l'installation, <b>Apache</b> doit être activé</li>
<li>Dans <b>Xampp</b>, sur la ligne du module <b>Apache</b>, cliquer sur <b>Config</b> et sélectionner <b>Apache (httpd.conf)</b></li>
<li>Un fichier devrait s'ouvrir. En fin de fichier, écrire le code suivant :<br>
<code>Alias /nom_du_dossier adresse_du_dossier\nom_du_dossier<br>
&lt;Directory adresse_du_dossier\nom_du_dossier&gt;<br>
Require all granted<br>
Options Indexes<br>
&lt;/Directory&gt;</code>
</li>
<li>Sauvegarder le fichier et activer le bouton <b>start</b> à codé du module apache</li>
<li>Une fois que la couleur du module passe au vert, ouvrer votre navigateur et taper <code>localhost/portfolio/accueil.php</code></li>
</ul>


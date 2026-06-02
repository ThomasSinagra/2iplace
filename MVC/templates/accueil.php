<?php

//C'est la propriété php_self qui nous l'indique : 
// Quand on vient de index : 
// [PHP_SELF] => /chatISIG/index.php 
// Quand on vient directement par le répertoire templates
// [PHP_SELF] => /chatISIG/templates/accueil.php

// Si la page est appelée directement par son adresse, on redirige en passant pas la page index
// Pas de soucis de bufferisation, puisque c'est dans le cas où on appelle directement la page sans son contexte
if (basename($_SERVER["PHP_SELF"]) != "index.php")
{
	header("Location:../index.php?view=accueil");
	die("");
}

?>

<style>
  body{
    background-image: url('ressources/bg.png');
    background-size: cover;
  }
</style>

<div class="hero-center">
  <img src="ressources/FullLogo.png" alt="2i/place" class="big-logo anti-pixel">
  <span id="text-under-title">La toile n'attend que vous</span>
</div>

<?php
if (!valider("connecte","SESSION")){
  echo '<div class="btn-group-under-logo">';
  echo '<a href="index.php?view=login" class="btn-connecter">Se connecter</a>';
  echo '<a href="index.php?view=register" class="btn-inscription">S\'inscrire</a>';
  echo '</div>';
}
?>
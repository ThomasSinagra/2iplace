<?php

// Si la page est appelée directement par son adresse, on redirige en passant pas la page index
if (basename($_SERVER["PHP_SELF"]) != "index.php")
{
	header("Location:../index.php?view=login");
	die("");
}

// Chargement eventuel des données en cookies
$login = valider("login", "COOKIE");
$passe = valider("passe", "COOKIE");
$checked = "";
$msg = valider("msg");

if (valider("remember", "COOKIE"))
{
    $checked = "checked";
}
?>



<p class="lead">
<div class="bloc-info-login">
  <form role="form" action="controleur.php">
    <?php
    if ($msg == "erreur")
    {
        echo "<div class=\"login-elt\"><p>Identifiants incorrects.</p></div>";
    }
    ?>
    <div class="login-elt">
      <label for="email"></label>
      <input type="text" class="form-control text-form" id="email" name="login" placeholder="Email" value="<?php echo $login;?>" required>
    </div>
    <div class="login-elt">
      <label for="pwd"></label>
      <input type="password" class="form-control text-form" id="pwd" name="passe" placeholder="Mot de passe" value="<?php echo $passe;?>" required>
    </div>
    <div class="checkbox login-elt">
      <label><input type="checkbox" name="remember" <?php echo $checked;?> >Se souvenir de moi</label>
    </div>
    <button type="submit" name="action" value="Connexion" class="login-elt valider-form">Connexion</button>
  </form>
</div>

</p>

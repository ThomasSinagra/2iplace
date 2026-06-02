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
$msg = valider("msg");

if (valider("remember", "COOKIE"))
{
    $checked = "checked";
}
$checked = "";
?>


<p class="lead">
<div class="bloc-info-login">
  <form role="form" action="controleur.php">
    <?php
    if ($msg == "mail")
    {
        echo "<div class=\"login-elt\"><p>L'adresse email doit se terminer par @centralelille.fr</p></div>";
    }
    if ($msg == "erreur")
    {
        echo "<div class=\"login-elt\"><p>Veuillez remplir tous les champs et vérifier les mots de passe.</p></div>";
    }
    ?>
    <div class="login-elt">
      <label for="email"></label>
      <input type="text" class="form-control text-form" id="email" name="login" placeholder="Email" value="<?php echo $login;?>" required>
    </div>
    <div class="login-elt">
      <label for="pseudo"></label>
      <input type="text" class="form-control text-form" id="pseudo" name="pseudo" placeholder="Pseudo" value="" required>
    </div>
    <div class="login-elt">
        <label for="pwd"></label>
        <input type="password" class="form-control text-form" id="pwd" name="passe" placeholder="Mot de passe" value="<?php echo $passe;?>" required>
    </div>
    <div class="login-elt">
      <label for="email"></label>
      <input type="password" class="form-control text-form" id="pwd validation" name="passe validation" placeholder="Valider mot de passe" value="" required>
    </div>
    <div class="checkbox login-elt">
      <label><input type="checkbox" name="remember" <?php echo $checked;?> >Se souvenir de moi</label>
    </div>
    <button type="submit" name="action" value="Inscription" class="login-elt valider-form">Inscription</button>
  </form>
</div>

</p>

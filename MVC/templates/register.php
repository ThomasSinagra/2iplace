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
if ($checked = valider("remember", "COOKIE")) $checked = "checked"; 

?>



<p class="lead">
<div class="bloc-info-login">
  <form role="form" action="controleur.php">
    <div class="login-elt">
      <label for="email"></label>
      <input type="text" class="form-control text-form" id="email" name="login" placeholder="Email" value="<?php echo $login;?>" >
    </div>
    <div class="login-elt">
      <label for="pseudo"></label>
      <input type="text" class="form-control text-form" id="pseudo" name="pseudo" placeholder="Pseudo" value="" >
    </div>
    <div class="login-elt">
        <label for="pwd"></label>
        <input type="password" class="form-control text-form" id="pwd" name="passe" placeholder="Mot de passe" value="<?php echo $passe;?>">
    </div>
    <div class="login-elt">
      <label for="email"></label>
      <input type="password" class="form-control text-form" id="pwd validation" name="passe validation" placeholder="Valider mot de passe" value="<?php echo $login;?>" >
    </div>
    <div class="checkbox login-elt">
      <label><input type="checkbox" name="remember" <?php echo $checked;?> >Se souvenir de moi</label>
    </div>
    <button type="submit" name="action" value="Inscription" class="login-elt valider-form">Connexion</button>
  </form>
</div>

</p>





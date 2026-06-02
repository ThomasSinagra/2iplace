<?php

if (basename($_SERVER["PHP_SELF"]) != "index.php")
{
    header("Location:../index.php?view=login");
    die("");
}

$pseudo = "";
$mail = "";

if (!valider("connecte", "SESSION"))
{
    header("Location: index.php?view=accueil");
    die("");
}

$idUser = valider("idUser", "SESSION");
$infos = getUserInfo($idUser);

if ($infos)
{
    $pseudo = $infos[0]["pseudo"];
    $mail = $infos[0]["mail"];
}
?>
<div class="bloc-info-login">
    <form action="controleur.php" method="post">
        <input type="hidden" name="action" value="ModifierProfil" />
        <div class="login-elt bloc-info">
            <label>Adresse E-mail</label>
            <input type="text" name="mail" value="<?php echo $mail; ?>" readonly="readonly" class="form-control text-form" />
        </div>
        <div class="login-elt bloc-info">
            <label>Pseudo</label>
            <input type="text" name="pseudo" value="<?php echo $pseudo; ?>" class="form-control text-form" />
        </div>
        <div class="login-elt bloc-info">
            <label>Mot de passe</label>
            <input type="password" name="passe" value="" placeholder="Nouveau mot de passe" class="form-control text-form" />
        </div>
        <div class="login-elt bloc-info">
            <label>Confirmer le mot de passe</label>
            <input type="password" name="passe_confirm" value="" placeholder="Confirmer le nouveau mot de passe" class="form-control text-form" />
        </div>
        <button type="submit" class="login-elt valider-form" style="margin-top: calc(min(3vh,30px));">Enregistrer</button>
    </form>
    <br />
    <form action="controleur.php" method="get">
        <input type="hidden" name="action" value="Logout" />
        <button type="submit" class="login-elt valider-form" style="width: 220px;">Se déconnecter</button>
    </form>
    <br />
    <form action="controleur.php" method="post" onsubmit="return confirm('Sûr ? Votre compte partira dans les backrooms') && confirm('T\'es vraaaaaaaiment sur ?') && confirm('Sur sur sur ?');">
        <input type="hidden" name="action" value="SupprimerCompte" />
        <button type="submit" class="login-elt valider-form" style="width: 220px; background-color: #ff0000; color:white;">Supprimer mon compte</button>
    </form>
</div>

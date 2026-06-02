<?php

// Si la page est appelée directement par son adresse, on redirige en passant pas la page index
if (basename($_SERVER["PHP_SELF"]) != "index.php")
{
    header("Location:../index.php?view=login");
    die("");
}

include_once("libs/modele.php");
include_once("libs/maLibForms.php");

if (!valider("connecte", "SESSION") || !isAdmin($_SESSION["idUser"])) {
    header("Location: index.php?view=accueil");
    die("");
}

$users = null;
$tabLignes = null; //pas sur des null mdrr
$u = null;
$cbBanni = "";
$cbAdmin = "";


$users = listerUtilisateurs();
$tabLignes = array();


foreach ($users as $u)
{
    $cbBanni = false;
    if ($u["banni"] == 1)
    {
        $cbBanni = true;
    }

    $cbAdmin = false;
    if ($u["admin"] == 1)
    {
        $cbAdmin = true;
    }

    
    ob_start();
    mkRadioCb("checkbox", "banni[".$u['id']."]", "1", $cbBanni);
    $htmlBanni = ob_get_clean();

    ob_start();
    mkRadioCb("checkbox", "admin[".$u['id']."]", "1", $cbAdmin);
    $htmlAdmin = ob_get_clean();

    $tabLignes[] = array(
        "Id" => $u["id"],
        "Pseudo" => $u["pseudo"],
        "E-mail" => $u["mail"],
        "Banni" => $htmlBanni,
        "Admin" => $htmlAdmin
    );
}

?>

<div class="bloc-admin">
    <h2>Administration</h2>
    <?php 

    mkForm("controleur.php", "post"); 
    mkInput("hidden", "action", "UpdateAdmin"); 
    
    mkTable($tabLignes, array("Id", "Pseudo", "E-mail", "Banni", "Admin")); 
    
    echo "<br />\n";
 
    mkInput("submit", "btn_valider", "Valider", "class=\"btn-valider\""); 
    
    mkForm("controleur.php", "post"); 
    mkInput("hidden", "action", "resetToile"); 

    mkInput("submit", "btn_valider", "Reset la toile", "class=\"btn-reset\""); 
    endForm(); 
    ?>
</div>
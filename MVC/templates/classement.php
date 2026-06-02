<?php

if (basename($_SERVER["PHP_SELF"]) != "index.php")
{
    header("Location:../index.php");
    die("");
}

include_once("libs/modele.php");
include_once("libs/maLibForms.php");

$idUserConnecte = valider("idUser", "SESSION");
$mesPixelsPoses = 0;

if ($idUserConnecte !== false) {
    $mesPixelsPoses = getStatsUser($idUserConnecte);
}

$listeTop = getTopJoueurs();
$tabTopJoueurs = array();
$rangTop = 1;

foreach ($listeTop as $u) {
    $ligneTop["Rang"] = $rangTop;
    $ligneTop["Pseudo"] = htmlspecialchars($u["pseudo"]);
    $ligneTop["Pixels posés"] = $u["nombre_placements"];
    
    $tabTopJoueurs[] = $ligneTop;
    $rangTop = $rangTop + 1;
}

$listeDominance = getDominanceToile();
$tabCouleurs = array();
$rangCouleur = 1;

foreach ($listeDominance as $sc) {
    $ligneCouleur["Rang"] = $rangCouleur;
    $ligneCouleur["Couleur"] = $sc["nom_couleur"];
    $ligneCouleur["Présence actuelle"] = $sc["nb_pixels"] . " pixels";
    
    $tabCouleurs[] = $ligneCouleur;
    $rangCouleur = $rangCouleur + 1;
}

$listeHeatmap = getStatsHeatmap();
$tabHeatmap = array();
$limiteH = 0;

foreach ($listeHeatmap as $h) {
    if ($limiteH >= 10) {
        break;
    }
    
    $ligneH["Coord X"] = $h["X"];
    $ligneH["Coord Y"] = $h["Y"];
    $ligneH["Remplacements"] = $h["nombre_placements"] . " fois";
    
    $tabHeatmap[] = $ligneH;
    $limiteH = $limiteH + 1;
}

$listeVandales = getVandales();
$tabVandales = array();
$limiteV = 0;

foreach ($listeVandales as $v) {
    if ($limiteV >= 10) {
        break;
    }
    
    $ligneV["Pseudo"] = htmlspecialchars($v["pseudo"]);
    $ligneV["Coord X"] = $v["X"];
    $ligneV["Coord Y"] = $v["Y"];
    
    $tabVandales[] = $ligneV;
    $limiteV = $limiteV + 1;
}

?>

<div class="container">
    
    <?php
    if ($idUserConnecte !== false) {
        echo "<div>\n";
        echo "<h2>Mes statistiques</h2>\n";
        echo "<p>Vous avez posé " . $mesPixelsPoses . " pixels sur la toile.</p>\n";
        echo "</div>\n";
    }
    ?>

    <div>
        <h2>Top 10 des joueurs</h2>
        <?php mkTable($tabTopJoueurs, array("Rang", "Pseudo", "Pixels posés")); ?>
    </div>

    <div>
        <h2>Couleurs dominantes</h2>
        <?php mkTable($tabCouleurs, array("Rang", "Couleur", "Présence actuelle")); ?>
    </div>

    <div>
        <h2>Zones de conflit</h2>
        <p>Les 10 pixels les plus disputés sur la toile.</p>
        <?php mkTable($tabHeatmap, array("Coord X", "Coord Y", "Remplacements")); ?>
    </div>

    <div>
        <h2>Pixels vandalisés</h2>
        <p>Les 10 derniers pixels posés par des joueurs bannis.</p>
        <?php
        if (count($tabVandales) > 0) {
            mkTable($tabVandales, array("Pseudo", "Coord X", "Coord Y"));
        } else {
            echo "<p>Aucun pixel vandalisé.</p>\n";
        }
        ?>
    </div>

</div>
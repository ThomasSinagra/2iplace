<?php

if (basename($_SERVER["PHP_SELF"]) != "index.php")
{
    header("Location:../index.php");
    die("");
}

include_once("libs/modele.php");
include_once("libs/maLibForms.php");


$idUserConnecte = false;
$mesPixelsPoses = 0;

$top = array();
$tabTopJoueurs = array();
$rang = 1;
$u = null;

$statsCouleurs = array();
$resC = array();
$dictCouleurs = array();
$c = null;
$tabCouleurs = array();
$sc = null;
$nomCol = "";

$heatmap = array();
$tabHeatmap = array();
$limite = 0;
$h = null;

$vandales = array();
$tabVandales = array();
$limiteV = 0;
$v = null;

// stats perso
$idUserConnecte = valider("idUser", "SESSION");
if ($idUserConnecte !== false)
{
    $mesPixelsPoses = getStatsUser($idUserConnecte);
}

// top 10
$top = getTopJoueurs();
foreach ($top as $u)
{
    $tabTopJoueurs[] = array(
        "rang" => $rang,
        "pseudo" => htmlspecialchars($u["pseudo"]),
        "pixels poses" => $u["nombre_placements"]
    );
    $rang++;
}

// couleurs dominanttes
$statsCouleurs = getDominanceCouleurs();
$resC = getCouleurs();

foreach ($resC as $c)
{
    $dictCouleurs[$c["id_couleur"]] = $c["nom_couleur"];
}

$rang = 1;
foreach ($statsCouleurs as $sc)
{
    $nomCol = isset($dictCouleurs[$sc["id_couleur"]]) ? $dictCouleurs[$sc["id_couleur"]] : "Inconnu";
    $tabCouleurs[] = array(
        "rang" => $rang,
        "couleur" => $nomCol,
        "presence actuelle" => $sc["presence_actuelle"] . " pixels",
        "total" => $sc["total"] . " fois"
    );
    $rang++;
}

// heatmap
$heatmap = getStatsHeatmap();
foreach ($heatmap as $h)
{
    if ($limite >= 10)
    {
        break;
    }
    
    $tabHeatmap[] = array(
        "coord x" => $h["X"],
        "coord y" => $h["Y"],
        "remplacements" => $h["nombre_placements"]." fois"
    );
    $limite++;
}

// vandales
$vandales = getVandales();
foreach ($vandales as $v)
{
    if ($limiteV >= 10)
    {
        break;
    }
    
    $tabVandales[] = array(
        "pseudo" => htmlspecialchars($v["pseudo"]),
        "coord x" => $v["X"],
        "coord y" => $v["Y"]
    );
    $limiteV++;
}

?>

<div class="container">
    
    <!-- stat perso -->
    <?php
    if ($idUserConnecte !== false)
    {
        echo "<div>\n";
        echo "<h2>mes statistiques</h2>\n";
        echo "<p>vous avez pose " . $mesPixelsPoses . " pixels sur la toile</p>\n";
        echo "</div>\n";
    }
    ?>

    <!-- top 10 -->
    <div>
        <h2>top 10 des joueurs</h2>
        <?php mkTable($tabTopJoueurs, array("rang", "pseudo", "pixels poses")); ?>
    </div>

    <!-- dominance couleurs -->
    <div>
        <h2>couleurs dominantes</h2>
        <?php mkTable($tabCouleurs, array("rang", "couleur", "presence actuelle", "total")); ?>
    </div>

    <!-- heatmap -->
    <div>
        <h2>zones de conflit</h2>
        <p>les 10 pixels les plus disputes sur la toile.</p>
        <?php mkTable($tabHeatmap, array("coord x", "coord y", "remplacements")); ?>
    </div>

    <!-- vandales -->
    <div>
        <h2>pixels vandalises</h2>
        <p>les 10 derniers pixels poses par des joueurs bannis.</p>
        <?php
        if (count($tabVandales) > 0)
        {
            mkTable($tabVandales, array("pseudo", "coord x", "coord y"));
        }
        else
        {
            echo "<p>aucun pixel vandalise</p>\n";
        }
        ?>
    </div>

</div>
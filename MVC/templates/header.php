<?php
if (basename($_SERVER["PHP_SELF"]) != "index.php") {
    header("Location:../index.php");
    die("");
}
echo "<?xml version=\"1.0\" encoding=\"utf-8\" ?>";
?>
<!DOCTYPE html>
<html lang="fr">
<head>  
    <meta charset="utf-8" />
    <title>2i/PLACE</title>
    <link rel="stylesheet" type="text/css" href="css/2iplace.css">
    <link rel="icon" type="image/x-icon" href="favicon.png">
    <script src="js/jquery.js"></script>
</head>
<body>

<header class="main-navbar">

    <div class="nav-left-group">
        <a href="index.php?view=accueil" class="logo-link">
            <img src="ressources/2i.png" alt="2i/" class="mini-logo anti-pixel">
			<!--  -->

        </a>
        <nav class="nav-links">

            <a href="index.php?view=toile" class="nav-item">Toile</a>
            <a href="index.php?view=classement" class="nav-item">Classement</a>
            <?php
            if (valider("connecte", "SESSION"))
            {
                echo '<a href="index.php?view=profil" class="nav-item">Mon profil</a>';
                include_once("libs/modele.php");
                if (isAdmin($_SESSION["idUser"]))
                {
                    echo '<a href="index.php?view=console_gestion" class="nav-item">Administration</a>';
                }
            }
            ?>

        </nav>
    </div>

    <div class="nav-right-group">
        <?php if (!valider("connecte","SESSION")){
            echo '<a href="index.php?view=login" class="btn-connecter">Se connecter</a>';
		}
		else{
			echo "<!-- code pour les autres trucs a faire -->";
		}
		?>
    </div>
</header>

<!---<div class="container"> --->
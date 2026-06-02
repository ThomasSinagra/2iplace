<?php
include_once("libs/modele.php");

$idUser = false;
$banni = false;
$afficherInterface = false;

// verif connexion ou ban 
if (valider("connecte", "SESSION"))
{
    $idUser = valider("idUser", "SESSION");
    $banni = isBanni($idUser);
    
    if ($banni == false)
    {
        $afficherInterface = true;
    }
}
?>

<canvas id="board" width="100" height="100"></canvas>

<?php
if ($afficherInterface == true)
{
?>
<div id="barre inferieur" class="rectangle-bottom">
    <div class="color-pick-rectangle">
        <div class="rectangle-color white"></div>
        <div class="rectangle-color silver"></div>
        <div class="rectangle-color gray"></div>
        <div class="rectangle-color black"></div>

        <div class="rectangle-color red"></div>
        <div class="rectangle-color maroon"></div>
        <div class="rectangle-color fuchsia"></div>

        <div class="rectangle-color yellow"></div>
        <div class="rectangle-color olive"></div>

        <div class="rectangle-color lime"></div>
        <div class="rectangle-color green"></div>
        <div class="rectangle-color teal"></div>

        <div class="rectangle-color aqua"></div>
        <div class="rectangle-color blue"></div>
        <div class="rectangle-color navy"></div>
        <div class="rectangle-color purple"></div>
    </div>
    <div id="affichage-stock"></div>
</div>
<?php
}
?>


<script src="http://localhost:3000/socket.io/socket.io.js"></script>
<script>
    
    // init données users
    // C'est immonde je sais, mais c'est un bon moyen que j'ai trouvé pour pas devoir faire des aller retour avec le PHP pour obtenir les variables :(
    let id_temp = <?php echo isset($_SESSION['idUser']) ? $_SESSION['idUser'] : 0; ?>;
    const iduser = id_temp;

    let pseudo_temp = "<?php echo isset($_SESSION['pseudo']) ? $_SESSION['pseudo'] : 'Anonyme'; ?>";
    const PSEUDO_UTILISATEUR = pseudo_temp;

    let stock_temp = <?php echo isset($_SESSION['stock_de_pixel']) ? (int)$_SESSION['stock_de_pixel'] : 10; ?>;
    const STOCK_INITIAL = stock_temp;
</script>
<script src="js/toile.js"></script>
<?php


// inclure ici la librairie faciliant les requêtes SQL
include_once("maLibSQL.pdo.php");

// modération
function listerUtilisateurs($classe = "both")
{
    $SQL = "SELECT * FROM users";
    
    if ($classe == "bl")
    {
        $SQL .= " WHERE banni=1";
    }
    
    if ($classe == "nbl")
    {
        $SQL .= " WHERE banni=0";
    }
    return parcoursRs(SQLSelect($SQL));
}

function banUser($idUser, $idAdmin, $raison)
{
    // ban
    $SQL = "UPDATE users SET banni=1 WHERE id='$idUser'";
    SQLUpdate($SQL);

    // log
    $SQL = "INSERT INTO bans_logs(id_user, id_admin, raison, date_action) VALUES('$idUser', '$idAdmin', '$raison', NOW())";
    SQLInsert($SQL);
}

function debanUser($idUser)
{
    $SQL = "UPDATE users SET banni=0 WHERE id='$idUser'";
    SQLUpdate($SQL);
}

function promoteAdmin($idUser)
{
    $SQL = "UPDATE users SET admin=1 WHERE id='$idUser'";
    SQLUpdate($SQL);
}

function demoteAdmin($idUser)
{
    $SQL = "UPDATE users SET admin=0 WHERE id='$idUser'";
    SQLUpdate($SQL);
}

function isAdmin($idUser)
{
    $SQL = "SELECT admin FROM users WHERE id='$idUser'";
    $res = parcoursRs(SQLSelect($SQL));
    if (count($res) > 0) {
        return $res[0]['admin'] == 1;
    }
    return false;
}

function verifUserBdd($mail,$passe)
{
	// Vérifie l'identité d'un utilisateur 
	// dont les identifiants sont passes en paramètre
	// renvoie faux si user inconnu
	// renvoie l'id de l'utilisateur si succès

	// 2iPlace : Ici on a changé ce qui est en commentaire pour adapter à notre BDD
	//$SQL="SELECT id FROM users WHERE pseudo='$login' AND passe='$passe'";
	$SQL = "SELECT mot_de_passe, id FROM users WHERE mail='$mail'";
    $res = parcoursRs(SQLSelect($SQL));

	//si on a un mail qui correspond, on check
    if (count($res) > 0) {
        $hash = $res[0]['mot_de_passe'];
		//La aussi trouvé sur plusieurs site qui parle du hachage
        if (password_verify($passe, $hash)) {
            return $res[0]['id'];
        }
    }
    return false;
	// si on avait besoin de plus d'un champ
	// on aurait du utiliser SQLSelect
}


// stats

function getStatsHeatmap()
{
    $SQL = "SELECT X, Y, nombre_placements FROM pixels ORDER BY nombre_placements DESC";
    return parcoursRs(SQLSelect($SQL));
}

function getStatsCouleurs()
{
    $SQL = "SELECT id_couleur, nom_couleur, placement FROM stats ORDER BY placement DESC";
    return parcoursRs(SQLSelect($SQL));
}

function getVandales()
{
    $SQL = "SELECT p.X, p.Y, u.pseudo, u.mail FROM pixels p JOIN users u ON p.id_user = u.id WHERE u.banni = 1";
    return parcoursRs(SQLSelect($SQL));
}

function getDominanceCouleurs()
{
    $SQL = "SELECT s.id_couleur, s.placement,  AS total, COUNT(p.couleur) AS presence_actuelle FROM stats s LEFT JOIN pixels p ON s.id_couleur = p.couleur GROUP BY s.id_couleur, s.placement ORDER BY presence_actuelle DESC";
    return parcoursRs(SQLSelect($SQL));
}

function getStatsUser($idUser)
{
    $SQL = "SELECT nombre_placements FROM users WHERE id='$idUser'";
    return SQLGetChamp($SQL);
}

function getTopJoueurs()
{
    // var
    $SQL = "";
    $SQL = "SELECT pseudo, nombre_placements FROM users ORDER BY nombre_placements DESC LIMIT 10";
    return parcoursRs(SQLSelect($SQL));
}

function getCouleurs()
{
    // var
    $SQL = "";
    $SQL = "SELECT id_couleur, nom_couleur FROM couleurs";
    return parcoursRs(SQLSelect($SQL));
}

function getClassementJoueurs()
{
    $SQL = "";
    $SQL = "SELECT pseudo, nombre_placements FROM users ORDER BY nombre_placements DESC";
    return parcoursRs(SQLSelect($SQL));
}

<<<<<<< HEAD
function resetToileBdd()
{
    $SQL = "";
    
    $SQL = "UPDATE pixels SET couleur = 0, id_user = NULL, nombre_placements = 0";
    return SQLUpdate($SQL);
}

function getUserPseudo($idUser)
{
    $SQL = "";
    
    $SQL = "SELECT pseudo FROM users WHERE id='$idUser'";
    return SQLGetChamp($SQL);
}

=======
function getDominanceToile()
{
    $SQL = "SELECT c.nom_couleur, COUNT(p.couleur) AS nb_pixels 
            FROM pixels p 
            JOIN couleurs c ON p.couleur = c.id_couleur 
            GROUP BY p.couleur, c.nom_couleur 
            ORDER BY nb_pixels DESC";
    return parcoursRs(SQLSelect($SQL));
}
>>>>>>> 8eeea815e6c684b325aac1e6bbd04a3c49cbf6ec
?>

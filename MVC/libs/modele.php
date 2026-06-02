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

function isBanni($idUser)
{
    $SQL = "SELECT banni FROM users WHERE id='$idUser'";
    $res = parcoursRs(SQLSelect($SQL));
    if (count($res) > 0)
    {
        return $res[0]['banni'] == 1;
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

function getVandales()
{
    $SQL = "SELECT p.X, p.Y, u.pseudo, u.mail FROM pixels p JOIN users u ON p.id_user = u.id WHERE u.banni = 1";
    return parcoursRs(SQLSelect($SQL));
}

function getStatsUser($idUser)
{
    $SQL = "SELECT nombre_placements FROM users WHERE id='$idUser'";
    return SQLGetChamp($SQL);
}

function getTopJoueurs()
{
    $SQL = "SELECT pseudo, nombre_placements FROM users ORDER BY nombre_placements DESC LIMIT 10";
    return parcoursRs(SQLSelect($SQL));
}

function resetToileBdd()
{   
    $SQL = "UPDATE pixels SET couleur = 0, id_user = NULL, nombre_placements = 0";
    return SQLUpdate($SQL);
}

function getUserPseudo($idUser)
{
    $SQL = "SELECT pseudo FROM users WHERE id='$idUser'";
    return SQLGetChamp($SQL);
}

function getDominanceToile()
{
    $SQL = "SELECT c.nom_couleur, COUNT(p.couleur) AS nb_pixels 
            FROM pixels p 
            JOIN couleurs c ON p.couleur = c.id_couleur 
            WHERE p.nombre_placements > 0 
            GROUP BY p.couleur, c.nom_couleur 
            ORDER BY nb_pixels DESC";
    return parcoursRs(SQLSelect($SQL));
}

function createUserBdd($pseudo, $passe, $mail, $photo)
{
    $SQL = "INSERT INTO users (pseudo, mot_de_passe, mail, nombre_placements, stock_de_pixel, temps_dernier_pixels, banni, admin, est_verifie, photo_de_profil) 
        VALUES ('$pseudo', '$passe', '$mail', 0, 10, 0, 0, 0, 0, '$photo')";
    return SQLInsert($SQL);
}

function UserAllowedToPlace($idUser)
{
    $SQL = "SELECT 1 
            FROM users 
            WHERE id = $idUser 
            AND (
                (banni = 0 AND stock_de_pixel > 0)
                OR admin = 1
            )";
            
    $reponse = SQLGetChamp($SQL);

    if ($reponse == 1)
    {
        return true;
    }
    else
    {
        return false;
    }
}

function updatePixelInDB($x, $y, $couleur, $idUser)
{
    $SQL_pixel = "UPDATE pixels SET couleur = $couleur, id_user = $idUser, nombre_placements = nombre_placements + 1 WHERE X = $x AND Y = $y";
    $maj_pixel = SQLUpdate($SQL_pixel);

    $SQL_user = "UPDATE users SET nombre_placements = nombre_placements + 1 WHERE id = $idUser";
    $maj_user = SQLUpdate($SQL_user);

    return $maj_pixel;
}

function decrementStock($idUser)
{
    $SQL = "UPDATE users SET stock_de_pixel = stock_de_pixel - 1 WHERE id = $idUser AND stock_de_pixel > 0 AND admin = 0";
    return SQLUpdate($SQL);
}

function getUserInfo($idUser)
{
    $SQL = "SELECT pseudo, mail FROM users WHERE id='$idUser'";
    return parcoursRs(SQLSelect($SQL));
}

function updateUserInfos($idUser, $pseudo)
{
    $SQL = "UPDATE users SET pseudo='$pseudo' WHERE id='$idUser'";
    return SQLUpdate($SQL);
}

function updateUserPassword($idUser, $passeHache)
{
    $SQL = "UPDATE users SET mot_de_passe='$passeHache' WHERE id='$idUser'";
    return SQLUpdate($SQL);
}

function deleteUser($idUser)
{
    $SQL = "";
    $SQL2 = "";

    $SQL = "UPDATE pixels SET id_user = NULL WHERE id_user = '$idUser'";
    SQLUpdate($SQL);

    $SQL2 = "DELETE FROM users WHERE id = '$idUser'";
    return SQLDelete($SQL2);
}
?>
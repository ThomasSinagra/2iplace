<?php


function createUser($pseudo,$passe,$mail,$photo){
    if (!preg_match("/.*centralelille\.fr$/", $mail)) return false;

    // Hachage du mot de passe, Hugo me l'avais rappélé, j'ai trouvé ça sur plusieurs site donc je pense que c'est la meilleure solution
    $passeHache = password_hash($passe, PASSWORD_BCRYPT);

    createUserBdd($pseudo, $passeHache, $mail, $photo);
}

function CheckRegisterInfo($pseudo,$passe,$mail,$photo){
if (!preg_match("/.*@centralelille\.fr$/", $mail))
	{
		return false;
    }
    return true;
}

function createUserBdd($pseudo,$passe,$mail,$photo)
{
    // Ajout des apostrophes autour des variables pour valider la protection addslashes
    $SQL = "INSERT INTO users (pseudo, mot_de_passe, mail, nombre_placements, stock_de_pixel, temps_dernier_pixels, banni, admin, est_verifie, photo_de_profil) 
        VALUES ('$pseudo', '$passe', '$mail', 0, 10, 0, 0, 0, 0, '$photo')";
    return SQLInsert($SQL);
}

function UserAllowedToPlace($idUser)
{
    $idUser = (int) $idUser;
    $SQL = "";
    $reponse = null;
    
    // Vérifie si le joueur n'est pas banni ET s'il possède au moins 1 pixel en stock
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
    $x = (int) $x;
    $y = (int) $y;
    $couleur = (int) $couleur;
    $idUser = (int) $idUser;

    $SQL_pixel = "UPDATE pixels
            SET couleur = $couleur, id_user = $idUser
            WHERE X = $x AND Y = $y";
    $maj_pixel = SQLUpdate($SQL_pixel);

    $SQL_user = "UPDATE users
            SET nombre_placements = nombre_placements + 1
            WHERE id = $idUser";
    $maj_user = SQLUpdate($SQL_user);

    return $maj_pixel;
}

function decrementStock($idUser)
{
    $idUser = (int) $idUser;
    $SQL = "UPDATE users SET stock_de_pixel = stock_de_pixel - 1 WHERE id = $idUser AND stock_de_pixel > 0 AND admin = 0";
    return SQLUpdate($SQL);
}


?>
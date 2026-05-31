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
}

function createUserBdd($pseudo,$passe,$mail,$photo)
{
    // Ajout des apostrophes autour des variables pour valider la protection addslashes
    $SQL = "INSERT INTO users (pseudo, mot_de_passe, mail, nombre_placements, stock_de_pixel, temps_dernier_pixels, banni, admin, est_verifie, photo_de_profil) 
        VALUES ('$pseudo', '$passe', '$mail', 0, 10, 0, 0, 0, 0, '$photo')";
    return SQLInsert($SQL);
}

function UserAllowedToPlace($idUser){
    // Pour le moment, on ne se focus pas sur le fait d'avoir un cooldown
    return TRUE
}

function updatePixelInDB($x, $y, $couleur, $idUser);
{
    $SQL = ""
}


?>
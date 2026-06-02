<?php

function createUser($pseudo, $passe, $mail, $photo)
{
    $passeHache = "";
    
    if (!preg_match("/.*centralelille\.fr$/", $mail))
    {
        return false;
    }


    $passeHache = password_hash($passe, PASSWORD_BCRYPT);
    createUserBdd($pseudo, $passeHache, $mail, $photo);
}

?>
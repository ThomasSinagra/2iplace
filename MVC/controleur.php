<?php
session_start();

	include_once "libs/maLibUtils.php";
	include_once "libs/maLibSQL.pdo.php";
	include_once "libs/maLibSecurisation.php"; 
	include_once "libs/modele.php"; 
	include_once "libs/maLib2iPlace.php"; 

	$addArgs = "";

	if ($action = valider("action"))
	{
		ob_start ();
		echo "Action = '$action' <br />";
		// ATTENTION : le codage des caractères peut poser PB si on utilise des actions comportant des accents... 
		// A EVITER si on ne maitrise pas ce type de problématiques

		/* TODO: A REVOIR !!
		// Dans tous les cas, il faut etre logue... 
		// Sauf si on veut se connecter (action == Connexion)

		if ($action != "Connexion") 
			securiser("login");
		*/

		// Un paramètre action a été soumis, on fait le boulot...
		switch($action)
		{
			
			
			// Connexion //////////////////////////////////////////////////
			case 'Connexion' :
				// On verifie la presence des champs login et passe
				if ($login = valider("login"))
				if ($passe = valider("passe"))
				{
					// On verifie l'utilisateur, 
					// et on crée des variables de session si tout est OK
					// Cf. maLibSecurisation
					if (verifUser($login,$passe)) {
						// tout s'est bien passé, doit-on se souvenir de la personne ? 
						if (valider("remember")) {
							setcookie("login",$login , time()+60*60*24*30);
							setcookie("passe",$passe, time()+60*60*24*30);
							setcookie("remember",true, time()+60*60*24*30);
						} else {
							setcookie("login","", time()-3600);
							setcookie("passe","", time()-3600);
							setcookie("remember",false, time()-3600);
						}

					}	
				}
			break;
			
			case 'Inscription':
				
				$photo = 0;
				if ($mail = valider("login"))
				if ($pseudo = valider("pseudo"))
				if ($passe = valider("passe"))
				{
					// createUser gère le hachage et l'insertion
					createUser($pseudo, $passe, $mail, $photo);			
					
					if (verifUser($mail, $passe)) {
						if (valider("remember")) {
							setcookie("login", $mail, time()+60*60*24*30);
							setcookie("passe", $passe, time()+60*60*24*30);
						}
					}	
				}
			break;

			case 'Logout' :
				session_destroy();
			break;


			case 'api_update_pixel':
                ob_clean(); // Apparement c'est important, CF : https://stackoverflow.com/questions/45973045/extra-characters-on-php-json-return
                header('Content-Type: application/json'); // pour présiser au client que c'est du json
				// Pour le header, comme les json_encode, CF : https://stackoverflow.com/questions/4064444/returning-json-from-a-php-script

                $x = valider("X");
                $y = valider("Y");
                $couleur = valider("couleur");
                $idUser = valider("idUser");

                if ($x !== false && $y !== false && $couleur !== false && $idUser !== false) {
                    if(UserAllowedToPlace($idUser)){
                        updatePixelInDB($x, $y, $couleur, $idUser);
                        decrementStock($idUser);
                        echo json_encode(["statut" => "succes"]);
                    }
                    else{
                        echo json_encode(["statut" => "notEnough"]);
                    }
                } else {
                    echo json_encode(["statut" => "erreur"]);
                }
                
                die();
            break;

			case 'Valider' :
				if (!valider("connecte", "SESSION") || !isAdmin(valider("idUser", "SESSION")))
				{
					header("Location: index.php?view=accueil");
					die("");
				}
				$users = listerUtilisateurs();
				$tabBanni = valider("banni", "POST");
				$tabAdmin = valider("admin", "POST");
				$idAdmin = valider("idUser", "SESSION");

				foreach ($users as $u)
				{
					$id = $u["id"];


					// gerer ban
					if ($tabBanni && isset($tabBanni[$id]))
					{
						if ($u["banni"] == 0)
						{
							banUser($id, $idAdmin, "console");
						}
					}
					else
					{
						if ($u["banni"] == 1)
						{
							debanUser($id);
						}
					}

					// gerer admin
					if ($tabAdmin && isset($tabAdmin[$id]))
					{
						if ($u["admin"] == 0)
						{
							promoteAdmin($id);
						}
					}
					else
					{
						if ($u["admin"] == 1)
						{
							demoteAdmin($id);
						}
					}
				}
				$addArgs = "?view=console_gestion";
			break;

			case 'resetToile' :
                $options = array();
                $context = null;

                if (!valider("connecte", "SESSION") || !isAdmin(valider("idUser", "SESSION")))
                {
                    header("Location: index.php?view=accueil");
                    die("");
                }

                resetToileBdd();

                // nodejs
                $options = array(
                    'http' => array(
                        'method'  => 'POST'
                    )
                );
                $context  = stream_context_create($options);
                file_get_contents('http://localhost:3000/api/reset_toile', false, $context);

                $addArgs = "?view=console_gestion";
			break;

		}

	}

	// On redirige toujours vers la page index, mais on ne connait pas le répertoire de base
	// On l'extrait donc du chemin du script courant : $_SERVER["PHP_SELF"]
	// Par exemple, si $_SERVER["PHP_SELF"] vaut /chat/data.php, dirname($_SERVER["PHP_SELF"]) contient /chat

	$urlBase = "index.php"; 
	header("Location: " . $urlBase . $addArgs);


	// On écrit seulement après cette entête
	ob_end_flush();
	
?>

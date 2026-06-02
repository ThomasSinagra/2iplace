// CF https://www.youtube.com/watch?v=GdYVTWujYD8 & https://www.youtube.com/watch?v=7uwRTSYq5lY & https://www.youtube.com/watch?v=zWSvb5t_zH4

// Stp pense à bien commenter, j'ai presque jamais touché au Node.js donc c'est pas ultra facile de lire tout

// Etat de marche : fonctionne (pense a pas push si ca marche plus, met le dans le .gitignore alros)

// ------------------------------------ Init ------------------------------------


let cacheToile = { toile: [], couleurs: [] };


const express = require('express');
const http = require('http');
const { Server } = require('socket.io');
const mysql = require('mysql2');

// init express & serv http
const app = express();
const server = http.createServer(app);

// init socket.io
const io = new Server(server, {
    cors: {
        origin: "*",
        methods: ["GET", "POST"]
    }
});



// ------------------------------------ Fonctions ------------------------------------


// objet connexion mysql
// on à dit qu'on utilisait les id de base (ceux utilisés par le prof aux TP) le temps de dev
const connexionBDD = mysql.createConnection({
    host: 'localhost',
    user: 'root',
    password: 'mysql',
    database: '2i/place'
});

// test co bdd
connexionBDD.connect(function(error) 
{
    if (error) 
    {
        console.error('Erreur :', error.stack);
        return;
    }
    console.log('Database sucessfully connected \nThread : ' + connexionBDD.threadId);
});



/* 2 nouvelles fonction pour corriger celle en commentaire en bas du fichier (cf "Ancienne fonction 1")
On cherche ici non pas a pull toute la BDD pour l'envoyer a tout le monde, mais la pull une fois
Garder l'objet JSON qui est crée et ensuite l'envoyer à chaque nouvelle personne qui se connecte
*/

//dcp cette fonction la créée l'objet JSON en faisant un pull de la BBD
//assez lourds le pull, donc possible que ca lag, à tester quand on aura fini
function initialiserCacheToile() {
    const reqCouleurs = "SELECT id_couleur, nom_couleur, code_hexadecimal FROM couleurs";
    
    connexionBDD.query(reqCouleurs, function(errCouleurs, resCouleurs) {
        let i = 0;
        if (errCouleurs) {
            console.error('Erreur SQL couleurs :', errCouleurs);
            return;
        }
        
        cacheToile.couleurs = [];
        for (i = 0; i < resCouleurs.length; i++) {
            let ligne = resCouleurs[i];
            let couleur = {
                id: ligne.id_couleur,
                nom_couleur: ligne.nom_couleur,
                code_hexa: ligne.code_hexadecimal
            };
            cacheToile.couleurs.push(couleur);
        }
        
        console.log('Cache couleurs initialisé');

        const reqPixels = `
            SELECT p.X, p.Y, c.nom_couleur, u.pseudo, u.photo_de_profil
            FROM pixels AS p
            JOIN users as u on p.id_user = u.id
            JOIN couleurs as c on p.couleur = c.id_couleur
        `;
        
        connexionBDD.query(reqPixels, function(error, resultats) {
            if (error) {
                console.error('Erreur SQL initi cache  :', error);
                return;
            }
            
            cacheToile.toile = [];
            for (let i = 0; i < resultats.length; i++) {
                let ligne = resultats[i];
                cacheToile.toile.push({
                    coords: [ligne.X, ligne.Y],
                    color: ligne.nom_couleur,
                    owner: ligne.pseudo,
                    pp: ligne.photo_de_profil
                });
            }
            
            console.log('Cache toile initialisé');
        });
    });
}


//celle la envoie au client, ca prend un objet socket, qui est en gros le tunnel du client qu'on vise
function envoyerToileAClient(socket) {
    socket.emit('reception_toile', cacheToile);
}


// pas besoin d'explcation de fou, ça se lie tout seul, on maj le cache
function mettreAJourPixelDansCache(X, Y, couleur, pseudo, pp) {
    let pixel = null;
    for (let i = 0; i < cacheToile.toile.length; i++) {
        if (cacheToile.toile[i].coords[0] === X && cacheToile.toile[i].coords[1] === Y) {
            pixel = cacheToile.toile[i];
            break; 
        }
    }
    if (pixel) {
        pixel.color = couleur;
        pixel.owner = pseudo;
        pixel.pp = pp;
    } else {
        //pixel existait pas (nouvelles coo)
        cacheToile.toile.push({ coords: [X, Y], color: couleur, owner: pseudo, pp: pp });
    }
}

// envoi du stock initial a un client spécifique
function envoyerStockAClient(socket, idUser) {
    if (idUser === undefined) {
    return;
    }
    if (idUser === 0) {
        return;
    }
    
    const reqStock = "SELECT stock_de_pixel, admin FROM users WHERE id = ?";
    connexionBDD.query(reqStock, [idUser], function(error, resultats) {
        if (error) {
            console.error('Erreur SQL récupération stock :', error);
            return;
        }
        if (resultats.length > 0) {
            socket.emit('reception_stock_initial', {
                stock: resultats[0].stock_de_pixel,
                admin: resultats[0].admin
            });
        }
    });
}

// stocks toutes les X minutes
// cf: https://stackoverflow.com/questions/8011962/schedule-node-js-job-every-five-minutes
function demarrerBoucleRechargeStock() {
    const TEMPS_RECHARGE_MS = 0.01 * 60 * 1000; // 1 minute (à ajuster selon besoin)
    const STOCK_MAX = 10;

    setInterval(function() {
        const reqRecharge = "UPDATE users SET stock_de_pixel = stock_de_pixel + 1 WHERE stock_de_pixel < ?";
        
        connexionBDD.query(reqRecharge, [STOCK_MAX], function(error, resultats) {
            if (error) {
                console.error('Erreur SQL lors du rechargement des stocks :', error);
                return;
            }
            console.log("Recharge stock : +1 pixel pour " + resultats.affectedRows + " joueurs.");
            
            // envoi d'un signal a tous les clients pour incrémenter leur interface
            io.emit('nouveau_pixel_stock');
        });
    }, TEMPS_RECHARGE_MS);
}


// nouvelle connexion websocket
// nouvelle connexion websocket
io.on('connection', function(socket) 
{
    console.log('id user connected : ' + socket.id);

    envoyerToileAClient(socket);

    // event demande de stock à la connexion
    socket.on('demande_stock_initial', function(idUser) {
        envoyerStockAClient(socket, idUser);
    });

    // event qd joueur pose pixel
    socket.on('demande_placement_pixel', function(donneesPixel) {
        
        /* Pour tout ce qui suis, se référer à ça :
        https://stackoverflow.com/questions/6158933/how-is-an-http-post-request-made-in-node-js
        https://stackoverflow.com/questions/11826384/calling-a-json-api-with-node-js
        https://stackoverflow.com/questions/17926126/calculate-string-length-in-bytes-in-nodejs
        https://stackoverflow.com/questions/9804777/how-to-test-if-a-string-is-json-or-not
        */
        
        let objCouleur = cacheToile.couleurs.find(c => c.nom_couleur.toLowerCase() === donneesPixel.couleur.toLowerCase());
        let idCouleur = objCouleur ? objCouleur.id : 0;

        //  on encode les aprametres
        var parametres = "X=" + encodeURIComponent(donneesPixel.X) + "&Y=" + encodeURIComponent(donneesPixel.Y) + "&couleur=" + encodeURIComponent(idCouleur) + "&idUser=" + encodeURIComponent(donneesPixel.idUser);

        // appel api post vers le serveur PHP
        var options = {
            hostname: 'localhost',
            port: 8000,
            path: '/controleur.php?action=api_update_pixel',
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'Content-Length': Buffer.byteLength(parametres)
            }
        };

        console.log("Debut REQUETE");
        console.log("Options HTTP  :", options);
        console.log("Parameteres envoyes :", parametres);

        var reqPost = http.request(options, function(res) {
            var buffer = "";
            
            // Node.js lit les réponses par petits blocs (chunks), il faut les assembler
            res.on('data', function(chunk) {
                buffer += chunk;
            });
            
            res.on('end', function() {
                console.log("code HTTP de retour :", res.statusCode);
                console.log("reponse brute du serv PHP :", buffer);

                if (res.statusCode === 200) {
                    var data = JSON.parse(buffer);
                    console.log("Réponse JSON valide :", data);
                    
                    if (data.statut === "succes") {
                        // on maj le cache si php confirme, c'est toujours lui le "chef"
                        mettreAJourPixelDansCache(donneesPixel.X, donneesPixel.Y, donneesPixel.couleur, donneesPixel.pseudo, donneesPixel.pp);
                        
                        // on infrome tous les joueurs
                        io.emit('maj_pixel', {
                            X: donneesPixel.X,
                            Y: donneesPixel.Y,
                            couleur: donneesPixel.couleur,
                            idUser: donneesPixel.idUser
                        });
                        
                        // On dit au joueur en question que c'est bon
                        socket.emit('reponse_placement', {
                            statut: 'valide',
                            X: donneesPixel.X,
                            Y: donneesPixel.Y
                        });
                    } else {
                        socket.emit('reponse_placement', { statut: 'refuse_par_serveur_PHP_sorry' });
                    }
                } else {
                    socket.emit('reponse_placement', { statut: 'erreur_communication' });
                }
                
                console.log("FIN REQUETE");
            });
        });

        // c'est pour voir facilement les erreurs
        reqPost.on('error', function(e) {
            console.log("err réseau vers PHP", e.message);
            socket.emit('reponse_placement', { statut: 'erreur_communication' });
            console.log("FIN REQUETE");
        });

        // envoi de la requête
        reqPost.write(parametres);
        reqPost.end();

    });

    socket.on('disconnect', function() 
    {
        console.log('id user deconnected :' + socket.id);
    });
});

// ecoute post reset
app.post('/api/reset_toile', function(req, res) 
{
    cacheToile.toile = [];
    io.emit('reception_toile', cacheToile);
    console.log('toile reset par admin');
    res.status(200).send('ok');
});

// listen
const PORT = 3000;
server.listen(PORT, function() 
{
    console.log('serv nodejs ecoute port :' + PORT);
});




// Initialisation du cache au démarrage du serveur
initialiserCacheToile();

demarrerBoucleRechargeStock();




//  ------------------------------------ Anciennes Fonctions / Brouillons ------------------------------------
//  Note : On garde ça ici pour mémoire le temps du dev, à supprimer pour la version finale.





/* recup pixels & envoi
function diffuserToileInitiale(socket)
{
    const reqPixels = "SELECT X, Y, couleur FROM pixels";
    
    connexionBDD.query(reqPixels, function(error, resultats)
    {
        if (error)
        {
            console.error('erreur sql :', error);
            return;
        }
        
        socket.emit('reception_toile', resultats);
    });
}
*/
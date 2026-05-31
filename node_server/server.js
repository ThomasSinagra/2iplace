// CF https://www.youtube.com/watch?v=GdYVTWujYD8 & https://www.youtube.com/watch?v=7uwRTSYq5lY & https://www.youtube.com/watch?v=zWSvb5t_zH4

// Stp pense à bien commenter, j'ai presque jamais touché au Node.js donc c'est pas ultra facile de lire tout

// Etat de marche : fonctionne (pense a pas push si ca marche plus, met le dans le .gitignore alros)

// ------------------------------------ Init ------------------------------------


let cacheToile = { toile: [] };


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
const connexionBDD = mysql.createConnection({
    host: 'localhost',
    user: 'lilian',
    password: 'ght8CD%E7apmp!',
    database: '2i_place'
});

// test co bdd
connexionBDD.connect(function(error) 
{
    if (error) 
    {
        console.error('Erreur :', error.stack);
        return;
    }
    //console.log('c ok pour la co à la bdd :) : ' + connexionBDD.threadId);
    //On vas mettre des vrais messages de log XD, le prof va se dire qu'on est con sinon si on met des logs comme ça
    console.log('Database sucessfully connected \nThread : ' + connexionBDD.threadId);
});



/* 2 nouvelles fonction pour corriger celle en commentaire en bas du fichier (cf "Ancienne fonction 1")
On cherche ici non pas a pull toute la BDD pour l'envoyer a tout le monde, mais la pull une fois
Garder l'objet JSON qui est crée et ensuite l'envoyer à chaque nouvelle personne qui se connecte
*/


//dcp cette fonction la créée l'objet JSON en faisant un pull de la BBD
//assez lourds le pull, donc possible que ca lag, à tester quand on aura fini
function initialiserCacheToile() {
    const reqPixels = `
        SELECT p.X, p.Y, p.couleur, u.pseudo, u.photo_de_profil
        FROM pixels AS p
        JOIN users as u on p.id_user = u.id
    `;

    connexionBDD.query(reqPixels, function(error, resultats) {
        if (error) {
            console.error('Erreur SQL initialisation cache :', error);
            return;
        }

        cacheToile.toile = resultats.map(row => ({
            coords: [row.X, row.Y],
            color: row.couleur,
            owner: row.pseudo,
            pp: row.photo_de_profil
        }));
        
        console.log('Cache toile initialisé avec ' + cacheToile.toile.length + ' pixels.');
    });
}


//celle la envoie au client, ca prend un objet socket, qui est en gros le tunnel du client qu'on vise
function envoyerToileAClient(socket) {
    socket.emit('reception_toile', cacheToile);
}


// Pas besoin d'explcation de fou, ça se lie tout seul, on maj le cache
function mettreAJourPixelDansCache(X, Y, couleur, pseudo, pp) {
    const pixel = cacheToile.toile.find(p => p.coords[0] === X && p.coords[1] === Y);
    if (pixel) {
        pixel.color = couleur;
        pixel.owner = pseudo;
        pixel.pp = pp;
    } else {
        //pixel existait pas (nouvelles coo)
        cacheToile.toile.push({ coords: [X, Y], color: couleur, owner: pseudo, pp: pp });
    }
}



// nouvelle connexion websocket
io.on('connection', function(socket) 
{
    console.log('id user connected : ' + socket.id);

    envoyerToileAClient(socket);

    // event qd joueur pose pixel
    socket.on('demande_placement_pixel', function(donneesPixel) {
        
        /* Pour tout ce qui suis, se référer à ça :
        https://stackoverflow.com/questions/6158933/how-is-an-http-post-request-made-in-node-js
        https://stackoverflow.com/questions/11826384/calling-a-json-api-with-node-js
        https://stackoverflow.com/questions/17926126/calculate-string-length-in-bytes-in-nodejs
        https://stackoverflow.com/questions/9804777/how-to-test-if-a-string-is-json-or-not
        
        */
        var parametres = "X=" + donneesPixel.X + "&Y=" + donneesPixel.Y + "&couleur=" + donneesPixel.couleur + "&idUser=" + donneesPixel.idUser;

        // appel api post vers le serveur PHP
        // cf: https://stackoverflow.com/questions/6158933/how-is-an-http-post-request-made-in-node-js
        var options = {
            hostname: 'localhost',
            port: 80,
            path: '/2i_place/controleur.php?action=api_update_pixel',
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'Content-Length': Buffer.byteLength(parametres)
            }
        };


    
        var reqPost = http.request(options, function(res) {
            var buffer = "";
            
            // Node.js lit les réponses par petits blocs (chunks), il faut les assembler
            // cf: https://stackoverflow.com/questions/11826384/calling-a-json-api-with-node-js
            res.on('data', function(chunk) {
                buffer += chunk;
            });
            
            res.on('end', function() {
                if (res.statusCode === 200) {
                    // Try/catch ajouté car si le PHP renvoie une erreur SQL (texte) au lieu d'un JSON, le JSON.parse fait planter tout le serveur Node (je parle d'experience)
                    // cf: https://stackoverflow.com/questions/9804777/how-to-test-if-a-string-is-json-or-not
                    try {
                        var data = JSON.parse(buffer);
                        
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
                            socket.emit('reponse_placement', { statut: 'refuse_par_serveur' });
                        }
                    } catch (e) {
                        socket.emit('reponse_placement', { statut: 'erreur_communication' });
                    }
                } else {
                    console.log('Erreur HTTP :', res.statusCode);
                    socket.emit('reponse_placement', { statut: 'erreur_communication' });
                }
            });
        });

        // c'est pour voir facilement les erreurs
        reqPost.on('error', function(e) {
            console.log('Erreur requête vers PHP :', e.message);
            socket.emit('reponse_placement', { statut: 'erreur_communication' });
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

// listen
const PORT = 3000;
server.listen(PORT, function() 
{
    console.log('serv nodejs ecoute port :' + PORT);
});




// Initialisation du cache au démarrage du serveur
initialiserCacheToile();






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

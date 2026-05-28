// CF https://www.youtube.com/watch?v=GdYVTWujYD8 & https://www.youtube.com/watch?v=7uwRTSYq5lY & https://www.youtube.com/watch?v=zWSvb5t_zH4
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

// connexion mysql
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
    console.log('c ok pour la co à la bdd bebou : ' + connexionBDD.threadId);
});

// recup pixels & envoi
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

// new connexion websocket
io.on('connection', function(socket) 
{
    console.log('id user connected : ' + socket.id);

    diffuserToileInitiale(socket);

    // event qd joueur pose pixel
    socket.on('demande_placement_pixel', function(donneesPixel)
    {
        let requeteMajPixel;
        let parametresRequete;

        requeteMajPixel = "UPDATE pixels SET couleur = ?, id_user = ?, nombre_placements = nombre_placements + 1 WHERE X = ? AND Y = ?";
        parametresRequete = [donneesPixel.couleur, donneesPixel.idUser, donneesPixel.X, donneesPixel.Y];

        // save ds bdd
        connexionBDD.query(requeteMajPixel, parametresRequete, function(erreur, resultats)
        {
            let pixelDiffus;

            if (erreur)
            {
                console.error('err maj sql', erreur);
                return;
            }

            pixelDiffus = {
                X: donneesPixel.X,
                Y: donneesPixel.Y,
                couleur: donneesPixel.couleur,
                idUser: donneesPixel.idUser
            };

            // envoi pixels à tt les clients
            io.emit('maj_pixel', pixelDiffus);
        });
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

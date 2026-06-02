// ------------------------------------------ notes ------------------------------------------

/*
Sincérement c'est pas mal le bazar, c'est assez compliqué à lire comme a débug, désolé aussi pour les commentaires

*/

// ------------------------------------------ Init ------------------------------------------

let canvas = document.getElementById('board');
let contexte_toile = canvas.getContext('2d');

// Fonction pour colorier la toile à partir du JSON
canvas.initialisation = function(donnees) {
    let pixels = donnees.toile;
    for (let i = 0; i < pixels.length; i++) {
        let pixel = pixels[i];
        let x = pixel.coords[0];
        let y = pixel.coords[1];
        
        contexte_toile.fillStyle = pixel.color;
        contexte_toile.fillRect(x, y, 1, 1);
    }
};

// fond blanc
contexte_toile.fillStyle = 'white';
contexte_toile.fillRect(0, 0, 100, 100);

//desactiver le menu du clic droit
window.addEventListener('contextmenu', function(e) {
    e.preventDefault();
});

// ------------------------------------------ WebSocket ------------------------------------------

// Connexion au serveur Node.js via WebSocket
var socket = io("http://localhost:3000");

var couleurChoisie = "";
var stockClient = 0;
var estAdmin = 0;
// Fonction de mise à jour de l'interface
function majAffichageStock() {
    var divStock = document.getElementById('affichage-stock');
    if (divStock) {
        divStock.innerText = "Pixels disponibles : " + stockClient + "/10";
    }
}

// Demande du stock au serveur une fois connecté
socket.on('connect', function() {
    if (typeof iduser !== 'undefined' && iduser !== 0) {
        socket.emit('demande_stock_initial', iduser);
    }
});

//reception du stock initial
socket.on('reception_stock_initial', function(donnees) {
    stockClient = donnees.stock;
    estAdmin = donnees.admin;
    majAffichageStock();
});

// Réception d'un nouveau pixel (boucle serveur)
socket.on('nouveau_pixel_stock', function() {
    if (stockClient < 10) {
        stockClient++;
        majAffichageStock();
    }
});

// reception de la toile entière au démarrage
socket.on('reception_toile', function(donnees) {
    console.log("Objet JSON reçu du serveur :", donnees);
    canvas.initialisation(donnees);

    var elementsCouleur = document.getElementsByClassName('rectangle-color');

    // 1. Appliquer les couleurs de la BDD aux blocs HTML existants
    if (donnees.couleurs) {
        for (var i = 0; i < elementsCouleur.length; i++) {
            var nomClasse = elementsCouleur[i].classList[1];
            
            for (var j = 0; j < donnees.couleurs.length; j++) {
                if (donnees.couleurs[j].nom_couleur.toLowerCase() === nomClasse.toLowerCase()) {
                    elementsCouleur[i].style.backgroundColor = donnees.couleurs[j].code_hexa;
                    elementsCouleur[i].className = 'rectangle-color ' + donnees.couleurs[j].nom_couleur;
                    break;
                }
            }
        }
    }

    // clics et application des bordures
    for (var k = 0; k < elementsCouleur.length; k++) {
        
        // select le premier bloc par défaut
        if (k === 0 && elementsCouleur[k]) {
            couleurChoisie = elementsCouleur[k].classList[1];
            elementsCouleur[k].style.border = "2px solid black";
        }

        elementsCouleur[k].addEventListener('click', function() {
            for (var m = 0; m < elementsCouleur.length; m++) {
                elementsCouleur[m].style.border = "none";
            }
            this.style.border = "2px solid black"; 
            couleurChoisie = this.classList[1];
        });
    }
});

// New pixel posé (par nous ou un autre joueur)
socket.on('maj_pixel', function(donneesPixel) {
    contexte_toile.fillStyle = donneesPixel.couleur;
    contexte_toile.fillRect(donneesPixel.X, donneesPixel.Y, 1, 1);
});

// response du serveur a notre demande de placement
socket.on('reponse_placement', function(reponse) {
    if (reponse.statut === 'valide') {
        console.log("Placement validé !");
        if (estAdmin == 0) {
            stockClient--;
        }
        majAffichageStock();
    } else {
        console.log("Erreur placement : " + reponse.statut);
    }
});

// ------------------------------------------ Fonctions ------------------------------------------

// cliquer pour dessiner
canvas.addEventListener('mousedown', function(e) {
    if (e.button !== 0) return; //on arrete si c'est pas le clic gauche
    
    let rect = canvas.getBoundingClientRect();
    let zoom = 6; 
    
    // calcul pour trouver le bon pixel
    let x = Math.floor((e.clientX - rect.left) / zoom);
    let y = Math.floor((e.clientY - rect.top) / zoom);

    if (x >= 0 && x < 100 && y >= 0 && y < 100) {
        
        // Sécurité côté client : on empêche l'envoi si non connecté
        if (typeof iduser === 'undefined' || iduser === 0) {
            console.log("Vous devez être connecté pour placer un pixel.");
            return;
        }

        // Vérification du stock
        if (stockClient <= 0 && estAdmin == 0) {
            console.log("Stock vide ! Attendez la recharge.");
            return;
        }

        socket.emit('demande_placement_pixel', {
            X: x,
            Y: y,
            couleur: couleurChoisie,
            idUser: iduser,
            pseudo: PSEUDO_UTILISATEUR,
            pp: 1 
        });
    }
});
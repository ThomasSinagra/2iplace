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

let couleurs = ['red', 'blue', 'green', 'yellow', 'black', 'purple', 'orange', 'pink'];

// cliquer pour dessiner
canvas.addEventListener('mousedown', function(e) {
    if (e.button !== 0) return; //on arrete si c'est pas le clic gauche, on utilisera si on a le temps le clic droit et le scroll pour zoomer et se déplacer
    
    let rect = canvas.getBoundingClientRect();
    let zoom = 6; //ca c'est le nombre de pixels (de l'ecran) dans le gros pixel (celui affiché, le carré)
    
    // calcul pour trouver le bon pixel
    let x = Math.floor((e.clientX - rect.left) / zoom);
    let y = Math.floor((e.clientY - rect.top) / zoom);

    // on verifie qu'on clique bien dans la zone, faudrait trouver une solution si on a le temps pour s'adapter à la taille de la toile
    if (x >= 0 && x < 100 && y >= 0 && y < 100) {
        let randColor = couleurs[Math.floor(Math.random() * couleurs.length)];
        contexte_toile.fillStyle = randColor;
        contexte_toile.fillRect(x, y, 1, 1);
    }
});


canvas.Initialisation()







//JSON exemple
//a priori c'est ce type de json qu'on vas faire transiter à la connexion, j'ai mis un objet toile dedans, au cas ou on veut rajouter des doonées supp plus tard
//pp c'est la photo de profil

//{
//  "toile":[
//    {"coords":[0,0], "color":"#ff2b00", "owner":"Odinest", "pp": 1},
//    {"coords":[0,1], "color":"#0dff00", "owner":"Triops", "pp": 4},
//    {"coords":[0,6], "color":"#002fff", "owner":"Mar1", "pp": 9},
//    {"coords":[0,9], "color":"#002fff", "owner":"Triops", "pp": 4},
//    {"coords":[0,11], "color":"#ff2b00", "owner":"M1lo", "pp": 7},
//    {"coords":[0,12], "color":"#0dff00", "owner":"Odinest", "pp": 1}]
//}
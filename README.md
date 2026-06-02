# 2iplace
Repo de travail 2i/place - IG2I CentraleLille

---


## Placer les fichiers
Une fois l'archive décompressée, s'assurer que le dossier `node_serveur` se situe dans le même répertoire que le dossier `MVC`.

## Mise en place du serveur Node.js
1. Se placer dans le répertoire `node_serveur` via le terminal.
2. Exécuter la commande `npm install`. Cela installe les dépendances requises.
3. Démarrer le serveur en exécutant `node server.js`

## Mise en place du serveur PHP/MySQL
1. Lancer Apache et MySQL via le gestionnaire d'environnement local (Nous utilisons nous wamp pour pouvoir le faire sur windows)
2. Accéder à l'interface d'administration MySQL et créer une nouvelle base de données nomée 2i/place
3. Importer le fichier `2i_place.sql` fourni avec le projet dans cette nouvelle base de données (afin de créer les tables requises)
4. Localiser le fichier de configuration de la base de données dans le dossier `MVC` (`config.php`)
5. Renseigner les paramètres de connexion locaux : l'hôte (`localhost`) l'utilisateur et le mot de passe.
6. Ouvrir un navigateur web et accéder à l'URL locale pointant vers le point d'entrée du dossier `MVC` (`http://localhost/MVC/`).


# Utilisation :
1. Se rendre à l'adresse `http://localhost`
2. Se créer un compte ou se connecter
3. Acceder à la toile via le bouton dans le header
4. Placer un pixels et participer à la bataille
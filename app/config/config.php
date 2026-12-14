<?php
// =====================================================================
//  Configuration : base SQLite + dossier des vues
// =====================================================================

// Chemin du fichier SQLite
define('DB_PATH', __DIR__ . '/../../database/livraison.db');

// On "enregistre" la connexion PDO dans Flight.
// Ensuite, partout dans le code : Flight::db() renvoie le même objet PDO.
Flight::register('db', PDO::class, ['sqlite:' . DB_PATH], function (PDO $db) {
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);      // erreurs = exceptions
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); // résultats en tableaux
    $db->exec('PRAGMA foreign_keys = ON');                             // clés étrangères actives
});

// Où se trouvent les fichiers de vue (.php)
Flight::set('flight.views.path', __DIR__ . '/../views');

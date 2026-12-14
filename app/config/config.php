<?php
// =====================================================================
//  Configuration : base MySQL + dossier des vues
// =====================================================================

$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbPort = getenv('DB_PORT') ?: '3306';
$dbName = getenv('DB_NAME') ?: 'cooperative';
$dbUser = getenv('DB_USER');
$dbPassword = getenv('DB_PASSWORD');

if ($dbUser === false || $dbUser === '') {
    throw new RuntimeException('Configurez la variable DB_USER pour connecter MySQL.');
}
if ($dbPassword === false) {
    throw new RuntimeException('Configurez DB_PASSWORD; utilisez une valeur vide si le compte MySQL n’a pas de mot de passe.');
}

$dsn = sprintf(
    'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
    $dbHost,
    $dbPort,
    $dbName
);

Flight::register('db', PDO::class, [$dsn, $dbUser, $dbPassword], function (PDO $db) {
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);      // erreurs = exceptions
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); // résultats en tableaux
});

// Où se trouvent les fichiers de vue (.php)
Flight::set('flight.views.path', __DIR__ . '/../views');

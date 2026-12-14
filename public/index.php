<?php
// =====================================================================
//  Point d'entrée unique de l'application (front controller)
//  Lancer :  php -S localhost:8000 -t public
// =====================================================================

require __DIR__ . '/../vendor/autoload.php';   // Flight + nos classes (app\...)
require __DIR__ . '/../app/config/config.php'; // connexion BD + dossier des vues
require __DIR__ . '/../app/config/routes.php'; // toutes les URL

Flight::start();

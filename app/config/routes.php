<?php
// =====================================================================
//  Routes : URL  ->  méthode d'un contrôleur
// =====================================================================
use app\controllers\AccueilController;
use app\controllers\TourneeController;
use app\controllers\PanneController;
use app\controllers\SalaireController;

$accueil = new AccueilController();
$tournee = new TourneeController();
$panne   = new PanneController();
$salaire = new SalaireController();

Flight::route('GET /', [$accueil, 'index']);

// --- Tournées et bénéfices -------------------------------------------
Flight::route('GET /journalier',          [$tournee, 'journalier']);    // 1. a b c
Flight::route('GET /benefices',           [$tournee, 'benefices']);     // 2. et 3.
Flight::route('GET /rentables',           [$tournee, 'rentables']);     // 4.
Flight::route('GET /affectations/ajout',  [$tournee, 'formAffectation']);
Flight::route('POST /affectations/ajout', [$tournee, 'ajouterAffectation']);
Flight::route('GET /tournees/ajout',      [$tournee, 'formTournee']);
Flight::route('POST /tournees/ajout',     [$tournee, 'ajouterTournee']);

// --- Pannes -----------------------------------------------------------
Flight::route('GET /pannes',              [$panne, 'liste']);
Flight::route('POST /pannes',             [$panne, 'ajouter']);
Flight::route('GET /disponibles',         [$panne, 'disponibles']);
Flight::route('GET /taux-pannes',         [$panne, 'taux']);

// --- Salaires ---------------------------------------------------------
Flight::route('GET /salaires',            [$salaire, 'journalier']);
Flight::route('GET /parametres',          [$salaire, 'parametres']);
Flight::route('POST /parametres/taux',    [$salaire, 'ajouterTaux']);
Flight::route('POST /parametres/minimum', [$salaire, 'ajouterMinimum']);

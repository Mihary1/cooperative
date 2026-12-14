<?php
namespace app\controllers;

use Flight;

/**
 * Classe mère des contrôleurs : une petite aide pour afficher
 * une vue DANS le gabarit commun (layout.php).
 */
abstract class Controller
{
    protected function afficher(string $vue, string $titre, array $donnees = []): void
    {
        // 1) la vue de la page est rendue dans la variable $contenu
        Flight::render($vue, $donnees, 'contenu');
        // 2) puis le layout affiche le menu + $contenu
        Flight::render('layout', ['titre' => $titre]);
    }
}

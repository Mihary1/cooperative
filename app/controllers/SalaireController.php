<?php
namespace app\controllers;

use Flight;
use app\models\SalaireModel;
use app\models\TourneeModel;

class SalaireController extends Controller
{
    private SalaireModel $model;

    public function __construct()
    {
        $this->model = new SalaireModel();
    }

    public function journalier(): void
    {
        $this->afficher('salaires', 'Salaire journalier des livreurs', [
            'lignes' => $this->model->salairesJournaliers(),
        ]);
    }

    public function parametres(?string $erreur = null): void
    {
        $this->afficher('parametres', 'Paramètres de salaire', [
            'taux'     => $this->model->historiqueTaux(),
            'minimums' => $this->model->historiqueMinimums(),
            'motos'    => (new TourneeModel())->motos(),
            'erreur'   => $erreur,
        ]);
    }

    public function ajouterTaux(): void
    {
        $d = Flight::request()->data;
        $erreur = $this->model->ajouterTaux($d['date_application'], (float) $d['taux_haut'], (float) $d['taux_bas']);
        $erreur ? $this->parametres($erreur) : Flight::redirect('/parametres');
    }

    public function ajouterMinimum(): void
    {
        $d = Flight::request()->data;
        $erreur = $this->model->ajouterMinimum((int) $d['moto_id'], $d['date_application'], (float) $d['montant']);
        $erreur ? $this->parametres($erreur) : Flight::redirect('/parametres');
    }
}

<?php
namespace app\controllers;

use Flight;
use app\models\PanneModel;
use app\models\TourneeModel;

class PanneController extends Controller
{
    private PanneModel $model;

    public function __construct()
    {
        $this->model = new PanneModel();
    }

    public function liste(?string $erreur = null): void
    {
        $this->afficher('pannes', 'Pannes', [
            'pannes' => $this->model->liste(),
            'motos'  => (new TourneeModel())->motos(),
            'erreur' => $erreur,
        ]);
    }

    public function ajouter(): void
    {
        $d = Flight::request()->data;
        $erreur = $this->model->ajouter((int) $d['moto_id'], $d['date_debut'], $d['date_fin'], $d['description'] ?? '');
        if ($erreur) {
            $this->liste($erreur);
            return;
        }
        Flight::redirect('/pannes');
    }

    // Motos disponibles à une date (par défaut : aujourd'hui)
    public function disponibles(): void
    {
        $date = Flight::request()->query['date'] ?? date('Y-m-d');
        $this->afficher('disponibles', 'Motos disponibles', [
            'date'  => $date,
            'motos' => $this->model->disponibles($date),
        ]);
    }

    public function taux(): void
    {
        $this->afficher('taux_pannes', 'Taux de pannes par mois', [
            'lignes' => $this->model->tauxParMois(),
        ]);
    }
}

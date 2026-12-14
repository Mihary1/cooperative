<?php
namespace app\controllers;

use Flight;
use app\models\TourneeModel;

class TourneeController extends Controller
{
    private TourneeModel $model;

    public function __construct()
    {
        $this->model = new TourneeModel();
    }

    // 1. Liste par jour (filtre ?date=AAAA-MM-JJ facultatif)
    public function journalier(): void
    {
        $date = Flight::request()->query['date'] ?? '';
        $this->afficher('journalier', 'Liste journalière', [
            'date'  => $date,
            'lignes' => $this->model->listeJournaliere($date ?: null),
        ]);
    }

    // 2. et 3. Bénéfices par moto et par jour
    public function benefices(): void
    {
        $this->afficher('benefices', 'Bénéfices', [
            'parMoto' => $this->model->beneficeParMoto(),
            'parJour' => $this->model->beneficeParJour(),
        ]);
    }

    // 4. Tournées les plus rentables par jour
    public function rentables(): void
    {
        $this->afficher('rentables', 'Tournées les plus rentables', [
            'tournees' => $this->model->plusRentables(),
        ]);
    }

    // ---------- Saisie d'une affectation (livreur + moto pour un jour)
    public function formAffectation(?string $erreur = null): void
    {
        $this->afficher('form_affectation', 'Nouvelle affectation', [
            'motos'    => $this->model->motos(),
            'livreurs' => $this->model->livreurs(),
            'erreur'   => $erreur,
        ]);
    }

    public function ajouterAffectation(): void
    {
        $d = Flight::request()->data;
        $erreur = $this->model->ajouterAffectation($d['date_jour'], (int) $d['moto_id'], (int) $d['livreur_id']);
        if ($erreur) {
            $this->formAffectation($erreur);   // on réaffiche le formulaire avec l'erreur
            return;
        }
        Flight::redirect('/tournees/ajout');
    }

    // ---------- Saisie d'une tournée
    public function formTournee(?string $erreur = null): void
    {
        $this->afficher('form_tournee', 'Nouvelle tournée', [
            'affectations' => $this->model->affectations(),
            'trajets'      => $this->model->trajets(),
            'erreur'       => $erreur,
        ]);
    }

    public function ajouterTournee(): void
    {
        $d = Flight::request()->data;
        // Le champ HTML datetime-local donne "2026-12-01T08:00" : on remplace le T
        $debut = str_replace('T', ' ', $d['date_debut']);
        $fin   = str_replace('T', ' ', $d['date_fin']);

        $erreur = $this->model->ajouterTournee((int) $d['affectation_id'], (int) $d['trajet_id'],
                                               $debut, $fin, (float) $d['recette'], (float) $d['carburant']);
        if ($erreur) {
            $this->formTournee($erreur);
            return;
        }
        Flight::redirect('/journalier');
    }
}

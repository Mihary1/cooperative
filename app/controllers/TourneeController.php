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
    public function formTournee(?string $erreur = null, array $valeurs = []): void
    {
        $this->afficher('form_tournee', 'Nouvelle tournée', [
            'affectations' => $this->model->affectations(),
            'trajets'      => $this->model->trajets(),
            'erreur'       => $erreur,
            'valeurs'      => $valeurs,
        ]);
    }

    public function ajouterTournee(): void
    {
        $d = Flight::request()->data;
        $valeurs = [];
        foreach (['affectation_id', 'trajet_id', 'date_debut', 'date_fin', 'recette', 'carburant'] as $champ) {
            $valeur = $d[$champ] ?? '';
            $valeurs[$champ] = \is_scalar($valeur) ? (string) $valeur : '';
        }

        $affectationBrute = $d['affectation_id'] ?? null;
        $trajetBrut = $d['trajet_id'] ?? null;
        $affectationId = \is_scalar($affectationBrute) ? filter_var($affectationBrute, FILTER_VALIDATE_INT) : false;
        $trajetId = \is_scalar($trajetBrut) ? filter_var($trajetBrut, FILTER_VALIDATE_INT) : false;
        $recette = $d['recette'] ?? null;
        $carburant = $d['carburant'] ?? null;
        $debutBrut = $d['date_debut'] ?? null;
        $finBrut = $d['date_fin'] ?? null;

        if (
            $affectationId === false || $affectationId < 1 ||
            $trajetId === false || $trajetId < 1 ||
            !\is_string($debutBrut) || !\is_string($finBrut) ||
            !\is_scalar($recette) || !\is_numeric($recette) ||
            !\is_finite((float) $recette) || (float) $recette < 0 ||
            !\is_scalar($carburant) || !\is_numeric($carburant) ||
            !\is_finite((float) $carburant) || (float) $carburant < 0
        ) {
            $this->formTournee('Renseignez une affectation, un trajet, des dates valides et des montants positifs ou nuls.', $valeurs);
            return;
        }

        // Le champ datetime-local transmet une valeur telle que 2026-12-01T08:00.
        $debut = str_replace('T', ' ', $debutBrut);
        $fin = str_replace('T', ' ', $finBrut);
        $erreur = $this->model->ajouterTournee(
            $affectationId,
            $trajetId,
            $debut,
            $fin,
            (float) $recette,
            (float) $carburant
        );
        if ($erreur) {
            $this->formTournee($erreur, $valeurs);
            return;
        }
        Flight::redirect('/journalier');
    }
}

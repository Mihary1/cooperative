<?php
namespace app\models;

use Flight;

/**
 * Salaires des livreurs.
 * Idée clé : les taux et les versements minimum sont HISTORISÉS.
 * Modifier un taux = insérer une nouvelle ligne avec une date d'application.
 * Les anciens salaires utilisent toujours la ligne valable à leur date.
 */
class SalaireModel
{
    public function salairesJournaliers(): array
    {
        // Tout le calcul est dans la vue v_salaire_journalier (schema.sql)
        return Flight::db()->query(
            "SELECT * FROM v_salaire_journalier ORDER BY date_jour, livreur"
        )->fetchAll();
    }

    public function historiqueTaux(): array
    {
        return Flight::db()->query(
            "SELECT * FROM parametre_salaire ORDER BY date_application DESC"
        )->fetchAll();
    }

    public function historiqueMinimums(): array
    {
        return Flight::db()->query(
            "SELECT vm.*, m.immatriculation FROM versement_minimum vm
             JOIN moto m ON m.id = vm.moto_id
             ORDER BY m.immatriculation, vm.date_application DESC"
        )->fetchAll();
    }

    public function ajouterTaux(string $date, float $haut, float $bas): ?string
    {
        try {
            Flight::db()->prepare("INSERT INTO parametre_salaire (date_application, taux_haut, taux_bas)
                                   VALUES (?, ?, ?)")
                        ->execute([$date, $haut, $bas]);
        } catch (\PDOException $e) {
            return "Il existe déjà des taux pour le $date.";
        }
        return null;
    }

    public function ajouterMinimum(int $motoId, string $date, float $montant): ?string
    {
        try {
            Flight::db()->prepare("INSERT INTO versement_minimum (moto_id, date_application, montant)
                                   VALUES (?, ?, ?)")
                        ->execute([$motoId, $date, $montant]);
        } catch (\PDOException $e) {
            return "Il existe déjà un minimum pour cette moto le $date.";
        }
        return null;
    }
}

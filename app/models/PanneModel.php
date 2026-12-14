<?php
namespace app\models;

use Flight;

class PanneModel
{
    public function liste(): array
    {
        return Flight::db()->query(
            "SELECT p.*, m.immatriculation FROM panne p
             JOIN moto m ON m.id = p.moto_id
             ORDER BY p.date_debut DESC"
        )->fetchAll();
    }

    public function ajouter(int $motoId, string $debut, string $fin, string $description): ?string
    {
        if ($fin < $debut) {
            return "La date de fin doit être après la date de début.";
        }
        Flight::db()->prepare("INSERT INTO panne (moto_id, date_debut, date_fin, description)
                               VALUES (?, ?, ?, ?)")
                    ->execute([$motoId, $debut, $fin, $description]);
        return null;
    }

   
    public function disponibles(string $date): array
    {
        $stmt = Flight::db()->prepare(
            "SELECT m.* FROM moto m
             WHERE NOT EXISTS (
                 SELECT 1 FROM panne p
                 WHERE p.moto_id = m.id
                   AND ? BETWEEN p.date_debut AND p.date_fin
             )
             ORDER BY m.immatriculation"
        );
        $stmt->execute([$date]);
        return $stmt->fetchAll();
    }

    public function tauxParMois(): array
    {
        return Flight::db()->query(
            "WITH RECURSIVE jours_panne (moto_id, jour, fin) AS (
                 SELECT moto_id, date_debut, date_fin FROM panne      
                 UNION ALL
                 SELECT moto_id, DATE_ADD(jour, INTERVAL 1 DAY), fin  
                 FROM jours_panne WHERE jour < fin
             )
             SELECT m.immatriculation,
                    DATE_FORMAT(jp.jour, '%Y-%m') AS mois,
                    COUNT(DISTINCT jp.jour)    AS jours_panne,
                    ROUND(LEAST(COUNT(DISTINCT jp.jour), 25) * 100.0 / 25, 2) AS taux
             FROM jours_panne jp
             JOIN moto m ON m.id = jp.moto_id
             GROUP BY m.id, mois
             ORDER BY mois, m.immatriculation"
        )->fetchAll();
    }
}

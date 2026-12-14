<?php
namespace app\models;

use Flight;

/**
 * Tout ce qui concerne les affectations, tournées et bénéfices.
 * Le modèle ne fait QUE du SQL : pas de HTML ici.
 */
class TourneeModel
{
    // 1. Liste par jour des motos + livreur + km + recette + carburant
    public function listeJournaliere(?string $date = null): array
    {
        $sql = "SELECT a.date_jour, m.immatriculation, l.nom AS livreur,
                       COALESCE(SUM(tr.distance_km * 2), 0) AS km,
                       COALESCE(SUM(t.recette), 0)          AS recette,
                       COALESCE(SUM(t.carburant), 0)        AS carburant
                FROM affectation a
                JOIN moto m         ON m.id = a.moto_id
                JOIN livreur l      ON l.id = a.livreur_id
                LEFT JOIN tournee t ON t.affectation_id = a.id
                LEFT JOIN trajet tr ON tr.id = t.trajet_id";
        $params = [];
        if ($date) {                         // filtre optionnel sur un jour
            $sql .= " WHERE a.date_jour = ?";
            $params[] = $date;
        }
        $sql .= " GROUP BY a.id ORDER BY a.date_jour, m.immatriculation";

        $stmt = Flight::db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // 2. Total du bénéfice par moto
    public function beneficeParMoto(): array
    {
        return Flight::db()->query(
            "SELECT m.immatriculation,
                    COALESCE(SUM(t.recette - t.carburant), 0) AS benefice
             FROM moto m
             LEFT JOIN affectation a ON a.moto_id = m.id
             LEFT JOIN tournee t     ON t.affectation_id = a.id
             GROUP BY m.id
             ORDER BY benefice DESC"
        )->fetchAll();
    }

    // 3. Total du bénéfice par jour
    public function beneficeParJour(): array
    {
        return Flight::db()->query(
            "SELECT date_jour, SUM(benefice) AS benefice
             FROM v_tournee GROUP BY date_jour ORDER BY date_jour"
        )->fetchAll();
    }

    // 4. Tournée(s) la/les plus rentable(s) de chaque jour
    public function plusRentables(): array
    {
        return Flight::db()->query(
            "SELECT v.* FROM v_tournee v
             WHERE v.benefice = (SELECT MAX(v2.benefice) FROM v_tournee v2
                                 WHERE v2.date_jour = v.date_jour)
             ORDER BY v.date_jour"
        )->fetchAll();
    }

    // ------------------------------------------------------------------
    //  Listes pour remplir les <select> des formulaires
    // ------------------------------------------------------------------
    public function motos(): array
    {
        return Flight::db()->query("SELECT * FROM moto ORDER BY immatriculation")->fetchAll();
    }

    public function livreurs(): array
    {
        return Flight::db()->query("SELECT * FROM livreur ORDER BY nom")->fetchAll();
    }

    public function trajets(): array
    {
        return Flight::db()->query(
            "SELECT tr.id, d.nom AS depot, z.nom AS zone, tr.distance_km
             FROM trajet tr
             JOIN depot d ON d.id = tr.depot_id
             JOIN zone z  ON z.id = tr.zone_id
             ORDER BY d.nom, z.nom"
        )->fetchAll();
    }

    public function affectations(): array
    {
        return Flight::db()->query(
            "SELECT a.id, a.date_jour, m.immatriculation, l.nom AS livreur
             FROM affectation a
             JOIN moto m    ON m.id = a.moto_id
             JOIN livreur l ON l.id = a.livreur_id
             ORDER BY a.date_jour DESC, m.immatriculation"
        )->fetchAll();
    }

    // ------------------------------------------------------------------
    //  Insertions (avec vérification des règles de gestion)
    //  Elles renvoient un message d'erreur, ou null si tout va bien.
    // ------------------------------------------------------------------
    public function ajouterAffectation(string $date, int $motoId, int $livreurId): ?string
    {
        $db = Flight::db();

        // Règle : une moto en panne ce jour-là ne peut pas être affectée
        $stmt = $db->prepare("SELECT COUNT(*) FROM panne
                              WHERE moto_id = ? AND ? BETWEEN date_debut AND date_fin");
        $stmt->execute([$motoId, $date]);
        if ($stmt->fetchColumn() > 0) {
            return "Cette moto est en panne le $date.";
        }

        // Les contraintes UNIQUE de la table empêchent les doublons :
        // un livreur ne peut avoir qu'une moto par jour, et inversement.
        try {
            $db->prepare("INSERT INTO affectation (date_jour, moto_id, livreur_id) VALUES (?, ?, ?)")
               ->execute([$date, $motoId, $livreurId]);
        } catch (\PDOException $e) {
            return "Ce livreur ou cette moto est déjà affecté(e) le $date.";
        }
        return null;
    }

    public function ajouterTournee(int $affectationId, int $trajetId, string $debut,
                                   string $fin, float $recette, float $carburant): ?string
    {
        $db = Flight::db();

        if ($affectationId < 1 || $trajetId < 1) {
            return "L'affectation et le trajet doivent être sélectionnés.";
        }
        if (!\is_finite($recette) || !\is_finite($carburant) || $recette < 0 || $carburant < 0) {
            return "La recette et le carburant doivent être des montants positifs ou nuls.";
        }

        $debutDateTime = \DateTimeImmutable::createFromFormat('!Y-m-d H:i', $debut);
        $finDateTime = \DateTimeImmutable::createFromFormat('!Y-m-d H:i', $fin);
        if (
            !$debutDateTime || $debutDateTime->format('Y-m-d H:i') !== $debut ||
            !$finDateTime || $finDateTime->format('Y-m-d H:i') !== $fin
        ) {
            return "Les dates et heures de début et de fin sont invalides.";
        }
        if ($finDateTime <= $debutDateTime) {
            return "La fin doit être après le début.";
        }

        // Une tournée reste liée à la même moto et au même livreur pendant toute sa durée.
        $stmt = $db->prepare("SELECT date_jour FROM affectation WHERE id = ?");
        $stmt->execute([$affectationId]);
        $jour = $stmt->fetchColumn();
        if ($jour === false) {
            return "L'affectation sélectionnée n'existe pas.";
        }
        if ($debutDateTime->format('Y-m-d') !== $jour || $finDateTime->format('Y-m-d') !== $jour) {
            return "La tournée doit commencer et finir le jour de l'affectation ($jour).";
        }

        $stmt = $db->prepare("SELECT COUNT(*) FROM trajet WHERE id = ?");
        $stmt->execute([$trajetId]);
        if ((int) $stmt->fetchColumn() === 0) {
            return "Le trajet sélectionné n'existe pas.";
        }

        // Pas deux tournées en même temps pour la même moto / le même livreur
        $stmt = $db->prepare("SELECT COUNT(*) FROM tournee
                              WHERE affectation_id = ? AND date_debut < ? AND date_fin > ?");
        $stmt->execute([$affectationId, $fin, $debut]);
        if ($stmt->fetchColumn() > 0) {
            return "Une autre tournée est déjà en cours sur ce créneau.";
        }

        $db->prepare("INSERT INTO tournee (affectation_id, trajet_id, date_debut, date_fin, recette, carburant)
                      VALUES (?, ?, ?, ?, ?, ?)")
           ->execute([$affectationId, $trajetId, $debut, $fin, $recette, $carburant]);
        return null;
    }
}

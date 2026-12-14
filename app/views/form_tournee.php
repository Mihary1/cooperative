<?php include __DIR__ . '/_erreur.php'; ?>
<p class="note">Il faut d'abord <a href="/affectations/ajout">affecter</a> le livreur à une moto pour le jour.</p>
<form method="post" action="/tournees/ajout" class="form">
    <label>Jour / moto / livreur
        <select name="affectation_id">
            <?php foreach ($affectations as $a): ?>
            <option value="<?= $a['id'] ?>">
                <?= $a['date_jour'] ?> — <?= htmlspecialchars($a['immatriculation']) ?> — <?= htmlspecialchars($a['livreur']) ?>
            </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Trajet (dépôt → zone)
        <select name="trajet_id">
            <?php foreach ($trajets as $t): ?>
            <option value="<?= $t['id'] ?>">
                <?= htmlspecialchars($t['depot'] . ' → ' . $t['zone']) ?> (<?= $t['distance_km'] * 2 ?> km A/R)
            </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Début <input type="datetime-local" name="date_debut" required></label>
    <label>Fin <input type="datetime-local" name="date_fin" required></label>
    <label>Recette (Ar) <input type="number" name="recette" min="0" step="100" required></label>
    <label>Carburant (Ar) <input type="number" name="carburant" min="0" step="100" required></label>
    <button>Enregistrer</button>
</form>

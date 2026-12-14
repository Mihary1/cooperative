<?php include __DIR__ . '/_erreur.php'; ?>
<p class="note">Il faut d'abord <a href="/affectations/ajout">affecter</a> le livreur à une moto pour le jour.</p>
<p class="note">La moto et le livreur de l'affectation restent les mêmes pendant toute la tournée.</p>
<form method="post" action="/tournees/ajout" class="form">
    <label>Jour / moto / livreur
        <select name="affectation_id" required>
            <?php foreach ($affectations as $a): ?>
            <option value="<?= $a['id'] ?>" <?= (string) ($valeurs['affectation_id'] ?? '') === (string) $a['id'] ? 'selected' : '' ?>>
                <?= $a['date_jour'] ?> — <?= htmlspecialchars($a['immatriculation']) ?> — <?= htmlspecialchars($a['livreur']) ?>
            </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Trajet (dépôt → zone)
        <select name="trajet_id" required>
            <?php foreach ($trajets as $t): ?>
            <option value="<?= $t['id'] ?>" <?= (string) ($valeurs['trajet_id'] ?? '') === (string) $t['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($t['depot'] . ' → ' . $t['zone']) ?> (<?= $t['distance_km'] * 2 ?> km A/R)
            </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Début <input type="datetime-local" name="date_debut" value="<?= htmlspecialchars($valeurs['date_debut'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required></label>
    <label>Fin <input type="datetime-local" name="date_fin" value="<?= htmlspecialchars($valeurs['date_fin'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required></label>
    <label>Recette (Ar) <input type="number" name="recette" min="0" step="100" value="<?= htmlspecialchars($valeurs['recette'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required></label>
    <label>Carburant (Ar) <input type="number" name="carburant" min="0" step="100" value="<?= htmlspecialchars($valeurs['carburant'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required></label>
    <button>Enregistrer</button>
</form>

<?php include __DIR__ . '/_erreur.php'; ?>
<form method="post" action="/affectations/ajout" class="form">
    <label>Jour <input type="date" name="date_jour" required></label>
    <label>Moto
        <select name="moto_id">
            <?php foreach ($motos as $m): ?>
            <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['immatriculation']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Livreur
        <select name="livreur_id">
            <?php foreach ($livreurs as $l): ?>
            <option value="<?= $l['id'] ?>"><?= htmlspecialchars($l['nom']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <button>Enregistrer</button>
</form>

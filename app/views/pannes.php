<?php include __DIR__ . '/_erreur.php'; ?>
<form method="post" action="/pannes" class="form">
    <label>Moto
        <select name="moto_id">
            <?php foreach ($motos as $m): ?>
            <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['immatriculation']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Du <input type="date" name="date_debut" required></label>
    <label>Au <input type="date" name="date_fin" required></label>
    <label>Description <input type="text" name="description"></label>
    <button>Déclarer la panne</button>
</form>

<table>
    <tr><th>Moto</th><th>Du</th><th>Au</th><th>Description</th></tr>
    <?php foreach ($pannes as $p): ?>
    <tr><td><?= htmlspecialchars($p['immatriculation']) ?></td><td><?= $p['date_debut'] ?></td>
        <td><?= $p['date_fin'] ?></td><td><?= htmlspecialchars($p['description'] ?? '') ?></td></tr>
    <?php endforeach; ?>
</table>

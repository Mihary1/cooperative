<form method="get">
    Date : <input type="date" name="date" value="<?= htmlspecialchars($date) ?>">
    <button>Voir</button>
</form>
<p><?= count($motos) ?> moto(s) disponible(s) le <?= htmlspecialchars($date) ?> :</p>
<table>
    <tr><th>Immatriculation</th><th>Marque</th></tr>
    <?php foreach ($motos as $m): ?>
    <tr><td><?= htmlspecialchars($m['immatriculation']) ?></td><td><?= htmlspecialchars($m['marque']) ?></td></tr>
    <?php endforeach; ?>
</table>

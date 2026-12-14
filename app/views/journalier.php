<form method="get">
    Jour : <input type="date" name="date" value="<?= htmlspecialchars($date) ?>">
    <button>Filtrer</button> <a href="/journalier">Tout afficher</a>
</form>
<table>
    <tr><th>Date</th><th>Moto</th><th>Livreur</th><th>Km effectués</th><th>Recette (Ar)</th><th>Carburant (Ar)</th></tr>
    <?php foreach ($lignes as $l): ?>
    <tr>
        <td><?= $l['date_jour'] ?></td>
        <td><?= htmlspecialchars($l['immatriculation']) ?></td>
        <td><?= htmlspecialchars($l['livreur']) ?></td>
        <td class="n"><?= $l['km'] ?></td>
        <td class="n"><?= number_format($l['recette'], 0, ',', ' ') ?></td>
        <td class="n"><?= number_format($l['carburant'], 0, ',', ' ') ?></td>
    </tr>
    <?php endforeach; ?>
</table>

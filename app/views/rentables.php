<table>
    <tr><th>Jour</th><th>Moto</th><th>Livreur</th><th>Trajet</th><th>Horaire</th>
        <th>Recette</th><th>Carburant</th><th>Bénéfice (Ar)</th></tr>
    <?php foreach ($tournees as $t): ?>
    <tr>
        <td><?= $t['date_jour'] ?></td>
        <td><?= htmlspecialchars($t['immatriculation']) ?></td>
        <td><?= htmlspecialchars($t['livreur']) ?></td>
        <td><?= htmlspecialchars($t['depot'] . ' → ' . $t['zone']) ?></td>
        <td><?= substr($t['date_debut'], 11) ?> - <?= substr($t['date_fin'], 11) ?></td>
        <td class="n"><?= number_format($t['recette'], 0, ',', ' ') ?></td>
        <td class="n"><?= number_format($t['carburant'], 0, ',', ' ') ?></td>
        <td class="n"><strong><?= number_format($t['benefice'], 0, ',', ' ') ?></strong></td>
    </tr>
    <?php endforeach; ?>
</table>

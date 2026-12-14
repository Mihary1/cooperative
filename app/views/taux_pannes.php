<table>
    <tr><th>Mois</th><th>Moto</th><th>Jours de panne</th><th>Taux de panne</th></tr>
    <?php foreach ($lignes as $l): ?>
    <tr><td><?= $l['mois'] ?></td><td><?= htmlspecialchars($l['immatriculation']) ?></td>
        <td class="n"><?= $l['jours_panne'] ?></td><td class="n"><?= $l['taux'] ?> %</td></tr>
    <?php endforeach; ?>
</table>
<p class="note">Taux = jours de panne ÷ 25 jours × 100. Les mois sans panne valent 0 %.</p>

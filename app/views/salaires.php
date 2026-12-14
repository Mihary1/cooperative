<table>
    <tr><th>Jour</th><th>Livreur</th><th>Moto</th><th>Versement</th><th>Minimum</th>
        <th>Taux appliqué</th><th>Salaire (Ar)</th></tr>
    <?php foreach ($lignes as $l): ?>
    <tr>
        <td><?= $l['date_jour'] ?></td>
        <td><?= htmlspecialchars($l['livreur']) ?></td>
        <td><?= htmlspecialchars($l['immatriculation']) ?></td>
        <td class="n"><?= number_format($l['versement'], 0, ',', ' ') ?></td>
        <td class="n"><?= number_format($l['versement_min'], 0, ',', ' ') ?></td>
        <td class="n"><?= $l['taux_applique'] ?> %</td>
        <td class="n"><strong><?= number_format($l['salaire'], 0, ',', ' ') ?></strong></td>
    </tr>
    <?php endforeach; ?>
</table>
<p class="note">Versement = total des recettes de la moto dans la journée.
    Taux haut si versement ≥ minimum, sinon taux bas (taux valables à la date du jour).</p>

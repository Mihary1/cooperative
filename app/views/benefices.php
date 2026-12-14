<h2>Total du bénéfice par moto</h2>
<table>
    <tr><th>Moto</th><th>Bénéfice (Ar)</th></tr>
    <?php foreach ($parMoto as $l): ?>
    <tr><td><?= htmlspecialchars($l['immatriculation']) ?></td>
        <td class="n"><?= number_format($l['benefice'], 0, ',', ' ') ?></td></tr>
    <?php endforeach; ?>
</table>

<h2>Total du bénéfice par jour</h2>
<table>
    <tr><th>Jour</th><th>Bénéfice (Ar)</th></tr>
    <?php foreach ($parJour as $l): ?>
    <tr><td><?= $l['date_jour'] ?></td>
        <td class="n"><?= number_format($l['benefice'], 0, ',', ' ') ?></td></tr>
    <?php endforeach; ?>
</table>
<p class="note">Bénéfice = recette − carburant.</p>

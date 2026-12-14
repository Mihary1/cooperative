<?php include __DIR__ . '/_erreur.php'; ?>
<p class="note">On ne modifie jamais une ancienne ligne : on ajoute de nouveaux taux avec une date
    d'application. Les salaires passés gardent donc leurs anciens taux.</p>

<h2>Pourcentages de salaire</h2>
<form method="post" action="/parametres/taux" class="form">
    <label>À partir du <input type="date" name="date_application" required></label>
    <label>Taux si ≥ minimum (%) <input type="number" name="taux_haut" step="0.01" required></label>
    <label>Taux si &lt; minimum (%) <input type="number" name="taux_bas" step="0.01" required></label>
    <button>Ajouter</button>
</form>
<table>
    <tr><th>Applicable depuis</th><th>Taux haut</th><th>Taux bas</th></tr>
    <?php foreach ($taux as $t): ?>
    <tr><td><?= $t['date_application'] ?></td><td class="n"><?= $t['taux_haut'] ?> %</td>
        <td class="n"><?= $t['taux_bas'] ?> %</td></tr>
    <?php endforeach; ?>
</table>

<h2>Versement minimum par moto</h2>
<form method="post" action="/parametres/minimum" class="form">
    <label>Moto
        <select name="moto_id">
            <?php foreach ($motos as $m): ?>
            <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['immatriculation']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>À partir du <input type="date" name="date_application" required></label>
    <label>Montant (Ar) <input type="number" name="montant" min="0" step="100" required></label>
    <button>Ajouter</button>
</form>
<table>
    <tr><th>Moto</th><th>Applicable depuis</th><th>Montant (Ar)</th></tr>
    <?php foreach ($minimums as $v): ?>
    <tr><td><?= htmlspecialchars($v['immatriculation']) ?></td><td><?= $v['date_application'] ?></td>
        <td class="n"><?= number_format($v['montant'], 0, ',', ' ') ?></td></tr>
    <?php endforeach; ?>
</table>

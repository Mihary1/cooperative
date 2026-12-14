<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($titre) ?> - Coopérative Moto</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<nav>
    <strong>🏍 Coopérative Moto</strong>
    <a href="/">Accueil</a>
    <a href="/journalier">Liste journalière</a>
    <a href="/benefices">Bénéfices</a>
    <a href="/rentables">Plus rentables</a>
    <a href="/disponibles">Disponibilité</a>
    <a href="/taux-pannes">Taux pannes</a>
    <a href="/pannes">Pannes</a>
    <a href="/salaires">Salaires</a>
    <a href="/parametres">Paramètres</a>
</nav>
<main>
    <h1><?= htmlspecialchars($titre) ?></h1>
    <?= $contenu /* HTML de la page, préparé par le contrôleur */ ?>
</main>
</body>
</html>

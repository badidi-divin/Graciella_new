<?php
// Connexion à la base de données
$pdo = new PDO("mysql:host=localhost;dbname=grace;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Vérifie si l'ID est passé dans l'URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID du mariage non spécifié.");
}

$id = $_GET['id'];

// Récupération des données du mariage
$stmt = $pdo->prepare("SELECT * FROM mariages WHERE id = ?");
$stmt->execute([$id]);
$mariage = $stmt->fetch();

if (!$mariage) {
    die("Mariage non trouvé.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails du Mariage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .section-title {
            background-color: #f1f1f1;
            padding: 10px;
            font-weight: bold;
            margin-top: 30px;
        }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5 mb-5">
    <h2 class="mb-4">📝 Détails du Mariage</h2>

    <div class="section-title">🧔 Époux</div>
    <div class="row">
        <div class="col-md-4">Nom : <strong><?= $mariage['nom_epoux'] ?></strong></div>
        <div class="col-md-4">Prénom : <strong><?= $mariage['prenom_epoux'] ?></strong></div>
        <div class="col-md-4">Né le : <strong><?= $mariage['naissance_epoux'] ?></strong></div>
        <div class="col-md-4">Lieu de naissance : <strong><?= $mariage['lieu_naissance_epoux'] ?></strong></div>
        <div class="col-md-4">Nationalité : <strong><?= $mariage['nationalite_epoux'] ?></strong></div>
        <div class="col-md-4">Profession : <strong><?= $mariage['profession_epoux'] ?></strong></div>
        <div class="col-md-4">Adresse : <strong><?= $mariage['adresse_epoux'] ?></strong></div>
        <div class="col-md-4">Téléphone : <strong><?= $mariage['tel_epoux'] ?></strong></div>
        <div class="col-md-4">Pièce : <strong><?= $mariage['piece_epoux'] ?></strong></div>
        <div class="col-md-4">Père : <strong><?= $mariage['pere_epoux'] ?></strong></div>
        <div class="col-md-4">Mère : <strong><?= $mariage['mere_epoux'] ?></strong></div>
    </div>

    <div class="section-title">👩 Épouse</div>
    <div class="row">
        <div class="col-md-4">Nom : <strong><?= $mariage['nom_epouse'] ?></strong></div>
        <div class="col-md-4">Prénom : <strong><?= $mariage['prenom_epouse'] ?></strong></div>
        <div class="col-md-4">Née le : <strong><?= $mariage['naissance_epouse'] ?></strong></div>
        <div class="col-md-4">Lieu de naissance : <strong><?= $mariage['lieu_naissance_epouse'] ?></strong></div>
        <div class="col-md-4">Nationalité : <strong><?= $mariage['nationalite_epouse'] ?></strong></div>
        <div class="col-md-4">Profession : <strong><?= $mariage['profession_epouse'] ?></strong></div>
        <div class="col-md-4">Adresse : <strong><?= $mariage['adresse_epouse'] ?></strong></div>
        <div class="col-md-4">Téléphone : <strong><?= $mariage['tel_epouse'] ?></strong></div>
        <div class="col-md-4">Pièce : <strong><?= $mariage['piece_epouse'] ?></strong></div>
        <div class="col-md-4">Père : <strong><?= $mariage['pere_epouse'] ?></strong></div>
        <div class="col-md-4">Mère : <strong><?= $mariage['mere_epouse'] ?></strong></div>
    </div>

    <div class="section-title">📅 Mariage</div>
    <div class="row">
        <div class="col-md-4">Date : <strong><?= $mariage['date_mariage'] ?></strong></div>
        <div class="col-md-4">Heure : <strong><?= $mariage['heure_mariage'] ?></strong></div>
        <div class="col-md-4">Lieu : <strong><?= $mariage['lieu_mariage'] ?></strong></div>
        <div class="col-md-4">Régime matrimonial : <strong><?= $mariage['regime'] ?></strong></div>
        <div class="col-md-4">Témoin 1 : <strong><?= $mariage['temoin1'] ?></strong></div>
        <div class="col-md-4">Témoin 2 : <strong><?= $mariage['temoin2'] ?></strong></div>
        <div class="col-md-4">Officier : <strong><?= $mariage['officier'] ?></strong></div>
        <div class="col-md-12 mt-2">Observations : <strong><?= nl2br($mariage['observations']) ?></strong></div>
    </div>

    <div class="mt-4">
        <a href="liste_mariage.php" class="btn btn-secondary">← Retour à la liste</a>
        <a href="imprimer-mariage.php?id=<?= $mariage['id'] ?>" class="btn btn-primary">🖨️ Imprimer</a>
    </div>
</div>
</body>
</html>

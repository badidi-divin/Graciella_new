<?php
// Connexion à la base de données
$pdo = new PDO("mysql:host=localhost;dbname=grace;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Vérifie si l'ID est passé en GET
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID du mariage manquant.");
}

$id = $_GET['id'];

// Récupération du mariage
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
    <title>Impression Mariage</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 14px;
            margin: 30px;
        }

        h2, h3 {
            text-align: center;
        }

        .section {
            margin-top: 20px;
        }

        .section h4 {
            border-bottom: 1px solid #000;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 5px;
            vertical-align: top;
        }

        .text-label {
            font-weight: bold;
            width: 30%;
        }

        .signature {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }

        .signature div {
            text-align: center;
            width: 45%;
        }

        @media print {
            @page {
                margin: 20mm;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body onload="window.print()">
        <div align="center">
            <img src="logo.png" alt="" width="50px" height="60px">
        </div>
    <h2>📄 Extrait d’Acte de Mariage</h2>
    
    <h3>Mairie de <?= $mariage['commune'] ?? "Votre commune" ?></h3>

    <!-- Informations époux -->
    <div class="section">
        <h4>👨 Informations de l’Époux</h4>
        <table>
            <tr><td class="text-label">Nom :</td><td><?= $mariage['nom_epoux'] ?></td></tr>
            <tr><td class="text-label">Prénom :</td><td><?= $mariage['prenom_epoux'] ?></td></tr>
            <tr><td class="text-label">Né le :</td><td><?= $mariage['naissance_epoux'] ?> à <?= $mariage['lieu_naissance_epoux'] ?></td></tr>
            <tr><td class="text-label">Nationalité :</td><td><?= $mariage['nationalite_epoux'] ?></td></tr>
            <tr><td class="text-label">Profession :</td><td><?= $mariage['profession_epoux'] ?></td></tr>
            <tr><td class="text-label">Adresse :</td><td><?= $mariage['adresse_epoux'] ?></td></tr>
            <tr><td class="text-label">Téléphone :</td><td><?= $mariage['tel_epoux'] ?></td></tr>
            <tr><td class="text-label">Pièce :</td><td><?= $mariage['piece_epoux'] ?></td></tr>
            <tr><td class="text-label">Père :</td><td><?= $mariage['pere_epoux'] ?></td></tr>
            <tr><td class="text-label">Mère :</td><td><?= $mariage['mere_epoux'] ?></td></tr>
        </table>
    </div>

    <!-- Informations épouse -->
    <div class="section">
        <h4>👩 Informations de l’Épouse</h4>
        <table>
            <tr><td class="text-label">Nom :</td><td><?= $mariage['nom_epouse'] ?></td></tr>
            <tr><td class="text-label">Prénom :</td><td><?= $mariage['prenom_epouse'] ?></td></tr>
            <tr><td class="text-label">Née le :</td><td><?= $mariage['naissance_epouse'] ?> à <?= $mariage['lieu_naissance_epouse'] ?></td></tr>
            <tr><td class="text-label">Nationalité :</td><td><?= $mariage['nationalite_epouse'] ?></td></tr>
            <tr><td class="text-label">Profession :</td><td><?= $mariage['profession_epouse'] ?></td></tr>
            <tr><td class="text-label">Adresse :</td><td><?= $mariage['adresse_epouse'] ?></td></tr>
            <tr><td class="text-label">Téléphone :</td><td><?= $mariage['tel_epouse'] ?></td></tr>
            <tr><td class="text-label">Pièce :</td><td><?= $mariage['piece_epouse'] ?></td></tr>
            <tr><td class="text-label">Père :</td><td><?= $mariage['pere_epouse'] ?></td></tr>
            <tr><td class="text-label">Mère :</td><td><?= $mariage['mere_epouse'] ?></td></tr>
        </table>
    </div>

    <!-- Informations sur le mariage -->
    <div class="section">
        <h4>📆 Informations sur le Mariage</h4>
        <table>
            <tr><td class="text-label">Date :</td><td><?= $mariage['date_mariage'] ?></td></tr>
            <tr><td class="text-label">Heure :</td><td><?= $mariage['heure_mariage'] ?></td></tr>
            <tr><td class="text-label">Lieu :</td><td><?= $mariage['lieu_mariage'] ?></td></tr>
            <tr><td class="text-label">Régime matrimonial :</td><td><?= $mariage['regime'] ?></td></tr>
            <tr><td class="text-label">Témoin 1 :</td><td><?= $mariage['temoin1'] ?></td></tr>
            <tr><td class="text-label">Témoin 2 :</td><td><?= $mariage['temoin2'] ?></td></tr>
            <tr><td class="text-label">Officier :</td><td><?= $mariage['officier'] ?></td></tr>
            <tr><td class="text-label">Observations :</td><td><?= nl2br($mariage['observations']) ?></td></tr>
        </table>
    </div>

    <div class="signature">
        <div>
            <p>Signé par l’Officier d’état civil</p>
            <br><br>
            <strong><?= $mariage['officier'] ?></strong>
        </div>
        <div>
            <p>Cachet de la commune</p>
            <br><br>
            <strong><?= $mariage['lieu_mariage'] ?></strong>
        </div>
    </div>
</body>
</html>

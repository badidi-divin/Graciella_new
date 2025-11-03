<?php
// Configuration de la base de données
$host = 'localhost';
$dbname = 'grace';
$username = 'root';
$password = '';

try {
    // Connexion à la base de données avec PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Vérification des champs requis
    $required_fields = [
        'nom_epoux', 'prenom_epoux', 'naissance_epoux', 'lieu_naissance_epoux', 'nationalite_epoux',
        'profession_epoux', 'adresse_epoux', 'tel_epoux', 'piece_epoux', 'pere_epoux', 'mere_epoux',
        'nom_epouse', 'prenom_epouse', 'naissance_epouse', 'lieu_naissance_epouse', 'nationalite_epouse',
        'profession_epouse', 'adresse_epouse', 'tel_epouse', 'piece_epouse', 'pere_epouse', 'mere_epouse',
        'date_mariage', 'heure_mariage', 'lieu_mariage', 'regime', 'temoin1', 'temoin2', 'officier'
    ];

    foreach ($required_fields as $field) {
        if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
            throw new Exception("Le champ '$field' est requis.");
        }
    }

    // Vérification
            // ... Connexion et validation des champs inchangés ...

        // Vérifier si l'époux ou l'épouse est déjà marié(e)
        $checkStmt = $pdo->prepare("
        SELECT * FROM mariages 
        WHERE piece_epoux = :piece_epoux OR piece_epouse = :piece_epouse
        OR piece_epoux = :piece_epouse OR piece_epouse = :piece_epoux
        ");

        $checkStmt->execute([
        ':piece_epoux' => $_POST['piece_epoux'],
        ':piece_epouse' => $_POST['piece_epouse']
        ]);

        if ($checkStmt->rowCount() > 0) {
        echo "
        <!DOCTYPE html>
        <html lang='fr'>
        <head>
            <meta charset='UTF-8'>
            <meta http-equiv='refresh' content='4;url=../view/formulaire_mariage.php'>
            <title>Erreur Mariage</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    background-color: #ffe6e6;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    color: red;
                }
                .message {
                    padding: 20px;
                    background-color: #ffd6d6;
                    border: 1px solid #ff9999;
                    border-radius: 8px;
                    box-shadow: 0 0 10px rgba(0,0,0,0.1);
                    text-align: center;
                }
            </style>
        </head>
        <body>
            <div class='message'>
                ❌ L'un des époux est déjà enregistré dans un autre mariage. <br>
                Veuillez vérifier les pièces d'identité.
            </div>
        </body>
        </html>
        ";
        exit();
        }

    // Préparation de la requête d'insertion
    $stmt = $pdo->prepare("
        INSERT INTO mariages (
            nom_epoux, prenom_epoux, naissance_epoux, lieu_naissance_epoux, nationalite_epoux,
            profession_epoux, adresse_epoux, tel_epoux, piece_epoux, pere_epoux, mere_epoux,
            nom_epouse, prenom_epouse, naissance_epouse, lieu_naissance_epouse, nationalite_epouse,
            profession_epouse, adresse_epouse, tel_epouse, piece_epouse, pere_epouse, mere_epouse,
            date_mariage, heure_mariage, lieu_mariage, regime, temoin1, temoin2, officier, observations
        ) VALUES (
            :nom_epoux, :prenom_epoux, :naissance_epoux, :lieu_naissance_epoux, :nationalite_epoux,
            :profession_epoux, :adresse_epoux, :tel_epoux, :piece_epoux, :pere_epoux, :mere_epoux,
            :nom_epouse, :prenom_epouse, :naissance_epouse, :lieu_naissance_epouse, :nationalite_epouse,
            :profession_epouse, :adresse_epouse, :tel_epouse, :piece_epouse, :pere_epouse, :mere_epouse,
            :date_mariage, :heure_mariage, :lieu_mariage, :regime, :temoin1, :temoin2, :officier, :observations
        )
    ");

    // Liaison des paramètres
    $stmt->execute([
        ':nom_epoux' => $_POST['nom_epoux'],
        ':prenom_epoux' => $_POST['prenom_epoux'],
        ':naissance_epoux' => $_POST['naissance_epoux'],
        ':lieu_naissance_epoux' => $_POST['lieu_naissance_epoux'],
        ':nationalite_epoux' => $_POST['nationalite_epoux'],
        ':profession_epoux' => $_POST['profession_epoux'],
        ':adresse_epoux' => $_POST['adresse_epoux'],
        ':tel_epoux' => $_POST['tel_epoux'],
        ':piece_epoux' => $_POST['piece_epoux'],
        ':pere_epoux' => $_POST['pere_epoux'],
        ':mere_epoux' => $_POST['mere_epoux'],
        ':nom_epouse' => $_POST['nom_epouse'],
        ':prenom_epouse' => $_POST['prenom_epouse'],
        ':naissance_epouse' => $_POST['naissance_epouse'],
        ':lieu_naissance_epouse' => $_POST['lieu_naissance_epouse'],
        ':nationalite_epouse' => $_POST['nationalite_epouse'],
        ':profession_epouse' => $_POST['profession_epouse'],
        ':adresse_epouse' => $_POST['adresse_epouse'],
        ':tel_epouse' => $_POST['tel_epouse'],
        ':piece_epouse' => $_POST['piece_epouse'],
        ':pere_epouse' => $_POST['pere_epouse'],
        ':mere_epouse' => $_POST['mere_epouse'],
        ':date_mariage' => $_POST['date_mariage'],
        ':heure_mariage' => $_POST['heure_mariage'],
        ':lieu_mariage' => $_POST['lieu_mariage'],
        ':regime' => $_POST['regime'],
        ':temoin1' => $_POST['temoin1'],
        ':temoin2' => $_POST['temoin2'],
        ':officier' => $_POST['officier'],
        ':observations' => isset($_POST['observations']) ? $_POST['observations'] : ''
    ]);

    // Affichage du message avec redirection HTML
    echo "
    <!DOCTYPE html>
    <html lang='fr'>
    <head>
        <meta charset='UTF-8'>
        <meta http-equiv='refresh' content='2;url=../view/liste_mariage.php'>
        <title>Enregistrement Réussi</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background-color: #f2f2f2;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                color: green;
            }
            .message {
                padding: 20px;
                background-color: #e0ffe0;
                border: 1px solid #b2d8b2;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
                text-align: center;
            }
        </style>
    </head>
    <body>
        <div class='message'>
            ✅ Mariage enregistré avec succès. <br>
            Redirection vers la liste...
        </div>
    </body>
    </html>
    ";
    exit();

} catch (Exception $e) {
    echo "❌ Erreur : " . $e->getMessage();
}
?>

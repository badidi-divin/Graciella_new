<?php
    $host = 'localhost';
    $db   = 'grace';
    $user = 'root';
    $pass = ''; // ou ton mot de passe
    $charset = 'utf8mb4';
    
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

    try {
        $pdo = new PDO($dsn, $user, $pass);
        // Mode exception pour erreurs SQL
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (\PDOException $e) {
        echo "Échec de la connexion : " . $e->getMessage();
        exit;
    }
    ?>
    
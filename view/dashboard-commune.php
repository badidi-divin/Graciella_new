<?php
session_start();

$commune_active = $_SESSION['commune']; // commune active de l'utilisateur

// Connexion à la base de données
$host = 'localhost';
$dbname = 'grace';
$username = 'root';
$password = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer les statistiques filtrées par commune
    $stmt = $pdo->prepare("SELECT 
        COUNT(*) AS total,
        SUM(CASE WHEN observations = 'Effectué' THEN 1 ELSE 0 END) AS effectues,
        SUM(CASE WHEN observations = 'En attente' THEN 1 ELSE 0 END) AS en_attente,
        SUM(CASE WHEN observations = 'Annulé' THEN 1 ELSE 0 END) AS annules
    FROM mariages
    WHERE lieu_mariage = :commune");
    $stmt->execute(['commune' => $commune_active]);
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);

    // Récupérer les 5 premiers mariages de la commune
    $stmt_recent = $pdo->prepare("SELECT nom_epoux, nom_epouse FROM mariages WHERE lieu_mariage = :commune ORDER BY id ASC LIMIT 5");
    $stmt_recent->execute(['commune' => $commune_active]);
    $recent_mariages = $stmt_recent->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Mariage Civil</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }

    .sidebar {
      height: 100vh;
      background-color: #343a40;
      color: white;
    }

    .sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 12px 20px;
    }

    .sidebar a:hover {
      background-color: #495057;
    }

    .content {
      padding: 20px;
    }

    .navbar-brand {
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="container-fluid">
    <div class="row">
      
      <!-- Sidebar -->
      <?php require('menu-commune.php'); ?>

      <!-- Main content -->
      <main class="col-md-10 ms-sm-auto col-lg-10 px-md-4">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
          <div class="container-fluid">
            <a class="navbar-brand" href="#">Tableau de Bord</a>
            <span class="navbar-text ms-auto">
              Bienvenue, <strong><?php echo $_SESSION['username']; ?> (<?php echo $_SESSION['commune']; ?>)</strong>
            </span>
          </div>
        </nav>

        <!-- Dashboard content -->
        <div class="content">
          <h2>Statut général - <?php echo htmlspecialchars($commune_active); ?></h2>
          <div class="row g-3">
            <div class="col-md-3">
              <div class="card text-white bg-primary">
                <div class="card-body">
                  <h5 class="card-title">Total enregistrés</h5>
                  <p class="card-text fs-4"><?php echo $stats['total']; ?></p>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card text-white bg-success">
                <div class="card-body">
                  <h5 class="card-title">Effectués</h5>
                  <p class="card-text fs-4"><?php echo $stats['effectues']; ?></p>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card text-white bg-warning">
                <div class="card-body">
                  <h5 class="card-title">En attente</h5>
                  <p class="card-text fs-4"><?php echo $stats['en_attente']; ?></p>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card text-white bg-danger">
                <div class="card-body">
                  <h5 class="card-title">Annulés</h5>
                  <p class="card-text fs-4"><?php echo $stats['annules']; ?></p>
                </div>
              </div>
            </div>
          </div>

          <hr class="my-4">

          <h4>Activités récentes</h4>
          <ul class="list-group">
            <?php foreach ($recent_mariages as $mariage): ?>
              <li class="list-group-item">🔔 Mariage enregistré : M. <?php echo htmlspecialchars($mariage['nom_epoux']); ?> & Mme <?php echo htmlspecialchars($mariage['nom_epouse']); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

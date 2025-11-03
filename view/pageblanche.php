<?php  ?>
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
      <nav class="col-md-2 d-none d-md-block sidebar">
        <div class="p-3">
          <h5 class="text-center mb-4">État Civil</h5>
          <a href="dashboard.php">🏠 Accueil</a>
          <a href="#">📄 Liste des mariages</a>
          <a href="#">➕ Ajouter un mariage</a>
          <a href="#">📑 Certificats</a>
          <a href="#">📊 Statistiques</a>
          <hr class="bg-light">
          <a href="logout.php">🚪 Déconnexion</a>
        </div>
      </nav>

      <!-- Main content -->
      <main class="col-md-10 ms-sm-auto col-lg-10 px-md-4">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
          <div class="container-fluid">
            <a class="navbar-brand" href="#">Tableau de Bord</a>
            <span class="navbar-text ms-auto">
              Bienvenue, <strong>Agent</strong>
            </span>
          </div>
        </nav>

        <!-- Dashboard content -->
        <div class="content">
          <h2>Statut général</h2>
          <div class="row g-3">
            <div class="col-md-4">
              <div class="card text-white bg-primary">
                <div class="card-body">
                  <h5 class="card-title">Mariages enregistrés</h5>
                  <p class="card-text fs-4">152</p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card text-white bg-success">
                <div class="card-body">
                  <h5 class="card-title">Certificats délivrés</h5>
                  <p class="card-text fs-4">140</p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card text-white bg-warning">
                <div class="card-body">
                  <h5 class="card-title">En attente</h5>
                  <p class="card-text fs-4">12</p>
                </div>
              </div>
            </div>
          </div>

          <hr class="my-4">

          <h4>Activités récentes</h4>
          <ul class="list-group">
            <li class="list-group-item">🔔 Mariage enregistré : M. & Mme Tshibangu</li>
            <li class="list-group-item">📄 Certificat imprimé pour Mme Kalenga</li>
            <li class="list-group-item">⏳ Dossier en attente : couple Nlandu</li>
          </ul>
        </div>
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

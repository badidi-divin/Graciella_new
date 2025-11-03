<?php session_start(); ?>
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
        <div class="content">
          <h2>Liste des Mariage enregistrés</h2> 

          <?php 
            if (isset($succes2)) { ?>
              <div class="alert alert-success">
                <?php echo $succes2; ?>
              </div> 
          <?php } ?>

          <?php
            require '../model/connexion.php';
            $comm = $_SESSION['commune'];
            $rech = isset($_GET['rech']) ? trim($_GET['rech']) : '';

            if (!empty($rech)) {
              $stmt = $pdo->prepare("SELECT * FROM mariages WHERE id = :id AND lieu_mariage = :commune");
              $stmt->execute(['id' => $rech, 'commune' => $comm]);
            } else {
              $stmt = $pdo->prepare("SELECT * FROM mariages WHERE lieu_mariage = :commune ORDER BY id DESC");
              $stmt->execute(['commune' => $comm]);
            }
            $resultats = $stmt->fetchAll();
          ?>

          <!-- Formulaire de recherche -->
          <form method="GET" class="row g-3">
            <div class="col-md-4">
              <input type="text" name="rech" class="form-control" placeholder="Rechercher par N° dossier..." value="<?php echo htmlspecialchars($rech); ?>">
            </div>
            <div class="col-auto">
              <button type="submit" class="btn btn-success">Rechercher</button>
            </div>
            <div class="col-auto">
              <a href="ajouter-mariage.php" class="btn btn-primary">Ajouter</a>
            </div>
          </form>
          <br>

          <!-- Table HTML -->
          <div class="table-responsive">
            <table class="table table-bordered table-striped">
              <thead class="table-dark">
                <tr>
                  <th>N°Dossier</th>
                  <th>Nom & Prénom Époux</th>
                  <th>Nom & Prénom Épouse</th>
                  <th>Date Mariage</th>
                  <th>Heure</th>
                  <th>Etat du Mariage</th>
                  <th>Officier</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  $i = 1;
                  foreach ($resultats as $affiche) {
                ?>
                  <tr>
                    <td><?= htmlspecialchars($affiche['id']); ?></td>
                    <td><?= htmlspecialchars($affiche['nom_epoux'] . ' ' . $affiche['prenom_epoux']); ?></td>
                    <td><?= htmlspecialchars($affiche['nom_epouse'] . ' ' . $affiche['prenom_epouse']); ?></td>
                    <td><?= htmlspecialchars($affiche['date_mariage']); ?></td>
                    <td><?= htmlspecialchars($affiche['heure_mariage']); ?></td>
                    <td><?= htmlspecialchars($affiche['observations']); ?></td>
                    <td><?= htmlspecialchars($affiche['officier']); ?></td>
                    <td>
                      <a href="details-mariage.php?id=<?= $affiche['id']; ?>" class="btn btn-info btn-sm">Voir</a>
                      <a href="imprimer-mariage.php?id=<?= $affiche['id']; ?>" class="btn btn-primary">🖨️</a>
                      <a onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce mariage ?');" href="../controllers/supprimer-mariage.php?id=<?= $affiche['id']; ?>" class="btn btn-danger btn-sm">Supprimer</a>
                    </td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

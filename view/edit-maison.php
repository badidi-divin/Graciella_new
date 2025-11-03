<?php require_once('../controllers/maisonController.php')  ?>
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
          <a href="maisoncommunale.php">🏠 Maison communale</a>
          <hr class="bg-light">
          <a href="logout.php">🚪 Déconnexion</a>
        </div>
      </nav>

      <!-- Main content -->
      <main class="col-md-10 ms-sm-auto col-lg-10 px-md-4">
        <!-- Navbar -->
        <!-- Dashboard content -->
        <div class="content">
  <h2>Edition</h2>
  
  <!-- Table HTML -->
  <div class="table-responsive mt-4">
  <?php
            if (isset($success)) { ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                </div>
            <?php }
        ?>
  <div class="card-header bg-primary text-white">
      
      <h5 class="mb-0">Edition une maison communale</h5>
    </div>
  <div class="card shadow-sm">

    <div class="card-body">
      <form action="" method="POST">
      <div class="mb-3">
                            <label for="email" class="form-label">Commune</label>
                            <select name="commune" id="" class="form-control">
                                <option value="Maluku">Maluku</option>
                                <option value="Nsele">Nsele</option>
                                <option value="masina">Masina</option>
                                <option value="N'Djili">N'djili</option>
                                <option value="Kimbanseke">Kimbanseke</option>
                                <option value="Matete">Matete</option>
                                <option value="Kinsenso">Kinsenso</option>
                                <option value="Lemba">Lemba</option>
                                <option value="barumbu">Barumbu</option>
                                <option value="Kinshasa">Kinshasa</option>
                                <option value="Gombe">Lingwala</option>
                                <option value="Bandal">bandal</option>
                                <option value="Ngaba">Ngaba</option>
                                <option value="Ngiri">Ngiri-Ngiri</option>
                                <option value="Limete">Limete</option>
                                <option value="Kasa-vubu">Kasa-vubu</option>
                            </select>
                        </div>
        <div class="mb-3">
          <label for="maison" class="form-label">Nom d'utilisateur</label>
          <input type="text" name="username" id="maison" class="form-control" placeholder="xxx -  xxx" value="<?php echo $info['username'];?>">
        </div>
        <div class="mb-3">
          <label for="maison" class="form-label">Mot de passe</label>
          <input type="password" name="mdp" id="maison" class="form-control" placeholder="xxx - xxxx" value="<?php echo $info['mdp'];?>">
        </div>
        <button type="submit" class="btn btn-success" name="envoie2">Editer</button>
      </form>
    </div>
  </div>
</div>

  </div>
</div>

      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

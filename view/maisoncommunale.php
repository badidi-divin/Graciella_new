<?php  require_once '../controllers/maisonController.php'; ?>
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
  <h2>Liste des Maisons communales enregistrés</h2> 

  <?php 
        if (isset($succes2)) { ?>
           <div class="alert alert-success">
                <?php echo $succes2;  ?>
           </div> 
      <?php  }
  ?>
  
  <!-- Table HTML -->
  <div class="table-responsive mt-4">
    <div>
        <form action="">
            <div class="form-group">
                <label for="">Recherche</label>
                <input type="text" name="rech" placeholder="Entrer la valeur à chercher...." class="form-control" value="<?php if (isset($rech)) {
                    echo $rech;
                }  ?>">
            </div> <br>
            <div class="form-group">
                <button type="submit" name="recherche" class="btn btn-success">Recherche</button>
                <a href="ajouter.php" class="btn btn-primary">Ajouter</a>
                <a href="imprimer-maison.php" class="btn btn-primary">Imprimer</a>
            </div>
        </form> <br>
    </div>
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Commune</th>
          <th>Utilisateur</th>
          <th>Mot de passe</th>
          <th>Date Création</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
            <?php while($affiche=$req->fetch()){ ?>
                <tr>
                    <td><?php echo $affiche['id']; ?></td>
                    <td><?php echo $affiche['commune']; ?></td>
                    <td><?php echo $affiche['username']; ?></td>
                    <td><?php echo $affiche['mdp']; ?></td>
                    <td><?php echo $affiche['date_creation']; ?></td>
                    <td>
                        <a href="edit-maison.php?id2=<?php echo $affiche['id']; ?>" class="btn btn-success">Editer</a>
                        <a onclick="return confirm('Etes-vous sûr???')" href="../controllers/maisonController.php?id=<?php echo $affiche['id']; ?>" class="btn btn-danger">Supprimer</a>
                    </td>
                </tr>



            <?php }?>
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

<?php require_once('../controllers/edition-mariage.php'); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Mariage Civil</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap JS + Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body {
      background-color: #f1f3f5;
    }

    .sidebar {
      min-height: 100vh;
      background-color: #343a40;
      color: white;
    }

    .sidebar a {
      color: white;
      text-decoration: none;
      padding: 15px;
      display: block;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar a:hover {
      background-color: #495057;
    }

    .main-content {
      flex-grow: 1;
      padding: 30px;
    }

    .form-section {
      background-color: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
      margin-bottom: 30px;
    }

    h2, h5 {
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="d-flex">
    
    <!-- Sidebar -->
    <div class="sidebar p-3 col-md-2">
      <?php require('menu-commune.php'); ?>
    </div>

    <!-- Main content -->
    <div class="main-content col-md-10">
  <h2 class="text-center mb-4">📋 Formulaire d'edition de mariage</h2>

  <form id="formMariage" method="POST" action="../controllers/editer_mariage.php">
    
    <!-- Étape 1 : Époux -->
    <div class="form-section" id="step1">
      <h5 class="text-primary">👨 Informations sur l'époux</h5>
      <div class="row">
        <div class="col-md-6 mb-3"><input type="text" value='<?php echo $_GET['id']; ?>' hidden><input type="text" name="nom_epoux" class="form-control" value="<?php echo $mariageuser['nom_epoux']  ?>" placeholder="Nom complet" required></div>
        <div class="col-md-6 mb-3"><input type="text" name="prenom_epoux" class="form-control" placeholder="Prénoms" value="<?php echo $mariageuser['prenom_epoux']  ?>" required></div>
        <div class="col-md-4 mb-3"><input type="date" name="naissance_epoux" class="form-control" value="<?php echo $mariageuser['naissance_epoux']  ?>" required></div>
        <div class="col-md-4 mb-3"><input type="text" name="lieu_naissance_epoux" class="form-control" value="<?php echo $mariageuser['lieu_naissance_epoux']  ?>"  placeholder="Lieu de naissance" required></div>
        <div class="col-md-4 mb-3"><input type="text" name="nationalite_epoux" class="form-control" value="<?php echo $mariageuser['nationalite_epoux']  ?>" placeholder="Nationalité" required></div>
        <div class="col-md-6 mb-3"><input type="text" name="profession_epoux" class="form-control" value="<?php echo $mariageuser['profession_epoux']  ?>" placeholder="Profession" required></div>
        <div class="col-md-6 mb-3"><input type="text" name="adresse_epoux" class="form-control" value="<?php echo $mariageuser['adresse_epoux']  ?>" placeholder="Adresse actuelle" required></div>
        <div class="col-md-6 mb-3"><input type="number" name="tel_epoux" class="form-control" value="<?php echo $mariageuser['tel_epoux']  ?>" placeholder="Téléphone" required></div>
        <div class="col-md-6 mb-3"><input type="text" name="piece_epoux" class="form-control" value="<?php echo $mariageuser['piece_epoux']  ?>" placeholder="Numéro pièce d'identité" required></div>
        <div class="col-md-6 mb-3"><input type="text" name="pere_epoux" class="form-control" value="<?php echo $mariageuser['pere_epoux']  ?>" placeholder="Nom du père" required></div>
        <div class="col-md-6 mb-3"><input type="text" name="mere_epoux" class="form-control" value="<?php echo $mariageuser['mere_epoux']  ?>" placeholder="Nom de la mère" required></div>
      </div>
      <div class="text-end">
        <button type="button" class="btn btn-primary" onclick="nextStep(2)">Suivant</button>
      </div>
    </div>

    <!-- Étape 2 : Épouse -->
    <div class="form-section d-none" id="step2">
      <h5 class="text-primary">👩 Informations sur l'épouse</h5>
      <div class="row">
        <div class="col-md-6 mb-3"><input type="text" name="nom_epouse"  value="<?php echo $mariageuser['nom_epouse']  ?>" class="form-control" placeholder="Nom complet" required></div>
        <div class="col-md-6 mb-3"><input type="text" name="prenom_epouse" value="<?php echo $mariageuser['prenom_epouse']  ?>"  class="form-control" placeholder="Prénoms" required></div>
        <div class="col-md-4 mb-3"><input type="date" name="naissance_epouse" value="<?php echo $mariageuser['naissance_epouse']  ?>"  class="form-control" required></div>
        <div class="col-md-4 mb-3"><input type="text" name="lieu_naissance_epouse" class="form-control" value="<?php echo $mariageuser['lieu_naissance_epouse']  ?>" placeholder="Lieu de naissance" required></div>
        <div class="col-md-4 mb-3"><input type="text" name="nationalite_epouse" class="form-control" value="<?php echo $mariageuser['nationalite_epouse']  ?>" placeholder="Nationalité" required></div>
        <div class="col-md-6 mb-3"><input type="text" name="profession_epouse" class="form-control" value="<?php echo $mariageuser['profession_epouse']  ?>" placeholder="Profession" required></div>
        <div class="col-md-6 mb-3"><input type="text" name="adresse_epouse" class="form-control" value="<?php echo $mariageuser['adresse_epouse']  ?>" placeholder="Adresse actuelle" required></div>
        <div class="col-md-6 mb-3"><input type="number" name="tel_epouse" class="form-control" value="<?php echo $mariageuser['tel_epouse']  ?>" placeholder="Téléphone" required></div>
        <div class="col-md-6 mb-3"><input type="text" name="piece_epouse" class="form-control" value="<?php echo $mariageuser['piece_epouse']  ?>" placeholder="Numéro pièce d'identité" required></div>
        <div class="col-md-6 mb-3"><input type="text" name="pere_epouse" class="form-control" value="<?php echo $mariageuser['pere_epouse']  ?>" placeholder="Nom du père" required></div>
        <div class="col-md-6 mb-3"><input type="text" name="mere_epouse" class="form-control" value="<?php echo $mariageuser['mere_epouse']  ?>" placeholder="Nom de la mère" required></div>
      </div>
      <div class="d-flex justify-content-between">
        <button type="button" class="btn btn-secondary" onclick="nextStep(1)">Précédent</button>
        <button type="button" class="btn btn-primary" onclick="nextStep(3)">Suivant</button>
      </div>
    </div>

    <!-- Étape 3 : Détails mariage -->
    <div class="form-section d-none" id="step3">
      <h5 class="text-primary">💍 Informations sur le mariage</h5>
      <div class="row">
        <div class="col-md-6 mb-3"><input type="date" value="<?php echo $mariageuser['date_mariage']  ?>"  name="date_mariage" class="form-control" required></div>
        <div class="col-md-6 mb-3"><input type="time" value="<?php echo $mariageuser['heure_mariage']  ?>"  name="heure_mariage" class="form-control" required></div>
        <div class="col-md-6 mb-3"><input type="text" value="<?php echo $mariageuser['lieu_mariage']  ?>" name="lieu_mariage" value="<?php echo $mariageuser['lieu_mariage']  ?>" class="form-control" placeholder="Lieu / Maison communale" required  readonly></div>
        <div class="col-md-6 mb-3">
          <select name="regime" class="form-control" required>
            <option value="">-- Choisir le régime matrimonial --</option>
            <option value="Communauté de biens">Communauté de biens</option>
            <option value="Séparation de biens">Séparation de biens</option>
          </select>
        </div>
        <div class="col-md-6 mb-3"><input type="text" name="temoin1" value="<?php echo $mariageuser['temoin1']  ?>" class="form-control" placeholder="Nom et prénom du témoin 1" required></div>
        <div class="col-md-6 mb-3"><input type="text" name="temoin2" value="<?php echo $mariageuser['temoin2']  ?>" class="form-control" placeholder="Nom et prénom du témoin 2" required></div>
        <div class="col-md-12 mb-3"><input type="text" name="officier" value="<?php echo $mariageuser['officier']  ?>"  class="form-control" placeholder="Officier de l’état civil" required></div>
        <div class="col-md-6 mb-3">
          <select name="observations" class="form-control" required>
            <option value="">-- Choisir l'Etat du Mariage --</option>
            <option value="En attente" <?php if(isset($mariageuser['observations']) && $mariageuser['observations'] == 'En attente') echo 'selected'; ?>>En attente</option>
            <option value="Effectué" <?php if(isset($mariageuser['observations']) && $mariageuser['observations'] == 'Effectué') echo 'selected'; ?>>Effectué</option>
            <option value="Annuler" <?php if(isset($mariageuser['observations']) && $mariageuser['observations'] == 'Annuler') echo 'selected'; ?>>Annuler</option>
          </select>
        </div>
      </div>
      <div class="d-flex justify-content-between">
        <button type="button" class="btn btn-secondary" onclick="nextStep(2)">Précédent</button>
        <button type="submit" class="btn btn-success">✅ Editer le mariage</button>
      </div>
    </div>

  </form>
</div>

<!-- Script JS pour gérer les étapes -->
<script>
  function nextStep(step) {
    document.querySelectorAll('.form-section').forEach(section => section.classList.add('d-none'));
    document.getElementById('step' + step).classList.remove('d-none');
  }
</script>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

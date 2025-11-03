<?php
    require_once('../controllers/communeController.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f2f2f2;
        }

        .login-container {
            margin-top: 2%;
        }

        .login-box {
            background-color: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #0d6efd;
        }
    </style>
</head>
<body>
    <div class="container login-container">
        <div class="row justify-content-center">
          
            <div class="col-md-4">
                <div class="login-box">
                <div align="center">
                <img src="../ressources/img/logo.png" alt="" width="80px" height="80px">
                </div>
                    <h3 class="text-center mb-4">Se connecter</h3>
                    <h5 align="center">Maison Communale</h5>
                    <?php
                            if (isset($erreur)) { ?>
                                <div class="alert alert-danger">
                                    <?php echo $erreur; ?>
                                </div>
                            <?php }
                        ?>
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
                            <label for="password" class="form-label">username</label>
                            <input type="text" class="form-control" name="username" placeholder="Entrez votre mot de passe" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" name="password" placeholder="Entrez votre mot de passe" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary" name="test1">Se connecter</button>
                        </div>
                     
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

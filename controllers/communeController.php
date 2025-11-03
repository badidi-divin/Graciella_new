<?php
    require_once '../model/connexion.php';
    session_start();

    if (isset($_POST['test1'])) {
        $username=htmlspecialchars($_POST['username']);
        $mdp=htmlspecialchars($_POST['password']);
        $commune=htmlspecialchars($_POST['commune']);

        $requete="SELECT * FROM maisoncommunale WHERE username='$username' AND mdp='$mdp' AND commune='$commune'";
        $req=$pdo->query($requete);

        $userexist=$req->rowcount();

        if($userexist==1){
            $usertable=$req->fetch();
            $_SESSION['username']=$usertable['username'];
            $_SESSION['commune']=$usertable['commune'];
            header('location:dashboard-commune.php');

        }else{
            $erreur="Données incorrectes!!!!";
        }
    }
    
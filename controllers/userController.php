<?php
    require_once '../model/connexion.php';
    session_start();

    if (isset($_POST['test1'])) {
        $username=htmlspecialchars($_POST['username']);
        $mdp=md5($_POST['password']);

        $requete="SELECT * FROM user WHERE username='$username' AND mdp='$mdp'";
        $req=$pdo->query($requete);

        $userexist=$req->rowcount();

        if($userexist==1){
            $usertable=$req->fetch();
            $_SESSION['username']=$usertable['username'];
            $_SESSION['role']=$usertable['role'];
            header('location:dashboard.php');

        }else{
            $erreur="Données incorrectes!!!!";
        }
    }

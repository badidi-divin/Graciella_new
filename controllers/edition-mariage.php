<?php
    include '../model/connexion.php';
    $id=$_GET['id'];
    $requete="SELECT * FROM mariages WHERE id='$id'";
    $req=$pdo->query($requete);
    $mariageuser=$req->fetch();
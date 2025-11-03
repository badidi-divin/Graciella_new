<?php
    include '../model/connexion.php';

    if (isset($_POST['envoie'])) {
        $commune=htmlspecialchars($_POST['commune']);
        $username=htmlspecialchars($_POST['username']);
        $mdp=htmlspecialchars($_POST['mdp']);

        $requete="INSERT INTO maisoncommunale SET commune='$commune', username='$username',mdp='$mdp'";
        $req=$pdo->query($requete);
        $success='Enregistrement effectué avec succés!!!!';
    }

    // Selection user 
    if (isset($_GET['recherche'])) {
        $rech=$_GET['rech'];
        $requete="SELECT * FROM maisoncommunale WHERE commune LIKE '%$rech%'";
    }else{
        $requete="SELECT * FROM maisoncommunale";
    }
    $req=$pdo->query($requete);

    if (isset($_GET['id'])) {
        $id=$_GET['id'];

        $requete="DELETE FROM maisoncommunale WHERE id='$id'";
        $req=$pdo->query($requete);
        ?>
            <script>
                alert("Suppression effectuée avec succès!!!")
                window.open('../view/maisoncommunale.php','_self')
            </script>
        <?php
    }
    if (isset($_GET['id2'])) {
        $id2=$_GET['id2'];
        $requete="SELECT * FROM maisoncommunale WHERE id='$id2'";
        $req=$pdo->query($requete);
        $info=$req->fetch();

        if (isset($_POST['envoie2'])) {
            $commune=htmlspecialchars($_POST['commune']);
            $username=htmlspecialchars($_POST['username']);
            $mdp=htmlspecialchars($_POST['mdp']);
    
            $requete="UPDATE maisoncommunale SET commune='$commune', username='$username',mdp='$mdp' WHERE id='$id2'";
            $req=$pdo->query($requete);
            $success='Edition effectué avec succés!!!!';
        }
    }
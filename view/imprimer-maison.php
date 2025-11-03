<?php
require('fpdf/fpdf.php');

// Connexion à la base de données
require '../model/connexion.php';

// Création du PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14);

// Logo centré
$logoPath = 'logo.png'; // Ton logo
$logoWidth = 20;
$pageWidth = $pdf->GetPageWidth();
$x = ($pageWidth - $logoWidth) / 2;
$pdf->Image($logoPath, $x, 10, $logoWidth); // Y=10mm depuis le haut

$pdf->Ln(30); // Saut de ligne après le logo

// Titre
$pdf->Cell(0, 10, utf8_decode('Liste des maisons communales avec Utilisateurs'), 0, 1, 'C');
$pdf->Ln(5);

// En-têtes de colonne
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(10, 10, 'ID', 1);
$pdf->Cell(50, 10, 'Commune', 1);
$pdf->Cell(60, 10, 'Nom utilisateur', 1);
$pdf->Cell(60, 10, 'Mot de passe', 1);
$pdf->Ln();

// Requête pour récupérer les données
$requete = "SELECT * FROM maisoncommunale";
$req = $pdo->query($requete);

// Contenu du tableau
$pdf->SetFont('Arial', '', 11);
while ($row = $req->fetch(PDO::FETCH_ASSOC)) {
    $pdf->Cell(10, 10, $row['id'], 1);
    $pdf->Cell(50, 10, utf8_decode($row['commune']), 1);
    $pdf->Cell(60, 10, utf8_decode($row['username']), 1);
    $pdf->Cell(60, 10, utf8_decode($row['mdp']), 1);
    $pdf->Ln();
}

// Affichage ou téléchargement du PDF
$pdf->Output('I', 'liste_maisoncommunale.pdf');
?>

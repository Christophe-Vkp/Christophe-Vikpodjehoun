<?php
include 'connexion.php';

if (isset($_POST['ajouter'])) {
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $quantite = $_POST['quantite'];
    
    $requete = "INSERT INTO produits (nom, prix, quantite) VALUES ('$nom', '$prix', '$quantite')";
    
    if (mysqli_query($connexion, $requete)) {
        echo "<script>alert('Produit ajouté!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Erreur!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ajouter un Produit</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        form { max-width: 400px; }
        input { width: 100%; padding: 10px; margin: 10px 0; }
        .btn { background-color: #4CAF50; color: white; padding: 10px 20px; 
               border: none; cursor: pointer; }
        .btn-retour { background-color: gray; color: white; padding: 10px 20px; 
                      text-decoration: none; display: inline-block; margin-top: 10px; }
    </style>
</head>
<body>
    <h1>Ajouter un Produit</h1>
    
    <form method="POST">
        <label>Nom du produit:</label>
        <input type="text" name="nom" required>
        
        <label>Prix:</label>
        <input type="number" name="prix" required>
        
        <label>Quantité:</label>
        <input type="number" name="quantite" required>
        
        <button type="submit" name="ajouter" class="btn">Ajouter</button>
    </form>
    
    <a href="index.php" class="btn-retour">Retour à la liste</a>
</body>
</html>
<?php
include 'connexion.php';

$requete = "SELECT * FROM produits";
$resultat = mysqli_query($connexion, $requete);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Liste des Produits</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 10px; text-align: left; }
        th { background-color: #4cacafff; color: white; }
        .btn { background-color: #5e4cafff; color: white; padding: 10px 20px; 
               text-decoration: none; display: inline-block; margin-bottom: 20px; }
        .btn-supprimer { background-color: red; color: white; padding: 5px 10px; 
                         text-decoration: none; }
    </style>
</head>
<body>
    <h1>Liste des Produits</h1>
    
    <a href="ajouter.php" class="btn">Ajouter un produit</a>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prix</th>
            <th>Quantité</th>
            <th>Action</th>
        </tr>
        
        <?php
        while ($produit = mysqli_fetch_assoc($resultat)) {
            echo "<tr>";
            echo "<td>" . $produit['id'] . "</td>";
            echo "<td>" . $produit['nom'] . "</td>";
            echo "<td>" . $produit['prix'] . " FCFA</td>";
            echo "<td>" . $produit['quantite'] . "</td>";
            echo "<td><a href='supprimer.php?id=" . $produit['id'] . "' class='btn-supprimer'>Supprimer</a></td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'config.php';

// Statistiques
$totalProduits = $pdo->query("SELECT COUNT(*) FROM produits")->fetchColumn();
$valeurStock = $pdo->query("SELECT SUM(qnt_stock * prix_unitaire) FROM produits")->fetchColumn();
$stockFaible = $pdo->query("SELECT COUNT(*) FROM produits WHERE qnt_stock <= seuil_min OR qnt_stock = 0")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - StockManager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div>📦 StockManager</div>
        <div>
            Bienvenue, <strong><?= htmlspecialchars($_SESSION['nom']) ?></strong> 
            (<?= $_SESSION['role'] ?>)
        </div>
        <a href="logout.php" style="color:white;">Déconnexion</a>
    </header>

    <div class="container">
        <h1>Tableau de Bord</h1>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin: 30px 0;">
            
            <div class="form-container">
                <h3>Total des Produits</h3>
                <h2 style="color: #3498db; font-size: 3rem;"><?= $totalProduits ?></h2>
            </div>

            <div class="form-container">
                <h3>Valeur Totale du Stock</h3>
                <h2 style="color: #2ecc71; font-size: 2.5rem;">
                    <?= number_format($valeurStock ?? 0, 2) ?> DH
                </h2>
            </div>

            <div class="form-container">
                <h3>Produits en Alerte</h3>
                <h2 style="color: #e74c3c; font-size: 3rem;"><?= $stockFaible ?></h2>
            </div>
        </div>

        <div style="margin-top: 30px;">
            <a href="produits.php" class="btn btn-primary" style="font-size: 18px; padding: 15px 25px;">📋 Gérer les Produits</a>
            <a href="mouvements.php" class="btn btn-success" style="font-size: 18px; padding: 15px 25px; margin-left: 15px;">📥 Enregistrer un Mouvement</a>
        </div>
    </div>
</body>
</html>
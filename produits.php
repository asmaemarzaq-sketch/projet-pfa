<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require_once 'config.php';

// Recherche
$search = isset($_GET['search']) ? $_GET['search'] : '';

$where = '';
$params = [];
if (!empty($search)) {
    $where = "WHERE reference LIKE ? OR designation LIKE ?";
    $params = ["%$search%", "%$search%"];
}

$stmt = $pdo->prepare("SELECT p.*, c.nom_categorie 
                       FROM produits p 
                       LEFT JOIN categories c ON p.id_categorie = c.id 
                       $where 
                       ORDER BY p.reference");
$stmt->execute($params);
$produits = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits - StockManager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div>📦 StockManager</div>
        <div>
            <a href="index.php" style="color:white; margin-right:15px;">Dashboard</a>
            <a href="mouvements.php" style="color:white; margin-right:15px;">Mouvements</a>
            <a href="logout.php" style="color:white;">Déconnexion</a>
        </div>
    </header>

    <div class="container">
        <h1>Liste des Produits</h1>

        <div class="form-container">
            <form method="GET">
                <input type="text" name="search" placeholder="Rechercher par référence ou désignation..." 
                       value="<?= htmlspecialchars($search) ?>" style="width:70%; padding:10px;">
                <button type="submit" class="btn btn-primary">Rechercher</button>
            </form>
        </div>

        <a href="ajouter_produit.php" class="btn btn-success">+ Ajouter un Produit</a>

        <table>
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Désignation</th>
                    <th>Catégorie</th>
                    <th>Quantité</th>
                    <th>Seuil Min</th>
                    <th>Prix Unitaire</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produits as $p): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($p['reference']) ?></strong></td>
                    <td><?= htmlspecialchars($p['designation']) ?></td>
                    <td><?= htmlspecialchars($p['nom_categorie'] ?? 'Sans catégorie') ?></td>
                    <td style="font-weight:bold; color: <?= $p['qnt_stock'] <= $p['seuil_min'] ? '#e74c3c' : 'inherit' ?>">
                        <?= $p['qnt_stock'] ?>
                    </td>
                    <td><?= $p['seuil_min'] ?></td>
                    <td><?= number_format($p['prix_unitaire'], 2) ?> DH</td>
                    <td>
                        <a href="modifier_produit.php?id=<?= $p['id'] ?>" class="btn btn-primary">Modifier</a>
                        <a href="supprimer_produit.php?id=<?= $p['id'] ?>" class="btn btn-danger" 
                           onclick="return confirm('Voulez-vous vraiment supprimer ce produit ?')">Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
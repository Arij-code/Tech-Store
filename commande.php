<?php
session_start();
require 'config.php';

if (empty($_SESSION['panier'])) {
    header("Location: index.php");
    exit;
}

$total = 0;
foreach ($_SESSION['panier'] as $item) {
    $total += $item['prix'] * $item['quantite'];
}

$pdo = getConnexion();

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("INSERT INTO commandes (total, statut) VALUES (?, 'validée') RETURNING id");
    $stmt->execute([$total]);
    $commande = $stmt->fetch(PDO::FETCH_ASSOC);
    $commande_id = $commande['id'];

    $stmt = $pdo->prepare("INSERT INTO commande_lignes (commande_id, produit_id, quantite, prix_unitaire) VALUES (?, ?, ?, ?)");
    foreach ($_SESSION['panier'] as $id => $item) {
        $stmt->execute([$commande_id, $item['id'], $item['quantite'], $item['prix']]);
    }

    $pdo->commit();
    $panier_recap = $_SESSION['panier'];
    unset($_SESSION['panier']);

} catch (Exception $e) {
    $pdo->rollBack();
    die("Erreur : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commande Confirmée</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1> Ma Boutique</h1>
    <a href="index.php" class="btn-panier">← Retour</a>
</header>
<main>
    <div class="confirmation">
        <h2> Commande confirmée !</h2>
        <p>Merci ! Commande n°<strong>#<?= $commande_id ?></strong></p>
        <h3>Récapitulatif :</h3>
        <table class="table-panier">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Quantité</th>
                    <th>Prix</th>
                    <th>Sous-total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($panier_recap as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['nom']) ?></td>
                    <td><?= $item['quantite'] ?></td>
                    <td><?= number_format($item['prix'], 2) ?> DT</td>
                    <td><?= number_format($item['prix'] * $item['quantite'], 2) ?> DT</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3"><strong>TOTAL</strong></td>
                    <td><strong><?= number_format($total, 2) ?> DT</strong></td>
                </tr>
            </tfoot>
        </table>
        <a href="index.php" class="btn-commander">Continuer mes achats!</a>
    </div>
</main>
</body>
</html>
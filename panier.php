<?php
session_start();
require 'config.php';

$total = 0;
if (isset($_SESSION['panier'])) {
    foreach ($_SESSION['panier'] as $item) {
        $total += $item['prix'] * $item['quantite'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Panier</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1> Tech Store</h1>
    <a href="index.php" class="btn-panier">← Continuer les achats</a>
</header>
<main>
    <h2> Mon Panier</h2>
    <?php if (empty($_SESSION['panier'])): ?>
        <div class="panier-vide">
            <p>Votre panier est vide!</p>
            <a href="index.php" class="btn-ajouter">Voir les produits</a>
        </div>
    <?php else: ?>
        <table class="table-panier">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix</th>
                    <th>Quantité</th>
                    <th>Sous-total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['panier'] as $id => $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['nom']) ?></td>
                    <td><?= number_format($item['prix'], 2) ?> DT</td>
                    <td>
                        <form action="panier_action.php" method="POST" style="display:flex;gap:5px;">
                            <input type="hidden" name="action" value="modifier">
                            <input type="hidden" name="produit_id" value="<?= $id ?>">
                            <input type="number" name="quantite" value="<?= $item['quantite'] ?>" min="1" style="width:60px;">
                            <button type="submit" class="btn-modifier">Maj</button>
                        </form>
                    </td>
                    <td><?= number_format($item['prix'] * $item['quantite'], 2) ?> DT</td>
                    <td>
                        <a href="panier_action.php?action=supprimer&id=<?= $id ?>" class="btn-supprimer">✕</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3"><strong>TOTAL</strong></td>
                    <td colspan="2"><strong><?= number_format($total, 2) ?> DT</strong></td>
                </tr>
            </tfoot>
        </table>
        <div class="actions-panier">
            <a href="panier_action.php?action=vider" class="btn-supprimer"> Vider</a>
            <a href="commande.php" class="btn-commander"> Valider la commande</a>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
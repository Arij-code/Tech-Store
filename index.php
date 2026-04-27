<?php
session_start();
require 'config.php';

$pdo = getConnexion();
$stmt = $pdo->query("SELECT p.*, c.nom AS categorie FROM produits p JOIN categories c ON p.categorie_id = c.id ORDER BY p.id");
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

$nbPanier = 0;
if (isset($_SESSION['panier'])) {
    foreach ($_SESSION['panier'] as $item) {
        $nbPanier += $item['quantite'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tech Store</title>
    <link rel="icon" type="image/png" href="techsstore.png">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1> Tech Store</h1>
    <a href="panier.php" class="btn-panier">
         Panier (<?= $nbPanier ?> articles)
    </a>
</header>

<main>
    <h2>Nos Produits</h2>

    <?php if (isset($_GET['msg'])): ?>
        <div class="message success"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <div class="search-bar">
        <input type="text" id="recherche" placeholder=" Rechercher un produit..." onkeyup="filtrer()">
        <select id="filtre-prix" onchange="filtrer()">
            <option value="">Tous les prix</option>
            <option value="bas">Moins de 500 DT</option>
            <option value="moyen">500 - 2000 DT</option>
            <option value="haut">Plus de 2000 DT</option>
        </select>
    </div>

    <div class="produits-grid">
        <?php foreach ($produits as $produit): ?>
        <div class="carte-produit">
            <div class="categorie-badge"><?= htmlspecialchars($produit['categorie']) ?></div>
            <h3><?= htmlspecialchars($produit['nom']) ?></h3>
            <p><?= htmlspecialchars($produit['description']) ?></p>
            <p class="prix"><?= number_format($produit['prix'], 3, '.', '') ?> DT</p>
            <p class="stock">Stock : <?= $produit['stock'] ?></p>
            <form action="panier_action.php" method="POST">
                <input type="hidden" name="produit_id" value="<?= $produit['id'] ?>">
                <input type="hidden" name="action" value="ajouter">
                <button type="submit" class="btn-ajouter">Ajouter au panier</button>
            </form>
        </div>
        <?php endforeach; ?>
    </div>
</main>

<footer>
    <div class="footer-content">
        <div class="footer-section">
            <h3> Tech Store !</h3>
            <p> C'est découvrir la technologie à votre portée !</p>
        </div>
        <div class="footer-section">
            <h3> Contactez-nous</h3>
            <p> +216 71 234 ...</p>
            <p> contact@techstore.tn</p>
            <p> Avenue Habib Bourguiba, Tunis</p>
        </div>
        <div class="footer-section">
            <h3> Horaires</h3>
            <p>Lundi - Vendredi : 8h - 18h</p>
            <p>Samedi : 9h - 14h</p>
            <p>Dimanche : Fermé</p>
        </div>
    </div>
    
</footer>

<script>
function filtrer() {
    const recherche = document.getElementById('recherche').value.toLowerCase();
    const prix = document.getElementById('filtre-prix').value;
    const cartes = document.querySelectorAll('.carte-produit');

    cartes.forEach(carte => {
        const nom = carte.querySelector('h3').textContent.toLowerCase();
        const prixText = parseFloat(carte.querySelector('.prix').textContent);

        let afficher = nom.includes(recherche);

        if (prix === 'bas') afficher = afficher && prixText < 500;
        else if (prix === 'moyen') afficher = afficher && prixText >= 500 && prixText <= 2000;
        else if (prix === 'haut') afficher = afficher && prixText > 2000;

        carte.style.display = afficher ? 'block' : 'none';
    });
}
</script>

</body>
</html>
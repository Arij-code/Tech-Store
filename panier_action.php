<?php
session_start();
require 'config.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'ajouter') {
    $produit_id = intval($_POST['produit_id']);
    $pdo = getConnexion();
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
    $stmt->execute([$produit_id]);
    $produit = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($produit) {
        if (isset($_SESSION['panier'][$produit_id])) {
            $_SESSION['panier'][$produit_id]['quantite']++;
        } else {
            $_SESSION['panier'][$produit_id] = [
                'id'       => $produit['id'],
                'nom'      => $produit['nom'],
                'prix'     => $produit['prix'],
                'quantite' => 1
            ];
        }
        header("Location: index.php?msg=Produit ajouté !");
    }
    exit;
}

if ($action === 'modifier') {
    $produit_id = intval($_POST['produit_id']);
    $quantite   = intval($_POST['quantite']);
    if ($quantite <= 0) {
        unset($_SESSION['panier'][$produit_id]);
    } else {
        $_SESSION['panier'][$produit_id]['quantite'] = $quantite;
    }
    header("Location: panier.php");
    exit;
}

if ($action === 'supprimer') {
    $produit_id = intval($_GET['id']);
    unset($_SESSION['panier'][$produit_id]);
    header("Location: panier.php");
    exit;
}

if ($action === 'vider') {
    unset($_SESSION['panier']);
    header("Location: panier.php");
    exit;
}

header("Location: index.php");
exit;
?>
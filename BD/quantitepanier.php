<?php
session_start();

// Fonction pour ajouter un produit au panier
function ajouterProduitAuPanier($id_produit)
{
    if (!isset($_SESSION['panier'])) {
        $_SESSION['panier'] = array();
    }

    // Vérifie si le produit est déjà dans le panier
    $produit_trouve = false;
    foreach ($_SESSION['panier'] as &$produit) {
        if ($produit['id'] == $id_produit) {
            $produit['quantite']++; // Augmente la quantité du produit existant
            $produit_trouve = true;
            break;
        }
    }

    // Si le produit n'est pas déjà dans le panier, l'ajouter avec une quantité de 1
    if (!$produit_trouve) {
        $nouveau_produit = array(
            'id' => $id_produit,
            'quantite' => 1
        );
        $_SESSION['panier'][] = $nouveau_produit;
    }
}

// Exemple d'utilisation : Ajouter un produit avec l'ID 123 au panier
$id_produit_a_ajouter = 123;
ajouterProduitAuPanier($id_produit_a_ajouter);

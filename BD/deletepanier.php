<?php
session_start(); // Démarre la session pour accéder aux variables de session

// Vérifie si l'ID du produit à supprimer est passé en tant que paramètre dans l'URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_produit_a_supprimer = $_GET['id']; // Récupère l'ID du produit à supprimer

    // Vérifie si le panier existe et est un tableau
    if (isset($_SESSION['panier']) && is_array($_SESSION['panier'])) {
        // Parcourt chaque élément du panier
        foreach ($_SESSION['panier'] as $key => $article) {
            // Vérifie si l'ID de l'article correspond à l'ID du produit à supprimer
            if ($article['idarticle'] == $id_produit_a_supprimer) {
                // Supprime le produit du panier en utilisant la clé
                unset($_SESSION['panier'][$key]);
                // Réindexe le tableau pour maintenir les clés cohérentes
                $_SESSION['panier'] = array_values($_SESSION['panier']);
                break; // Arrête la boucle après la suppression
            }
        }
    }

    // Redirige vers la page du panier avec un message de confirmation
    header("Location: panier.php?message=produit_supprime");
    
    exit(); // Termine le script pour s'assurer que la redirection fonctionne correctement
} else {
    // Redirige si l'ID n'est pas fourni ou est invalide
    header("Location: panier.php?message=id_invalide");
    exit();
}
?>
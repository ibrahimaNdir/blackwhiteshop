

<?php

session_start(); // Démarrez la session si elle n'est pas déjà démarrée


// Vérifiez si le panier existe dans la session, sinon créez-le
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = array();
} 
 

// Ajoutez l'article au panier
$article = array(
    'idarticle' =>  $_POST['article_designation'],
    'designation' => $_POST['article_designation'],
    'descriptions'=> $_POST['article_desc'],
    'prixunitaire' => $_POST['article_prix'],
);
$_SESSION['panier'][] = $article; 
$taille = count($_SESSION['panier']);


// Redirigez l'utilisateur vers la page où se trouve le tableau récapitulatif
header('Location: panier.php');
exit;
?>

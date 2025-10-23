<?php 
session_start();
$_SESSION = array();//Cette ligne vide le tableau des données de la session.elle supprime toutes les variables de session enregistrées.
session_destroy();

header('Location: index.php');

?>
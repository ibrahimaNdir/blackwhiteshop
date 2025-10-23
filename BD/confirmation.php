<?php 
session_start(); // Start the session to access session variables

    
    include_once 'ConnexionBD.php';



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        .container{
            margin: 50%; 
            border: 2ps solid black; 
            font-size: small; 
        }

    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="comtainer">
    <h1>Merci pour votre commande !</h1>
    <p>Votre commande a été traitée avec succès. Vous recevrez un email de confirmation sous peu.</p>

    </div>

    
</body>
</html>
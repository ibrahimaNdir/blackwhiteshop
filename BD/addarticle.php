<?php

session_start();

if (isset($_POST["valider"])) {

    include_once 'ConnexionBD.php';
 


    $nom = htmlspecialchars($_POST['designation']);
    $descriptions = htmlspecialchars($_POST['descriptions']);
    $prix = htmlspecialchars($_POST['prix']);
    $quantite = htmlspecialchars($_POST['quantite']);
    $idcat = htmlspecialchars($_POST['categorie']);
    $image = htmlspecialchars($_FILES["image"]["name"]);











    $insertimage = $db->prepare('INSERT INTO article(designation,descriptions,prixunitaire,quantite,idcategorie,images) VALUES (?,?,?,?,?,?)');
    $insertimage->execute(array($nom, $descriptions, $prix, $quantite, $idcat, $image));
}


?>






<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    input {
        width: 400px;
        height: 35px;
        background: #f9fafb;
        border: 1px solid black;
        color: black;
        padding-left: 10px;
        font-size: 15px;
        margin-top: 15px;
        font-family: sans-serif;
        letter-spacing: 1px;
        border-radius: 7px;
        display: block;
    }

    button {
        margin-top: 20px;
        width: 400px;
        height: 40px;
        background-color: black;
        cursor: pointer;
        border: none;
        color: white;
        margin-top: 30px;
        list-style: none;
        border-radius: 10px;
    }

    select {
        width: 400px;
        height: 35px;
        background: #f9fafb;
        border: 1px solid black;
        color: black;
        padding-left: 10px;
        font-size: 15px;
        margin-top: 15px;
        font-family: sans-serif;
        letter-spacing: 1px;
        border-radius: 7px;
        display: block;
    }
</style>

<body>
    <form action="" method="post" enctype="multipart/form-data">
        <label for="designation">Désignation:</label>
        <input type="text" name="designation" required><br>

        <label for="designation">Déscription:</label>
        <input type="text" name="descriptions" required><br>

        <label for="prix">Prix:</label>
        <input type="text" name="prix" required><br>

        <label for="quantite">Quantité:</label>
        <input type=number name="quantite" required><br>

        <label for="categorie">Categories:</label>
        <select name="categorie" required>
            <option value=""></option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
        </select><br>

        <input type="file" name="image" required>

        <button type="submit" name="valider">Envoie</button>
    </form>













</body>

</html>
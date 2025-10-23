<?php
session_start();



if (isset($_POST['envoie'])) {

    include_once 'ConnexionBD.php';

    if (!empty($_POST['prenomclient']) && !empty($_POST['nomclient']) && !empty($_POST['passwordclient']) && !empty($_POST['pseudoclient'])) {
        $prenom = htmlspecialchars($_POST['prenomclient']);
        $nom = htmlspecialchars($_POST['nomclient']);
        $users =  htmlspecialchars($_POST['pseudoclient']);
        $password = sha1($_POST['passwordclient']);

        $insertuser = $db->prepare('INSERT INTO client(prenomclient,nomclient,pseudoclient,passwordclient) VALUES (?,?,?,?)');
        $insertuser->execute(array($prenom, $nom, $users, $password));
        $recupuser = $db->prepare('SELECT * FROM client WHERE prenomclient = ? AND nomclient = ? AND pseudoclient = ? AND passwordclient = ?');
        $recupuser->execute(array($prenom, $nom, $users, $password));
        $_SESSION['message'] = "Inscriptions Reussie !";

        header("Location: connexion.php");

        if ($recupuser->rowCount() > 0) { //$recupuser->rowCount() Cela donne le nombre de lignes retournées par la requête
            $_SESSION['pseudoclient'] = $users; // On stocke le pseudo du user dans la variable session 
            $_SESSION['passwordclient'] = $password;
        }
    } else {
        $_SESSION['erreur'] = "Veuiller completer tous les champs";
    }
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="">
    <link rel="stylesheet" href="css/bootstrap.css">

</head>

<style>
    .inscrit {
        width: 500px;
        height: 400px;
        background-color: #f9fafb;
        top: 70px;
        left: 400px;
        position: relative;
        padding-left: 60px;
        border-radius: 10px;
        margin: 70px, 90px;
        padding-top: 30px;
        padding-bottom: 5px;


    }

    .inscrit h2 {
        width: 400px;
        font-family: sans-serif;
        text-align: center;
        color: black;
        font-size: 22px;
        background-color: white;
        border-radius: 5px;
        margin: 2px;
        padding: 8px;
    }

    .inscrit input {
        width: 400px;
        height: 35px;
        background: white;
        color: black;
        font-size: 15px;
        padding-left: 10px;
        margin-top: 30px;
        font-family: sans-serif;
        letter-spacing: 1px;
        border-radius: 7px;
    }

    .inscrit input:focus {
        outline: none;
    }

    ::placeholder {
        color: black;
        font-size: 16px;
    }

    .btn {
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

    .btn:hover {
        background-color: white;
        color: black;
    }
</style>


<body>
    <?php
     if (!empty($_SESSION['message'])) {
        echo '<div class="alert alert-danger" role="alert">
                                ' . $_SESSION['message'] . '
                            </div>';
        $_SESSION['message'] = "";
    }
    if (!empty($_SESSION['erreur'])) {
        echo '<div class="alert alert-danger" role="alert">
                                ' . $_SESSION['erreur'] . '
                            </div>';
        $_SESSION['erreur'] = "";
    }
    ?>

    <form method="POST" action="" aligne="center">

        <div class="inscrit">
            <h2>blackwhite.</h2>

            <input type="text" name="prenomclient" placeholder="Enter Your prenom"><br>
            <input type="text" name="nomclient" placeholder="Enter Your nom"><br>
            <input type="text" name="pseudoclient" placeholder="Enter Your pseudo"><br>
            <input type="password" name="passwordclient" placeholder="Enter Your password">

            <button class="btn" type="submit" name="envoie">Inscription</button>

        </div>






    </form>

</body>

</html>
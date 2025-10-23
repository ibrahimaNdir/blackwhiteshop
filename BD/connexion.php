<?php
session_start();

if (isset($_POST['envoie'])) {

    include_once 'ConnexionBD.php';

    if (!empty($_POST['pseudoclient']) && !empty($_POST['passwordclient'])) {
        $pseudo = htmlspecialchars($_POST['pseudoclient']);
        $password = sha1($_POST['passwordclient']);

        $recupuser = $db->prepare('SELECT * from client WHERE pseudoclient = ? AND passwordclient = ?');
        $recupuser->execute(array($pseudo, $password));

        if ($recupuser->rowCount() > 0) {
            echo "Connexion Reussi !";
            $_SESSION['pseudoclient'] = $pseudo;
            $_SESSION['passwordclient'] = $password;


            header("Location: ../index.php");
        } else {
            $_SESSION['erreur'] = "Pseudo ou Mot de passe incorrect";
        }
    } else {
        $_SESSION['erreurbis'] = "Veuiller Completer tous les champs";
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
    * {
        margin: 0px;
        padding: 0px;
        font-family: sans-serif;
        box-sizing: border-box;
        text-decoration: none;
        transition: all.2s linear;
        border: none;
    }

    html {
        font-size: 62, 5%;
        overflow-x: hidden;
        scroll-padding-top: 7em;
        scroll-behavior: smooth;

    }

    .pi {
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

    .pi input {
        width: 400px;
        height: 35px;
        background: #f9fafb;
        border: 1px solid black;
        color: black;
        padding-left: 10px;
        font-size: 15px; 
        margin-top: 40px;
        font-family: sans-serif;
        letter-spacing: 1px;
        border-radius: 7px;
    }

    .pi h2 {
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

    .pi input:focus {
        outline: none;
    }

    .press {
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

    .press:hover {
        background-color: white;
        color: black;
    }

    ::placeholder {
        color: black;
        font-size: 16px;
    }

    .pi p {
        margin-top: 20px;
        margin-left: 25px;
    }
</style>

<body>
    <?php
    if (!empty($_SESSION['erreur'])) {
        echo '<div class="alert alert-danger" role="alert">
                                ' . $_SESSION['erreur'] . '
                            </div>';
        $_SESSION['erreur'] = "";
    }
    ?>
    <?php
    if (!empty($_SESSION['erreurbis'])) {
        echo '<div class="alert alert-danger" role="alert">
                                ' . $_SESSION['erreurbis'] . '
                            </div>';
        $_SESSION['erreurbis'] = "";
    }
    ?>
    

    <form method="POST" action="" aligne="center">
        <div class="pi">
            <h2>blackwhite.</h2>

            <input type="text" name="pseudoclient" class="prenom" placeholder="Enter Your pseudo" ><br>
            <input type="password" name="passwordclient" class="mdp" placeholder="Enter Your password" ><br>


            <button class="press" type="submit" name="envoie">Connexion</button>
            <p class="link">Don't have an account ?<a href="inscription.php"> inscrire </a>ici</p>



        </div>



    </form>

</body>

</html>
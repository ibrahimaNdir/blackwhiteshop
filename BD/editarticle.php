<?php
// On démarre une session
session_start();

if ($_POST) {
    if (
        isset($_POST['id']) && !empty($_POST['id'])
        && isset($_POST['produit']) && !empty($_POST['produit'])
        && isset($_POST['prix']) && !empty($_POST['prix'])
        && isset($_POST['quantite']) && !empty($_POST['quantite'])
        && isset($_POST['descriptions']) && !empty($_POST['descriptions'])
    ) {
        // On inclut la connexion à la base
        require_once('ConnexionBD.php');

        // On nettoie les données envoyées
        $id = strip_tags($_POST['id']);
        $produit = strip_tags($_POST['produit']);
        $descriptions = strip_tags($_POST['descriptions']);
        $prix = strip_tags($_POST['prix']);
        $nombre = strip_tags($_POST['quantite']);

        $sql = 'UPDATE `article` SET `designation`=:produit,`descriptions`=:descriptions,`prixunitaire`=:prix,`quantite`=:nombre WHERE `idarticle`=:id;';

        $query = $db->prepare($sql);

        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->bindValue(':produit', $produit, PDO::PARAM_STR);
        $query->bindValue(':descriptions', $descriptions, PDO::PARAM_STR);
        $query->bindValue(':prix', $prix, PDO::PARAM_STR);
        $query->bindValue(':nombre', $nombre, PDO::PARAM_INT);

        $query->execute();

        $_SESSION['message'] = "Produit modifié";


        header('Location: article.php');
    } else {
        $_SESSION['erreur'] = "Le formulaire est incomplet";
    }
}

// Est-ce que l'id existe et n'est pas vide dans l'URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    require_once('ConnexionBD.php');

    // On nettoie l'id envoyé
    $id = strip_tags($_GET['id']);

    $sql = 'SELECT * FROM `article` WHERE `idarticle` = :id;';

    // On prépare la requête

    $query = $db->prepare($sql);
    // On "accroche" les paramètre (id)
    $query->bindValue(':id', $id, PDO::PARAM_INT);

    // On exécute la requête
    $query->execute();

    // On récupère le produit
    $produit = $query->fetch();

    // On vérifie si le produit existe
    if (!$produit) {
        $_SESSION['erreur'] = "Cet id n'existe pas";
        header('Location: article.php');
    }
} else {
    $_SESSION['erreur'] = "URL invalide";
    header('Location: article.php');
}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un produit</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
</head>

<body>
    <main class="container">
        <div class="row">
            <section class="col-12">
                <?php
                if (!empty($_SESSION['erreur'])) {
                    echo '<div class="alert alert-danger" role="alert">
                                ' . $_SESSION['erreur'] . '
                            </div>';
                    $_SESSION['erreur'] = "";
                }
                ?>
                <h1>Modifier un produit</h1>
                <form method="post">

                    <div class="form-group">
                        <label for="produit">Produit</label>
                        <input type="text" id="produit" name="produit" class="form-control" value="<?= $produit['designation'] ?>">
                    </div>

                    <div class="form-group">
                        <label for="nombre">Description</label>
                        <input type="text" id="descriptions" name="descriptions" class="form-control" value="<?= $produit['descriptions'] ?>">
                    </div>


                    <div class="form-group">
                        <label for="prix">Prix</label>
                        <input type="text" id="prix" name="prix" class="form-control" value="<?= $produit['prixunitaire'] ?>">

                    </div>

                    <div class="form-group">
                        <label for="produit">Quantite</label>
                        <input type="number" id="produit" name="quantite" class="form-control" value="<?= $produit['quantite'] ?>">
                    </div>
                    <input type="hidden" value="<?= $produit['idarticle'] ?>" name="id">
                    <button class="btn btn-primary">Envoyer</button>
                </form>
            </section>
        </div>
    </main>
</body>

</html>
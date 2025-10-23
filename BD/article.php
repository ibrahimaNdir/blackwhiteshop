<?php
// On démarre une session
session_start();

// On inclut la connexion à la base
require_once('ConnexionBD.php');

$sql = 'SELECT * FROM `article`';

// On prépare la requête
$query = $db->prepare($sql);

// On exécute la requête
$query->execute();

// On stocke le résultat dans un tableau associatif
$result = $query->fetchAll(PDO::FETCH_ASSOC);


?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des produits</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integr ity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="css/bootstrap.css">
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
                <?php
                if (!empty($_SESSION['message'])) {
                    echo '<div class="alert alert-success" role="alert">
                                ' . $_SESSION['message'] . '
                            </div>';
                    $_SESSION['message'] = "";
                }
                ?>
                <h1>Liste des produits</h1>
                <table class="table">
                    <thead>
                        <th>ID</th>
                        <th>Produit</th>
                        <th>Descriptions</th>
                        <th>Prix</th>
                        <th>Nombre</th>
                        <th>ID Categories</th>
                        <th>Actions</th>
                    </thead>
                    <tbody>
                        <?php
                        // On boucle sur la variable result
                        foreach ($result as $produit) {
                        ?>
                            <tr>
                                <td><?= $produit['idarticle'] ?></td>
                                <td><?= $produit['designation'] ?></td>
                                <td><?= $produit['descriptions'] ?></td>
                                <td><?= $produit['prixunitaire'] ?></td>
                                <td><?= $produit['quantite'] ?></td>
                                <td><?= $produit['idcategorie'] ?></td>
                                <td><a href="detailarticle.php?id=<?= $produit['idarticle'] ?>">Voir</a> <a href="editarticle.php?id=<?= $produit['idarticle'] ?>">Modifier</a><a href="deletearticle.php?id=<?= $produit['idarticle'] ?>"><ion-icon name="trash-outline"></ion-icon></a></td>
                               
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
                <a href="addarticle.php" class="btn btn-dark">Ajouter un produit</a>
                <a href="membre.php" class="btn btn-dark">Clients</a>
            
            </section>
        </div>
    </main>
    <script src="https://unpkg.com/ionicons@5.4.0/dist/ionicons.js"></script>
</body>

</html>
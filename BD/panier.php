<?php

session_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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

    body {
        position: relative;
    }

    header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 20;
        align-items: center;
        background-color: black;
        height: 80px;
        display: flex;
        justify-content: space-between;
        padding: 10px 8%;
        box-shadow: 0 0 10px 0 rgba(0, 0, 0, 0.2);
    }

    header .logo {
        color: white;
        width: 50px;
        font-size: 30px;
        font-weight: 700;
        margin-left: -80px;
    }



    .menu {
        display: flex;
    }

    .menu li {
        display: flex;
        margin: 0 15px;
    }

    .menu li a {
        font-size: 15px;
        color: white;
        font-weight: bolder;
        padding: 10px;
        align-items: flex-end;

    }

    .menu li a:hover {
        color: #DCDCDC;
    }

    header button {
        background-color: white;
        cursor: pointer;
        color: black;
        padding: 10px 25px;
        border-radius: 5px;
    }

    header button:hover {
        background-color: #DCDCDC;
    }

    main {
        margin-top: 20px;
        height: calc(100vh - 50px);
        align-items: center;
        padding: 0 8%;
        justify-content: space-between;
        display: flex;
        position: static;

    }

    .emo a {
        padding: 6px;
        font-size: 25px;
        color: white;

    }

    .notification-badge {
        position: absolute;
        background-color: white;
        color: black;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        font-size: 12px;
        line-height: 20px;
        text-align: center;
    }
</style>

<body>
    <header>

        <div class="logo">
            <p>blackwhite.</p>
        </div>
        <ul class="menu">

            <li><a href="../index.php #home">ACCEUIL</a></li>
            <li><a href="../index.php #homme">HOMME</a></li>
            <li><a href="../index.php #femme">FEMME</a></li>
            <li><a href="../index.php #kids">ENFANT</a></li>
        </ul>

        <div class="emo">
            <?php if (isset($_SESSION['pseudoclient'])) :  ?>
                <a href="destroy.php">Deconnexion</ion-icon></a>
            <?php else :  ?>

                <a href="connexion.php">Connexion</ion-icon></a>
            <?php endif; ?>



            <?php if (isset($_SESSION['panier'])) :  ?>
                <a href="panier.php"><ion-icon name="cart-outline"></ion-icon></a>
                <span class="notification-badge"><?php echo count($_SESSION['panier']) ?></span>
            <?php else :  ?>
                <a href="panier.php"><ion-icon name="cart-outline"></ion-icon>
                    <span class="notification-badge">0</span>
                <?php endif; ?>
        </div>






    </header>
    <main class="container">
        <div class="row">
            <section class="col-12">

                <h1 class="text-dark">Votre Panier <ion-icon name="cart"></ion-icon></h1>
                <table class="table">
                    <thead class=" text-dark">
                        <th>#</th>
                        <th>ID</th>
                        <th>Produit</th>
                        <th>Descriptions</th>
                        <th>Prix</th>
                        <th>action</th>
                        <!-- Ajoutez d'autres colonnes au besoin -->
                    </thead>
                    <tbody id="listarticle" class="text-dark">
                        <?php
                        $total = 0;
                        $qte = 0;
                        if (isset($_SESSION['panier']) && is_array($_SESSION['panier'])) {
                            foreach ($_SESSION['panier'] as $index => $article) {
                        ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><?php echo htmlspecialchars($article['article_id']) ; ?></td> <!-- Affichage de l'ID du produit -->
                                    <td><?php echo htmlspecialchars($article['designation']); ?></td>
                                    <td><?php echo htmlspecialchars($article['descriptions']); ?></td>
                                    <td><?php echo htmlspecialchars($article['prixunitaire']); ?></td>
                                    <td class="text-dark">
                                        <a href="deletepanier.php?idarticle=<?php echo urlencode($article['idarticle']); ?>">Supprimer</a>
                                        
                                    </td>

                                </tr>




                        <?php

                                $total += (int)$article['prixunitaire'];
                            }
                        } else {
                            echo '<span style="color: black;">Votre panier est vide</span>';
                        }


                        ?>




                    </tbody>
                    <tfoot class="text-dark">
                        <tr>
                            <th>Total</th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th id="total"><?php echo $total . "$"; ?></th>

                            <!-- Ajoutez d'autres colonnes au besoin -->
                        </tr>
                    </tfoot>
                </table>
                <a href="../index.php" class="btn btn-dark">Continuer vos achats</a> <a href="valide.php" class="btn btn-dark">Valider Panier</a>
            </section>
        </div>
    </main>

    <script src="https://unpkg.com/ionicons@5.4.0/dist/ionicons.js"></script>
</body>

</html>
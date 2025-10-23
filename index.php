<?php
// On démarre une session



session_start();

// On inclut la connexion à la base
require_once('BD/ConnexionBD.php');

$sql = 'SELECT idarticle,designation,descriptions,prixunitaire,images FROM `article` where idcategorie = 1';
// On prépare la requête
$query = $db->prepare($sql);

// On exécute la requête
$query->execute();
// On stocke le résultat dans un tableau associatif
$result = $query->fetchAll(PDO::FETCH_ASSOC);

$first = 'SELECT idarticle,designation,descriptions,prixunitaire,images FROM `article` where idcategorie = 2 ';
// On prépare la requête
$query = $db->prepare($first);

// On exécute la requête
$query->execute();
// On stocke le résultat dans un tableau associatif
$resultat = $query->fetchAll(PDO::FETCH_ASSOC);



$two = 'SELECT idarticle,designation,descriptions,prixunitaire,images FROM `article` where idcategorie = 3 ';
// On prépare la requête
$query = $db->prepare($two);

// On exécute la requête
$query->execute();
// On stocke le résultat dans un tableau associatif
$resultats = $query->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php
    // Inclusion du lien vers le fichier CSS
    echo '<link rel="stylesheet" type="text/css" href="assets/">';
    ?>
    <script src="https://kit.fontawesome.com/1462be1371.js" crossorigin="anonymous"></script>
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

        #home {
            margin-top: 50px;
            height: calc(100vh - 50px);
            align-items: center;
            padding: 0 8%;
            justify-content: space-between;
            display: flex;
            position: relative;

        }

        .right img {
            width: 100%;

        }

        .right image {
            background: url('assets/img/nike red.jpg');
            background-color: #fff;
        }


        /*Scrollbar CSS*/
        ::-webkit-scrollbar {
            height: 1px;
            width: 8px;
            background-color: transparent;
        }

        ::-webkit-scrollbar-thumb {
            border-radius: 5px;
            background-color: rgb(218, 212, 212);
        }

        #home .left {
            width: 40%;

        }

        #home .left h1 {
            font-size: 35px;
            margin-bottom: 10px;
        }

        #home .left h1 span {
            color: black;
        }

        #home .left p {
            margin-bottom: 30px;
            font-size: 13px;
            color: #999;
        }

        #home .left a {
            background-color: black;
            padding: 10px 14px;
            font-size: 14px;
            color: white;
            transition: 0.5s;
        }

        #home .left a:hover {
            background-color: #DCDCDC;
            color: black;
        }

        #home .right {
            width: 50%;
            display: inline;
            align-items: center;
            justify-content: center;

        }

        .section_title {
            font-size: 25px;
            text-transform: uppercase;
            position: relative;
            text-align: center;
            margin: 10%;
        }

        .section_title:before {
            position: absolute;
            left: 45%;
            bottom: 0;
            content: "";
            background-color: black;
            width: 20%;
            height: 5px;
            border-radius: 6px;
        }

        .section_title:after {
            position: absolute;
            top: -2px;
            left: 38%;
            content: "";
            margin-left: 10px;
            background-color: black;
            width: 20%;
            height: 5px;
            border-radius: 6px;
        }

        #produits video {
            position: relative;
            min-width: 100%;
            min-height: 90%;
        }

        .images {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }

        .profile {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            overflow: hidden;
            width: 280px;
            height: 300px;
            overflow: hidden;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.6);
            cursor: pointer;
            transition: 0.5s;
            margin-bottom: 10px;
            flex-wrap: wrap;
            margin-left: 10px;
        }

        .profile .profile-image {
            position: absolute;
            top: 0px;
            left: 0px;
            width: 100%;
            height: 100%;
            z-index: 6;
            background-color: var(--background);
            transition: .5s;
        }

        .profile-image img {
            height: 100%;
            width: 100%;
            object-fit: cover;
        }

        .profile:hover img {
            opacity: 0.9;
            transition: .5s;
        }

        .profile:hover .profile-image {
            transform: translateY(-104px);
            transition: all .9s;
        }

        .profile:hover .profile-bio {
            opacity: 0.9;
        }

        .profile-name {
            position: absolute;
            bottom: 0;
            left: 0;
            z-index: 4;
            width: 100%;
            height: 125px;
            padding: 12px 14px;
            z-index: 1;
            color: #333;
            background-color: white;
            text-align: left;
        }

        .profile:hover .profile-name {
            background-color: white;

        }

        .profile-name h2 {
            margin-bottom: 5px;
            margin-top: 9px;
        }

        .profile-bio .price {
            color: black;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 6px;

        }

        .profile-name a {
            background-color: black;
            border-radius: 5px;
            color: white;
            padding: 6px;
            font-size: 16px;
            margin-bottom: 10px;
        }

       

      



        .images button {
            background-color: black;
            color: white;
            border-radius: 3px;
            cursor: pointer;
            padding: 5px;


        }

        .emo a {
            padding: 6px;
            font-size: 18px;
            font-weight: bolder;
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

        .right {
            max-width: 500px;
            position: relative;
            margin-right: 3px;
            margin-top: 10px;
        }

        .slide {
            display: none;
        }

        .fade {
            animation-name: fade;
            animation-duration: 1.5s;
        }

        @keyframes fade {
            from {
                opacity: 0.4;
            }

            to {
                opacity: 1;
            }
        }
    </style>





</head>

<body>
    <header>

        <div class="logo">
            <p>blackwhite.</p>
        </div>
        <ul class="menu">

            <li><a href="#home">ACCEUIL</a></li>
            <li><a href="#homme">HOMME</a></li>
            <li><a href="#femme">FEMME</a></li>
            <li><a href="#kids">ENFANT</a></li>
        </ul>
        <div class="emo">
            <?php if (isset($_SESSION['pseudoclient'])) :  ?>
                <a href="./BD/destroy.php">Deconnexion</ion-icon></a>
            <?php else :  ?>

                <a href="./BD/connexion.php">Connexion</ion-icon></a>
            <?php endif; ?>


            <?php if (isset($_SESSION['panier'])) :  ?>
                <a href="BD/panier.php"><ion-icon name="cart-outline"></ion-icon></a>
                <span class="notification-badge"><?php echo count($_SESSION['panier']) ?></span>
            <?php else :  ?>
                <a href="BD/panier.php"><ion-icon name="cart-outline"></ion-icon></a>
                <span class="notification-badge">0</span>
            <?php endif; ?>
        </div>

    </header>
    <section id="home">


        <div class="left">
            <h1> Achetez <span> Vos Vêtements</span> moins chers chez nous</h1>
            <p>Bienvenue dans votre Boutique en Ligne </p>
            <a href="#produits">BUY NOW</a>
        </div>
        <div class="right">
            <div class="slide fade">
                <img src="assets/img/all_star-removebg-preview.png" alt="Slide 1">
            </div>
            <div class="slide fade">
                <img src="assets/img/rmv (2).png" alt="Slide 2">
            </div>
            <div class="slide fade">
                <img src="assets/img/rmv (1).png" alt="Slide 3">
            </div>
            <div class="slide fade">
                <img src="assets/img/shoesH3-removebg-preview.png" alt="Slide 3">
            </div>
            <div class="slide fade">
                <img src="assets/img/shoesH2-removebg-preview.png" alt="Slide 3">
            </div>
            <div class="slide fade">
                <img src="assets/img/jd_product_list-removebg-preview (1).png" alt="Slide 3">
            </div>
            <div class="slide fade">
                <img src="assets/img/c5827674aca4f15b49281493bbe300330337f450-1100x772-removebg-preview.png" alt="Slide 3">
            </div>

        </div>
    </section>
    <!-- section produist-->
    <section id="produits">
        <h1 class="section_title">NOS ARTICLES</h1>

        <section id="homme">
            <h1 class="section_title">HOMMES</h1>
            <video loop muted autoplay>
                <source src="assets/img/video man.mov" type="video/mp4">
            </video>
            <div class="images">

                <?php
                foreach ($result as $article) {
                ?>

                    <div class="profile">
                        <div class="profile-image">
                            <img src="assets/img/<?php echo $article['images']  ?>" alt="Profile">
                        </div>

                        <div class="profile-name">
                            <h2><?php echo $article['designation'] ?></h2>
                            <div class="profile-bio">
                                <?php echo $article['descriptions'] ?><br>


                                <div class="price">
                                    <?php echo $article['prixunitaire'] ?>
                                </div>
                                <?php if (isset($_SESSION['pseudoclient'])) :  ?>
                                    <form action="BD/export.php" method="post" class="form">
                                        <input type="hidden" class="nom" value="<?php echo $article['designation'] ?>" name="article_designation">
                                        <input type="hidden" class="desc" value="<?php echo $article['descriptions'] ?>" name="article_desc">
                                        <input type="hidden" class="prix" value="<?php echo $article['prixunitaire'] ?>" name="article_prix">
                                        <input type="hidden" class="id" value="<?php echo $article['idarticle'] ?>" name="article_id">

                                        <button type="submit"><ion-icon name="bag-handle-outline"></ion-icon></button>

                                    </form>
                                <?php else : ?>
                                    <button id="btns-<?php echo $article['idarticle']; ?>"><ion-icon name="bag-handle-outline"></ion-icon></button>


                                <?php endif; ?>

                            </div>
                        </div>
                    </div>

                <?php
                }
                ?>
            </div>
        </section>
        <!-- section femme-->
        <section id="femme">
            <h1 class="section_title">FEMMES</h1>
            <video loop muted autoplay>
                <source src="assets/img/video women.mp4" type="video/mp4">
            </video>

            <div class="images">
                <?php
                foreach ($resultat as $article) {
                ?>
                    <div class="profile">
                        <div class="profile-image">
                            <img src="assets/img/<?php echo $article['images']  ?>" alt="Profile">
                        </div>

                        <div class="profile-name">
                            <h2><?php echo $article['designation'] ?></h2>
                            <div class="profile-bio">
                                <?php echo $article['descriptions'] ?><br>

                                <div class="price">
                                    <?php echo $article['prixunitaire'] ?>
                                </div>
                                <?php if (isset($_SESSION['pseudoclient'])) :  ?>

                                    <form action="BD/export.php" method="post" class="form">
                                        <input type="hidden" class="nom" value="<?php echo $article['designation'] ?>" name="article_designation">
                                        <input type="hidden" class="prix" value="<?php echo $article['descriptions'] ?>" name="article_desc">
                                        <input type="hidden" class="prix" value="<?php echo $article['prixunitaire'] ?>" name="article_prix">
                                        <input type="hidden" class="id" value="<?php echo $article['idarticle'] ?>" name="article_id">

                                        <button type="submit"><ion-icon name="bag-handle-outline"></ion-icon></button>
                                    </form>

                                <?php else : ?>
                                    <button id="btns-<?php echo $article['idarticle']; ?>"><ion-icon name="bag-handle-outline"></ion-icon></button>

                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                <?php
                }
                ?>
            </div>
        </section>
        <!-- section enfant-->
        <section id="kids">
            <h1 class="section_title">ENFANTS</h1>
            <video loop muted autoplay>
                <source src="assets/img/video kids.mp4" type="video/mp4">
            </video>

            <div class="images">
                <?php
                foreach ($resultats as $article) {
                ?>


                    <div class="profile">
                        <div class="profile-image">
                            <img src="assets/img/<?php echo $article['images']  ?>" alt="Profile">
                        </div>

                        <div class="profile-name">
                            <h2><?php echo $article['designation'] ?></h2>
                            <div class="profile-bio">
                                <?php echo $article['descriptions'] ?><br>

                                <div class="price">
                                    <?php echo $article['prixunitaire'] ?>
                                </div>
                                <?php if (isset($_SESSION['pseudoclient'])) :  ?>
                                    <form action="BD/export.php" method="post" class="form">
                                        <input type="hidden" class="nom" value="<?php echo $article['designation'] ?>" name="article_designation">
                                        <input type="hidden" class="prix" value="<?php echo $article['descriptions'] ?>" name="article_desc">
                                        <input type="hidden" class="desc" value="<?php echo $article['prixunitaire'] ?>" name="article_prix">
                                        <input type="hidden" class="id" value="<?php echo $article['idarticle'] ?>" name="article_id">
                                        <button type="submit" onclick="addpanier"><ion-icon name="bag-handle-outline"></ion-icon></button>
                                    </form>
                                <?php else : ?>
                                    <button id="btns-<?php echo $article['idarticle']; ?>"><ion-icon name="bag-handle-outline"></ion-icon></button>


                                <?php endif; ?>



                            </div>
                        </div>
                    </div>

                <?php
                }
                ?>

            </div>

        </section>
    </section>
    <footer class="bg-white min-h-72">
  <div class="max-w-[1200px] mx-auto p-4">
    <div class="flex flex-wrap gap-x-9 gap-y-4 mb-4">
      <div class="">
        <h2 class="font-bold text-2xl">Get The latest news</h2>
        <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Magni, eius.</p>
      </div>
      <div class="flex flex-1 items-center justify-between gap-3">
        <input id="email" name="email" type="email" placeholder="m.fall@yahoo.fr"
          class="flex-1 rounded-md border-2 p-1.5 text-neutral-900 placeholder:text-neutral-400 focus:outline-none focus:ring-2 focus:ring-neutral-900" />
        <button
          class="rounded-md border-2 border-neutral-900 bg-transparent px-4 py-2 text-sm font-medium text-neutral-900 focus:ring focus:ring-neutral-900 mt-0">Subscribe</button>
      </div>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-9">
      <div>
        <h6 class="font-bold mb-3">About us</h6>
        <p class="font-light">Galsedn Dev</p>
        <p class="font-light">We are a community</p>
        <p class="font-light">Who creates</p>
        <p class="font-light">Cool things</p>
      </div>
      <div>
        <h6 class="font-bold mb-3">Support us</h6>
        <p class="font-light">You can support us</p>
        <p class="font-light">By contribuiting</p>
        <p class="font-light">To our projects</p>
      </div>
      <div>
        <h6 class="font-bold mb-3">About us</h6>
        <p class="font-light">Galsedn Dev</p>
        <p class="font-light">We are a community</p>
        <p class="font-light">Who creates</p>
        <p class="font-light">Cool things</p>
      </div>
      <div>
        <h6 class="font-bold mb-3">Legal</h6>
        <p class="font-light">Accessibility</p>
        <p class="font-light">Returns Policy</p>
        <p class="font-light">Hiring</p>
      </div>
    </div>
    <div class="border-t-2 mt-4 pt-3 flex justify-between flex-wrap gap-4">
      <span>Copyright &#169; Galsen.UI - 2024</span>
      <div class="flex gap-4">
        <img src="./public/svgs/facebook.svg" alt="Facebook">
        <img src="public/svgs/instagram.svg" alt="Facebook">
        <img src="public/svgs/twitter.svg" alt="Facebook">
      </div>
    </div>
  </div>
</footer>
    <script src="https://unpkg.com/ionicons@5.4.0/dist/ionicons.js">

// Ajouter des écouteurs d'événements à chaque bouton avec un identifiant unique
    document.querySelectorAll('[id^="btns-"]').forEach(btn => {
        btn.addEventListener("click", function() {
            alert("Pour faire les Achats Il faut Vous Connecter ou S'inscrire");
            console.log("Pour faire les Achats");
        });
    });

    </script>
    
    <script src="pages/script.js"></script>
    
    <!-- <input type="hidden" value="<?php $article['idarticle_id'] ?>" name="article_id">-->
</body>
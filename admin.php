<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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



    .images {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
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

    footer {
        background-color: #333;
        padding: 100px;
        font-size: 17px;
        color: white;

    }

    footer a {
        color: white;
    }

    footer p {
        margin-bottom: 5px;
        font-weight: 100;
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
        color: white;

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
    #car{
        align-items: center;
    }

    button {


        width: 400px;
        height: 40px;
        background-color: white;
        cursor: pointer;
        border: 2px solid black;
        color: black;
        margin-top: 30px;
        margin-bottom: 20px;
       
        list-style: none;
        border-radius: 10px;

    }
    footer {
            background-color: #333;
            padding: 100px;
            font-size: 17px;
            color: white;

        }

        footer a {
            color: white;
        }

        footer p {
            margin-bottom: 5px;
            font-weight: 100;
        }
</style>

<body>
    <header>

        <div class="logo">
            <p>blackwhite.</p>
        </div>

        <div class="emo">
            <?php if (isset($_SESSION['pseudoclient'])) :  ?>
                <a href="./BD/destroy.php">DECONNEXION</a>
            <?php else :  ?>

                <a href="./BD/connexion.php">CONNEXION</a>
            <?php endif; ?>



        </div>

    </header>
    <section id="home">


        <div class="left">
            <h1> <span> Bienvenu</span> Dans le Menu Admin</h1>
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
        <h1 class="section_title">NOS MENU</h1>
        <ul>

            <li class="car">
                <a href="BD/membre.php">
                    <button type="button" class="bouton">LES UTILISATEURS</button>
                </a>
                <a href="BD/article.php">
                    <button type="button" class="bouton">LES ARTICLES </button>
                </a>
                <a href="BD/addarticle.php">
                    <button type="button" class="bouton">AJOUTER ARTICLES</button>
                </a>
                <a href="BD/commande.php">
                    <button type="button" class="bouton">LES COMMANDES </button>
                </a>
               
            </li>

        </ul>


        <section id="homme">





        </section>
        <footer>
            <div class="fin">
                <p class>blackwhite.</p>
                <p>RETROUVEZ-NOUS SUR</p>
                <a href="https://twitter.com/home"><ion-icon name="logo-twitter"></ion-icon></a>
                <a href="https://www.instagram.com/"><ion-icon name="logo-instagram"></ion-icon></a>
                <a href="https://www.facebook.com/"><ion-icon name="logo-facebook"></ion-icon></a>


            </div>


        </footer>
        <script src="https://unpkg.com/ionicons@5.4.0/dist/ionicons.js"></script>
        <script src="BD/index.js"></script>
        <script src="pages/script.js"></script>
        <script src="panier.js"></script>
        <!-- <input type="hidden" value="<?php $article['idarticle_id'] ?>" name="article_id">-->

</body>

</html>
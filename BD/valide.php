<?php
session_start(); // Start the session to access session variables
if (isset($_POST["valider"])) {
    
    include_once 'ConnexionBD.php';




    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $adresse = htmlspecialchars($_POST['adresse']);
    $montants = htmlspecialchars($_POST['montant']);
    $date = htmlspecialchars($_POST['dates']);
    $mode = htmlspecialchars($_POST['paiement']);
   











    $insertimage = $db->prepare('INSERT INTO commandes(nom_client,email_client,adresse_livraison,total,date_commande,modepaiment) VALUES (?,?,?,?,?,?)');
    $insertimage->execute(array($nom, $email, $adresse,$montants, $date, $mode));
    
    header("Location: confirmation.php");
}

$total = 0; // Initialize total variable

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/bootstrap.css">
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
            font-size: 62.5%;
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
            margin-top: 100px;
            align-items: center;
            padding: 0 8%;
            justify-content: space-between;
            display: flex;
            position: relative;
            flex-direction: column;
        }

        .emo a {
            padding: 6px;
            font-size: 15px;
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

        form {
            width: 600px;
            height: 450px;
            background-color: transparent;
            top: 70px;
            left: -90px;
            position: relative;
            padding-left: 60px;
            border-radius: 10px;
            margin: 70px, 90px;
            padding-top: 30px;
            padding-bottom: 5px;
        }

        form input {
            width: 400px;
            height: 35px;
            background: transparent;
            color: black;
            font-size: 15px;
            padding-left: 10px;
            font-family: sans-serif;
            letter-spacing: 1px;
            border-radius: 7px;
        }

        form input:focus {
            outline: none;
        }

        .container {
            width: 270px;
            height: 300px;
            top: 80px;
            left: 870px;
            padding: 25px;
            position: absolute;

        }

        ::placeholder {
            color: black;
            font-size: 16px;
        }

        input[placeholder]:focus {
            outline: none;
        }

        .submit {
            cursor: pointer;
            color: black;
            background-color: white;

        }

        .submit:hover {
            background-color: black;
            color: white;
        }

        .money {
            width: 270px;
            height: 300px;
            top: 400px;
            left: 870px;
            padding: 25px;
            position: absolute;

        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
        } 

        th {
            background-color: #f2f2f2;
            text-align: left;
        }

        .form-section {
            margin-bottom: 20px;
        }
        .validation{ 
            margin-left: 60px;



        }
        button{
            background-color: black; 
            color: white; 
            width: 100px;
            height: 50px;
            margin-bottom: 10px;
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <header>

        <div class="logo">
            <p>blackwhite.</p>
        </div>
        <ul class="menu">

            <li><a href="../index.php#home">ACCUEIL</a></li>
            <li><a href="../index.php#homme">HOMME</a></li>
            <li><a href="../index.php#femme">FEMME</a></li>
            <li><a href="../index.php#kids">ENFANT</a></li>
        </ul>

        <div class="emo">
            <?php if (isset($_SESSION['pseudoclient'])) : ?>
                <a href="destroy.php">Deconnexion</ion-icon></a>
            <?php else : ?>

                <a href="connexion.php">Connexion</ion-icon></a>
            <?php endif; ?>



            <?php if (isset($_SESSION['panier'])) : ?>
                <a href="panier.php"><ion-icon name="cart-outline"></ion-icon></a>
                <span class="notification-badge"><?php echo count($_SESSION['panier']) ?></span>
            <?php else : ?>
                <a href="panier.php"><ion-icon name="cart-outline"></ion-icon></a>
                <span class="notification-badge">0</span>
            <?php endif; ?>
        </div>
    </header>
    <main>
        
    </main>
    <script type="module" src="https://unpkg.com/ionicons@6.0.3/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@6.0.3/dist/ionicons/ionicons.js"></script>
</body>

</html> 
<div class="validation">
<h1  class="text-dark">Validation de votre Commande</h1>

<!-- Formulaire pour les informations utilisateur -->
<div class="form-section">
    <h2>Vos Informations</h2>
    <form action="" method="post"  class="text-dark" enctype="multipart/form-data">
        <label for="nom">Nom :</label><br>
        <input type="text" id="nom" name="nom" required><br><br>

        <label for="prenom">Email :</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="adresse">Adresse :</label><br>
        <textarea id="adresse" name="adresse" required></textarea><br><br> 

        <label for="date">Date:</label><br>
        <input type="date" id="date" name="dates" required><br><br>
       

        <!-- Tableau des produits commandés -->
        <h2>Votre Commande </h2>
        <table>
            <thead  class="text-dark">
                <tr>
                     <th>ID</th>
                    <th>Produit</th>
                    <th>Description</th>
                    <th>Prix Unitaire</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $totalGeneral = 0;
               
                if (isset($_SESSION['panier']) && is_array($_SESSION['panier'])) {
                foreach ($_SESSION['panier'] as $article) {
                    $total = $article['prixunitaire'];
                    $totalGeneral += (int)$total;
                    echo "<tr>
                            <td>{$article['idarticle']}</td>
                            <td>{$article['designation']}</td> 
                            <td>{$article['descriptions']}</td> 
                            <td>{$article['prixunitaire']} </td>
                            <td>{$total} </td>
                            
                        </tr>";
                        echo htmlspecialchars($totalGeneral); 
                }
            } else {
                echo '<span style="color: black;">Votre panier est vide</span>';
               
            }?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3"><strong>Total Général</strong></td>
                    <td><strong><?php echo number_format($totalGeneral); ?>$</strong></td>
                </tr>
            </tfoot>
        </table>
         <!-- Ajouter un champ caché pour le montant total -->
         <input type="hidden" name="montant" value="<?php echo htmlspecialchars($totalGeneral); ?>">

        <!-- Liste des méthodes de paiement -->
        <h2>Méthodes de Paiement</h2>
        <table>
            <thead class="text-dark">
                <tr>
                    <th>Méthode</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody  class="text-dark">
                
                <tr>
                    
                    <td><input type="radio" id="virement" name="paiement" value="Paiement avec Wave" required> Wave</td>
                    <td> <img src="assets/img/wave.png" alt="visa" width="50px" height="50px"></td>
                </tr>
                <tr>
                    
                    <td><input type="radio" id="virement" name="paiement" value="Paiement avec Orange Money" required> Orange Money</td>
                    <td> <img src="assets/img/om.png" alt="visa" width="50px" height="50px"></td>
                </tr>
            </tbody>
        </table>

        <button type="submit" name="valider">Valider Votre Commande </button>
    </form>
</div>

</div>

   

        
        
        
       






    </main>
    <script src="https://unpkg.com/ionicons@5.4.0/dist/ionicons.js"></script>
</body>

</html>
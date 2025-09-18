<?php
    session_start();

    if (!isset($_SESSION['identifiant'])){
        $_SESSION['identifiant']='';  
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PACT - Offres</title>
    <link rel="stylesheet" href="styleBase.css">
</head>
<body>
    
    <!-- Header -->
    <header>
        <a href="accueil.php">
            <img src="./images/logo.png" alt="PACT Logo">
        </a>
        <div class="recherche_boite">
            <input type="text" placeholder="Rechercher une offre">
            <button class="recherche_btn">
                <img src="./images/loupe.png" alt="Search">
            </button>
        </div>
        
        <!-- Menu Dropdown -->
        <?php
        if ($_SESSION['identifiant']!=''){
        ?>
            <div class="dropdown">
                    <button class="bloc-top">
                        <img src="./images/compte.png" alt="User Icon">
                        <span>Mon compte</span>
                    </button>
                    <div class="bloc-links">
                        <ul>
                            <li>
                                <a href="#">Mes infos</a>
                            </li>
                            <li>
                                <a href="deconnexion.php">Se déconnecter</a>
                            </li>
                        </ul>
                    </div>
            </div>
        <?php
        } else{
        ?>
            <div id="login_btn">
                <a href="page_connexion.php">
                    <p><img src="./images/compte.png" alt="User Icon">Se connecter</p>
                </a>
            </div>
        <?php
        }
        ?>
    </header>

    <!--Footer-->
    <footer>
        <div class="footer_container">
            <div class="footer_logo">
                <img src="./images/logo.png" alt="PACT Logo" class="footer-logo">
            </div>
            
            <div class="contact_info">
                <h3>Nous contacter</h3>
                <p>Rue Edouard Branly, 22300<br>Lannion</p>
                <p>02 96 48 36 57</p>
                <a href="mailto:tripenarvor@outlook.fr">tripenarvor@outlook.fr</a>
            </div>

            <div class="footer_right">
                <h3>Informations légales</h3>
                <ul>
                    <li><a href="#">Mentions légales</a></li>
                    <li><a href="#">Conditions générales de ventes</a></li>
                    <li><a href="#">Données personnelles</a></li>
                    <li><a href="#">Gestions des cookies</a></li>
                </ul>
            </div>
        </div>
    </footer>
    <script src="menu.js"></script>
</body>
</html>
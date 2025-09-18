<?php

session_start();

//require_once('db_connection.php');


// -- Constantes
define('COULEUR_SECONDAIRE', '#049B7F');

// 
if (isset($_SESSION['titre']) ) {
    $titre = $_SESSION['titre'];
  
} else {
    echo "Variable non définie";
}



if (!isset($_SESSION['verifdata'])){ // On vérifie si la variable a déjà été initialisée
    $_SESSION['verifdata'] = false; // Verifie si la vérification des données a déjà été faite
}



?>

<!-- HTML -->

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Création d'une offre</title>
    <link rel="stylesheet" href="Creation_offre_style.css">
    <link rel="icon" href="images/logo.png">
</head>
<body>

<header style="background-color: <?php echo COULEUR_SECONDAIRE; ?>">
    <a href="accueil.php">
        <img src="./images/logo.png" alt="PACT Logo">
    </a>
    <div class="recherche_boite">
        <input type="text" placeholder="Rechercher une offre">
        <button class="recherche_btn" style="background-color: <?php echo COULEUR_SECONDAIRE; ?>">
            <img src="./images/loupe.png" alt="Search">
        </button>
    </div>
    
    <div class="login_btn">
        <a href="page_connexion.php">
            <p><img src="./images/compte.png" alt="User Icon">Se connecter</p>
        </a>
    </div>
</header>

<main>
   
    <div id="Creation_offre">
        <h1 class="titre">Création d'une offre</h1>

        <div class="container">
            <!-- Étapes identiques -->
            <div class="etape">
                <div class="circle-fini">
                    <img src="./images/SVG.png" alt="Étape active">
                </div>
                <div class="active-text">Titre et catégorie</div>
                <div class="line1"></div>
            </div>
            <div class="etape">
                <div class="circle active">2</div>
                <div class="active-text">Photos et description</div>
                <div class="line"></div>
            </div>
            <div class="etape">
                <div class="circle">3</div>
                <div class="text">Coordonnées</div>
                <div class="line"></div>
            </div>
            <div class="etape">
                <div class="circle">4</div>
                <div class="text">Horaires et prix</div>
                <div class="line"></div>
            </div>
            <div class="etape">
                <div class="circle">5</div>
                <div class="text">Confirmation</div>
            </div>
        </div>

        <!-- Affichage des erreurs -->
       

        <!-- Formulaire -->
        <form method="POSt" action="Creation_offre3.php">
        <h3 class=" image-text"for="image_offre">Images :</h3>
        <div class="upload-container1">
            <label for="file-upload" class="upload-box">
                <input id="file-upload" type="file" name="parc-plan" accept="image/*" onchange="displayFileName(this)">
                <img class="centre-img-upload" src="./images/plus.png" alt="Upload" class="upload-icon">
                <span class="upload-text">Cliquez pour ajouter une photo </span>
                <br>
                <span class="upload-text2">ou glissez et déposez-la ici</span>

            </label>
            
            <!-- Message de succès -->
            <div id="file-upload-message" style="display: none; margin-top: 10px; color: green;">
                <span id="uploaded-file-name"></span>
                <span id="upload-success-message"> a été téléchargé avec succès.</span>
            </div>
        </div>

        <!-- Groupe de champs pour le Résumé -->
        <div class="form-group">
            <h2  for="resume">Résumé :</h2>
            <textarea id="resume" placeholder="Résumé *" value ="" required></textarea>
           
        </div>

        <!-- Groupe de champs pour la Description avec une zone de texte défilante -->
        <div class="form-group1">
            <h2  for="description">Description :</h2>
            <textarea id="description" placeholder="Description *" value="" required></textarea>
            <div class="custom-scrollbar"></div>
        </div>


       <!-- Acces pmr -->
       <div class="form-group1">
            <h2 for="acces_pmr">Accès PMR :</h2>

            <div class="radio-group1">
                <!-- Radio button selection with the same name attribute -->
                <input type="radio" id="oui" name="acces_pmr" value="oui" onclick="toggleTextarea()">
                <label for="oui">Oui</label>

                <input type="radio" id="non" name="acces_pmr" value="non" onclick="toggleTextarea()" checked>
                <label for="non">Non</label>
            </div>

            <div class="form-group2">

            <textarea id="pmr-access" name="pmr_access" placeholder="Quels sont les accès PMR ?" disabled></textarea>

            </div>
                                

        <!-- Submit Button -->
        
        
        <input class="page-suiv1" type="submit" value="Page suivante">
            
        </form>
        <input class="page-pre" type="submit" value="Page Précédente" onclick="goBack()">

        
    </div>
</main>

<footer style="background-color: <?php echo COULEUR_SECONDAIRE; ?>">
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

<script src="Creation_offre_js.js"></script>

</body>
</html>

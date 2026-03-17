<?php

session_start();

require_once('db_connection.php');

// -- Constantes
define('COULEUR_SECONDAIRE', '#049B7F');



$identifiant=$_SESSION['identifiant'];



// -- Initialisation des variables de session
if (!isset($_SESSION['verifdata'])){ // On vérifie si la variable a déjà été initialisée
    $_SESSION['verifdata'] = false; // Verifie si la vérification des données a déjà été faite
}


if (array_key_exists('resume', $_POST)) {
    // Store the form data in session variables
    $_SESSION['resume'] = $_POST['resume'];
    $_SESSION['description'] = $_POST['description'];
    $_SESSION['acces_pmr'] = $_POST['acces_pmr'] ;

    if($_SESSION['acces_pmr'] == 'oui'){
        $_SESSION['pmr_access'] = $_POST['pmr_access'];
    }else{
        $_SESSION['pmr_access'] = 'non_acces';
    }
    
    if (isset($_FILES['image_offre'])) {
    
        $uploadDir = "images_offres/$identifiant/";
    
        // Vérification si le dossier existe et création si nécessaire
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true); // Créer le répertoire avec des permissions appropriées
        }
    
        $_SESSION['uploaded_images'] = []; // Initialize an array to store the paths of uploaded images
    
        foreach ($_FILES['image_offre']['tmp_name'] as $key => $tmpName) {

            if (is_uploaded_file($tmpName)) {
                $originalFileName = basename($_FILES['image_offre']['name'][$key]);
                $fileExtension = strtolower(pathinfo($originalFileName, PATHINFO_EXTENSION));
    
                // Nouveau nom du fichier : $identifiant + original file name
                $newFileName = $identifiant . '_' . uniqid() . '.' . $fileExtension;
                $targetFile = $uploadDir . $newFileName;
    
                // Attempt to move the uploaded file
                if (move_uploaded_file($tmpName, $targetFile)) {
                    // Store the uploaded image path in the session
                    $_SESSION['uploaded_images'][] = $targetFile;
                } else {
                    echo "<p>Erreur lors du téléchargement de l'image {$originalFileName}.</p>";
                }
            }
        }
    
    }

       // No errors, redirect to the next page
       header("Location: Creation_offre3.php");
       exit();
    

    }



?>

<!-- HTML -->

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Création d'une offre</title>
    <link rel="stylesheet" href="styleGlobal.css">
    <link rel="icon" href="images/logo.png">
</head>

<?php
   require_once('./deconnexion_auto.php');
?>

<body>

<header id="header_sans_recherche" class="fond_pro">
    <a id="imgPact" href="liste_offres_M_V.php">
        <img id="logoPact" src="./images/logo.png" alt="PACT Logo">
    </a>
    <a href="liste_offres_M_V.php">
        <img id="logoAccueil" src="./images/home.png" alt="Logo Accueil">
    </a>
</header>

<main id="creation_offre_main">

    <div id="Creation_offre">

    <div class="centre_offre_titre">

   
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

    </div>
        <!-- Affichage des erreurs -->
       

        <!-- Formulaire -->
    <form method="POST" action="" enctype="multipart/form-data">
        <h3 class=" image-text"for="image_offre">Images :</h3>

        <div class="upload-container1">
            <label for="file-upload" class="upload-box">
                <input id="file-upload" type="file" name="image_offre[]" accept="image/*" multiple onchange="displayUploadedImages(this)">
                <img class="centre-img-upload" src="./images/plus.png" alt="Upload" class="upload-icon">
                <span class="upload-text">Cliquez pour ajouter des photos</span>
                <br>
                <span class="upload-text2">ou glissez et déposez-les ici</span>
            </label>

            <!-- Display Uploaded Images -->
            <div id="uploaded-images-container" style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 20px;"></div>
        </div>

        <!-- Groupe de champs pour le Résumé -->
        <div class="form-group">
            <h2  for="resume" class="nom_offre"> Résumé :</h2>
            <textarea name="resume" id="resume" placeholder="Résumé *" required><?php echo isset($_SESSION['resume']) ? htmlspecialchars($_SESSION['resume']) : ''; ?></textarea>
           
        </div>

        <!-- Groupe de champs pour la Description avec une zone de texte défilante -->
        <div class="form-group1">
            <h2  for="description" class="nom_offre">Description :</h2>
            <textarea id="description" name="description" placeholder="Description *" required><?php echo isset($_SESSION['description']) ? htmlspecialchars($_SESSION['description']) : ''; ?> </textarea>
            <div class="custom-scrollbar"></div>
        </div>


       <!-- Acces pmr -->
       <div class="form-group1">
            <h2 for="acces_pmr" class="nom_offre">Accès PMR :</h2>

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
        </div>
                                

    
        <!-- Submit Button -->



    <div class="button-container ">
    <!-- <input class="page-suiv1" type="submit" value="Page suivante"> -->

    <button id="block" type="submit"  class="page-suvi_pg2" value="Submit">Page suivante</button>

    <script>

                    document.getElementById("block").addEventListener("click", function(e){
                            preventDecoJS=true;
                        });

    </script>

    </form>

    
    <button id="block1" formaction="Creation_offre.php" class="page-pre">Page Précédente</button>

    <script>

                    document.getElementById("block1").addEventListener("click", function(e){
                            preventDecoJS=true;
                        });

    </script>

    </div>

</main>

                
    

    <footer class="fond_pro">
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

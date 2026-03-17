<?php

session_start();
require_once('db_connection.php');


if (!isset($_SESSION['identifiant'])){
    $_SESSION['identifiant']='';  
}
if (!isset($_SESSION['estMembre'])){
    $_SESSION['estMembre']=true;  
}
if (!isset($_SESSION['estPrive'])){
    $_SESSION['estPrive']=false;  
}

$identifiant= $_SESSION['identifiant'];




/*
if ($_SESSION['estMembre']){
    header("Location: ./liste_offres_M_V.php"); // Renvoie vers la bonne page
    exit();
} 
*/

// -- Constantes
define('COULEUR_SECONDAIRE', '#049B7F');


if (array_key_exists('titre', $_POST)) {
    // Stoquer les données du formulaire dans des variables de session
    $_SESSION['titre'] = $_POST['titre'];
    if ($_SESSION['estPrive']){
        $_SESSION['type_offre'] = $_POST['type_offre'];
    }else{
        $_SESSION['type_offre'] = 'Gratuite';
    }
    
    $_SESSION['option_offre'] = $_POST['option_offre'];
    $_SESSION['datePulie'] = $_POST['datePulie'];
    $_SESSION['duree_Vis'] = $_POST['duree_Vis'];
    $_SESSION['categorie'] = $_POST['categorie'];
    $_SESSION['cuisine'] = isset($_POST['cuisine']) ? $_POST['cuisine'] : [];
    $_SESSION['repas'] = isset($_POST['repas']) ? $_POST['repas'] : [];
    $_SESSION['duree_ac'] = $_POST['duree_ac'];
    $_SESSION['age_limite_ac'] = $_POST['age_limite_ac'];
    //$_SESSION['prestations'] = $_POST['prestations'];
    $_SESSION['duree_sp'] = $_POST['duree_sp'];
    $_SESSION['age_limite_sp'] = $_POST['age_limite_sp'];
    //$_SESSION['parc-plan'] = $_POST['parc-plan'];
    $_SESSION['duree_visite'] = $_POST['duree_visite'];
    $_SESSION['visite_guidee'] = isset($_POST['visite_guidee']) ? $_POST['visite_guidee'] : null;
    $_SESSION['langues_visite'] = isset($_POST['langues_visite']) ? $_POST['langues_visite'] : [];

    $_SESSION['prestation'] = isset($_POST['prestation']) ? $_POST['prestation'] : [];
    $_SESSION['prestation_name'] = $_POST['prestation_name'];
    $_SESSION['prestation_description'] = $_POST['prestation_description'];
    $_SESSION['attraction'] = isset($_POST['attraction']) ? $_POST['attraction'] : [];
    $_SESSION['nb_attraction'] = $_POST['nb_attraction'];
    $_SESSION['attraction_nom'] = $_POST['attraction_nom'];

    if (isset($_FILES['parc-plan'])) {
    
        $uploadDir = "images_offres_parc/$identifiant/";
    
        // Vérification si le dossier existe et création si nécessaire
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true); // Créer le répertoire avec des permissions appropriées
        }
    
        $_SESSION['uploaded_images_parc'] = []; // Initialize an array to store the paths of uploaded images
    
        foreach ($_FILES['parc-plan']['tmp_name'] as $key => $tmpName) {

            if (is_uploaded_file($tmpName)) {
                $originalFileName = basename($_FILES['parc-plan']['name'][$key]);
                $fileExtension = strtolower(pathinfo($originalFileName, PATHINFO_EXTENSION));
    
                // Nouveau nom du fichier : $identifiant + original file name
                $newFileName = $identifiant . '_' . uniqid() . '.' . $fileExtension;
                $targetFile = $uploadDir . $newFileName;
    
                // Attempt to move the uploaded file
                if (move_uploaded_file($tmpName, $targetFile)) {
                    // Store the uploaded image path in the session
                    $_SESSION['uploaded_images_parc'][] = $targetFile;
                } else {
                    echo "<p>Erreur lors du téléchargement de l'image {$originalFileName}.</p>";
                }
            }
        }
    
    }


    header("Location: Creation_offre2.php");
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
                    <div class="circle active">1</div>
                    <div class="active-text">Titre et catégorie</div>
                    <div class="line1"></div>
                </div>
                <div class="etape">
                    <div class="circle">2</div>
                    <div class="text">Photos et description</div>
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

    
        <!-- Formulaire -->
        <form method="POST" action="" enctype="multipart/form-data">
            
            <!-- Nom de l'offre -->

            <div class="nom-offre">
                <h2 for="titre" class="nom_offre">Nom de l'offre :</h2>
                <input type="text" id="nom_offre" name="titre" placeholder="Nom de l’offre *" value= "<?php echo isset($_SESSION['titre']) ? htmlspecialchars($_SESSION['titre']) : ''; ?>"  required>

            </div>

                        
            <!-- Type d'offre -->
            <div class="marginbtm">
                <div class="row">
                    <h2 for="type_offre" class="nom_offre" >Type d'offre :</h2>
                    <?php if ($_SESSION['estPrive']) { ?>
                        <select id="type_offre" name="type_offre" required>
                            <option value="" selected disabled hidden>Choisissez...</option>
                            <option value="Standard">Standard</option>
                            <option value="Premium">Premium</option>
                        </select>
                    <?php } else { ?>
                        <p id="type_offre" class="typeoff">Gratuite</p>
                    <?php } ?>

                </div>
               
            </div>
            
            <!-- Option pour l'offre -->

                <h2 class="nom_offre_option">Option pour l'offre :</h2>
                
                <div class="radio-group">
                    <input type="radio" id="en_relief" name="option_offre" value="en relief">
                    <label for="en_relief">En relief</label>

                    <input type="radio" id="a_la_une" name="option_offre" value="a la une">
                    <label for="a_la_une">À la une</label>

                    <input type="radio" id="aucune" name="option_offre" value="aucune" checked>
                    <label for="aucune">Aucune</label>
                </div>
           
            <!-- Semaine de lancement -->
            <div class="row-option" style="display: none;">
                <label class="label-imp">Semaine de lancement de l'option :</label>
                <input type="date" id="semaine_lancement" name="datePulie">
            </div>

            <!-- Durée -->
            <div class="row-option2" style="display: none;">
                <label class="label-imp">Durée (en semaine) :</label>
                <input type="number" id="duree" name="duree_Vis" value="5" min="1">
            </div>

            <!-- Catégorie -->
            <div class="row">
                <h2 class="nom_offre">Catégorie :</h2>
                <select id="categorie" name="categorie" required>
                    <option value="" selected disabled hidden>Choisissez...</option>
                    <option value="Restaurant">Restaurant</option>
                    <option value="Activite">Activite</option>
                    <option value="Spectacles">Spectacles</option>
                    <option value="Parc d'attractions">Parc d'attractions</option>
                    <option value="Visite">Visite</option>
                </select>
            </div>
       
            <!-- Détails spécifiques à Restaurant -->
            <div id="restaurant-details" style="display: none;">
        
                    
                <label class="label-res">Cuisine :</label>
                    <div class="row-res">
                        <label><input type="checkbox" name="cuisine[]" value="Française" class="custom-checkbox"> Française</label><br>
                        <label><input type="checkbox" name="cuisine[]" value="Allemande" class="custom-checkbox"> Allemande</label><br>
                        <label><input type="checkbox" name="cuisine[]" value="Européenne" class="custom-checkbox"> Européenne</label><br>
                        <label><input type="checkbox" name="cuisine[]" value="Chinoise" class="custom-checkbox"> Chinoise</label><br>
                        <label><input type="checkbox" name="cuisine[]" value="Moderne" class="custom-checkbox"> Moderne</label>
                    </div>

                <label class="label-res">Repas :</label>
                    <div class="row-res">
                        <label><input type="checkbox" name="repas[]" value="Petit-déjeuner" class="custom-checkbox"> Petit-déjeuner</label><br>
                        <label><input type="checkbox" name="repas[]" value="Déjeuner" class="custom-checkbox"> Déjeuner</label><br>
                        <label><input type="checkbox" name="repas[]" value="Dîner" class="custom-checkbox"> Dîner</label><br>
                        <label><input type="checkbox" name="repas[]" value="Boissons" class="custom-checkbox"> Boissons</label>   
                    </div>    
                    
            </div>

            <!-- Détails spécifiques à Activité -->
            <div id="activite-details" style="display: none;">
                
                <label class="label-res">Durée de l’activité :</label>
                <div class="row-res">
                    <input type="time" name="duree_ac" value="00:00" step="300" class="custom-time">
                </div>

                <label class="label-res">Âge limite :</label>
                <div class="row-res">
                    <input type="number" name="age_limite_ac" min="1" max="100" value="3" class="custom-number">
                </div>

                <label class="label-res">Prestations :</label>
                <div class="row-res prestations-container">
                    <!-- Checkbox to show/hide prestation form -->
                    <input type="checkbox" id="add-prestation-checkbox" name="Prestations[]" value="prestation" class="custom-checkbox">
                    <label for="add-prestation-checkbox">Ajouter une prestation</label>
                </div>

                <!-- Form to input prestation details (initially hidden) -->
                <div id="prestation-form-container" class="form-group1" style="display: none;">
                    <div class="nom-offre">
                        <label for="prestation-name">Nom de la prestation :</label>
                        <input type="text" id="prestation-name" name="prestation_name" >
                    </div>

                    <label for="prestation-description">Description :</label>
                    <textarea id="prestation-description" name="prestation_description" placeholder="Description *" ></textarea>

                    <!-- <button type="submit" class="submit-prestation-btn">Créer la prestation</button> -->
                </div>
 
                
            </div>


            <!-- Détails spécifiques à Spectacles -->
            <div id="spectacle" style="display: none;">

                <label class="label-res">Durée du Spectacle :</label>
                <div class="row-res">
                    <input type="time" name="duree_sp" value="00:00" step="300" class="custom-time">
                </div>

                <label class="label-res">Nombre de personnes pouvant être accueillies : :</label>
                <div class="row-res">
                    <input type="number" name="age_limite_sp" min="1" max="100" value="3" class="custom-number">
                </div>

            </div>
                
            <!-- Détails spécifiques à Parc d'attractions -->
            <div id="parc-details" style="display: none;">
                 <!-- Plan du parc -->
                    <div class="section">
                        <label for="parc-plan" class="label-res">Plan du parc :</label>
                        <div class="row-res">
                            <div class="upload-container1">
                                    <label for="file-upload" class="upload-box">
                                        <input id="file-upload" type="file" name="parc-plan[]" accept="image/*" multiple onchange="displayUploadedImages(this)">
                                        <img class="centre-img-upload" src="./images/plus.png" alt="Upload" class="upload-icon">
                                        <span class="upload-text">Cliquez pour ajouter des photos</span>
                                        <br>
                                        <span class="upload-text2">ou glissez et déposez-les ici</span>
                                    </label>

                                    <!-- Display Uploaded Images -->
                                    <div id="uploaded-images-container" style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 20px;"></div>
                            </div>

                        </div>
                    </div>
                

                    <!-- Attractions -->
                    <div class="section">
                            <label class="label-res">Attractions :</label>
                            <div class="row-res">
                                <!-- <button class="add-attraction">
                                    <img src="./images/ajouter (phone).png" alt="Ajouter" class="add-icon">
                                    Ajouter une attraction
                                </button>     -->

                                <!-- Checkbox to toggle the attraction form -->
                                <input type="checkbox" id="add-attractions-checkbox" name="Attractions[]" value="Attraction" class="custom-checkbox">
                                <label for="add-attractions-checkbox">Ajouter une attraction</label>
                            </div>

                            <!-- Form to input attraction details (initially hidden) -->
                            <div id="attraction-form-container" class="form-group" style="display: none;">

                            <label class="label-res">Nombre d'attraction :</label>
                            <div class="row-res">
                                <input type="number" name="nb_attraction" value="0" class="custom-number">
                            </div>

                            <div class="nom-offre">
                                    <label for="attraction-nom">Nom de l'attraction :</label>
                                    <input type="text" id="attraction-nom" name="attraction_nom" >
                            </div>
                        </div>
                    </div>
    
            </div>

            <!-- Détails spécifiques à Visite -->
            <div id="visite-details" style="display: none;">

                <div>
                        <!-- Durée de la visite -->
                    <label class="label-res">Durée de la visite :</label>
                    <div class="row-res">
                        <input type="time" name="duree_visite" value="00:00" step="300" class="custom-time">
                    </div>

                    <!-- Visite guidée -->
                    <label class="label-res">Visite guidée :</label>
                    <div class="radio-group2 row-vis">
                        <label ><input type="radio" name="visite_guidee" value="Oui" class="custom-radio"> Oui</label>
                        <label><input type="radio" name="visite_guidee" value="Non" class="custom-radio"> Non</label>
                    </div>

                    <!-- Langues de la visite -->
                    <label class="label-res">Langues de la visite :</label>
                    <div class="row-res">
                        <label><input type="checkbox" name="langues_visite[]" value="Français" class="custom-checkbox"> Français</label><br>
                        <label><input type="checkbox" name="langues_visite[]" value="Anglais" class="custom-checkbox"> Anglais</label><br>
                        <label><input type="checkbox" name="langues_visite[]" value="Espagnol" class="custom-checkbox"> Espagnol</label><br>
                        <label><input type="checkbox" name="langues_visite[]" value="Allemand" class="custom-checkbox"> Allemand</label><br>
                        <label><input type="checkbox" name="langues_visite[]" value="Italien" class="custom-checkbox"> Italien</label><br>
                        <label><input type="checkbox" name="langues_visite[]" value="Breton" class="custom-checkbox"> Breton</label>
                    </div>
                    </div>
                    
                </div>

                <!-- Submit Button -->
                
                <input id="msg" class="page-suiv" type="submit" value="Page suivante">
                <script>
                    
                    document.getElementById("msg").addEventListener("click", function(e){
                            preventDecoJS=true;
                    });

                </script>
               
        
        </form>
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




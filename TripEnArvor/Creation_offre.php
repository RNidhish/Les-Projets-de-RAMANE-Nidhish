<?php

session_start();

if (!isset($_SESSION['identifiant'])){
    $_SESSION['identifiant']='';  
}
if (!isset($_SESSION['estMembre'])){
    $_SESSION['estMembre']=true;  
}
if (!isset($_SESSION['estPrive'])){
    $_SESSION['estPrive']=false;  
}

/*
if ($_SESSION['estMembre']){
    header("Location: ./liste_offres_M_V.php"); // Renvoie vers la bonne page
    exit();
} 
*/

//require_once('db_connection.php');


// -- Constantes
define('COULEUR_SECONDAIRE', '#049B7F');

 // -- Initialisation des variables de session
 if (!isset($_SESSION['verifdata'])){ // On vérifie si la variable a déjà été initialisée
    $_SESSION['verifdata'] = false; // Verifie si la vérification des données a déjà été faite
}

// Sert lors d'une première création de compte ou lorsqu'une création à déjà été faite
// (ça permet notamment de supprimer les données précedemment entrées)

if (!$_SESSION['verifdata']){
    $_SESSION['tabInputsdata'] = [
        'titre' => [
            'valide' => false,
            'valeur' => ''
        ],

        'type_offre' => [
            'valide' => false,
            'valeur' => ''
        ],

        'option_offre' => [
            'valide' => false,
            'valeur' => ''
        ],

        'datePulie' => [
            'valide' => false,
            'valeur' => ''
        ],

        'duree_Vis' => [
            'valide' => false,
            'valeur' => ''
        ],

        'categorie' => [
            'valide' => false,
            'valeur' => ''
        ],

        'cuisine' => [
            'valide' => false,
            'valeur' => []
        ],

        'repas' => [
            'valide' => false,
            'valeur' => []
        ],

        'duree_ac' => [
            'valide' => false,
            'valeur' => ''
        ],

        'age_limite_ac' => [
            'valide' => false,
            'valeur' => ''
        ],

        'prestations' => [
            'valide' => false,
            'valeur' => []
        ],

        'duree_sp' => [
            'valide' => false,
            'valeur' => ''
        ],

        'age_limite_sp' => [
            'valide' => false,
            'valeur' => ''
        ],

        'parc-plan' => [
            'valide' => false,
            'valeur' => ''
        ],

        'duree_visite' => [
            'valide' => false,
            'valeur' => ''
        ],

        'visite_guidee' => [
            'valide' => false,
            'valeur' => ''
        ],

        'langues_visite' => [
            'valide' => false,
            'valeur' => []
        ]
        
    ];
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

 <?php
    if (!isset($_SESSION['verifdata']))
    {
?> 
    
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


        <!-- Formulaire -->
        <form method="POSt" action="Creation_offre2.php" enctype="multipart/form-data">

            <!-- Nom de l'offre -->


            <div class="nom-offre">
                <h2 for="titre">Nom de l'offre :</h2>
                <input type="text" id="nom_offre" name="titre" placeholder="Nom de l’offre *" value= <?php echo '"'.$_SESSION['tabInputsdata']['titre']['valeur'].'"'?> required>
            </div>

                        
            <!-- Type d'offre -->
            <div class="row">
                <h2 for="type_offre">Type d'offre :</h2>
                <select id="type_offre" name="type_offre" required>
                    <option value="">Choisissez...</option>
                    <?php
                        if ($_SESSION['estPrive']){
                    ?>
                            <option value="type1">Standard</option>
                    <?php
                        }else{
                    ?>
                        <option value="type1">Gratuite</option>
                    <?php
                        }
                    ?>
                    <option value="type2">Premium</option>
                </select>
            </div>
            
            <!-- Option pour l'offre -->
            <h2>Option pour l'offre :</h2>
            <div class="radio-group">
                <input type="radio" id="en_relief" name="option_offre" value="en_relief">
                <label for="en_relief">En relief</label>

                <input type="radio" id="a_la_une" name="option_offre" value="a_la_une">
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
                <h2>Catégorie :</h2>
                <select id="categorie" name="categorie" required>
                    <option value="">Choisissez...</option>
                    <option value="cat1">Restaurant</option>
                    <option value="cat2">Activite</option>
                    <option value="cat3">Spectacles</option>
                    <option value="cat4">Parc d'attractions</option>
                    <option value="cat5">Visite</option>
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
                        <!-- Button to add prestation fields -->
                        <button class="add-attraction">
                                <img src="./images/ajouter (phone).png" alt="Ajouter" class="add-icon">
                                Ajouter une prestation
                            </button>

                        
                        <div id="prestationsList">
                            <?php
                            
                                if (isset($_POST['ajouter_prestation'])) {
                                    echo '<div class="prestation-field">';
                                    echo '<input type="text" name="prestations[]" placeholder="Prestation" class="custom-prestation">';
                                    echo '</div>';
                                }
                            ?>
                        </div>
                        <!--!!!!!!!!!!!!!!!!!!!!!!!!! Ajouter une prestation A FAIRE !!!!!!!!!!!!!!!!!!!!!!!!!-->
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
                        </div>
                            
                    </div>
                

                    <!-- Attractions -->
                    <div class="section">
                            <label class="label-res">Attractions :</label>
                            <div class="row-res">
                                <button class="add-attraction">
                                    <img src="./images/ajouter (phone).png" alt="Ajouter" class="add-icon">
                                    Ajouter une attraction
                                </button>    
                                <!--!!!!!!!!!!!!!!!!!!!!!!!!! Ajouter une attraction A FAIRE !!!!!!!!!!!!!!!!!!!!!!!!!-->
                            </div>
                            
                    </div>    
            </div>

            <!-- Détails spécifiques à Visite -->
            <div id="visite-details" style="display: none;">

                <div class="margin-vis">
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
                <input class="page-suiv" type="submit" value="Page suivante">
        
        </form>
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
<?php
    }
    else { // Vérification des données entrées
        $_SESSION['verifdata'] = true; // La vérification se passe

        require_once('db_connection.php');
        global $dbh;

        $tabInputs = [

            'titre' => [
                'valide' => false,
                'valeur' => $_POST['titre']
            ],

            'type_offre' => [
                'valide' => false,
                'valeur' => $_POST['type_offre']
            ],

            'datePulie' => [
            'valide' => false,
            'valeur' => ''
            ],

            'duree_Vis' => [
                'valide' => false,
                'valeur' => ''
            ],

            'categorie' => [
                'valide' => false,
                'valeur' => $_POST['categorie']
            ],

            'cuisine' => [
                'valide' => false,
                'valeur' => []
            ],

            'repas' => [
                'valide' => false,
                'valeur' => []
            ],

            'duree_ac' => [
                'valide' => false,
                'valeur' => ''
            ],

            'age_limite_ac' => [
                'valide' => false,
                'valeur' => ''
            ],

            'prestations' => [
                'valide' => false,
                'valeur' => []
            ],

            'duree_sp' => [
                'valide' => false,
                'valeur' => ''
            ],

            'age_limite_sp' => [
                'valide' => false,
                'valeur' => ''
            ],

            'parc-plan' => [
                'valide' => false,
                'valeur' => ''
            ],

            'duree_visite' => [
                'valide' => false,
                'valeur' => ''
            ],

            'visite_guidee' => [
                'valide' => false,
                'valeur' => ''
            ],

            'langues_visite' => [
                'valide' => false,
                'valeur' => []
            ]

        ];
    
        // On vérifie les données entrées   
        if (isset($_POST['titre']) && !empty($_POST['titre'])){
            $tabInputs['titre']['valide'] = true;
        }

    header("Location: Creation_offre2.php");
    exit();
    }

    

?>
</html>

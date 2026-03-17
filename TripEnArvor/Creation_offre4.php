<?php
session_start();

require_once('db_connection.php');



    // if statements ajoute

    

    if (array_key_exists('prix_min', $_POST)) {
        
        // Lundi
        if (!empty($_POST['lundi'])) {
            $_SESSION['lundi'] = $_POST['lundi'];
            $_SESSION['lundi_ouverture'] = $_POST['lundi_ouverture'] ?? 'fermé';
            $_SESSION['lundi_fermeture'] = $_POST['lundi_fermeture'] ?? 'fermé';
            $_SESSION['lundi_soir_ouverture'] = $_POST['lundi_soir_ouverture'] ?? 'fermé';
            $_SESSION['lundi_soir_fermeture'] = $_POST['lundi_soir_fermeture'] ?? 'fermé';
        } else {
            $_SESSION['lundi'] = 'fermé';
            $_SESSION['lundi_ouverture'] = 'fermé';
            $_SESSION['lundi_fermeture'] = 'fermé';
            $_SESSION['lundi_soir_ouverture'] = 'fermé';
            $_SESSION['lundi_soir_fermeture'] = 'fermé';
        }

        // Mardi
        if (!empty($_POST['mardi'])) {
            $_SESSION['mardi'] = $_POST['mardi'];
            $_SESSION['mardi_ouverture'] = $_POST['mardi_ouverture'] ?? 'fermé';
            $_SESSION['mardi_fermeture'] = $_POST['mardi_fermeture'] ?? 'fermé';
            $_SESSION['mardi_soir_ouverture'] = $_POST['mardi_soir_ouverture'] ?? 'fermé';
            $_SESSION['mardi_soir_fermeture'] = $_POST['mardi_soir_fermeture'] ?? 'fermé';
        } else {
            $_SESSION['mardi'] = 'fermé';
            $_SESSION['mardi_ouverture'] = 'fermé';
            $_SESSION['mardi_fermeture'] = 'fermé';
            $_SESSION['mardi_soir_ouverture'] = 'fermé';
            $_SESSION['mardi_soir_fermeture'] = 'fermé';
        }

        // Mercredi
         if (!empty($_POST['mercredi'])) {
            $_SESSION['mercredi'] = $_POST['mercredi'];
            $_SESSION['mercredi_ouverture'] = $_POST['mercredi_ouverture'] ?? 'fermé';
            $_SESSION['mercredi_fermeture'] = $_POST['mercredi_fermeture'] ?? 'fermé';
            $_SESSION['mercredi_soir_ouverture'] = $_POST['mercredi_soir_ouverture'] ?? 'fermé';
            $_SESSION['mercredi_soir_fermeture'] = $_POST['mercredi_soir_fermeture'] ?? 'fermé';
        } else  {
            $_SESSION['mercredi'] = 'fermé';
            $_SESSION['mercredi_ouverture'] = 'fermé';
            $_SESSION['mercredi_fermeture'] = 'fermé';
            $_SESSION['mercredi_soir_ouverture'] = 'fermé';
            $_SESSION['mercredi_soir_fermeture'] = 'fermé';
        }

        // Jeudi
         if (!empty($_POST['jeudi'])) {
            $_SESSION['jeudi'] = $_POST['jeudi'];
            $_SESSION['jeudi_ouverture'] = $_POST['jeudi_ouverture'] ?? 'fermé';
            $_SESSION['jeudi_fermeture'] = $_POST['jeudi_fermeture'] ?? 'fermé';
            $_SESSION['jeudi_soir_ouverture'] = $_POST['jeudi_soir_ouverture'] ?? 'fermé';
            $_SESSION['jeudi_soir_fermeture'] = $_POST['jeudi_soir_fermeture'] ?? 'fermé';
        } else {
            $_SESSION['jeudi'] = 'fermé';
            $_SESSION['jeudi_ouverture'] = 'fermé';
            $_SESSION['jeudi_fermeture'] = 'fermé';
            $_SESSION['jeudi_soir_ouverture'] = 'fermé';
            $_SESSION['jeudi_soir_fermeture'] = 'fermé';
        }

        // Vendredi
         if (!empty($_POST['vendredi'])) {
            $_SESSION['vendredi'] = $_POST['vendredi'];
            $_SESSION['vendredi_ouverture'] = $_POST['vendredi_ouverture'] ?? 'fermé';
            $_SESSION['vendredi_fermeture'] = $_POST['vendredi_fermeture'] ?? 'fermé';
            $_SESSION['vendredi_soir_ouverture'] = $_POST['vendredi_soir_ouverture'] ?? 'fermé';
            $_SESSION['vendredi_soir_fermeture'] = $_POST['vendredi_soir_fermeture'] ?? 'fermé';
        } else  {
            $_SESSION['vendredi'] = 'fermé';
            $_SESSION['vendredi_ouverture'] = 'fermé';
            $_SESSION['vendredi_fermeture'] = 'fermé';
            $_SESSION['vendredi_soir_ouverture'] = 'fermé';
            $_SESSION['vendredi_soir_fermeture'] = 'fermé';
        }

        // Samedi
         if (!empty($_POST['samedi'])) {
            $_SESSION['samedi'] = $_POST['samedi'];
            $_SESSION['samedi_ouverture'] = $_POST['samedi_ouverture'] ?? 'fermé';
            $_SESSION['samedi_fermeture'] = $_POST['samedi_fermeture'] ?? 'fermé';
            $_SESSION['samedi_soir_ouverture'] = $_POST['samedi_soir_ouverture'] ?? 'fermé';
            $_SESSION['samedi_soir_fermeture'] = $_POST['samedi_soir_fermeture'] ?? 'fermé';
        } else  {
            $_SESSION['samedi'] = 'fermé';
            $_SESSION['samedi_ouverture'] = 'fermé';
            $_SESSION['samedi_fermeture'] = 'fermé';
            $_SESSION['samedi_soir_ouverture'] = 'fermé';
            $_SESSION['samedi_soir_fermeture'] = 'fermé';
        }

        // Dimanche
         if (!empty($_POST['dimanche'])) {
            $_SESSION['dimanche'] = $_POST['dimanche'];
            $_SESSION['dimanche_ouverture'] = $_POST['dimanche_ouverture'] ?? 'fermé';
            $_SESSION['dimanche_fermeture'] = $_POST['dimanche_fermeture'] ?? 'fermé';
            $_SESSION['dimanche_soir_ouverture'] = $_POST['dimanche_soir_ouverture'] ?? 'fermé';
            $_SESSION['dimanche_soir_fermeture'] = $_POST['dimanche_soir_fermeture'] ?? 'fermé';
        } else {
            $_SESSION['dimanche'] = 'fermé';
            $_SESSION['dimanche_ouverture'] = 'fermé';
            $_SESSION['dimanche_fermeture'] = 'fermé';
            $_SESSION['dimanche_soir_ouverture'] = 'fermé';
            $_SESSION['dimanche_soir_fermeture'] = 'fermé';
        }


    $_SESSION['prix_min'] = $_POST['prix_min'];

    // No errors, redirect to the next page
    header("Location: Creation_offre5.php");
    exit();



}




// -- Constantes
define('COULEUR_SECONDAIRE', '#049B7F');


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

<main class="creation_offre_main">

    <form method="POST" action="" enctype="multipart/form-data" id="form1">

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
            <div class="circle-fini">
                    <img src="./images/SVG.png" alt="Étape active">
                </div>
                <div class="active-text">Photos et description</div>
                <div class="line1"></div>
            </div>
            <div class="etape">
            <div class="circle-fini">
                    <img src="./images/SVG.png" alt="Étape active">
                </div>
                <div class="active-text">Coordonnées</div>
                <div class="line1"></div>
            </div>
            <div class="etape">
                <div class="circle active">4</div>
                <div class="active-text">Horaires et prix</div>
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
        <div id="formulaire4">
        <section class="bloc_pg4">
            <h4>Horaires :</h4>
            <!-- Lundi -->
            <div id="lundi">
                <div class="row-res">
                    <label class="switch_pg4">
                        <input type="checkbox" id="lundi-toggle" name="lundi">
                        <span class="slider_pg4"></span>
                    </label>
                    <p class="hor-label">Lundi</p>
                    <div class="colume-hor">
                        <div class="radio-group1 matin-time" style="display: none;">
                            <input type="checkbox" id="matin" name="lundi[]" value="matin" class="custom-checkbox">
                            <label class="ms-label" for="matin">Matin</label>
                            <div class="matin-inputs">
                                <input class="custom-time_pg4" type="time" id="lundi-ouverture" name="lundi_ouverture"  min="00:00" max="12:00" value="00:00" disabled>
                                <input class="custom-time_pg4" type="time" id="lundi-fermeture" name="lundi_fermeture" min="00:00" max="12:00" value="00:00" disabled>
                            </div>
                        </div>
                        <div class="radio-group1 soir-time" style="display: none;">
                            <input type="checkbox" id="soir" name="lundi[]" value="soir" class="custom-checkbox">
                            <label class="ms-label" for="soir">Soir</label>
                            <div class="soir soir-inputs">
                                <input class="custom-time_pg4" type="time" id="lundi-soir-ouverture" name="lundi_soir_ouverture" min="12:01" max="23:59" value="00:00" disabled>
                                <input class="custom-time_pg4" type="time" id="lundi-soir-fermeture" name="lundi_soir_fermeture" min="12:01" max="23:59" value="00:00" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mardi -->
            <div id="mardi">
                <div class="row-res">
                    <label class="switch_pg4">
                        <input type="checkbox" id="mardi-toggle" name="mardi">
                        <span class="slider_pg4"></span>
                    </label>
                    <p class="hor-label">Mardi</p>
                    <div class="colume-hor">
                        <div class="radio-group1 matin-time" style="display: none;">
                            <input type="checkbox" id="matin" name="mardi[]" value="matin" class="custom-checkbox">
                            <label class="ms-label" for="matin">Matin</label>
                            <div class="matin-inputs">
                                <input class="custom-time_pg4" type="time" id="mardi-ouverture" name="mardi_ouverture" min="00:00" max="12:00" value="00:00" disabled>
                                <input class="custom-time_pg4" type="time" id="mardi-fermeture" name="mardi_fermeture" min="00:00" max="12:00" value="00:00" disabled>
                            </div>
                        </div>
                        <div class="radio-group1 soir-time" style="display: none;">
                            <input type="checkbox" id="soir" name="mardi[]" value="soir" class="custom-checkbox">
                            <label class="ms-label" for="soir">Soir</label>
                            <div class="soir soir-inputs">
                                <input class="custom-time_pg4" type="time" id="mardi-soir-ouverture" name="mardi_soir_ouverture" min="12:01" max="23:59" value="00:00" disabled>
                                <input class="custom-time_pg4" type="time" id="mardi-soir-fermeture" name="mardi_soir_fermeture" min="12:01" max="23:59" value="00:00" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mercredi -->
            <div id="mercredi">
                <div class="row-res">
                    <label class="switch_pg4">
                        <input type="checkbox" id="mercredi-toggle" name="mercredi">
                        <span class="slider_pg4"></span>
                    </label>
                    <p class="hor-label">Mercredi</p>
                    <div class="colume-hor_mer">
                        <div class="radio-group1 matin-time" style="display: none;">
                            <input type="checkbox" id="matin" name="mercredi[]" value="matin" class="custom-checkbox">
                            <label class="ms-label" for="matin">Matin</label>
                            <div class="matin-inputs">
                                <input class="custom-time_pg4" type="time" id="mercredi-ouverture" name="mercredi_ouverture" min="00:00" max="12:00" value="00:00" disabled>
                                <input class="custom-time_pg4" type="time" id="mercredi-fermeture" name="mercredi_fermeture" min="00:00" max="12:00" value="00:00" disabled>
                            </div>
                        </div>
                        <div class="radio-group1 soir-time" style="display: none;">
                            <input type="checkbox" id="soir" name="mercredi[]" value="soir" class="custom-checkbox">
                            <label class="ms-label" for="soir">Soir</label>
                            <div class="soir soir-inputs">
                                <input class="custom-time_pg4" type="time" id="mercredi-soir-ouverture" name="mercredi_soir_ouverture" min="12:01" max="23:59" value="00:00" disabled>
                                <input class="custom-time_pg4" type="time" id="mercredi-soir-fermeture" name="mercredi_soir_fermeture" min="12:01" max="23:59" value="00:00" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jeudi -->
            <div id="jeudi">
                <div class="row-res">
                    <label class="switch_pg4">
                        <input type="checkbox" id="jeudi-toggle" name="jeudi">
                        <span class="slider_pg4"></span>
                    </label>
                    <p class="hor-label">Jeudi</p>
                    <div class="colume-hor">
                        <div class="radio-group1 matin-time" style="display: none;">
                            <input type="checkbox" id="matin" name="jeudi[]" value="matin" class="custom-checkbox">
                            <label class="ms-label" for="matin">Matin</label>
                            <div class="matin-inputs">
                                <input class="custom-time_pg4" type="time" id="jeudi-ouverture" name="jeudi_ouverture" min="00:00" max="12:00" value="00:00" disabled>
                                <input class="custom-time_pg4" type="time" id="jeudi-fermeture" name="jeudi_fermeture" min="00:00" max="12:00" value="00:00" disabled>
                            </div>
                        </div>
                        <div class="radio-group1 soir-time" style="display: none;">
                            <input type="checkbox" id="soir" name="jeudi[]" value="soir" class="custom-checkbox">
                            <label class="ms-label" for="soir">Soir</label>
                            <div class="soir soir-inputs">
                                <input class="custom-time_pg4" type="time" id="jeudi-soir-ouverture" name="jeudi_soir_ouverture" min="12:01" max="23:59" value="00:00" disabled>
                                <input class="custom-time_pg4" type="time" id="jeudi-soir-fermeture" name="jeudi_soir_fermeture" min="12:01" max="23:59" value="00:00" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vendredi -->
            <div id="vendredi">
                <div class="row-res">
                    <label class="switch_pg4">
                        <input type="checkbox" id="vendredi-toggle" name="vendredi">
                        <span class="slider_pg4"></span>
                    </label>
                    <p class="hor-label">Vendredi</p>
                    <div class="colume-hor_ven">
                        <div class="radio-group1 matin-time" style="display: none;">
                            <input type="checkbox" id="matin" name="vendredi[]" value="matin" class="custom-checkbox">
                            <label class="ms-label" for="matin">Matin</label>
                            <div class="matin-inputs">
                                <input class="custom-time_pg4" type="time" id="vendredi-ouverture" name="vendredi_ouverture" min="00:00" max="12:00" value="00:00" disabled>
                                <input class="custom-time_pg4" type="time" id="vendredi-fermeture" name="vendredi_fermeture" min="00:00" max="12:00" value="00:00" disabled>
                            </div>
                        </div>
                        <div class="radio-group1 soir-time" style="display: none;">
                            <input type="checkbox" id="soir" name="vendredi[]" value="soir" class="custom-checkbox">
                            <label class="ms-label" for="soir">Soir</label>
                            <div class="soir soir-inputs">
                                <input class="custom-time_pg4" type="time" id="vendredi-soir-ouverture" name="vendredi_soir_ouverture" min="12:01" max="23:59" value="00:00" disabled>
                                <input class="custom-time_pg4" type="time" id="vendredi-soir-fermeture" name="vendredi_soir_fermeture" min="12:01" max="23:59" value="00:00" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Samedi -->
            <div id="samedi">
                <div class="row-res">
                    <label class="switch_pg4">
                        <input type="checkbox" id="samedi-toggle" name="samedi">
                        <span class="slider_pg4"></span>
                    </label>
                    <p class="hor-label">Samedi</p>
                    <div class="colume-hor_sem">
                        <div class="radio-group1 matin-time" style="display: none;">
                            <input type="checkbox" id="matin" name="samedi[]" value="matin" class="custom-checkbox">
                            <label class="ms-label" for="matin">Matin</label>
                            <div class="matin-inputs">
                                <input class="custom-time_pg4" type="time" id="samedi-ouverture" name="samedi_ouverture" min="00:00" max="12:00" value="00:00" disabled>
                                <input class="custom-time_pg4" type="time" id="samedi-fermeture" name="samedi_fermeture" min="00:00" max="12:00" value="00:00" disabled>
                            </div>
                        </div>
                        <div class="radio-group1 soir-time" style="display: none;">
                            <input type="checkbox" id="soir" name="samedi[]" value="soir" class="custom-checkbox">
                            <label class="ms-label" for="soir">Soir</label>
                            <div class="soir soir-inputs">
                                <input class="custom-time_pg4" type="time" id="samedi-soir-ouverture" name="samedi_soir_ouverture" min="12:01" max="23:59" value="00:00" disabled>
                                <input class="custom-time_pg4" type="time" id="samedi-soir-fermeture" name="samedi_soir_fermeture" min="12:01" max="23:59" value="00:00" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dimanche -->
            <div id="dimanche">
                <div class="row-res">
                    <label class="switch_pg4">
                        <input type="checkbox" id="dimanche-toggle" name="dimanche">
                        <span class="slider_pg4"></span>
                    </label>
                    <p class="hor-label">Dimanche</p>
                    <div class="colume-hor_dim">
                        <div class="radio-group1 matin-time" style="display: none;">
                            <input type="checkbox" id="matin" name="dimanche[]" value="matin" class="custom-checkbox">
                            <label class="ms-label" for="matin">Matin</label>
                            <div class="matin-inputs">
                                <input class="custom-time_pg4" type="time" id="dimanche-ouverture" name="dimanche_ouverture" min="00:00" max="12:00" value="00:00" disabled>
                                <input class="custom-time_pg4" type="time" id="dimanche-fermeture" name="dimanche_fermeture" min="00:00" max="12:00" value="00:00" disabled>
                            </div>
                        </div>
                        <div class="radio-group1 soir-time" style="display: none;">
                            <input type="checkbox" id="soir" name="dimanche[]" value="soir" class="custom-checkbox">
                            <label class="ms-label" for="soir">Soir</label>
                            <div class="soir soir-inputs">
                                <input class="custom-time_pg4" type="time" id="dimanche-soir-ouverture" name="dimanche_soir_ouverture" min="12:01" max="23:59" value="00:00" disabled>
                                <input class="custom-time_pg4" type="time" id="dimanche-soir-fermeture" name="dimanche_soir_fermeture" min="12:01" max="23:59" value="00:00" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

    </section>


        <div class="conteneur-prix">
        
                <label for="prix-min" class="etiquette-prix">Prix :</label>
                <br>
                <div class="champs-prix">
                    <div class="conteneur-champ">
                       
                        <input type="number" id="prix-min" name="prix_min" placeholder="Min*" class="custom-number" required>
                    </div>
                    
                </div>
        </div> 

    </div>

    <div class="button-container ">
    <!-- <input class="page-suiv1" type="submit" value="Page suivante"> -->
    <button id="block" type="submit"  class="page-suvi_pg4" form="form1" value="Submit">Page suivante</button>

    <script>

                    document.getElementById("block").addEventListener("click", function(e){
                            preventDecoJS=true;
                        });

    </script>

    </form>

    
    <button id="block1"  formaction="Creation_offre3.php" class="page-pre">Page Précédente</button>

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

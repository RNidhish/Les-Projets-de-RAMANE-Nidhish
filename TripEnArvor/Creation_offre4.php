<?php

$numOffre = 1;

require_once('db_connection.php');


// -- Constantes
define('COULEUR_SECONDAIRE', '#049B7F');

// Récupération des informations générales de l'offre
$requete = $dbh->prepare("SELECT * FROM pact._offre WHERE identifiant_o = 'OFFRE-$numOffre'");
$requete->execute();
$informationsOffre = $requete->fetchAll();
//print_r($informationsOffre);

// Récupération de l'adresse de l'offre
$requete = $dbh->prepare("SELECT * FROM pact._adresse WHERE identifiant_adr = (SELECT identifiant_adr FROM pact._offre WHERE identifiant_o = 'OFFRE-$numOffre')");
$requete->execute();
$adresseOffre = $requete->fetchAll();
//print_r($adresseOffre);

//Récupération des informations du compte de l'offre
$requete = $dbh->prepare("SELECT * FROM pact._compte WHERE code_c = (SELECT code_cp FROM pact._offre WHERE identifiant_o = 'OFFRE-$numOffre')");
$requete->execute();
$compteOffre = $requete->fetchAll();
//print_r($compteOffre);

// Récupération des accès PMR
$requete = $dbh->prepare("SELECT * FROM pact._acces WHERE identifiant_o = 'OFFRE-$numOffre'");
$requete->execute();
$accesPMROffre = $requete->fetchAll();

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
    <form method="POSt" action="Creation_offre5.php" enctype="multipart/form-data">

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

        <!-- Affichage des erreurs -->
       

        <!-- Formulaire -->
        <div id="formulaire4">
        <section class="bloc">
        <h4>Horaires :</h4>
        <div id="lundi">
                <div class="row-res">
                    <!-- Lundi Toggle Switch -->
                    <label class="switch">
                        <input type="checkbox" id="lundi-toggle" name="lundi-toggle">
                        <span class="slider"></span>
                    </label>
                    <p class="hor-label">Lundi</p>
                    <div class="colume-hor">

                        <!-- Matin  -->
                        <div class="radio-group1 matin-time" style="display: none;">
                            <input type="radio" id="matin" value="matin">
                            <label class="ms-label" for="matin">Matin</label>
                            <div class="time-input">
                                <input class="temps" type="time" id="lundi-ouverture" name="lundi-ouverture" placeholder="Heure d'ouverture">
                                <span>|</span>
                                <input type="time" id="lundi-fermeture" name="lundi-fermeture" placeholder="Heure de fermeture">
                            </div>
                        </div>
                        
                        <!-- Soir  -->
                        <div class="radio-group1 soir-time" style="display: none;">
                            <input type="radio" id="soir" value="soir">
                            <label class="ms-label" for="soir">Soir</label>
                            <div class="time-input">
                                <input class="temps" type="time" id="lundi-soir-ouverture" name="lundi-soir-ouverture" placeholder="Heure d'ouverture">
                                <span>|</span>
                                <input type="time" id="lundi-soir-fermeture" name="lundi-soir-fermeture" placeholder="Heure de fermeture">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <!-- Mardi -->

        <?php
        $mardiChecked = isset($_POST['mardi-toggle']) ? $_POST['mardi-toggle'] : 'off';
        ?>

            <div id="mardi">
            <div class="row-res">
                <label class="switch">
                    <!-- Set checkbox as checked or unchecked based on PHP -->
                    <input type="checkbox" id="mardi-toggle" <?php echo ($mardiChecked === 'on') ? 'checked' : ''; ?>>
                    <span class="slider"></span>
                </label>
                <p class="hor-label">Mardi</p>

                <div class="colume-hor">
                    <!-- Matin Time Slot -->
                    <div class="radio-group1 matin-time" style="display: <?php echo ($mardiChecked === 'on') ? 'flex' : 'none'; ?>;">
                        <input type="radio" id="mardi-matin" value="matin">
                        <label class="ms-label" for="mardi-matin">Matin</label>
                        <div class="time-input">
                            <input class="temps" type="time" id="mardi-ouverture" name="mardi-ouverture" placeholder="Heure d'ouverture">
                            <span>|</span>
                            <input type="time" id="mardi-fermeture" name="mardi-fermeture" placeholder="Heure de fermeture">
                        </div>
                    </div>

                    <!-- Soir Time Slot -->
                    <div class="radio-group1 soir-time" style="display: <?php echo ($mardiChecked === 'on') ? 'flex' : 'none'; ?>;">
                        <input type="radio" id="mardi-soir" value="soir">
                        <label class="ms-label" for="mardi-soir">Soir</label>
                        <div class="time-input">
                            <input class="temps" type="time" id="mardi-soir-ouverture" name="mardi-soir-ouverture" placeholder="Heure d'ouverture">
                            <span>|</span>
                            <input type="time" id="mardi-soir-fermeture" name="mardi-soir-fermeture" placeholder="Heure de fermeture">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mercredi -->

        <?php
        $mardiChecked = isset($_POST['mercredi-toggle']) ? $_POST['mercredi-toggle'] : 'off';
        ?>

            <div id="mercredi">
            <div class="row-res">
                <label class="switch">
                    <!-- Set checkbox as checked or unchecked based on PHP -->
                    <input type="checkbox" id="mercredi-toggle" <?php echo ($mardiChecked === 'on') ? 'checked' : ''; ?>>
                    <span class="slider"></span>
                </label>
                <p class="hor-label">Mercredi</p>

                <div class=".colume-hor1">
                    <!-- Matin Time Slot -->
                    <div class="radio-group1 matin-time" style="display: <?php echo ($mardiChecked === 'on') ? 'flex' : 'none'; ?>;">
                        <input type="radio" id="mercredi-matin" value="matin">
                        <label class="ms-label" for="mercredi-matin">Matin</label>
                        <div class="time-input">
                            <input class="temps" type="time" id="mercredi-ouverture" name="mercredi-ouverture" placeholder="Heure d'ouverture">
                            <span>|</span>
                            <input type="time" id="mercredi-fermeture" name="mercredi-fermeture" placeholder="Heure de fermeture">
                        </div>
                    </div>

                    <!-- Soir Time Slot -->
                    <div class="radio-group1 soir-time" style="display: <?php echo ($mardiChecked === 'on') ? 'flex' : 'none'; ?>;">
                        <input type="radio" id="mercredi-soir" value="soir">
                        <label class="ms-label" for="mercredi-soir">Soir</label>
                        <div class="time-input">
                            <input class="temps" type="time" id="mercredi-soir-ouverture" name="mercredi-soir-ouverture" placeholder="Heure d'ouverture">
                            <span>|</span>
                            <input type="time" id="mercredi-soir-fermeture" name="mercredi-soir-fermeture" placeholder="Heure de fermeture">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jeudi -->
        <?php
        $mardiChecked = isset($_POST['jeudi-toggle']) ? $_POST['jeudi-toggle'] : 'off';
        ?>

            <div id="jeudi">
            <div class="row-res">
                <label class="switch">
                    <!-- Set checkbox as checked or unchecked based on PHP -->
                    <input type="checkbox" id="jeudi-toggle" <?php echo ($mardiChecked === 'on') ? 'checked' : ''; ?>>
                    <span class="slider"></span>
                </label>
                <p class="hor-label">Jeudi</p>

                <div class="colume-hor2">
                    <!-- Matin Time Slot -->
                    <div class="radio-group1 matin-time" style="display: <?php echo ($mardiChecked === 'on') ? 'flex' : 'none'; ?>;">
                        <input type="radio" id="jeudi-matin" value="matin">
                        <label class="ms-label" for="jeudi-matin">Matin</label>
                        <div class="time-input">
                            <input class="temps" type="time" id="jeudi-ouverture" name="jeudi-ouverture" placeholder="Heure d'ouverture">
                            <span>|</span>
                            <input type="time" id="jeudi-fermeture" name="jeudi-fermeture" placeholder="Heure de fermeture">
                        </div>
                    </div>

                    <!-- Soir Time Slot -->
                    <div class="radio-group1 soir-time" style="display: <?php echo ($mardiChecked === 'on') ? 'flex' : 'none'; ?>;">
                        <input type="radio" id="jeudi-soir" value="soir">
                        <label class="ms-label" for="jeudi-soir">Soir</label>
                        <div class="time-input">
                            <input class="temps" type="time" id="jeudi-soir-ouverture" name="jeudi-soir-ouverture" placeholder="Heure d'ouverture">
                            <span>|</span>
                            <input type="time" id="jeudi-soir-fermeture" name="jeudi-soir-fermeture" placeholder="Heure de fermeture">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vendredi -->
        <?php
        $mardiChecked = isset($_POST['vendredi-toggle']) ? $_POST['vendredi-toggle'] : 'off';
        ?>

            <div id="vendredi">
            <div class="row-res">
                <label class="switch">
                    <!-- Set checkbox as checked or unchecked based on PHP -->
                    <input type="checkbox" id="vendredi-toggle" <?php echo ($mardiChecked === 'on') ? 'checked' : ''; ?>>
                    <span class="slider"></span>
                </label>
                <p class="hor-label">vendredi</p>

                <div class="colume-hor3">
                    <!-- Matin Time Slot -->
                    <div class="radio-group1 matin-time" style="display: <?php echo ($mardiChecked === 'on') ? 'flex' : 'none'; ?>;">
                        <input type="radio" id="vendredi-matin" value="matin">
                        <label class="ms-label" for="vendredi-matin">Matin</label>
                        <div class="time-input">
                            <input class="temps" type="time" id="vendredi-ouverture" name="vendredi-ouverture" placeholder="Heure d'ouverture">
                            <span>|</span>
                            <input type="time" id="vendredi-fermeture" name="vendredi-fermeture" placeholder="Heure de fermeture">
                        </div>
                    </div>

                    <!-- Soir Time Slot -->
                    <div class="radio-group1 soir-time" style="display: <?php echo ($mardiChecked === 'on') ? 'flex' : 'none'; ?>;">
                        <input type="radio" id="vendredi-soir" value="soir">
                        <label class="ms-label" for="vendredi-soir">Soir</label>
                        <div class="time-input">
                            <input class="temps" type="time" id="vendredi-soir-ouverture" name="vendredi-soir-ouverture" placeholder="Heure d'ouverture">
                            <span>|</span>
                            <input type="time" id="vendredi-soir-fermeture" name="vendredi-soir-fermeture" placeholder="Heure de fermeture">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Samedi -->
        <?php
        $mardiChecked = isset($_POST['samedi-toggle']) ? $_POST['samedi-toggle'] : 'off';
        ?>

            <div id="samedi">
            <div class="row-res">
                <label class="switch">
                    <!-- Set checkbox as checked or unchecked based on PHP -->
                    <input type="checkbox" id="samedi-toggle" <?php echo ($mardiChecked === 'on') ? 'checked' : ''; ?>>
                    <span class="slider"></span>
                </label>
                <p class="hor-label">Samedi</p>

                <div class="colume-hor4">
                    <!-- Matin Time Slot -->
                    <div class="radio-group1 matin-time" style="display: <?php echo ($mardiChecked === 'on') ? 'flex' : 'none'; ?>;">
                        <input type="radio" id="samedi-matin" value="matin">
                        <label class="ms-label" for="samedi-matin">Matin</label>
                        <div class="time-input">
                            <input class="temps" type="time" id="samedi-ouverture" name="samedi-ouverture" placeholder="Heure d'ouverture">
                            <span>|</span>
                            <input type="time" id="samedi-fermeture" name="samedi-fermeture" placeholder="Heure de fermeture">
                        </div>
                    </div>

                    <!-- Soir Time Slot -->
                    <div class="radio-group1 soir-time" style="display: <?php echo ($mardiChecked === 'on') ? 'flex' : 'none'; ?>;">
                        <input type="radio" id="samedi-soir" value="soir">
                        <label class="ms-label" for="samedi-soir">Soir</label>
                        <div class="time-input">
                            <input class="temps" type="time" id="samedi-soir-ouverture" name="samedi-soir-ouverture" placeholder="Heure d'ouverture">
                            <span>|</span>
                            <input type="time" id="samedi-soir-fermeture" name="samedi-soir-fermeture" placeholder="Heure de fermeture">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        

        <!-- Dimanche -->
        <?php
        $mardiChecked = isset($_POST['dimanche-toggle']) ? $_POST['dimanche-toggle'] : 'off';
        ?>

            <div id="dimanche">
            <div class="row-res">
                <label class="switch">
                    <!-- Set checkbox as checked or unchecked based on PHP -->
                    <input type="checkbox" id="dimanche-toggle" <?php echo ($mardiChecked === 'on') ? 'checked' : ''; ?>>
                    <span class="slider"></span>
                </label>
                <p class="hor-label">Dimanche</p>

                <div class="colume-hor5">
                    <!-- Matin Time Slot -->
                    <div class="radio-group1 matin-time" style="display: <?php echo ($mardiChecked === 'on') ? 'flex' : 'none'; ?>;">
                        <input type="radio" id="dimanche-matin" value="matin">
                        <label class="ms-label" for="dimanche-matin">Matin</label>
                        <div class="time-input">
                            <input class="temps" type="time" id="dimanche-ouverture" name="dimanche-ouverture" placeholder="Heure d'ouverture">
                            <span>|</span>
                            <input type="time" id="dimanche-fermeture" name="dimanche-fermeture" placeholder="Heure de fermeture">
                        </div>
                    </div>

                    <!-- Soir Time Slot -->
                    <div class="radio-group1 soir-time" style="display: <?php echo ($mardiChecked === 'on') ? 'flex' : 'none'; ?>;">
                        <input type="radio" id="dimanche-soir" value="soir">
                        <label class="ms-label" for="dimanche-soir">Soir</label>
                        <div class="time-input">
                            <input class="temps" type="time" id="dimanche-soir-ouverture" name="dimanche-soir-ouverture" placeholder="Heure d'ouverture">
                            <span>|</span>
                            <input type="time" id="dimanche-soir-fermeture" name="dimanche-soir-fermeture" placeholder="Heure de fermeture">
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </section>
</div>

        <div class="conteneur-prix">
        
                <label for="prix-min" class="etiquette-prix">Prix :</label>
                <div class="champs-prix">
                    <div class="conteneur-champ">
                        <input type="number" id="prix-min" placeholder="Min*" required>
                    </div>
                    <span class="texte-a">à</span>
                    <div class="conteneur-champ">
                        <input type="number" id="prix-max" placeholder="Max*" required>
                    </div>
                </div>
            </div> 
        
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

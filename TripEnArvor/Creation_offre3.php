<?php
session_start();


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
    <form method="POSt" action="Creation_offre4.php" enctype="multipart/form-data">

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
                <div class="circle active">3</div>
                <div class="active-text">Coordonnées</div>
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
            <div id="formulaire3">
                <section class="bloc"> <!--Emplacement et coordonnées-->
                            <h4>Emplacement et coordonnées</h4>
                                <div>
                                    <div class="row-res">
                                    <img src="images/localisateur.png" alt="localisation">
                                    <input type="text" id="codePostal" name="codePostal"   placeholder="Code postal" value="<?php echo $adresseOffre[0]['codepostal'] ?>">
                                    <input type="text" id="ville" name="ville" placeholder="Ville"  value="<?php echo $adresseOffre[0]['ville'] ?>">
                                    <input type="text" id="numRue" name="numRue"  placeholder="Num. rue"  value="<?php echo $adresseOffre[0]['numrue'] ?>" placeholder="Num. rue">     
                                    <input type="text" id="nomRue" name="nomRue" placeholder="Nom de la rue" value="<?php echo $adresseOffre[0]['nomrue'] ?>"placeholder="Nom de la rue"> 
                                    </div>
                                    <br>
                                    <div id="zoneCompAdr">
                                        <input type="text" id="complementAdr" name="complementAdr"  placeholder="Complément d'adresse"  value="<?php echo $adresseOffre[0]['complementadr'] ?>">
                                    </div>
                                </div>
                                <div class="row-res">
                                    <img src="images/email.png" alt="email">
                                    <input type="text" id="email" name="email"  placeholder="Adresse mail" value="<?php echo $compteOffre[0]['email_c'] ?>">
                                </div>
                                <div class="row-res">
                                    <img src="images/web.png" alt="site web">
                                    <input type="text" id="siteWeb" name="siteWeb"  placeholder="Lien vers site web" value="<?php echo $informationsOffre[0]['siteweb'] ?>">
                                </div>
                                <div class="row-res">
                                    <img src="images/telephone.png" alt="telephone">
                                    <input type="text" id="telephone" name="telephone"  placeholder="Numéro de téléphone" value="<?php echo $informationsOffre[0]['coordtel_o'] ?>">
                                </div>
                        </section>
                    </div>        
            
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

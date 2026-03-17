<?php
    session_start();
    //print_r($_SESSION);

    require_once('db_connection.php');

    $identifiant=$_SESSION['identifiant'];


    // Constantes
    define('COULEUR_SECONDAIRE', '#049B7F');

/*     $sessions_to_print = [
        'titre', 'type_offre', 'option_offre', 'datePulie', 'duree_Vis', 'categorie', 
        'cuisine', 'repas', 'duree_ac', 'age_limite_ac', 'duree_sp', 'age_limite_sp', 
        'duree_visite', 'visite_guidee', 'langues_visite', 'resume', 'description', 
        'acces_pmr', 'pmr_access', 'codePostal', 'ville', 'numRue', 'nomRue', 
        'complementAdr', 'email', 'siteWeb', 'telephone', 'lundi', 'lundi_ouverture', 
        'lundi_fermeture', 'lundi_soir_ouverture', 'lundi_soir_fermeture', 'mardi', 
        'mardi_ouverture', 'mardi_fermeture', 'mardi_soir_ouverture', 'mardi_soir_fermeture', 
        'mercredi', 'mercredi_ouverture', 'mercredi_fermeture', 'mercredi_soir_ouverture', 
        'mercredi_soir_fermeture', 'jeudi', 'jeudi_ouverture', 'jeudi_fermeture', 
        'jeudi_soir_ouverture', 'jeudi_soir_fermeture', 'vendredi', 'vendredi_ouverture', 
        'vendredi_fermeture', 'vendredi_soir_ouverture', 'vendredi_soir_fermeture', 
        'samedi', 'samedi_ouverture', 'samedi_fermeture', 'samedi_soir_ouverture', 
        'samedi_soir_fermeture', 'dimanche', 'dimanche_ouverture', 'dimanche_fermeture', 
        'dimanche_soir_ouverture', 'dimanche_soir_fermeture', 'prix_min', 'prix_max'
    ]; */


    // Récupération des données de la session

    // recherche denominationSociale en $_SESSION['identifiant']

        function get_denomination($identifiant){
            global $dbh;
            $stmt = $dbh->prepare("SELECT denomination FROM pact._comptepro WHERE _comptepro.code_cp = '$identifiant'");
            $stmt->execute();
            $result = $stmt->fetch();
            return $result['denomination'];
        }

        
        $denominationSociale = get_denomination($identifiant); 
        $titre = $_SESSION['titre'];
        $type_offre = $_SESSION['type_offre'];
        $option_offre = $_SESSION['option_offre'];
        $datePulie = $_SESSION['datePulie'];
        $duree_Vis = $_SESSION['duree_Vis'];
        $categorie = $_SESSION['categorie'];
        $cuisine = $_SESSION['cuisine'];
        $repas = $_SESSION['repas'];
        $duree_ac = $_SESSION['duree_ac'];
        $age_limite_ac = $_SESSION['age_limite_ac'];
        $duree_sp = $_SESSION['duree_sp'];
        $age_limite_sp = $_SESSION['age_limite_sp'];
        $duree_visite = $_SESSION['duree_visite'];
        $visite_guidee = $_SESSION['visite_guidee'];
        $langues_visite = $_SESSION['langues_visite'];
        $resume = $_SESSION['resume'];
        $description = $_SESSION['description'];
        $acces_pmr = $_SESSION['acces_pmr'];
        $pmr_access = $_SESSION['pmr_access'];
        $codePostal = $_SESSION['codePostal'];
        $ville = $_SESSION['ville'];
        $numRue = $_SESSION['numRue'];
        $nomRue = $_SESSION['nomRue'];
        $complementAdr = $_SESSION['complementAdr'];
        $email = $_SESSION['email'];
        $siteWeb = $_SESSION['siteWeb'];
        $telephone = $_SESSION['telephone'];
        $lundi = $_SESSION['lundi'];
        $lundi_ouverture = $_SESSION['lundi_ouverture'];
        $lundi_fermeture = $_SESSION['lundi_fermeture'];
        $lundi_soir_ouverture = $_SESSION['lundi_soir_ouverture'];
        $lundi_soir_fermeture = $_SESSION['lundi_soir_fermeture'];
        $mardi = $_SESSION['mardi'];
        $mardi_ouverture = $_SESSION['mardi_ouverture'];
        $mardi_fermeture = $_SESSION['mardi_fermeture'];
        $mardi_soir_ouverture = $_SESSION['mardi_soir_ouverture'];
        $mardi_soir_fermeture = $_SESSION['mardi_soir_fermeture'];
        $mercredi = $_SESSION['mercredi'];
        $mercredi_ouverture = $_SESSION['mercredi_ouverture'];
        $mercredi_fermeture = $_SESSION['mercredi_fermeture'];
        $mercredi_soir_ouverture = $_SESSION['mercredi_soir_ouverture'];
        $mercredi_soir_fermeture = $_SESSION['mercredi_soir_fermeture'];
        $jeudi = $_SESSION['jeudi'];
        $jeudi_ouverture = $_SESSION['jeudi_ouverture'];
        $jeudi_fermeture = $_SESSION['jeudi_fermeture'];
        $jeudi_soir_ouverture = $_SESSION['jeudi_soir_ouverture'];
        $jeudi_soir_fermeture = $_SESSION['jeudi_soir_fermeture'];
        $vendredi = $_SESSION['vendredi'];
        $vendredi_ouverture = $_SESSION['vendredi_ouverture'];
        $vendredi_fermeture = $_SESSION['vendredi_fermeture'];
        $vendredi_soir_ouverture = $_SESSION['vendredi_soir_ouverture'];
        $vendredi_soir_fermeture = $_SESSION['vendredi_soir_fermeture'];
        $samedi = $_SESSION['samedi'];
        $samedi_ouverture = $_SESSION['samedi_ouverture'];
        $samedi_fermeture = $_SESSION['samedi_fermeture'];
        $samedi_soir_ouverture = $_SESSION['samedi_soir_ouverture'];
        $samedi_soir_fermeture = $_SESSION['samedi_soir_fermeture'];
        $dimanche = $_SESSION['dimanche'];
        $dimanche_ouverture = $_SESSION['dimanche_ouverture'];
        $dimanche_fermeture = $_SESSION['dimanche_fermeture'];
        $dimanche_soir_ouverture = $_SESSION['dimanche_soir_ouverture'];
        $dimanche_soir_fermeture = $_SESSION['dimanche_soir_fermeture'];
        $prix_min = $_SESSION['prix_min'];
        $code_cp = $_SESSION['identifiant'];
        $gammePrix = '€';

           
        $prestation_nom = $_SESSION['prestation_name'];
        $prestation_description = $_SESSION['prestation_description'];

        $nb_attraction = $_SESSION['nb_attraction'];
        $attraction_nom = $_SESSION['attraction_nom'];



    //$note,$nombreAvis
    //enligne//$dateModif//$nbBlackList///code_CP


    // on va mettre les valeurs de alaUne et enRelief en fonction de l'option choisie

    if($option_offre == "a la une"){
        $aLaUne = 'true';
        $enRelief = 'false';
    }
    else{
        $aLaUne = 'false';
        $enRelief = 'true';
    }

    function insert_offre_restaurant($denominationSociale,$titre,$resume,$description,$telephone,$email,$siteWeb,$note,$nombreAvis
        ,$prix_min,$aLaUne,$enRelief,$enligne,$datePulie,$dateModif,$nbBlackList,$code_cp,$typeOffre,
        $gammePrix,$ville,$codePostal,$numRue,$nomRue,$complementAdr){
        
        $codepostal = (int)$codePostal;
        $numrue = (int)$numRue;

        global $dbh;
        $req = $dbh->prepare("SET SCHEMA 'pact'");
        $req->execute();

        $req = $dbh->prepare("INSERT INTO pact.offreRestaurant (denominationpro_O, titre, resume, description, coordTel_O, email_O, siteWeb, note, nombreAvis, 
        tarifsMin, alaUne, enRelief, enligne, datePubli, dateModif, nbBlackList, code_CP, typeOffre, gammePrix, ville, codePostal, numRue, nomRue, complementAdr)

         VALUES ('$denominationSociale', '$titre', '$resume', '$description', '$telephone', '$email', '$siteWeb', $note, $nombreAvis, $prix_min, '$aLaUne', 
         '$enRelief', $enligne, '$datePulie', '$dateModif', $nbBlackList, '$code_cp', '$typeOffre', '$gammePrix',
          '$ville', $codepostal, $numrue, '$nomRue', '$complementAdr')");
        $req->execute();
    }

    function insert_offre_Visite($denominationSociale,$titre,$resume,$description,$telephone,$email,
        $siteWeb,$note,$nombreAvis,$prix_min,$aLaUne,$enRelief,$enligne,$datePulie,$dateModif,$nbBlackList,
        $code_cp,$typeOffre,$duree_visite,$visite_guidee,$ville,$codePostal,$numRue,$nomRue,$complementAdr){

        $codepostal = (int)$codePostal;
        $numrue = (int)$numRue;

        global $dbh;
        $req = $dbh->prepare("SET SCHEMA 'pact'");
        $req->execute();

        $req = $dbh->prepare("INSERT INTO pact.offreVisite (denominationPro_O, titre, resume, description, coordTel_O, email_O, siteWeb,
         note, nombreAvis, tarifsMin, alaUne, enRelief, enligne, datePubli, dateModif, nbBlackList, code_CP, typeOffre, duree_Vis, guidee, ville,
          codePostal, numRue, nomRue, complementAdr)
        VALUES ('$denominationSociale', '$titre', '$resume', '$description', '$telephone', '$email', '$siteWeb', $note, $nombreAvis, $prix_min, 
        '$aLaUne', '$enRelief', $enligne, '$datePulie', '$dateModif', $nbBlackList,'$code_cp', '$typeOffre', '$duree_visite', $visite_guidee, 
        '$ville', $codepostal, $numrue, '$nomRue', '$complementAdr')");
        $req->execute();
    }

    function insert_offre_parc($denominationSociale,$titre,$resume,$description,$telephone,$email,$siteWeb,$note,$nombreAvis,
            $prix_min,$aLaUne,$enRelief,$enligne,$datePulie,$dateModif,$nbBlackList,$code_cp,$typeOffre,$nb_attraction,$ville
            ,$codePostal,$numRue,$nomRue,$complementAdr){
        $codepostal = (int)$codePostal;
        $numrue = (int)$numRue;

        global $dbh;
        $req = $dbh->prepare("SET SCHEMA 'pact'");
        $req->execute();

        $req = $dbh->prepare("INSERT INTO pact.offreParc (denominationPro_O, titre, resume, description, coordTel_O, email_O, 
        siteWeb, note, nombreAvis, tarifsMin, alaUne, enRelief, enligne, datePubli, dateModif, nbBlackList, code_CP, typeOffre, 
        nbAttraction, ville, codePostal, numRue, nomRue, complementAdr)
        VALUES ('$denominationSociale', '$titre', '$resume', '$description', '$telephone', '$email', '$siteWeb', $note, $nombreAvis, $prix_min, 
        '$aLaUne', '$enRelief', $enligne, '$datePulie', '$dateModif', $nbBlackList, '$code_cp', '$typeOffre',
         $nb_attraction, '$ville', $codepostal, $numrue, '$nomRue', '$complementAdr')");
        $req->execute();
    }

    function insert_offre_spectacle($denominationSociale,$titre,$resume,$description,$telephone,$email,
            $siteWeb,$note,$nombreAvis,$prix_min,$aLaUne,$enRelief,$enligne,$datePulie,$dateModif,$nbBlackList,$code_cp,
            $typeOffre,$duree_sp,$age_limite_sp,$ville,$codePostal,$numRue,$nomRue,$complementAdr){
        $codepostal = (int)$codePostal;
        $numrue = (int)$numRue;

        global $dbh;
        $req = $dbh->prepare("SET SCHEMA 'pact'");
        $req->execute();

        $req = $dbh->prepare("INSERT INTO pact.offreSpectacle (denominationPro_O, titre, resume, description, coordTel_O, email_O, 
        siteWeb, note, nombreAvis, tarifsMin, alaUne, enRelief, enligne, datePubli, dateModif, nbBlackList, code_CP, 
        typeOffre, duree_S, capaciteAccueil, ville, codePostal, numRue, nomRue, complementAdr)

        VALUES ('$denominationSociale', '$titre', '$resume', '$description', '$telephone', '$email', '$siteWeb', $note,
         $nombreAvis, $prix_min, '$aLaUne', '$enRelief', $enligne, '$datePulie', '$dateModif', $nbBlackList, '$code_cp', 
         '$typeOffre', '$duree_sp', '$age_limite_sp', '$ville', $codepostal, $numrue, '$nomRue', '$complementAdr')");
        $req->execute();

    }

    function insert_offre_activite($denominationSociale,$titre,$resume,$description,$telephone,$email,$siteWeb,
            $note,$nombreAvis,$prix_min,$aLaUne,$enRelief,$enligne,$datePulie,$dateModif,$nbBlackList,$code_cp,$typeOffre,
            $duree_ac,$age_limite_ac,$ville,$codePostal,$numRue,$nomRue,$complementAdr){

        $codepostal = (int)$codePostal;
        $numrue = (int)$numRue;

        global $dbh;
        $req = $dbh->prepare("SET SCHEMA 'pact'");
        $req->execute();

        $req = $dbh->prepare("INSERT INTO pact.offreActivite (denominationPro_O, titre, resume, description,
         coordTel_O, email_O, siteWeb, note, nombreAvis, tarifsMin, alaUne, enRelief, enligne, datePubli, 
         dateModif, nbBlackList, code_CP, typeOffre, duree_Act, 
        ageRequis_Act, ville, codePostal, numRue, nomRue, complementAdr)

        VALUES ('$denominationSociale', '$titre', '$resume', '$description', '$telephone', '$email', '$siteWeb', 
        $note, $nombreAvis, $prix_min, '$aLaUne', '$enRelief', $enligne, '$datePulie', '$dateModif', $nbBlackList, 
        '$code_cp', '$typeOffre', '$duree_ac', '$age_limite_ac', '$ville', $codepostal, $numrue, '$nomRue', '$complementAdr')");
        $req->execute();
    }

       
    if(!isset($_POST['submit']))
    {
      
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

    <form method="POST" action="" enctype="multipart/form-data">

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
            <div class="circle-fini">
                    <img src="./images/SVG.png" alt="Étape active">
                </div>
                <div class="active-text">Horaires et prix</div>
                <div class="line1"></div>
            </div>
            <div class="etape">
                <div class="circle active">5</div>
                <div class="active-text">Confirmation</div>
                
            </div>
        </div>
    </div>

        <!-- Formulaire -->

        <section class="section_pg5"> <!--Infos générales de l'pact.offrerestaurant-->
                <article>
                    <div class="cat_pg5">
                        
                        <h4>
                            <?php
                                $categorie = $_SESSION['categorie'];
                                echo $categorie;
                            ?>
                            
                        </h4>    
                    </div>

                    <div class="row_pg5">
                        <!-- Left Section: Title and Denomination Sociale -->
                        <div class="left-section">
                            <h2>
                                <?php 
                                    $titre = $_SESSION['titre'];
                                    echo htmlspecialchars($titre);
                                ?>
                            </h2>
                            <p class="text_pg5">
                                <?php 
                                    
                                    echo $denominationSociale;
                                ?>
                            </p>
                        </div>

                        <!-- Right Section: Cuisine -->
                        <div class="right-section">
                            <p>
                                <?php
                                    if ($categorie == "Restaurant") {
                                        $cuisine = $_SESSION['cuisine'];
                                        echo implode(", ", $cuisine);
                                    } else {
                                        echo "";
                                    }
                                ?>
                            </p>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="contact-item">
                            <img src="images/localisateur.png" alt="localisateur" class="logo">
                            <p>
                                <?php 
                                    echo $_SESSION['numRue'] . " " . $_SESSION['nomRue'] . " " . $_SESSION['complementAdr'] . ", " . $_SESSION['codePostal'] . " " . $_SESSION['ville'];
                                ?>
                            </p>
                        </div>


                    <div class="contact-row">
                    
                        <!-- Phone -->
                        <div class="contact-item">
                            <img src="images/telephone.png" alt="telephone" class="logo">
                            <p>
                                <u>
                                    <a href="tel:<?php echo $_SESSION['telephone']; ?>" class="link">
                                        <?php echo $_SESSION['telephone']; ?>
                                    </a>
                                </u>
                            </p>
                        </div>

                        <!-- Email -->
                        <div class="contact-item">
                            <img src="images/email.png" alt="email" class="logo">
                            <p>
                            <u>
                                <a href="mailto:<?php echo $email; ?>" class="link"><?php echo $email; ?></a>
                            </u>
                            </p>
                        </div>

                        <!-- Website -->
                        <div class="contact-item">
                            <img src="images/web.png" alt="web" class="logo">
                            <p>
                                <u>
                                    <a href="<?php echo $_SESSION['siteWeb']; ?>" class="link">
                                        Site Web
                                    </a>
                                </u>
                            </p>
                        </div>
                    </div>


                </article>


                
                <article id="images-apercu">
                    <div class="slide-container">
                        <?php

                        if (isset($_SESSION['uploaded_images']) && !empty($_SESSION['uploaded_images'])) {
                            $counter = 1; // Counter for generating dots and slide indices

                            // Loop through uploaded images in session and generate slides
                            foreach ($_SESSION['uploaded_images'] as $imagePath) {
                                echo "
                                    <div class='custom-slider fade'>
                                        <img class='slide-img' src='{$imagePath}' alt='Uploaded Image {$counter}'>
                                    </div>
                                ";
                                $counter++;
                            }
                        } else {
                            ?>
                            <h3 id="noImage">Aucune image d'illustration</h3>
                            <?php
                        }
                        ?>

                        <!-- Navigation Arrows -->
                        <a class="prev" onclick="plusSlides(-1)"><</a>
                        <a class="next" onclick="plusSlides(1)">></a>
                        <br>

                        <!-- Slide Dots -->
                        <div class="slide-dot">
                            <?php
                            if (isset($_SESSION['uploaded_images']) && !empty($_SESSION['uploaded_images'])) {
                                for ($i = 1; $i <= count($_SESSION['uploaded_images']); $i++) {
                                    echo "<span class='dot' onclick='currentSlide({$i})'></span>";
                                }
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Include your slider script -->
                    <script src="slider.js"></script>
                </article>



                <article >
                    
                    <p class="res_des_pg5 top_pg5"> <?php echo $_SESSION['resume']; ?></p>
                    <br>
                    
                    <p class="res_des_pg5"><?php echo $_SESSION['description']; ?></p>
                </article>

        </section>

            <div>
                <section class="bloc_pg5"> <!--Emplacement et coordonnées-->
                    <div>
                        <h4>Emplacement et coordonnées</h4>
                        
                    </div>
                    <?php
                    
                    $adresseGPS = $_SESSION['numRue'] . " + " . $_SESSION['nomRue'] . " + " . $_SESSION['ville'] . " + " . $_SESSION['codePostal'];
                    ?>

                    <iframe src="https://maps.google.com/maps?&q=<?php echo $adresseGPS ?>&output=embed" width="1151" height="341" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <!-- Address -->
                    <div class="contact-item">
                            <img src="images/localisateur.png" alt="localisateur" class="logo">
                            <p>
                                <?php 
                                    echo $_SESSION['numRue'] . " " . $_SESSION['nomRue'] . " " . $_SESSION['complementAdr'] . ", " . $_SESSION['codePostal'] . " " . $_SESSION['ville'];
                                ?>
                            </p>
                        </div>


                    <div class="contact-row">
                    
                        <!-- Phone -->
                        <div class="contact-item">
                            <img src="images/telephone.png" alt="telephone" class="logo">
                            <p>
                                <u>
                                    <a href="tel:<?php echo $_SESSION['telephone']; ?>" class="link">
                                        <?php echo $_SESSION['telephone']; ?>
                                    </a>
                                </u>
                            </p>
                        </div>

                        <!-- Email -->
                        <div class="contact-item">
                            <img src="images/email.png" alt="email" class="logo">
                            <p>
                                <u>
                                    <a href="mailto:<?php echo $email; ?>" class="link">Email</a>
                                </u>
                            </p>
                        </div>

                        <!-- Website -->
                        <div class="contact-item">
                            <img src="images/web.png" alt="web" class="logo">
                            <p>
                                <u>
                                    <a href="<?php echo $_SESSION['siteWeb']; ?>" class="link">
                                        Site Web
                                    </a>
                                </u>
                            </p>
                        </div>
                    </div>

                </section>

            <div class="container_page5">

                <section class="petit-bloc_pg5"> <!--Détails-->
                    <div>
                        <h4>Détails</h4>
                        <br>
                    </div>
                    <div id="details_pg5">

                        <div class="ensemble_pg5">
                            <h3>Prix</h3>
                            
                            <p><?php echo $_SESSION['prix_min']?> €</p>
                        </div>

                        <div class="ensemble_pg5">
                            <?php
                                if($categorie == "Restaurant"){
                                    echo "<h3>Cuisine :</h3>";
                                    $cuisine = $_SESSION['cuisine'];

                                    ?>
                                    <p><?php echo implode(", ", $cuisine); ?></p>

                                <?php
                                    
                                }
                                if($categorie == "Activite"){
                                    echo "<h3>Durée de l’activité :</h3>";
                                    $duree_ac = $_SESSION['duree_ac'];

                                    ?>
                                    <p> <?php print_r($duree_ac); ?></p>

                                    <?php
                                }

                                if($categorie == "Spectacles"){
                                    echo "<h3>Durée du spectacle :</h3>";
                                    $duree_sp = $_SESSION['duree_sp'];

                                    
                                    ?>
                                    <p> <?php print_r($duree_sp); ?></p>
                                    
                                    <?php
                                }

                                if($categorie == "Visite"){
                                    echo "<h3>Durée de la visite :</h3>";
                                    $duree_visite = $_SESSION['duree_visite'];
                                    
                                    ?>
                                    <p> <?php print_r($duree_visite); ?></p>

                                    <?php
                                }

                                if ($categorie == "Parc d'attractions") 
                                {
                                        echo "<h3>Plan du parc :</h3>";
                                        ?>
                                        <div class="parc-plans">
                                        <?php
                                        // Check if images are uploaded and stored in the session
                                        if (isset($_SESSION['uploaded_images_parc']) && !empty($_SESSION['uploaded_images_parc'])) {
                                            foreach ($_SESSION['uploaded_images_parc'] as $imagePath) {
                                                // Display images inside div with small size
                                                echo "<div class='parc-image-container'>";
                                                echo "<img src='" . htmlspecialchars($imagePath) . "' alt='Parc Plan' class='parc-image'>";
                                                echo "</div>";
                                            }
                                        } 
                                        ?>
                                        
                                        </div>
                                        <?php
                                    }
                                    ?>   
                        </div>

                        <div class="ensemble_pg5">
                            <?php
                                if($categorie == "Restaurant"){
                                    echo "<h3>Repas :</h3>";
                                    $repas = $_SESSION['repas'];

                                    ?>
                                    <p><?php
                                    echo implode(", ", $repas); ?></p>

                                <?php
                                }

                                if($categorie == "Activite"){
                                    echo "<h3>Age limite :</h3>";
                                    $age_limite_ac = $_SESSION['age_limite_ac'];

                                    ?>
                                    <p><?php print_r($age_limite_ac); ?></p>
                                    
                                    <?php
                                }

                                if($categorie == "Spectacles"){
                                    echo "<h3>Nombre de personnes pouvant être accueillies : </h3>";
                                    $age_limite_sp = $_SESSION['age_limite_sp'];
                                    
                                    ?>
                                    <p><?php print_r($age_limite_sp); ?></p>

                                    <?php
                                }

                                if($categorie == "Parc d'attractions"){
                                    echo "<h3>Attractions :</h3>";
                                     
                                    ?>
                                    <div class="inline-container">
                                        <p><?php echo $_SESSION['nb_attraction']; ?></p>
                                        <p><?php echo $_SESSION['attraction_nom']; ?></p>
                                    </div>
                                    
                                    <?php
                                    
                                }

                                if($categorie == "Visite"){
                                    echo "<h3>Visite guidée :</h3>";
                                    $visite_guidee = $_SESSION['visite_guidee'];
                                    
                                    ?>
                                    <p><?php print_r($visite_guidee); ?></p>

                                    <?php
                                }

                                else{
                                    echo "";
                                }

                            ?>

                        </div>

                        <div class="ensemble_pg5">
                            <?php

                                if($categorie == "Activite"){
                                    echo "<h3>Prestations</h3>";

                                    ?>
                                    <br>

                                    <div>
                                     
                                    <p><?php echo $prestation_nom; ?></p>                                     
                                    <p><?php echo $prestation_description ?></p>
                                    </div>
                                    <?php

                                }

                                if($categorie == "Visite"){
                                    echo "<h3>Langues de la visite :</h3>";
                                    $langues_visite = $_SESSION['langues_visite'];
                                    
                                    ?>
                                    <p><?php
                                    echo implode(", ", $langues_visite); ?></p>

                                <?php
                                    
                                }

                                else{
                                    echo "";
                                }
                            ?>

                        </div>
  
                    </div>
                </section>

                <section class="petit-bloc_pg5_h"> <!--Horaires-->
                
                    <div>
                        <h4>Horaires</h4>
                    </div>
                    <br>
                    <table>
                        <?php
                        $jours = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'];
                        $jours_fr = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
                        $jours_soir = ['lundi_soir', 'mardi_soir', 'mercredi_soir', 'jeudi_soir', 'vendredi_soir', 'samedi_soir', 'dimanche_soir'];
                        $jours_soir_fr = ['Lundi soir', 'Mardi soir', 'Mercredi soir', 'Jeudi soir', 'Vendredi soir', 'Samedi soir', 'Dimanche soir'];
                        $jours_ouverture = ['lundi_ouverture', 'mardi_ouverture', 'mercredi_ouverture', 'jeudi_ouverture', 'vendredi_ouverture', 'samedi_ouverture', 'dimanche_ouverture'];
                        $jours_fermeture = ['lundi_fermeture', 'mardi_fermeture', 'mercredi_fermeture', 'jeudi_fermeture', 'vendredi_fermeture', 'samedi_fermeture', 'dimanche_fermeture'];
                        $jours_soir_ouverture = ['lundi_soir_ouverture', 'mardi_soir_ouverture', 'mercredi_soir_ouverture', 'jeudi_soir_ouverture', 'vendredi_soir_ouverture', 'samedi_soir_ouverture', 'dimanche_soir_ouverture'];
                        $jours_soir_fermeture = ['lundi_soir_fermeture', 'mardi_soir_fermeture', 'mercredi_soir_fermeture', 'jeudi_soir_fermeture', 'vendredi_soir_fermeture', 'samedi_soir_fermeture', 'dimanche_soir_fermeture'];

                        for ($i = 0; $i < count($jours); $i++) {
                            if (isset($_SESSION[$jours[$i]])) {
                            ?>
                                <tr>
                                    <td>
                                        <p> <?php echo $jours_fr[$i]; ?> </p>
                                    </td>
                                    <td>
                                    <p>
                                        <?php
                                         echo $_SESSION[$jours_ouverture[$i]] . " - " . $_SESSION[$jours_fermeture[$i]]; 
                                        ?>
                                    </p>

                                  

                                    </td>

                                    <td>
                                    <p>
                                        <?php
                                         echo $_SESSION[$jours_soir_ouverture[$i]] . " - " . $_SESSION[$jours_soir_fermeture[$i]]; 
                                        ?>
                                    </p>
                                    </td>
                                </tr>
                            <?php
                                }
                            }
                            ?>
                        </table>
                </section>
            </div>

          
        <!-- Submit Button --> 

        <div class="button-container ">
        <button id="block" type="submit" name="submit" class="page-suvi_pg4" value="Submit">Cree l'offre</button>

        <script>

                    document.getElementById("block").addEventListener("click", function(e){
                            preventDecoJS=true;
                        });

        </script>
       

        </form>

        <button id="block1" formaction="Creation_offre4.php" class="page-pre">Modifier</button>  
        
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

<?php

    }
    else{
        // Insertion dans la base de données


        // Assign default values for optional variables
        $note = 0;
        $nombreAvis = 0;
        $nbBlackList = 0;
        $enligne = 'true'; 
        $dateModif = date("Y-m-d"); 
        $datePulie = $dateModif; 
        $insert = null;

        $visite_guidee = ($visite_guidee == "Oui") ? 'true' : 'false';

        // Handle "a la une" and "en relief" options
        $aLaUne = ($option_offre == "a la une") ? 'true' : 'false';
        $enRelief = ($option_offre == "en relief") ? 'true' : 'false';


        // Tableau des jours avec leurs horaires respectifs

        $jours = [
            'Lundi' => [
                // if the lundi is fermer is null 
                'jour' => $_SESSION['lundi'] ?? null,
                'ouvertureMatin' => $_SESSION['lundi_ouverture'] ?? '00:00',
                'fermetureMatin' => $_SESSION['lundi_fermeture'] ?? '00:00',
                'ouvertureSoir' => $_SESSION['lundi_soir_ouverture'] ?? '00:00',
                'fermetureSoir' => $_SESSION['lundi_soir_fermeture'] ?? '00:00',
            ],
            'Mardi' => [
                'jour' => $_SESSION['mardi'] ?? null,
                'ouvertureMatin' => $_SESSION['mardi_ouverture'] ?? '00:00',
                'fermetureMatin' => $_SESSION['mardi_fermeture'] ?? '00:00',
                'ouvertureSoir' => $_SESSION['mardi_soir_ouverture'] ?? '00:00',
                'fermetureSoir' => $_SESSION['mardi_soir_fermeture'] ?? '00:00',
            ],
            'Mercredi' => [
                'jour' => $_SESSION['mercredi'] ?? null,
                'ouvertureMatin' => $_SESSION['mercredi_ouverture'] ?? '00:00',
                'fermetureMatin' => $_SESSION['mercredi_fermeture'] ?? '00:00',
                'ouvertureSoir' => $_SESSION['mercredi_soir_ouverture'] ?? '00:00',
                'fermetureSoir' => $_SESSION['mercredi_soir_fermeture'] ?? '00:00',
            ],
            'Jeudi' => [
                'jour' => $_SESSION['jeudi'] ?? null,
                'ouvertureMatin' => $_SESSION['jeudi_ouverture'] ?? '00:00',
                'fermetureMatin' => $_SESSION['jeudi_fermeture'] ?? '00:00',
                'ouvertureSoir' => $_SESSION['jeudi_soir_ouverture'] ?? '00:00',
                'fermetureSoir' => $_SESSION['jeudi_soir_fermeture'] ?? '00:00',
            ],
            'Vendredi' => [
                'jour' => $_SESSION['vendredi'] ?? null,
                'ouvertureMatin' => $_SESSION['vendredi_ouverture'] ?? '00:00',
                'fermetureMatin' => $_SESSION['vendredi_fermeture'] ?? '00:00',
                'ouvertureSoir' => $_SESSION['vendredi_soir_ouverture'] ?? '00:00',
                'fermetureSoir' => $_SESSION['vendredi_soir_fermeture'] ?? '00:00',
            ],
            'Samedi' => [
                'jour' => $_SESSION['samedi'] ?? null,
                'ouvertureMatin' => $_SESSION['samedi_ouverture'] ?? '00:00',
                'fermetureMatin' => $_SESSION['samedi_fermeture'] ?? '00:00',
                'ouvertureSoir' => $_SESSION['samedi_soir_ouverture'] ?? '00:00',
                'fermetureSoir' => $_SESSION['samedi_soir_femerture'] ?? '00:00',
            ],
            'Dimanche' => [
                'jour' => $_SESSION['dimanche'] ?? null,
                'ouvertureMatin' => $_SESSION['dimanche_ouverture'] ?? '00:00',
                'fermetureMatin' => $_SESSION['dimanche_fermeture'] ?? '00:00',
                'ouvertureSoir' => $_SESSION['dimanche_soir_ouverture'] ?? '00:00',
                'fermetureSoir' => $_SESSION['dimanche_soir_fermeture'] ?? '00:00',
            ],
        ];


        // Insert based on category

        if ($_SESSION['categorie'] == "Restaurant") {

            if($insert == null){

                    $insert = 1;

                    insert_offre_restaurant(
                        $denominationSociale,
                        $titre,
                        $resume,
                        $description,
                        $telephone,
                        $email,
                        $siteWeb,
                        $note,
                        $nombreAvis,
                        $prix_min,
                        $aLaUne,
                        $enRelief,
                        $enligne,
                        $datePulie,
                        $dateModif,
                        $nbBlackList,
                        $code_cp,
                        $type_offre,
                        $gammePrix,
                        $ville,
                        $codePostal,
                        $numRue,
                        $nomRue,
                        $complementAdr
                    );
                    }

                    if($insert == 1){

                        $req = $dbh->prepare("SET SCHEMA 'pact'");
                        $req->execute();

                        $req = $dbh->prepare("SELECT identifiant_o FROM pact._offre WHERE email_O = '$email' AND coordTel_O = '$telephone'");
                        $req->execute();
                        $identifiant_Offre = $req->fetch();

                        $id = $identifiant_Offre['identifiant_o'];

                        /*assigner*/    

                        // Boucle pour insérer les données pour chaque jour
                        foreach ($jours as $jourNom => $horaires) {
                            // Si le jour est activé dans la session
                            if (!empty($horaires['jour']) && $horaires['jour'] !== 'fermé') {
                                // Vérifier les horaires et remplacer 'fermé' par '00:00'
                                $ouvertureMatin = (!empty($horaires['ouvertureMatin']) && $horaires['ouvertureMatin'] !== 'fermé') ? $horaires['ouvertureMatin'] : '00:00';
                                $fermetureMatin = (!empty($horaires['fermetureMatin']) && $horaires['fermetureMatin'] !== 'fermé') ? $horaires['fermetureMatin'] : '00:00';
                                $ouvertureSoir = (!empty($horaires['ouvertureSoir']) && $horaires['ouvertureSoir'] !== 'fermé') ? $horaires['ouvertureSoir'] : '00:00';
                                $fermetureSoir = (!empty($horaires['fermetureSoir']) && $horaires['fermetureSoir'] !== 'fermé') ? $horaires['fermetureSoir'] : '00:00';
                        
                                // Préparation et exécution de la requête
                                $req = $dbh->prepare("INSERT INTO pact.assigner (identifiant_O, jour, ouvertureMatin, ouvertureSoir, fermetureMatin, fermetureSoir)
                                    VALUES ('$id', '$jourNom', '$ouvertureMatin', '$ouvertureSoir', '$fermetureMatin', '$fermetureSoir')"
                                );
                                $req->execute();
                            }
                        }

                        // image
   
                        function insert_image($id, $urlImg){
                            global $dbh;
                            $req = $dbh->prepare("SET SCHEMA 'pact'");
                            $req->execute();

                            $req = $dbh->prepare("INSERT INTO pact._illustre (identifiant_O, urlImg)
                            VALUES ('$id', '$urlImg')");
                            $req->execute();
                        }

                        if (isset($_SESSION['uploaded_images']) && !empty($_SESSION['uploaded_images'])) {
                            
                            $destinationFolder = "images_offre/{$id}/";
                        
                            // Create the destination folder if it doesn't exist
                            if (!is_dir($destinationFolder)) {
                                mkdir($destinationFolder, 0777, true);
                            }
                        
                            foreach ($_SESSION['uploaded_images'] as $imagePath) {
                                
                        
                                // Move image to the new folder
                                $filename = basename($imagePath);
                                $newPath = $destinationFolder . $filename;

                                // Insert image into the database
                                insert_image($id, $newPath);
                        
                                if (rename($imagePath, $newPath)) {
                                    // Update the session array with the new path
                                    $_SESSION['uploaded_images'] = array_diff($_SESSION['uploaded_images'], [$imagePath]);
                                } else {
                                    echo "<p>Error moving file: {$imagePath}</p>";
                                }
                            }
                        
                            if (is_dir("images_offres/$identifiant/")) {
                                array_map('unlink', glob("images_offres/$identifiant/*"));
                                rmdir("images_offres/$identifiant/");
                            }
                        }
                    

                    $insert = null;
                    header("Location: liste_offres_P.php");
                    exit();
                    

                    }
                    else{
                            echo "insertion non effectuée";
                    }




        }

        else if ($_SESSION['categorie'] == "Visite") { // probleme  avec date time

            if($insert == null){
                    $insert = 1;
                    insert_offre_Visite(
                        $denominationSociale,
                        $titre,
                        $resume,
                        $description,
                        $telephone,
                        $email,
                        $siteWeb,
                        $note,
                        $nombreAvis,
                        $prix_min,
                        $aLaUne,
                        $enRelief,
                        $enligne,
                        $datePulie,
                        $dateModif,
                        $nbBlackList,
                        $code_cp,
                        $type_offre,
                        $duree_visite,
                        $visite_guidee,
                        $ville,
                        $codePostal,
                        $numRue,
                        $nomRue,
                        $complementAdr
                    );

            }

            if($insert == 1){

                $req = $dbh->prepare("SET SCHEMA 'pact'");
                $req->execute();

                $req = $dbh->prepare("SELECT identifiant_o FROM pact._offre WHERE email_O = '$email' AND coordTel_O = '$telephone'");
                $req->execute();
                $identifiant_Offre = $req->fetch();

                $id = $identifiant_Offre['identifiant_o'];

                /*assigner*/ 
                // Boucle pour insérer les données pour chaque jour
                foreach ($jours as $jourNom => $horaires) {
                    // Si le jour est activé dans la session
                    if (!empty($horaires['jour']) && $horaires['jour'] !== 'fermé') {
                        // Vérifier les horaires et remplacer 'fermé' par '00:00'
                        $ouvertureMatin = (!empty($horaires['ouvertureMatin']) && $horaires['ouvertureMatin'] !== 'fermé') ? $horaires['ouvertureMatin'] : '00:00';
                        $fermetureMatin = (!empty($horaires['fermetureMatin']) && $horaires['fermetureMatin'] !== 'fermé') ? $horaires['fermetureMatin'] : '00:00';
                        $ouvertureSoir = (!empty($horaires['ouvertureSoir']) && $horaires['ouvertureSoir'] !== 'fermé') ? $horaires['ouvertureSoir'] : '00:00';
                        $fermetureSoir = (!empty($horaires['fermetureSoir']) && $horaires['fermetureSoir'] !== 'fermé') ? $horaires['fermetureSoir'] : '00:00';

                        // Préparation et exécution de la requête
                        $req = $dbh->prepare("INSERT INTO pact.assigner (identifiant_O, jour, ouvertureMatin, ouvertureSoir, fermetureMatin, fermetureSoir)
                            VALUES ('$id', '$jourNom', '$ouvertureMatin', '$ouvertureSoir', '$fermetureMatin', '$fermetureSoir')"
                        );
                        $req->execute();
                    }
                }

                // image
   
                function insert_image($id, $urlImg){
                    global $dbh;
                    $req = $dbh->prepare("SET SCHEMA 'pact'");
                    $req->execute();

                    $req = $dbh->prepare("INSERT INTO pact._illustre (identifiant_O, urlImg)
                    VALUES ('$id', '$urlImg')");
                    $req->execute();
                }

                if (isset($_SESSION['uploaded_images']) && !empty($_SESSION['uploaded_images'])) {
                            
                    $destinationFolder = "images_offre/{$id}/";
                
                    // Create the destination folder if it doesn't exist
                    if (!is_dir($destinationFolder)) {
                        mkdir($destinationFolder, 0777, true);
                    }
                
                    foreach ($_SESSION['uploaded_images'] as $imagePath) {
                        
                
                        // Move image to the new folder
                        $filename = basename($imagePath);
                        $newPath = $destinationFolder . $filename;

                        // Insert image into the database
                        insert_image($id, $newPath);
                
                        if (rename($imagePath, $newPath)) {
                            // Update the session array with the new path
                            $_SESSION['uploaded_images'] = array_diff($_SESSION['uploaded_images'], [$imagePath]);
                        } else {
                            echo "<p>Error moving file: {$imagePath}</p>";
                        }
                    }
                
                    if (is_dir("images_offres/$identifiant/")) {
                        array_map('unlink', glob("images_offres/$identifiant/*"));
                        rmdir("images_offres/$identifiant/");
                    }
                }



                $insert = null;


                header("Location: liste_offres_P.php");
                exit();

            }
                
            else{
                    echo "insertion non effectuée";
            }
        }

        else if ($_SESSION['categorie'] == "Parc d'attractions") {

            if($insert == null){

                $insert = 1;
                insert_offre_parc(
                    $denominationSociale,
                    $titre,
                    $resume,
                    $description,
                    $telephone,
                    $email,
                    $siteWeb,
                    $note,
                    $nombreAvis,
                    $prix_min,
                    $aLaUne,
                    $enRelief,
                    $enligne,
                    $datePulie,
                    $dateModif,
                    $nbBlackList,
                    $code_cp,
                    $type_offre,
                    $nb_attraction,
                    $ville,
                    $codePostal,
                    $numRue,
                    $nomRue,
                    $complementAdr
                );

            }

            if($insert == 1){

                $req = $dbh->prepare("SET SCHEMA 'pact'");
                $req->execute();

                $req = $dbh->prepare("SELECT identifiant_o FROM pact._offre WHERE email_O = '$email' AND coordTel_O = '$telephone'");
                $req->execute();
                $identifiant_Offre = $req->fetch();

                $id = $identifiant_Offre['identifiant_o'];

                
                /*assigner*/ 
                // Boucle pour insérer les données pour chaque jour
                foreach ($jours as $jourNom => $horaires) {
                    // Si le jour est activé dans la session
                    if (!empty($horaires['jour']) && $horaires['jour'] !== 'fermé') {
                        // Vérifier les horaires et remplacer 'fermé' par '00:00'
                        $ouvertureMatin = (!empty($horaires['ouvertureMatin']) && $horaires['ouvertureMatin'] !== 'fermé') ? $horaires['ouvertureMatin'] : '00:00';
                        $fermetureMatin = (!empty($horaires['fermetureMatin']) && $horaires['fermetureMatin'] !== 'fermé') ? $horaires['fermetureMatin'] : '00:00';
                        $ouvertureSoir = (!empty($horaires['ouvertureSoir']) && $horaires['ouvertureSoir'] !== 'fermé') ? $horaires['ouvertureSoir'] : '00:00';
                        $fermetureSoir = (!empty($horaires['fermetureSoir']) && $horaires['fermetureSoir'] !== 'fermé') ? $horaires['fermetureSoir'] : '00:00';
                
                        // Préparation et exécution de la requête
                        $req = $dbh->prepare("INSERT INTO pact.assigner (identifiant_O, jour, ouvertureMatin, ouvertureSoir, fermetureMatin, fermetureSoir)
                            VALUES ('$id', '$jourNom', '$ouvertureMatin', '$ouvertureSoir', '$fermetureMatin', '$fermetureSoir')"
                        );
                        $req->execute();
                    }
                }

               
                /*Attraction*/
                function insert_offre_attraction($id,$attraction_nom,$nb_attraction){
                    global $dbh;
                    $req = $dbh->prepare("INSERT INTO pact.detient (identifiant_OP, nom, ageRequis_Attr)
                    VALUES ('$id','$attraction_nom',$nb_attraction)");
                    $req->execute();
                }

                insert_offre_attraction($id,$attraction_nom,$nb_attraction);

                // image_parc
                function insert_image_parc($id, $urlImg){
                    global $dbh;
                    $req = $dbh->prepare("SET SCHEMA 'pact'");
                    $req->execute();

                    $req = $dbh->prepare("INSERT INTO pact._represente (identifiant_OP, urlPlan)
                    VALUES ('$id', '$urlImg')");
                    $req->execute();
                }

                if (isset($_SESSION['uploaded_images_parc']) && !empty($_SESSION['uploaded_images_parc'])) {
                    
                    $destinationFolder = "images_offre/{$id}/";
                
                    // Create the destination folder if it doesn't exist
                    if (!is_dir($destinationFolder)) {
                        mkdir($destinationFolder, 0777, true);
                    }
                
                    foreach ($_SESSION['uploaded_images_parc'] as $imagePath) {
                        // Insert image into the database
                        
                
                        // Move image to the new folder
                        $filename = basename($imagePath);
                        $newPath = $destinationFolder . $filename;

                        insert_image_parc($id, $newPath);
                
                        if (rename($imagePath, $newPath)) {
                            // Update the session array with the new path
                            $_SESSION['uploaded_images_parc'] = array_diff($_SESSION['uploaded_images_parc'], [$imagePath]);
                        } else {
                            echo "<p>Error moving file: {$imagePath}</p>";
                        }
                    }
                
                    if (is_dir("images_offres_parc/$identifiant/")) {
                        array_map('unlink', glob("images_offres_parc/$identifiant/*"));
                        rmdir("images_offres_parc/$identifiant/");
                    }
                }


                // image
   
                function insert_image($id, $urlImg){
                    global $dbh;
                    $req = $dbh->prepare("SET SCHEMA 'pact'");
                    $req->execute();

                    $req = $dbh->prepare("INSERT INTO pact._illustre (identifiant_O, urlImg)
                    VALUES ('$id', '$urlImg')");
                    $req->execute();
                }

                if (isset($_SESSION['uploaded_images']) && !empty($_SESSION['uploaded_images'])) {
                            
                    $destinationFolder = "images_offre/{$id}/";
                
                    // Create the destination folder if it doesn't exist
                    if (!is_dir($destinationFolder)) {
                        mkdir($destinationFolder, 0777, true);
                    }
                
                    foreach ($_SESSION['uploaded_images'] as $imagePath) {
                        
                
                        // Move image to the new folder
                        $filename = basename($imagePath);
                        $newPath = $destinationFolder . $filename;

                        // Insert image into the database
                        insert_image($id, $newPath);
                
                        if (rename($imagePath, $newPath)) {
                            // Update the session array with the new path
                            $_SESSION['uploaded_images'] = array_diff($_SESSION['uploaded_images'], [$imagePath]);
                        } else {
                            echo "<p>Error moving file: {$imagePath}</p>";
                        }
                    }
                
                    if (is_dir("images_offres/$identifiant/")) {
                        array_map('unlink', glob("images_offres/$identifiant/*"));
                        rmdir("images_offres/$identifiant/");
                    }
                }


                $insert = null;
                header("Location: liste_offres_P.php");
                exit();

            }
                
            else{
                    echo "insertion non effectuée";
            }

            
        }

        else if ($_SESSION['categorie'] == "Spectacles") {// prob

            if($insert == null){

                $insert = 1;
                insert_offre_spectacle(
                    $denominationSociale,
                    $titre,
                    $resume,
                    $description,
                    $telephone,
                    $email,
                    $siteWeb,
                    $note,
                    $nombreAvis,
                    $prix_min,
                    $aLaUne,
                    $enRelief,
                    $enligne,
                    $datePulie,
                    $dateModif,
                    $nbBlackList,
                    $code_cp,
                    $type_offre,
                    $duree_sp,
                    $age_limite_sp,
                    $ville,
                    $codePostal,
                    $numRue,
                    $nomRue,
                    $complementAdr
            );

            }

            if($insert == 1){

                $req = $dbh->prepare("SET SCHEMA 'pact'");
                $req->execute();

                $req = $dbh->prepare("SELECT identifiant_o FROM pact._offre WHERE email_O = '$email' AND coordTel_O = '$telephone'");
                $req->execute();
                $identifiant_Offre = $req->fetch();

                $id = $identifiant_Offre['identifiant_o'];


                /*assigner*/ 
                // Boucle pour insérer les données pour chaque jour
                foreach ($jours as $jourNom => $horaires) {
                    // Si le jour est activé dans la session
                    if (!empty($horaires['jour']) && $horaires['jour'] !== 'fermé') {
                        // Vérifier les horaires et remplacer 'fermé' par '00:00'
                        $ouvertureMatin = (!empty($horaires['ouvertureMatin']) && $horaires['ouvertureMatin'] !== 'fermé') ? $horaires['ouvertureMatin'] : '00:00';
                        $fermetureMatin = (!empty($horaires['fermetureMatin']) && $horaires['fermetureMatin'] !== 'fermé') ? $horaires['fermetureMatin'] : '00:00';
                        $ouvertureSoir = (!empty($horaires['ouvertureSoir']) && $horaires['ouvertureSoir'] !== 'fermé') ? $horaires['ouvertureSoir'] : '00:00';
                        $fermetureSoir = (!empty($horaires['fermetureSoir']) && $horaires['fermetureSoir'] !== 'fermé') ? $horaires['fermetureSoir'] : '00:00';
                
                        // Préparation et exécution de la requête
                        $req = $dbh->prepare("INSERT INTO pact.assigner (identifiant_O, jour, ouvertureMatin, ouvertureSoir, fermetureMatin, fermetureSoir)
                            VALUES ('$id', '$jourNom', '$ouvertureMatin', '$ouvertureSoir', '$fermetureMatin', '$fermetureSoir')"
                        );
                        $req->execute();
                    }
                }

                // image
   
                function insert_image($id, $urlImg){
                    global $dbh;
                    $req = $dbh->prepare("SET SCHEMA 'pact'");
                    $req->execute();

                    $req = $dbh->prepare("INSERT INTO pact._illustre (identifiant_O, urlImg)
                    VALUES ('$id', '$urlImg')");
                    $req->execute();
                }

                if (isset($_SESSION['uploaded_images']) && !empty($_SESSION['uploaded_images'])) {
                            
                    $destinationFolder = "images_offre/{$id}/";
                
                    // Create the destination folder if it doesn't exist
                    if (!is_dir($destinationFolder)) {
                        mkdir($destinationFolder, 0777, true);
                    }
                
                    foreach ($_SESSION['uploaded_images'] as $imagePath) {
                        
                
                        // Move image to the new folder
                        $filename = basename($imagePath);
                        $newPath = $destinationFolder . $filename;

                        // Insert image into the database
                        insert_image($id, $newPath);
                
                        if (rename($imagePath, $newPath)) {
                            // Update the session array with the new path
                            $_SESSION['uploaded_images'] = array_diff($_SESSION['uploaded_images'], [$imagePath]);
                        } else {
                            echo "<p>Error moving file: {$imagePath}</p>";
                        }
                    }
                
                    if (is_dir("images_offres/$identifiant/")) {
                        array_map('unlink', glob("images_offres/$identifiant/*"));
                        rmdir("images_offres/$identifiant/");
                    }
                }

                $insert = null;

                header("Location: liste_offres_P.php");
                exit();

            }
                
                else{
                    echo "insertion non effectuée";
                }
        }

        else if ($_SESSION['categorie'] == "Activite") {


            if($insert == null){

                $insert = 1;
                insert_offre_activite(
                    $denominationSociale,
                    $titre,
                    $resume,
                    $description,
                    $telephone,
                    $email,
                    $siteWeb,
                    $note,
                    $nombreAvis,
                    $prix_min,
                    $aLaUne,
                    $enRelief,
                    $enligne,
                    $datePulie,
                    $dateModif,
                    $nbBlackList,
                    $code_cp,
                    $type_offre,
                    $duree_ac,
                    $age_limite_ac,
                    $ville,
                    $codePostal,
                    $numRue,
                    $nomRue,
                    $complementAdr
                );

            }

            if($insert == 1){

                $req = $dbh->prepare("SET SCHEMA 'pact'");
                $req->execute();

                $req = $dbh->prepare("SELECT identifiant_o FROM pact._offre WHERE email_O = '$email' AND coordTel_O = '$telephone'");
                $req->execute();
                $identifiant_Offre = $req->fetch();

                $id = $identifiant_Offre['identifiant_o'];


                /*assigner*/ 
                // Boucle pour insérer les données pour chaque jour
                foreach ($jours as $jourNom => $horaires) {
                    // Si le jour est activé dans la session
                    if (!empty($horaires['jour']) && $horaires['jour'] !== 'fermé') {
                        // Vérifier les horaires et remplacer 'fermé' par '00:00'
                        $ouvertureMatin = (!empty($horaires['ouvertureMatin']) && $horaires['ouvertureMatin'] !== 'fermé') ? $horaires['ouvertureMatin'] : '00:00';
                        $fermetureMatin = (!empty($horaires['fermetureMatin']) && $horaires['fermetureMatin'] !== 'fermé') ? $horaires['fermetureMatin'] : '00:00';
                        $ouvertureSoir = (!empty($horaires['ouvertureSoir']) && $horaires['ouvertureSoir'] !== 'fermé') ? $horaires['ouvertureSoir'] : '00:00';
                        $fermetureSoir = (!empty($horaires['fermetureSoir']) && $horaires['fermetureSoir'] !== 'fermé') ? $horaires['fermetureSoir'] : '00:00';
                
                        // Préparation et exécution de la requête
                        $req = $dbh->prepare("INSERT INTO pact.assigner (identifiant_O, jour, ouvertureMatin, ouvertureSoir, fermetureMatin, fermetureSoir)
                            VALUES ('$id', '$jourNom', '$ouvertureMatin', '$ouvertureSoir', '$fermetureMatin', '$fermetureSoir')"
                        );
                        $req->execute();
                    }
                }

                 /*prestation*/
                 function insert_offre_prestation($id,$prestation_nom,$prestation_description){
                    global $dbh;
                    $req = $dbh->prepare("INSERT INTO pact.inclus (identifiant_OA, prestation, description_P)
                    VALUES ('$id','$prestation_nom','$prestation_description')");
                    $req->execute();
                }


                insert_offre_prestation($id,$prestation_nom,$prestation_description);

                // image
   
                function insert_image($id, $urlImg){
                    global $dbh;
                    $req = $dbh->prepare("SET SCHEMA 'pact'");
                    $req->execute();

                    $req = $dbh->prepare("INSERT INTO pact._illustre (identifiant_O, urlImg)
                    VALUES ('$id', '$urlImg')");
                    $req->execute();
                }

                if (isset($_SESSION['uploaded_images']) && !empty($_SESSION['uploaded_images'])) {
                            
                    $destinationFolder = "images_offre/{$id}/";
                
                    // Create the destination folder if it doesn't exist
                    if (!is_dir($destinationFolder)) {
                        mkdir($destinationFolder, 0777, true);
                    }
                
                    foreach ($_SESSION['uploaded_images'] as $imagePath) {
                        
                
                        // Move image to the new folder
                        $filename = basename($imagePath);
                        $newPath = $destinationFolder . $filename;

                        // Insert image into the database
                        insert_image($id, $newPath);
                
                        if (rename($imagePath, $newPath)) {
                            // Update the session array with the new path
                            $_SESSION['uploaded_images'] = array_diff($_SESSION['uploaded_images'], [$imagePath]);
                        } else {
                            echo "<p>Error moving file: {$imagePath}</p>";
                        }
                    }
                
                    if (is_dir("images_offres/$identifiant/")) {
                        array_map('unlink', glob("images_offres/$identifiant/*"));
                        rmdir("images_offres/$identifiant/");
                    }
                }
                


                $insert = null;
                header("Location: liste_offres_P.php");
                exit();


                

            }
                
            else{
                    echo "insertion non effectuée";
            }

        }

            header("Location: liste_offres_P.php");
            exit();


    }


?>

</body>
</html>

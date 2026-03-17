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

if ($_SESSION['estMembre']){
    header("Location: ./liste_offres_M_V.php"); // Renvoie vers la bonne page
    exit();
}

require_once("db_connection.php");
$id = $_SESSION['idOffre'];

// Récupération des informations générales de l'offre
$requete = $dbh->prepare("SELECT * FROM pact._offre WHERE identifiant_o = '$id'");
$requete->execute();
$informationsOffre = $requete->fetchAll();
//print_r($informationsOffre);


// Récupération de l'adresse de l'offre
$requete = $dbh->prepare("SELECT * FROM pact._adresse WHERE identifiant_adr = (SELECT identifiant_adr FROM pact._offre WHERE identifiant_o = '$id')");
$requete->execute();
$adresseOffre = $requete->fetchAll();
//print_r($adresseOffre);


//Récupération des informations du compte de l'offre
$requete = $dbh->prepare("SELECT * FROM pact._compte WHERE code_c = (SELECT code_cp FROM pact._offre WHERE identifiant_o = '$id')");
$requete->execute();
$compteOffre = $requete->fetchAll();
//print_r($compteOffre);


// Récupération des accès PMR
$requete = $dbh->prepare("SELECT * FROM pact._acces WHERE identifiant_o = '$id'");
$requete->execute();
$accesPMROffre = $requete->fetchAll();
if (array_key_exists(0, $accesPMROffre)) {
    $accesPMROffre = $accesPMROffre[0];
}
//print_r($accesPMROffre);


// Récupération des images
$requete = $dbh->prepare("SELECT urlimg FROM pact._illustre WHERE identifiant_o = '$id'");
$requete->execute();
$tabImages = $requete->fetchAll();
//print_r($tabImages);


// Récupération des tags
if ($informationsOffre[0]['categorie'] == "Restaurant") {
    $requete = $dbh->prepare("SELECT * FROM pact._decritresto WHERE identifiant_or = '$id'");
    $requete->execute();
    $tagsResto[0] = $requete->fetchAll();
    $tagsActivite = [];
    $tagsSpectacle = [];
    $tagsParc = [];
    $tagsVisite = [];
    //print_r($tagsResto[0]);
} else if ($informationsOffre[0]['categorie'] == "Activité") {
    $requete = $dbh->prepare("SELECT * FROM pact._decritact WHERE identifiant_oa = '$id'");
    $requete->execute();
    $tagsActivite = $requete->fetchAll();
    $tagsResto[0] = [];
    $tagsSpectacle = [];
    $tagsParc = [];
    $tagsVisite = [];
    //print_r($tagsActivite);
} else if ($informationsOffre[0]['categorie'] == "Spectacle") {
    $requete = $dbh->prepare("SELECT * FROM pact._decritspectacle WHERE identifiant_os = '$id'");
    $requete->execute();
    $tagsSpectacle = $requete->fetchAll();
    $tagsResto[0] = [];
    $tagsActivite = [];
    $tagsParc = [];
    $tagsVisite = [];
    //print_r($tagsSpectacle);
} else if ($informationsOffre[0]['categorie'] == "Parc d'attractions") {
    $requete = $dbh->prepare("SELECT * FROM pact._decritparc WHERE identifiant_op = '$id'");
    $requete->execute();
    $tagsParc = $requete->fetchAll();
    $tagsResto[0] = [];
    $tagsActivite = [];
    $tagsSpectacle = [];
    $tagsVisite = [];
    //print_r($tagsParc);
} else if ($informationsOffre[0]['categorie'] == "Visite") {
    $requete = $dbh->prepare("SELECT * FROM pact._decritvisite WHERE identifiant_ov = '$id'");
    $requete->execute();
    $tagsVisite = $requete->fetchAll();
    $tagsResto[0] = [];
    $tagsActivite = [];
    $tagsSpectacle = [];
    $tagsParc = [];
    //print_r($tagsVisite);
}


// Semaine de lancement et durée de l'option
if (($informationsOffre[0]['enrelief']) || ($informationsOffre[0]['alaune'])) {
    $requete = $dbh->prepare("SELECT * FROM pact._infooption WHERE identifiant_o = '$id'");
    $requete->execute();
    $infosOption = $requete->fetchAll()[0];
} else {
    $infosOption = [
        "semainelancement_opt" => "",
        "duree_opt" => ""
    ];
}
//print_r($infosOption);

//print_r($_SESSION);
$page = $_GET['page'] ?? 1;
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Modification d'offre</title>
        <link rel="stylesheet" href="styleGlobal.css">
        <link rel="icon" href="images/logo.png">
    </head>
    <body id="modifOffre">
        
    <header id="header_sans_recherche" class="fond_pro">
        <a id="imgPact" href="liste_offres_M_V.php">
            <img id="logoPact" src="./images/logo.png" alt="PACT Logo">
        </a>
        <a href="liste_offres_M_V.php">
            <img id="logoAccueil" src="./images/home.png" alt="Logo Accueil">
        </a>
    </header>

        <!--Main-->
        <main>
            <?php
            if ($page == 1) {
                ?>
                <h1>Modification de l'offre</h1>
                <section id="parcours">
                    <div class="container">
                        <!-- Étapes identiques -->
                        <div class="etape">
                            <div class="circle active">1</div>
                            <div class="active-text">Titre et catégorie</div>
                            <div class="line"></div>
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
                </section>
                <section id="formulaire1">
                    <form action="confirmation-modif.php" method="post" enctype="multipart/form-data">
                        <div>
                            <label for="nomOffre" class="labelh2">Nom de l'offre :</label>
                            <br>
                            <input type="text" id="nomOffre" name="nomOffre" value="<?php echo $informationsOffre[0]['titre'] ?>">
                        </div>
                        <br>
                        <!-- Type d'offre -->
                        <div class="marginbtm">
                            <div class="row">
                                <label for="type_offre" class="nom_offre labelh2" >Type d'offre :</label>
                                <?php if ($_SESSION['estPrive']) { ?>
                                    <select id="type_offre" name="type_offre" required>
                                        <option value="Standard" <?php if ($informationsOffre[0]['typeoffre'] == "Standard") {echo 'selected="selected"';} ?>>Standard</option>
                                        <option value="Premium" <?php if ($informationsOffre[0]['typeoffre'] == "Premium") {echo 'selected="selected"';} ?>>Premium</option>
                                    </select>
                                <?php } else { ?>
                                    <p id="type_offre" class="typeoff" <?php if ($informationsOffre[0]['typeoffre'] == "Gratuit") {echo 'selected="selected"';} ?>>Gratuit</p>
                                <?php } ?>

                            </div>
                        
                        </div>
                        <div class="radio-group"> <!--Option sélectionnée-->
                            <label for="option" class="labelh2">Options pour l'offre :</label>
                            <br>
                            <input type="radio" id="en_relief" name="option_offre" value="en relief" <?php if ($informationsOffre[0]['enrelief']) {echo 'checked';} ?>>
                            <label for="en_relief" class="labelRadio">En relief</label>
                            <input type="radio" id="a_la_une" name="option_offre" value="a la une" <?php if ($informationsOffre[0]['alaune']) {echo 'checked';} ?>>
                            <label for="a_la_une" class="labelRadio">A la une</label>
                            <input type="radio" id="aucune" name="option_offre" value="aucune" <?php if (!($informationsOffre[0]['enrelief']) && !($informationsOffre[0]['alaune'])) {echo 'checked';} ?>>
                            <label for="aucune" class="labelRadio">Aucune</label>
                        </div>
                        <br>
                        <!-- Semaine de lancement -->
                        <div class="row-option" style="display: none;">
                            <label class="label-imp">Semaine de lancement de l'option :</label>
                            <input type="date" id="semaine_lancement" name="datePulie" value="<?php if (array_key_exists('semainelancement_opt', $infosOption)) {echo $infosOption['semainelancement_opt'];} ?>">
                        </div>

                        <!-- Durée -->
                        <div class="row-option2" style="display: none;">
                            <label class="label-imp">Durée (en semaine) :</label>
                            <input type="number" id="duree" name="duree_Vis" placeholder="5" min="1" value="<?php if (array_key_exists('duree_opt', $infosOption)) {echo $infosOption['duree_opt'];} ?>">
                        </div>
                        <br>
                        <!-- Catégorie -->
                        <div class="row">
                            <label class="nom_offre labelh3">Catégorie :</label>
                            <select id="categorie" name="categorie" required>
                                <option value="Restaurant" <?php if ($informationsOffre[0]['categorie'] == "Restaurant") {echo 'selected="selected"';} ?>>Restaurant</option>
                                <option value="Activite" <?php if ($informationsOffre[0]['categorie'] == "Activité") {echo 'selected="selected"';} ?>>Activité</option>
                                <option value="Spectacles" <?php if ($informationsOffre[0]['categorie'] == "Spectacle") {echo 'selected="selected"';} ?>>Spectacle</option>
                                <option value="Parc d'attractions" <?php if ($informationsOffre[0]['categorie'] == "Parc d'attractions") {echo 'selected="selected"';} ?>>Parc d'attractions</option>
                                <option value="Visite" <?php if ($informationsOffre[0]['categorie'] == "Visite") {echo 'selected="selected"';} ?>>Visite</option>
                            </select>
                        </div>
                
                        <!-- Détails spécifiques à Restaurant -->
                        <div id="restaurant-details" style="display: none;">
                                
                            <label class="label-res">Cuisine :</label>
                            <div class="row-res">
                                <label><input type="checkbox" name="cuisine[]" value="Française" class="custom-checkbox" <?php if (in_array("Française", $tagsResto[0])) {echo "checked";} ?>> Française</label><br>
                                <label><input type="checkbox" name="cuisine[]" value="Allemande" class="custom-checkbox" <?php if (in_array("Allemande", $tagsResto[0])) {echo "checked";} ?>> Allemande</label><br>
                                <label><input type="checkbox" name="cuisine[]" value="Européenne" class="custom-checkbox" <?php if (in_array("Mexicaine", $tagsResto[0])) {echo "checked";} ?>> Mexicaine</label><br>
                                <label><input type="checkbox" name="cuisine[]" value="Chinoise" class="custom-checkbox" <?php if (in_array("Chinoise", $tagsResto[0])) {echo "checked";} ?>> Chinoise</label><br>
                                <label><input type="checkbox" name="cuisine[]" value="Italienne" class="custom-checkbox" <?php if (in_array("Italienne", $tagsResto[0])) {echo "checked";} ?>> Italienne</label>
                            </div>

                            <label class="label-res">Repas :</label>
                            <div class="row-res">
                                <label><input type="checkbox" name="repas[]" value="Petit-déjeuner" class="custom-checkbox" <?php if (in_array("Petit-déjeuner", $tagsResto[0])) {echo "checked";} ?>> Petit-déjeuner</label><br>
                                <label><input type="checkbox" name="repas[]" value="Déjeuner" class="custom-checkbox" <?php if (in_array("Déjeuner", $tagsResto[0])) {echo "checked";} ?>> Déjeuner</label><br>
                                <label><input type="checkbox" name="repas[]" value="Dîner" class="custom-checkbox" <?php if (in_array("Dîner", $tagsResto[0])) {echo "checked";} ?>> Dîner</label><br>
                                <label><input type="checkbox" name="repas[]" value="Boissons" class="custom-checkbox" <?php if (in_array("Boissons", $tagsResto[0])) {echo "checked";} ?>> Boissons</label>   
                            </div>
                                
                        </div>

                        <!-- Détails spécifiques à Activité -->
                        <div id="activite-details" style="display: none;">

                            <?php
                            if ($informationsOffre[0]['categorie'] == "Activité") {
                                $requete = $dbh->prepare("SELECT * FROM pact._offreactivite WHERE identifiant_oa = '$id'");
                                $requete->execute();
                                $offreActivite = $requete->fetchAll()[0];
                                //print_r($offreActivite);
                            }
                            ?>
                            
                            <label class="label-res">Durée de l’activité :</label>
                            <div class="row-res">
                                <input type="time" name="duree_ac" value="<?php echo substr($offreActivite['duree_act'], 0, 5); ?>" step="300" class="custom-time">
                            </div>

                            <label class="label-res">Âge limite :</label>
                            <div class="row-res">
                                <input type="number" name="age_limite_ac" min="1" max="100" value="<?php echo $offreActivite['agerequis_act']; ?>" class="custom-number">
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
                                    <label class="label-res" for="prestation-name">Nom de la prestation :</label>
                                    <input type="text" id="prestation-name" name="prestation_name" >
                                </div>

                                <label class="label-res" for="prestation-description">Description :</label>
                                <textarea id="prestation-description" name="prestation_description" placeholder="Description *" ></textarea>
                            </div>

                        </div>

                        <!-- Détails spécifiques à Spectacles -->
                        <div id="spectacle" style="display: none;">

                            <?php
                            if ($informationsOffre[0]['categorie'] == "Spectacle") {
                                $requete = $dbh->prepare("SELECT * FROM pact._offrespectacle WHERE identifiant_os = '$id'");
                                $requete->execute();
                                $offreSpectacle = $requete->fetchAll()[0];
                                //print_r($offreSpectacle);
                            }
                            ?>

                            <label class="label-res">Durée du Spectacle :</label>
                            <div class="row-res">
                                <input type="time" name="duree_sp" value="<?php echo substr($offreSpectacle['duree_s'], 0, 5); ?>" step="300" class="custom-time">
                            </div>

                            <label class="label-res">Nombre de personnes pouvant être accueillies :</label>
                            <div class="row-res">
                                <input type="number" name="age_limite_sp" min="1" max="1000" value="<?php echo $offreSpectacle['capaciteaccueil']; ?>" class="custom-number">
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
                                            <input type="number" name="nb_attraction" class="custom-number">
                                        </div>

                                        <div class="nom-offre">
                                            <label class="label-res" for="attraction-nom">Nom de l'attraction :</label>
                                            <input type="text" id="attraction-nom" name="attraction_nom" >
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                            

                        <!-- Détails spécifiques à Visite -->
                        <div id="visite-details" style="display: none;">

                            <?php
                            if ($informationsOffre[0]['categorie'] == "Visite") {
                                $requete = $dbh->prepare("SELECT * FROM pact._offrevisite WHERE identifiant_ov = '$id'");
                                $requete->execute();
                                $offreVisite = $requete->fetchAll()[0];
                                //print_r($offreVisite);
                            }
                            ?>

                            <div>
                                    <!-- Durée de la visite -->
                                <label class="label-res">Durée de la visite :</label>
                                <div class="row-res">
                                    <input type="time" name="duree_visite" value="<?php echo substr($offreVisite['duree_vis'], 0, 5); ?>" step="300" class="custom-time">
                                </div>

                                <!-- Visite guidée -->
                                <label class="label-res">Visite guidée :</label>
                                <div class="radio-group2 row-vis">
                                    <label><input type="radio" name="visite_guidee" value="Oui" class="custom-radio" <?php if ($offreVisite['guidee']) {echo "checked";} ?>>Oui</label>
                                    <label><input type="radio" name="visite_guidee" value="Non" class="custom-radio" <?php if (!($offreVisite['guidee'])) {echo "checked";} ?>>Non</label>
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
                        </div>
                        <!--
                        <div>
                            <label class="labelh3">Tags de votre offre :</label>
                            <input type="text" placeholder="Nature, Familial, Folklore...">
                        </div>
                        -->
                        <br>
                        <div class="zoneBoutons">
                            <input type="submit" value="Modifier">
                        </div>
                    </form>
                    <form action="details-offre-back-office.php" method="post" class="zoneBoutons">
                        <button class="annuler" name="<?php echo $id ?>">Annuler</button>
                    </form>
                </section>
                <?php
            } else if ($page == 2) {
                ?>
                <h1>Modification de l'offre</h1>
                <section id="parcours">
                    <div class="container">
                        <!-- Étapes identiques -->
                        <div class="etape">
                            <div class="circle">1</div>
                            <div class="text">Titre et catégorie</div>
                            <div class="line"></div>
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
                </section>
                <section id="formulaire2">
                    <form action="confirmation-modif.php" method="post" enctype="multipart/form-data">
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
                        <div>
                            <?php
                            foreach ($tabImages as $key => $tabURL) {
                            ?>
                                <img class="slide-img" src="<?php echo $tabURL['urlimg'] ?>" alt="image">
                            <?php
                            }
                            ?>
                        </div>
                        <br>
                        <div>
                            <label for="resume" class="labelh3">Résumé :</label>
                            <br>
                            <textarea name="resume" id="resume"><?php echo $informationsOffre[0]['resume'] ?></textarea>
                        </div>
                        <br>
                        <div>
                            <label for="description" class="labelh3">Description :</label>
                            <br>
                            <textarea name="description" id="description"><?php echo $informationsOffre[0]['description'] ?></textarea>
                        </div>
                        <br>
                        <!-- Acces pmr -->
                        <div class="form-group1">
                            <label for="acces_pmr" class="nom_offre labelh2">Accès PMR :</label>

                            <div class="radio-group1">
                                <!-- Radio button selection with the same name attribute -->
                                <input type="radio" id="oui" name="acces_pmr" value="oui" onclick="toggleTextarea()" <?php if (in_array($id, $accesPMROffre)) {echo 'checked';} ?>>
                                <label for="oui">Oui</label>

                                <input type="radio" id="non" name="acces_pmr" value="non" onclick="toggleTextarea()" <?php if (!(in_array($id, $accesPMROffre))) {echo 'checked';} ?>>
                                <label for="non">Non</label>
                            </div>

                            <div class="form-group2">

                                <textarea id="pmr-access" name="pmr_access" placeholder="Quels sont les accès PMR ?" <?php if (!(in_array($id, $accesPMROffre))) {echo 'disabled';}  ?>><?php if (in_array($id, $accesPMROffre)) {echo $accesPMROffre['accessibilite'];} ?></textarea>

                            </div>
                        </div>
                        <br>
                        <div class="zoneBoutons">
                            <input type="submit" value="Modifier">
                        </div>
                    </form>
                    <form action="details-offre-back-office.php" method="post" class="zoneBoutons">
                        <button class="annuler" name="<?php echo $id ?>">Annuler</button>
                    </form>
                </section>
                <?php
            } else if ($page == 3) {
                ?>
                <h1>Modification de l'offre</h1>
                <section id="parcours">
                    <div class="container">
                        <!-- Étapes identiques -->
                        <div class="etape">
                            <div class="circle">1</div>
                            <div class="text">Titre et catégorie</div>
                            <div class="line"></div>
                        </div>
                        <div class="etape">
                            <div class="circle">2</div>
                            <div class="text">Photos et description</div>
                            <div class="line"></div>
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
                </section>
                <form action="confirmation-modif.php" method="post" enctype="multipart/form-data">
                    <div id="formulaire3">
                        <section class="bloc"> <!--Emplacement et coordonnées-->
                            <h4>Emplacement et coordonnées</h4>
                                <div>
                                    <img src="images/localisateur.png" alt="localisation">
                                    <input type="text" id="codePostal" name="codePostal" value="<?php echo $adresseOffre[0]['codepostal'] ?>" placeholder="Code postal">
                                    <input type="text" id="ville" name="ville" value="<?php echo $adresseOffre[0]['ville'] ?>" placeholder="Ville">
                                    <input type="text" id="numRue" name="numRue" value="<?php echo $adresseOffre[0]['numrue'] ?>" placeholder="Num. rue">
                                    <input type="text" id="nomRue" name="nomRue" value="<?php echo $adresseOffre[0]['nomrue'] ?>"placeholder="Nom de la rue">
                                    <br>
                                    <div id="zoneCompAdr">
                                        <input type="text" id="complementAdr" name="complementAdr" value="<?php echo $adresseOffre[0]['complementadr'] ?>" placeholder="Complément d'adresse">
                                    </div>
                                </div>
                                <div>
                                    <img src="images/email.png" alt="email">
                                    <input type="text" id="email" name="email" value="<?php echo $informationsOffre[0]['email_o'] ?>" placeholder="Adresse mail">
                                </div>
                                <div>
                                    <img src="images/web.png" alt="site web">
                                    <input type="text" id="siteWeb" name="siteWeb" value="<?php echo $informationsOffre[0]['siteweb'] ?>" placeholder="Lien vers site web">
                                </div>
                                <div>
                                    <img src="images/telephone.png" alt="telephone">
                                    <input type="text" id="telephone" name="telephone" value="<?php echo $informationsOffre[0]['coordtel_o'] ?>" placeholder="Numéro de téléphone">
                                </div>
                        </section>
                    </div>
                    <br>
                    <div class="zoneBoutons">
                        <input type="submit" value="Modifier">
                    </div>
                </form>
                <form action="details-offre-back-office.php" method="post" class="zoneBoutons">
                    <button class="annuler" name="<?php echo $id ?>">Annuler</button>
                </form>
                <?php
            } else if ($page == 4) {
                ?>
                <h1>Modification de l'offre</h1>
                <section id="parcours">
                    <div class="container">
                        <!-- Étapes identiques -->
                        <div class="etape">
                            <div class="circle">1</div>
                            <div class="text">Titre et catégorie</div>
                            <div class="line"></div>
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
                            <div class="circle active">4</div>
                            <div class="active-text">Horaires et prix</div>
                            <div class="line"></div>
                        </div>
                        <div class="etape">
                            <div class="circle">5</div>
                            <div class="text">Confirmation</div>
                        </div>
                    </div>
                </section>
                <form action="confirmation-modif.php" method="post" enctype="multipart/form-data">
                    <div id="formulaire4">
                    <section class="bloc_pg4">
                        <h4>Horaires :</h4>
                        <?php
                        // RECUPERATION ET AFFICHAGE DE TOUS LES HORAIRES

                        $requete = $dbh->prepare("SELECT identifiant_hor FROM pact._assigner WHERE identifiant_o = '$id'");
                        $requete->execute();
                        $tabIdHoraires = $requete->fetchAll();
                        //print_r($tabIdHoraires);

                        $tabHorLundi = [];
                        $tabHorMardi = [];
                        $tabHorMercredi = [];
                        $tabHorJeudi = [];
                        $tabHorVendredi = [];
                        $tabHorSamedi = [];
                        $tabHorDimanche = [];

                        // Booleens des checkbox
                        $boolLundi = false;
                        $boolLundiMatin = false;
                        $boolLundiSoir = false;
                        $boolMardi = false;
                        $boolMardiMatin = false;
                        $boolMardiSoir = false;
                        $boolMercredi = false;
                        $boolMercrediMatin = false;
                        $boolMercrediSoir = false;
                        $boolJeudi = false;
                        $boolJeudiMatin = false;
                        $boolJeudiSoir = false;
                        $boolVendredi = false;
                        $boolVendrediMatin = false;
                        $boolVendrediSoir = false;
                        $boolSamedi = false;
                        $boolSamediMatin = false;
                        $boolSamediSoir = false;
                        $boolDimanche = false;
                        $boolDimancheMatin = false;
                        $boolDimancheSoir = false;

                        foreach ($tabIdHoraires as $key => $idHoraires) {
                            $idHoraire = $idHoraires["identifiant_hor"];
                            $requete = $dbh->prepare("SELECT * FROM pact._horaire WHERE identifiant_hor = '$idHoraire'");
                            $requete->execute();
                            $tabHoraires = $requete->fetchAll();
                            
                            switch($tabHoraires[0]['jour']) {
                                case "Lundi":
                                    $boolLundi = true;
                                    if (array_key_exists("ouverturematin", $tabHoraires[0])) {
                                        $boolLundiMatin = true;
                                    }
                                    if (array_key_exists("ouverturesoir", $tabHoraires[0])) {
                                        $boolLundiSoir = true;
                                    }
                                    array_push($tabHorLundi, $tabHoraires[0]);
                                    break;
                                case "Mardi":
                                    $boolMardi = true;
                                    if (array_key_exists("ouverturematin", $tabHoraires[0])) {
                                        $boolMardiMatin = true;
                                    }
                                    if (array_key_exists("ouverturesoir", $tabHoraires[0])) {
                                        $boolMardiSoir = true;
                                    }
                                    array_push($tabHorMardi, $tabHoraires[0]);
                                    break;
                                case "Mercredi":
                                    $boolMercredi = true;
                                    if (array_key_exists("ouverturematin", $tabHoraires[0])) {
                                        $boolMercrediMatin = true;
                                    }
                                    if (array_key_exists("ouverturesoir", $tabHoraires[0])) {
                                        $boolMercrediSoir = true;
                                    }
                                    array_push($tabHorMercredi, $tabHoraires[0]);
                                    break;
                                case "Jeudi":
                                    $boolJeudi = true;
                                    if (array_key_exists("ouverturematin", $tabHoraires[0])) {
                                        $boolJeudiMatin = true;
                                    }
                                    if (array_key_exists("ouverturesoir", $tabHoraires[0])) {
                                        $boolJeudiSoir = true;
                                    }
                                    array_push($tabHorJeudi, $tabHoraires[0]);
                                    break;
                                case "Vendredi":
                                    $boolVendredi = true;
                                    if (array_key_exists("ouverturematin", $tabHoraires[0])) {
                                        $boolVendrediMatin = true;
                                    }
                                    if (array_key_exists("ouverturesoir", $tabHoraires[0])) {
                                        $boolVendrediSoir = true;
                                    }
                                    array_push($tabHorVendredi, $tabHoraires[0]);
                                    break;
                                case "Samedi":
                                    $boolSamedi = true;
                                    if (array_key_exists("ouverturematin", $tabHoraires[0])) {
                                        $boolSamediMatin = true;
                                    }
                                    if (array_key_exists("ouverturesoir", $tabHoraires[0])) {
                                        $boolSamediSoir = true;
                                    }
                                    array_push($tabHorSamedi, $tabHoraires[0]);
                                    break;
                                case "Dimanche":
                                    $boolDimanche = true;
                                    if (array_key_exists("ouverturematin", $tabHoraires[0])) {
                                        $boolDimancheMatin = true;
                                    }
                                    if (array_key_exists("ouverturesoir", $tabHoraires[0])) {
                                        $boolDimancheSoir = true;
                                    }
                                    array_push($tabHorDimanche, $tabHoraires[0]);
                                    break;
                                default:
                                    break;
                            }
                        }
                        ?>
                        <!-- Lundi -->
                        <div id="lundi">
                            <div class="row-res">
                                <label class="switch_pg4">
                                    <input type="checkbox" id="lundi-toggle" name="lundi" <?php if ($boolLundi) {echo "checked";} ?>>
                                    <span class="slider_pg4"></span>
                                </label>
                                <p class="hor-label">Lundi</p>
                                <div class="colume-hor">
                                    <div class="radio-group1 matin-time" style="<?php if (!($boolLundi)) {echo "display: none;";} ?>">
                                        <input type="checkbox" id="matin" name="lundi[]" value="matin" class="custom-checkbox" <?php if ($boolLundiMatin) {echo "checked";} ?>>
                                        <label class="ms-label" for="matin">Matin</label>
                                        <div class="matin-inputs">
                                            <input class="custom-time_pg4" type="time" id="lundi-ouverture" name="lundi_ouverture"  min="00:00" max="12:00" value="<?php echo substr($tabHorLundi[0]['ouverturematin'], 0, 5) ?>" <?php if (!($boolLundiMatin)) {echo "disabled";} ?>>
                                            <input class="custom-time_pg4" type="time" id="lundi-fermeture" name="lundi_fermeture" min="00:00" max="12:00" value="<?php echo substr($tabHorLundi[0]['fermeturematin'], 0, 5) ?>" <?php if (!($boolLundiMatin)) {echo "disabled";} ?>>
                                        </div>
                                    </div>
                                    <div class="radio-group1 soir-time" style="<?php if (!($boolLundi)) {echo "display: none;";} ?>">
                                        <input type="checkbox" id="soir" name="lundi[]" value="soir" class="custom-checkbox" <?php if ($boolLundiSoir) {echo "checked";} ?>>
                                        <label class="ms-label" for="soir">Soir</label>
                                        <div class="soir soir-inputs">
                                            <input class="custom-time_pg4" type="time" id="lundi-soir-ouverture" name="lundi_soir_ouverture" min="12:01" max="23:59" value="<?php echo substr($tabHorLundi[0]['ouverturesoir'], 0, 5) ?>" <?php if (!($boolLundiSoir)) {echo "disabled";} ?>>
                                            <input class="custom-time_pg4" type="time" id="lundi-soir-fermeture" name="lundi_soir_fermeture" min="12:01" max="23:59" value="<?php echo substr($tabHorLundi[0]['fermeturesoir'], 0, 5) ?>" <?php if (!($boolLundiSoir)) {echo "disabled";} ?>>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Mardi -->
                        <div id="mardi">
                            <div class="row-res">
                                <label class="switch_pg4">
                                    <input type="checkbox" id="mardi-toggle" name="mardi" <?php if ($boolMardi) {echo "checked";} ?>>
                                    <span class="slider_pg4"></span>
                                </label>
                                <p class="hor-label">Mardi</p>
                                <div class="colume-hor">
                                    <div class="radio-group1 matin-time" style="<?php if (!($boolMardi)) {echo "display: none;";} ?>">
                                        <input type="checkbox" id="matin" name="mardi[]" value="matin" class="custom-checkbox" <?php if ($boolMardiMatin) {echo "checked";} ?>>
                                        <label class="ms-label" for="matin">Matin</label>
                                        <div class="matin-inputs">
                                            <input class="custom-time_pg4" type="time" id="mardi-ouverture" name="mardi_ouverture" min="00:00" max="12:00" value="<?php echo substr($tabHorMardi[0]['ouverturematin'], 0, 5) ?>" <?php if (!($boolMardiMatin)) {echo "disabled";} ?>>
                                            <input class="custom-time_pg4" type="time" id="mardi-fermeture" name="mardi_fermeture" min="00:00" max="12:00" value="<?php echo substr($tabHorMardi[0]['fermeturematin'], 0, 5) ?>" <?php if (!($boolMardiMatin)) {echo "disabled";} ?>>
                                        </div>
                                    </div>
                                    <div class="radio-group1 soir-time" style="<?php if (!($boolMardi)) {echo "display: none;";} ?>">
                                        <input type="checkbox" id="soir" name="mardi[]" value="soir" class="custom-checkbox" <?php if ($boolMardiSoir) {echo "checked";} ?>>
                                        <label class="ms-label" for="soir">Soir</label>
                                        <div class="soir soir-inputs">
                                            <input class="custom-time_pg4" type="time" id="mardi-soir-ouverture" name="mardi_soir_ouverture" min="12:01" max="23:59" value="<?php echo substr($tabHorMardi[0]['ouverturesoir'], 0, 5) ?>" <?php if (!($boolMardiSoir)) {echo "disabled";} ?>>
                                            <input class="custom-time_pg4" type="time" id="mardi-soir-fermeture" name="mardi_soir_fermeture" min="12:01" max="23:59" value="<?php echo substr($tabHorMardi[0]['fermeturesoir'], 0, 5) ?>" <?php if (!($boolMardiSoir)) {echo "disabled";} ?>>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Mercredi -->
                        <div id="mercredi">
                            <div class="row-res">
                                <label class="switch_pg4">
                                    <input type="checkbox" id="mercredi-toggle" name="mercredi" <?php if ($boolMercredi) {echo "checked";} ?>>
                                    <span class="slider_pg4"></span>
                                </label>
                                <p class="hor-label">Mercredi</p>
                                <div class="colume-hor_mer">
                                    <div class="radio-group1 matin-time" style="<?php if (!($boolMercredi)) {echo "display: none;";} ?>">
                                        <input type="checkbox" id="matin" name="mercredi[]" value="matin" class="custom-checkbox" <?php if ($boolMercrediMatin) {echo "checked";} ?>>
                                        <label class="ms-label" for="matin">Matin</label>
                                        <div class="matin-inputs">
                                            <input class="custom-time_pg4" type="time" id="mercredi-ouverture" name="mercredi_ouverture" min="00:00" max="12:00" value="<?php echo substr($tabHorMercredi[0]['ouverturematin'], 0, 5) ?>" <?php if (!($boolMercrediMatin)) {echo "disabled";} ?>>
                                            <input class="custom-time_pg4" type="time" id="mercredi-fermeture" name="mercredi_fermeture" min="00:00" max="12:00" value="<?php echo substr($tabHorMercredi[0]['fermeturematin'], 0, 5) ?>" <?php if (!($boolMercrediMatin)) {echo "disabled";} ?>>
                                        </div>
                                    </div>
                                    <div class="radio-group1 soir-time" style="<?php if (!($boolMercredi)) {echo "display: none;";} ?>">
                                        <input type="checkbox" id="soir" name="mercredi[]" value="soir" class="custom-checkbox" <?php if ($boolMercrediSoir) {echo "checked";} ?>>
                                        <label class="ms-label" for="soir">Soir</label>
                                        <div class="soir soir-inputs">
                                            <input class="custom-time_pg4" type="time" id="mercredi-soir-ouverture" name="mercredi_soir_ouverture" min="12:01" max="23:59" value="<?php echo substr($tabHorMercredi[0]['ouverturesoir'], 0, 5) ?>" <?php if (!($boolMercrediSoir)) {echo "disabled";} ?>>
                                            <input class="custom-time_pg4" type="time" id="mercredi-soir-fermeture" name="mercredi_soir_fermeture" min="12:01" max="23:59" value="<?php echo substr($tabHorMercredi[0]['fermeturesoir'], 0, 5) ?>" <?php if (!($boolMercrediSoir)) {echo "disabled";} ?>>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Jeudi -->
                        <div id="jeudi">
                            <div class="row-res">
                                <label class="switch_pg4">
                                    <input type="checkbox" id="jeudi-toggle" name="jeudi" <?php if ($boolJeudi) {echo "checked";} ?>>
                                    <span class="slider_pg4"></span>
                                </label>
                                <p class="hor-label">Jeudi</p>
                                <div class="colume-hor">
                                    <div class="radio-group1 matin-time" style="<?php if (!($boolJeudi)) {echo "display: none;";} ?>">
                                        <input type="checkbox" id="matin" name="jeudi[]" value="matin" class="custom-checkbox" <?php if ($boolJeudiMatin) {echo "checked";} ?>>
                                        <label class="ms-label" for="matin">Matin</label>
                                        <div class="matin-inputs">
                                            <input class="custom-time_pg4" type="time" id="jeudi-ouverture" name="jeudi_ouverture" min="00:00" max="12:00" value="<?php echo substr($tabHorJeudi[0]['ouverturematin'], 0, 5) ?>" <?php if (!($boolJeudiMatin)) {echo "disabled";} ?>>
                                            <input class="custom-time_pg4" type="time" id="jeudi-fermeture" name="jeudi_fermeture" min="00:00" max="12:00" value="<?php echo substr($tabHorJeudi[0]['fermeturematin'], 0, 5) ?>" <?php if (!($boolJeudiMatin)) {echo "disabled";} ?>>
                                        </div>
                                    </div>
                                    <div class="radio-group1 soir-time" style="<?php if (!($boolJeudi)) {echo "display: none;";} ?>">
                                        <input type="checkbox" id="soir" name="jeudi[]" value="soir" class="custom-checkbox" <?php if ($boolJeudiSoir) {echo "checked";} ?>>
                                        <label class="ms-label" for="soir">Soir</label>
                                        <div class="soir soir-inputs">
                                            <input class="custom-time_pg4" type="time" id="jeudi-soir-ouverture" name="jeudi_soir_ouverture" min="12:01" max="23:59" value="<?php echo substr($tabHorJeudi[0]['ouverturesoir'], 0, 5) ?>" <?php if (!($boolJeudiSoir)) {echo "disabled";} ?>>
                                            <input class="custom-time_pg4" type="time" id="jeudi-soir-fermeture" name="jeudi_soir_fermeture" min="12:01" max="23:59" value="<?php echo substr($tabHorJeudi[0]['fermeturesoir'], 0, 5) ?>" <?php if (!($boolJeudiSoir)) {echo "disabled";} ?>>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Vendredi -->
                        <div id="vendredi">
                            <div class="row-res">
                                <label class="switch_pg4">
                                    <input type="checkbox" id="vendredi-toggle" name="vendredi" <?php if ($boolVendredi) {echo "checked";} ?>>
                                    <span class="slider_pg4"></span>
                                </label>
                                <p class="hor-label">Vendredi</p>
                                <div class="colume-hor_ven">
                                    <div class="radio-group1 matin-time" style="<?php if (!($boolVendredi)) {echo "display: none;";} ?>">
                                        <input type="checkbox" id="matin" name="vendredi[]" value="matin" class="custom-checkbox" <?php if ($boolVendrediMatin) {echo "checked";} ?>>
                                        <label class="ms-label" for="matin">Matin</label>
                                        <div class="matin-inputs">
                                            <input class="custom-time_pg4" type="time" id="vendredi-ouverture" name="vendredi_ouverture" min="00:00" max="12:00" value="<?php echo substr($tabHorVendredi[0]['ouverturematin'], 0, 5) ?>" <?php if (!($boolVendrediMatin)) {echo "disabled";} ?>>
                                            <input class="custom-time_pg4" type="time" id="vendredi-fermeture" name="vendredi_fermeture" min="00:00" max="12:00" value="<?php echo substr($tabHorVendredi[0]['fermeturematin'], 0, 5) ?>" <?php if (!($boolVendrediMatin)) {echo "disabled";} ?>>
                                        </div>
                                    </div>
                                    <div class="radio-group1 soir-time" style="<?php if (!($boolVendredi)) {echo "display: none;";} ?>">
                                        <input type="checkbox" id="soir" name="vendredi[]" value="soir" class="custom-checkbox" <?php if ($boolVendrediSoir) {echo "checked";} ?>>
                                        <label class="ms-label" for="soir">Soir</label>
                                        <div class="soir soir-inputs">
                                            <input class="custom-time_pg4" type="time" id="vendredi-soir-ouverture" name="vendredi_soir_ouverture" min="12:01" max="23:59" value="<?php echo substr($tabHorVendredi[0]['ouverturesoir'], 0, 5) ?>" <?php if (!($boolVendrediSoir)) {echo "disabled";} ?>>
                                            <input class="custom-time_pg4" type="time" id="vendredi-soir-fermeture" name="vendredi_soir_fermeture" min="12:01" max="23:59" value="<?php echo substr($tabHorVendredi[0]['fermeturesoir'], 0, 5) ?>" <?php if (!($boolVendrediSoir)) {echo "disabled";} ?>>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Samedi -->
                        <div id="samedi">
                            <div class="row-res">
                                <label class="switch_pg4">
                                    <input type="checkbox" id="samedi-toggle" name="samedi" <?php if ($boolSamedi) {echo "checked";} ?>>
                                    <span class="slider_pg4"></span>
                                </label>
                                <p class="hor-label">Samedi</p>
                                <div class="colume-hor_sem">
                                    <div class="radio-group1 matin-time" style="<?php if (!($boolSamedi)) {echo "display: none;";} ?>;">
                                        <input type="checkbox" id="matin" name="samedi[]" value="matin" class="custom-checkbox" <?php if ($boolSamediMatin) {echo "checked";} ?>>
                                        <label class="ms-label" for="matin">Matin</label>
                                        <div class="matin-inputs">
                                            <input class="custom-time_pg4" type="time" id="samedi-ouverture" name="samedi_ouverture" min="00:00" max="12:00" value="<?php echo substr($tabHorSamedi[0]['ouverturematin'], 0, 5) ?>" <?php if (!($boolSamediMatin)) {echo "disabled";} ?>>
                                            <input class="custom-time_pg4" type="time" id="samedi-fermeture" name="samedi_fermeture" min="00:00" max="12:00" value="<?php echo substr($tabHorSamedi[0]['fermeturematin'], 0, 5) ?>" <?php if (!($boolSamediMatin)) {echo "disabled";} ?>>
                                        </div>
                                    </div>
                                    <div class="radio-group1 soir-time" style="<?php if (!($boolSamedi)) {echo "display: none;";} ?>">
                                        <input type="checkbox" id="soir" name="samedi[]" value="soir" class="custom-checkbox" <?php if ($boolSamediSoir) {echo "checked";} ?>>
                                        <label class="ms-label" for="soir">Soir</label>
                                        <div class="soir soir-inputs">
                                            <input class="custom-time_pg4" type="time" id="samedi-soir-ouverture" name="samedi_soir_ouverture" min="12:01" max="23:59" value="<?php echo substr($tabHorSamedi[0]['ouverturesoir'], 0, 5) ?>" <?php if (!($boolSamediSoir)) {echo "disabled";} ?>>
                                            <input class="custom-time_pg4" type="time" id="samedi-soir-fermeture" name="samedi_soir_fermeture" min="12:01" max="23:59" value="<?php echo substr($tabHorSamedi[0]['fermeturesoir'], 0, 5) ?>" <?php if (!($boolSamediSoir)) {echo "disabled";} ?>>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Dimanche -->
                        <div id="dimanche">
                            <div class="row-res">
                                <label class="switch_pg4">
                                    <input type="checkbox" id="dimanche-toggle" name="dimanche" <?php if ($boolDimanche) {echo "checked";} ?>>
                                    <span class="slider_pg4"></span>
                                </label>
                                <p class="hor-label">Dimanche</p>
                                <div class="colume-hor_dim">
                                    <div class="radio-group1 matin-time" style="<?php if (!($boolDimanche)) {echo "display: none;";} ?>">
                                        <input type="checkbox" id="matin" name="dimanche[]" value="matin" class="custom-checkbox" <?php if ($boolDimancheMatin) {echo "checked";} ?>>
                                        <label class="ms-label" for="matin">Matin</label>
                                        <div class="matin-inputs">
                                            <input class="custom-time_pg4" type="time" id="dimanche-ouverture" name="dimanche_ouverture" min="00:00" max="12:00" value="<?php echo substr($tabHorDimanche[0]['ouverturematin'], 0, 5) ?>" <?php if (!($boolDimancheMatin)) {echo "disabled";} ?>>
                                            <input class="custom-time_pg4" type="time" id="dimanche-fermeture" name="dimanche_fermeture" min="00:00" max="12:00" value="<?php echo substr($tabHorDimanche[0]['fermeturematin'], 0, 5) ?>" <?php if (!($boolDimancheMatin)) {echo "disabled";} ?>>
                                        </div>
                                    </div>
                                    <div class="radio-group1 soir-time" style="<?php if (!($boolDimanche)) {echo "display: none;";} ?>">
                                        <input type="checkbox" id="soir" name="dimanche[]" value="soir" class="custom-checkbox" <?php if ($boolDimancheSoir) {echo "checked";} ?>>
                                        <label class="ms-label" for="soir">Soir</label>
                                        <div class="soir soir-inputs">
                                            <input class="custom-time_pg4" type="time" id="dimanche-soir-ouverture" name="dimanche_soir_ouverture" min="12:01" max="23:59" value="<?php echo substr($tabHorDimanche[0]['ouverturesoir'], 0, 5) ?>" <?php if (!($boolDimancheSoir)) {echo "disabled";} ?>>
                                            <input class="custom-time_pg4" type="time" id="dimanche-soir-fermeture" name="dimanche_soir_fermeture" min="12:01" max="23:59" value="<?php echo substr($tabHorDimanche[0]['fermeturesoir'], 0, 5) ?>" <?php if (!($boolDimancheSoir)) {echo "disabled";} ?>>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </section>
                        <br>
                        <div id="idPrix">
                            <label for="prix" class="labelh2">Prix minimum :</label>
                            <br>
                            <div id="limitesPrix">
                                <input type="text" id="prixMini" name="prixMini" value="<?php echo $informationsOffre[0]['tarifsmin'] ?>">
                                <h4>€</h4>
                            </div>
                            <br>
                        </div>
                    </div>
                    <div class="zoneBoutons">
                        <input type="submit" value="Modifier">
                    </div>
                </form>
                <form action="details-offre-back-office.php" method="post" class="zoneBoutons">
                    <button class="annuler" name="<?php echo $id ?>">Annuler</button>
                </form>
                <?php
            }
            ?>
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

    </body>
    <script src="menu-pro.js"></script>
    <script src="Creation_offre_js.js"></script>
</html>
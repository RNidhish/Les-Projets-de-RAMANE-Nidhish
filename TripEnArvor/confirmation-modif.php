<?php
session_start();
if (!isset($_SESSION['identifiant'])){
    $_POST['identifiant']='';  
}
if (!isset($_SESSION['estMembre'])){
    $_SESSION['estMembre']=true;  
}
if (!isset($_SESSION['estPrive'])){
    $_SESSION['estPrive']=false;  
}
require_once("db_connection.php");

$id = $_SESSION['idOffre'];

$requete = $dbh->prepare("SET SCHEMA 'pact';");
$requete->execute();

if (array_key_exists('nomOffre', $_POST)) {
    // Page 1
    $nomOffre = $_POST['nomOffre'];
    $requete = $dbh->prepare("UPDATE pact._offre SET titre = '$nomOffre' WHERE identifiant_o = '$id'");
    $requete->execute();

} else if (array_key_exists('resume', $_POST)) {
    // Page 2
    //Récupération des informations du compte de l'offre
    $requete = $dbh->prepare("SELECT * FROM pact._compte WHERE code_c = (SELECT code_cp FROM pact._offre WHERE identifiant_o = '$id')");
    $requete->execute();
    $compteOffre = $requete->fetchAll();
    //print_r($compteOffre);

    // image

    $identifiant=$compteOffre[0]['code_c'];

    if (isset($_FILES['image_offre'])) {

        $uploadDir = "images_offres/$identifiant/";
    
        // Vérification si le dossier existe et création si nécessaire
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true); // Créer le répertoire avec des permissions appropriées
        }
    
        $uploaded_images = []; // Initialize an array to store the paths of uploaded images
    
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
                    $uploaded_images[] = $targetFile;
                } else {
                    echo "<p>Erreur lors du téléchargement de l'image {$originalFileName}.</p>";
                }
            }
        }
    
    }
    
    function insert_image($id, $urlImg){
        global $dbh;
        $req = $dbh->prepare("SET SCHEMA 'pact'");
        $req->execute();

        $req = $dbh->prepare("INSERT INTO pact._illustre (identifiant_O, urlImg)
        VALUES ('$id', '$urlImg')");
        $req->execute();
    }

    if (isset($uploaded_images) && !empty($uploaded_images)) {
        
        $destinationFolder = "images_offre/{$id}/";
    
        // Create the destination folder if it doesn't exist
        if (!is_dir($destinationFolder)) {
            mkdir($destinationFolder, 0777, true);
        }
    
        foreach ($uploaded_images as $imagePath) {
            
    
            // Move image to the new folder
            $filename = basename($imagePath);
            $newPath = $destinationFolder . $filename;

            // Insert image into the database
            insert_image($id, $newPath);
    
            if (rename($imagePath, $newPath)) {
                // Update the session array with the new path
                $uploaded_images = array_diff($uploaded_images, [$imagePath]);
            } else {
                echo "<p>Error moving file: {$imagePath}</p>";
            }
        }
    
        if (is_dir("images_offres/$identifiant/")) {
            array_map('unlink', glob("images_offres/$identifiant/*"));
            rmdir("images_offres/$identifiant/");
        }
    }

    $resumeOffre = $_POST['resume'];
    $requete = $dbh->prepare("UPDATE pact._offre SET resume = :resumeOffre WHERE identifiant_o = '$id'");
    $requete->bindParam(':resumeOffre', $resumeOffre);
    $requete->execute();

    $descriptionOffre = $_POST['description'];
    $requete = $dbh->prepare("UPDATE pact._offre SET description = :descriptionOffre WHERE identifiant_o = '$id'");
    $requete->bindParam(':descriptionOffre', $descriptionOffre);
    $requete->execute();

    /*
    if ($_POST['acces_pmr'] == "oui") {
        $accessibiliteOffre = $_POST['pmr_access'];
        $requete = $dbh->prepare("UPDATE pact._acces SET accessibilite = '$accessibiliteOffre' WHERE identifiant_o = '$id'");
        $requete->execute();
    }
    */
} else if (array_key_exists('codePostal', $_POST)) {
    // Page 3
    $codePostal = $_POST['codePostal'];
    $requete = $dbh->prepare("UPDATE pact._adresse SET codepostal = '$codePostal' WHERE identifiant_adr = (SELECT identifiant_adr FROM pact._offre WHERE identifiant_o = '$id')");
    $requete->execute();

    $ville = $_POST['ville'];
    $requete = $dbh->prepare("UPDATE pact._adresse SET ville = '$ville' WHERE identifiant_adr = (SELECT identifiant_adr FROM pact._offre WHERE identifiant_o = '$id')");
    $requete->execute();

    $numRue = $_POST['numRue'];
    $requete = $dbh->prepare("UPDATE pact._adresse SET numrue = '$numRue' WHERE identifiant_adr = (SELECT identifiant_adr FROM pact._offre WHERE identifiant_o = '$id')");
    $requete->execute();

    $nomRue = $_POST['nomRue'];
    $requete = $dbh->prepare("UPDATE pact._adresse SET nomrue = '$nomRue' WHERE identifiant_adr = (SELECT identifiant_adr FROM pact._offre WHERE identifiant_o = '$id')");
    $requete->execute();

    $complementAdr = $_POST['complementAdr'];
    $requete = $dbh->prepare("UPDATE pact._adresse SET complementadr = '$complementAdr' WHERE identifiant_adr = (SELECT identifiant_adr FROM pact._offre WHERE identifiant_o = '$id')");
    $requete->execute();

    $email = $_POST['email'];
    $requete = $dbh->prepare("UPDATE pact._offre SET email_o = '$email' WHERE identifiant_o = '$id'");
    $requete->execute();

    $siteWeb = $_POST['siteWeb'];
    $requete = $dbh->prepare("UPDATE pact._offre SET siteweb = '$siteWeb' WHERE identifiant_o = '$id'");
    $requete->execute();

    /* $coordTel = $_POST['telephone'];
    $requete = $dbh->prepare("UPDATE pact._offre SET coordtel_o = '$telephone' WHERE identifiant_o = '$id'");
    $requete->execute(); */
} else if (array_key_exists('prixMini', $_POST)) {
    // Page 4

    $tabHoraires = ["lundi" => [],
                    "mardi" => [],
                    "mercredi" => [],
                    "jeudi" => [],
                    "vendredi" => [],
                    "samedi" => [],
                    "dimanche" => []];

    foreach ($tabHoraires as $nomJour => $value) {
        if (array_key_exists($nomJour."_ouverture", $_POST)) {
            array_push($tabHoraires[$nomJour], $_POST[$nomJour."_ouverture"]);
        }
        if (array_key_exists($nomJour."_fermeture", $_POST)) {
            array_push($tabHoraires[$nomJour], $_POST[$nomJour."_fermeture"]);
        }
        if (array_key_exists($nomJour."_soir_ouverture", $_POST)) {
            array_push($tabHoraires[$nomJour], $_POST[$nomJour."_soir_ouverture"]);
        }
        if (array_key_exists($nomJour."_soir_fermeture", $_POST)) {
            array_push($tabHoraires[$nomJour], $_POST[$nomJour."_soir_fermeture"]);
        }
    }
    //print_r($tabHoraires);

    foreach ($tabHoraires as $nomJour => $horaires) {
        if (!(empty($horaires))) {
            $jour = ucfirst($nomJour);
            if (array_key_exists(0, $tabHoraires[$nomJour])) {
                $ouvertureMatin = $tabHoraires[$nomJour][0];
            } else {
                $ouvertureMatin = "00:00";
            }
            if (array_key_exists(1, $tabHoraires[$nomJour])) {
                $fermetureMatin = $tabHoraires[$nomJour][1];
            } else {
                $fermetureMatin = "00:00";
            }
            if (array_key_exists(2, $tabHoraires[$nomJour])) {
                $ouvertureSoir = $tabHoraires[$nomJour][2];
            } else {
                $ouvertureSoir = "00:00";
            }
            if (array_key_exists(3, $tabHoraires[$nomJour])) {
                $fermetureSoir = $tabHoraires[$nomJour][3];
            } else {
                $fermetureSoir = "00:00";
            }
            $requete = $dbh->prepare("SELECT jour FROM pact.assigner WHERE identifiant_o = '$id' AND jour = '$jour'");
            $requete->execute();
            $jourExiste = $requete->fetchAll();
            //print_r($jourExiste);
            if ((array_key_exists(0, $jourExiste)) && ($jourExiste[0]['jour'] == $jour)) {
                $requete = $dbh->prepare("UPDATE pact.assigner SET ouvertureMatin = '$ouvertureMatin', ouvertureSoir = '$ouvertureSoir', fermetureMatin = '$fermetureMatin', fermetureSoir = '$fermetureSoir'
                WHERE identifiant_o = '$id' AND jour = '$jour';");
                $requete->execute();
            } else {
                $requete = $dbh->prepare("INSERT INTO pact.assigner (identifiant_O, jour, ouvertureMatin, ouvertureSoir, fermetureMatin, fermetureSoir)
                VALUES ('$id', '$jour', '$ouvertureMatin', '$ouvertureSoir', '$fermetureMatin', '$fermetureSoir')");
                $requete->execute();
            }
        }
    }

    $prixMin = $_POST['prixMini'];
    $requete = $dbh->prepare("UPDATE pact._offre SET tarifsmin = '$prixMin' WHERE identifiant_o = '$id'");
    $requete->execute();
}


// Récupération des informations générales de l'offre
$requete = $dbh->prepare("SELECT * FROM pact._offre WHERE identifiant_o = '$id'");
$requete->execute();
$informationsOffre = $requete->fetchAll();

//print_r($_POST);
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Confirmation</title>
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
        <main>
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
                        <div class="circle">4</div>
                        <div class="text">Horaires et prix</div>
                        <div class="line"></div>
                    </div>
                    <div class="etape">
                        <div class="circle active">5</div>
                        <div class="active-text">Confirmation</div>
                    </div>
                </div>
            </section>
            <section id="confirmation">
                <label for="messageConfirmation" class="labelh2">Modifications confirmées !</label>
                <br>
                <form action="details-offre-back-office.php" method="post">
                    <button class="annuler" name="<?php echo $id ?>">Retour à la page de consultation</button>
                </form>
            </section>
        </main>
        <!--Footer-->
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
</html>
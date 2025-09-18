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
require_once("db_connection.php");

$id = $_SESSION['idOffre'];
//print_r($_POST);

if (array_key_exists('nomOffre', $_POST)) {
    // Page 1
    $nomOffre = $_POST['nomOffre'];
    $requete = $dbh->prepare("UPDATE pact._offre SET titre = '$nomOffre' WHERE identifiant_o = '$id'");
    $requete->execute();

} else if (array_key_exists('resume', $_POST)) {
    // Page 2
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
    $requete = $dbh->prepare("UPDATE pact._compte SET email_c = '$email' WHERE code_c = (SELECT code_cp FROM pact._offre WHERE identifiant_o = '$id')");
    $requete->execute();

    $siteWeb = $_POST['siteWeb'];
    $requete = $dbh->prepare("UPDATE pact._offre SET siteweb = '$siteWeb' WHERE identifiant_o = '$id'");
    $requete->execute();

    /* $coordTel = $_POST['telephone'];
    $requete = $dbh->prepare("UPDATE pact._offre SET coordtel_o = '$telephone' WHERE identifiant_o = '$id'");
    $requete->execute(); */
} else if (array_key_exists('prixMini', $_POST)) {
    // Page 4
    $prixMin = $_POST['prixMini'];
    $requete = $dbh->prepare("UPDATE pact._offre SET tarifsmin = '$prixMin' WHERE identifiant_o = '$id'");
    $requete->execute();
}


// Récupération des informations générales de l'offre
$requete = $dbh->prepare("SELECT * FROM pact._offre WHERE identifiant_o = '$id'");
$requete->execute();
$informationsOffre = $requete->fetchAll();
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
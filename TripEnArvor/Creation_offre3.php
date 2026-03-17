<?php
session_start();

require_once('db_connection.php');



// -- Constantes
define('COULEUR_SECONDAIRE', '#049B7F');

    define("ERREUR_VILLE", "La ville ne doit contenir que des lettres, des espaces, et des tirets");
    define("ERREUR_CODEPOSTAL", "Doit être un code postal de Bretagne");
    define("ERREUR_NUMRUE", "Numéro de rue incorrect");
    define("ERREUR_NOMRUE", "Le nom de la rue ne doit contenir que des lettres, des espaces, et des tirets");
    define("ERREUR_COMPLADR", "Le complément d'adresse ne doit contenir que des lettres, des espaces, des tirets et des chiffres");
    define("ERREUR_NUMTEL", "Le numéro de téléphone doit contenir 9 chiffres");
    define("ERREUR_MAIL", "L'adresse mail doit au moins contenir un @ et un point");
    define("ERREUR_MAIL_EXISTE", "L'adresse mail existe déjà ");
    define("ERREUR_TELEPHONE_EXISTE", "Le numéro de téléphone existe déjà ");


     // -- Initialisation des variables de session


     function mailDansBDD($email) {
        global $dbh;
    
        $req = $dbh->prepare("SELECT COUNT(*) FROM pact._offre WHERE email_O = '$email' ");
        $req->execute();
    
        $count = $req->fetchColumn();
    
        return $count >= 1; // Return true if email exists
    }
    

    function telDejaDansBDD($telephone) {
        global $dbh;
    
        $req = $dbh->prepare("SELECT COUNT(*) FROM pact._offre WHERE coordTel_O = '$telephone' ");
        $req->execute();
    
        $count = $req->fetchColumn();
    
        return $count >= 1; // Return true if telephone exists
    }
    

    $errors = [];
    $isFormValid = true;


if(array_key_exists('codePostal', $_POST)) {
    // Store the form data in session variables
    $_SESSION['codePostal'] = $_POST['codePostal'];
    $_SESSION['ville'] = $_POST['ville'];
    $_SESSION['numRue'] = $_POST['numRue'];
    $_SESSION['nomRue'] = $_POST['nomRue'];
    $_SESSION['complementAdr'] = $_POST['complementAdr'];
    $_SESSION['email'] = $_POST['email'];
    $_SESSION['siteWeb'] = $_POST['siteWeb'];
    $_SESSION['telephone'] = $_POST['telephone'];

    // Validate the form data
    // Doit contenir que des lettres + tirets + espaces
    if(!preg_match('/^[a-zA-ZÀ-ÿ\s-]+$/', $_SESSION['ville'])) { // Ne doit contenir que des lettres + tirets + espaces
        $errors['ville'] = ERREUR_VILLE;
        $isFormValid = false;
    }

    // Doit contenir 5 chiffres et uniquement les codes postaux qui existent en Bretagne
    if(!preg_match('/^(22(000|[1-7]\d{2}|800)|29(000|[1-9]\d{2}|990)|35(000|[1-8]\d{2}|960)|56(000|[1-6]\d{2}|950))$/',  $_SESSION['codePostal'])) {
        $errors['codePostal'] = ERREUR_CODEPOSTAL;
        $isFormValid = false;
    }

    
    if(!preg_match('/^[0-9]{1,3}$/', $_SESSION['numRue'])) { // Ne doit contenir que des chiffres
        $errors['numRue'] = ERREUR_NUMRUE;
        $isFormValid = false;
    }

    // Doit contenir que des lettres + tirets + espaces
    if (!preg_match('/^[a-zA-ZÀ-ÿ\s-]+$/', $_SESSION['nomRue'])) {
        $errors['nomRue'] = ERREUR_NOMRUE;
        $isFormValid = false;
    }

    // Doit contenir que des lettres + tirets + espaces + chiffres
    if (!preg_match('/^[a-zA-ZÀ-ÿ0-9\s-]+$/', $_SESSION['complementAdr']) && $_SESSION['complementAdr'] != '') {
        $errors['complementAdr'] = ERREUR_COMPLADR;
        $isFormValid = false;
    }

    // Doit contenir 10 chiffres et commencer par un chiffre autre que 0 | peut avoir des espaces ou non
    if (!preg_match('/^0[1-9]([-. ]?[0-9]{2}){4}$/', $_SESSION['telephone'])) {
        $errors['telephone'] = ERREUR_NUMTEL;
        $isFormValid = false;
    }
    

    // Doit contenir au moins un @ et un point
    if (!preg_match('/^[\w.-]+@[\w.-]+\.[a-z]{2,}$/', $_SESSION['email'])) {
        $errors['email'] = ERREUR_MAIL;
        $isFormValid = false;
    }

    // Vérifier si l'email existe déjà

    if (mailDansBDD($_SESSION['email'])) {
        $errors['email'] = ERREUR_MAIL_EXISTE;
        $isFormValid = false;
    }

    // Vérifier si le téléphone existe déjà
    if (telDejaDansBDD($_SESSION['telephone'])) {
        $errors['telephone'] = ERREUR_TELEPHONE_EXISTE;
        $isFormValid = false;
    }

    if ($isFormValid) {
        header("Location: Creation_offre4.php");
        exit();
    }
    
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

<body id="creation_offre_body">

<header id="header_sans_recherche" class="fond_pro">
    <a id="imgPact" href="liste_offres_M_V.php">
        <img id="logoPact" src="./images/logo.png" alt="PACT Logo">
    </a>
    <a href="liste_offres_M_V.php">
        <img id="logoAccueil" src="./images/home.png" alt="Logo Accueil">
    </a>
</header>


<main id="creation_offre_main">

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

    </div>
        
        <!-- Formulaire -->
            <div id="formulaire3">
                <section class="bloc_pg3">

                    <h4>Emplacement et coordonnées</h4>
 

                    <?php if (!empty($errors['codePostal'])) : ?>
                    <div class="erreurOffreMembre">
                        <img src="images/attention.png" alt="error-icon">
                        <p><?php echo $errors['codePostal']; ?></p>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($errors['ville'])) : ?>
                    <div class="erreurOffreMembre">
                        <img src="images/attention.png" alt="error-icon">
                        <p><?php echo $errors['ville']; ?></p>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($errors['numRue'])) : ?>
                    <div class="erreurOffreMembre">
                        <img src="images/attention.png" alt="error-icon">
                        <p><?php echo $errors['numRue']; ?></p>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($errors['nomRue'])) : ?>
                    <div class="erreurOffreMembre">
                        <img src="images/attention.png" alt="error-icon">
                        <p><?php echo $errors['nomRue']; ?></p>
                    </div>
                    <?php endif; ?>


                    <!-- Form Inputs -->
                    <div class="form-inputs">
                        <div class="row-res">
                            <img src="images/localisateur.png" alt="localisation">
                            <input type="text" id="codePostal" name="codePostal" placeholder="Code postal*" 
                                value="<?php echo htmlspecialchars($_SESSION['codePostal'] ?? ''); ?>">
                            <input type="text" id="ville" name="ville" placeholder="Ville*" 
                                value="<?php echo htmlspecialchars($_SESSION['ville'] ?? ''); ?>">
                            <input type="text" id="numRue" name="numRue" placeholder="Num. rue*" 
                                value="<?php echo htmlspecialchars($_SESSION['numRue'] ?? ''); ?>">
                            <input type="text" id="nomRue" name="nomRue" placeholder="Nom de la rue*" 
                                value="<?php echo htmlspecialchars($_SESSION['nomRue'] ?? ''); ?>">
                        </div>

                        <div  class="row-res">
                            <input type="text" id="complementAdr" name="complementAdr" placeholder="Complément d'adresse" 
                                value="<?php echo htmlspecialchars($_SESSION['complementAdr'] ?? ''); ?>">
                        </div>

                        <div class="row-res">
                            <img src="images/email.png" alt="email">
                            <input type="text" id="email" name="email" placeholder="Adresse mail*" 
                                value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>">

                                <?php if (!empty($errors['email'])) : ?>
                                    <div class="erreurOffreMembre">
                                        <img src="images/attention.png" alt="error-icon">
                                        <p><?php echo $errors['email']; ?></p>
                                    </div>
                                <?php endif; ?>
                            
                        </div>

                        <div class="row-res">
                            <img src="images/web.png" alt="site web">
                            <input type="text" id="siteWeb" name="siteWeb" placeholder="Lien vers site web" 
                                value="<?php echo htmlspecialchars($_SESSION['siteWeb'] ?? ''); ?>">
                        </div>

                        <div class="row-res">
                            <img src="images/telephone.png" alt="telephone">
                            <input type="text" id="telephone" name="telephone" placeholder="Numéro de téléphone*" 
                                value="<?php echo htmlspecialchars($_SESSION['telephone'] ?? ''); ?>">
                            
                            <?php if (!empty($errors['telephone'])) : ?>
                                <div class="erreurOffreMembre">
                                    <img src="images/attention.png" alt="error-icon">
                                    <p><?php echo $errors['telephone']; ?></p>
                                </div>
                            <?php endif; ?>

                        </div>
                    </div>

                
                </section>
            </div>

            <div class="button-container ">
    <!-- <input class="page-suiv1" type="submit" value="Page suivante"> -->
    <button id="block" type="submit"  class="page-suvi_pg3" value="Submit">Page suivante</button>

    <script>

                    document.getElementById("block").addEventListener("click", function(e){
                            preventDecoJS=true;
                        });

    </script>

    </form>

    
    <button id="block1" formaction="Creation_offre2.php" class="page-pre">Page Précédente</button>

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

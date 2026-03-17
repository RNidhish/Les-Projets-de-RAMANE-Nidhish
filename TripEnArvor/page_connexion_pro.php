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

    // Redirection si on est déjà connecté
    if ($_SESSION['identifiant']!=''){
        if ($_SESSION['estMembre']){
            header("Location: ./liste_offres_M_V.php");
            exit();
        } else{
            header("Location: ./liste_offres_P.php");
            exit();
        }
    }

    // -- Constantes

    // Messages d'erreurs d'identifiant
    define('ID_MDP_NON_VALIDES', "L’adresse mail ou le mot de passe est invalide");
    define('DEJA_CONNECTE', "Le compte est déjà connecté sur un autre support");

    // -- Initialisation des variables de session
    if (!isset($_SESSION['verifPassCo'])){ // On vérifie si la variable a déjà été initialisée
        $_SESSION['verifPassCo'] = false; // Verifie si la vérification des données a déjà été faite
    }
    if (!isset($_SESSION['MsgErreurConnexion'])){
        $_SESSION['MsgErreurConnexion'] = '';
    }
    /*
    On vérifie si les données ont déjà été inscrites
    -> Si non, on affiche le formulaire
    -> Si oui, on vérifie les données entrées
    */
    if(!isset($_POST['identifiantMembre']) && !isset($_POST['identifiantPro'])){
?>

<!DOCTYPE html>
<html>
   <head>
        <meta charset="utf-8">
        <title>Connexion à votre compte</title>
        <link rel="stylesheet" href="styleGlobal.css">
    </head>

    <body>
        <header id="header_sans_recherche" class="fond_pro">
            <a id="imgPact" href="liste_offres_M_V.php">
                <img id="logoPact" src="./images/logo.png" alt="PACT Logo">
            </a>
            <a href="liste_offres_M_V.php">
                <img id="logoAccueil" src="./images/home.png" alt="Logo Accueil">
            </a>
        </header>

        <main>
            <?php
                // Message d'erreur si entrées incorrectes
                if ($_SESSION['verifPassCo']) {
            ?>
                    <div id="erreur"><img src="images/attention.png"><p><?php echo $_SESSION['MsgErreurConnexion'] ?></p></div>
            <?php
                }
            ?>
            <div id="connexionCompte">

                <div id="connexionProfessionnel" class="connexion">
                    <h1>Compte Professionnel</h1>
                    <form action="page_connexion_pro.php" method="post">
                        <input type="text" name="identifiantPro" placeholder="Adresse-mail" maxlength="50" required>
                        <input type="password" name="mdpPro" placeholder="Mot de passe" required>

                        <button type="submit" name="bnConnexionPro"><p>Connexion à son compte professionnel</p><img src="images/compte.png"></button>
                    </form>
                    <p>Vous n'avez pas de compte ?</br><a href="./creaComptePro.php" class="aConnectionPro" >Créez-en un !</a></p>
                    <p>Vous souhaitez parcourir les offres disponibles ?</br><a href="./page_connexion.php" class="aConnectionMembre">Connectez-vous à un compte membre !</a></p>
                </div>

            </div>
        </main>

        <footer class="connexionPro">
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

<?php
    }
    else { // Vérification des données entrées
        $_SESSION['verifPassCo'] = true; // La vérification se passe

        // Importation des fichiers nécessaires au fonctionnement du code
        include_once('./fonctionsBDD.php');
        include_once('./db_connection.php'); // Connexion à la BDD

        $identifiant = $_POST['identifiantPro'];
        $mdp = $_POST['mdpPro'];

        // Vérification identifiant
        if (filter_var($identifiant, FILTER_VALIDATE_EMAIL)) {
            if (mailDansBDD($identifiant, false)){
                // Vérification mot de passe
                if(CompareMdpMail($mdp, $identifiant)){
                    // Variables de session
                    $_SESSION['estMembre'] = false;
                    
                    $_SESSION['identifiant'] = getIdFromMail($identifiant);

                    $_SESSION['estPrive'] = estPrive($_SESSION['identifiant']);

                    setEnLigneCompte($_SESSION['identifiant'], $_SESSION['estMembre'], $_SESSION['estPrive']);

                    global $dbh;
                    $dbh = null; // On ferme la connexion à la BDD

                    $_SESSION['verifPassCo'] = false; // On passe à false pour la reconnexion après déconnexion
                    
                    header("Location: ./liste_offres_P.php");
                    exit();
                }
            } else{
                if (estEnLigne($identifiant)){
                    $_SESSION['MsgErreurConnexion'] = DEJA_CONNECTE;
                } else{
                    $_SESSION['MsgErreurConnexion'] = ID_MDP_NON_VALIDES;
                }
            }
        }

        // On renvoie l'utilisateur vers la page de connexion pour qu'il réessaye en cas d'erreur
        global $dbh;
        $dbh = null; // On ferme la connexion à la BDD

        header("Location: ./page_connexion_pro.php");
        exit();
    }
?>
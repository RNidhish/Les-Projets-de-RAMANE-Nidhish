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
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Connexion à votre compte</title>
        <link rel="stylesheet" href="styleGlobal.css">
    </head>

    <body>
        <header id="header_sans_recherche">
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

                <div id="connexionMembre" class="connexion">
                    <h1>Compte Membre</h1>
                    <form action="page_connexion.php" method="post">
                        <input type="text" name="identifiantMembre" placeholder="Adresse-mail" maxlength="50" required>
                        <input type="password" name="mdpMembre" placeholder="Mot de passe" required>

                        <button type="submit" name="bnConnexionMembre"><p>Connexion à son compte membre</p><img src="images/compte.png"></button>
                    </form>
                    <p>Vous n'avez pas de compte ?</br><a href="./creaCompteMembre.php" class="aConnectionMembre">Créez-en un !</a></p>
                    <p>Vous souhaitez faire découvrir vos offres ?</br><a href="./page_connexion_pro.php" class="aConnectionPro">Connectez-vous à un compte professionnel !</a></p>
                </div>
            </div>
        </main>

        <footer>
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
        include('./fonctionsBDD.php');
        include_once('./db_connection.php'); // Connexion à la BDD

        // Récupération des données entrées
        $identifiant = $_POST['identifiantMembre'];
        $mdp = $_POST['mdpMembre'];

        // Vérification identifiant
        if (filter_var($identifiant, FILTER_VALIDATE_EMAIL)) {
            if (mailDansBDD($identifiant, true)){

                // Vérification mot de passe
                if(CompareMdpMail($mdp, $identifiant)){
                    // Variables de session
                    $_SESSION['estMembre'] = true;
                    
                    $_SESSION['identifiant'] = getIdFromMail($identifiant);

                    $_SESSION['estPrive'] = false;

                    setEnLigneCompte($_SESSION['identifiant'], $_SESSION['estMembre'], $_SESSION['estPrive']);

                    global $dbh;
                    $dbh = null; // On ferme la connexion à la BDD

                    $_SESSION['verifPassCo'] = false; // On passe à false pour la reconnexion après déconnexion

                    header("Location: ./liste_offres_M_V.php");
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

        header("Location: ./page_connexion.php");
        exit();
    }
?>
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

    // On renvoie l'utilisateur à la page d'accueil si il n'est pas connecté
    if ($_SESSION['identifiant'] == ''){
        header('Location: ./liste_offres_M_V.php');
        exit();
    }

    require_once('./fonctionsBDD.php');
    require_once('./db_connection.php');
    $infosCompte = getInfosCompte($_SESSION['identifiant']);
    $adresseCompte = getAdresseCompte($infosCompte['identifiant_adr']);
?>

<DOCTYPE html>
<html>
   <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Les détails de votre compte</title>
        <link rel="stylesheet" href="styleGlobal.css">
    </head>

    <body>
        <header id="header_sans_recherche" <?php if (!$_SESSION['estMembre']){ echo 'class="fond_pro"'; } ?>>
            <a id="imgPact" href="liste_offres_M_V.php">
                <img id="logoPact" src="./images/logo.png" alt="PACT Logo">
            </a>
            <a href="liste_offres_M_V.php">
                <img id="logoAccueil" src="./images/home.png" alt="Logo Accueil">
            </a>
        </header>

        <main>
            <div class="detail_compte">

                <div class="champs_compte">
                    <h1 <?php if ($_SESSION['estMembre']) { echo 'class="couleurMembre"'; } else { echo 'class="couleurPro"'; } ?>>Vos informations</h1>
                    <form action="modif_compte_infos.php" method="post">
                        <div class="ChampCompte">
                            <label>Nom :</label>
                            <input type="text" value=<?php echo '"' . $infosCompte['nom_c'] . '"'?> disabled>
                        </div>
                        <div class="ChampCompte">
                            <label>Prenom :</label>
                            <input type="text" value=<?php echo '"' . $infosCompte['prenom_c'] . '"'?> disabled>
                        </div>
                        <?php if (!$_SESSION['estMembre']) { ?>
                            <div class="ChampCompte">
                                <label>Dénomination sociale :</label>
                                <input type="text" value=<?php echo '"' . getDenominationSociale($_SESSION['identifiant']) . '"'?> disabled>
                            </div>
                        <?php } ?>
                        <?php if ($_SESSION['estPrive']) { ?>
                            <div class="ChampCompte">
                                <label>SIREN :</label>
                                <input type="text" value=<?php echo '"' . getSiren($_SESSION['identifiant']) . '"'?> disabled>
                            </div>
                        <?php } ?>
                        <div class="ChampCompte">
                            <label>Code Postal :</label>
                            <input type="text" value=<?php echo '"' . $adresseCompte['codepostal'] . '"'?> disabled>
                        </div>
                        <div class="ChampCompte">
                            <label>Ville :</label>
                            <input type="text" value=<?php echo '"' . $adresseCompte['ville'] . '"'?> disabled>
                        </div>
                        <div class="ChampCompte">
                            <label>Numéro de rue :</label>
                            <input type="text" value=<?php echo '"' . $adresseCompte['numrue'] . '"'?> disabled>
                        </div>
                        <div class="ChampCompte">
                            <label>Nom de rue :</label>
                            <input type="text" value=<?php echo '"' . $adresseCompte['nomrue'] . '"'?> disabled>
                        </div>
                        <div class="ChampCompte">
                            <label>Complément d'adresse :</label>
                            <input type="text" value=<?php echo '"' . $adresseCompte['complementadr'] . '"'?> disabled>
                        </div>
                        <div class="ChampCompte">
                            <label>Numéro de téléphone :</label>
                            <input type="text" value=<?php echo '"' . $infosCompte['tel_c'] . '"'?> disabled>
                        </div>
                        <div class="ChampCompte">
                            <label>Adresse-mail :</label>
                            <input type="text" value=<?php echo '"' . rtrim($infosCompte['email_c'],"_") . '"'?> disabled>
                        </div>

                        <button <?php if ($_SESSION['estMembre']) { echo 'class="buttonMembre"'; } else { echo 'class="buttonPro"'; } ?> type="submit"><p>Modifier</p><img src="images/editer-blanc.png"></button>
                    </form>
                </div>

                <div class="champs_compte">
                    <h1 <?php if ($_SESSION['estMembre']) { echo 'class="couleurMembre"'; } else { echo 'class="couleurPro"'; } ?>>Votre compte</h1>
                    <form action="modif_compte.php" method="post"> <!-- TODO : A Changer -->
                        <?php if ($_SESSION['estMembre']){ ?>
                            <div class="ChampCompte">
                                <label>Pseudo :</label>
                                <input type="text" value=<?php echo '"' . getPseudoCompte($_SESSION['identifiant']) . '"'?> disabled>
                            </div>
                        <?php } ?>
                        <!-- Cacher le MDP car impossible de le récupérer depuis Hash -->
                        <div class="ChampCompte">
                            <label>Mot de Passe :</label>
                            <input type="password" value="**************" disabled>
                        </div>
                        <button <?php if ($_SESSION['estMembre']) { echo 'class="buttonMembre"'; } else { echo 'class="buttonPro"'; } ?> type="submit"><p>Modifier</p><img src="images/editer-blanc.png"></button>
                    </form>
                </div>
            </div>
        </main>

        <footer <?php if (!$_SESSION['estMembre']){ echo 'class="fond_pro"'; } ?>>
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
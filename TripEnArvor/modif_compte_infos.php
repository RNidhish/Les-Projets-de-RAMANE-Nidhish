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

    // Constantes
    define("ERREUR_NOM", "Le nom ne doit contenir que des lettres, des espaces, et des tirets");
    define("ERREUR_PRENOM", "Le prénom ne doit contenir que des lettres, des espaces, et des tirets");
    define("ERREUR_VILLE", "La ville ne doit contenir que des lettres, des espaces, et des tirets");
    define("ERREUR_CODEPOSTAL", "Doit être un code postal de Bretagne");
    define("ERREUR_NUMRUE", "Numéro de rue incorrect");
    define("ERREUR_NOMRUE", "Le nom de la rue ne doit contenir que des lettres, des espaces, des tirets et des apostrophes");
    define("ERREUR_COMPLADR", "Le complément d'adresse ne doit contenir que des lettres, des espaces, des tirets et des chiffres");
    define("ERREUR_NUMTEL", "Le numéro de téléphone doit contenir 9 chiffres");
    define("ERREUR_MAIL", "L'adresse mail doit au moins contenir un @, un point et une extension valide");
    define("ERREUR_MAILDANSBDD", "L'adresse mail est déjà utilisée par un autre compte");
    define("ERREUR_TELDANSBDD", "Ce numéro est déjà utilisé par un autre compte");

    if (!isset($_SESSION['verifPassModif'])){
        $_SESSION['verifPassModif'] = false;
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

    if (!$_SESSION['verifPassModif']){
        $_SESSION['tabInputsCompte'] = [
            'nomCompte' => [
                'valide' => true,
                'valeur' => $infosCompte['nom_c']
            ],
    
            'prenomCompte' => [
                'valide' => true,
                'valeur' => $infosCompte['prenom_c']
            ],
    
            'villeCompte' => [
                'valide' => true,
                'valeur' => $adresseCompte['ville']
            ],
    
            'cpCompte' => [
                'valide' => true,
                'valeur' => $adresseCompte['codepostal']
            ],
    
            'numRueCompte' => [
                'valide' => true,
                'valeur' => $adresseCompte['numrue']
            ],
    
            'nomRueCompte' => [
                'valide' => true,
                'valeur' => $adresseCompte['nomrue']
            ],
    
            'complementAdresseCompte' => [
                'valide' => true,
                'valeur' => $adresseCompte['complementadr']
            ],
    
            'telCompte' => [
                'valide' => true,
                'nonUtilise' => true,
                'valeur' => $infosCompte['tel_c']
            ],
            
            'mailCompte' => [
                'valide' => true,
                'nonUtilise' => true,
                'valeur' => rtrim($infosCompte['email_c'],"_")
            ],
    
            'denominationSocialeCompte' => [
                'valeur' => getDenominationSociale($_SESSION['identifiant'])
            ]
        ];

        if ($_SESSION['tabInputsCompte']['telCompte']['valeur']!=null){
            $_SESSION['tabInputsCompte']['telCompte']['valeur']=substr($_SESSION['tabInputsCompte']['telCompte']['valeur'], 3);
        }
    }

    if (!isset($_POST['bnModifInfos'])){
?>

<DOCTYPE html>
<html>
   <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Modification de votre compte</title>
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
                            <input type="text" name="nomCompte" maxlength="50" value=<?php echo '"' . $_SESSION['tabInputsCompte']['nomCompte']['valeur'] . '"'?>>
                            <?php
                                if ($_SESSION['verifPassModif']){
                                    if (!$_SESSION['tabInputsCompte']['nomCompte']['valide']){
                            ?>
                                        <div class="erreurModifCompte"><img src="images/attention.png"><p><?php echo ERREUR_NOM ?></p></div>
                            <?php
                                    }
                                }
                            ?>
                        </div>
                        <div class="ChampCompte">
                            <label>Prenom :</label>
                            <input type="text" name="prenomCompte" maxlength="50" value=<?php echo '"' . $_SESSION['tabInputsCompte']['prenomCompte']['valeur'] . '"'?>>
                            <?php
                                if ($_SESSION['verifPassModif']){
                                    if (!$_SESSION['tabInputsCompte']['prenomCompte']['valide']){
                            ?>
                                        <div class="erreurModifCompte"><img src="images/attention.png"><p><?php echo ERREUR_PRENOM ?></p></div>
                            <?php
                                    }
                                }
                            ?>
                        </div>
                        <?php if (!$_SESSION['estMembre']) { ?>
                            <div class="ChampCompte">
                                <label>Dénomination sociale :</label>
                                <input type="text" name="denominationSocialeCompte" maxlength="50" value=<?php echo '"' . $_SESSION['tabInputsCompte']['denominationSocialeCompte']['valeur'] . '"'?>>
                            </div>
                        <?php } ?>
                        <div class="ChampCompte">
                            <label>Code Postal :</label>
                            <input type="text" name="cpCompte" maxlength="5" value=<?php echo '"' . $_SESSION['tabInputsCompte']['cpCompte']['valeur'] . '"'?>>
                            <?php
                                if ($_SESSION['verifPassModif']){
                                    if (!$_SESSION['tabInputsCompte']['cpCompte']['valide']){
                            ?>
                                        <div class="erreurModifCompte"><img src="images/attention.png"><p><?php echo ERREUR_CODEPOSTAL ?></p></div>
                            <?php
                                    }
                                }
                            ?>
                        </div>
                        <div class="ChampCompte">
                            <label>Ville :</label>
                            <input type="text" name="villeCompte" maxlength="50" value=<?php echo '"' . $_SESSION['tabInputsCompte']['villeCompte']['valeur'] . '"'?>>
                            <?php
                                if ($_SESSION['verifPassModif']){
                                    if (!$_SESSION['tabInputsCompte']['villeCompte']['valide']){
                            ?>
                                        <div class="erreurModifCompte"><img src="images/attention.png"><p><?php echo ERREUR_VILLE ?></p></div>
                            <?php
                                    }
                                }
                            ?>
                        </div>
                        <div class="ChampCompte">
                            <label>Numéro de rue :</label>
                            <input type="text" name="numRueCompte" maxlength="50" value=<?php echo '"' . $_SESSION['tabInputsCompte']['numRueCompte']['valeur'] . '"'?>>
                            <?php
                                if ($_SESSION['verifPassModif']){
                                    if (!$_SESSION['tabInputsCompte']['numRueCompte']['valide']){
                            ?>
                                        <div class="erreurModifCompte"><img src="images/attention.png"><p><?php echo ERREUR_NUMRUE ?></p></div>
                            <?php
                                    }
                                }
                            ?>
                        </div>
                        <div class="ChampCompte">
                            <label>Nom de rue :</label>
                            <input type="text" name="nomRueCompte" maxlength="50" value=<?php echo '"' . $_SESSION['tabInputsCompte']['nomRueCompte']['valeur'] . '"'?>>
                            <?php
                                if ($_SESSION['verifPassModif']){
                                    if (!$_SESSION['tabInputsCompte']['nomRueCompte']['valide']){
                            ?>
                                        <div class="erreurModifCompte"><img src="images/attention.png"><p><?php echo ERREUR_NOMRUE ?></p></div>
                            <?php
                                    }
                                }
                            ?>
                        </div>
                        <div class="ChampCompte">
                            <label>Complément d'adresse :</label>
                            <input type="text" name="complementAdresseCompte" maxlength="100" value=<?php echo '"' . $_SESSION['tabInputsCompte']['complementAdresseCompte']['valeur'] . '"'?>>
                            <?php
                                if ($_SESSION['verifPassModif']){
                                    if (!$_SESSION['tabInputsCompte']['complementAdresseCompte']['valide']){
                            ?>
                                        <div class="erreurModifCompte"><img src="images/attention.png"><p><?php echo ERREUR_COMPLADR ?></p></div>
                            <?php
                                    }
                                }
                            ?>
                        </div>
                        <div class="ChampCompte">
                            <select name="selectPays" id="selectionPays" required <?php if (!$_SESSION['estMembre']) { echo 'disabled'; } ?>>
                                <option value="+49">Allemagne : +49</option>
                                <option value="+43">Autriche : +43</option>
                                <option value="+32">Belgique : +32</option>
                                <option value="+45">Danemark : +45</option>
                                <option value="+34">Espagne : +34</option>
                                <option value="+33" selected>France : +33</option>
                                <option value="+30">Grèce : +30</option>
                                <option value="+36">Hongrie : +36</option>
                                <option value="+91">Inde : +91</option>
                                <option value="+39">Italie : +39</option>
                                <option value="+47">Norvège : +47</option>
                                <option value="+31">Pays-bas : +31</option>
                                <option value="+48">Pologne : +48</option>
                                <option value="+40">Roumanie : +40</option>
                                <option value="+44">Royaume-Uni : +44</option>
                                <option value="+46">Suède : +46</option>
                                <option value="+41">Suisse : +41</option>
                            </select>
                            <?php
                                if (!$_SESSION['estMembre']){
                            ?>
                                <input type="text" name="selectPays" value="+33" hidden>
                            <?php
                                }
                            ?>
                            <label>Numéro de téléphone :</label>
                            <input type="text" name="telCompte" maxlength="11" value=<?php echo '"' . $_SESSION['tabInputsCompte']['telCompte']['valeur'] . '"'?>>
                            <?php
                                if ($_SESSION['verifPassModif']){
                                    if (!$_SESSION['tabInputsCompte']['telCompte']['valide']){
                            ?>
                                        <div class="erreurModifCompte"><img src="images/attention.png"><p><?php echo ERREUR_NUMTEL ?></p></div>
                            <?php
                                    } else if (!$_SESSION['tabInputsCompte']['telCompte']['nonUtilise']){
                            ?>
                                        <div class="erreurModifCompte"><img src="images/attention.png"><p><?php echo ERREUR_TELDANSBDD ?></p></div>
                            <?php
                                    }
                                }
                            ?>
                        </div>
                        <div class="ChampCompte">
                            <label>Adresse-mail :</label>
                            <input type="text" name="mailCompte" maxlength="50" value=<?php echo '"' . $_SESSION['tabInputsCompte']['mailCompte']['valeur'] . '"'?>>
                            <?php
                                if ($_SESSION['verifPassModif']){
                                    if (!$_SESSION['tabInputsCompte']['mailCompte']['valide']){
                            ?>
                                        <div class="erreurModifCompte"><img src="images/attention.png"><p><?php echo ERREUR_MAIL ?></p></div>
                            <?php
                                    } else if (!$_SESSION['tabInputsCompte']['mailCompte']['nonUtilise']){
                            ?>
                                        <div class="erreurModifCompte"><img src="images/attention.png"><p><?php echo ERREUR_MAILDANSBDD ?></p></div>
                            <?php
                                    }
                                }
                            ?>
                        </div>

                        <button id="bnModifierCompte" <?php if ($_SESSION['estMembre']) { echo 'class="buttonMembre"'; } else { echo 'class="buttonPro"'; } ?> type="submit" name="bnModifInfos"><p>Modifier</p><img src="images/editer-blanc.png"></button>
                    </form>
                    <a href="./details_compte.php"><button <?php if ($_SESSION['estMembre']) { echo 'class="buttonMembre"'; } else { echo 'class="buttonPro"'; } ?>><p>Annuler</p></button></a>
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

<?php
} else{
    $_SESSION['verifPassModif'] = true;

    global $dbh;

    $tabInputs = [
        'nomCompte' => [
            'valide' => false,
            'valeur' => $_POST['nomCompte']
        ],

        'prenomCompte' => [
            'valide' => false,
            'valeur' => $_POST['prenomCompte']
        ],

        'villeCompte' => [
            'valide' => false,
            'valeur' => $_POST['villeCompte']
        ],

        'cpCompte' => [
            'valide' => false,
            'valeur' => $_POST['cpCompte']
        ],

        'numRueCompte' => [
            'valide' => false,
            'valeur' => $_POST['numRueCompte']
        ],

        'nomRueCompte' => [
            'valide' => false,
            'valeur' => $_POST['nomRueCompte']
        ],

        'complementAdresseCompte' => [
            'valide' => false,
            'valeur' => $_POST['complementAdresseCompte']
        ],

        'telCompte' => [
            'valide' => false,
            'nonUtilise' => true,
            'valeur' => $_POST['telCompte']
        ],
        
        'mailCompte' => [
            'valide' => false,
            'nonUtilise' => true,
            'valeur' => $_POST['mailCompte']
        ]
    ];

    if (array_search('denominationSocialeCompte',array_keys($_POST))){
        $tabInputs['denominationSocialeCompte']=$_POST['denominationSocialeCompte'];
    }

    if(preg_match('/^[a-zA-ZÀ-ÿ\s-]+$/', $tabInputs['nomCompte']['valeur'])) { // Ne doit contenir que des lettres + tirets + espaces
        $tabInputs['nomCompte']['valide'] = true;
    }

    if(preg_match('/^[a-zA-ZÀ-ÿ\s-]+$/', $tabInputs['prenomCompte']['valeur'])) { // Ne doit contenir que des lettres + tirets + espaces
        $tabInputs['prenomCompte']['valide'] = true;
    }

    if(preg_match('/^[a-zA-ZÀ-ÿ\s-]+$/', $tabInputs['villeCompte']['valeur'])) { // Ne doit contenir que des lettres + tirets + espaces
        $tabInputs['villeCompte']['valide'] = true;
    }

    // Doit contenir 5 chiffres et uniquement les codes postaux qui existent en Bretagne
    if(preg_match('/^(22(000|[1-7]\d{2}|800)|29(000|[1-9]\d{2}|990)|35(000|[1-8]\d{2}|960)|56(000|[1-6]\d{2}|950))$/', $tabInputs['cpCompte']['valeur'])) {
        $tabInputs['cpCompte']['valide'] = true;
    }

    if($tabInputs['numRueCompte']['valeur']=='' || preg_match('/^[0-9]{1,3}$/', $tabInputs['numRueCompte']['valeur'])) { // Ne doit contenir que des chiffres
        $tabInputs['numRueCompte']['valide'] = true;
    }

    if(preg_match("/^['a-zA-ZÀ-ÿ\s-]+$/", $tabInputs['nomRueCompte']['valeur'])) { // Ne doit contenir que des lettres et des espaces et des tirets
        $tabInputs['nomRueCompte']['valide'] = true;
    }

    // Ne doit contenir que des lettres et des espaces et des tirets et des chiffres (ou doit être vide)
    if(preg_match('/^[a-zA-ZÀ-ÿ0-9\s-]+$/', $tabInputs['complementAdresseCompte']['valeur']) || $tabInputs['complementAdresseCompte']['valeur'] == '') {
        $tabInputs['complementAdresseCompte']['valide'] = true;
    }

    // Si numéro en France, doit contenir 9 chiffres et commencer par un chiffre autre que 0 | peut avoir des espaces ou non
    if($tabInputs['telCompte']['valeur']=='' || ($_POST['selectPays']=='+33' && preg_match('/^(0?[1-9]((\d{8})|( [0-9]{2}){4}))$/', $tabInputs['telCompte']['valeur']))) {
        $tabInputs['telCompte']['valide'] = true;
    // Autrement se base sur filtre de la BDD
    } else if ($tabInputs['telCompte']['valeur']=='' || ($_POST['selectPays']!='+33' && preg_match('/^\+?(\d{1,3})?[-.\s]?(\(?\d{1,4}\)?)?[-.\s]?\d{1,4}[-.\s]?\d{1,4}[-.\s]?\d{1,9}$/', $tabInputs['telCompte']['valeur']))){
        $tabInputs['telCompte']['valide'] = true;
    }
    if ($tabInputs['telCompte']['valeur']!='' && telDejaDansBDD($tabInputs['telCompte']['valeur'], $_POST['selectPays'], $_SESSION['identifiant'])) {
        $tabInputs['telCompte']['nonUtilise'] = false;
    }

    if (preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $tabInputs['mailCompte']['valeur'])) {
        $tabInputs['mailCompte']['valide'] = true;
    }
    if (mailDejaDansBDD($tabInputs['mailCompte']['valeur'])) {
        $tabInputs['mailCompte']['nonUtilise'] = false;
    }

    if ($tabInputs['nomCompte']['valide'] && $tabInputs['prenomCompte']['valide'] && $tabInputs['villeCompte']['valide']
        && $tabInputs['cpCompte']['valide'] && $tabInputs['numRueCompte']['valide'] && $tabInputs['nomRueCompte']['valide']
        && $tabInputs['complementAdresseCompte']['valide'] && $tabInputs['mailCompte']['valide'] && $tabInputs['telCompte']['valide']
        && $tabInputs['telCompte']['nonUtilise'] && $tabInputs['mailCompte']['nonUtilise']){

            if ($_SESSION['estMembre']){
                updateInfosCompte($_SESSION['identifiant'], $tabInputs['nomCompte']['valeur'], $tabInputs['prenomCompte']['valeur'],
                $tabInputs['telCompte']['valeur'], $_POST['selectPays'], $tabInputs['mailCompte']['valeur'], $tabInputs['villeCompte']['valeur'],
                $tabInputs['cpCompte']['valeur'], $tabInputs['numRueCompte']['valeur'], $tabInputs['nomRueCompte']['valeur'],
                $tabInputs['complementAdresseCompte']['valeur']);
            } else if ($_SESSION['estPrive']){
                updateInfosCompte($_SESSION['identifiant'], $tabInputs['nomCompte']['valeur'], $tabInputs['prenomCompte']['valeur'],
                $tabInputs['telCompte']['valeur'], $_POST['selectPays'], $tabInputs['mailCompte']['valeur'], $tabInputs['villeCompte']['valeur'],
                $tabInputs['cpCompte']['valeur'], $tabInputs['numRueCompte']['valeur'], $tabInputs['nomRueCompte']['valeur'],
                $tabInputs['complementAdresseCompte']['valeur'], $tabInputs['denominationSocialeCompte']['valeur'], true);
            } else{
                updateInfosCompte($_SESSION['identifiant'], $tabInputs['nomCompte']['valeur'], $tabInputs['prenomCompte']['valeur'],
                $tabInputs['telCompte']['valeur'], $_POST['selectPays'], $tabInputs['mailCompte']['valeur'], $tabInputs['villeCompte']['valeur'],
                $tabInputs['cpCompte']['valeur'], $tabInputs['numRueCompte']['valeur'], $tabInputs['nomRueCompte']['valeur'],
                $tabInputs['complementAdresseCompte']['valeur'], $tabInputs['denominationSocialeCompte']);
            }

            // Coupe la connexion à la base de données
            global $dbh;
            $dbh=null;

            $_SESSION['verifPassModif'] = false; // On passe à false pour une autre création de compte
            header("Location: ./details_compte.php");
            exit();

    } else{
        // On renvoie l'utilisateur vers la page de connexion pour qu'il réessaye en cas d'erreur
        $_SESSION['tabInputsCompte'] = $tabInputs;

        // Coupe la connexion à la base de données
        global $dbh;
        $dbh=null;

        header("Location: ./modif_compte_infos.php");
        exit();
    }
}
?>
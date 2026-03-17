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
    define("ERREUR_CODEPOSTAL", "Code postal incorrect");
    define("ERREUR_NUMRUE", "Numéro de rue incorrect");
    define("ERREUR_NOMRUE", "Le nom de la rue ne doit contenir que des lettres, des espaces, des tirets et des apostrophes");
    define("ERREUR_COMPLADR", "Le complément d'adresse ne doit contenir que des lettres, des espaces, des tirets et des chiffres");
    define("ERREUR_NUMTEL", "Le numéro de téléphone est invalide");
    define("ERREUR_MAIL", "L'adresse mail doit au moins contenir un @, un point et une extension valide");
    define("ERREUR_MAILDANSBDD", "L'adresse mail est déjà utilisée par un autre compte");
    define("ERREUR_TELDANSBDD", "Ce numéro est déjà utilisé par un autre compte");

    // -- Initialisation des variables de session
    if (!isset($_SESSION['verifPassMembre'])){ // On vérifie si la variable a déjà été initialisée
        $_SESSION['verifPassMembre'] = false; // Verifie si la vérification des données a déjà été faite
    }

    // Sert lors d'une première création de compte ou lorsqu'une création à déjà été faite
    // (ça permet notamment de supprimer les données précedemment entrées)
    // TODO : A changer
    if (!$_SESSION['verifPassMembre']){
        $_SESSION['tabInputsMembre'] = [
            'nomMembre' => [
                'valide' => false,
                'valeur' => ''
            ],

            'prenomMembre' => [
                'valide' => false,
                'valeur' => ''
            ],

            'villeMembre' => [
                'valide' => false,
                'valeur' => ''
            ],

            'codePostalMembre' => [
                'valide' => false,
                'valeur' => ''
            ],

            'numRueMembre' => [
                'valide' => false,
                'valeur' => ''
            ],

            'nomRueMembre' => [
                'valide' => false,
                'valeur' => ''
            ],

            'complementAdrMembre' => [
                'valide' => false,
                'valeur' => ''
            ],

            'numTelMembre' => [
                'valide' => false,
                'nonUtilise' => true,
                'valeur' => ''
            ],
            
            'mailMembre' => [
                'valide' => false,
                'nonUtilise' => true,
                'valeur' => ''
            ],

            'pseudoMembre' => [
                'valeur' => ''
            ],

            'mdpMembre' => [
                'valeur' => ''
            ]
        ];
    }

    /*
    On vérifie si les données ont déjà été inscrites
    -> Si non, on affiche le formulaire
    -> Si oui, on vérifie les données entrées
    */
    if(!isset($_POST['mdpDemandeMembre'])){
?>

<!DOCTYPE html>
<html>
   <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Création d'un compte Membre</title>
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
            <div id="creationCompteMembre">
                <h1>Création d'un compte Membre</h1>
                    <form action="creaCompteMembre.php" method="post" id="formulaireCreaMembre">
                        <div class="creaCompte">
                            <h2 class="h2Membre">Vos informations</h2>
                            
                            <div>
                                <div class="creaForm">
                                    <!-- On va intégrer une valeur par défaut pour chaque champ -> la valeur sera vide si la vérification n'est jamais passée -->
                                    <input type="text" id="nomMembre" name="nomMembre" maxlength="50" value=<?php echo '"'.$_SESSION['tabInputsMembre']['nomMembre']['valeur'].'"'?> required>
                                    <label for="nomMembre">Nom</label>
                                    <?php
                                        if ($_SESSION['verifPassMembre']){
                                            if (!$_SESSION['tabInputsMembre']['nomMembre']['valide']){
                                    ?>
                                                <div class="erreurCreaMembre"><img src="images/attention.png"><p><?php echo ERREUR_NOM ?></p></div>
                                    <?php
                                            }
                                        }
                                    ?>
                                </div>
                                <div class="creaForm">
                                    <input type="text" id="prenomMembre" name="prenomMembre" maxlength="50" value=<?php echo '"'.$_SESSION['tabInputsMembre']['prenomMembre']['valeur'].'"'?> required>
                                    <label for="prenomMembre">Prenom</label>
                                    <?php
                                        if ($_SESSION['verifPassMembre']){
                                            if (!$_SESSION['tabInputsMembre']['prenomMembre']['valide']){
                                    ?>
                                                <div class="erreurCreaMembre"><img src="images/attention.png"><p><?php echo ERREUR_PRENOM ?></p></div>
                                    <?php
                                            }
                                        }
                                    ?>
                                </div>
                            </div>

                            <div>
                                <div class="creaForm">
                                    <input type="text" id="codePostalMembre" name="codePostalMembre" maxlength="5" value=<?php echo '"'.$_SESSION['tabInputsMembre']['codePostalMembre']['valeur'].'"'?> required>
                                    <label for="codePostalMembre">Code Postal</label>
                                    <?php
                                        if ($_SESSION['verifPassMembre']){
                                            if (!$_SESSION['tabInputsMembre']['codePostalMembre']['valide']){
                                    ?>
                                                <div class="erreurCreaMembre"><img src="images/attention.png"><p><?php echo ERREUR_CODEPOSTAL ?></p></div>
                                    <?php
                                            }
                                        }
                                    ?>
                                </div>
                                <div class="creaForm">
                                    <input type="text" id="villeMembre" name="villeMembre" maxlength="50" value=<?php echo '"'.$_SESSION['tabInputsMembre']['villeMembre']['valeur'].'"'?> required>
                                    <label for="villeMembre">Ville</label>
                                    <?php
                                        if ($_SESSION['verifPassMembre']){
                                            if (!$_SESSION['tabInputsMembre']['villeMembre']['valide']){
                                    ?>
                                                <div class="erreurCreaMembre"><img src="images/attention.png"><p><?php echo ERREUR_VILLE ?></p></div>
                                    <?php
                                            }
                                        }
                                    ?>
                                </div>
                            </div>

                            <div>
                                <div class="creaForm">
                                    <input type="text" id="numRueMembre" name="numRueMembre" title="Numéro de rue" placeholder="N° Rue" maxlength="3" value=<?php echo '"'.$_SESSION['tabInputsMembre']['numRueMembre']['valeur'].'"'?>>
                                    <?php
                                        if ($_SESSION['verifPassMembre']){
                                            if (!$_SESSION['tabInputsMembre']['numRueMembre']['valide']){
                                    ?>
                                                <div class="erreurCreaMembre"><img src="images/attention.png"><p><?php echo ERREUR_NUMRUE ?></p></div>
                                    <?php
                                            }
                                        }
                                    ?>
                                </div>
                                <div class="creaForm">
                                    <input type="text" id="nomRueMembre" name="nomRueMembre" maxlength="50" value=<?php echo '"'.$_SESSION['tabInputsMembre']['nomRueMembre']['valeur'].'"'?> required>
                                    <label for="nomRueMembre">Nom de Rue</label>
                                    <?php
                                        if ($_SESSION['verifPassMembre']){
                                            if (!$_SESSION['tabInputsMembre']['nomRueMembre']['valide']){
                                    ?>
                                                <div class="erreurCreaMembre"><img src="images/attention.png"><p><?php echo ERREUR_NOMRUE ?></p></div>
                                    <?php
                                            }
                                        }
                                    ?>
                                </div>
                            </div>

                            <div>
                                <div class="creaForm">
                                        <input type="text" id="complementAdrMembre" name="complementAdrMembre" maxlength="100" value=<?php echo '"'.$_SESSION['tabInputsMembre']['complementAdrMembre']['valeur'].'"'?> placeholder="Compl. Adr.">
                                        <?php
                                            if ($_SESSION['verifPassMembre']){
                                                if (!$_SESSION['tabInputsMembre']['complementAdrMembre']['valide']){
                                        ?>
                                                    <div class="erreurCreaMembre"><img src="images/attention.png"><p><?php echo ERREUR_COMPLADR ?></p></div>
                                        <?php
                                                }
                                            }
                                        ?>
                                </div>
                            </div>

                            <div>
                                <div class="creaForm">
                                    <select name="selectPays" id="selectionPays" required>
                                        <option value="+49">Allemagne : +49</option>
                                        <option value="+43">Autriche : +43</option>
                                        <option value="+32">Belgique : +32</option>
                                        <option value="+45">Danemark : +45</option>
                                        <option value="+34">Espagne : +34</option>
                                        <option value="+33" selected>France : +33</option>
                                        <option value="+30">Grèce : +30</option>
                                        <option value="+36">Hongrie : +36</option>
                                        <option value="+39">Italie : +39</option>
                                        <option value="+91">Inde : +91</option>
                                        <option value="+47">Norvège : +47</option>
                                        <option value="+31">Pays-bas : +31</option>
                                        <option value="+48">Pologne : +48</option>
                                        <option value="+40">Roumanie : +40</option>
                                        <option value="+44">Royaume-Uni : +44</option>
                                        <option value="+46">Suède : +46</option>
                                        <option value="+41">Suisse : +41</option>
                                    </select>
                                    <input type="text" id="numTelMembre" name="numTelMembre" placeholder="Téléphone" maxlength="11" value=<?php echo '"'.$_SESSION['tabInputsMembre']['numTelMembre']['valeur'].'"'?>>
                                    <?php
                                        if ($_SESSION['verifPassMembre']){
                                            if (!$_SESSION['tabInputsMembre']['numTelMembre']['nonUtilise']){
                                    ?>
                                                <div class="erreurCreaMembre"><img src="images/attention.png"><p><?php echo ERREUR_TELDANSBDD ?></p></div>
                                    <?php
                                            } else if (!$_SESSION['tabInputsMembre']['numTelMembre']['valide']){
                                    ?>
                                                <div class="erreurCreaMembre"><img src="images/attention.png"><p><?php echo ERREUR_NUMTEL ?></p></div>
                                    <?php
                                            }
                                        }
                                    ?>
                                </div>
                                <div class="creaForm">
                                    <input type="text" id="mailMembre" name="mailMembre" maxlength="50" value=<?php echo '"'.$_SESSION['tabInputsMembre']['mailMembre']['valeur'].'"'?> required>
                                    <label for="mailMembre">E-mail</label>
                                    <?php
                                        if ($_SESSION['verifPassMembre']){
                                            if (!$_SESSION['tabInputsMembre']['mailMembre']['nonUtilise']){
                                    ?>
                                                <div class="erreurCreaMembre"><img src="images/attention.png"><p><?php echo ERREUR_MAILDANSBDD ?></p></div>
                                    <?php
                                            } else if (!$_SESSION['tabInputsMembre']['mailMembre']['valide']){
                                    ?>
                                                <div class="erreurCreaMembre"><img src="images/attention.png"><p><?php echo ERREUR_MAIL ?></p></div>
                                    <?php
                                            }
                                        }
                                    ?>
                                </div>
                            </div>
                        </div>

                        <div class="creaCompte">
                            <h2 class="h2Membre">Votre nouveau compte</h2>
                            
                            <div id="pseudoDiv" class="creaForm">
                                <input type="text" id="pseudo" name="pseudo" value=<?php echo '"'.$_SESSION['tabInputsMembre']['pseudoMembre']['valeur'].'"'?> required>
                                <label for="pseudo">Pseudonyme</label>
                            </div>
                            <div id="MDP" class="creaForm">
                                <input type="password" id="mdpDemandeMembre" name="mdpDemandeMembre" value="<?php echo $_SESSION['tabInputsMembre']['mdpMembre']['valeur'] ?>" required>
                                <label for="mdpDemandeMembre">Votre mot de passe</label>
                                <div id="checkboxShowMDP">
                                    <input type="checkbox" onclick="toggleAffichageMDP()">
                                    <p>Montrer le mot de passe</p>
                                </div>

                                <div class="eyeIcon" onclick="toggleAffichageMDP_mobile()" aria-label="Toggle password visibility">
                                    <img id="eyeOpen" src="images/eye.png" alt="Show Password" style="display: block;">
                                    <img id="eyeClosed" src="images/view.png" alt="Hide Password" style="display: none;">
                                </div>
                            </div>
                            <div class="infosMDP">
                                <p id="longueurMDP" class="testMDP">Doit avoir au moins 14 caractères</p>
                                <p id="majMDP" class="testMDP">Doit contenir au moins une majuscule</p>
                                <p id="minMDP" class="testMDP">Doit contenir au moins une minuscule</p>
                                <p id="chiffreMDP" class="testMDP">Doit contenir au moins un chiffre</p>
                                <p id="caracSpecialMDP" class="testMDP">Doit contenir au moins un caractère spécial parmis : @#%*+-_=!?|~</p>
                                <p id="testInfosMDP" class="testMDP">Ne doit pas contenir d'informations personnelles</p>
                            </div>
                            <div id="MDPConfirm" class="creaForm">
                                <!-- On désactive le copier/coller et l'autocomplétion pour le mot de passe -->
                                <input type="password" id="mdpConfMembre" name="mdpConfMembre" autocomplete="off" required>
                                <label for="mdpConfMembre">Confirmer mot de passe</label>
                                <img id="validationMDP" src="images/cocher.png">
                            </div>

                            <button id="boutonCreationMembre" class="boutonMembre" type="submit" name="confirmCreaMembre"><p>Créer mon compte</p><img src="images/compte.png"></button>

                            <script>
                            // -- Elements HTML --
                            // - Formulaire
                            var formulaire = document.getElementById('formulaireCreaMembre');

                            // - Elements input informations
                            var tabInfos = [document.getElementById('nomMembre'), document.getElementById('prenomMembre'),
                            document.getElementById('villeMembre'), document.getElementById('codePostalMembre'),
                            document.getElementById('nomRueMembre'), document.getElementById('complementAdrMembre'),
                            document.getElementById('numTelMembre'), document.getElementById('mailMembre'),
                            document.getElementById('pseudo')];

                            // - Elements input et button MDP
                            var mdp = document.getElementById('mdpDemandeMembre');
                            var mdpConf=document.getElementById('mdpConfMembre');
                            var divMdpConf = document.getElementById('MDPConfirm');
                            var validationMDP = document.getElementById('validationMDP');
                            var boutonCreationMembre = document.getElementById('boutonCreationMembre');

                            // - Elements p
                            var elementPLongueur = document.getElementById('longueurMDP');
                            var elementPMaj = document.getElementById('majMDP');
                            var elementPMin = document.getElementById('minMDP');
                            var elementPChiffre = document.getElementById('chiffreMDP');
                            var elementPCaracSpecial = document.getElementById('caracSpecialMDP');
                            var elementPTestInfos = document.getElementById('testInfosMDP');

                            // -- Critères de validation --
                            var longueur = false;
                            var majuscule = false;
                            var minuscule = false;
                            var chiffre = false;
                            var caracSpecial = false;
                            var testInfos=true;

                            function verifboutonMembre(){
                                if (mdp.value === mdpConf.value) {
                                    validationMDP.style.display = 'block';
                                    boutonCreationMembre.style.display = 'flex';
                                } else {
                                    validationMDP.style.display = 'none';
                                    boutonCreationMembre.style.display = 'none';
                                }
                            }

                            function verifMDPCriteresBase(){
                                let valeurMDP=mdp.value;

                                // Tests de validation
                                longueur = valeurMDP.length >= 14;
                                majuscule = /[A-Z]/.test(valeurMDP);
                                minuscule = /[a-z]/.test(valeurMDP);
                                chiffre = /\d/.test(valeurMDP);
                                caracSpecial = /[!@#%*+=_-]+/.test(valeurMDP);

                                // Modification des couleurs en fonction des critères
                                elementPLongueur.style.display = longueur ? 'none' : 'inline';
                                elementPMaj.style.display = majuscule ? 'none' : 'inline';
                                elementPMin.style.display = minuscule ? 'none' : 'inline';
                                elementPChiffre.style.display = chiffre ? 'none' : 'inline';
                                elementPCaracSpecial.style.display = caracSpecial ? 'none' : 'inline';
                            }

                            function verifMDPCriteres(event=null){ // Vérifie si le MDP contient les informations personnelles précedemment inscrites
                                var regexSpace= /\s/g; // Regex pour supprimer les espaces
                                var mdpValeur = ((mdp.value).toLowerCase()).replace(regexSpace,""); // Pour comparer, on met tout en minuscule et on supprime les espaces

                                testInfos=true; // On réinitialise la variable de test à chaque fois qu'on vérifie les informations

                                for (let champInfo of tabInfos) {
                                    var champ = (((champInfo.value).toLowerCase()).replace(regexSpace,""));
                                    if (champ.length>0 && mdpValeur.includes(champ)) { // Si le mot de passe contient des informations personnelles, on refuse le mot de passe
                                        testInfos=false;
                                    }
                                }

                                elementPTestInfos.style.display = testInfos ? 'none' : 'inline';

                                // On vérifie le reste des infos après le changement d'un champ (car autrement les vérifications se font en même temps et ça pose des problèmes)
                                if (event != null){
                                    if (event.target === mdp){
                                        verifMDPCriteresBase();
                                    }
                                }

                                // Vérifie si les critères sont respectés et affiche l'input de confirmation de MDP
                                if (longueur && majuscule && minuscule && chiffre && caracSpecial && testInfos){
                                    divMdpConf.style.display='flex';
                                    verifboutonMembre(); // On recompare les MDP
                                }
                                else{
                                    divMdpConf.style.display='none';
                                }
                            }

                            function toggleAffichageMDP(){
                                if (mdp.type === "password"){
                                    mdp.type = "text";
                                }
                                else{
                                    mdp.type = "password";
                                }
                            }
                            function toggleAffichageMDP_mobile() {
                                const passwordField = document.getElementById('mdpDemandeMembre');
                                const eyeOpen = document.getElementById('eyeOpen');
                                const eyeClosed = document.getElementById('eyeClosed');

                                if (passwordField.type === 'password') {
                                    // Show the password
                                    passwordField.type = 'text';
                                    eyeOpen.style.display = 'none';
                                    eyeClosed.style.display = 'block';
                                } else {
                                    // Hide the password
                                    passwordField.type = 'password';
                                    eyeOpen.style.display = 'block';
                                    eyeClosed.style.display = 'none';
                                }
                            }

                            
                            </script>

                            <!-- Verification du mot de passe -->
                            <?php
                                // On vérifie si le mot de passe est correct dans le cas où la vérification est passé
                                if ($_SESSION['verifPassMembre']){
                            ?>
                                    <script>
                                    verifMDPCriteresBase();
                                    verifMDPCriteres();
                                    verifboutonMembre();
                                    </script>
                            <?php
                                }
                            ?>

                            <script>
                            formulaire.addEventListener('input', verifMDPCriteres);

                            mdpConf.addEventListener('input', verifboutonMembre);

                            // On empêche la soumission du formulaire lorsque l'utilisateur appuie sur la touche "Enter"
                            formulaire.addEventListener('keydown', function(event) {
                                if (event.key === 'Enter') {
                                    event.preventDefault(); // Empêche la soumission du formulaire
                                }
                            });
                            </script>

                        </div>
                    </form>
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
        $_SESSION['verifPassMembre'] = true; // La vérification se passe

        require_once('fonctionsBDD.php');
        require_once('db_connection.php');
        global $dbh;

        $tabInputs = [
            'nomMembre' => [
                'valide' => false,
                'valeur' => $_POST['nomMembre']
            ],

            'prenomMembre' => [
                'valide' => false,
                'valeur' => $_POST['prenomMembre']
            ],

            'villeMembre' => [
                'valide' => false,
                'valeur' => $_POST['villeMembre']
            ],

            'codePostalMembre' => [
                'valide' => false,
                'valeur' => $_POST['codePostalMembre']
            ],

            'numRueMembre' => [
                'valide' => false,
                'valeur' => $_POST['numRueMembre']
            ],

            'nomRueMembre' => [
                'valide' => false,
                'valeur' => $_POST['nomRueMembre']
            ],

            'complementAdrMembre' => [
                'valide' => false,
                'valeur' => $_POST['complementAdrMembre']
            ],

            'numTelMembre' => [
                'valide' => false,
                'nonUtilise' => true,
                'valeur' => $_POST['numTelMembre']
            ],
            
            'mailMembre' => [
                'valide' => false,
                'nonUtilise' => true,
                'valeur' => $_POST['mailMembre']
            ],

            'pseudoMembre' => [
                'valeur' => $_POST['pseudo']
            ],

            'mdpMembre' => [
                'valeur' => $_POST['mdpDemandeMembre']
            ]
        ];

        if(preg_match('/^[a-zA-ZÀ-ÿ\s-]+$/', $tabInputs['nomMembre']['valeur'])) { // Ne doit contenir que des lettres + tirets + espaces
            $tabInputs['nomMembre']['valide'] = true;
        }

        if(preg_match('/^[a-zA-ZÀ-ÿ\s-]+$/', $tabInputs['prenomMembre']['valeur'])) { // Ne doit contenir que des lettres + tirets + espaces
            $tabInputs['prenomMembre']['valide'] = true;
        }

        if(preg_match('/^[a-zA-ZÀ-ÿ\s-]+$/', $tabInputs['villeMembre']['valeur'])) { // Ne doit contenir que des lettres + tirets + espaces
            $tabInputs['villeMembre']['valide'] = true;
        }

        // Doit contenir 5 chiffres et uniquement les codes postaux qui existent en Bretagne
        if(preg_match('/^\d{3,10}$|^[A-Za-z0-9]{1,4} ?[A-Za-z0-9]{2,4} ?[A-Za-z0-9]{1,4}$/', $tabInputs['codePostalMembre']['valeur'])) {
            $tabInputs['codePostalMembre']['valide'] = true;
        }

        if($tabInputs['numRueMembre']['valeur']=='' || preg_match('/^[0-9]{1,3}$/', $tabInputs['numRueMembre']['valeur'])) { // Ne doit contenir que des chiffres
            $tabInputs['numRueMembre']['valide'] = true;
        }

        if(preg_match("/^['a-zA-ZÀ-ÿ\s-]+$/", $tabInputs['nomRueMembre']['valeur'])) { // Ne doit contenir que des lettres et des espaces et des tirets
            $tabInputs['nomRueMembre']['valide'] = true;
        }

        // Ne doit contenir que des lettres et des espaces et des tirets et des chiffres (ou doit être vide)
        if(preg_match('/^[a-zA-ZÀ-ÿ0-9\s-]+$/', $tabInputs['complementAdrMembre']['valeur']) || $tabInputs['complementAdrMembre']['valeur'] == '') {
            $tabInputs['complementAdrMembre']['valide'] = true;
        }

        // Si numéro en France, doit contenir 9 chiffres et commencer par un chiffre autre que 0 | peut avoir des espaces ou non
        if($tabInputs['numTelMembre']['valeur']=='' || ($_POST['selectPays']=='+33' && preg_match('/^(0?[1-9]((\d{8})|( [0-9]{2}){4}))$/', $tabInputs['numTelMembre']['valeur']))) {
            $tabInputs['numTelMembre']['valide'] = true;
        // Autrement se base sur filtre de la BDD
        } else if ($tabInputs['numTelMembre']['valeur']=='' || ($_POST['selectPays']!='+33' && preg_match('/^\+?(\d{1,3})?[-.\s]?(\(?\d{1,4}\)?)?[-.\s]?\d{1,4}[-.\s]?\d{1,4}[-.\s]?\d{1,9}$/', $tabInputs['numTelMembre']['valeur']))){
            $tabInputs['numTelMembre']['valide'] = true;
        }
        if ($tabInputs['numTelMembre']['valeur']!='' && telDejaDansBDD($tabInputs['numTelMembre']['valeur'], $_POST['selectPays'])) {
            $tabInputs['numTelMembre']['nonUtilise'] = false;
        }

        if (preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $tabInputs['mailMembre']['valeur'])) { // Vérification de l'adresse mail par filtre fourni par PHP
            $tabInputs['mailMembre']['valide'] = true;
        }
        if (mailDejaDansBDD($tabInputs['mailMembre']['valeur'])) {
            $tabInputs['mailMembre']['nonUtilise'] = false;
        }

        if ($tabInputs['nomMembre']['valide'] && $tabInputs['prenomMembre']['valide'] && $tabInputs['villeMembre']['valide'] &&
        $tabInputs['codePostalMembre']['valide'] && $tabInputs['numRueMembre']['valide'] && $tabInputs['nomRueMembre']['valide'] &&
        $tabInputs['complementAdrMembre']['valide'] && $tabInputs['numTelMembre']['valide'] && $tabInputs['mailMembre']['valide'] &&
        $tabInputs['numTelMembre']['nonUtilise'] && $tabInputs['mailMembre']['nonUtilise']) {

            insererMembreDansBDD($tabInputs['mdpMembre']['valeur'], $tabInputs['nomMembre']['valeur'], $tabInputs['prenomMembre']['valeur'],
            $tabInputs['numTelMembre']['valeur'], $_POST['selectPays'], $tabInputs['mailMembre']['valeur'], $tabInputs['pseudoMembre']['valeur'],
            $tabInputs['villeMembre']['valeur'], $tabInputs['codePostalMembre']['valeur'], $tabInputs['numRueMembre']['valeur'],
            $tabInputs['nomRueMembre']['valeur'], $tabInputs['complementAdrMembre']['valeur']);

            // On connecte directement l'utilisateur
            $_SESSION['identifiant'] = getIdFromMail($tabInputs['mailMembre']['valeur']);
            $_SESSION['estMembre'] = true;
            $_SESSION['estPrive'] = false;

            setEnLigneCompte($_SESSION['identifiant'], $_SESSION['estMembre'], $_SESSION['estPrive']);

            // Coupe la connexion à la base de données
            global $dbh;
            $dbh=null;

            $_SESSION['verifPassMembre'] = false; // On passe à false pour une autre création de compte
            header("Location: ./liste_offres_M_V.php");
            exit();
        } else{
            // On renvoie l'utilisateur vers la page de connexion pour qu'il réessaye en cas d'erreur
            $_SESSION['tabInputsMembre'] = $tabInputs;

            // Coupe la connexion à la base de données
            global $dbh;
            $dbh=null;

            header("Location: ./creaCompteMembre.php");
            exit();
        }
    }
?>
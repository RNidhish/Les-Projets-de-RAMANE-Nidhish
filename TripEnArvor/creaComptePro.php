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
    define("ERREUR_SIREN", "Le numéro de SIREN doit contenir 9 chiffres");
    define("ERREUR_MAILDANSBDD", "L'adresse mail est déjà utilisée par un autre compte");
    define("ERREUR_TELDANSBDD", "Ce numéro est déjà utilisé par un autre compte");
    define("ERREUR_SIRENDANSBDD", "Ce numéro de SIREN est déjà utilisé par un autre compte");

    define("COULEUR_SECONDAIRE", "#049B7F");

    // -- Initialisation des variables de session
    if (!isset($_SESSION['verifPassPro'])){ // On vérifie si la variable a déjà été initialisée
        $_SESSION['verifPassPro'] = false; // Verifie si la vérification des données a déjà été faite
    }

    // Sert lors d'une première création de compte ou lorsqu'une création à déjà été faite
    // (ça permet notamment de supprimer les données précedemment entrées)
    if (!$_SESSION['verifPassPro']){
        $_SESSION['tabInputsPro'] = [
            'nomPro' => [
                'valide' => false,
                'valeur' => ''
            ],

            'prenomPro' => [
                'valide' => false,
                'valeur' => ''
            ],

            'villePro' => [
                'valide' => false,
                'valeur' => ''
            ],

            'codePostalPro' => [
                'valide' => false,
                'valeur' => ''
            ],

            'numRuePro' => [
                'valide' => false,
                'valeur' => ''
            ],

            'nomRuePro' => [
                'valide' => false,
                'valeur' => ''
            ],

            'complementAdrPro' => [
                'valide' => false,
                'valeur' => ''
            ],

            'numTelPro' => [
                'valide' => false,
                'nonUtilise' => true,
                'valeur' => ''
            ],
            
            'mailPro' => [
                'valide' => false,
                'nonUtilise' => true,
                'valeur' => ''
            ],

            'denominationSociale' => [
                'valeur' => ''
            ],

            'siren' => [
                'valide' => true, // On le met en defaut true au cas ou il n'y a pas de SIREN
                'nonUtilise' => true,
                'valeur' => ''
            ],

            'mdpPro' => [
                'valeur' => ''
            ]
        ];
    }

    /*
    On vérifie si les données ont déjà été inscrites
    -> Si non, on affiche le formulaire
    -> Si oui, on vérifie les données entrées
    */
    if(!isset($_POST['mdpDemandePro'])){
?>

<!DOCTYPE html>
<html>
   <head>
        <meta charset="utf-8">
        <title>Création d'un compte professionnel</title>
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
            <div id="creationComptePro">
                <h1>Création d'un compte Professionnel</h1>
                    <form action="creaComptePro.php" method="post" id="formulaireCreaPro">
                        <div class="creaCompte">
                        <h2 class="h2Pro">Vos informations</h2>
                        
                        <div>
                            <div class="creaForm">
                                <!-- On va intégrer une valeur par défaut pour chaque champ -> la valeur sera vide si la vérification n'est jamais passée -->
                                <input type="text" id="nomPro" name="nomPro" maxlength="50" value=<?php echo '"'.$_SESSION['tabInputsPro']['nomPro']['valeur'].'"'?> required>
                                <label for="nomPro">Nom</label>
                                <?php
                                    if ($_SESSION['verifPassPro']){
                                        if (!$_SESSION['tabInputsPro']['nomPro']['valide']){
                                ?>
                                            <div class="erreurCreaPro"><img src="images/attention.png"><p><?php echo ERREUR_NOM ?></p></div>
                                <?php
                                        }
                                    }
                                ?>
                            </div>
                            <div class="creaForm">
                                <input type="text" id="prenomPro" name="prenomPro" maxlength="50" value=<?php echo '"'.$_SESSION['tabInputsPro']['prenomPro']['valeur'].'"'?> required>
                                <label for="prenomPro">Prenom</label>
                                <?php
                                    if ($_SESSION['verifPassPro']){
                                        if (!$_SESSION['tabInputsPro']['prenomPro']['valide']){
                                ?>
                                            <div class="erreurCreaPro"><img src="images/attention.png"><p><?php echo ERREUR_PRENOM ?></p></div>
                                <?php
                                        }
                                    }
                                ?>
                            </div>
                        </div>

                        <div>
                            <div class="creaForm">
                                <select id="selectOrga" class="selectTypeOrga" name="typeOrga" required>
                                    <option class="selectParDefaut" value="" selected disabled hidden>Type d'organisation :</option>
                                    <option value="publique">Publique</option>
                                    <option value="privee">Privée</option>
                                </select>
                            </div>
                            <div class="creaForm">
                                <input type="text" id="denominationSociale" name="denominationSociale" maxlength="50" value=<?php echo '"'.$_SESSION['tabInputsPro']['denominationSociale']['valeur'].'"'?> required>
                                <label for="denominationSociale">Dénomination Sociale</label>
                            </div>
                        </div>

                        <div class="creaForm" id="inputSiren">
                            <input type="text" id="siren" name="siren" maxlength="9" value=<?php echo '"'.$_SESSION['tabInputsPro']['siren']['valeur'].'"'?>>
                            <label for="siren">N° SIREN</label>
                            <?php
                                if ($_SESSION['verifPassPro']){
                                    if (!$_SESSION['tabInputsPro']['siren']['nonUtilise']){
                            ?>
                                        <div class="erreurCreaPro"><img src="images/attention.png"><p><?php echo ERREUR_SIRENDANSBDD ?></p></div>
                            <?php
                                    } else if (!$_SESSION['tabInputsPro']['siren']['valide']){
                            ?>
                                        <div class="erreurCreaPro"><img src="images/attention.png"><p><?php echo ERREUR_SIREN ?></p></div>
                            <?php
                                    }
                                }
                            ?>
                        </div>

                        <!-- Script pour cacher/montrer le champ raison sociale -->
                        <script>
                            // Récupère les éléments par leur ID
                            var selectElement = document.getElementById('selectOrga');
                            var champ = document.getElementById('inputSiren');
                            var champInput =  document.getElementById('siren');

                            selectElement.addEventListener('change', function() {
                                var valeurChoisie = this.value;
                                
                                // Cache le champ d'abord
                                champ.style.display = 'none';
                                champInput.required = false;

                                // Affiche le champ
                                if (valeurChoisie === 'privee') {
                                    champ.style.display = 'block';
                                    champInput.required = true;
                                }
                            });
                        </script>

                        <div>
                            <div class="creaForm">
                                <input type="text" id="codePostalPro" name="codePostalPro" maxlength="5" value=<?php echo '"'.$_SESSION['tabInputsPro']['codePostalPro']['valeur'].'"'?> required>
                                <label for="codePostalPro">Code Postal</label>
                                <?php
                                    if ($_SESSION['verifPassPro']){
                                        if (!$_SESSION['tabInputsPro']['codePostalPro']['valide']){
                                ?>
                                            <div class="erreurCreaPro"><img src="images/attention.png"><p><?php echo ERREUR_CODEPOSTAL ?></p></div>
                                <?php
                                        }
                                    }
                                ?>
                            </div>
                            <div class="creaForm">
                                <input type="text" id="villePro" name="villePro" maxlength="50" value=<?php echo '"'.$_SESSION['tabInputsPro']['villePro']['valeur'].'"'?> required>
                                <label for="villePro">Ville</label>
                                <?php
                                    if ($_SESSION['verifPassPro']){
                                        if (!$_SESSION['tabInputsPro']['villePro']['valide']){
                                ?>
                                            <div class="erreurCreaPro"><img src="images/attention.png"><p><?php echo ERREUR_VILLE ?></p></div>
                                <?php
                                        }
                                    }
                                ?>
                            </div>
                        </div>

                        <div>
                            <div class="creaForm">
                                <input type="text" id="numRuePro" name="numRuePro" placeholder="N° Rue" title="Numéro de rue" maxlength="3" value=<?php echo '"'.$_SESSION['tabInputsPro']['numRuePro']['valeur'].'"'?>>
                                <?php
                                    if ($_SESSION['verifPassPro']){
                                        if (!$_SESSION['tabInputsPro']['numRuePro']['valide']){
                                ?>
                                            <div class="erreurCreaPro"><img src="images/attention.png"><p><?php echo ERREUR_NUMRUE ?></p></div>
                                <?php
                                        }
                                    }
                                ?>
                            </div>
                            <div class="creaForm">
                                <input type="text" id="nomRuePro" name="nomRuePro" maxlength="50" value=<?php echo '"'.$_SESSION['tabInputsPro']['nomRuePro']['valeur'].'"'?> required>
                                <label for="nomRuePro">Nom de Rue</label>
                                <?php
                                    if ($_SESSION['verifPassPro']){
                                        if (!$_SESSION['tabInputsPro']['nomRuePro']['valide']){
                                ?>
                                            <div class="erreurCreaPro"><img src="images/attention.png"><p><?php echo ERREUR_NOMRUE ?></p></div>
                                <?php
                                        }
                                    }
                                ?>
                            </div>
                        </div>

                        <div>
                            <div class="creaForm">
                                <input type="text" id="complementAdrPro" name="complementAdrPro" maxlength="100" value=<?php echo '"'.$_SESSION['tabInputsPro']['complementAdrPro']['valeur'].'"'?> placeholder="Compl. Adr.">
                                <?php
                                    if ($_SESSION['verifPassPro']){
                                        if (!$_SESSION['tabInputsPro']['complementAdrPro']['valide']){
                                ?>
                                            <div class="erreurCreaPro"><img src="images/attention.png"><p><?php echo ERREUR_COMPLADR ?></p></div>
                                <?php
                                        }
                                    }
                                ?>
                            </div>
                        </div>

                        <div>
                            <div id="numTelFrance">
                                <img src="./images/Drapeaux/france.gif"><p>+33</p>
                            </div>
                            <div class="creaForm">
                                <input type="text" id="numTelPro" name="numTelPro" placeholder="Num de téléphone" maxlength="9" value=<?php echo '"'.$_SESSION['tabInputsPro']['numTelPro']['valeur'].'"'?>>
                                <?php
                                    if ($_SESSION['verifPassPro']){
                                        if (!$_SESSION['tabInputsPro']['numTelPro']['nonUtilise']){
                                ?>
                                            <div class="erreurCreaPro"><img src="images/attention.png"><p><?php echo ERREUR_TELDANSBDD ?></p></div>
                                <?php
                                        } else if (!$_SESSION['tabInputsPro']['numTelPro']['valide']){
                                ?>
                                            <div class="erreurCreaPro"><img src="images/attention.png"><p><?php echo ERREUR_NUMTEL ?></p></div>
                                <?php
                                        }
                                    }
                                ?>
                            </div>
                            <div class="creaForm">
                                <input type="text" id="mailPro" name="mailPro" maxlength="50" value=<?php echo '"'.$_SESSION['tabInputsPro']['mailPro']['valeur'].'"'?> required>
                                <label for="mailPro">E-mail</label>
                                <?php
                                    if ($_SESSION['verifPassPro']){
                                        if (!$_SESSION['tabInputsPro']['mailPro']['nonUtilise']){
                                ?>
                                            <div class="erreurCreaPro"><img src="images/attention.png"><p><?php echo ERREUR_MAILDANSBDD ?></p></div>
                                <?php
                                        } else if (!$_SESSION['tabInputsPro']['mailPro']['valide']){
                                ?>
                                            <div class="erreurCreaPro"><img src="images/attention.png"><p><?php echo ERREUR_MAIL ?></p></div>
                                <?php
                                        }
                                    }
                                ?>
                            </div>
                        </div>
                        <!-- Le bouton est caché tant que la fonction n'est pas implémentée -->
                        <button class="boutonPro" type="button" name="bnInfosBancaires" style="display:none"><p>Renseigner mes informations bancaires</p><img src="images/carte-de-credit.png"></button>
                        </div>

                        <div class="creaCompte">
                            <h2 class="h2Pro">Votre nouveau compte</h2>
                            
                            <div id="MDP" class="creaForm">
                                <input type="password" id="mdpDemandePro" name="mdpDemandePro" value=<?php echo '"'.$_SESSION['tabInputsPro']['mdpPro']['valeur'].'"'?> required>
                                <label for="mdpDemandePro">Ecrire votre mot de passe</label>
                                <div id="checkboxShowMDP">
                                    <input type="checkbox" onclick="toggleAffichageMDP()">
                                    <p>Montrer le mot de passe</p>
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
                                <input type="password" id="mdpConfPro" name="mdpConfPro" autocomplete="off" required>
                                <label for="mdpConfPro">Ecrire de nouveau votre mot de passe</label>
                                <img id="validationMDP" src="images/cocher.png">
                            </div>

                            <button id="boutonCreationPro" class="boutonPro" type="submit" name="confirmCreaPro"><p>Créer mon compte</p><img src="images/compte.png"></button>

                            <script>
                                // -- Elements HTML --
                                // - Formulaire
                                var formulaire = document.getElementById('formulaireCreaPro');

                                // - Elements input informations
                                var tabInfos = [document.getElementById('nomPro'), document.getElementById('prenomPro'),
                                document.getElementById('villePro'), document.getElementById('codePostalPro'),
                                document.getElementById('nomRuePro'), document.getElementById('complementAdrPro'),
                                document.getElementById('numTelPro'), document.getElementById('mailPro'),
                                document.getElementById('denominationSociale')];

                                // - Elements input et button MDP
                                var mdp = document.getElementById('mdpDemandePro');
                                var mdpConf=document.getElementById('mdpConfPro');
                                var divMdpConf = document.getElementById('MDPConfirm');
                                var validationMDP = document.getElementById('validationMDP');
                                var boutonCreationPro = document.getElementById('boutonCreationPro');

                                // - Elements p
                                var elementPLongueur = document.getElementById('longueurMDP');
                                var elementPMaj = document.getElementById('majMDP');
                                var elementPMin = document.getElementById('minMDP');
                                var elementPChiffre = document.getElementById('chiffreMDP');
                                var elementPCaracSpecial = document.getElementById('caracSpecialMDP');
                                var elementPTestInfos = document.getElementById('testInfosMDP');

                                // - Elements propres au Pro
                                var listeOrganisation = document.getElementById('selectOrga');
                                var siren = document.getElementById('siren');

                                // -- Critères de validation --
                                var longueur = false;
                                var majuscule = false;
                                var minuscule = false;
                                var chiffre = false;
                                var caracSpecial = false;
                                var testInfos=true;

                                function verifboutonPro(){
                                    if (mdp.value === mdpConf.value) {
                                        validationMDP.style.display = 'block';
                                        boutonCreationPro.style.display = 'flex';
                                    } else {
                                        validationMDP.style.display = 'none';
                                        boutonCreationPro.style.display = 'none';
                                    }
                                }

                                function verifMDPCriteresBase(){
                                    let valeurMDP=mdp.value;

                                    // Critères de validation
                                    longueur = valeurMDP.length >= 14;
                                    majuscule = /[A-Z]/.test(valeurMDP);
                                    minuscule = /[a-z]/.test(valeurMDP);
                                    chiffre = /\d/.test(valeurMDP);
                                    caracSpecial = /[!@#%*+=_-]+/.test(valeurMDP); // caractères spéciaux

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

                                    // Si le mot de passe contient des informations personnelles, on refuse le mot de passe
                                    for (let champInfo of tabInfos) {
                                        var champ = ((champInfo.value).toLowerCase()).replace(regexSpace, "");
                                        if (champ.length>0 && mdpValeur.includes(champ)) {
                                            testInfos=false;
                                        }
                                    }

                                    // Si le mot de passe contient le SIREN, on refuse le mot de passe
                                    if(listeOrganisation.value=='privee'){
                                        if (siren.value.length>0 && mdpValeur.includes(siren.value)){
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
                                        verifboutonPro(); // On recompare les MDP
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
                            </script>

                            <!-- Verification du mot de passe -->
                            <?php
                                // On vérifie si le mot de passe est correct dans le cas où la vérification est passé
                                if ($_SESSION['verifPassPro']){
                            ?>
                                    <script>
                                    verifMDPCriteresBase();
                                    verifMDPCriteres();
                                    verifboutonPro();
                                    </script>
                            <?php
                                }
                            ?>

                            <script>
                            formulaire.addEventListener('input', verifMDPCriteres);

                            mdpConf.addEventListener('input', verifboutonPro);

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

        <footer style="background-color: <?php echo COULEUR_SECONDAIRE; ?>">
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
        $_SESSION['verifPassPro'] = true; // La vérification se passe

        require_once('fonctionsBDD.php');
        require_once('db_connection.php');
        global $dbh;

        $tabInputs = [
            'nomPro' => [
                'valide' => false,
                'valeur' => $_POST['nomPro']
            ],

            'prenomPro' => [
                'valide' => false,
                'valeur' => $_POST['prenomPro']
            ],

            'villePro' => [
                'valide' => false,
                'valeur' => $_POST['villePro']
            ],

            'codePostalPro' => [
                'valide' => false,
                'valeur' => $_POST['codePostalPro']
            ],

            'numRuePro' => [
                'valide' => false,
                'valeur' => $_POST['numRuePro']
            ],

            'nomRuePro' => [
                'valide' => false,
                'valeur' => $_POST['nomRuePro']
            ],

            'complementAdrPro' => [
                'valide' => false,
                'valeur' => $_POST['complementAdrPro']
            ],

            'numTelPro' => [
                'valide' => false,
                'nonUtilise' => true,
                'valeur' => $_POST['numTelPro']
            ],
            
            'mailPro' => [
                'valide' => false,
                'nonUtilise' => true,
                'valeur' => $_POST['mailPro']
            ],

            'denominationSociale' => [
                'valeur' => $_POST['denominationSociale']
            ],

            'siren' => [
                'valide' => true, // On le met en defaut true au cas ou il n'y a pas de SIREN
                'nonUtilise' => true,
                'valeur' => ''
            ],

            'mdpPro' => [
                'valeur' => $_POST['mdpDemandePro']
            ]
        ];

        if(preg_match('/^[a-zA-ZÀ-ÿ\s-]+$/', $tabInputs['nomPro']['valeur'])) { // Ne doit contenir que des lettres + tirets + espaces
            $tabInputs['nomPro']['valide'] = true;
        }

        if(preg_match('/^[a-zA-ZÀ-ÿ\s-]+$/', $tabInputs['prenomPro']['valeur'])) { // Ne doit contenir que des lettres + tirets + espaces
            $tabInputs['prenomPro']['valide'] = true;
        }

        if(preg_match('/^[a-zA-ZÀ-ÿ\s-]+$/', $tabInputs['villePro']['valeur'])) { // Ne doit contenir que des lettres + tirets + espaces
            $tabInputs['villePro']['valide'] = true;
        }

        // Doit contenir 5 chiffres et uniquement les codes postaux qui existent en Bretagne
        if(preg_match('/^(22(000|[1-7]\d{2}|800)|29(000|[1-9]\d{2}|990)|35(000|[1-8]\d{2}|960)|56(000|[1-6]\d{2}|950))$/', $tabInputs['codePostalPro']['valeur'])) {
            $tabInputs['codePostalPro']['valide'] = true;
        }

        if($tabInputs['numRuePro']['valeur']=='' || preg_match('/^[0-9]{1,3}$/', $tabInputs['numRuePro']['valeur'])) { // Ne doit contenir que des chiffres
            $tabInputs['numRuePro']['valide'] = true;
        }

        if(preg_match("/^['a-zA-ZÀ-ÿ\s-]+$/", $tabInputs['nomRuePro']['valeur'])) { // Ne doit contenir que des lettres et des espaces et des tirets
            $tabInputs['nomRuePro']['valide'] = true;
        }

        // Ne doit contenir que des lettres et des espaces et des tirets et des chiffres (ou doit être vide)
        if(preg_match('/^[a-zA-ZÀ-ÿ0-9\s-]+$/', $tabInputs['complementAdrPro']['valeur']) || $tabInputs['complementAdrPro']['valeur'] == '') {
            $tabInputs['complementAdrPro']['valide'] = true;
        }

        // Doit contenir 9 chiffres et commencer par un chiffre autre que 0 | peut avoir des espaces ou non
        if($tabInputs['numTelPro']['valeur']=='' || preg_match('/^(0?[1-9]((\d{8})|( [0-9]{2}){4}))$/', $tabInputs['numTelPro']['valeur'])) {
            $tabInputs['numTelPro']['valide'] = true;
        }
        if ($tabInputs['numTelPro']['valeur']!='' && telDejaDansBDD($tabInputs['numTelPro']['valeur'], '+33')) {
            $tabInputs['numTelPro']['nonUtilise'] = false;
        }

        if (preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $tabInputs['mailPro']['valeur'])) { // Vérification de l'adresse mail par filtre fourni par PHP
            $tabInputs['mailPro']['valide'] = true;
        }
        if (mailDejaDansBDD($tabInputs['mailPro']['valeur'])) {
            $tabInputs['mailPro']['nonUtilise'] = false;
        }

        if($_POST['typeOrga']=='privee'){
            $tabInputs['siren']['valeur']=$_POST['siren'];
            $tabInputs['siren']['valide']=false;

            // Vérification numéro de SIREN
            if (preg_match('/^[0-9]{9}$/', $tabInputs['siren']['valeur'])) { // Doit contenir 9 chiffres
                $tabInputs['siren']['valide'] = true;
            }
            if (sirenDejaDansBDD($tabInputs['siren']['valeur'])) {
                $tabInputs['siren']['nonUtilise'] = false;
            }
        }

        if ($tabInputs['nomPro']['valide'] && $tabInputs['prenomPro']['valide'] && $tabInputs['villePro']['valide']
        && $tabInputs['codePostalPro']['valide'] && $tabInputs['numRuePro']['valide'] && $tabInputs['nomRuePro']['valide']
        && $tabInputs['numTelPro']['valide'] && $tabInputs['mailPro']['valide'] && $tabInputs['siren']['valide']
        && $tabInputs['numTelPro']['nonUtilise'] && $tabInputs['mailPro']['nonUtilise'] && $tabInputs['siren']['nonUtilise']) {
            
            if ($_POST['typeOrga']=='privee'){
                insererProDansBDDPrive($tabInputs['mdpPro']['valeur'], $tabInputs['nomPro']['valeur'], $tabInputs['prenomPro']['valeur'],
                $tabInputs['numTelPro']['valeur'], $tabInputs['mailPro']['valeur'], $tabInputs['denominationSociale']['valeur'],
                $tabInputs['siren']['valeur'], $tabInputs['villePro']['valeur'], $tabInputs['codePostalPro']['valeur'],
                $tabInputs['numRuePro']['valeur'], $tabInputs['nomRuePro']['valeur'], $tabInputs['complementAdrPro']['valeur']);
            } else{
                insererProDansBDDPublic($tabInputs['mdpPro']['valeur'], $tabInputs['nomPro']['valeur'], $tabInputs['prenomPro']['valeur'],
                $tabInputs['numTelPro']['valeur'], $tabInputs['mailPro']['valeur'], $tabInputs['denominationSociale']['valeur'],
                $tabInputs['villePro']['valeur'], $tabInputs['codePostalPro']['valeur'], $tabInputs['numRuePro']['valeur'],
                $tabInputs['nomRuePro']['valeur'], $tabInputs['complementAdrPro']['valeur']);
            }

            // On connecte directement l'utilisateur
            $_SESSION['identifiant'] = getIdFromMail($tabInputs['mailPro']['valeur']);
            $_SESSION['estMembre'] = false;
            if ($_POST['typeOrga']=='privee'){
                $_SESSION['estPrive'] = true;
            } else{
                $_SESSION['estPrive'] = false;
            }

            setEnLigneCompte($_SESSION['identifiant'], $_SESSION['estMembre'], $_SESSION['estPrive']);

            // Coupe la connexion à la base de données
            global $dbh;
            $dbh=null;

            $_SESSION['verifPassPro'] = false; // On passe à false pour une autre création de compte
            header("Location: ./liste_offres_P.php");
            exit();
        } else{
            // On renvoie l'utilisateur vers la page de connexion pour qu'il réessaye en cas d'erreur
            $_SESSION['tabInputsPro'] = $tabInputs;

            // Coupe la connexion à la base de données
            global $dbh;
            $dbh=null;

            header("Location: ./creaComptePro.php");
            exit();
        }
    }
?>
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
    define("ERREUR_ANCIEN_MDP", "Le mot de passe ne correspond pas à votre ancien mot de passe");

    if (!isset($_SESSION['verifPassModifCompte'])){
        $_SESSION['verifPassModifCompte'] = false;
    }

    if (!$_SESSION['verifPassModifCompte']){
        $_SESSION['ancienMDPValide'] = true;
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
                    <h1 <?php if ($_SESSION['estMembre']) { echo 'class="couleurMembre"'; } else { echo 'class="couleurPro"'; } ?>>Votre compte</h1>
                    <form id="formModifCompte" action="modif_compte.php" method="post">

                        <?php if ($_SESSION['estMembre']) { ?>
                            <div class="ChampCompte">
                                <label>Pseudo :</label>
                                <input type="text" name="pseudoCompte" maxlength="50" value=<?php echo '"' . getPseudoCompte($_SESSION['identifiant']) . '"'?>>
                            </div>
                        <?php } ?>

                        <div class="ChampCompte">
                            <label>Votre ancien mot de passe :</label>
                            <input type="password" name="ancienMDP" id="ancienMDP" disabled>
                            <div id="checkboxEnableMDP" class="checkboxModif">
                                <input type="checkbox" onclick="toggleDisabledMDP()">
                                <p>Changer votre mot de passe</p>
                            </div>
                            <?php
                                if ($_SESSION['verifPassModifCompte']){
                                    if (!$_SESSION['ancienMDPValide']){
                            ?>
                                        <div class="erreurModifCompte"><img src="images/attention.png"><p><?php echo ERREUR_ANCIEN_MDP ?></p></div>
                            <?php
                                    }
                                }
                            ?>
                        </div>

                        <div class="ChampCompte">
                            <input type="password" id="mdpDemandeModif" name="mdpDemandeModif" disabled>
                            <label for="mdpDemandeModif">Votre nouveau mot de passe :</label>
                            <div id="checkboxShowMDPModif" class="checkboxModif">
                                <input type="checkbox" onclick="toggleAffichageMDP()">
                                <p>Montrer le mot de passe</p>
                            </div>
                        </div>
                        <div id="infosMDPModif" class="infosMDP">
                            <p id="longueurMDP" class="testMDP">Doit avoir au moins 14 caractères</p>
                            <p id="majMDP" class="testMDP">Doit contenir au moins une majuscule</p>
                            <p id="minMDP" class="testMDP">Doit contenir au moins une minuscule</p>
                            <p id="chiffreMDP" class="testMDP">Doit contenir au moins un chiffre</p>
                            <p id="caracSpecialMDP" class="testMDP">Doit contenir au moins un caractère spécial</br>parmis : @#%*+-_=!?|~</p>
                            <p id="testInfosMDP" class="testMDP">Ne doit pas contenir d'informations personnelles</p>
                        </div>
                        <div id="mdpConfirmModif" class="ChampCompte">
                            <!-- On désactive le copier/coller et l'autocomplétion pour le mot de passe -->
                            <input type="password" id="mdpConfMembre" name="mdpConfMembre" autocomplete="off">
                            <label for="mdpConfMembre">Confirmer votre mot de passe :</label>
                            <img id="validationMDP" src="images/cocher.png">
                        </div>

                        <button id="bnModifierCompte" <?php if ($_SESSION['estMembre']) { echo 'class="buttonMembre"'; } else { echo 'class="buttonPro"'; } ?> type="submit" name="bnModifInfos"><p>Modifier</p><img src="images/editer-blanc.png"></button>

                        <script>
                            var formulaire = document.getElementById('formModifCompte');

                            // - Elements input et button MDP
                            var ancienMdp = document.getElementById('ancienMDP');
                            var mdp = document.getElementById('mdpDemandeModif');
                            var mdpConf=document.getElementById('mdpConfMembre');
                            var divMdpConf = document.getElementById('mdpConfirmModif');
                            var validationMDP = document.getElementById('validationMDP');
                            var modifButton = document.getElementById('bnModifierCompte');
                            var checkboxShowMDPModif = document.getElementById('checkboxShowMDPModif');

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

                            function verifboutonModif(){
                                if (mdp.value === mdpConf.value) {
                                    validationMDP.style.display = 'block';
                                    modifButton.style.display = 'flex';
                                } else {
                                    modifButton.style.display = 'none';
                                    validationMDP.style.display = 'none';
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

                                var infosCompte = <?php echo json_encode($infosCompte)?>;
                                var adresseCompte = <?php echo json_encode($adresseCompte)?>;

                                var tabInfos = [infosCompte, adresseCompte];

                                // Si le mot de passe contient des informations personnelles, on refuse le mot de passe
                                for (let champInfo of tabInfos) {
                                    for (let key in champInfo) {

                                        if (champInfo[key]==null){
                                            var champ = '';
                                        } else{
                                            var champ = champInfo[key].toString();
                                        }

                                        var champ = (champ.toLowerCase()).replace(regexSpace, "");
                                        if (champ.length>0 && mdpValeur.includes(champ)) {
                                            testInfos=false;
                                        }
                                    }
                                }

                                // Si le mot de passe contient le SIREN, on refuse le mot de passe
                                /*
                                if(listeOrganisation.value=='privee'){
                                    if (siren.value.length>0 && mdpValeur.includes(siren.value)){
                                        testInfos=false;
                                    }
                                }
                                */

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
                                    verifboutonModif(); // On recompare les MDP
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

                            function toggleDisabledMDP(){
                                if (!ancienMdp.disabled){
                                    modifButton.style.display = 'flex';
                                    ancienMdp.disabled = true;
                                    mdp.disabled = true;

                                    ancienMdp.required=false;
                                    mdp.required=false;
                                    mdpConf.required=false;

                                    divMdpConf.style.display='none';

                                    ancienMdp.value = '';
                                    mdp.value = '';
                                    mdpConf.value = '';

                                    checkboxShowMDPModif.style.display='none';
                                }
                                else{
                                    modifButton.style.display = 'none';
                                    ancienMdp.disabled = false;
                                    mdp.disabled = false;

                                    ancienMdp.required=true;
                                    mdp.required=true;
                                    mdpConf.required=true;

                                    checkboxShowMDPModif.style.display='flex';
                                }
                            }
                        </script>

                        <!-- Verification du mot de passe -->
                        <?php
                            // On vérifie si le mot de passe est correct dans le cas où la vérification est passé
                            if ($_SESSION['verifPassModifCompte']){
                        ?>
                                <script>
                                verifMDPCriteresBase();
                                verifMDPCriteres();
                                verifboutonModif();
                                </script>
                        <?php
                            }
                        ?>

                        <script>
                            formulaire.addEventListener('input', verifMDPCriteres);

                            mdpConf.addEventListener('input', verifboutonModif);

                            // On empêche la soumission du formulaire lorsque l'utilisateur appuie sur la touche "Enter"
                            formulaire.addEventListener('keydown', function(event) {
                                if (event.key === 'Enter') {
                                    event.preventDefault(); // Empêche la soumission du formulaire
                                }
                            });
                        </script>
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
    $_SESSION['verifPassModifCompte'] = true;

    global $dbh;

    if ($_SESSION['estMembre']){
        updatePseudoCompte($_SESSION['identifiant'], $_POST['pseudoCompte']);
    }

    if (!array_search('ancienMDP',array_keys($_POST))){ // Si on ne modifie pas le mot de passe
        // Coupe la connexion à la base de données
        global $dbh;
        $dbh=null;

        $_SESSION['verifPassModifCompte'] = false; // On passe à false pour une autre création de compte
        header("Location: ./details_compte.php");
        exit();
    } else{
        if (CompareMdpId($_SESSION['identifiant'], $_POST['ancienMDP'])){

            updateMdpCompte($_SESSION['identifiant'], $_POST['mdpDemandeModif'], $_SESSION['estMembre'], $_SESSION['estPrive']);
    
            // Coupe la connexion à la base de données
            global $dbh;
            $dbh=null;
    
            $_SESSION['verifPassModifCompte'] = false; // On passe à false pour une autre création de compte
            $_SESSION['verifPassModifCompte'] = true;
            header("Location: ./details_compte.php");
            exit();
    
        } else{
            // On renvoie l'utilisateur vers la page de connexion pour qu'il réessaye en cas d'erreur
            $_SESSION['ancienMDPValide'] = false;
    
            // Coupe la connexion à la base de données
            global $dbh;
            $dbh=null;
    
            header("Location: ./modif_compte.php");
            exit();
        }
    }
}
?>
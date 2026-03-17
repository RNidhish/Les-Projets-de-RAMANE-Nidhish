<?php
    date_default_timezone_set("Europe/Paris");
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
    $_SESSION['estMembre'] = false;
    if ($_SESSION['estMembre'] || $_SESSION['identifiant']==''){
        header("Location: ./liste_offres_M_V.php");
        exit();
    }
    require_once("db_connection.php");

    // fonction qui dit si il y a une difference d'une heure entre heure1 et heure2 (heure1 doit etre plus grande que heure2)
    function ferme_bientot($heure1, $heure2){
        // explode les heures en un tableau heures, minutes, secondes
        $tab=explode(":", $heure1); 
        $tab2=explode(":", $heure2);

        // recuperation des heures
        $h=$tab[0];
        $h2=$tab2[0];

        $ht=$h-$h2;

        if($ht == 1){
            return true;
        }

        return false;
    }

    function etat_ouverture($idOffre){
        global $dbh;
        // fonction qui dit si l'offre est ouverte, fermée ou bientôt fermée
        $date = getdate();
        $aujourdhui = $date['wday'];

        switch ($aujourdhui) {
            case 0:
                $aujourdhui = 'Dimanche';
                break;
            case 1:
                $aujourdhui = 'Lundi';
                break;
            case 2:
                $aujourdhui = 'Mardi';
                break;
            case 3:
                $aujourdhui = 'Mercredi';
                break;
            case 4:
                $aujourdhui = 'Jeudi';
                break;
            
            case 5:
                $aujourdhui = 'Vendredi';
                break;
            case 6:
                $aujourdhui = 'Samedi';
                break;
            
            default:
                break;
        }
        // recuperation de la ligne correspondant au jour d'aujourd'hui et a l'id de l'offre
        $stmt = $dbh->prepare("SELECT * FROM pact._assigner natural join pact._horaire where jour = '$aujourdhui' AND identifiant_o = '$idOffre'");
        $stmt->execute();
        $resultHoraire = $stmt->fetchAll();
        if(empty($resultHoraire)){
            return 'Fermé';
        }

        foreach($resultHoraire as $key => $value){
            if (ferme_bientot($value['fermeturematin'], date("H:i:a")) || ferme_bientot($value['fermeturesoir'], date("H:i:a"))){
                return "Ferme bientôt";
            }
            elseif ($value['fermeturematin'] < date("H:i:a") && date("H:i:a") <= $value['ouverturesoir']){
                return "Ferme bientôt";
            }
            elseif ($value['fermeturesoir'] < date("H:i:a") && date("H:i:a") <= $value['ouverturematin']){
                return "Fermé";
            }
            elseif ($value['ouverturematin'] <= date("H:i:a") && date("H:i:a") < $value['fermeturematin']) {    
                return "Ouvert";
            }
            elseif ($value['ouverturesoir'] <= date("H:i:a") && date("H:i:a") < $value['fermeturesoir']) {
                return "Ouvert";
            }
            else{
                return "Fermé";
            }
        }
    }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PACT - Offres</title>
    <link rel="stylesheet" href="styleGlobal.css">
    <link rel="icon" href="images/logo.png">
</head>

<?php
    require_once('./deconnexion_auto.php');
?>
<!-- Empêche la déconnexion -->
<?php
    $preventDecoPHP=false;
?>
<script>
    var preventDecoJS=false;
</script>

<body>
    <!-- Header -->
    <header id="header_pro">
        <a id="hrefLogoAccueilPro" href="liste_offres_P.php">
            <img src="./images/logo.png" alt="PACT Logo">
        </a>
        <div id="recherche_boite_pro">
            <input id = "MonMotCle" type="text" placeholder="Rechercher une offre">
            <button id="recherche_btn">
                <img src="./images/loupe.png" alt="Search">
            </button>
        </div>

        <!-- Menu Dropdown -->
        <?php
        if ($_SESSION['identifiant']!=''){
        ?>
            <div class="dropdown_pro">
                    <button class="bloc-top_pro">
                        <img src="./images/compte.png" alt="User Icon">
                        <span>Mon compte</span>
                    </button>
                    <div class="bloc-links_pro">
                        <ul>
                            <li>
                                <a id="hrefDetailsCompte" href="details_compte.php">Mes infos</a>
                            </li>
                            <script>
                                document.getElementById("hrefDetailsCompte").addEventListener("click", function(e){
                                    preventDecoJS=true;
                                });
                            </script>
                            <li>
                                <a href="deconnexion.php">Se déconnecter</a>
                            </li>
                        </ul>
                    </div>
            </div>
        <?php
        } else{
        ?>
            <div id="login_btn">
                <a href="page_connexion.php">
                    <p><img src="./images/compte.png" alt="User Icon">Se connecter</p>
                </a>
            </div>
        <?php
        }
        ?>
    </header>

    <!-- Main -->
    <main id="main_liste">
        <!-- Début de la création de la liste des offres -->
        <div id = "liste_offres_pro">
            <h2 id = "resultRecherche"></h2>
            <?php
            $idPro = $_SESSION['identifiant'];
            // Récuperation de toute les offres dans la base de données
            $stmt = $dbh->prepare("SELECT * FROM pact._offre where code_cp = '$idPro'");
            $stmt->execute();
            ?>
            <form id = "btn_creer_offre_pro" method="POST" action="./Creation_offre.php">
                <input type="submit" name=<?php echo '"'.$idPro.'"'?> value="Créer une offre"></input>
            </form>
            <script>
                document.getElementById("btn_creer_offre_pro").addEventListener("click", function(e){
                    preventDecoJS=true;
                });
            </script>
            <?php
            if ($stmt->rowCount() == 0) {
                ?><h1>Vous n'avez pas d'offre</h1>
                <?php
            }
            $resultOffre = $stmt->fetchAll();
            foreach ($resultOffre as $cle => $valeur){
                $tabOffres[] = $valeur['identifiant_o'];
            }
            // Boucle for qui boucle pour le nombre d'offre dans la bdd
            foreach ($resultOffre as $key => $value) {
                ?>
                <!-- Début de la création de la vignette d'une offre -->
                <section id=<?php echo $value['identifiant_o']?> class = "boite_apercu_pro">
                    <!-- Article contenant la date de derniere mise à jour de l'offre, le type d'offre, l'image d'illustration et le bouton de mise "en ligne"/"hors ligne" -->
                    <article id = "droite_boite_pro">
                        <h6 id = "date_maj">
                            <?php
                                // Verification de l'existence d'une date de modification de l'offre
                                if($value['datemodif'] == null){
                                    // affichage de la date de publication a défault de la date de modification
                                    echo 'Date de publication : '.$value['datepubli'];
                                }
                                else{
                                    // affichage de la date de dernière modification
                                    echo 'Dernière mise à jour : '.$value['datemodif'];
                                }
                            ?>
                        </h6>
                        <h4 id="categorie_offre_pro">
                            <?php
                                //switch qui regarde la catégorie et change la puce d'illustration en fonction de cette dernière
                                switch ($value['categorie']) {
                                    case 'Restaurant':
                                        ?>
                                        <img src="./images/restaurant.png" alt="Icone Categorie"><?php echo $value['categorie'];?>
                                        <?php
                                        break;
                                    
                                    case 'Visite':
                                        ?>
                                        <img src="./images/musee.png" alt="Icone Categorie"><?php echo $value['categorie'];?>
                                        <?php
                                        break;
                                    
                                    case 'Activité':
                                        ?>
                                        <img src="./images/velo.png" alt="Icone Categorie"><?php echo $value['categorie'];?>
                                        <?php
                                        break;

                                    case 'Spectacle':
                                        ?>
                                        <img src="./images/billet.png" alt="Icone Categorie"><?php echo $value['categorie'];?>
                                        <?php
                                        break;

                                    case "Parc d'attractions":
                                        ?>
                                        <img src="./images/attraction.png" alt="Icone Categorie"><?php echo $value['categorie'];?>
                                        <?php
                                        break;

                                    default:
                                        break;
                                }
                            ?>
                        </h4>
                        <?php 
                            // recuperation de l'image d'illustration de l'offre
                            $idOffre = $value['identifiant_o'];
                            $stmt2 = $dbh->prepare("SELECT * FROM pact._illustre where identifiant_o = '$idOffre'");
                            $stmt2->execute();
                            $resultImgOffre = $stmt2->fetch();
                        ?>
                        <?php
                            // On regarde si l'offre a une image qui lui est associée, si elle n'en a pas on mets une image d'illustration a la place
                            if($stmt2->rowCount() == 0){
                                switch ($value['categorie']){
                                    case 'Restaurant':
                                        ?>
                                        <img id="image_offre" src="./images/illu_resto.jpg" alt="Image illustration" width=350 height=260>
                                        <?php
                                        break;
                                    
                                    case 'Visite':
                                        ?>
                                        <img id="image_offre" src="./images/illu_visite.jpg" alt="Image illustration" width=350 height=260>
                                        <?php
                                        break;
                                    
                                    case 'Activité':
                                        ?>
                                        <img id="image_offre" src="./images/illu_activite.jpg" alt="Image illustration" width=350 height=260>
                                        <?php
                                        break;

                                    case 'Spectacle':
                                        ?>
                                        <img id="image_offre" src="./images/illu_spectacle.jpg" alt="Image illustration" width=350 height=260>
                                        <?php
                                        break;

                                    case "Parc d'attractions":
                                        ?>
                                        <img id="image_offre" src="./images/illu_attraction.jpg" alt="Image illustration" width=350 height=260>
                                        <?php
                                        break;

                                    default:
                                        break;
                                }
                            }
                            // si l'offre a une image on la mets comme illustration
                            else{
                                ?>
                                <img id="image_offre_pro" src="
                                <?php
                                echo $resultImgOffre['urlimg'];
                                ?>
                                " alt="Ilustation Offre" width=350 height=260>
                                <?php
                            }
                        ?>
                        <!-- Bouton de mise "en ligne"/"hors ligne" -->
                        <form id="form" action="update.php" method="post">
                            <input type="hidden" name="idOffre" value=<?php echo '"'.$idOffre.'"'?>>
                            <label class="switch_liste">
                                <input type="checkbox" class="toggleSwitch" name=<?php echo '"'.$idOffre.'"';
                                // Vérification de l'etat en ligne ou hors ligne de l'offre
                                $enLigne = $value['enligne'];
                                // Si l'offre est en ligne alors on check par defaut la checkbox
                                if($enLigne){?>
                                    checked/><?php
                                }
                                // Sinon on ferme juste la balise input (autofermante donc juste "/>" pour refermer)
                                else{
                                ?>
                                />
                                <?php
                                }
                                ?>
                                
                                <span></span>
                            </label>
                        </form>
                    </article>
                    <!-- Div englobant les infos, le bouton de détails de l'offre et l'état de l'offre(Ouvert/Fermé) -->
                    <div id = "infos_bouton_etat_pro">
                        <!-- Article contenant le titre de l'offre, son résumé, le professionnel a son origine, sa localisation et son prix -->
                        <article id = "infos_pro">
                            <!-- hgroup de la durée de validité d'une option d'offre -->
                            <hgroup id = "temps_option">
                                <?php
                                $enRelief = $value['enrelief'];
                                $aLaUne = $value['alaune'];
                                if($enRelief){?>
                                    <h5 id = "option">En Relief |</h5>
                                    <!-- &nbsp; rajoute un espace entre "|" et la date -->
                                    <h5 id = "temps">&nbsp;<?php echo $value['datepubli'].' - 25/11/2024'?>
                                    </h5>
                                <?php
                                }
                                else if($aLaUne){?>
                                    <h5 id = "option">A la Une |</h5>
                                    <!-- &nbsp; rajoute un espace entre "|" et "16" -->
                                    <h5 id = "temps">&nbsp;<?php echo $value['datepubli'].' - 25/11/2024'?></h5>
                                <?php
                                }
                                else{?>
                                    <h5>Pas d'option sur l'offre</h5>
                                <?php
                                }
                                ?>
                            </hgroup>
                            <!-- hgroup du titre, du nom de pro et de résumé de l'offre -->
                            <hgroup>
                                <h3 id = "titre_offre_pro"><?php echo $value['titre']; ?></h3>
                                <h6 id = "nom_pro_offre_pro"><?php echo $value['denominationpro_o']; ?></h6>
                                <h5 id = "resume_offre_pro"><?php echo $value['resume']; ?></h5>
                            </hgroup>
                            <!-- Div de la localisation et du prix -->
                            <div id = "loc_pro">
                                <img src="./images/localisateur.png" alt="Icone Localistaion">
                                <div>
                                    <?php
                                        $stmt3 = $dbh->prepare("SELECT * FROM pact._offre natural join pact._adresse where code_cp='$idPro';");
                                        $stmt3->execute();
                                        $resultAdresse = $stmt3->fetch();
                                    ?>
                                    <h5><?php echo $resultAdresse['numrue'].' '.$resultAdresse['nomrue'] ?>,<br></h5>
                                    <h5><?php echo $resultAdresse['codepostal'].' '.$resultAdresse['ville'] ?>,<br></h5>
                                    <h5>France.</h5>
                                </div>
                                <h5><img src="./images/discount.png" alt="Icone Type">&nbsp;&nbsp;Offre <?php echo $value['typeoffre'] ?></h5>
                                <h5 id = "prix_offre_pro"><img src="./images/euro.png" alt="Icone Prix">&nbsp;&nbsp;<?php echo $value['tarifsmin'] ?></h5>
                                <?php
                                    if ($value['typeoffre'] == 'Premium') {
                                    ?>
                                        <h5 id = "blocage_dispo"><img src="./images/liste-noire.png" alt="Icone BlackLis">&nbsp;&nbsp;<?php echo $value['nbblacklist'] ?> blocages disponibles</h5>
                                    <?php
                                    }
                                ?>
                            </div>
                        </article>
                        <?php
                            $etat = etat_ouverture($idOffre);
                        ?>
                            <!-- Article contenant l'état de l'offre et le bouton d'accès au détails de l'offre -->
                            <article class = "bouton_etat_pro" <?php if ($etat == 'Fermé'){ echo 'id = "etat_ferme"'; } elseif ($etat == 'Ouvert'){ echo 'id = "etat_ouvert"'; } elseif ($etat == 'Ferme bientôt'){ echo 'id = "etat_bientot_f"'; }?>>
                                <!-- Changement d'état (fermé, ouvert ou ferme bientot) de l'offre -->
                                <?php
                                switch ($etat) {
                                    case "Fermé":
                                        ?>
                                        <h4 id = "etat_offre"><img src="./images/clockrouge.png" alt="Icone Etat" width='38'><?php echo $etat?></h4>
                                        <style>
                                            /* changement de la couleur de l'etat */
                                            #etat_ferme{
                                                color: #DB7979;
                                            }
                                            /* fin changement de la couleur de l'etat */
                                        </style>
                                        <?php
                                        break;
                                    case "Ouvert":
                                        ?>
                                        <h4 id = "etat_offre"><img src="./images/clockvert.png" alt="Icone Etat" width='38'><?php echo $etat?></h4>
                                        <style>
                                            /* changement de la couleur de l'etat */
                                            #etat_ouvert{
                                                color: #049B7F;
                                            }
                                            /* fin changement de la couleur de l'etat */
                                        </style>
                                        <?php
                                        break;
                                    case "Ferme bientôt":
                                        ?>
                                        <style>
                                            /* correction de l'emplacement du bouton */
                                            #etat_bientot_f{
                                                left: 8.5em;
                                            }
                                            /* fin correction de l'emplacement du bouton */
                                            /* changement de la couleur de l'etat */
                                            #etat_bientot_f{
                                                color: orange;
                                            }
                                            /* fin changement de la couleur de l'etat */
                                        </style>
                                        <h4 id = "etat_offre"><img src="./images/clockorange.png" alt="Icone Etat" width='38'><?php echo $etat?></h4>
                                        <?php
                                        break;
                                    default:
                                        break;
                                }
                            ?>
                            <form id = "btn_details_pro" method="POST" action="./details-offre-back-office.php">
                                <input type="submit" name=<?php echo '"'.$value['identifiant_o'].'"'?> value="Détails"></input>
                            </form>
                            <script>
                                document.getElementById("btn_details_pro").addEventListener("click", function(e){
                                    preventDecoJS=true;
                                });
                            </script>
                        </article>
                    </div>
                    <!-- Fin du div "infos_bouton_etat_pro" -->
                    <!-- Article contenant la note moyenne de l'offre et son nombre d'avis total -->
                    <article id = "note_avis_pro" hidden>
                        <h5 id = "note_offre_pro"><img src="./images/etoile.png" alt="Icone Note"><?php echo $value['note'] ?></h5>
                        <h6 id = "nb_avis_offre_pro">(<?php echo $value['nombreavis'] ?> avis)</h6>
                    </article>
                </section>
            <!-- Fin de la création de la vignette d'une offre -->
            <?php
            }
            ?>
        </div>
        <script>
            let toggleSwitchs = document.getElementsByClassName('toggleSwitch');
            console.log(toggleSwitchs);
            for (let toggleSwitch of toggleSwitchs){
                toggleSwitch.addEventListener('change', function() {
                    this.form.submit(); // envoie
                });
            }
        </script>
        <!-- Script de la recherche -->
        <script>
                let ancienTailleMC = 0;
                async function rechercheMotcle() {
                    document.querySelector("#resultRecherche").innerHTML = ""
                    let motCle = document.querySelector("#MonMotCle").value;
                    console.log(motCle)
                    <?php echo 'let tabOffres = ' . json_encode($tabOffres) . ';';?>
                    let tableauOffres = [];
                    if (motCle.length > 2) {
                        const req = await fetch(`https://ben7.ventsdouest.dev/recherche.php?motCle=${motCle}`)
                        const json = await req.json()
                        if(motCle.length < ancienTailleMC){
                            for(let offre of tabOffres){
                                document.getElementById(offre).style.display = 'flex';
                            }
                        }
                        else{
                            ancienTailleMC = motCle.length;
                        }
                        if(json.length > 0){
                            json.forEach((result) => {
                                tableauOffres.push(result.identifiant_o)
                            });
                            console.log(tableauOffres)
                            let tabExclusion = tabOffres.filter((e) => !tableauOffres.includes(e))
                            for (let offre of tabExclusion){
                                document.getElementById(offre).style.display = 'none';
                            }
                        }
                        else{
                            for (let offre of tabOffres){
                                document.getElementsByClassName("boite_apercu_pro")[offre].style.display = 'none';
                            }
                            document.querySelector("#resultRecherche").innerHTML = "Aucune offre correspondant à votre recherche n'a été trouvée"
                        }
                    }
                    else{
                        for (let offre of tabOffres){
                            document.getElementById(offre).style.display = 'flex';
                        }
                    }
                    motCle = document.querySelector("#MonMotCle").value;
                }
                document.getElementById('MonMotCle').addEventListener('keydown', rechercheMotcle)
            </script>
        <!-- Fin de la création de la liste des offres -->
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
    <script src="menu_pro.js"></script>
</body>
</html>
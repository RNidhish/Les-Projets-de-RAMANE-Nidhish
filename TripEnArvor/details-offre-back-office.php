<?php
    date_default_timezone_set("Europe/Paris");
    session_start(); // Reprend la session
    if (!isset($_SESSION['identifiant'])){
        $_SESSION['identifiant']='';  
    }
    if (!isset($_SESSION['estMembre'])){
        $_SESSION['estMembre']=true;  
    }
    if (!isset($_SESSION['estPrive'])){
        $_SESSION['estPrive']=false;  
    }

    require_once "db_connection.php";

    // Récupérer dans $_POST l'id d'offre, donc tout ce qui contient OFFRE
    $array = $_POST;
    $id = array_key_first($array);  // Récupère la première clé du tableau POST, si nécessaire.
    $_SESSION['idOffre'] = $id;

    // En fonction de l'id de l'offre, récupérer le type de l'offre
    $stmt = $dbh->prepare("SELECT categorie FROM pact._offre WHERE _offre.identifiant_o = :id");
    $stmt->bindParam(':id', $id);  // Utilise bindParam pour une requête plus sécurisée
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);  // Récupère le résultat sous forme de tableau associatif

    $categorie = $result['categorie'];

    $vue = '';
    $tagtable = '';
    $tag = '';
    $identifiant = '';
    if ($categorie == 'Restaurant') {
        $vue = 'offrerestaurant';
        $tagtable = '_decritresto';
        $tag = 'tagrestaurant';
        $identifiant = 'identifiant_or';
    }
    if ($categorie == 'Activité') {
        $vue = 'offreactivite';
        $tagtable = '_decritact';
        $tag = 'tagactivite';
        $identifiant = 'identifiant_oa';
    }
    if ($categorie == 'Visite') {
        $vue = 'offrevisite';
        $tagtable = '_decritvisite';
        $tag = 'tagvisite';
        $identifiant = 'identifiant_ov';
    }
    if ($categorie == 'Spectacle') {
        $vue = 'offrespectacle';
        $tagtable = '_decritspectacle';
        $tag = 'tagspectacle';
        $identifiant = 'identifiant_os';
    }
    if ($categorie == "Parc d'attractions") {
        $vue = 'offreparc';
        $tagtable = '_decritparc';
        $tag = 'tagparc';
        $identifiant = 'identifiant_op';
    }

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

    function etat_ouverture($id){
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
        $stmt = $dbh->prepare("SELECT * FROM pact._assigner natural join pact._horaire where jour = '$aujourdhui' AND identifiant_o = '$id'");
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
                return "Fermé";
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
        }

    }
?>

<!--Structure HTML, à changer toutes les valeurs en PHP quand BDD disponible (voir PDO de Noa)-->
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Affichage détaillé</title>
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
<body id="offrePro">
    
    <!-- Header -->
    <header class="fond_pro">
        <a href="liste_offres_M_V.php">
            <img src="./images/logo.png" alt="PACT Logo">
        </a>
        <div id="recherche_boite">
            <input type="text" placeholder="Rechercher une offre">
            <button id="recherche_btn">
                <img src="./images/loupe.png" alt="Search">
            </button>
        </div>
        
        <!-- Menu Dropdown -->
        <?php
        if ($_SESSION['identifiant']!=''){
        ?>
            <div class="dropdown">
                    <button class="bloc-top">
                        <img src="./images/compte.png" alt="User Icon">
                        <span>Mon compte</span>
                    </button>
                    <div class="bloc-links">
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
        <main>
        <a href="fonctionsFacture.php?idOffre=<?php echo $id ?>" target="_blank" class="telecharger"><button class="telecharger">Télécharger ma dernière facture <img src="images/telecharger.png" alt="editer"></button></a>
            <section id="section-infos"> <!--Infos générales de l'pact.offrerestaurant-->
                <article>
                    <div>
                        <div class="ensemble">
                            <!--Changer index.php par liste_offres_M.php-->
                            <a href="index.php" id="boutonRetour"><img src="images/retour.png" alt="retour" id="retour"></a>
                            <script>
                                document.getElementById("boutonRetour").addEventListener("click", function(e){
                                    preventDecoJS=true;
                                });
                            </script>
                            <?php
                                $stmt = $dbh->prepare("SELECT categorie FROM pact._offre WHERE _offre.identifiant_o = '$id'");
                                $stmt->execute();
                                $result = $stmt->fetch();
                            ?>
                            <h4><?php echo $result['categorie']; ?></h4>
                        </div>
                        <a href="modification-offre-pro.php?page=1" class="modifier" id="modifier1"><button>Modifier <img src="images/editer-blanc.png" alt="editer"></button></a>
                        <script>
                            document.getElementById("modifier1").addEventListener("click", function(e){
                                preventDecoJS=true;
                            });
                        </script>
                    </div>
                    <div>
                        <div id="titre">
                            <?php
                                $stmt = $dbh->prepare("SELECT titre FROM pact._offre WHERE _offre.identifiant_o = '$id'");
                                $stmt->execute();
                                $result = $stmt->fetch();
                            ?>
                            <h4><?php echo $result['titre']; ?></h4>
                            <?php
                                $stmt = $dbh->prepare("SELECT denominationpro_o FROM pact._offre WHERE _offre.identifiant_o = '$id'");
                                $stmt->execute();
                                $result = $stmt->fetch();
                            ?>
                            <p><?php echo $result['denominationpro_o']; ?></p>
                        </div>
                        <div class="ensemble">
                        <?php
                            $etat = etat_ouverture($id);
                        ?>
                            <!-- Article contenant l'état de l'offre et le bouton d'accès au détails de l'offre -->
                            <article class = "bouton_etat" <?php if ($etat == 'Fermé'){ echo 'id = "etat_ferme"'; } elseif ($etat == 'Ouvert'){ echo 'id = "etat_ouvert"'; } elseif ($etat == 'Ferme bientôt'){ echo 'id = "etat_bientot_f"'; }?>>
                                <!-- Changement d'état (fermé, ouvert ou ferme bientot) de l'offre -->
                                <?php
                                switch ($etat) {
                                    case "Fermé":
                                        ?>
                                        <img src="./images/clockrouge.png" alt="Icone Etat" width='38'>
                                        <h4 id = "etat_offre"><?php echo $etat?></h4>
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
                                        <img src="./images/clockvert.png" alt="Icone Etat" width='38'>
                                        <h4 id = "etat_offre"><?php echo $etat?></h4>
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
                                            /* changement de la couleur de l'etat */
                                            #etat_bientot_f{
                                                color: orange;
                                            }
                                            /* fin changement de la couleur de l'etat */
                                        </style>
                                        <img src="./images/clockorange.png" alt="Icone Etat" width='38'>
                                        <h4 id = "etat_offre"><?php echo $etat?></h4>
                                        <?php
                                        break;
                                    default:
                                        break;
                                }
                            ?>
                        </div>
                        <div>
                            <?php
                                $stmt = $dbh->prepare("SELECT $tag FROM pact.$tagtable WHERE $tagtable.$identifiant = '$id'");
                                $stmt->execute();
                                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                foreach ($results as $result) {
                            ?>
                                <p><?php echo $result[$tag]; ?>, </p>
                            <?php
                                }
                            ?>
                        </div>
                    </div>
                    <div class="ensemble">
                        <img src="images/etoile.png" alt="etoile" class="logo" hidden>
                        <?php
                            $stmt = $dbh->prepare("SELECT note,nombreavis FROM pact.$vue WHERE $vue.$identifiant = '$id'");
                            $stmt->execute();
                            $result = $stmt->fetch();
                            if ($categorie == 'Restaurant') {
                                $stmt2 = $dbh->prepare("SELECT gammeprix FROM pact.$vue WHERE $vue.$identifiant = '$id'");
                                $stmt2->execute();
                                $result2 = $stmt2->fetch();
                        ?>
                                <p hidden><?php echo $result['note'] . " (" . $result['nombreavis'] . " avis) | <u>" . $result2['gammeprix'] . "</u></p>"; ?></p>
                        <?php
                            }
                            else{
                        ?>
                                <p hidden><?php echo $result['note'] . " (" . $result['nombreavis'] . " avis)"?></p>
                        <?php
                            }
                        ?>
                    </div>
                    <div class="ensemble">
                        <img src="images/localisateur.png" alt="localisateur" class="logo">
                        <?php
                            $stmt = $dbh->prepare("SELECT numrue,nomrue,complementadr,ville,codepostal FROM pact.$vue WHERE $vue.$identifiant = '$id'");
                            $stmt->execute();
                            $result = $stmt->fetch();
                        ?>
                        <p><?php echo $result['numrue'] . " " . $result['nomrue'] . " " . $result['complementadr'] . " " . $result['ville'] . " " . $result['codepostal']; ?></p>
                    </div>
                    <div id="liens">
                        <div class="ensemble">
                            <img src="images/telephone.png" alt="telephone" class="logo">
                            <?php
                                $stmt = $dbh->prepare("SELECT coordtel_o FROM pact.$vue WHERE $vue.$identifiant = '$id'");
                                $stmt->execute();
                                $result = $stmt->fetch();
                            ?>
                            <p><u><a href="<?php echo $result['coordtel_o']; ?>"><?php echo $result['coordtel_o']; ?></a></u></p>
                        </div>
                        <div class="ensemble">
                            <img src="images/email.png" alt="email" class="logo">
                            <!--Récupérer l'email de la base de données-->
                            <?php
                                $stmt = $dbh->prepare("SELECT email_o FROM pact.$vue WHERE $vue.$identifiant = '$id'");
                                $stmt->execute();
                                $result = $stmt->fetch();
                            ?>
                            <p><u><a href="mailto:<?php echo $result['email_o']; ?>"><?php echo $result['email_o']; ?></a></u></p>
                        </div>
                        <div class="ensemble">
                            <img src="images/web.png" alt="web" class="logo">
                            <?php
                                $stmt = $dbh->prepare("SELECT siteweb FROM pact.$vue WHERE $vue.$identifiant = '$id'");
                                $stmt->execute();
                                $result = $stmt->fetch();
                            ?>
                            <p><u><a href="<?php echo $result['siteweb']; ?>">Site Web</a></u></p>
                        </div>
                    </div>
                </article>
                <article id="images-apercu">
                    <?php
                    $requete = $dbh->prepare("SELECT urlimg FROM pact._illustre WHERE identifiant_o = '$id'");
                    $requete->execute();
                    $tabImages = $requete->fetchAll();
                    //print_r($tabImages);
                    ?>
                <a href="modification-offre-pro.php?page=2" class="modifier" id="modifier2"><button>Modifier <img src="images/editer-blanc.png" alt="editer"></button></a>
                <script>
                    document.getElementById("modifier2").addEventListener("click", function(e){
                        preventDecoJS=true;
                    });
                </script>
                    <div class="slide-container"> <!--Diaporama images d'aperçu-->
                        <?php
                        foreach ($tabImages as $key => $tabURL) {
                        ?>
                        <div class="custom-slider fade">
                            <img class="slide-img" src="<?php echo $tabURL['urlimg'] ?>" alt="image">
                        </div>
                        <?php
                        }
                        if (empty($tabImages)) {
                        ?>
                        <h3 id="noImage">Aucune image d'illustration</h3>
                        <?php
                        } else {
                        ?>
                        <a class="prev" onclick="plusSlides(-1)"><</a>
                        <a class="next" onclick="plusSlides(1)">></a>
                        <?php
                        }
                        ?>
                        <br>
                        <div class="slide-dot">
                            <?php
                            for ($i=1; $i<=count($tabImages); $i++) {
                            ?>
                                <span class="dot" onclick="currentSlide(<?php echo $i; ?>)"></span>
                            <?php
                            }
                            ?>
                        </div>
                        <script src="slider.js"></script>
                    </div>
                </article>
                <article>
                    <?php
                        $stmt = $dbh->prepare("SELECT resume FROM pact.$vue WHERE $vue.$identifiant = '$id'");
                        $stmt->execute();
                        $result = $stmt->fetch();
                    ?>
                    <p><?php echo $result['resume']; ?></p>
                    <br>
                    <?php
                        $stmt = $dbh->prepare("SELECT description FROM pact.$vue WHERE $vue.$identifiant = '$id'");
                        $stmt->execute();
                        $result = $stmt->fetch();
                    ?>
                    <p><?php echo $result['description']; ?></p>
                </article>
            </section>
            <div>
                <section class="bloc"> <!--Emplacement et coordonnées-->
                    <div>
                        <h4>Emplacement et coordonnées</h4>
                        <a href="modification-offre-pro.php?page=3" class="modifier" id="modifier3"><button>Modifier <img src="images/editer-blanc.png" alt="editer"></button></a>
                        <script>
                            document.getElementById("modifier3").addEventListener("click", function(e){
                                preventDecoJS=true;
                            });
                        </script>
                    </div>
                    <?php
                    $stmt = $dbh->prepare("SELECT numrue,nomrue,complementadr,ville,codepostal FROM pact.$vue WHERE $vue.$identifiant = '$id'");
                    $stmt->execute();
                    $result = $stmt->fetch();
                    $recupAdresse = $result;
                    $adresseGPS = $recupAdresse['numrue'] . "+" . $recupAdresse['nomrue'] . "+" . $recupAdresse['complementadr'] . "+" . $recupAdresse['ville'] . "+" . $recupAdresse['codepostal'];
                    ?>
                    <iframe src="https://maps.google.com/maps?&q=<?php echo $adresseGPS ?>&output=embed" width="1151" height="341" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <div class="ensemble">
                        <img src="images/localisateur.png" alt="localisateur" class="logo">
                        <p><?php echo $result['numrue'] . " " . $result['nomrue'] . " " . $result['complementadr'] . " " . $result['ville'] . " " . $result['codepostal']; ?></p>
                    </div>
                    <div>
                        <div class="ensemble">
                            <img src="images/telephone.png" alt="telephone" class="logo">
                            <?php
                                $stmt = $dbh->prepare("SELECT coordtel_o FROM pact.$vue WHERE $vue.$identifiant = '$id'");
                                $stmt->execute();
                                $result = $stmt->fetch();
                            ?>
                            <p><u><a href="<?php echo $result['coordtel_o']; ?>"><?php echo $result['coordtel_o']; ?></a></u></p>
                        </div>
                        <div class="ensemble">
                            <img src="images/email.png" alt="email" class="logo">
                            <!--Récupérer l'email de la base de données-->
                            <?php
                                $stmt = $dbh->prepare("SELECT email_o FROM pact.$vue WHERE $vue.$identifiant = '$id'");
                                $stmt->execute();
                                $result = $stmt->fetch();
                            ?>
                            <p><u><a href="mailto:<?php echo $result['email_o']; ?>"><?php echo $result['email_o']; ?></a></u></p>
                        </div>
                        <div class="ensemble">
                            <img src="images/web.png" alt="web" class="logo">
                            <?php
                                $stmt = $dbh->prepare("SELECT siteweb FROM pact.$vue WHERE $vue.$identifiant = '$id'");
                                $stmt->execute();
                                $result = $stmt->fetch();
                            ?>
                            <p><u><a href="<?php echo $result['siteweb']; ?>">Site Web</a></u></p>
                        </div>
                    </div>
                </section>
                <section class="petit-bloc"> <!--Détails-->
                    <div>
                        <h4>Détails</h4>
                        <a href="modification-offre-pro.php?page=4" class="modifier" id="modifier4"><button>Modifier <img src="images/editer-blanc.png" alt="editer"></button></a>
                        <script>
                            document.getElementById("modifier4").addEventListener("click", function(e){
                                preventDecoJS=true;
                            });
                        </script>
                    </div>
                    <div id="details">
                        <div class="ensemble">
                            <h3>Prix minimum</h3>
                            <?php
                                $stmt = $dbh->prepare("SELECT tarifsmin FROM pact.$vue WHERE $vue.$identifiant = '$id'");
                                $stmt->execute();
                                $result = $stmt->fetch();
                            ?>
                            <p><?php echo $result['tarifsmin']; ?> €</p>
                        </div>
                        <div class="ensemble">
                        <?php
                            if ($categorie == 'Restaurant') {
                            ?>
                                <h3>Cuisine</h3>
                                <?php
                                    $stmt = $dbh->prepare("SELECT $tag FROM pact.$tagtable WHERE $tagtable.$identifiant = '$id'");
                                    $stmt->execute();
                                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                    foreach ($results as $result) {
                                ?>
                                        <p><?php echo $result[$tag]; ?></p>
                                <?php
                                    }
                            }
                            if ($categorie == 'Activité') {
                            ?>
                                <h3>Durée de l'activité</h3>
                                <?php
                                    $stmt = $dbh->prepare("SELECT duree_act FROM pact.$vue WHERE $vue.$identifiant = '$id'");
                                    $stmt->execute();
                                    $result = $stmt->fetch();
                                ?>
                                <p><?php echo substr($result['duree_act'], 0, 5); ?></p>
                            <?php
                            }
                            if ($categorie == 'Visite') {
                            ?>
                                <h3>Durée de la visite</h3>
                                <?php
                                    $stmt = $dbh->prepare("SELECT duree_vis FROM pact.$vue WHERE $vue.$identifiant = '$id'");
                                    $stmt->execute();
                                    $result = $stmt->fetch();
                                ?>
                                <p><?php echo substr($result['duree_vis'], 0, 5); ?></p>
                            <?php
                            }
                            if ($categorie == 'Spectacle') {
                            ?>
                                <h3>Durée du spectacle</h3>
                                <?php
                                    $stmt = $dbh->prepare("SELECT duree_s FROM pact.$vue WHERE $vue.$identifiant = '$id'");
                                    $stmt->execute();
                                    $result = $stmt->fetch();
                                ?>
                                <p><?php echo substr($result['duree_s'], 0, 5); ?></p>
                            <?php
                            }
                            if ($categorie == "Parc d'attractions") {
                            ?>
                                <h3>Nombre d'attractions</h3>
                                <?php
                                    $stmt = $dbh->prepare("SELECT nbattraction FROM pact.$vue WHERE $vue.$identifiant = '$id'");
                                    $stmt->execute();
                                    $result = $stmt->fetch();
                                ?>
                                <p><?php echo $result['nbattraction']; ?></p>
                            <?php
                            }
                        ?>
                    </div>
                    <?php
                            if ($categorie == 'Restaurant') {
                            ?>
                                <h3>Repas</h3>
                                <?php
                                    $stmt = $dbh->prepare("SELECT typerepas FROM pact._servis WHERE _servis.$identifiant = '$id'");
                                    $stmt->execute();
                                    $result = $stmt->fetch();
                                ?>
                                <p><?php if (!(empty($result))) {echo $result['typerepas'];} ?></p>  
                            <?php
                            }
                            if ($categorie == 'Activité') {
                            ?>
                                <h3>Age requis</h3>
                                <?php
                                    $stmt = $dbh->prepare("SELECT agerequis_act FROM pact.$vue WHERE $vue.$identifiant = '$id'");
                                    $stmt->execute();
                                    $result = $stmt->fetch();
                                ?>
                                <p><?php echo $result['agerequis_act']; ?> ans</p>
                            <?php
                            }
                            if ($categorie == 'Visite') {
                            ?>
                                <h3>Visite Guidée ?</h3>
                                <?php
                                    $stmt = $dbh->prepare("SELECT guidee FROM pact.$vue WHERE $vue.$identifiant = '$id'");
                                    $stmt->execute();
                                    $result = $stmt->fetch();
                                ?>
                                <p><?php if ($result['guidee']) {echo "Oui";} else {echo "Non";} ?></p>
                            <?php
                            }
                            if ($categorie == 'Spectacle') {
                            ?>
                                <h3>Capacite d'accueil</h3>
                                <?php
                                    $stmt = $dbh->prepare("SELECT capaciteaccueil FROM pact.$vue WHERE $vue.$identifiant = '$id'");
                                    $stmt->execute();
                                    $result = $stmt->fetch();
                                ?>
                                <p><?php echo $result['capaciteaccueil']; ?> Personnes</p>
                            <?php
                            }
                            if ($categorie == "Parc d'attractions") {
                            ?>
                                <h3>Liste des attractions</h3>
                            <?php
                            }
                        ?>
                        </div>
                </section>
                <section class="petit-bloc"> <!--Horaires-->
                    <div> 
                        <h4>Horaires</h4>
                        <a href="modification-offre-pro.php?page=4" class="modifier" id="modifier5"><button>Modifier <img src="images/editer-blanc.png" alt="editer"></button></a>
                        <script>
                            document.getElementById("modifier5").addEventListener("click", function(e){
                                preventDecoJS=true;
                            });
                        </script>
                    </div>
                        <?php
                        $requete = $dbh->prepare("SELECT * FROM pact.assigner WHERE identifiant_o = '$id' ORDER BY 
                        CASE
                            WHEN jour = 'Lundi' THEN 1
                            WHEN jour = 'Mardi' THEN 2
                            WHEN jour = 'Mercredi' THEN 3
                            WHEN jour = 'Jeudi' THEN 4
                            WHEN jour = 'Vendredi' THEN 5
                            WHEN jour = 'Samedi' THEN 6
                            WHEN jour = 'Dimanche' THEN 7
                        END ASC");
                        $requete->execute();
                        $infosHoraires = $requete->fetchAll();
                        //print_r($infosHoraires);
                        ?>
                    <table>
                        <?php
                        foreach ($infosHoraires as $key => $value) {
                            if (!((substr($infosHoraires[$key]['ouverturematin'], 0, 5) == "00:00") && (substr($infosHoraires[$key]['fermeturematin'], 0, 5) == "00:00") && (substr($infosHoraires[$key]['ouverturesoir'], 0, 5) == "00:00") && (substr($infosHoraires[$key]['fermeturesoir'], 0, 5) == "00:00"))) {
                        ?>
                                <tr>
                                    <td><?php echo $infosHoraires[$key]['jour'] ?></td>
                                    <td><?php if ((substr($infosHoraires[$key]['ouverturematin'], 0, 5) == "00:00") && (substr($infosHoraires[$key]['fermeturematin'], 0, 5) == "00:00")) {echo "fermé";} else {echo substr($infosHoraires[$key]['ouverturematin'], 0, 5) ?> - <?php echo substr($infosHoraires[$key]['fermeturematin'], 0, 5);} ?></td>
                                    <td><?php if ((substr($infosHoraires[$key]['ouverturesoir'], 0, 5) == "00:00") && (substr($infosHoraires[$key]['fermeturesoir'], 0, 5) == "00:00")) {echo "fermé";} else {echo substr($infosHoraires[$key]['ouverturesoir'], 0, 5) ?> - <?php echo substr($infosHoraires[$key]['fermeturesoir'], 0, 5);} ?></td>
                                </tr>
                        <?php
                            }
                        ?>
                        <?php
                        }
                        ?>
                    </table>
                </section>
            </div>
            <div style="display:none;">
                <section class="bloc"> <!--Avis-->
                    <div>
                        <h4>Avis</h4>
                    </div>
                    <input id="titreAvis" name="Titre" placeholder="Excellent, sublime..." limit="50"></input>
                    <textarea id="descriptionAvis" name="Avis" placeholder="L'endroit parfait pour une soirée tranquille..." limit="500"></textarea>
                    <button id="buttonCreateAvis">Ajouter un avis</button>

                    <!-- Afficher les avis -->
                    <div id="scrollAvis"></div> 
                    <script>
                        
                        async function supprimerAvis(){
                            await fetch(`https://ben7.ventsdouest.dev/gestionAvis.php?idOffre=${<?php echo json_encode($_SESSION['idOffre']); ?>}&supprimer=true`);
                            
                            afficherAvis(); // Refresh les avis
                        }

                        async function afficherAvis(){
                            let zoneAvis = document.getElementById("scrollAvis");
                            let rep = await fetch(`https://ben7.ventsdouest.dev/gestionAvis.php`);
                            let repHTML = await rep.json();
                            zoneAvis.innerHTML = repHTML;
                            
                            var bnSupprimerAvis = document.getElementById("bnSupprimerAvis");
                            if (bnSupprimerAvis!=null){
                                bnSupprimerAvis.addEventListener("click", supprimerAvis);
                            }
                        }

                        async function createAvis(){
                            // Si l'utilisateur n'est pas connecté
                            if (<?php echo json_encode($_SESSION['identifiant']) ?>==''){
                                window.open(`https://ben7.ventsdouest.dev/page_connexion.php`, '_self') // On invite l'utilisateur de se connecter
                            } else if (<?php echo json_encode($_SESSION['estMembre']) ?>){ // Sinon on publie son avis (on teste au cas où si on est connecté à un pro ou pas)
                                
                                let rep = await fetch(`https://ben7.ventsdouest.dev/gestionAvis.php?idOffre=${<?php echo json_encode($_SESSION['idOffre']); ?>}&publie=true`);
                                let aDejaPublie = await rep.json();

                                if (!aDejaPublie){ // Si il n'a pas déjà publié un avis
                                    let titreAvis = encodeURIComponent(document.getElementById("titreAvis").value);
                                    let descriptionAvis = encodeURIComponent(document.getElementById("descriptionAvis").value);

                                    await fetch(`https://ben7.ventsdouest.dev/gestionAvis.php?idOffre=${<?php echo json_encode($_SESSION['idOffre']); ?>}&titreAvis=${titreAvis}&descriptionAvis=${descriptionAvis}`);

                                    afficherAvis(); // Refresh les avis
                                } else{
                                    alert("Vous avez déjà publié un avis sur cette offre !");
                                }
                            }
                        }

                        document.getElementById("buttonCreateAvis").addEventListener("click", createAvis);

                        afficherAvis(); // On affiche les avis dès que la page est chargée
                    </script>
                </section>
            </div>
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
    <script src="menu.js"></script>
</html>

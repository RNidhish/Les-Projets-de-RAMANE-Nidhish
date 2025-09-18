<?php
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
    <body id="offreMembre">
        <!-- Header -->
        <header>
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
                                    <a href="details_compte.php">Mes infos</a>
                                </li>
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
            <section id="section-infos"> <!--Infos générales de l'pact.offrerestaurant-->
                <article>
                    <div>
                        <div class="ensemble">
                            <!--Changer index.php par liste_offres_M.php-->
                            <a href="index.php"><img src="images/retour.png" alt="retour" id="retour"></a>
                            <?php
                                $stmt = $dbh->prepare("SELECT categorie FROM pact._offre WHERE _offre.identifiant_o = '$id'");
                                $stmt->execute();
                                $result = $stmt->fetch();
                            ?>
                            <h4><?php echo $result['categorie']; ?></h4>
                        </div>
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
                            <img src="images/clockvert.png" alt="clockvert" class="logo">
                            <p id="etat">Ouvert</p>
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
                        <img src="images/etoile.png" alt="etoile" class="logo">
                        <?php
                            $stmt = $dbh->prepare("SELECT note,nombreavis FROM pact.$vue WHERE $vue.$identifiant = '$id'");
                            $stmt->execute();
                            $result = $stmt->fetch();
                            if ($categorie == 'Restaurant') {
                                $stmt2 = $dbh->prepare("SELECT gammeprix FROM pact.$vue WHERE $vue.$identifiant = '$id'");
                                $stmt2->execute();
                                $result2 = $stmt2->fetch();
                        ?>
                                <p><?php echo $result['note'] . " (" . $result['nombreavis'] . " avis) | <u>" . $result2['gammeprix'] . "</u></p>"; ?></p>
                        <?php
                            }
                            else{
                        ?>
                                <p><?php echo $result['note'] . " (" . $result['nombreavis'] . " avis)"?></p>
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
                    <div class="slide-container"> <!--Diaporama images d'aperçu-->
                        <div class="custom-slider fade">
                            <img class="slide-img" src="images/image-offre-1.png" alt="image1">
                        </div>
                        <div class="custom-slider fade">
                            <img class="slide-img" src="images/image-offre-2.png" alt="image2">
                        </div>
                        <div class="custom-slider fade">
                            <img class="slide-img" src="images/benoit.jpg" alt="image3">
                        </div>
                        <a class="prev" onclick="plusSlides(-1)"><</a>
                        <a class="next" onclick="plusSlides(1)">></a>
                        <br>
                        <div class="slide-dot">
                            <span class="dot" onclick="currentSlide(1)"></span>
                            <span class="dot" onclick="currentSlide(2)"></span>
                            <span class="dot" onclick="currentSlide(3)"></span>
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
                                <p><?php echo $result['duree_act']; ?></p>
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
                                <p><?php echo $result['duree_vis']; ?></p>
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
                                <p><?php echo $result['duree_s']; ?></p>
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
                                <p><?php echo $result['typerepas']; ?></p>  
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
                                <p><?php echo $result['guidee']; ?></p>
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
                                <h3>A faire(Liste des attractions)</h3>
                            <?php
                            }
                        ?>
                        </div>
                </section>
                <section class="petit-bloc"> <!--Horaires-->
                    <div>
                        <h4>Horaires</h4>
                    </div>
                        <?php
                        $requete = $dbh->prepare("SELECT identifiant_hor FROM pact._assigner WHERE identifiant_o = '$id'");
                        $requete->execute();
                        $idHoraires = $requete->fetchAll();
                        ?>
                    <table>
                        <?php
                        foreach ($idHoraires as $key => $value) {
                            $id_hor = $value['identifiant_hor'];
                            $requete = $dbh->prepare("SELECT * FROM pact._horaire WHERE identifiant_hor = '$id_hor'");
                            $requete->execute();
                            $infosHoraires = $requete->fetchAll()[0];
                        ?>
                        <tr>
                            <td><?php echo $infosHoraires['jour'] ?></td>
                            <td><?php echo substr($infosHoraires['ouverturematin'], 0, 5) ?> - <?php echo substr($infosHoraires['fermeturematin'], 0, 5) ?></td>
                            <td><?php echo substr($infosHoraires['ouverturesoir'], 0, 5) ?> - <?php echo substr($infosHoraires['fermeturesoir'], 0, 5) ?></td>
                        </tr>
                        <?php
                        }
                        ?>
                    </table>
                </section>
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
        <script src="menu.js"></script>
    </body>
</html>
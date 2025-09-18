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
    if (!$_SESSION['estMembre']){
        header("Location: ./liste_offres_P.php");
        exit();
    }
    require_once("./db_connection.php");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PACT - Offres</title>
    <link rel="stylesheet" href="styleListeOffres.css">
</head>
<body>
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
                                <a href="#">Mes infos</a>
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

    <!-- Main -->
    <main>
        <!-- Début de la création de la liste des offres -->
        <div id = "liste_offres">
            <?php
            // Récuperation de toute les offres dans la base de données
            $stmt = $dbh->prepare("SELECT * FROM pact._offre where enligne = 'true'");
            $stmt->execute();
            $resultOffre = $stmt->fetchAll();
            // Boucle for qui boucle pour le nombre d'offre dans la bdd
            foreach ($resultOffre as $key => $value){
                ?>
                <!-- Début de la création de la vignette d'une offre -->
                <section id = "boite_apercu">
                    <!-- Article contenant la date de derniere mise à jour de l'offre, le type d'offre, l'image d'illustration et le bouton de mise "en ligne"/"hors ligne" -->
                    <article id = "droite_boite">
                        <h4 id="categorie_offre">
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
                            // On regarde si l'offre a une image qui lui est associée, si elle n'en a pas on mets la puce de catégorie a la place
                            if($stmt2->rowCount() == 0){
                                switch ($value['categorie']){
                                    case 'Restaurant':
                                        ?>
                                        <img src="./images/restaurant.png" alt="Icone Categorie" width=350 height=260>
                                        <?php
                                        break;
                                    
                                    case 'Visite':
                                        ?>
                                        <img src="./images/musee.png" alt="Icone Categorie" width=350 height=260>
                                        <?php
                                        break;
                                    
                                    case 'Activité':
                                        ?>
                                        <img src="./images/velo.png" alt="Icone Categorie" width=350 height=260>
                                        <?php
                                        break;

                                    case 'Spectacle':
                                        ?>
                                        <img src="./images/billet.png" alt="Icone Categorie" width=350 height=260>
                                        <?php
                                        break;

                                    case "Parc d'attractions":
                                        ?>
                                        <img src="./images/attraction.png" alt="Icone Categorie" width=350 height=260>
                                        <?php
                                        break;

                                    default:
                                        break;
                                }
                            }
                            // si l'offre a une image on la met comme illustration
                            else{
                                ?>
                                <img id="image_offre" src="
                                <?php
                                echo $resultImgOffre['urlimg'];
                                ?>
                                " alt="Ilustation Offre" width=350 height=260>
                                <?php
                            }
                        ?>
                    </article>
                    <!-- Div englobant les infos, le bouton de détails de l'offre et l'état de l'offre(Ouvert/Fermé) -->
                    <div id = "infos_bouton_etat">
                        <!-- Article contenant le titre de l'offre, son résumé, le professionnel a son origine, sa localisation et son prix -->
                        <article id = "infos">
                            <!-- hgroup du titre, du nom de pro et de résumé de l'offre -->
                            <hgroup>
                                <h3 id = "titre_offre"><?php echo $value['titre']; ?></h3>
                                <h6 id = "nom_offre"><?php echo $value['denominationpro_o']; ?></h6>
                                <h5 id = "resume_offre"><?php echo $value['resume']; ?></h5>
                            </hgroup>
                            <!-- Div de la localisation et du prix -->
                            <div id = "loc">
                                <img src="./images/localisateur.png" alt="Icone Localistaion">
                                <div>
                                    <?php
                                        $stmt3 = $dbh->prepare("SELECT * FROM pact._offre natural join pact._adresse where identifiant_o='$idOffre';");
                                        $stmt3->execute();
                                        $resultAdresse = $stmt3->fetch();
                                    ?>
                                    <h5><?php echo $resultAdresse['numrue'].' '.$resultAdresse['nomrue'] ?>,<br></h5>
                                    <h5><?php echo $resultAdresse['codepostal'].' '.$resultAdresse['ville'] ?>,<br></h5>
                                    <h5>France.</h5>
                                </div>
                                <h5 id = "prix_offre"><img src="./images/euro.png" alt="Icone Prix">&nbsp;&nbsp;<?php echo $value['tarifsmin'] ?></h5>
                            </div>
                        </article>
                        <!-- Article contenant l'état de l'offre et le bouton d'accès au détails de l'offre -->
                        <article id = "bouton_etat">
                            <!-- Changement d'état (fermé, ouvert ou ferme bientot) de l'offre -->
                            <?php
                                $etat = "Ouvert";
                                switch ($etat) {
                                    case "Fermé":
                                        ?>
                                        <style>
                                            /* changement de la couleur de l'etat */
                                            #bouton_etat h4{
                                                color: #DB7979;
                                            }
                                            /* fin changement de la couleur de l'etat */
                                        </style>
                                        <h4 id = "etat_offre"><img src="./images/clockrouge.png" alt="Icone Etat"><?php echo $etat?></h4>
                                        <?php
                                        break;
                                    case "Ouvert":
                                        ?>
                                        <style>
                                            /* changement de la couleur de l'etat */
                                            #bouton_etat h4{
                                                color: #049B7F;
                                            }
                                            /* fin changement de la couleur de l'etat */
                                        </style>
                                        <h4 id = "etat_offre"><img src="./images/clockvert.png" alt="Icone Etat"><?php echo $etat?></h4>
                                        <?php
                                        break;
                                    case "Ferme bientôt":
                                        ?>
                                        <style>
                                            /* correction de l'emplacement du bouton */
                                            #bouton_etat{
                                                left: 5em;
                                            }
                                            /* fin correction de l'emplacement du bouton */
                                            /* changement de la couleur de l'etat */
                                            #bouton_etat h4{
                                                color: orange;
                                            }
                                            /* fin changement de la couleur de l'etat */
                                        </style>
                                        <h4 id = "etat_offre"><img src="./images/clockorange.png" alt="Icone Etat"><?php echo $etat?></h4>
                                        <?php
                                        break;
                                    default:
                                        break;
                                }
                            ?>
                            <form id = "btn_details" method="POST" action="./details-offre-front-office.php">
                                <input type="submit" name=<?php echo '"'.$value['identifiant_o'].'"'?> value="Détails"></input>
                            </form>
                        </article>
                    </div>
                    <!-- Fin du div "infos_bouton_etat" -->
                    <!-- Article contenant la note moyenne de l'offre et son nombre d'avis total -->
                    <article id = "note_avis">
                        <h5 id = "note_offre"><img src="./images/etoile.png" alt="Icone Note"><?php echo $value['note'] ?></h5>
                        <h6 id = "nb_avis_offre">(<?php echo $value['nombreavis'] ?> avis)</h6>
                    </article>
                </section>
            <!-- Fin de la création de la vignette d'une offre -->
            <?php
            }
            ?>
        </div>
        <!-- Fin de la création de la liste des offres -->
    </main>

    <!--Footer-->
    <footer id = "footer">
        <!-- Section englobant tout le footer -->
        <section id="footer_container">
            <!-- Article contenant le logo PACT -->
            <article id="footer_logo">
                <img src="./images/logo.png" alt="PACT Logo" id="footer-logo">
            </article>
            <!-- Article contenant les informations de contacts du site -->
            <article id="contact_info">
                <h3>Nous contacter</h3>
                <p>Rue Edouard Branly, 22300<br>Lannion</p>
                <p>02 96 48 36 57</p>
                <a href="mailto:tripenarvor@outlook.fr">tripenarvor@outlook.fr</a>
            </article>
            <!-- Article contenant les informations légales du site -->
            <article id="footer_right">
                <h3>Informations légales</h3>
                <ul>
                    <li><a href="#">Mentions légales</a></li>
                    <li><a href="#">Conditions générales de ventes</a></li>
                    <li><a href="#">Données personnelles</a></li>
                    <li><a href="#">Gestions des cookies</a></li>
                </ul>
            </article>
        </section>
    </footer>
    <script src="menu.js"></script>
</body>
</html>
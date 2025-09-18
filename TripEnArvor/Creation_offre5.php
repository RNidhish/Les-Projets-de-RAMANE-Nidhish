<?php


require_once("db_connection.php");

// -- Constantes
define('COULEUR_SECONDAIRE', '#049B7F');

if (array_key_exists('nomOffre', $_POST)) {
    // Page 1
    $nomOffre = $_POST['nomOffre'];
    $requete = $dbh->prepare("UPDATE pact._offre SET titre = '$nomOffre' WHERE identifiant_o = 'OFFRE-1'");
    $requete->execute();

    $typeOption = $_POST['rbOption'];
    if ($typeOption == "enRelief") {
        $requete = $dbh->prepare("UPDATE pact._offre SET alaune = 'false' WHERE identifiant_o = 'OFFRE-1'");
        $requete->execute();
        $requete = $dbh->prepare("UPDATE pact._offre SET enrelief = 'true' WHERE identifiant_o = 'OFFRE-1'");
        $requete->execute();
    } else if ($typeOption == "ALaUne") {
        $requete = $dbh->prepare("UPDATE pact._offre SET enrelief = 'false' WHERE identifiant_o = 'OFFRE-1'");
        $requete->execute();
        $requete = $dbh->prepare("UPDATE pact._offre SET alaune = 'true' WHERE identifiant_o = 'OFFRE-1'");
        $requete->execute();
    } else {
        $requete = $dbh->prepare("UPDATE pact._offre SET alaune = 'false' WHERE identifiant_o = 'OFFRE-1'");
        $requete->execute();
        $requete = $dbh->prepare("UPDATE pact._offre SET enrelief = 'false' WHERE identifiant_o = 'OFFRE-1'");
        $requete->execute();
    }
} else if (array_key_exists('resume', $_POST)) {
    // Page 2
    $resumeOffre = $_POST['resume'];
    $requete = $dbh->prepare("UPDATE pact._offre SET resume = '$resumeOffre' WHERE identifiant_o = 'OFFRE-1'");
    $requete->execute();

    $descriptionOffre = $_POST['description'];
    $requete = $dbh->prepare("UPDATE pact._offre SET description = '$descriptionOffre' WHERE identifiant_o = 'OFFRE-1'");
    //$requete->execute();

    $accessibiliteOffre = $_POST['pmr'];
    $requete = $dbh->prepare("UPDATE pact._acces SET accessibilite = '$accessibiliteOffre' WHERE identifiant_o = 'OFFRE-1'");
    //$requete->execute();
} else if (array_key_exists('codePostal', $_POST)) {
    // Page 3
    $codePostal = $_POST['codePostal'];
    $requete = $dbh->prepare("UPDATE pact._adresse SET codepostal = '$codePostal' WHERE identifiant_adr = (SELECT identifiant_adr FROM pact._offre WHERE identifiant_o = 'OFFRE-1')");
    $requete->execute();

    $ville = $_POST['ville'];
    $requete = $dbh->prepare("UPDATE pact._adresse SET ville = '$ville' WHERE identifiant_adr = (SELECT identifiant_adr FROM pact._offre WHERE identifiant_o = 'OFFRE-1')");
    $requete->execute();

    $numRue = $_POST['numRue'];
    $requete = $dbh->prepare("UPDATE pact._adresse SET numrue = '$numRue' WHERE identifiant_adr = (SELECT identifiant_adr FROM pact._offre WHERE identifiant_o = 'OFFRE-1')");
    $requete->execute();

    $nomRue = $_POST['nomRue'];
    $requete = $dbh->prepare("UPDATE pact._adresse SET nomrue = '$nomRue' WHERE identifiant_adr = (SELECT identifiant_adr FROM pact._offre WHERE identifiant_o = 'OFFRE-1')");
    $requete->execute();

    $complementAdr = $_POST['complementAdr'];
    $requete = $dbh->prepare("UPDATE pact._adresse SET complementadr = '$complementAdr' WHERE identifiant_adr = (SELECT identifiant_adr FROM pact._offre WHERE identifiant_o = 'OFFRE-1')");
    $requete->execute();

    $email = $_POST['email'];
    $requete = $dbh->prepare("UPDATE pact._compte SET email_c = '$email' WHERE code_c = (SELECT code_cp FROM pact._offre WHERE identifiant_o = 'OFFRE-1')");
    $requete->execute();

    $siteWeb = $_POST['siteWeb'];
    $requete = $dbh->prepare("UPDATE pact._offre SET siteweb = '$siteWeb' WHERE identifiant_o = 'OFFRE-1'");
    $requete->execute();

    /* $coordTel = $_POST['telephone'];
    $requete = $dbh->prepare("UPDATE pact._offre SET coordtel_o = '$telephone' WHERE identifiant_o = 'OFFRE-1'");
    $requete->execute(); */
} else if (array_key_exists('prixMini', $_POST)) {
    // Page 4
}


// Récupération des informations générales de l'offre
$requete = $dbh->prepare("SELECT * FROM pact._offre WHERE identifiant_o = 'OFFRE-1'");
$requete->execute();
$informationsOffre = $requete->fetchAll();
?>
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Confirmation</title>
        <link rel="stylesheet" href="Creation_offre_style.css">
        <link rel="icon" href="images/logo.png">
    </head>
    <body>
        
<header style="background-color: <?php echo COULEUR_SECONDAIRE; ?>">
    <a href="accueil.php">
        <img src="./images/logo.png" alt="PACT Logo">
    </a>
    <div class="recherche_boite">
        <input type="text" placeholder="Rechercher une offre">
        <button class="recherche_btn" style="background-color: <?php echo COULEUR_SECONDAIRE; ?>">
            <img src="./images/loupe.png" alt="Search">
        </button>
    </div>
    
    <div class="login_btn">
        <a href="page_connexion.php">
            <p><img src="./images/compte.png" alt="User Icon">Se connecter</p>
        </a>
    </div>
</header>
        <main>
        <div id="Creation_offre">
        <h1 class="titre">Création d'une offre</h1>

        <div class="container">
            <!-- Étapes identiques -->
            <div class="etape">
                <div class="circle-fini">
                    <img src="./images/SVG.png" alt="Étape active">
                </div>
                <div class="active-text">Titre et catégorie</div>
                <div class="line1"></div>
            </div>
            <div class="etape">
            <div class="circle-fini">
                    <img src="./images/SVG.png" alt="Étape active">
                </div>
                <div class="active-text">Photos et description</div>
                <div class="line1"></div>
            </div>
            <div class="etape">
            <div class="circle-fini">
                    <img src="./images/SVG.png" alt="Étape active">
                </div>
                <div class="active-text">Coordonnées</div>
                <div class="line1"></div>
            </div>
            <div class="etape">
                <div class="circle-fini">
                    <img src="./images/SVG.png" alt="Étape active">
                </div>
                <div class="active-text">Horaires et prix</div>
                <div class="line1"></div>
            </div>
            <div class="etape">
                <div class="circle active">5</div>
                <div class="active-text">Confirmation</div>
            </div>
        </div>
            <div id="confirmation">
                <section id="section-infos"> <!--Infos générales de l'offre-->
                    <article>
                        <div>
                            <div class="ensemble">
                                <a href="details-offre-back-office.php"><img src="images/retour.png" alt="retour" id="retour"></a>
                                <h4>Restaurant</h4>
                            </div>
                        </div>
                        <div>
                            <div id="titre">
                                <h4><?php echo $informationsOffre[0]['titre'] ?></h4>
                                <p>Grand Groupe</p>
                            </div>
                            <div class="ensemble">
                                <img src="images/clockrouge.png" alt="clockrouge" class="logo">
                                <p id="etat">Fermé</p>
                            </div>
                            <div>
                            <p>Française, Gastronomique</p>
                            </div>
                        </div>
                        <div class="ensemble">
                            <img src="images/etoile.png" alt="etoile" class="logo">
                            <p>4,5 (753 avis) | <u>N°1 sur 3 restaurants à Rospez</u> | <u>€€€</u>, <u>Française</u>, <u>Européenne</u></p>
                        </div>
                        <div class="ensemble">
                            <img src="images/localisateur.png" alt="localisateur" class="logo">
                            <p>29 Route de Tréguier, 22300 Rospez France</p>
                        </div>
                        <div id="liens">
                            <div class="ensemble">
                                <img src="images/telephone.png" alt="telephone" class="logo">
                                <p><u>+33 2 96 37 04 28</u></p>
                            </div>
                            <div class="ensemble">
                                <img src="images/email.png" alt="email" class="logo">
                                <p><u>E-mail</u></p>
                            </div>
                            <div class="ensemble">
                                <img src="images/web.png" alt="web" class="logo">
                                <p><u>Site Web</u></p>
                            </div>
                        </div>
                    </article>
                    <article>
                        <figure>
                            <img src="images/apercu.png" alt="aperçu">
                        </figure>
                    </article>
                    <article>
                        <p><strong>La Ville Blanche</strong>, en plein cœur du Trégor, non loin de la côte de Granit Rose vous accueille pour le plaisir des papilles.</p>
                        <br>
                        <p>Ce petit corps de ferme repris par la famille Jaguin est devenu au fil du temps une Maison de renom. D’aventures en aventures, la passion de cette cuisine s’est maintenant transmise, des souvenirs et des moments se sont déroulés dans cette Maison symbolique de Bretagne. Gorgé d’histoire, venez continuer de l’écrire avec Maud et Yvan Guglielmetti.</p>
                    </article>
                </section>
                <div>
                <section class="bloc1"> <!--Emplacement et coordonnées-->
                    <h4>Emplacement et coordonnées</h4>
                        <figure>
                            <img src="images/carte.png" alt="carte">
                        </figure>
                    
                        <div class="ensemble">
                            <img src="images/localisateur.png" alt="localisateur" class="logo">
                            <p>29 Route de Tréguier, 22300 Rospez France</p>
                        </div>
                        <div id="liens">
                            <div class="ensemble">
                                <img src="images/telephone.png" alt="telephone" class="logo">
                                <p><u>+33 2 96 37 04 28</u></p>
                            </div>
                            <div class="ensemble">
                                <img src="images/email.png" alt="email" class="logo">
                                <p><u>E-mail</u></p>
                            </div>
                            <div class="ensemble">
                                <img src="images/web.png" alt="web" class="logo">
                                <p><u>Site Web</u></p>
                            </div>
                        </div>
                    
                        </section>
                <section class="row-dh">
                    <section class="petit-bloc "> <!--Détails-->
                        <h4>Détails</h4>
                        <div id="details">
                            <div class="ensemble">
                                <h3>Fourchette des prix</h3>
                                <p>26,00 €-94,00 €</p>
                            </div>
                            <div class="ensemble">
                                <h3>Cuisine</h3>
                                <p>Française, Européenne</p>
                            </div>
                            <div class="ensemble">
                                <h3>Repas</h3>
                                <p>Déjeuner, Dîner, Boissons</p>
                            </div>
                        </div>
                    </section>
                    <section class="petit-bloc"> <!--Horaires-->
                        <div>
                            <h4>Horaires</h4>
                        </div>
                        <table>
                            <tr>
                                <td>Mercredi</td>
                                <td>12:00 - 13:30</td>
                            </tr>
                            <tr>
                                <td>Jeudi</td>
                                <td>12:00 - 13:30<br>19:30 - 21:00</td>
                            </tr>
                            <tr>
                                <td>Vendredi</td>
                                <td>12:00 - 13:30<br>19:30 - 21:00</td>
                            </tr>
                            <tr>
                                <td>Samedi</td>
                                <td>12:00 - 13:30<br>19:30 - 21:00</td>
                            </tr>
                            <tr>
                                <td>Dimanche</td>
                                <td>12:00 - 13:30<br>19:30 - 21:00</td>
                                   </tr>
                        </table>
                    </section> 
                </section>
                    
                            
                
                </div>
            </div>

            <form method="POST" action="../Modification-offre/Modification-offre-pro.php">
            <input class="page-modi" type="submit" value="Modifier">
            
            </form>
            <input class="page-cree" type="submit" value="Créer l’offre">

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
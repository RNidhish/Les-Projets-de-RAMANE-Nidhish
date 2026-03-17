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
    if (!$_SESSION['estMembre']){
        header("Location: ./liste_offres_P.php");
        exit();
    }

    require_once("./db_connection.php");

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
                return "Fermé";
            }
            elseif (date("H:i:a") <= $value['ouverturematin']){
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
    <script>
        function triPrix(checkbox) { 
            const unique = document.getElementById(checkbox.id === 'triASC' ? 'triDESC' : 'triASC');
            unique.checked = false;
            document.getElementById('triForm').submit();
        }
    </script>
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
    <?php
        // Récuperation de toute les offres dans la base de données
        $stmt = $dbh->prepare("SELECT * FROM pact._offre where enligne = 'true'");
        $stmt->execute();
        $resultOffre = $stmt->fetchAll();
        // tableau cotenant les identifiants des offres affichées
        $tabOffres = array();
        foreach ($resultOffre as $cle => $valeur){
            $tabOffres[] = $valeur['identifiant_o'];
        }
    ?>
    <script>
        async function getFiltres(nomFiltre){
            let response = await fetch(`https://ben7.ventsdouest.dev/filtres.php?categorie=${nomFiltre}`);
            let data = await response.json();

            var tabOffreResult=[];

            for (let offre of data){
                tabOffreResult.push(offre['identifiant_o']); // On doit récupérer uniquement l'identifiant de l'offre (comme c'est un tableau à 2 dimensions)
            }

            return tabOffreResult;
        }

        function cacherOffres(tableauOffreAGarder){
            let tabOffres = <?php echo json_encode($tabOffres);?>;

            if (tableauOffreAGarder.length>0){
                for (let offre of tabOffres){
                    if (!tableauOffreAGarder.includes(offre)){
                        console.log(offre);
                        document.getElementById(offre).style.display = 'none';
                    }
                }
            }
        }

        async function resetAffichage(tab=null){
            for (let offre of <?php echo json_encode($tabOffres);?>){ // On réaffiche tout
                document.getElementById(offre).style.display = 'flex';
            }

            await rechercheMotcle(); // On cache tout ce qui ne convient pas à la recherche
            if (tab!=null){
                cacherOffres(tab); // On cache tout ce qui ne convient pas aux filtres
            }

            var aucuneOffre=true;

            for (let offre of <?php echo json_encode($tabOffres);?>){ // On réaffiche tout
                if (!(document.getElementById(offre).style.display == 'none')){
                    aucuneOffre=false;
                }
            }

            if(aucuneOffre){
                document.querySelector("#resultRecherche").innerHTML = "Aucune offre correspondant</br>à votre recherche n'a été trouvée";
            }
        }
    </script>
    <script>
        // Fonction pour trier les offres
        function trierOffres() {
            const tabOffres = <?php echo json_encode($tabOffres); ?>; // Récupérer les identifiants des offres
            const offres = tabOffres.map(id => {
                return {
                    id: id,
                    prix: parseFloat(document.getElementById(id).querySelector('#prix_offre').textContent.replace('€', '').trim())
                };
            });

            const tri = document.querySelector('input[name="tri"]:checked').value;

            // Tri des offres
            if (tri === 'asc') {
                offres.sort((a, b) => a.prix - b.prix);
            } else if (tri === 'desc') {
                offres.sort((a, b) => b.prix - a.prix);
            }

            // Réafficher les offres triées
            const listeOffres = document.getElementById('liste_offres');
            listeOffres.innerHTML = ''; // Vider la liste actuelle

            offres.forEach(offre => {
                const offreElement = document.getElementById(offre.id);
                listeOffres.appendChild(offreElement); // Réajouter l'élément trié
            });
        }

        // Écouter les changements sur les boutons radio
        document.querySelectorAll('input[name="tri"]').forEach(radio => {
            radio.addEventListener('change', trierOffres);
        });
    </script>
    <!-- Header -->
    <header>
        <a id="hrefLogoAccueil" href="liste_offres_M_V.php">
            <img src="./images/logo.png" alt="PACT Logo">
        </a>
        <script>
            document.getElementById("hrefLogoAccueil").addEventListener("click", function(e){
                preventDecoJS=true;
            });
        </script>
        <div id="recherche_boite">
            <input id = "MonMotCle" type="text" placeholder="Rechercher une offre">
            <button id="recherche_btn">
                <img src="./images/loupe.png" alt="Search">
            </button>
        </div>
        <!-- <script src="recherche.js"></script> -->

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
                    <p><img src="./images/compte.png" alt="User Icon"><span>Se connecter</span></p>
                </a>
            </div>
        <?php
        }
        ?>
    </header>

    <!-- Main -->
    <main id="main_liste">
        <!-- Début de la création de la liste des offres -->
        <div id = "liste_offres">
            <!-- Formulaire de tri -->
            <form id="triForm" method="POST" class="menuTriFiltre" action="">
                <div class="section-tri">
                    <div class="menu-TF-head">
                        <img src="../../images/tri.png" alt="logo de tri">
                        <h5>Trier par :</h5>
                    </div>
                    <div class="tri-prix">
                        <label>
                            <input type="radio" id="triASC" name="tri" value="asc" onclick="triPrix(this)"> Prix croissant
                        </label>
                        <label>
                            <input type="radio" id="triDESC" name="tri" value="desc" onclick="triPrix(this)"> Prix décroissant
                        </label>
                    </div>

                    <!-- hidden dans le css -->
                    <div class="tri-autre" hidden> 
                        <label>
                            <input type="radio" name="triAutre" value="prix">Prix
                        </label>
                        <label>
                            <input type="radio" name="triAutre" value="note">Note des avis
                        </label>
                        <label>
                            <input type="radio" name="triAutre" value="récent">Récent
                        </label>
                    </div>
                </div>

                <div class="section-filtre">
                    <div class="menu-TF-head">
                        <img src="../../images/filtre.png" alt="logo de filtre">
                        <h5>Filtrer par :</h5>
                    </div>
                    <div class="catégorie">
                        <h6>Catégorie :</h6>
                        <label>
                            <input type="checkbox" id="Restaurant" class="checkboxCategorie" name="catégorie" value="restaurant"> Restauration
                        </label>
                        <label>
                            <input type="checkbox" id="Spectacle" class="checkboxCategorie" name="catégorie" value="spectacle"> Spectacle
                        </label>
                        <label>
                            <input type="checkbox" id="Visite" class="checkboxCategorie" name="catégorie" value="visite"> Visite
                        </label>
                        <label>
                            <input type="checkbox" id="Activité" class="checkboxCategorie" name="catégorie" value="activité"> Activité
                        </label>
                        <label>
                            <input type="checkbox" id="Parc" class="checkboxCategorie" name="catégorie" value="parc"> Parcs d'attractions
                        </label>
                    </div>

                    <div class="lieu" hidden>
                        <h6>Lieu :</h6>
                        <input type="text" placeholder="Recherche de lieu">
                    </div>

                    <div class="date" hidden>
                        <div class="menu-Periode-head">
                            <img src="../../images/calendrier.png" alt="logo de calendrier">
                            <h6>Période :</h6>
                        </div>
                        <input type="date">
                    </div>

                    <div class="statut" hidden>
                        <label>
                            <input type="checkbox" name="statut" value ="ouvert">Ouvert
                        </label>
                        <label>
                            <input type="checkbox" name="statut" value="fermé">Fermé
                        </label>
                    </div>

                    <div class="intervalle-prix" hidden>
                        <input type="number" class="champ-prix" placeholder="0€">
                        <label>
                            < offre < 
                        </label>
                        <input type="number" class="champ-prix" placeholder="€€€">
                    </div>

                    <div class="fourchette-note" hidden>
                    <label>
                            1<input type="checkbox" name="1" value="1">
                        </label>
                        <label>
                            2<input type="checkbox" name="2" value="2">
                        </label>
                        <label>
                            3<input type="checkbox" name="3" value="3">
                        </label>
                        <label>
                            4<input type="checkbox" name="4" value="4">
                        </label>
                        <label>
                            5<input type="checkbox" name="5" value="5">
                        </label>
                    </div>
                </div>
                <input id="bnReset" type="reset" value="Réinitialiser"/>
                <script>
                    document.getElementById("bnReset").addEventListener("click", function(e){
                        resetAffichage();
                    });
                </script>
            </form>
            <h2 id = "resultRecherche"></h2>
            <?php
            if (isset($_POST['tri'])) {
                include 'triPrix.php';
            }
            // Boucle for qui boucle pour le nombre d'offre dans la bdd
            foreach ($resultOffre as $key => $value){
                $enRelief = $value['enrelief'];
                ?>
                <!-- Début de la création de la vignette d'une offre -->
                <section id=<?php echo $value['identifiant_o']?> class="boite_apercu" <?php if ($enRelief){ echo 'class = "boite_relief"'; }?>>
                    <?php
                        if($enRelief){
                            ?>
                            <style>
                                .boite_relief{
                                    outline: 0.6em solid #4180de;
                                }
                            </style>
                            <?php
                        }
                    ?>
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

                                    case "Parc d'attraction":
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
                            if(!$value['auneimage_o']){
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

                                    case "Parc d'attraction":
                                        ?>
                                        <img id="image_offre" src="./images/illu_attraction.jpg" alt="Image illustration" width=350 height=260>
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
                        <?php
                            $etat = etat_ouverture($idOffre);
                        ?>
                            <!-- Article contenant l'état de l'offre et le bouton d'accès au détails de l'offre -->
                            <article class = "bouton_etat" <?php if ($etat == 'Fermé'){ echo 'id = "etat_ferme"'; } elseif ($etat == 'Ouvert'){ echo 'id = "etat_ouvert"'; } elseif ($etat == 'Ferme bientôt'){ echo 'id = "etat_bientot_f"'; }?>>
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
                            <form id = "btn_details" method="POST" action="./details-offre-front-office.php">
                                <input type="submit" name=<?php echo '"'.$value['identifiant_o'].'"'?> value="Détails"></input>
                            </form>
                            <script>
                                document.getElementById("btn_details").addEventListener("click", function(e){
                                    preventDecoJS=true;
                                });
                            </script>
                        </article>
                    </div>
                    <!-- Fin du div "infos_bouton_etat" -->
                    <!-- Article contenant la note moyenne de l'offre et son nombre d'avis total -->
                    <article id = "note_avis" hidden>
                        <h5 id = "note_offre"><img src="./images/etoile.png" alt="Icone Note"><?php echo $value['note'] ?></h5>
                        <h6 id = "nb_avis_offre">(<?php echo $value['nombreavis'] ?> avis)</h6>
                    </article>
                </section>
            <!-- Fin de la création de la vignette d'une offre -->
            <?php
            }
            ?>
        </div>
        <!-- Script de la recherche -->
        <script>
                let ancienTailleMC = 0;
                async function rechercheMotcle() {
                    document.querySelector("#resultRecherche").innerHTML = ""
                    let motCle = document.querySelector("#MonMotCle").value;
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
                                //result.forEach((truc) => {
                                    tableauOffres.push(result.identifiant_o)
                                //});
                            });
                            let tabExclusion = tabOffres.filter((e) => !tableauOffres.includes(e))
                            for (let offre of tabExclusion){
                                document.getElementById(offre).style.display = 'none';
                            }
                        }
                        else{
                            for (let offre of tabOffres){
                                document.getElementsByClassName("boite_apercu")[offre].style.display = 'none';
                            }
                            document.querySelector("#resultRecherche").innerHTML = "Aucune offre correspondant à votre recherche n'a été trouvée"
                        }
                    }
                    else{
                        for (let offre of tabOffres){
                            document.getElementById(offre).style.display = 'flex';
                        }
                    }
                }
                document.getElementById('MonMotCle').addEventListener('keydown', async function(e){
                    let tabCheckboxCategories = document.getElementsByClassName("checkboxCategorie");

                    var tab = [];
                    for (let checkboxCategorie of tabCheckboxCategories){
                        if (checkboxCategorie.checked){
                            let tabOffreToKeep = await getFiltres(checkboxCategorie.id);
                            for (let idOffreToKeep of tabOffreToKeep){
                                tab.push(idOffreToKeep);
                            }
                        }
                    }

                    resetAffichage(tab);
                })
            </script>
        <!-- Fin de la création de la liste des offres -->
         
        <!-- Checkbox Filtres -->
        <script>
            var tabCheckBoxesCategorie = ["Activité", "Parc", "Restaurant", "Spectacle", "Visite"];

            for (let categorie of tabCheckBoxesCategorie){
                document.getElementById(categorie).addEventListener("click", async function(e){
                    let tabCheckboxCategories = document.getElementsByClassName("checkboxCategorie");

                    var tab = [];
                    for (let checkboxCategorie of tabCheckboxCategories){
                        if (checkboxCategorie.checked){
                            let tabOffreToKeep = await getFiltres(checkboxCategorie.id);
                            for (let idOffreToKeep of tabOffreToKeep){
                                tab.push(idOffreToKeep);
                            }
                        }
                    }

                    resetAffichage(tab);
                });
            }
        </script>
    </main>

    <!--Footer-->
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
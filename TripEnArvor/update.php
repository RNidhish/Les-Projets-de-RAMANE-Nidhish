<?php
    require_once("./db_connection.php"); // connexion à la bdd
    $idOffre = array_key_first($_POST);
    $requete = $dbh->prepare("SELECT enligne FROM pact._offre WHERE identifiant_O = '$idOffre'"); // créer la requete sql
    $requete->execute(); // execute la requete sql
    $enLigne = $requete->fetchAll();
    if (count($enLigne) == 0) {
        $enLigne = 'false';
    }
    else{
        $enLigne = 'true';
    }
    $requete = $dbh->prepare("UPDATE pact._offre SET enligne = $enLigne WHERE identifiant_O = '$idOffre'"); // créer la requete sql
    $requete->execute(); // execute la requete sql
    $message = $requete->rowCount() ? "MAJ reussite " . ($enLigne ? "enligne" : "horsligne") : "MAJ non réussite"; // affiche dans l'url le resultat de la maj
    header("Location: liste_offres_P.php?message=urlencode($message)"); // remet vers la page de base
    exit;
?>
<html>
    <body>
        <?php print_r($enLigne); ?>
</body>
</html>
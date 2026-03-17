<?php
    require_once("./db_connection.php"); // connexion à la bdd
    $idOffre = $_POST['idOffre'];
    $requete = $dbh->prepare("SELECT enLigne FROM pact._offre WHERE identifiant_O = '$idOffre'"); // créer la requete sql
    $requete->execute(); // execute la requete sql
    $enLigne = $requete->fetchAll();
    if (!$enLigne[0]['enligne']) {
        $enLigne = 'true';
    }
    else{
        $enLigne = 'false';
    }
    $requete = $dbh->prepare("UPDATE pact._offre SET enLigne = " . $enLigne . " WHERE identifiant_O = '$idOffre'"); // créer la requete sql
    $requete->execute(); // execute la requete sql
    $message = $requete->rowCount() ? "MAJ reussite " . ($enLigne ? "enligne" : "horsligne") : "MAJ non réussite"; // affiche dans l'url le resultat de la maj
    header("Location: liste_offres_P.php?message=urlencode($message)"); // remet vers la page de base
    exit;
?>
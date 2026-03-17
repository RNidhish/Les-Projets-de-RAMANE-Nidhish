<?php
    session_start();
    require_once('fonctionsBDD.php');
    require_once('db_connection.php');

    if (isset($_GET['titreAvis'])){ // Si on insère un avis
        insererAvis($_SESSION['identifiant'], $_GET['idOffre'], $_GET['titreAvis'], $_GET['descriptionAvis']);
    } else if (isset($_GET['publie'])){ // Si on cherche si le compte à déjà publié un avis
        echo json_encode(aDejaPublieAvis($_SESSION['identifiant'], $_GET['idOffre']));
    } else if (isset($_GET['supprimer'])){ // Si on supprime un avis
        echo json_encode(supprimerAvis($_SESSION['identifiant'], $_GET['idOffre']));
    }
    else{ // Si on affiche les avis
        echo json_encode(getInfosAvis($_SESSION['identifiant']));
    }
?>
<?php
    session_start();

    include('./fonctionsBDD.php');
    include_once('./db_connection.php');
    setHorsLigneCompte($_SESSION['identifiant'], $_SESSION['estMembre'], $_SESSION['estPrive']);

    $_SESSION['estMembre']=true;
    $_SESSION['estPrive'] = false;
    $_SESSION['identifiant'] = '';

    header("Location: ./liste_offres_M_V.php");
    exit();
?>
<?php
    session_start();
    require_once('fonctionsBDD.php');
    require_once('db_connection.php');

    echo json_encode(getListeOffresCategorie($_GET['categorie']));
?>
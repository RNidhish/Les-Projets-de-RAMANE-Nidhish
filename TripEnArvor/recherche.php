<?php
        require_once("./db_connection.php");
        $motCle = $_GET['motCle'];
        $stmt = $dbh->prepare("SELECT identifiant_o FROM pact._offre natural join pact._adresse WHERE UPPER(categorie) LIKE UPPER(:motCle) OR UPPER(titre) LIKE UPPER(:motCle) OR UPPER(resume) LIKE UPPER(:motCle) OR codepostal::TEXT LIKE :motCle OR UPPER(ville) LIKE UPPER(:motCle) OR UPPER(nomrue) LIKE UPPER(:motCle)");
        $stmt->execute(array(":motCle" => '%'.$motCle.'%'));
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode($result);
?>
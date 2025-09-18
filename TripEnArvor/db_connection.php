<?php
include('identifiantBDD.php');
try {
    $dbh = new PDO('pgsql:host='.$host.';dbname='.$dbname, $user, $pass);
    $dbh->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    print "Connection à la BDD echouée : " . $e->getMessage() . "<br/>";
    die();
}
?>
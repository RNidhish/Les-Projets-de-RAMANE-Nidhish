<?php
    function triASC($a, $b) { // fonction du tri croissant
        return $a['tarifsmin'] <=> $b['tarifsmin'];
    }
    function triDESC($a, $b) { // fonction du tri decroissant
        return $b['tarifsmin'] <=> $a['tarifsmin'];
    }

    function trierOffres(&$offres){
        if (isset($_POST['tri']) && $_POST['tri'] === 'desc') { // en fonction du tri a efffectuer, va trier $resultOffre avec la fonction adéquate
            usort($offres, 'triDESC'); // la fonction va trier en mode decroissant
        } else if (isset($_POST['tri']) && $_POST['tri'] === 'asc'){
            usort($offres, 'triASC');  // la fonction va trier en mode croissant
        }
    }

    trierOffres($resultOffre);
?>

<?php
    function mailDansBDD($mail, $estMembre){
        global $dbh;

        if ($estMembre){
            $strMembre = 'true';
        } else {
            $strMembre = 'false';
        }

        // Pas besoin de savoir si le mail reste le même car l'underscore de connexion renverra false
        $req = $dbh->prepare("SELECT COUNT(*) FROM pact._compte WHERE email_c = '$mail' AND cptmembre=$strMembre");
        $req->execute();
        $count = $req->fetchColumn();

        return $count>=1;
    }

    function CompareMdpMail($mdp, $mail){
        global $dbh;

        $req = $dbh->prepare("SELECT motDePasse_C from pact._compte WHERE email_c = '$mail'");
        $req->execute();
        $resultMdp = $req->fetchColumn();

        return password_verify($mdp, $resultMdp);
    }

    function CompareMdpId($idCompte, $mdp){
        global $dbh;

        $req = $dbh->prepare("SELECT motDePasse_C from pact._compte WHERE code_c = '$idCompte'");
        $req->execute();
        $resultMdp = $req->fetchColumn();

        return password_verify($mdp, $resultMdp);
    }

    function getIdFromMail($mail){
        global $dbh;

        $req = $dbh->prepare("SELECT code_c from pact._compte WHERE email_c = '$mail'");
        $req->execute();
        $id = $req->fetchColumn();

        return $id;
    }

    function estPrive($id){
        global $dbh;

        $req = $dbh->prepare("SELECT COUNT(*) FROM pact._proprive where code_cppr = '$id'");
        $req->execute();
        $count = $req->fetchColumn();

        return $count == 1;
    }

    function mailDejaDansBDD($mail){
        global $dbh;

        $req = $dbh->prepare("SELECT COUNT(*) FROM pact._compte WHERE email_c = '$mail'");
        $req->execute();
        $count = $req->fetchColumn();

        return $count>=1;
    }

    function telDejaDansBDD($tel, $indicatif, $idCompte=null){
        global $dbh;
        if ($indicatif=='+33' && substr($tel,0,1)=='0'){
            $tel=substr($tel,1);
        }
        $tel = $indicatif.$tel;
        
        $req = $dbh->prepare("SELECT tel_c FROM pact._compte WHERE tel_c = '$tel'");
        $req->execute();
        $result = $req->fetchColumn();

        if ($idCompte!=null){
            $req = $dbh->prepare("SELECT tel_c FROM pact._compte WHERE code_c = '$idCompte'");
            $req->execute();
            $resultId = $req->fetchColumn();
            if ($resultId==$tel){
                return false; // Si jamais le numéro de téléphone n'a pas changé
            }
        }
        return $tel==$result;
    }

    function sirenDejaDansBDD($siren){
        global $dbh;
        $req = $dbh->prepare("SELECT COUNT(*) FROM pact._proprive WHERE siren = '$siren'");
        $req->execute();
        $count = $req->fetchColumn();
        return $count>=1;
    }

    function insererMembreDansBDD($mdp, $nom, $prenom, $numtel, $indicatif, $mail, $pseudo, $ville, $codepostal, $numrue, $nomrue, $complementAdr){
        if ($numtel!=''){
            if ($indicatif=='+33' && substr($numtel,0,1)=='0'){
                $numtel=substr($numtel,1);
            }
            $numtel=$indicatif.$numtel;
        } else{
            $numtel=NULL;
        }

        $codepostal = (int)$codepostal;
        
        if ($numrue==''){
            $numrue=NULL;
        } else{
            $numrue = (int)$numrue;
        }

        $mdpHash = password_hash($mdp, PASSWORD_DEFAULT);

        global $dbh;
        $req = $dbh->prepare("SET SCHEMA 'pact'");
        $req->execute();

        $req = $dbh->prepare("INSERT INTO pact.comptemembre (motDePasse_C, nom_C, prenom_C, tel_C, email_C, pseudo, ville, codePostal, numRue, nomRue, complementAdr) VALUES (:mdpHash, :nom, :prenom, :numtel, :mail, :pseudo, :ville, :codepostal, :numrue, :nomrue, :complementAdr)");
        $req->bindParam(':mdpHash', $mdpHash);
        $req->bindParam(':nom', $nom);
        $req->bindParam(':prenom', $prenom);
        $req->bindParam(':numtel', $numtel);
        $req->bindParam(':mail', $mail);
        $req->bindParam(':pseudo', $pseudo);
        $req->bindParam(':ville', $ville);
        $req->bindParam(':codepostal', $codepostal);
        $req->bindParam(':numrue', $numrue);
        $req->bindParam(':nomrue', $nomrue);
        $req->bindParam(':complementAdr', $complementAdr);
        $req->execute();
    }

    function insererProDansBDDPublic($mdp, $nom, $prenom, $numtel, $mail, $denomination, $ville, $codepostal, $numrue, $nomrue, $complementAdr){
        if ($numtel!=''){
            if (substr($numtel,0,1)=='0'){
                $numtel=substr($numtel,1);
            }
            $numtel='+33'.$numtel;
        } else{
            $numtel=NULL;
        }

        $codepostal = (int)$codepostal;
        
        if ($numrue==''){
            $numrue=NULL;
        } else{
            $numrue = (int)$numrue;
        }

        $mdpHash = password_hash($mdp, PASSWORD_DEFAULT);

        global $dbh;
        $req = $dbh->prepare("SET SCHEMA 'pact'");
        $req->execute();

        $req = $dbh->prepare("INSERT INTO pact.propublic (motDePasse_C, nom_C, prenom_C, tel_C, email_C, denomination, ville, codePostal, numRue, nomRue, complementAdr) VALUES (:mdpHash, :nom, :prenom, :numtel, :mail, :denomination, :ville, :codepostal, :numrue, :nomrue, :complementAdr)");
        $req->bindParam(':mdpHash', $mdpHash);
        $req->bindParam(':nom', $nom);
        $req->bindParam(':prenom', $prenom);
        $req->bindParam(':numtel', $numtel);
        $req->bindParam(':mail', $mail);
        $req->bindParam(':denomination', $denomination);
        $req->bindParam(':ville', $ville);
        $req->bindParam(':codepostal', $codepostal);
        $req->bindParam(':numrue', $numrue);
        $req->bindParam(':nomrue', $nomrue);
        $req->bindParam(':complementAdr', $complementAdr);
        $req->execute();
    }

    function insererProDansBDDPrive($mdp, $nom, $prenom, $numtel, $mail, $denomination, $siren, $ville, $codepostal, $numrue, $nomrue, $complementAdr, $iban=null, $bic=null, $mandatsepa='false'){
        if ($numtel!=''){
            if (substr($numtel,0,1)=='0'){
                $numtel=substr($numtel,1);
            }
            $numtel='+33'.$numtel;
        } else{
            $numtel=NULL;
        }

        $codepostal = (int)$codepostal;

        if ($numrue==''){
            $numrue=NULL;
        } else{
            $numrue = (int)$numrue;
        }

        $mdpHash = password_hash($mdp, PASSWORD_DEFAULT);

        global $dbh;
        $req = $dbh->prepare("SET SCHEMA 'pact'");
        $req->execute();

        $req = $dbh->prepare("INSERT INTO pact.proprive (motDePasse_C, nom_C, prenom_C, tel_C, email_C, denomination, SIREN, IBAN, BIC, mandatSEPA, ville, codePostal, numRue, nomRue, complementAdr) VALUES (:mdpHash, :nom, :prenom, :numtel, :mail, :denomination, :siren, :iban, :bic, :mandatsepa, :ville, :codepostal, :numrue, :nomrue, :complementAdr)");
        $req->bindParam(':mdpHash', $mdpHash);
        $req->bindParam(':nom', $nom);
        $req->bindParam(':prenom', $prenom);
        $req->bindParam(':numtel', $numtel);
        $req->bindParam(':mail', $mail);
        $req->bindParam(':denomination', $denomination);
        $req->bindParam(':siren', $siren);
        $req->bindParam(':iban', $iban);
        $req->bindParam(':bic', $bic);
        $req->bindParam(':mandatsepa', $mandatsepa);
        $req->bindParam(':ville', $ville);
        $req->bindParam(':codepostal', $codepostal);
        $req->bindParam(':numrue', $numrue);
        $req->bindParam(':nomrue', $nomrue);
        $req->bindParam(':complementAdr', $complementAdr);
        $req->execute();
    }

    function getInfosCompte($id){
        global $dbh;
        $req = $dbh->prepare("SELECT * FROM pact._compte WHERE code_c = '$id'");
        $req->execute();
        $result = $req->fetch();
        return $result;
    }

    function getAdresseCompte($idAdr){
        global $dbh;
        $req = $dbh->prepare("SELECT * FROM pact._adresse WHERE identifiant_adr = '$idAdr'");
        $req->execute();
        $result = $req->fetch();
        return $result;
    }

    function getPseudoCompte($id){
        global $dbh;
        $req = $dbh->prepare("SELECT * FROM pact._comptemembre WHERE identifiant_m = '$id'");
        $req->execute();
        $result = $req->fetch();
        return $result['pseudo'];
    }

    function getDenominationSociale($id){
        global $dbh;
        $req = $dbh->prepare("SELECT denomination FROM pact._comptepro WHERE code_cp = '$id'");
        $req->execute();
        $result = $req->fetchColumn();
        return $result;
    }

    function getSiren($id){
        global $dbh;
        $req = $dbh->prepare("SELECT siren FROM pact._proprive WHERE code_cppr = '$id'");
        $req->execute();
        $result = $req->fetchColumn();
        return $result;
    }

    function getMail($id){
        global $dbh;

        $req = $dbh->prepare("SELECT * FROM pact._compte WHERE code_c = '$id'");
        $req->execute();
        $result = $req->fetch();
        return $result['email_c'];
    }

    function setEnLigneCompte($id, $estMembre, $estPrive){
        global $dbh;
        $mailCompte=getMail($id)."_";

        $req = $dbh->prepare("SET SCHEMA 'pact'");
        $req->execute();

        if ($estMembre){
            $req = $dbh->prepare("UPDATE pact.comptemembre SET email_C = '$mailCompte' where identifiant_m='$id'");
        } else{
            if ($estPrive){
                $req = $dbh->prepare("UPDATE pact.proprive SET email_C = '$mailCompte' where code_cppr='$id'");
            } else{
                $req = $dbh->prepare("UPDATE pact.propublic SET email_C = '$mailCompte' where code_cppu='$id'");
            }
        }
        $req->execute();
    }

    function setHorsLigneCompte($id, $estMembre, $estPrive){
        global $dbh;
        $mailCompte=rtrim(getMail($id),"_");

        $req = $dbh->prepare("SET SCHEMA 'pact'");
        $req->execute();

        if ($estMembre){
            $req = $dbh->prepare("UPDATE pact.comptemembre SET email_C = '$mailCompte' where identifiant_m='$id'");
        } else{
            if ($estPrive){
                $req = $dbh->prepare("UPDATE pact.proprive SET email_C = '$mailCompte' where code_cppr='$id'");
            } else{
                $req = $dbh->prepare("UPDATE pact.propublic SET email_C = '$mailCompte' where code_cppu='$id'");
            }
        }
        $req->execute();
    }

    function estEnLigne($mail){
        global $dbh;

        $mailUnderscore=$mail."_";

        $req = $dbh->prepare("SELECT COUNT(*) FROM pact._compte WHERE email_c = '$mailUnderscore'");
        $req->execute();
        $result = $req->fetchColumn();

        if ($result==1){
            return true;
        } else{
            return false;
        }
    }

    function updateInfosCompte($idCompte, $nom, $prenom, $numtel, $indicatif, $mail, $ville, $codepostal, $numrue, $nomrue, $complementAdr, $denomination=null, $prive=false){
        if ($numtel!=''){
            if ($indicatif=='+33' && substr($numtel,0,1)=='0'){
                $numtel=substr($numtel,1);
            }
            $numtel=$indicatif.$numtel;
        } else{
            $numtel=NULL;
        }

        $codepostal = (int)$codepostal;
        
        if ($numrue==''){
            $numrue=NULL;
        } else{
            $numrue = (int)$numrue;
        }

        $mail = $mail . "_"; // On n'oublie pas que l'utilisateur est toujours connecté

        global $dbh;
        $req = $dbh->prepare("SET SCHEMA 'pact'");
        $req->execute();

        if ($denomination!=null && !$prive){ // Pro Public
            $req = $dbh->prepare("UPDATE pact.propublic SET nom_c=:nom, prenom_c=:prenom, tel_c=:numtel, email_c=:mail, denomination=:denomination, ville=:ville, codepostal=:codepostal, numrue=:numrue, nomrue=:nomrue, complementadr=:complementAdr WHERE code_cppu=:id");
            $req->bindParam(':denomination', $denomination);
        } else if ($prive){ // Pro Privé
            $req = $dbh->prepare("UPDATE pact.proprive SET nom_c=:nom, prenom_c=:prenom, tel_c=:numtel, email_c=:mail, denomination=:denomination, ville=:ville, codepostal=:codepostal, numrue=:numrue, nomrue=:nomrue, complementadr=:complementAdr WHERE code_cppr=:id");
            $req->bindParam(':denomination', $denomination);
        } else{ // Membre
            $req = $dbh->prepare("UPDATE pact.comptemembre SET nom_c=:nom, prenom_c=:prenom, tel_c=:numtel, email_c=:mail, ville=:ville, codepostal=:codepostal, numrue=:numrue, nomrue=:nomrue, complementadr=:complementAdr WHERE identifiant_m=:id");
        }

        $req->bindParam(':id', $idCompte);
        $req->bindParam(':nom', $nom);
        $req->bindParam(':prenom', $prenom);
        $req->bindParam(':numtel', $numtel);
        $req->bindParam(':mail', $mail);
        $req->bindParam(':ville', $ville);
        $req->bindParam(':codepostal', $codepostal);
        $req->bindParam(':numrue', $numrue);
        $req->bindParam(':nomrue', $nomrue);
        $req->bindParam(':complementAdr', $complementAdr);
        $req->execute();
    }

    function updatePseudoCompte($idCompte, $pseudo){
        global $dbh;
        $req = $dbh->prepare("SET SCHEMA 'pact'");
        $req->execute();

        $req = $dbh->prepare("UPDATE pact.comptemembre SET pseudo=:pseudo WHERE identifiant_m=:id");

        $req->bindParam(':id', $idCompte);
        $req->bindParam(':pseudo', $pseudo);
        $req->execute();
    }

    function updateMdpCompte($idCompte, $nouveauMDP, $estMembre, $estPrive){
        $mdpHash = password_hash($nouveauMDP, PASSWORD_DEFAULT);

        global $dbh;
        $req = $dbh->prepare("SET SCHEMA 'pact'");
        $req->execute();

        if ($estMembre){ // Membre
            $req = $dbh->prepare("UPDATE pact.comptemembre SET motdepasse_c=:mdp WHERE identifiant_m=:id");
        } else if ($estPrive){ // Pro Privé
            $req = $dbh->prepare("UPDATE pact.proprive SET motdepasse_c=:mdp WHERE code_cppr=:id");
        } else{ // Pro Public
            $req = $dbh->prepare("UPDATE pact.propublic SET motdepasse_c=:mdp WHERE code_cppu=:id");
        }
        $req->bindParam(':id', $idCompte);
        $req->bindParam(':mdp', $mdpHash);
        $req->execute();
    }

    function getIdDerniereFactureOffre($idOffre){
        global $dbh;

        $req = $dbh->prepare("SELECT identifiant_fact from pact._facturation WHERE identifiant_o = '$idOffre' ORDER BY dateFacture DESC LIMIT 1");
        $req->execute();
        $idFacture = $req->fetchColumn();

        return $idFacture;
    }

    function getInfosFacturation($idFacture){
        global $dbh;

        $req = $dbh->prepare("SELECT * from pact._facturation WHERE identifiant_fact = '$idFacture'");
        $req->execute();
        $infosFact = $req->fetch();

        return $infosFact;
    }

    function getInfosOffre($idOffre){
        global $dbh;

        $req = $dbh->prepare("SELECT * from pact._offre WHERE identifiant_o = '$idOffre'");
        $req->execute();
        $infosOffres = $req->fetch();

        return $infosOffres;
    }

    function getInfosType($nomType){
        global $dbh;

        $req = $dbh->prepare("SELECT * from pact._type WHERE typeoffre='$nomType'");
        $req->execute();
        $infosType = $req->fetch();

        return $infosType;
    }

    function getInfosOption($idOption){
        global $dbh;

        $req = $dbh->prepare("SELECT * from pact._option where identifiant_opt=$idOption");
        $req->execute();
        $infosOption = $req->fetch();

        return $infosOption;
    }

    function getDureeOptionOffre($idOffre, $idOption, $anneeLancement, $moisLancement){
        global $dbh;

        if ($moisLancement<10){
            $moisLancement = '0'.$moisLancement;
        }

        $req = $dbh->prepare("SELECT duree_opt from pact._infooption where identifiant_o='$idOffre' AND identifiant_opt=$idOption AND TO_CHAR(semainelancement_opt, 'YYYY-MM') LIKE '$anneeLancement-$moisLancement%'");
        $req->execute();
        $dureeOpt = $req->fetchColumn();

        if ($dureeOpt==NULL){
            return 0;
        } else{
            return $dureeOpt;
        }
    }

    function getAvisOffre($idOffre){
        global $dbh;

        $req = $dbh->prepare("SELECT * from pact._avis where identifiant_o='$idOffre'");
        $req->execute();
        $infosAvis = $req->fetchAll();

        return $infosAvis;
    }

    function insererAvis($idCompte, $idOffre, $titreAvis, $commentaireAvis){
        global $dbh;
        $req = $dbh->prepare("SET SCHEMA 'pact'");
        $req->execute();

        $req = $dbh->prepare("INSERT INTO pact.avis (auteur, commentaire, datevisite, typevisite, titre_a, identifiant_o, auneImage_a) VALUES (:auteur, :commentaire, :datevisite, :typevisite, :titre_a, :identifiant_o, :auneImage_a)");

        $typeVisite="Solo";
        $aUneImage='false';
        $dateVisite=date("Y-m-d");

        $req->bindParam(':auteur', $idCompte);
        $req->bindParam(':commentaire', $commentaireAvis);
        $req->bindParam(':datevisite', $dateVisite); // A modifier
        $req->bindParam(':typevisite', $typeVisite); // A modifier
        $req->bindParam(':titre_a', $titreAvis);
        $req->bindParam(':identifiant_o', $idOffre);
        $req->bindParam(':auneImage_a', $aUneImage); // A modifier

        $req->execute();
    }

    function getInfosAvis($idCompte){
        $htmlOfDiv = "";

        foreach (getAvisOffre($_SESSION['idOffre']) as $avis){
            $pseudoAvis = getPseudoCompte($avis['auteur']);
            $titreAvis = $avis['titre_a'];
            $commentaireAvis = $avis['commentaire'];

            $buttonSupprimer="";
            if ($avis['auteur']==$idCompte){
                $buttonSupprimer='<button id="bnSupprimerAvis">Supprimer</button>';
            }
            $htmlOfDiv .= "<section class='petit-bloc'><div class='divAvis'><h3>$pseudoAvis</h3><h4>$titreAvis</h4><p>$commentaireAvis</p></div>". $buttonSupprimer ."</section>";
        }
        
        return $htmlOfDiv;
    }

    function aDejaPublieAvis($idCompte, $idOffre){
        global $dbh;

        $req = $dbh->prepare("SELECT COUNT(*) from pact._avis where identifiant_o='$idOffre' AND auteur='$idCompte'");
        $req->execute();
        $rep = $req->fetchColumn();

        if ($rep>0){
            return true;
        } else{
            return false;
        }
    }

    function getIdAvis($idCompte, $idOffre){
        global $dbh;

        $req = $dbh->prepare("SELECT identifiant_a from pact._avis where identifiant_o='$idOffre' AND auteur='$idCompte'");
        $req->execute();
        $id = $req->fetchColumn();

        return $id;
    }

    function supprimerAvis($idCompte, $idOffre){
        global $dbh;

        $idAvis = getIdAvis($idCompte, $idOffre);

        $req = $dbh->prepare("DELETE from pact._estliee where identifiant_a='$idAvis'"); // Supprimer le lien de la photo de profil
        $req->execute();

        $req = $dbh->prepare("DELETE from pact.avis where identifiant_o='$idOffre' AND auteur='$idCompte'");
        $req->execute();
    }

    function getListeOffresCategorie($categorie){
        global $dbh;

        if ($categorie=="Parc"){
            $categorie="Parc d'attractions";
        }

        $req = $dbh->prepare("SELECT identifiant_o from pact._offre where categorie=:categorie");
        $req->bindParam(':categorie', $categorie);
        $req->execute();
        $listeOffres = $req->fetchAll();

        return $listeOffres;
    }
?>
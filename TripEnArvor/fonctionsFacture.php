<?php
    require('fpdf/fpdf.php');
    require_once('fonctionsBDD.php');
    require_once('db_connection.php');

    class PDF extends FPDF {
        private $idCompte;

        public function setIdCompte($idCompte){
            $this->idCompte=$idCompte;
        }

        // Page header
        function Header() {
            
            // Add logo to page
            $this->Image('./images/logo.png',(($this->GetPageWidth())/2)-13,5,26);

            // Header
            $this->SetFont('Arial','B',25);
            $this->Cell(0,11,'Debiteur',0,0,'L');
            $this->Cell(0,11,'Client',0,0,'R');
            $this->Ln();

            $this->SetFont('Arial','',15);
            $this->Cell(75,8,'TripEnArvor',0,0,'L');
            $this->Cell($this->GetPageWidth()-170); // Zone Blanche
            $str = iconv('UTF-8', 'windows-1252', getDenominationSociale($this->idCompte)); // Conversion d'encodage pour garder les accents
            $this->MultiCell(75,8,$str,0,'R');
            $this->Ln(0.1);

            $tabAdresse = getAdresseCompte(getInfosCompte($this->idCompte)['identifiant_adr']);

            $this->SetFont('Arial','',13);
            $this->SetTextColor(150); // Modifie le niveau de gris

            $this->Cell(75,8,'0 Rue Edouard Branly',0,0,'L');
            $this->Cell($this->GetPageWidth()-170);
            $str = iconv('UTF-8', 'windows-1252', $tabAdresse['numrue'].' '.$tabAdresse['nomrue']."\n".$tabAdresse['complementadr']);
            $this->MultiCell(75,8,$str,0,'R');
            $this->Ln(0.1);

            $this->Cell(75,8,'22300 Lannion',0,0,'L');
            $this->Cell($this->GetPageWidth()-170);
            $str = iconv('UTF-8', 'windows-1252', $tabAdresse['codepostal'].' '.$tabAdresse['ville']);
            $this->MultiCell(75,8,$str,0,'R');
            $this->Ln(0.1);

            $this->Cell(75,8,'France',0,0,'L');
            $this->Cell($this->GetPageWidth()-170);
            $this->MultiCell(75,8,'France',0,'R');
            $this->Ln(15);
        }
    
        // Page footer
        function Footer() { // TODO : Rajouter numéro de TVA intracommunautaire (clé se calcule à partir de SIREN)
            
            $this->SetFont('Arial','I',10);

            $this->SetY(-22);

            $siren = getSiren($this->idCompte);
            $cle = (((((int)$siren)%97)*3)+12)%97;

            $str = iconv('UTF-8', 'windows-1252', 'Numéro de TVA Intracommunautaire : FR '.$cle.' '.$siren);
            $this->Cell(0,10,$str,0,0,'C');

            $this->SetFont('Arial','I',8);

            // Position at 1.5 cm from bottom
            $this->SetY(-15);
            
            // Page number
            $this->Cell(0,10,'Page ' . 
                $this->PageNo() . '/{nb}',0,0,'C');
        }
    }

    function genererFacture($idFacture){
        // Instantiate and use the FPDF class 
        $pdf = new PDF();
        $tabInfosFacture = getInfosFacturation($idFacture);
        $tabInfosOffre = getInfosOffre($tabInfosFacture['identifiant_o']);
        $tabInfosType = getInfosType($tabInfosOffre['typeoffre']);
        $tabInfosOptionEnRelief = getInfosOption(1);
        $tabInfosOptionALaUne = getInfosOption(2);

        $mois = (int)substr($tabInfosFacture['datefacture'], 5, -3);
        $annee = (int)substr($tabInfosFacture['datefacture'], 0, 4);
        if ($mois-1<=0){
            $mois=12;
            $annee-=1;
        } else{
            $mois-=1;
        }
        $dureeOptEnRelief = getDureeOptionOffre($tabInfosFacture['identifiant_o'], 1, $annee, $mois);
        $dureeOptALaUne = getDureeOptionOffre($tabInfosFacture['identifiant_o'], 2, $annee, $mois);

        $pdf->setIdCompte($tabInfosFacture['code_cp']);

        $montantTypeHT = number_format(((float)$tabInfosType['prix_type'])*((int)$tabInfosFacture['nbjourenligne']), 2, '.', '');
        $montantOptEnReliefHT = number_format((((float)$tabInfosOptionEnRelief['prix_opt'])*((int)$dureeOptEnRelief)), 2, '.', '');
        $montantOptALaUneHT = number_format((((float)$tabInfosOptionALaUne['prix_opt'])*((int)$dureeOptALaUne)), 2, '.', '');
        $montantTotHT = number_format(((float)$tabInfosFacture['montant']), 2, '.', '');
        $montantTVA = number_format((round(((float)$tabInfosFacture['montant'])*1.2, 2) - ((float)$tabInfosFacture['montant'])), 2, '.', '');
        $montantTotTTC = number_format(round(((float)$tabInfosFacture['montant'])*1.2, 2), 2, '.', '');

        $pdf->setTitle('Facture du '.substr($tabInfosFacture['datefacture'], 8).'/'.substr($tabInfosFacture['datefacture'], 5, -3).'/'.substr($tabInfosFacture['datefacture'], 0, 4),true);

        // Define alias for number of pages
        $pdf->AliasNbPages();

        //Add a new page
        $pdf->AddPage();

        // Informations de la facture
        $pdf->SetFont('Arial','B',20);
        $pdf->SetFillColor(200);

        $str = iconv('UTF-8', 'windows-1252', 'Facture du '.substr($tabInfosFacture['datefacture'], 8).'/'.substr($tabInfosFacture['datefacture'], 5, -3).'/'.substr($tabInfosFacture['datefacture'], 0, 4)); // Conversion d'encodage pour garder les accents
        $pdf->Cell(120, 11, $str, 0, 0, 'L', true);
        $pdf->Ln();

        $pdf->SetFont('Arial','B',15);
        $pdf->Cell(50, 8, 'Mois de prestation de services', 0, 0, 'L');
        $pdf->SetFont('Arial','',15);
        $pdf->Cell(70, 8, $mois.'/'.$annee, 0, 0, 'R');
        $pdf->Ln();

        $pdf->SetFont('Arial','B',15);
        $str = iconv('UTF-8', 'windows-1252', "Date d'échéance");
        $pdf->Cell(50, 8, $str, 0, 0, 'L');
        $pdf->SetFont('Arial','',15);
        $mois = substr($tabInfosFacture['datefacture'], 5, -3);
        if ($mois=='12'){
            $mois='01';
        } else{
            if (substr($mois, 0, 1)=='0' && substr($mois, -1)=='9'){
                $mois='10';
            } else{
                $mois=substr($mois, 0, 1).((int)substr($mois, -1)+1);
            }
        }
        if ($mois=='02'){
            $jour='28';
        } else if ($mois=='04' || $mois=='06' || $mois=='09' || $mois=='11'){
            $jour='30';
        } else{
            $jour='31';
        }
        $pdf->Cell(70, 8, $jour.'/'.$mois.'/'.substr($tabInfosFacture['datefacture'], 0, 4), 0, 0, 'R'); // Fin du mois d'après
        $pdf->Ln();

        $pdf->SetFont('Arial','B',15);
        $str = iconv('UTF-8', 'windows-1252', 'Total à payer');
        $pdf->Cell(50, 8, $str, 0, 0, 'L');
        $pdf->SetFont('Arial','',15);
        $str = iconv('UTF-8', 'windows-1252', $montantTotTTC.'€');
        $pdf->Cell(70, 8, $str, 0, 0, 'R');
        $pdf->Ln(20);

        // Tableau d'informations de la facture
        $pdf->SetFont('Arial','B',20);
        $str = iconv('UTF-8', 'windows-1252', 'Offre N°'.substr($tabInfosFacture['identifiant_o'],6)); // Numéro de l'offre dans la BDD
        $pdf->Cell(0, 11, $str, 1, 0, 'C', true);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',16);
        $pdf->Cell(0, 8, "Titre de l'offre", 1, 0, 'C', true);
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $str = iconv('UTF-8', 'windows-1252', $tabInfosOffre['titre']);
        $pdf->MultiCell(0, 8, $str, 1, 'L');

        $pdf->SetFont('Arial','B',13.5);
        $pdf->Cell(40, 8, "Type d'offre", 1, 0, 'C', true);
        $pdf->Cell(64, 8, "Montant journalier HT", 1, 0, 'C', true);
        $pdf->Cell(64, 8, "Jours de mise en ligne", 1, 0, 'C', true);
        $pdf->SetFillColor(0);
        $pdf->SetTextColor(255);
        $pdf->Cell(0, 8, "Total HT", 1, 0, 'C', true);
        $pdf->Ln();

        $pdf->SetFillColor(200);
        $pdf->SetTextColor(0);
        $pdf->SetFont('Arial','',12);
        $pdf->Cell(40, 8, $tabInfosOffre['typeoffre'], 1, 0, 'C');
        $str = iconv('UTF-8', 'windows-1252', number_format(((float)$tabInfosType['prix_type']), 2, '.', '').'€');
        $pdf->Cell(64, 8, $str, 1, 0, 'C');
        $pdf->Cell(64, 8, $tabInfosFacture['nbjourenligne']." jour(s)", 1, 0, 'C');
        $str = iconv('UTF-8', 'windows-1252', $montantTypeHT.'€');
        $pdf->Cell(0, 8, $str, 1, 0, 'C');
        $pdf->Ln();

        if ($dureeOptEnRelief>0 || $dureeOptALaUne>0){
            $pdf->SetFont('Arial','B',13.5);
            $pdf->Cell(0, 8, "Options", 1, 0, 'C', true);
            $pdf->Ln();

            $pdf->SetFont('Arial','B',13.5);
            $pdf->Cell(95, 8, "En relief", 1, 0, 'C', true);
            $pdf->Cell(95, 8, "A la une", 1, 0, 'C', true);
            $pdf->Ln();

            $pdf->SetFont('Arial','B',11);
            $pdf->Cell(52, 8, 'Montant Hebdomadaire HT', 1, 0, 'C', true);
            $str = iconv('UTF-8', 'windows-1252', 'Durée active');
            $pdf->Cell(26, 8, $str, 1, 0, 'C', true);
            $pdf->SetFillColor(0);
            $pdf->SetTextColor(255);
            $pdf->Cell(17, 8, 'Total HT', 1, 0, 'C', true);
            $pdf->SetFillColor(200);
            $pdf->SetTextColor(0);
            $pdf->Cell(52, 8, 'Montant Hebdomadaire HT', 1, 0, 'C', true);
            $str = iconv('UTF-8', 'windows-1252', 'Durée active');
            $pdf->Cell(26, 8, $str, 1, 0, 'C', true);
            $pdf->SetFillColor(0);
            $pdf->SetTextColor(255);
            $pdf->Cell(17, 8, "Total HT", 1, 0, 'C', true);
            $pdf->Ln();

            $pdf->SetFillColor(200);
            $pdf->SetTextColor(0);
            $pdf->SetFont('Arial','',12);
            $str = iconv('UTF-8', 'windows-1252', number_format(((float)$tabInfosOptionEnRelief['prix_opt']), 2, '.', '').'€');
            $pdf->Cell(52, 8, $str, 1, 0, 'C');
            $pdf->Cell(26, 8, $dureeOptEnRelief." semaine(s)", 1, 0, 'C');
            $str = iconv('UTF-8', 'windows-1252', $montantOptEnReliefHT.'€');
            $pdf->Cell(17, 8, $str, 1, 0, 'C');
            $str = iconv('UTF-8', 'windows-1252', number_format(((float)$tabInfosOptionALaUne['prix_opt']), 2, '.', '').'€');
            $pdf->Cell(52, 8, $str, 1, 0, 'C');
            $pdf->Cell(26, 8, $dureeOptALaUne." semaine(s)", 1, 0, 'C');
            $str = iconv('UTF-8', 'windows-1252', $montantOptALaUneHT.'€');
            $pdf->Cell(17, 8, $str, 1, 0, 'C');
        }

        $pdf->Ln(20);

        // Détails Montants
            
        $pdf->SetFont('Arial','B',17);
        $pdf->Cell(140, 10, '', 0, 0, ''); // Cell vide
        $pdf->SetFillColor(0);
        $pdf->SetTextColor(255);
        $pdf->Cell(50, 10, 'Montants Totaux', 1, 0, 'C', true);
        $pdf->Ln();

        $pdf->SetFillColor(200);
        $pdf->SetTextColor(0);

        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(140, 10, '', 0, 0, '');
        $pdf->Cell(30, 8, 'Total HT', 1, 0, 'C');
        $pdf->SetFont('Arial','',12);
        $str = iconv('UTF-8', 'windows-1252', $montantTotHT.'€');
        $pdf->Cell(20, 8, $str, 1, 0, 'C');
        $pdf->Ln();

        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(140, 10, '', 0, 0, '');
        $pdf->Cell(30, 8, 'TVA', 1, 0, 'C');
        $pdf->SetFont('Arial','',12);
        $pdf->Cell(20, 8, '20%', 1, 0, 'C');
        $pdf->Ln();

        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(140, 10, '', 0, 0, '');
        $pdf->Cell(30, 8, 'Montant TVA', 1, 0, 'C');
        $pdf->SetFont('Arial','',12);
        $str = iconv('UTF-8', 'windows-1252', $montantTVA.'€');
        $pdf->Cell(20, 8, $str, 1, 0, 'C');
        $pdf->Ln();

        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(140, 10, '', 0, 0, '');
        $pdf->Cell(30, 8, 'Total TTC', 1, 0, 'C');
        $pdf->SetFont('Arial','',12);
        $str = iconv('UTF-8', 'windows-1252', $montantTotTTC.'€');
        $pdf->Cell(20, 8, $str, 1, 0, 'C');
        $pdf->Ln();

        // TODO : Modifier le nom pour mettre date et nom entreprise
        $pdf->Output('I', 'facture.pdf'); // 'D' force le téléchargement du pdf - 'I' Ouvre le pdf dans le navigateur
    }

    $idFactOfOffre = getIdDerniereFactureOffre($_GET['idOffre']);
    if ($idFactOfOffre!=NULL){
        genererFacture($idFactOfOffre); // Appel de la fonction lors de l'appel de la page
    } else{
        echo "<script> window.close() </script>";
    }
?>
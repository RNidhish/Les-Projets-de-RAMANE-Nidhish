<?php
    require('fpdf/fpdf.php');
    require_once('db_connection.php');

    class PDF extends FPDF {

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
            $str = iconv('UTF-8', 'windows-1252', 'La Ville Blanche'); // Conversion d'encodage pour garder les accents
            $this->MultiCell(75,8,$str,0,'R');
            $this->Ln(0.1);

            $this->SetFont('Arial','',13);
            $this->SetTextColor(150); // Modifie le niveau de gris
            $this->Cell(75,8,'Rue Edouard Branly',0,0,'L');
            $this->Cell($this->GetPageWidth()-170);
            $str = iconv('UTF-8', 'windows-1252', 'Rue Edouard Branly');
            $this->MultiCell(75,8,$str,0,'R');
            $this->Ln(0.1);

            $this->Cell(75,8,'22300 Lannion',0,0,'L');
            $this->Cell($this->GetPageWidth()-170);
            $str = iconv('UTF-8', 'windows-1252', '22300 Lannion');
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

            $str = iconv('UTF-8', 'windows-1252', 'Numéro de TVA Intracommunautaire : FR 89 123456789');
            $this->Cell(0,10,$str,0,0,'C');

            $this->SetFont('Arial','I',8);

            // Position at 1.5 cm from bottom
            $this->SetY(-15);
            
            // Page number
            $this->Cell(0,10,'Page ' . 
                $this->PageNo() . '/{nb}',0,0,'C');
        }
    }

    

    function getIdDerniereFactureOffre($idOffre){
        global $dbh;

        $req = $dbh->prepare("SELECT numFacture from pact._facturation WHERE identifiant_O = '$idOffre' ORDER BY dateFacture DESC LIMIT 1");
        $req->execute();
        $idFacture = $req->fetchColumn();

        return $idFacture;
    }

    function genererFacture($idFacture){
        // Instantiate and use the FPDF class 
        $pdf = new PDF();

        // Define alias for number of pages
        $pdf->AliasNbPages();

        //Add a new page
        $pdf->AddPage();

        // Informations de la facture
        $pdf->SetFont('Arial','B',20);
        $pdf->SetFillColor(200);
        $str = iconv('UTF-8', 'windows-1252', 'Facture N°28 du 12/11/2024'); // Conversion d'encodage pour garder les accents
        $pdf->Cell(120, 11, $str, 0, 0, 'L', true);
        $pdf->Ln();

        $pdf->SetFont('Arial','B',15);
        $pdf->Cell(50, 8, 'Date de prestation de services', 0, 0, 'L');
        $pdf->SetFont('Arial','',15);
        $pdf->Cell(70, 8, '10/2024', 0, 0, 'R');
        $pdf->Ln();

        $pdf->SetFont('Arial','B',15);
        $str = iconv('UTF-8', 'windows-1252', "Date d'échéance");
        $pdf->Cell(50, 8, $str, 0, 0, 'L');
        $pdf->SetFont('Arial','',15);
        $pdf->Cell(70, 8, '31/12/2024', 0, 0, 'R'); // Fin du mois d'après
        $pdf->Ln();

        $pdf->SetFont('Arial','B',15);
        $str = iconv('UTF-8', 'windows-1252', 'Total à payer');
        $pdf->Cell(50, 8, $str, 0, 0, 'L');
        $pdf->SetFont('Arial','',15);
        $str = iconv('UTF-8', 'windows-1252', '380,42€');
        $pdf->Cell(70, 8, $str, 0, 0, 'R');
        $pdf->Ln(20);

        // Tableau d'informations de la facture
        $pdf->SetFont('Arial','B',20);
        $str = iconv('UTF-8', 'windows-1252', 'Offre N°28');
        $pdf->Cell(0, 11, $str, 1, 0, 'C', true);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',16);
        $pdf->Cell(0, 8, "Nom de L'offre", 1, 0, 'C', true);
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0, 8, "La Ville Blanche", 1, 'L');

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
        $pdf->Cell(40, 8, "Premium", 1, 0, 'C');
        $str = iconv('UTF-8', 'windows-1252', '3,34€');
        $pdf->Cell(64, 8, $str, 1, 0, 'C');
        $pdf->Cell(64, 8, "25 jour(s)", 1, 0, 'C');
        $str = iconv('UTF-8', 'windows-1252', '83,50€');
        $pdf->Cell(0, 8, $str, 1, 0, 'C');
        $pdf->Ln();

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
        $str = iconv('UTF-8', 'windows-1252', '8,34€');
        $pdf->Cell(52, 8, $str, 1, 0, 'C');
        $pdf->Cell(26, 8, "14 jour(s)", 1, 0, 'C');
        $str = iconv('UTF-8', 'windows-1252', '116,76€');
        $pdf->Cell(17, 8, $str, 1, 0, 'C');
        $str = iconv('UTF-8', 'windows-1252', '16,68€');
        $pdf->Cell(52, 8, $str, 1, 0, 'C');
        $pdf->Cell(26, 8, "7 jour(s)", 1, 0, 'C');
        $str = iconv('UTF-8', 'windows-1252', '116,76€');
        $pdf->Cell(17, 8, $str, 1, 0, 'C');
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
        $str = iconv('UTF-8', 'windows-1252', '317,02€');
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
        $str = iconv('UTF-8', 'windows-1252', '63,40€');
        $pdf->Cell(20, 8, $str, 1, 0, 'C');
        $pdf->Ln();

        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(140, 10, '', 0, 0, '');
        $pdf->Cell(30, 8, 'Total TTC', 1, 0, 'C');
        $pdf->SetFont('Arial','',12);
        $str = iconv('UTF-8', 'windows-1252', '380,42€');
        $pdf->Cell(20, 8, $str, 1, 0, 'C');
        $pdf->Ln();

        // TODO : Modifier le nom pour mettre date et nom entreprise
        $pdf->Output('I', 'facture.pdf'); // 'D' force le téléchargement du pdf
    }

    genererFacture('test');
?>
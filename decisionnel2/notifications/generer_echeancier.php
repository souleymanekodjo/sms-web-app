<?php
//   include ('../config/app.php');
  header('Content-Type: text/html; charset=UTF-8');
// if (isset($_POST['createPdf'])) {


// require('../html_table.php');


class myPDF2  extends PDF {

    function EnteteFe($con, $matricule) {

        $infosEleves= mysqli_query($con, "SELECT * FROM `eleves23` INNER JOIN parents on parents.matriculeEleve=eleves23.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE eleves23.anneeScolaire='2022-2023' AND eleves23.matricule='$matricule'");

        while ($row = mysqli_fetch_array($infosEleves)) {
            $eleve=$row['prenomEleve'].' '.$row['nomEleve'];
            $classe=$row['nom_classe'];
            $parent=$row['prenomParent'].' '.$row['nomParent'];
            $telephone=$row['telephone'];
            $email=$row['email'];
            // $prenomSurveillant=$row['prenomSurveillant'];
            // $nomSurveillant=$row['nomSurveillant'];
        }


        // $this->Ln();
        $this->SetXY(110, 15 );
        $this->SetFont('Arial','',10);
        $this->Cell(20,7,'Eleve ',1,0,'L');
        $this->Cell(70,7,' '.$eleve,1,0,'L');
        $this->Ln();
        $this->SetXY(110, 23);
        $this->Cell(20,7,'Classe ',1,0,'L');
        $this->Cell(70,7,' '.$classe,1,0,'L');
        $this->Ln();
        $this->SetXY(110, 31);
        $this->Cell(20,7,'Matricule ',1,0,'L');
        $this->Cell(70,7,' '.$matricule,1,0,'L');
        $this->Ln();
        $this->SetXY(110, 39);
        $this->Cell(20,7,'Parent ',1,0,'L');
        $this->Cell(70,7,' '.$parent,1,0,'L');
        $this->Ln();
        $this->SetXY(110, 47);
        $this->Cell(20,7,'Telephone ',1,0,'L');
        $this->SetFont('Arial','',11);
        $this->Cell(70,7,' '.$telephone,1,0,'L');
        $this->Ln();
        // $this->SetXY(110, 55);
        // $this->Cell(20,7,'Email ',1,0,'L');
        // $this->SetFont('Arial','',11);
        // $this->Cell(70,7,' '.$email,1,0,'L');
        // $this->Ln();

    }

    function headerMensuel() {

        $this->SetFont('Arial', 'B',11,true);
        // $this->SetFillColor(255, 255, 255);
        $this->SetFillColor(244, 244, 244 );
        $this->SetFont('Arial', 'B',11,true);
        // $this->Cell(19,10,'No Table',1,0,'C',true);
  
        // $this->Cell(25,10,'Matricule',1,0,'C',true);
        $this->Cell(30,10,'Mois',1,0,'C',true);
        $this->Cell(30,10,'Scolarite',1,0,'C',true);
        $this->Cell(30,10,'Cantine',1,0,'C',true);
        $this->Cell(30,10,'Transport',1,0,'C',true);
        $this->Cell(30,10,'Reliquat',1,0,'C',true);


        // $this->SetFillColor(247, 249, 249);
        $this->Cell(40,10,'Total (F CFA)',1,0,'C',true);
       
        // $this->Cell(40,10,'Presence',1,0,'C',true);

        $this->SetFillColor(255, 255, 255);

        $this->Ln();

    }
    // Header Trimestre

    function headerTrimestriel() {

        $this->SetFont('Arial', 'B',11,true);
        // $this->SetFillColor(255, 255, 255);
        $this->SetFillColor(244, 244, 244 );
        $this->SetFont('Arial', 'B',11,true);
        // $this->Cell(19,10,'No Table',1,0,'C',true);
  
        // $this->Cell(25,10,'Matricule',1,0,'C',true);
        $this->Cell(30,10,'Trimestre',1,0,'C',true);
        $this->Cell(40,10,'Mois du Paiement',1,0,'C',true);
        $this->Cell(25,10,'Scolarite',1,0,'C',true);
        $this->Cell(25,10,'Cantine',1,0,'C',true);
        $this->Cell(25,10,'Transport',1,0,'C',true);

        // $this->SetFillColor(247, 249, 249);
        $this->Cell(45,10,'Total (F CFA)',1,0,'C',true);
       
        // $this->Cell(40,10,'Presence',1,0,'C',true);

        $this->SetFillColor(255, 255, 255);

        $this->Ln();

    }

    function tableMensuel($con, $matricule) {

        $getPaiementsDus = mysqli_query($con, "SELECT * FROM `m_a_payer_scolarite_mensuel` WHERE matricule='$matricule'");
        $totalAnnee=0;
        while ($row = mysqli_fetch_array($getPaiementsDus)) {
            $mois=$row['mois'];
            $scolarite=$row['scolarite'];
            $cantine=$row['cantine'];
            $transport=$row['transport'];
            $reliquat=$row['reliquat'];
            $total=$row['total'];
            $totalAnnee=$totalAnnee+$total;
            // $prenomSurveillant=$row['prenomSurveillant'];
            // $nomSurveillant=$row['nomSurveillant'];

            $this->SetFont('Arial','',12);
            $this->Cell(30,9,' '.$mois,1,0,'L',true);
            $this->Cell(30,9,number_format($scolarite, 0, ',', ' '),1,0,'C',true);
            $this->Cell(30,9,number_format($cantine, 0, ',', ' '),1,0,'C',true);
            $this->Cell(30,9,number_format($transport, 0, ',', ' '),1,0,'C',true);
            $this->Cell(30,9,number_format($reliquat, 0, ',', ' '),1,0,'C',true);
            $this->Cell(40,9,number_format($total, 0, ',', ' '),1,0,'C',true);
            $this->Ln();
        }
       $x=1;
    //    $totalAnnee=100000;
       $this->SetFont('Arial','B',14);
       $this->Cell(150,11,utf8_decode('Montant total a payer :'),1,0,'R',true);
       $this->SetFont('Arial','B',14);
       $this->Cell(40,11,' '.number_format($totalAnnee, 0, ',', ' ').' F CFA',1,0,'C');   

    }

    // Table Tirmestre
    function tableTrimestriel($con, $matricule) {

        $getPaiementsDus = mysqli_query($con, "SELECT * FROM `m_a_payer_scolarite_trimestriel` WHERE matricule='$matricule' and mois not in ('Octobre')");
        $totalAnnee=0;
        while ($row = mysqli_fetch_array($getPaiementsDus)) {
            $mois=$row['mois'];
            $trimestre=$row['trimestre'];
            $scolarite=$row['scolarite'];
            $cantine=$row['cantine'];
            $transport=$row['transport'];
            $total=$row['total'];
            $totalAnnee=$totalAnnee+$total;
            // $prenomSurveillant=$row['prenomSurveillant'];
            // $nomSurveillant=$row['nomSurveillant'];

            $this->SetFont('Arial','',12);
            $this->Cell(30,9,' '.$trimestre,1,0,'L',true);
            $this->Cell(40,9,' '.$mois,1,0,'L',true);
            $this->Cell(25,9,number_format($scolarite, 0, ',', ' '),1,0,'C',true);
            $this->Cell(25,9,number_format($cantine, 0, ',', ' '),1,0,'C',true);
            $this->Cell(25,9,number_format($transport, 0, ',', ' '),1,0,'C',true);
            $this->Cell(45,9,number_format($total, 0, ',', ' '),1,0,'C',true);
            $this->Ln();
        }
       $x=1;
    //    $totalAnnee=100000;
       $this->SetFont('Arial','B',14);
       $this->Cell(145,11,utf8_decode('Montant total a payer :'),1,0,'R',true);
       $this->SetFont('Arial','B',14);
       $this->Cell(45,11,' '.number_format($totalAnnee, 0, ',', ' ').' F CFA',1,0,'C');   

    }        
    function resume($con, $matricule) {
        // Get total a payer
        $getTotalApayer= mysqli_query($con, "SELECT * FROM `m_a_payer_inscription` WHERE matricule='$matricule'");
        while ($row = mysqli_fetch_array($getTotalApayer)) {
            $mApayer=$row['total'];
        }
        // Get total paye
        $getTotalApaye= mysqli_query($con, "SELECT * FROM `m_paye_inscription` WHERE matricule='$matricule'");
        while ($row = mysqli_fetch_array($getTotalApaye)) {
            $mPaye=$row['total'];
        }
        // Get reste a payer
         // Get total paye
       $solde = $mApayer-$mPaye;

        // $this->Ln();
        $this->SetXY(10, 180 );
        $this->SetFont('Arial','B',11);
        $this->Cell(30,7,'Total a payer ',1,0,'L');
        $this->SetFont('Arial','',11);
        $this->Cell(70,7,' '.number_format($mApayer, 0, ',', ' ').' F CFA',1,0,'L');
        $this->Ln();
        $this->SetXY(10, 188);
        $this->SetFont('Arial','B',11);
        $this->Cell(30,7,utf8_decode('Total versé '),1,0,'L');
        $this->SetFont('Arial','',11);
        $this->Cell(70,7,' '.number_format($mPaye, 0, ',', ' ').' F CFA',1,0,'L');
        $this->Ln();
        $this->SetXY(10, 196);
        $this->SetFont('Arial','B',11);
        $this->Cell(30,7,utf8_decode('Solde '),1,0,'L');
        $this->SetFont('Arial','',11);
        $this->Cell(70,7,' '.number_format($solde, 0, ',', ' ').' F CFA',1,0,'L');
        $this->Ln();
        // $this->SetXY(90, 33);
        // $this->SetFont('Arial','B',11);
        // $this->Cell(30,8,'Date : ',1,0,'L');
        // $this->SetFont('Arial','',11);
        // $this->Cell(80,8,' '.date('d / m / Y', strtotime(2020-02-02)),1,0,'L');
        // $this->Ln();
        // $this->SetXY(90, 42);
        // $this->SetFont('Arial','B',11);
        // $this->Cell(30,8,'Date : ',1,0,'L');
        // $this->SetFont('Arial','',11);
        // $this->Cell(80,8,' '.date('d / m / Y', strtotime(2020-02-02)),1,0,'L');
        // $this->Ln();
        // $this->SetXY(90, 51);
        // $this->SetFont('Arial','B',11);
        // $this->Cell(30,8,'Date : ',1,0,'L');
        // $this->SetFont('Arial','',11);
        // $this->Cell(80,8,' '.date('d / m / Y', strtotime(2020-02-02)),1,0,'L');
        // $this->Ln();
    }
    function date_paiement() {
        $this->Ln();$this->Ln();
        $this->SetFont('Arial','B',13); 
        $this->Cell(185, 6, utf8_decode("Les paiements doivent être effectués au plus tard le 05 du mois."), 0, 0, 'C');
        $this->Ln();
    }

    
}

// $matricule='210034';
// $frequencePaiements=1;

            $pdf = new myPDF2();    

            $pdf->AddPage('P');
            $pdf->SetMargins(10,10,10,10);
            $pdf->SetTitle("Echeancier",true);


            $pdf->Image('../logo.png', 19, 10, 42, 30);
            $pdf->SetFont('Arial','B',11); $pdf->SetXY(40, 20 );
            $pdf->Cell( 1, 48, "COURS PRIVES AMADU & KUMBA", 0, 0, 'C', );
            $pdf->SetFont('Arial','',8); $pdf->SetXY(40, 22 );
            $pdf->Cell( 1, 52, utf8_decode("Cité Belle Ville à Sicap Sangalkam"), 0, 0, 'C', );
            $pdf->SetFont('Arial','B',8); $pdf->SetXY(40, 23 );
            $pdf->Cell( 1, 56, "---------------", 0, 0, 'C', );
            $pdf->SetFont('Arial','',9); $pdf->SetXY(40, 25 );
            $pdf->Cell( 1, 60, "TEL: (+221) 33 876 68 36", 0, 0, 'C', );
            $pdf->SetFont('Arial','',8); $pdf->SetXY(40, 26 );
            $pdf->Cell( 1, 67, "E-mail: contact@copak.edu.com", 0, 0, 'C', );

            $pdf->SetFont('Arial','B',16); $pdf->SetXY(100, 14 );
            $pdf->Cell(10, 127, utf8_decode("Calendrier des paiements 2022-2023"), 0, 0, 'C', );
            $pdf->SetXY( 10, 85 );


            $pdf->EnteteFe($con, $matricule);
            $pdf->SetXY( 10, 90 );

            switch($frequencePaiements) {
                case 1:
                    $pdf->headerMensuel();
                    $pdf->tableMensuel($con, $matricule);
                    $pdf->date_paiement();
                break;
                case 2 : 
                    $pdf->headerTrimestriel();
                    $pdf->tableTrimestriel($con, $matricule);
                    $pdf->date_paiement();
                break;
            }
           
            $pdf->SetXY( 10, 150 );
            // $pdf->resume($con, $matricule);

            // $pdf->SetFont('Arial','B',13);$pdf->SetXY(10, 200); $pdf->Cell(185, 6, utf8_decode("Les paiements doivent être effectués au plus tard le 05 du mois."), 0, 0, 'C');

            $pdf->SetFont('Arial','B',14);$pdf->SetXY( 145, 235); $pdf->Cell( 10, 6, "Le gestionnaire", 0, 0, 'L');

            // $pdf->SetFont('Arial','',14);$pdf->SetXY( 85, 220); $pdf->Cell( 10, 6, "Mode de paiement : $modePaiement", 0, 1);
    
            $pdf->SetFont('Arial','B',11); $pdf->SetXY(70, 265 );
            $pdf->Cell( 80, 8, "Merci de votre confiance", 0, 0, 'C');


            $pdf->SetAutoPageBreak(false,5);
            $pdf->Line(9,288,201,288);
            $pdf->SetFont('Arial','',9);$pdf->SetXY(90, 292); 
            $pdf->Cell(30, 1, utf8_decode("LES COURS PRIVES AMADU & KUMBA - Cité Belle Ville à Sicap Sangalkam - (+221) 33 876 68 36 - contact@copak.edu.com"), 0, 0, 'C');


            // $pdf->Output();
            
                        
            $nom_file ="Calendrier_Paiements_".$matricule.".pdf";

            $nomRep = $matricule;

            if (is_dir("../Documents/Etudiants/".$nomRep)) {
                $pdf->Output("F", "../Documents/Etudiants/".$nomRep."/".$nom_file,true);
            }
    
            else
            {
                mkdir("../Documents/Etudiants/".$nomRep);
                $pdf->Output("F", "../Documents/Etudiants/".$nomRep."/".$nom_file,true);
                
            }
    
            $link="../Documents/Etudiants/".$nomRep."/".$nom_file;
            $linkEcheancier=$link;
            $verifDoublon = mysqli_query($con, "SELECT * FROM d_echeancier where matricule='$matricule'");
    
    
            if (mysqli_num_rows($verifDoublon ) > 0) {
                $sql = mysqli_query($con, "UPDATE d_echeancier SET link='$link', date_saisie='$date_saisie' where matricule='$matricule'");
            }
            else
            {
    
            // Saisie du nom du fichier dans la base 
            $sql = $con->query("INSERT INTO `d_echeancier` (`matricule`, `link`, `date_saisie`) 
            VALUES ('$matricule', '$link', '$date_saisie')"); 
            }

// echo 'done';
            // $pdf->Output("I", $nom_file);


            // }
//     }

// }


?>
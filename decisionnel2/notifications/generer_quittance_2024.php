<?php
  include ('../config/app_2024.php');
  header('Content-Type: text/html; charset=UTF-8');
// if (isset($_POST['createPdf'])) {


require('../html_table.php');


class myPDF  extends PDF {


    function headerTable() {
        // $listeEpreuves=mysqli_query($con, "SELECT epreuves.nomEpreuve FROM `session_epreuves` INNER JOIN epreuves on epreuves.codeEpreuve=session_epreuves.codeEpreuve where session_epreuves.codeSession='$codeSession' AND epreuves.codeEpreuve='$codeEpreuve'");
        
        // while ($row = mysqli_fetch_array($listeEpreuves)) {
        //     $nomEpreuve=$row['nomEpreuve'];
        // }

        $this->SetFont('Arial', 'B',11,true);
        // $this->SetFillColor(255, 255, 255);
        $this->SetFillColor(244, 244, 244 );
        $this->SetFont('Arial', 'B',11,true);
        // $this->Cell(19,10,'No Table',1,0,'C',true);
  
        // $this->Cell(25,10,'Matricule',1,0,'C',true);
        $this->Cell(130,10,'Libelle',1,0,'C',true);
        // $this->SetFillColor(247, 249, 249);
        $this->Cell(60,10,'Montant (F CFA)',1,0,'C',true);
       
        // $this->Cell(40,10,'Presence',1,0,'C',true);

        $this->SetFillColor(255, 255, 255);

        $this->Ln();

    }
    function EnteteFe($con, $matricule, $anneeScolaire) {
        date_default_timezone_set('Africa/Dakar');
        $dateDuJour = date("Y-m-d");

        $infosEleves= mysqli_query($con, "SELECT * FROM `eleves25` INNER JOIN parents on parents.matriculeEleve=eleves25.matricule INNER JOIN classes ON classes.idClasse=eleves25.idClasse WHERE eleves25.anneeScolaire='$anneeScolaire' AND eleves25.matricule='$matricule'");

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
        $this->SetXY(110, 55);
        $this->Cell(20,7,'Date ',1,0,'L');
        $this->SetFont('Arial','',11);
        $this->Cell(70,7,' '.date('d-m-Y', strtotime($dateDuJour)),1,0,'L');
        $this->Ln();

    }
    function resume($con, $matricule) {
        // Get total a payer
        $getTotalApayer= mysqli_query($con, "SELECT * FROM `m_paye_inscription_ref` WHERE matricule='$matricule'");
        if(!$getTotalApayer) throw new Exception("Select m_paye_inscription_ref "+mysqli_error($con));

        while ($row = mysqli_fetch_array($getTotalApayer)) {
            $mApayer=$row['total'];
        }
        // Get total paye
        $getTotalApaye= mysqli_query($con, "SELECT * FROM `m_paye_inscription_ref` WHERE matricule='$matricule'");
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

    function viewTable($con, $matricule) {
        $terminal=0;
        $infosQuittance = mysqli_query($con, "SELECT * FROM `m_paye_inscription_ref` WHERE matricule='$matricule'");

        while ($row = mysqli_fetch_array($infosQuittance)) {
            $frais_inscription=$row['droit_inscription'];
            $scolarite=$row['scolarite'];
            $pharmacie=$row['pharmacie'];
            $tenue=$row['tenue'];
            $repro=$row['repro'];
            $total=$row['total'];
            // $prenomSurveillant=$row['prenomSurveillant'];
            // $nomSurveillant=$row['nomSurveillant'];
        }

        // get id classe
            $getIdClasse = mysqli_query($con, "SELECT * FROM `eleves25` WHERE matricule='$matricule'");

            while ($row = mysqli_fetch_array($getIdClasse)) {
                $id_classe=$row['idClasse'];
            }
            if ($id_classe==12 || $id_classe==13 || $id_classe==14) $terminal=1;
            $x=1;
            $this->SetFont('Arial','',12);
            $this->Cell(130,11,' Frais d\'inscription',1,0,'L',true);
            $this->Cell(60,11,' '.number_format($frais_inscription, 0, ',', ' '),1,0,'C');
            $this->Ln();
            $this->Cell(130,11,' Scolarite (Octobre & Juillet)',1,0,'L',true);
            $this->Cell(60,11,' '.number_format($scolarite, 0, ',', ' '),1,0,'C');
//            $this->Ln();
//            $this->Cell(130,11,' Tenue',1,0,'L',true);
//            $this->Cell(60,11,' '.number_format($tenue, 0, ',', ' '),1,0,'C');
//            $this->Ln();
//            $this->Cell(130,11,' Pharmacie',1,0,'L',true);
//            $this->Cell(60,11,' '.number_format($pharmacie, 0, ',', ' '),1,0,'C');
           $this->Ln();

            if ($terminal==1) 
            {
            $this->Cell(130,11,' Reprographie',1,0,'L',true);
            $this->Cell(60,11,' '.number_format($repro, 0, ',', ' '),1,0,'C');
            $this->Ln();
            }

            $this->SetFont('Arial','B',14);
            $this->Cell(130,11,utf8_decode('Montant total versé   '),1,0,'R',true);
            $this->SetFont('Arial','B',14);
            $this->Cell(60,11,' '.number_format($total, 0, ',', ' ').' F CFA',1,0,'C');   
            }
}


    // $matricule='22022';

    $pdf = new myPDF();    

    $pdf->AddPage('P');
    $pdf->SetMargins(10,10,10,10);
    $pdf->SetTitle("Quittance",true);


    // $pdf->Image('../logo.png', 19, 10, 42, 30);
    // $pdf->SetFont('Arial','B',11); $pdf->SetXY(40, 20 );
    // $pdf->Cell( 1, 48, "COURS PRIVES AMADU & KUMBA", 0, 0, 'C', );
    // $pdf->SetFont('Arial','',8); $pdf->SetXY(40, 22 );
    // $pdf->Cell( 1, 52, utf8_decode("Cité Belle Ville à Sicap Sangalkam"), 0, 0, 'C', );
    // $pdf->SetFont('Arial','B',8); $pdf->SetXY(40, 23 );
    // $pdf->Cell( 1, 56, "---------------", 0, 0, 'C', );
    // $pdf->SetFont('Arial','',9); $pdf->SetXY(40, 25 );
    // $pdf->Cell( 1, 60, "TEL: (+221) 33 876 68 36", 0, 0, 'C', );
    // $pdf->SetFont('Arial','',8); $pdf->SetXY(40, 26 );
    // $pdf->Cell( 1, 67, "E-mail: contact@copak.edu.com", 0, 0, 'C', );


    $pdf->Image('../logo.png', 19, 10, 42, 30);
    $pdf->SetFont('Arial','B',11); $pdf->SetXY(40, 20 );
    $pdf->Cell( 1, 48, utf8_decode("Collège Privé Les Erudits"), 0, 0, 'C', );
    $pdf->SetFont('Arial','',8); $pdf->SetXY(40, 22 );
    $pdf->Cell( 1, 52, utf8_decode("Sacré-Coeur 3 Lot 9390 - Dakar"), 0, 0, 'C', );
    $pdf->SetFont('Arial','B',8); $pdf->SetXY(40, 23 );
    $pdf->Cell( 1, 56, "---------------", 0, 0, 'C', );
    $pdf->SetFont('Arial','',9); $pdf->SetXY(40, 25 );
    $pdf->Cell( 1, 60, "Tel : (+221) 33 824 48 15", 0, 0, 'C', );
    $pdf->SetFont('Arial','',8); $pdf->SetXY(40, 26 );
    $pdf->Cell( 1, 67, "Email : backup@erudits.sn", 0, 0, 'C', );
    $pdf->SetFont('Arial','',8); $pdf->SetXY(40, 27 );
    $pdf->Cell( 1, 74, "Site : www.erudits.sn", 0, 0, 'C', );


            // $pdf->SetFont('Arial','',11);


            //  $pdf->SetFillColor(255, 255, 255);
            // $pdf->SetFont('Arial','B',15); $pdf->SetXY(95, 8 );
            // $pdf->Cell(17, 142, 'CONVOCATION', 0, 0, 'C', );

            // $pdf->EnteteFe($con, $codeSession);

            // $infosSession = mysqli_query($con, "SELECT * FROM `session_concours` WHERE codeSession='$codeSession'");

            // while ($row = mysqli_fetch_array($infosSession)) {
            //     $nomSession=$row['nomSession'];
            //     $dateSession=$row['dateSession'];
            //     // $prenomSurveillant=$row['prenomSurveillant'];
            //     // $nomSurveillant=$row['nomSurveillant'];
            // }
    
            $pdf->SetFont('Arial','B',16); $pdf->SetXY(100, 14 );
            $pdf->Cell(10, 127, utf8_decode("Quittance d'inscription 2024-2025"), 0, 0, 'C', );
            $pdf->SetXY( 10, 85 );

            $pdf->EnteteFe($con, $matricule, $anneeScolaire);
            $pdf->SetXY( 10, 90 );

            $pdf->headerTable();
            $pdf->viewTable($con, $matricule);
            $pdf->SetXY( 10, 150 );
            $pdf->resume($con, $matricule);

            $pdf->SetFont('Arial','B',14);$pdf->SetXY( 145, 220); $pdf->Cell( 10, 6, "Le gestionnaire", 0, 0, 'L');
            $pdf->Image('../img/cachet_erudits.png', 145, 222, 42, 30);


            // $pdf->SetFont('Arial','',14);$pdf->SetXY( 85, 220); $pdf->Cell( 10, 6, "Mode de paiement : $modePaiement", 0, 1);
    
            $pdf->SetFont('Arial','B',11); $pdf->SetXY(70, 260 );
            $pdf->Cell( 80, 8, "Merci de votre confiance", 0, 0, 'C');


            $pdf->SetAutoPageBreak(false,5);
            $pdf->Line(9,288,201,288);
            $pdf->SetFont('Arial','',9);$pdf->SetXY(90, 292); 
            $pdf->Cell(30, 1, utf8_decode("Collège Privé Les Erudits - Sacré-Coeur 3 Lot 9390 - (+221) 33 824 48 15 - backup@erudits.sn"), 0, 0, 'C');


            // $pdf->Output();

            $nom_file ="Quittance_Inscription_".$matricule.".pdf";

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
            $linkQuittance=$link;
            $verifDoublon = mysqli_query($con, "SELECT * FROM d_quittances_inscription where matricule='$matricule'");
    
    
            if (mysqli_num_rows($verifDoublon) > 0) {
                $sql = mysqli_query($con, "UPDATE d_quittances_inscription SET link='$link', date_saisie='$date_saisie' where matricule='$matricule'");
            }
            else
            {
    
            // Saisie du nom du fichier dans la base 
            $sql = $con->query("INSERT INTO `d_quittances_inscription` (`matricule`, `link`, `date_saisie`) 
            VALUES ('$matricule', '$link', '$date_saisie')"); 
            }

// echo 'done';
            // $pdf->Output("I", $nom_file);

            // }
//     }

// }


?>
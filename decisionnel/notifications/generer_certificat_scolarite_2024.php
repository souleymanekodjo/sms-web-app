<?php
//   include ('../config/app_2024.php');
  header('Content-Type: text/html; charset=UTF-8');
    // if (isset($_POST['createPdf'])) {

    // require('../html_table.php');


class myPDF3  extends PDF {

    function contenu($con, $matricule) {
        
        $infosEleves= mysqli_query($con, "SELECT * FROM `eleves24` INNER JOIN classes ON classes.idClasse=eleves24.idClasse WHERE eleves24.anneeScolaire='2023-2024' AND eleves24.matricule='$matricule'");
        
        while ($row = mysqli_fetch_array($infosEleves)) {
            $eleve=$row['prenomEleve'].' '.$row['nomEleve'];
            $classe=$row['nom_classe'];
            $niveau=$row['niveau'];
            $genre=$row['sexe'];
            $ddn=$row['dateNaissanceEleve'];
            $lieuN=$row['lieuN'];
            $anneeScolaire=$row['anneeScolaire'];
            // $prenomSurveillant=$row['prenomSurveillant'];
            // $nomSurveillant=$row['nomSurveillant'];
        }
        // $infosDirecteur= mysqli_query($con, "SELECT * FROM `directeurs` WHERE niveau='$niveau'");
        // while ($row = mysqli_fetch_array($infosDirecteur)) {
        //     $dir=$row['prenom'].' '.$row['nom'];
        //     $genreDir=$row['sexe'];
        // }

        $dir= 'Aly NDOYE';

        $dateNaissance=date('d/m/Y', strtotime($ddn));

        if ($genre=='g') 
        {
            $n='né ';
            $ins='inscrit';
        }
        else 
        {
            $n='née ';
            $ins='inscrite';
        }
        // if ($genreDir=='m')
        // {
        //     $prefix='Le Directeur ';
        // }
        // else
        // {
        //     $prefix='La Directrice ';
        // }

        $this->SetXY(10, 95);
        $this->SetFont('Arial','',12);
        $this->Cell(190,7,utf8_decode("La Direction de l'Etablissement certifie que $eleve $n le $dateNaissance "),0,0,'C');
        $this->SetXY(10, 102);
        $this->Cell(190,7,utf8_decode("à $lieuN est $ins au Collège Privé Les Erudits en classe de $classe"),0,0,'C');
        $this->SetXY(10, 109);
        $this->Cell(190,7,utf8_decode("pour l'année scolaire $anneeScolaire."),0,0,'C');

        $this->SetXY(10, 135);
        $this->Cell(190,7,utf8_decode("	En foi de quoi, ce présent certificat lui est délivré pour faire valoir ce que de droit."),0,0,'C');

        $this->Ln();


        // $this->SetXY(10, 100);
        // $this->SetFont('Arial','B',13);
        // $this->Cell(190,7,utf8_decode("$eleve, $n le ").date('d - m - Y', strtotime($ddn)).utf8_decode(' à ').$lieuN,0,0,'C');
        // $this->Ln();
        // $this->SetXY(10, 110);
        // $this->SetFont('Arial','',12);
        // $this->Cell(190,7,utf8_decode("est $ins en classe de $classe pour l'année scolaire 2022-2023."),0,0,'L');

        $this->SetFont('Arial','B',14);$this->SetXY( 145, 220);$this->Cell( 10, 6, utf8_decode("La Direction"), 0, 0, 'L');
        $this->Image('../img/cachet_erudits.png', 140, 222, 42, 30);

    }
}
    // $matricule='22022';

    $pdf = new myPDF3();    

    $pdf->AddPage('P');
    $pdf->SetMargins(10,10,10,10);
    $pdf->SetTitle("Certificat de scolarite",true);


    //Logo ministere
    // $pdf->Image('../img/logoministere.png', 10, 12, 42, 30);
    // $pdf->SetFont('Arial','',8); $pdf->SetXY(10, 20 );
    // $pdf->Cell( 10, 45, "MINISTERE DE L'EDUCATION NATIONALE", 0, 0, 'L', );
    // $pdf->SetFont('Arial','',8); $pdf->SetXY(10, 20 );
    // $pdf->Cell( 10, 51, utf8_decode("INSPECTION D'ACADEMIE DE DAKAR"), 0, 0, 'L', );
    // $pdf->SetFont('Arial','',8); $pdf->SetXY(10, 20 );
    // $pdf->Cell( 10, 57, utf8_decode("IEF DES Almadies"), 0, 0, 'L', );
    
    // Logo COpak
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

    $pdf->SetFont('Arial','B',25); $pdf->SetXY(100, 18 );
    $pdf->Cell(10, 132, utf8_decode("CERTIFICAT DE SCOLARITE"), 0, 0, 'C', );

    $pdf->SetXY( 10, 120);

    $pdf->contenu($con, $matricule);
    

    $pdf->SetFont('Arial','',14);$pdf->SetXY( 10, 220); $pdf->Cell( 10, 6, utf8_decode("Fait à Dakar, le $dateDuJourFormateeT"), 0, 0, 'L');

    $pdf->SetAutoPageBreak(false,5);
    $pdf->Line(9,288,201,288);
    $pdf->SetFont('Arial','',9);$pdf->SetXY(90, 292); 
    $pdf->Cell(30, 1, utf8_decode("Collège Privé Les Erudits - Sacré-Coeur 3 Lot 9390 - (+221) 33 824 48 15 - backup@erudits.sn"), 0, 0, 'C');


    // $pdf->Output();
    
    $nom_file ="Certificat_Scolarite_".$matricule.".pdf";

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
    $linkCertificat=$link;
    $verifDoublon = mysqli_query($con, "SELECT * FROM d_certificat_scolarite where matricule='$matricule'");


    if (mysqli_num_rows($verifDoublon) > 0) {
        $sql = mysqli_query($con, "UPDATE d_certificat_scolarite SET link='$link' where matricule='$matricule'");
    }
    else
    {

    // Saisie du nom du fichier dans la base 
    $sql = $con->query("INSERT INTO `d_certificat_scolarite` (`matricule`, `link`, `date_saisie`) 
    VALUES ('$matricule', '$linkCertificat', '$date_saisie')"); 
    }

// echo 'done';
            // $pdf->Output("I", $nom_file);

            // }
//     }

// }


?>
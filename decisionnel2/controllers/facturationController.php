<?php
include ('../config/app.php'); 

if (isset($_POST['cloturerMois'])) {

    $mois_ferme=$_POST['mois'];

    // echo $mois_ferme;die;

    switch ($mois_ferme) {
        case 'Octobre' : $mois_report='Novembre';break;
        case 'Novembre' : $mois_report='Decembre';break;
        case 'Decembre' : $mois_report='Janvier';break;
        case 'Janvier' : $mois_report='Fevrier';break;
        case 'Fevrier' : $mois_report='Mars';break;
        case 'Mars' : $mois_report='Avril';break;
        case 'Avril' : $mois_report='Mai';break;
        // case 'Mai' : $mois_report='Juin';break;
    }


// Maj Table fermeture
    $reqOuverture=mysqli_query($con, "DELETE FROM facturation_ouverture WHERE mois='$mois_ferme'");

    // Maj Table fermeture
    $reqFermeture=mysqli_query($con, "INSERT INTO `facturation_fermeture` (`mois`, `date_fermeture`) 
    VALUES ('$mois_ferme', '$dateDuJour')");

    // Update mois facturation en cours

    $verifUnicite = mysqli_query($con, "SELECT * FROM facturation_mois_encours");

        if (mysqli_num_rows($verifUnicite) > 0)
        {
            $reqEc=mysqli_query($con, "UPDATE `facturation_mois_encours` SET mois='$mois_report'");
        }
        else
        {
            $sql=mysqli_query($con, "INSERT INTO `facturation_mois_encours` (`mois`) VALUES ('$mois_report')");
        }


    // Recuperer l'eleve

    $findMat=mysqli_query($con, "SELECT * FROM eleves23 where anneeScolaire='2022-2023'");

    $mats=[];
    while ($row = mysqli_fetch_array($findMat)) {
        $mats[]=$row['matricule'];
    }

    for ($i=0;$i<count($mats);$i++) {
    $matricule=$mats[$i];
    $total_ouverture=0;
    
    $getTotalFermeture = mysqli_query($con, "SELECT * FROM m_a_payer_scolarite_mensuel where matricule='$matricule' and mois='$mois_ferme'");
    while ($row = mysqli_fetch_array($getTotalFermeture)) {
        $reliquatFermeture=$row['total'];
    }
    // Ouverture
    $getTotalOuverture = mysqli_query($con, "SELECT * FROM m_a_payer_scolarite_mensuel where matricule='$matricule' and mois='$mois_report'");
    while ($row = mysqli_fetch_array($getTotalOuverture)) {
        $totalOuverture=$row['total'];
    }

    // Reference Ouverture
    $getTotalOuvertureRef = mysqli_query($con, "SELECT * FROM m_a_payer_scolarite_mensuel_ref where matricule='$matricule' and mois='$mois_report' ");
    while ($row = mysqli_fetch_array($getTotalOuvertureRef)) {
        $totalOuvertureRef=$row['total'];
    }

    $total_ouverture=$totalOuverture+$reliquatFermeture;
    $total_ouverture_ref=$totalOuvertureRef+$reliquatFermeture;


    // Garder historique 
    $getHisto= mysqli_query($con, "SELECT * FROM m_a_payer_scolarite_mensuel where matricule='$matricule' and mois='$mois_ferme'");
    while ($row = mysqli_fetch_array($getHisto)) {
        $scolariteHisto=$row['scolarite'];
        $cantineHisto=$row['cantine'];
        $transportHisto=$row['transport'];
        $reliquatHisto=$row['reliquat'];
        $totalHisto=$row['total'];
    }

    // Inserer historique

    $sqlInsert = mysqli_query($con, "INSERT INTO `m_a_payer_scolarite_mensuel_af` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`,`reliquat`, `total`) 
    VALUES ('$matricule', '$mois_ferme', '$scolariteHisto', '$cantineHisto', '$transportHisto', '$reliquatHisto', '$totalHisto')");

    // UPDATE Ouverture (Report)
    $updateOuverture= mysqli_query($con, "UPDATE  m_a_payer_scolarite_mensuel SET reliquat='$reliquatFermeture', total='$total_ouverture' WHERE matricule='$matricule' AND mois='$mois_report'");
    
     // UPDATE Ouverture
     $updateFermeture= mysqli_query($con, "UPDATE  m_a_payer_scolarite_mensuel SET scolarite='0', cantine='0', transport='0', reliquat='0', total='0' WHERE matricule='$matricule' AND mois='$mois_ferme'");

     // UPDATE Ouverture
     $updateFermetureRef= mysqli_query($con, "UPDATE  m_a_payer_scolarite_mensuel_ref SET reliquat='$reliquatFermeture', total='$total_ouverture_ref' WHERE matricule='$matricule' AND mois='$mois_report'");


    }
    
    // echo 'Finish !!';

    $_SESSION['errorMsg']=false;
    $_SESSION['successMsg']=true;
    $_SESSION['message'] ="Operation bien prise en compte ! </br>Le mois de $mois_ferme est clôturé avec succés !.";
    header ("Location: ../fermeture_mois");


}
?>
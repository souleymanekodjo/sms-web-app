<?php
include('../config/app.php');

if (isset($_POST['validerReinscription'])) {
// echo 'Go head !';
// Eleve
$matricule= $_POST['matricule'];
$prenomEleve = $_POST['prenomEleve'];
$nomEleve= $_POST['nomEleve'];
$dateN= $_POST['dateN'];
$lieuN= $_POST['lieuN'];
$sexe= $_POST['sexe'];
$id_nouvelle_classe=$_POST['id_nouvelle_classe'];
$code_classe=$_POST['code_classe'];
$eleve=$prenomEleve.' '.$nomEleve;
// nom de la classe
$getClasseEleve= mysqli_query($con, "SELECT nom_classe FROM `eleves23` INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE eleves23.anneeScolaire='2022-2023' AND eleves23.matricule='$matricule'");

while ($row = mysqli_fetch_array($getClasseEleve)) {
    $classe=$row['nom_classe'];
}


// echo '</br>******** Eleve *********</br></br>';
// echo 'Matricule: '.$matricule.'</br>';
// echo 'Prenom: '.$prenomEleve.'</br>';
// echo 'Nom : '.$nomEleve.'</br>';
// echo 'Date de Naissance: '.$dateN.'</br>';
// echo 'Genre: '.$sexe.'</br>';
// echo 'Id nouvelle classe: '.$id_nouvelle_classe.'</br>';
// echo 'Code Classe: '.$code_classe.'</br>';


// Gerer photo eleve...

// Parent
$prenomParent= $_POST['prenomParent'];
$nomParent= $_POST['nomParent'];
$telephone= '+221'.$_POST['telephone'];
$email= $_POST['email'];
$parent=$prenomParent.' '.$nomParent;

// echo '</br>******** Parent *********</br></br>';

// echo 'Prenom: '.$prenomParent.'</br>';
// echo 'Nom : '.$nomParent.'</br>';
// echo 'Telephone : '.$telephone.'</br>';
// echo 'Email : '.$email.'</br>';


// Cours
$eps= $_POST['eps'];
$coran= $_POST['coran'];

// echo '</br>******** Cours *********</br></br>';
// echo 'EPS : '.$eps.'</br>';
// echo 'Coran : '.$coran.'</br>';

// Abonnements
$cantine= $_POST['cantine'];
$transport= $_POST['transport'];
$zone=$_POST['zone'];

// echo '</br>******** Abonnements *********</br></br>';
// echo 'Cantine : '.$cantine.'</br>';
// echo 'Transport : '.$transport.'</br>';
// echo 'Zone : '.$zone.'</br>';


// Paiements
$reduction = $_POST['reduction'];
$frequencePaiements = $_POST['frequencePaiements'];
$paiement_integrale=$_POST['paiement_integrale'];

// Montants a payer
$fraisInscriptionApayer=$_POST['fraisInscriptionApayer'];
$fraisScolariteApayer=$_POST['fraisScolariteApayer'];
$fraisCantineApayer=$_POST['fraisCantineApayer'];
$fraisTransportApayer=$_POST['fraisTransportApayer'];
$fraisServiceApayer=$_POST['fraisService'];

// Total a Payer
$totalApayer=$_POST['totalApayer'];


// Encaissements integrales
$p_i_total_paye=0;
$p_i_reste_a_paye=0;
$p_i_inscription=$_POST['p_i_inscription'];


$p_i_scolarite=$_POST['p_i_scolarite'];
$p_i_cantine=$_POST['p_i_cantine'];
$p_i_transport=$_POST['p_i_transport'];
// $p_i_frais_service=$_POST['p_i_frais_service'];


if (empty($p_i_cantine)) $p_i_cantine=0;
if (empty($p_i_transport)) $p_i_transport=0;
// s    
$p_i_total_paye=$p_i_inscription+$p_i_scolarite+$p_i_cantine+$p_i_transport;
$p_i_reste_a_paye=$totalApayer-$p_i_total_paye;

// Encaissements partiels
$p_p_total_paye=0;
// $p_p_inscription=$_POST['p_p_inscription'];
$p_p_scolarite=$_POST['p_p_scolarite'];
$p_p_cantine=$_POST['p_p_cantine'];
$p_p_transport=$_POST['p_p_transport'];
$p_p_droit_inscription=$_POST['p_p_droit_inscription'];
$p_p_tenue=$_POST['p_p_tenue'];
$p_p_infirmerie=$_POST['p_p_infirmerie'];
// $p_p_frais_service=$_POST['p_p_frais_service'];

if (empty($p_p_cantine)) $p_p_cantine=0;
if (empty($p_p_transport)) $p_p_transport=0;
// if (empty($p_p_frais_service)) $p_p_frais_service=0;

$p_p_total_paye=$p_p_droit_inscription+$p_p_tenue+$p_p_infirmerie+$p_p_scolarite+$p_p_cantine+$p_p_transport;
$p_p_reste_a_paye=$totalApayer-$p_p_total_paye;

$reste_a_payer=$_POST['reste_a_payer'];



// echo '</br>******** Paiement partiels *********</br></br>';
// echo 'Droit Inscription : '.$p_p_droit_inscription.'</br>';
// echo 'Tenue : '.$p_p_tenue.'</br>';
// echo 'Infirmerie : '.$p_p_infirmerie.'</br>';
// echo 'TOTAL Verser: '.$totalApayer.'</br>';
// echo 'TOTAL a payer: '.$p_p_total_paye.'</br>';
// echo 'Reste a payer : '.$p_p_reste_a_paye.'</br>';
// die;
// $fraisServiceVerse=$_POST['fraisServiceVerse'];

// UPDATE Informations Eleves
$sql =  $con->query("UPDATE eleves23 SET prenomEleve='$prenomEleve', nomEleve='$nomEleve', dateNaissanceEleve='$dateN', lieuN='$lieuN', sexe='$sexe', anneeScolaire='$anneeScolaire', idClasse='$id_nouvelle_classe' WHERE matricule='$matricule'");

// UPDATE Informations Parents
$sql =  $con->query("UPDATE parents SET prenomParent='$prenomParent', nomParent='$nomEleve', telephone='$telephone', email='$email' WHERE matriculeEleve='$matricule'");

// UPDATE cours
$sql =  $con->query("UPDATE exemption_cours SET eps='$eps', coran='$coran' WHERE matricule='$matricule'");

// UPDATE abonnement cantine
$sql =  $con->query("UPDATE abonnements_cantine SET abonnement='$cantine' WHERE matricule='$matricule'");

// UPDATE abonnement transport
$sql =  $con->query("UPDATE abonnements_transport SET abonnement='$transport', zone='$zone' WHERE matricule='$matricule'");

// UPDATE abonnement transport
$sql =  $con->query("UPDATE beneficiaires_reduction SET reduction='$reduction' WHERE matricule='$matricule'");

// UPDATE frequence paiement
$sql =  $con->query("UPDATE frequence_paiement_eleves SET code_frequence='$frequencePaiements' WHERE matricule='$matricule'");

   // Nettoyer les montants a payer pour le matricule en cours
   $sql =  $con->query("DELETE FROM `m_a_payer_scolarite_mensuel` WHERE matricule='$matricule'");
   $sql =  $con->query("DELETE FROM `m_a_payer_scolarite_mensuel_ref` WHERE matricule='$matricule'");
   $sql =  $con->query("DELETE FROM `m_a_payer_scolarite_mensuel_sf` WHERE matricule='$matricule'");
   $sql =  $con->query("DELETE FROM `m_a_payer_scolarite_trimestriel` WHERE matricule='$matricule'");
   $sql =  $con->query("DELETE FROM `m_a_payer_scolarite_annuel` WHERE matricule='$matricule'");
// Persiste Paiements
    if ($paiement_integrale==1) 
    {
        // Paiement Inscription

            // Montant a payer 
            $sql =  $con->query("DELETE FROM `m_a_payer_inscription` WHERE matricule='$matricule'");
            $sql =  $con->query("INSERT INTO `m_a_payer_inscription` (`matricule`, `frais_inscription`, `scolarite`, `cantine`, `transport`, `total`) 
            VALUES ('$matricule', '$fraisInscriptionApayer', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalApayer')");
            
            // Montants paye
            $total_inscription=$p_i_inscription;
            // Recuperation des inscriptions detaillés
            
            $getDetailsFi = mysqli_query($con, "SELECT * FROM frais_inscription WHERE code_classe='$code_classe'");
            
            while ($row = mysqli_fetch_array($getDetailsFi)) {
                $droit_inscription=$row['droit_inscription'];
                $tenue=$row['tenue'];
                $infirmerie=$row['infirmerie'];
                $total_inscription=$row['total'];
            }
            
            $sql =  $con->query("DELETE FROM `m_paye_inscription` WHERE matricule='$matricule'");
            $sql =  $con->query("INSERT INTO `m_paye_inscription` (`matricule`, `frais_inscription`, `tenue`, `infirmerie`, `total`) 
            VALUES ('$matricule', '$droit_inscription', '$tenue', '$infirmerie', '$total_inscription')");     

            // Reference 
            $sql =  $con->query("DELETE FROM `m_ref_paye_inscription` WHERE matricule='$matricule'");
            // $totalVerserInscription=$fraisInscriptionVerse+$fraisScolariteVerse+$fraisCantineVerse+$fraisTransportVerse+$fraisServiceApayer;
            $sql =  $con->query("INSERT INTO `m_ref_paye_inscription` (`matricule`, `frais_inscription`,`scolarite`, `cantine`, `transport`, `total`) 
            VALUES ('$matricule', '$p_i_inscription','$p_i_scolarite','$p_i_cantine', '$p_i_transport', '$p_i_total_paye')");     


        // Paiments Scolarite
     

        switch ($frequencePaiements) {
            case 1:
                    // A payer Octobre ref 
                    $t_frais_mensuel_a_payer=0;
                    $t_frais_mensuel_a_payer=$fraisScolariteApayer+$fraisCantineApayer+$fraisTransportApayer;
                    $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`,  `reliquat`, `total`) 
                    VALUES ('$matricule', 'Octobre', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");
                    // Decembre
                    // A payer Octobre
                    $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
                    VALUES ('$matricule', 'Octobre', '0', '0', '0', '0', '0')");
                     $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_sf` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
                     VALUES ('$matricule', 'Octobre', '0', '0', '0', '0', '0')");

                    // Paye Octobre
                    $totalScolariteOctobreVerse=$p_i_scolarite+$p_i_cantine+$p_i_transport;

                    // echo 'Scolarite: '.$p_p_scolarite.'</br>';
                    // echo 'Cantine: '.$p_p_cantine.'</br>';
                    // echo 'Transport: '.$p_p_transport.'</br>';
                    // echo 'Total: '.$totalScolariteOctobreVerse.'</br>';
                    // echo 'Date: '.$dateDuJour.'</br>';die;

                  
                    $con->query("INSERT INTO `m_paye_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`, `date_paiement`, `mode_paiement`, `justificatif`) 
                    VALUES ('$matricule', 'Octobre', '$p_p_scolarite', '$p_p_cantine', '$p_p_transport', '0', '$totalScolariteOctobreVerse', '$dateDuJour', ' ', ' ')");
                                        
                    $con->query("INSERT INTO `m_paye_scolarite_mensuel_histo` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`, `date_paiement`, `mode_paiement`, `justificatif`) 
                    VALUES ('$matricule', 'Octobre', '$p_p_scolarite', '$p_p_cantine', '$p_p_transport', '0', '$totalScolariteOctobreVerse', '$dateDuJour', ' ', ' ')");
    
            break;
            case 2:
                // A Payer trimestre 1 ref
                $t_frais_trimestriel_a_payer=0;
                $t_frais_trimestriel_a_payer=$fraisScolariteApayer+$fraisCantineApayer+$fraisTransportApayer;
                $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_trimestriel_ref` (`matricule`, `trimestre`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
                VALUES ('$matricule', 'Trimestre 1', 'Octobre', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$t_frais_trimestriel_a_payer')");
                
             
                $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_trimestriel_ref` (`matricule`, `trimestre`, `mois`, `scolarite`, `cantine`, `transport`,`reliquat`, `total`) 
                VALUES ('$matricule', 'Trimestre 2', 'Janvier', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$t_frais_trimestriel_a_payer')");
                $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_trimestriel_ref` (`matricule`, `trimestre`, `mois`, `scolarite`, `cantine`, `transport`,`reliquat`, `total`) 
                VALUES ('$matricule', 'Trimestre 3', 'Avril', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$t_frais_trimestriel_a_payer')");
                        
                // A payer Trimestre 1
                $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_trimestriel` (`matricule`, `trimestre`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`,  `total`) 
                VALUES ('$matricule', 'Trimestre 1', 'Octobre', '0', '0', '0', '0', '0')");
                // A payer Trimestre 2
                $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_trimestriel` (`matricule`, `trimestre`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`,  `total`) 
                VALUES ('$matricule', 'Trimestre 2', 'Janvier', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$t_frais_trimestriel_a_payer')");
                // A payer Trimestre 3
                $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_trimestriel` (`matricule`, `trimestre`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`,  `total`) 
                VALUES ('$matricule', 'Trimestre 3', 'Avril', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$t_frais_trimestriel_a_payer')");
    
            break;
            case 3:
                // A Payer trimestre 1 ref
                $t_frais_annuel_a_payer=0;
                $t_frais_annuel_a_payer=$fraisScolariteApayer+$fraisCantineApayer+$fraisTransportApayer;
                $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_annuel_ref` (`matricule`, `annee`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
                VALUES ('$matricule', '2022-2023', 'Octobre', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$t_frais_annuel_a_payer')");
                
                // A payer Trimestre 1
                $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_annuel` (`matricule`, `annee`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
                VALUES ('$matricule', '2022-2023', 'Octobre', '0', '0', '0', '0')");

                // Paye Trimestre 1 
                $totalScolariteAnnuelVerse=$p_i_scolarite+$p_i_cantine+$p_i_transport;
                $sql =  $con->query("INSERT INTO `m_paye_scolarite_annuel` (`matricule`, `anneeScolaire`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
                VALUES ('$matricule', '2022-2023', 'Octobre', '$p_i_scolarite', '$p_i_cantine', '$p_i_transport', '$totalScolariteAnnuelVerse')");
            break;

            }
        // echo 'Done pour integrale !!!';
    }
    else
    {
        // Debut traitement paiement partiel

        // Paiement Inscription

        // Montant a payer 
        $sql =  $con->query("DELETE FROM `m_a_payer_inscription` WHERE matricule='$matricule'");
        $sql =  $con->query("INSERT INTO `m_a_payer_inscription` (`matricule`, `frais_inscription`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', '$fraisInscriptionApayer', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalApayer')");
            
        // Montants paye
        $t_inscription=$p_p_droit_inscription+$p_p_tenue+$p_p_infirmerie;
        $sql =  $con->query("DELETE FROM `m_paye_inscription` WHERE matricule='$matricule'");
        $sql =  $con->query("INSERT INTO `m_paye_inscription` (`matricule`, `frais_inscription`, `tenue`, `infirmerie`, `total`) 
        VALUES ('$matricule', '$p_p_droit_inscription', '$p_p_tenue', '$p_p_infirmerie','$t_inscription')");     

        // Reference 
        $sql =  $con->query("DELETE FROM `m_ref_paye_inscription` WHERE matricule='$matricule'");
        // $totalVerserInscription=$fraisInscriptionVerse+$fraisScolariteVerse+$fraisCantineVerse+$fraisTransportVerse+$fraisServiceApayer;
        
        $sql =  $con->query("INSERT INTO `m_ref_paye_inscription` (`matricule`, `frais_inscription`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', '$t_inscription','$p_p_scolarite','$p_p_cantine', '$p_p_transport', '$p_p_total_paye')");     

        $getDetailsFi2 = mysqli_query($con, "SELECT * FROM frais_inscription WHERE code_classe='$code_classe'");
        
        while ($row = mysqli_fetch_array($getDetailsFi2)) {
            $droit_inscription=$row['droit_inscription'];
            $tenue=$row['tenue'];
            $infirmerie=$row['infirmerie'];
            $total_inscription=$row['total'];
        }


    // Dette inscription
    $sql =  $con->query("DELETE FROM `dettes_inscription` WHERE matricule='$matricule'");
        
    $dette_droit_inscription=$droit_inscription-$p_p_droit_inscription;
    $dette_tenue=$tenue-$p_p_tenue;
    $dette_infirmerie=$infirmerie-$p_p_infirmerie;
    
    $dette_total_inscription=$dette_droit_inscription+$dette_tenue+$dette_infirmerie;

    $sql =  $con->query("INSERT INTO `dettes_inscription` (`matricule`, `frais_inscription`, `tenue`, `infirmerie`, `total`) 
    VALUES ('$matricule', '$dette_droit_inscription', '$dette_tenue', '$dette_infirmerie', '$dette_total_inscription')");

    // Dette scolarite
    $sql =  $con->query("DELETE FROM `dettes_scolarite` WHERE matricule='$matricule'");
    $dette_scolarite=$fraisScolariteApayer-$p_p_scolarite;
    $dette_cantine=$fraisCantineApayer-$p_p_cantine;
    $dette_transport=$fraisTransportApayer-$p_p_transport;
    
    $dette_total_scolarite=$dette_scolarite+$dette_cantine+$dette_transport;
    
    $sql =  $con->query("INSERT INTO `dettes_scolarite` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
    VALUES ('$matricule', 'Octobre', '$dette_scolarite', '$dette_cantine', '$dette_transport', '$dette_total_scolarite')");

    $dette_total_eleve=$dette_total_inscription+$dette_total_scolarite;

    // echo $dette_total_eleve.'</br>';
    // echo $dette_total_inscription.'</br>';
    // echo $dette_total_scolarite.'</br>';die;

        switch ($frequencePaiements) {
            case 1:
                // A payer Octobre ref 
                $t_frais_mensuel_a_payer=0;
                $t_frais_mensuel_a_payer=$fraisScolariteApayer+$fraisCantineApayer+$fraisTransportApayer;
                $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
                VALUES ('$matricule', 'Octobre', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$t_frais_mensuel_a_payer')");
                

                // A payer Octobre
                $scolarite_r_octobre=$fraisScolariteApayer-$p_p_scolarite;
                $cantine_r_octobre=$fraisCantineApayer-$p_p_cantine;
                $transport_r_octobre=$fraisTransportApayer-$p_p_transport;
                $total_r_octobre=$scolarite_r_octobre+$cantine_r_octobre+$transport_r_octobre;

                $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`,  `total`) 
                VALUES ('$matricule', 'Octobre', '$scolarite_r_octobre', '$cantine_r_octobre', '$transport_r_octobre', '$dette_total_inscription', '$dette_total_eleve')");
                

                $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_sf` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`,  `total`) 
                VALUES ('$matricule', 'Octobre', '$scolarite_r_octobre', '$cantine_r_octobre', '$transport_r_octobre', '$dette_total_inscription', '$dette_total_eleve')");

                // Paye Octobre
                $totalScolariteOctobreVerse=$p_p_scolarite+$p_p_cantine+$p_p_transport;
                // $sql =  $con->query("INSERT INTO `m_paye_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`, `date_paiement`) 
                // VALUES ('$matricule', 'Octobre', '$p_p_scolarite', '$p_p_cantine', '$p_p_transport', '0', '$totalScolariteOctobreVerse', '$dateDuJour')");
                
                // $sql =  $con->query("INSERT INTO `m_paye_scolarite_mensuel_histo` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`, `date_paiement`) 
                // VALUES ('$matricule', 'Octobre', '$p_p_scolarite', '$p_p_cantine', '$p_p_transport', '0', '$totalScolariteOctobreVerse', '$dateDuJour')");
                
                $con->query("INSERT INTO `m_paye_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`, `date_paiement`, `mode_paiement`, `justificatif`) 
                VALUES ('$matricule', 'Octobre', '$p_p_scolarite', '$p_p_cantine', '$p_p_transport', '0', '$totalHisto', '$dateDuJour', ' ', ' ')");
                                    
                $con->query("INSERT INTO `m_paye_scolarite_mensuel_histo` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`, `date_paiement`, `mode_paiement`, `justificatif`) 
                VALUES ('$matricule', 'Octobre', '$p_p_scolarite', '$p_p_cantine', '$p_p_transport', '0', '$totalHisto', '$dateDuJour', ' ', ' ')");


            break;
            case 2:
                // A Payer trimestre 1 ref
                $t_frais_trimestriel_a_payer=0;
                $t_frais_trimestriel_a_payer=$fraisScolariteApayer+$fraisCantineApayer+$fraisTransportApayer;
                $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_trimestriel_ref` (`matricule`, `trimestre`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
                VALUES ('$matricule', 'Trimestre 1', 'Octobre', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$t_frais_trimestriel_a_payer')");
                
                // A payer Trimestre 1
                $scolarite_r_t1=$fraisScolariteApayer-$p_p_scolarite;
                $cantine_r_t1=$fraisCantineApayer-$p_p_cantine;
                $transport_r_t1=$fraisTransportApayer-$p_p_transport;
                $total_r_t1=$scolarite_r_t1+$cantine_r_t1+$transport_r_t1;

                $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_trimestriel` (`matricule`, `trimestre`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
                VALUES ('$matricule', 'Trimestre 1', 'Octobre', '$scolarite_r_t1', '$cantine_r_t1', '$transport_r_t1', '$dette_total_inscription', '$dette_total_eleve')");

                // Paye Trimestre 1 
                $totalScolariteTrimestreVerse=$p_p_scolarite+$p_p_cantine+$p_p_transport;
                // echo $p_p_scolarite.'</br>';
                // echo $p_p_cantine.'</br>';
                // echo $p_p_transport.'</br>';
                // echo $totalScolariteTrimestreVerse.'</br>';
                // die;
                $sql =  $con->query("INSERT INTO `m_paye_scolarite_trimestriel` (`matricule`, `trimestre`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
                VALUES ('$matricule', 'Trimestre 1', 'Octobre', '$p_p_scolarite', '$p_p_cantine', '$p_p_transport', '0', '$totalScolariteTrimestreVerse')");
        
            break;
            case 3:
                // A Payer annuel ref
                $t_frais_annuel_a_payer=0;
                $t_frais_annuel_a_payer=$fraisScolariteApayer+$fraisCantineApayer+$fraisTransportApayer;
                $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_annuel_ref` (`matricule`, `annee`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
                VALUES ('$matricule', '2022-2023', 'Octobre', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$t_frais_annuel_a_payer')");
                
                // A payer Annuel
                $scolarite_r_an=$fraisScolariteApayer-$p_p_scolarite;
                $cantine_r_an=$fraisCantineApayer-$p_p_cantine;
                $transport_r_an=$fraisTransportApayer-$p_p_transport;
                $total_r_an=$scolarite_r_an+$cantine_r_an+$transport_r_an;

                $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_annuel` (`matricule`, `annee`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
                VALUES ('$matricule', '2022-2023', 'Octobre', '$scolarite_r_an', '$cantine_r_an', '$transport_r_an', '$total_r_an')");

                // Paye Trimestre 1 
                $totalScolariteAnnuelVerse=$p_p_scolarite+$p_p_cantine+$p_p_transport;
                $sql =  $con->query("INSERT INTO `m_paye_scolarite_annuel` (`matricule`, `anneeScolaire`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
                VALUES ('$matricule', '2022-2023', 'Octobre', '$p_p_scolarite', '$p_p_cantine', '$p_p_transport', '$totalScolariteAnnuelVerse')");
            break;

            }


//             // Dette inscription
//             $sql =  $con->query("DELETE FROM `dettes_inscription` WHERE matricule='$matricule'");
            
//             $dette_droit_inscription=$droit_inscription-$p_p_droit_inscription;
//             $dette_tenue=$tenue-$p_p_tenue;
//             $dette_infirmerie=$infirmerie-$p_p_infirmerie;

// //             echo $dette_droit_inscription.'</br>';
// //             echo $dette_tenue.'</br>';
// //             echo $dette_infirmerie.'</br>';

//             $dette_total_inscription=$dette_droit_inscription+$dette_tenue+$dette_infirmerie;

//             $sql =  $con->query("INSERT INTO `dettes_inscription` (`matricule`, `frais_inscription`, `tenue`, `infirmerie`, `total`) 
//             VALUES ('$matricule', '$dette_droit_inscription', '$dette_tenue', '$dette_infirmerie', '$dette_total_inscription')");

//             // Dette scolarite
//             $sql =  $con->query("DELETE FROM `dettes_scolarite` WHERE matricule='$matricule'");
//             $dette_scolarite=$fraisScolariteApayer-$p_p_scolarite;
//             $dette_cantine=$fraisCantineApayer-$p_p_cantine;
//             $dette_transport=$fraisTransportApayer-$p_p_transport;
//             $dette_total_scolarite=$dette_scolarite+$dette_cantine+$dette_transport;
//             $sql =  $con->query("INSERT INTO `dettes_scolarite` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
//             VALUES ('$matricule', 'Octobre', '$dette_scolarite', '$dette_cantine', '$dette_transport', '$dette_total_scolarite')");

    }
// die;


// Persitance des frais de scolarite pour les mois restant de l'annee (Hors paiement inscription)
    switch ($frequencePaiements) {
        case 1:
            $totalScolariteMensuel=$fraisScolariteApayer+$fraisCantineApayer+$fraisTransportApayer;
            // Scolarite a payer

            // Novembre
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`,  `reliquat`, `total`) 
        VALUES ('$matricule', 'Novembre', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");
        // Decembre
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Decembre', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");
        // Janvier
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Janvier', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");
        // Fevrier
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Fevrier', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");
        // Mars
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Mars', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");
        // Avril 
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Avril', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");
        // Mai
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Mai', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");
        
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_sf` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`,  `reliquat`, `total`) 
        VALUES ('$matricule', 'Novembre', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");
        // Decembre
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_sf` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Decembre', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");
        // Janvier
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_sf` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Janvier', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");
        // Fevrier
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_sf` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Fevrier', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");
        // Mars
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_sf` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Mars', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");
        // Avril 
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_sf` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Avril', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");
        // Mai
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_sf` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Mai', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");


            // // REF 
            // // Octobre
            // $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
            // VALUES ('$matricule', 'Octobre', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteMensuel')");

        // Novembre
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`,  `reliquat`, `total`) 
        VALUES ('$matricule', 'Octobre', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");
        // Decembre
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`,  `reliquat`, `total`) 
        VALUES ('$matricule', 'Novembre', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");
        // Decembre
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Decembre', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");
        // Janvier
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Janvier', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");
        // Fevrier
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Fevrier', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");
        // Mars
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Mars', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");
        // Avril 
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Avril', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");
        // Mai
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Mai', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '0', '$totalScolariteMensuel')");


       
        break;
        case 2 : 
            $totalScolariteTrimestriel=$fraisScolariteApayer+$fraisCantineApayer+$fraisTransportApayer;

            // Trimestre 2
            $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_trimestriel` (`matricule`, `trimestre`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
            VALUES ('$matricule', 'Trimestre 2', 'Janvier', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer','', '$totalScolariteTrimestriel')");

            // Trimestre 3
            $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_trimestriel` (`matricule`, `trimestre`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`) 
            VALUES ('$matricule', 'Trimestre 3', 'Avril', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '', '$totalScolariteTrimestriel')");

            // Trimestre 2
            $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_trimestriel_ref` (`matricule`, `trimestre`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
            VALUES ('$matricule', 'Trimestre 2', 'Janvier', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteTrimestriel')");

            // Trimestre 3
            $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_trimestriel_ref` (`matricule`, `trimestre`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
            VALUES ('$matricule', 'Trimestre 3', 'Avril', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteTrimestriel')");

            // // Scolarite payée
            // $totalScolariteTrimestreVerse=$fraisScolariteVerse+$fraisCantineVerse+$fraisTransportVerse;
            
            // $sql =  $con->query("INSERT INTO `m_paye_scolarite_trimestriel` (`matricule`, `trimestre`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
            // VALUES ('$matricule', 'Trimestre 1', 'Octobre', '$fraisScolariteVerse', '$fraisCantineVerse', '$fraisTransportVerse', '$totalScolariteTrimestreVerse')");

        break;
        case 3 :  
        $totalScolariteAnnuelVerse=$fraisScolariteVerse+$fraisCantineVerse+$fraisTransportVerse;
        $sql =  $con->query("INSERT INTO `m_paye_scolarite_annuel` (`matricule`, `anneeScolaire`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', '2022-2023', 'Octobre', '$fraisScolariteVerse', '$fraisCantineVerse', '$fraisTransportVerse', '$totalScolariteAnnuelVerse')");
        break;

    }
    include('generer_documents_inscription.php');

//    // Generer les documents
//    if ($frequencePaiements == 1 || $frequencePaiements == 1 ) 
//    {
//        include('generer_documents_inscription.php');
//    }
//    if ($frequencePaiements == 3 ) 
//    {
//        include('generer_documents_inscription_p_a.php');
//    }

    // Envoyer le mail

    if (!empty($email))
    {
        include ('mail_confirmation_inscription.php');
        // // echo 'Yokal SMS !!';
        include('sms_confirmation_inscription.php');
    }
    else
    {
        include('sms_confirmation_inscription.php');
    }

    // Creation du compte du parent
    $mdpTempo='8a60bc108b21e3acc8400069b979d5dcc09b5bed8fca5f8af44eb08e6b3b907d';
    
    $verifDoublon = mysqli_query($con, "SELECT * FROM `usersParents` where email='$email'");
    
    if (mysqli_num_rows($verifDoublon ) > 0) 
    {
        $sql = mysqli_query($con, "UPDATE `usersParents` SET prenom='$prenomParent', nom='$nomParent', telephone='$telephone', password='$mdpTempo', date_c='$dateDuJour' WHERE email='$email'");
    }
    else
    {
        $sql = mysqli_query($con, "INSERT INTO `usersParents` (`prenom`, `nom`, `telephone`, `email`, `password`, `date_c`) 
        VALUES ('$prenomParent', '$nomParent', '$telephone', '$email', '$mdpTempo', '$dateDuJour')");
    }

    $_SESSION['errorMsg']=false;
    $_SESSION['successMsg']=true;
    $_SESSION['message'] ="Reinscription prise en compte avec succès ! ";
    header("Location: ../reinscription");
}


?>
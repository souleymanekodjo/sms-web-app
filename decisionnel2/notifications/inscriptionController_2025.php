<?php
include('../config/app_2024.php');

if (isset($_POST['validerInscription'])) {
// echo 'Go head !';die;
    print_r($_POST);
    die;
// Eleve
// $matricule= $_POST['matricule'];
    $prenomEleve = $_POST['prenomEleve'];
    $nomEleve= $_POST['nomEleve'];
    $dateN= $_POST['ddn'];
    $lieuN= $_POST['lieuN'];
    $localite= $_POST['localite'];
    $sexe= $_POST['genre'];
    $id_nouvelle_classe=$_POST['id_nouvelle_classe'];
    //get code_classe

    //$code_classe=$_POST['code_classe'];
    $eleve=$prenomEleve.' '.$nomEleve;

// nom de la classe
    $getClasseEleve= mysqli_query($con, "SELECT nom_classe, code_classe FROM `classes` WHERE idClasse='$id_nouvelle_classe'");

    while ($row = mysqli_fetch_array($getClasseEleve)) {

        $classe=$row['nom_classe'];
        $code_classe=$row['code_classe'];

    }


// Gerer photo eleve...

// Parent
    $prenomParent= $_POST['prenomParent'];
    $nomParent= $_POST['nomParent'];
    $telephone= '+221'.$_POST['telephone'];
    $email= $_POST['email'];
    $parent=$prenomParent.' '.$nomParent;

// Abonnements
    if ($_POST['transport'] && $_POST['zone'])
    {
        $transport= $_POST['transport'];
        $zone=$_POST['zone'];
    }


// Paiements
    $sql = $con->query("SELECT 
classes.idClasse,
classes.code_classe,
tarifs.frais_inscription,
tarifs.mensualite_octobre,
tarifs.mensualite_juillet,
tarifs.total
FROM tarifs INNER JOIN classes ON classes.code_classe = tarifs.code_classe WHERE classes.idClasse='$id_nouvelle_classe'");

    while ($row = $sql->fetch_assoc()) {
        $frais_inscription = $row['frais_inscription'];
        $frais_scolarite = $row['mensualite_octobre'];
        $total_verse = $row['total'];
    }

// transport
    if ($transport==1 && $zone)
    {
        $getTarifTransport = $con->query("SELECT * FROM tarifs_transport WHERE zone='$zone'");

        while ($row = $getTarifTransport->fetch_assoc()) {
            $frais_transport = $row['tarif'];
        }

    }

// Creation matricule
    $matricules24=[];

    $getMat24 = mysqli_query($con,"SELECT MAX(matricule) as mat  FROM `eleves25` where substring(matricule,1,2)=24 GROUP by matricule;");

    while ($row = mysqli_fetch_array($getMat24))
    {
        $matricules24[]=$row['mat'];
    }

    if (count($matricules24)>0)
    {
        // echo 'matricule 24 existe !';
        $lastMatricule=max($matricules24);
        $matricule=$lastMatricule+1;
        $matricule_parent=$matricule.'9';
    }
    else
    {
        // echo 'matricule 24 existe pas !';
        $matricule=24001;
    }

    echo '</br>******** Eleve *********</br></br>';
    echo 'Matricule: '.$matricule.'</br>';
    echo 'Prenom: '.$prenomEleve.'</br>';
    echo 'Nom : '.$nomEleve.'</br>';
    echo 'Date de Naissance: '.$dateN.'</br>';
    echo 'Localite : '.$localite.'</br>';
    echo 'Genre: '.$sexe.'</br>';
    echo 'Id nouvelle classe: '.$id_nouvelle_classe.'</br>';
// echo 'Code Classe: '.$code_classe.'</br>';

    echo '</br>******** Parents *********</br></br>';
    echo 'Prenom: '.$prenomParent.'</br>';
    echo 'Nom : '.$nomParent.'</br>';
    echo 'Telephone : '.$telephone.'</br>';
    echo 'Email : '.$email.'</br></br>';

    echo '</br>******** Abonnements *********</br></br>';
    echo 'Transport : '.$transport.'</br>';
    echo 'Zone : '.$zone.'</br></br>';

    echo '</br>******** Paiements *********</br></br>';
    echo 'Frais Inscription : '.$frais_inscription.'</br>';
    echo 'Scolarite : '.$frais_scolarite.'</br>';
    echo 'Total verse : '.$total_verse.'</br>';
    echo 'Frais Transport : '.$frais_transport.'</br>';



    // Update Student Information
    $updateStudentSQL = "UPDATE eleves25 SET prenomEleve='$prenomEleve', nomEleve='$nomEleve', dateNaissanceEleve='$dateN', lieuN='$lieuN', sexe='$sexe', anneeScolaire='2023-2024', idClasse='$id_nouvelle_classe', code_localite='$localite', eps='1' WHERE matricule='$matricule'";
    if (!$con->query($updateStudentSQL)) {
        die("Error updating student: " . $con->error);
    }



    // Update Parent Information
    $updateParentSQL = "UPDATE parents SET prenomParent='$prenomParent', nomParent='$nomEleve', telephone='$telephone', email='$email' WHERE matriculeEleve='$matricule'";
    if (!$con->query($updateParentSQL)) {
        die("Error updating parent: " . $con->error);
    }

    // echo 'Done' ; die;
    // Persiste Paiements
    if ($paiement_integrale==1)
    {
        // Paiement Inscription

        // Frais inscription
        $getDetailsFi = mysqli_query($con, "SELECT * FROM `frais_inscription` WHERE id_classe='$id_nouvelle_classe'");

        while ($row = mysqli_fetch_array($getDetailsFi)) {
            $droit_inscription=$row['droit_inscription'];
            $pharmacie=$row['pharmacie'];
        }
        // scolarite

        $getScolarite = mysqli_query($con, "SELECT * FROM `frais_scolarite` WHERE id_classe='$id_nouvelle_classe'");

        while ($row = mysqli_fetch_array($getScolarite)) {
            $frais_scolarite=$row['tarif'];
        }
        $frais_scolarite_a_verser=$frais_scolarite * 2;
        // Montant a payer
        $sql =  $con->query("DELETE FROM `m_a_payer_inscription` WHERE matricule='$matricule'");
        $sql =  $con->query("INSERT INTO `m_a_payer_inscription` (`matricule`, `droit_inscription`, `pharmacie`, `scolarite`, `tenue`, `repro`, `total`) 
        VALUES ('$matricule', '$droit_inscription', '$pharmacie', '$frais_scolarite_a_verser', '$p_i_tenue', '$p_i_repro', '$totalApayer')");

        // Montants paye
        $total_inscription=$p_i_inscription;
        // Recuperation des inscriptions detaillés

        $sql =  $con->query("DELETE FROM `m_paye_inscription` WHERE matricule='$matricule'");
        $sql =  $con->query("INSERT INTO `m_paye_inscription` (`matricule`, `droit_inscription`, `pharmacie`, `scolarite`, `tenue`, `repro`, `total`, `date_paiement`) 
        VALUES ('$matricule', '$droit_inscription', '$pharmacie', '$frais_scolarite_a_verser', '$p_i_tenue', '$p_i_repro', '$totalApayer', '$date_saisie')");

        // Reference
        $sql =  $con->query("DELETE FROM `m_paye_inscription_ref` WHERE matricule='$matricule'");
        $sql =  $con->query("INSERT INTO `m_paye_inscription_ref` (`matricule`, `droit_inscription`, `pharmacie`, `scolarite`, `tenue`, `repro`, `total`, `date_paiement`) 
        VALUES ('$matricule', '$droit_inscription', '$pharmacie', '$frais_scolarite_a_verser', '$p_i_tenue', '$p_i_repro', '$totalApayer', '$date_saisie')");

        // Paiments Scolarite
        // Nettoyer les montants a payer pour le matricule en cours
        $sql =  $con->query("DELETE FROM `m_a_payer_scolarite_mensuel` WHERE matricule='$matricule'");
        $sql =  $con->query("DELETE FROM `m_a_payer_scolarite_mensuel_ref` WHERE matricule='$matricule'");

        // Octobre
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Octobre', '0', '0', '0')");
        // Novembre
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Novembre', '$frais_scolarite', '0', '$frais_scolarite')");
        // Decembre
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Decembre', '$frais_scolarite', '0', '$frais_scolarite')");
        // Janvier
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Janvier', '$frais_scolarite', '0', '$frais_scolarite')");
        // Fevrier
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Fevrier', '$frais_scolarite', '0', '$frais_scolarite')");
        // Mars
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Mars', '$frais_scolarite', '0', '$frais_scolarite')");
        // Avril
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Avril', '$frais_scolarite', '0', '$frais_scolarite')");
        // Mai
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Mai', '$frais_scolarite', '0', '$frais_scolarite')");
        // Juin
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Juin', '$frais_scolarite', '0', '$frais_scolarite')");
        // Juillet
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Juillet', '0', '0', '0')");


        // A payer #REF
        // Octobre
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Octobre', '$frais_scolarite', '0', '$frais_scolarite')");
        // Novembre
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Novembre', '$frais_scolarite', '0', '$frais_scolarite')");
        // Decembre
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Decembre', '$frais_scolarite', '0', '$frais_scolarite')");
        // Janvier
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Janvier', '$frais_scolarite', '0', '$frais_scolarite')");
        // Fevrier
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Fevrier', '$frais_scolarite', '0', '$frais_scolarite')");
        // Mars
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Mars', '$frais_scolarite', '0', '$frais_scolarite')");
        // Avril
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Avril', '$frais_scolarite', '0', '$frais_scolarite')");
        // Mai
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Mai', '$frais_scolarite', '0', '$frais_scolarite')");
        // Juin
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Juin', '$frais_scolarite', '0', '$frais_scolarite')");
        // Juillet
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Juillet', '$frais_scolarite', '0', '$frais_scolarite')");

        // Paiement scolarite
        // Juillet
        $sql =  $con->query("INSERT INTO `m_paye_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`, `date_paiement`, `mode_paiement`, `justificatif`) 
        VALUES ('$matricule', 'Juillet', '$frais_scolarite', '0', '$frais_scolarite', '$dateDuJour', 'Espece', ' ')");
        // Octobre
        $sql =  $con->query("INSERT INTO `m_paye_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`, `date_paiement`, `mode_paiement`, `justificatif`) 
        VALUES ('$matricule', 'Octobre', '$frais_scolarite', '0', '$frais_scolarite', '$dateDuJour', 'Espece', ' ')");

        // Histo
        // Juillet
        $sql =  $con->query("INSERT INTO `m_paye_scolarite_mensuel_histo` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`, `date_paiement`, `mode_paiement`, `justificatif`) 
        VALUES ('$matricule', 'Juillet', '$frais_scolarite', '0', '$frais_scolarite', '$dateDuJour', 'Espece', ' ')");
        // Octobre
        $sql =  $con->query("INSERT INTO `m_paye_scolarite_mensuel_histo` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`, `date_paiement`, `mode_paiement`, `justificatif`) 
        VALUES ('$matricule', 'Octobre', '$frais_scolarite', '0', '$frais_scolarite', '$dateDuJour', 'Espece', ' ')");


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

        // Paiments Scolarite
        // Nettoyer les montants a payer pour le matricule en cours
        $sql =  $con->query("DELETE FROM `m_a_payer_scolarite_mensuel` WHERE matricule='$matricule'");
        $sql =  $con->query("DELETE FROM `m_a_payer_scolarite_trimestriel` WHERE matricule='$matricule'");
        $sql =  $con->query("DELETE FROM `m_a_payer_scolarite_annuel` WHERE matricule='$matricule'");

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
                $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
                VALUES ('$matricule', 'Octobre', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$t_frais_mensuel_a_payer')");

                // A payer Octobre
                $scolarite_r_octobre=$fraisScolariteApayer-$p_p_scolarite;
                $cantine_r_octobre=$fraisCantineApayer-$p_p_cantine;
                $transport_r_octobre=$fraisTransportApayer-$p_p_transport;
                $total_r_octobre=$scolarite_r_octobre+$cantine_r_octobre+$transport_r_octobre;

                $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`,  `total`) 
                VALUES ('$matricule', 'Octobre', '$scolarite_r_octobre', '$cantine_r_octobre', '$transport_r_octobre', '$dette_total_inscription', '$dette_total_eleve')");

                // Paye Octobre
                $totalScolariteOctobreVerse=$p_p_scolarite+$p_p_cantine+$p_p_transport;
                $sql =  $con->query("INSERT INTO `m_paye_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`, `date_paiement`) 
                VALUES ('$matricule', 'Octobre', '$p_p_scolarite', '$p_p_cantine', '$p_p_transport', '0', '$totalScolariteOctobreVerse', '$dateDuJour')");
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
                $sql =  $con->query("INSERT INTO `m_paye_scolarite_trimestriel` (`matricule`, `trimestre`, `mois`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`, `date_paiement`) 
                VALUES ('$matricule', 'Trimestre 1', 'Octobre', '$p_p_scolarite', '$p_p_cantine', '$p_p_transport', '0', '$totalScolariteTrimestreVerse', '$dateDuJour')");

                break;
            case 3:
                // A Payer annuel ref
                $t_frais_annuel_a_payer=0;
                $t_frais_annuel_a_payer=$fraisScolariteApayer+$fraisCantineApayer+$fraisTransportApayer;
                $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_annuel_ref` (`matricule`, `annee`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
                VALUES ('$matricule', '2023-2024', 'Octobre', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$t_frais_annuel_a_payer')");

                // A payer Annuel
                $scolarite_r_an=$fraisScolariteApayer-$p_p_scolarite;
                $cantine_r_an=$fraisCantineApayer-$p_p_cantine;
                $transport_r_an=$fraisTransportApayer-$p_p_transport;
                $total_r_an=$scolarite_r_an+$cantine_r_an+$transport_r_an;

                $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_annuel` (`matricule`, `annee`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
                VALUES ('$matricule', '2023-2024', 'Octobre', '$scolarite_r_an', '$cantine_r_an', '$transport_r_an', '$total_r_an')");

                // Paye Trimestre 1
                $totalScolariteAnnuelVerse=$p_p_scolarite+$p_p_cantine+$p_p_transport;
                $sql =  $con->query("INSERT INTO `m_paye_scolarite_annuel` (`matricule`, `anneeScolaire`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
                VALUES ('$matricule', '2023-2024', 'Octobre', '$p_p_scolarite', '$p_p_cantine', '$p_p_transport', '$totalScolariteAnnuelVerse')");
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

    // echo 'Done !';
    // die;
    include('generer_documents_inscription_2024.php');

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

        include('sms_confirmation_inscription.php');
    }
    else
    {
        include('sms_confirmation_inscription.php');
    }

    // Creation du compte du parent
    $mdpTempo='8a60bc108b21e3acc8400069b979d5dcc09b5bed8fca5f8af44eb08e6b3b907d';

    $verifDoublon = mysqli_query($con, "SELECT * FROM `usersParents` where email='$email'");

    if (mysqli_num_rows($verifDoublon) > 0)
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
    header("Location: ../reinscription_2024");
}


?>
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
$telephone= $_POST['telephone'];
$email= $_POST['email'];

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
$paiement_integrale=$_POST['paiement_integrale'];
$frequencePaiements = $_POST['frequencePaiements'];
$fraisInscriptionApayer=$_POST['fraisInscriptionApayer'];
$fraisScolariteApayer=$_POST['fraisScolariteApayer'];
$fraisCantineApayer=$_POST['fraisCantineApayer'];
$fraisTransportApayer=$_POST['fraisTransportApayer'];
$fraisServiceApayer=$_POST['fraisService'];
$totalApayer=$_POST['totalApayer'];
$fraisInscriptionVerse=$_POST['fraisInscriptionVerse'];
$fraisScolariteVerse=$_POST['fraisScolariteVerse'];
$fraisCantineVerse=$_POST['fraisCantineVerse'];
$fraisTransportVerse=$_POST['fraisTransportVerse'];
$totalVerse=$_POST['totalVerse'];


// $resteApayer=$_POST['resteApayer'];

// paiements partiels
$montant_inscription_verse=$_POST['montant_inscription_verse'];
$montant_scolarite_verse=$_POST['montant_scolarite_verse'];
$montant_cantine_verse=$_POST['montant_cantine_verse'];
$montant_transport_verse=$_POST['montant_transport_verse'];
$montant_total_verse=$_POST['montant_total_verse'];
$reste_a_payer=$_POST['reste_a_payer'];
$fraisServiceVerse=$_POST['fraisServiceVerse'];



if (empty($fraisCantineApayer)) $fraisCantineApayer=0;
if (empty($fraisTransportApayer)) $fraisTransportApayer=0;
if (empty($fraisCantineVerse)) $fraisCantineVerse=0;
if (empty($fraisTransportVerse)) $fraisTransportVerse=0;

// echo '</br> Paiements :</br>';
// echo 'Reduction: '.$reduction.'</br>';
// echo 'Frequence: '.$frequencePaiements.'</br>';
// echo 'Frais Inscription a payer : '.$fraisInscriptionApayer.'</br>';
// echo 'Frais de scolarite a payer : '.$fraisScolariteApayer.'</br>';
// echo 'Frais de Cantine a payer : '.$fraisCantineApayer.'</br>';
// echo 'Frais de Transport a payer : '.$fraisTransportApayer.'</br>';
// echo 'Frais de Service a payer : '.$fraisService.'</br>';

// echo 'Total a payer : '.$totalApayer.'</br>';
// echo '</br>Paiement Integrale ou Partiel</br>';
// echo '</br>Paiement Integrale</br>';
// echo 'Frais inscription verse : '.$fraisInscriptionVerse.'</br>';
// echo 'Frais Scolarite verse : '.$fraisScolariteVerse.'</br>';
// echo 'Frais Cantine verse: '.$fraisCantineVerse.'</br>';
// echo 'Frais Transport verse : '.$fraisTransportVerse.'</br>';
// echo 'Frais Service verse: '.$fraisServiceVerse.'</br>';
// echo 'Montant Total verse : '.$totalVerse.'</br>';

// echo 'Paiement integrale ? : '.$paiement_integrale.'</br>';
// echo 'M Inscriptipn Verse : '.$montant_inscription_verse.'</br>';
// echo 'M Scolarite Verse: '.$montant_scolarite_verse.'</br>';
// echo 'M Cantine Verse : '.$montant_cantine_verse.'</br>';
// echo 'M Transport Verse : '.$montant_transport_verse.'</br>';
// echo 'M Total Verse : '.$montant_total_verse.'</br>';
// echo 'M total Restant : '.$reste_a_payer.'</br>';

// die;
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

// Persiste Paiements
// Montant a payer inscription
$sql =  $con->query("DELETE FROM `m_a_payer_inscription` WHERE matricule='$matricule'");
$sql =  $con->query("INSERT INTO `m_a_payer_inscription` (`matricule`, `frequence_paiement`, `frais_inscription`, `scolarite`, `cantine`, `transport`, `frais_service`, `total`) 
VALUES ('$matricule', '$frequencePaiements', '$fraisInscriptionApayer', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$fraisServiceApayer', '$totalApayer')");

// Montant paye inscription
$total_inscription=$fraisInscriptionVerse+$fraisServiceApayer;

// echo $fraisServiceApayer.'</br>';
// echo $total_inscription;die;
$sql =  $con->query("DELETE FROM `m_paye_inscription` WHERE matricule='$matricule'");
$sql =  $con->query("INSERT INTO `m_paye_inscription` (`matricule`, `frequence_paiement`, `frais_inscription`, `frais_service`, `total`) 
VALUES ('$matricule', '$frequencePaiements', '$fraisInscriptionVerse', '$fraisServiceApayer', '$total_inscription')");     

$sql =  $con->query("DELETE FROM `m_ref_paye_inscription` WHERE matricule='$matricule'");
$totalVerserInscription=$fraisInscriptionVerse+$fraisScolariteVerse+$fraisCantineVerse+$fraisTransportVerse+$fraisServiceApayer;
$sql =  $con->query("INSERT INTO `m_ref_paye_inscription` (`matricule`, `frais_inscription`,`scolarite`, `cantine`, `transport`, `frais_service`, `total`) 
VALUES ('$matricule', '$fraisInscriptionVerse','$fraisScolariteVerse','$fraisCantineVerse', '$fraisTransportVerse', '$fraisServiceApayer', '$totalVerserInscription')");     


// Paiement Scolarite a l'inscription
// die;
// Montant a Payer scolarite
// $sql =  $con->query("DELETE FROM `m_a_payer_scolarite` WHERE matricule='$matricule'");
// $totalScolariteMensuel=$fraisScolariteApayer+$fraisCantineApayer+$fraisTransportApayer;
// // Janvier
// $sql =  $con->query("INSERT INTO `m_a_payer_scolarite` (`matricule`, `frequence`, `scolarite`, `cantine`, `transport`, `total`) 
// VALUES ('$matricule', '$frequencePaiements', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteMensuel')");
// // Janvier

// Nettoyer les montants a payer pour le matricule en cours
$sql =  $con->query("DELETE FROM `m_a_payer_scolarite_mensuel` WHERE matricule='$matricule'");
$sql =  $con->query("DELETE FROM `m_a_payer_scolarite_trimestriel` WHERE matricule='$matricule'");
$sql =  $con->query("DELETE FROM `m_a_payer_scolarite_annuel` WHERE matricule='$matricule'");

switch ($frequencePaiements) {
    case 1:
        $totalScolariteMensuel=$fraisScolariteApayer+$fraisCantineApayer+$fraisTransportApayer;
        // Scolarite a payer

        // Novembre
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Novembre', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteMensuel')");
        // Decembre
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Decembre', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteMensuel')");
        // Janvier
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Janvier', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteMensuel')");
        // Fevrier
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Fevrier', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteMensuel')");
        // Mars
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Mars', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteMensuel')");
        // Avril 
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Avril', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteMensuel')");
        // Mai
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Mai', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteMensuel')");
        // Juin
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Juin', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteMensuel')");
        // Juillet
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Juillet', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteMensuel')");

        // REF 
         // Octobre
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Octobre', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteMensuel')");

        // Novembre
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Novembre', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteMensuel')");
        // Decembre
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Decembre', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteMensuel')");
        // Janvier
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Janvier', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteMensuel')");
        // Fevrier
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Fevrier', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteMensuel')");
        // Mars
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Mars', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteMensuel')");
        // Avril 
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Avril', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteMensuel')");
        // Mai
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Mai', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteMensuel')");
        // Juin
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Juin', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteMensuel')");
        // Juillet
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Juillet', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteMensuel')");

        // Scolarite payée
        $totalScolariteMensuelVerse=$fraisScolariteVerse+$fraisCantineVerse+$fraisTransportVerse+$totalScolariteMensuelVerse;
        $sql =  $con->query("INSERT INTO `m_paye_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Octobre', '$fraisScolariteVerse', '$fraisCantineVerse', '$fraisTransportVerse', '$totalScolariteMensuelVerse')");

        // Calculer restant a payer pour octobre
        $fraisScolariteOctobreApayer=$fraisScolariteApayer-$fraisScolariteVerse;
        $fraisCantineOctobreApayer=$fraisCantineApayer-$fraisCantineVerse;
        $fraisTransportOctobreApayer=$fraisTransportApayer-$fraisTransportVerse;
        $totalRestantOctobre=$fraisScolariteOctobreApayer+$fraisCantineOctobreApayer+$fraisTransportOctobreApayer;

        // Octobre
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Octobre', '$fraisScolariteOctobreApayer', '$fraisCantineOctobreApayer', '$fraisTransportOctobreApayer', '$totalRestantOctobre')");

    break;
    case 2 : 
        $totalScolariteTrimestriel=$fraisScolariteApayer+$fraisCantineApayer+$fraisTransportApayer;
        // Trimestre 1
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_trimestriel` (`matricule`, `trimestre`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Trimestre 1', 'Octobre', '0', '0', '0', '0')");

        // Trimestre 2
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_trimestriel` (`matricule`, `trimestre`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Trimestre 2', 'Janvier', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteTrimestriel')");

        // Trimestre 3
        $sql =  $con->query("INSERT INTO `m_a_payer_scolarite_trimestriel` (`matricule`, `trimestre`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Trimestre 3', 'Avril', '$fraisScolariteApayer', '$fraisCantineApayer', '$fraisTransportApayer', '$totalScolariteTrimestriel')");

        // Scolarite payée
        $totalScolariteTrimestreVerse=$fraisScolariteVerse+$fraisCantineVerse+$fraisTransportVerse;
        
        $sql =  $con->query("INSERT INTO `m_paye_scolarite_trimestriel` (`matricule`, `trimestre`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
        VALUES ('$matricule', 'Trimestre 1', 'Octobre', '$fraisScolariteVerse', '$fraisCantineVerse', '$fraisTransportVerse', '$totalScolariteTrimestreVerse')");

    break;
    case 3 :  
    $totalScolariteAnnuelVerse=$fraisScolariteVerse+$fraisCantineVerse+$fraisTransportVerse;
    $sql =  $con->query("INSERT INTO `m_paye_scolarite_annuel` (`matricule`, `anneeScolaire`, `mois`, `scolarite`, `cantine`, `transport`, `total`) 
    VALUES ('$matricule', '2022-2023', 'Octobre', '$fraisScolariteVerse', '$fraisCantineVerse', '$fraisTransportVerse', '$totalScolariteAnnuelVerse')");
    break;

}

// Dettes...
if ($reste_a_payer > 0) 
{
    $dette_frais_inscription=$fraisInscriptionApayer-$fraisInscriptionVerse;
    $dette_frais_scolarite=$fraisScolariteApayer-$fraisScolariteVerse;
    $dette_frais_cantine=$fraisCantineApayer-$fraisCantineVerse;
    $dette_frais_transport=$fraisTransportApayer-$fraisTransportVerse;
    $dette_frais_service=$fraisServiceApayer-$fraisServiceVerse;


    $total_dette_inscription=$dette_frais_inscription+$dette_frais_scolarite+$dette_frais_cantine+$dette_frais_transport+$dette_frais_service;

    // Persister la dette
    $sql =  $con->query("DELETE FROM `dettes_inscription` WHERE matricule='$matricule'");
    $sql =  $con->query("INSERT INTO `dettes_inscription` (`matricule`, `frais_inscription`, `scolarite`, `cantine`, `transport`, `frais_service`, `total`) 
    VALUES ('$matricule', '$dette_frais_inscription', '$dette_frais_scolarite', '$dette_frais_cantine', '$dette_frais_transport', '$dette_frais_service' , '$total_dette_inscription')");
    
}

// echo 'done !';die;

// Generer la quittance
include ('generer_quittance.php');

// Generer l'echeancier
include ('generer_echeancier.php');

// Generer le certificat de scolarite

// Envoyer le mail
// include ('mail_confirmation_inscription.php');


echo 'done !';
}


?>
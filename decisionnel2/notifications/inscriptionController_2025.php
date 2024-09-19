<?php
include('../config/app_2024.php');

if (isset($_POST['validerInscription'])) {
    try {
// echo 'Go head !';die;
//    print_r($_POST);
//    die;
// Eleve
// $matricule= $_POST['matricule'];
        $prenomEleve = $_POST['prenomEleve'];
        $nomEleve = $_POST['nomEleve'];
        $dateN = $_POST['ddn'];
        $lieuN = $_POST['lieuN'];
        $localite = $_POST['localite'];
        $sexe = $_POST['genre'];
        $id_nouvelle_classe = $_POST['id_nouvelle_classe'];
        //get code_classe

        //$code_classe=$_POST['code_classe'];
        $eleve = $prenomEleve . ' ' . $nomEleve;

// nom de la classe
        $getClasseEleve = mysqli_query($con, "SELECT nom_classe, code_classe FROM `classes` WHERE idClasse='$id_nouvelle_classe'");

        while ($row = mysqli_fetch_array($getClasseEleve)) {

            $classe = $row['nom_classe'];
            $code_classe = $row['code_classe'];

        }


// Gerer photo eleve...

// Parent
        $prenomParent = $_POST['prenomParent'];
        $nomParent = $_POST['nomParent'];
        $telephone = '+221' . $_POST['telephone'];
        $email = $_POST['email'];
        $parent = $prenomParent . ' ' . $nomParent;

// Abonnements
        if (isset($_POST['transport'])
            && isset($_POST['zone'])) {
            $transport = $_POST['transport'];
            $zone = $_POST['zone'];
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
        if (isset($_POST['$transport']) && isset($_POST['zone'])) {
            $transport = $_POST['transport'];
            $zone = $_POST['zone'];

            if ($transport == 1 && $zone) {
                $getTarifTransport = $con->query("SELECT * FROM tarifs_transport WHERE zone='$zone'");

                while ($row = $getTarifTransport->fetch_assoc()) {
                    $frais_transport = $row['tarif'];
                }

            } else {
                $frais_transport = 0;
            }
        } else {
            $frais_transport = 0;
        }
// Creation matricule
        $matricules24 = [];
        $getMat24 = mysqli_query($con, "SELECT MAX(matricule) as mat  FROM `eleves25` where substring(matricule,1,2)=24 GROUP by matricule;");

        while ($row = mysqli_fetch_array($getMat24)) {
            $matricules24[] = $row['mat'];
        }

        if (count($matricules24) > 0) {
            // echo 'matricule 24 existe !';
            $lastMatricule = max($matricules24);
            $matricule = $lastMatricule + 1;
            $matricule_parent = $matricule . '9';
        } else {
            // echo 'matricule 24 existe pas !';
            $matricule = 24001;
            echo "New Matricule 24 : " . $matricule;

        }

        echo '</br>******** Eleve *********</br></br>';
        echo 'Matricule: ' . $matricule . '</br>';
        echo 'Prenom: ' . $prenomEleve . '</br>';
        echo 'Nom : ' . $nomEleve . '</br>';
        echo 'Date de Naissance: ' . $dateN . '</br>';
        echo 'Localite : ' . $localite . '</br>';
        echo 'Genre: ' . $sexe . '</br>';
        echo 'Id nouvelle classe: ' . $id_nouvelle_classe . '</br>';
// echo 'Code Classe: '.$code_classe.'</br>';

        echo '</br>******** Parents *********</br></br>';
        echo 'Prenom: ' . $prenomParent . '</br>';
        echo 'Nom : ' . $nomParent . '</br>';
        echo 'Telephone : ' . $telephone . '</br>';
        echo 'Email : ' . $email . '</br></br>';

        echo '</br>******** Abonnements *********</br></br>';
        if (isset($transport) && isset($zone)) {
            echo 'Transport : ' . $transport . '</br>';
            echo 'Zone : ' . $zone . '</br></br>';
        }

        echo '</br>******** Paiements *********</br></br>';
        echo 'Frais Inscription : ' . $frais_inscription . '</br>';
        echo 'Scolarite : ' . $frais_scolarite . '</br>';
        echo 'Total verse : ' . $total_verse . '</br>';
        echo 'Frais Transport : ' . $frais_transport . '</br>';


        // Update Student Information

//        $updateStudentSQL = "UPDATE eleves25 SET prenomEleve='$prenomEleve', nomEleve='$nomEleve', dateNaissanceEleve='$dateN', lieuN='$lieuN', sexe='$sexe', anneeScolaire='2024-2025', idClasse='$id_nouvelle_classe', code_localite='$localite', eps='1' WHERE matricule='$matricule'";
//        if (!$con->query($updateStudentSQL)) {
//            die("Error updating student: " . $con->error);
//        }
        //// Insert Student Information
        $insertStudentSQL = "INSERT INTO eleves25 (matricule, prenomEleve, nomEleve, dateNaissanceEleve, lieuN, sexe, anneeScolaire, idClasse, code_localite) VALUES ('$matricule', '$prenomEleve', '$nomEleve', '$dateN', '$lieuN', '$sexe', '2024-2025', '$id_nouvelle_classe', '$localite')";
        if (!$con->query($insertStudentSQL)) {
            throw new Exception("Error inserting student: " . $con->error);
        }

//        // Update Parent Information
//        $updateParentSQL = "UPDATE parents SET prenomParent='$prenomParent', nomParent='$nomEleve', telephone='$telephone', email='$email' WHERE matriculeEleve='$matricule'";
//        if (!$con->query($updateParentSQL)) {
//            die("Error updating parent: " . $con->error);
//        }

            // Insert Parent Information
        $insertParentSQL = "INSERT INTO parents (matriculeEleve, prenomParent, nomParent, telephone, email) VALUES ('$matricule', '$prenomParent', '$nomParent', '$telephone', '$email')";
        if (!$con->query($insertParentSQL)) {
            throw new Exception("Error inserting parent: " . $con->error);
        }


        // echo 'Done' ; die;
        // Persiste Paiements
        //integrale

        // Paiement Inscription

        // Frais inscription
        //$getDetailsFi = mysqli_query($con, "SELECT * FROM `frais_inscription` WHERE id_classe='$id_nouvelle_classe'");

//        while ($row = mysqli_fetch_array($getDetailsFi)) {
//            $droit_inscription=$row['droit_inscription'];
//            $pharmacie=$row['pharmacie'];
//        }
        // scolarite
//        $getScolarite = mysqli_query($con, "SELECT * FROM `frais_scolarite` WHERE id_classe='$id_nouvelle_classe'");

//        while ($row = mysqli_fetch_array($getScolarite)) {
//            $frais_scolarite=$row['tarif'];
//        }

        $frais_scolarite_a_verser = $frais_scolarite * 2;
        // Montant a payer
        // montant a payer : matricule , frais_inscription , scolarite
        $sql = $con->query("DELETE FROM `m_a_payer_inscription` WHERE matricule='$matricule'");
        $sql = $con->query("INSERT INTO `m_a_payer_inscription` (`matricule`, `$frais_inscription`, `scolarite`, `total`) 
        VALUES ('$matricule', '$frais_inscription', '$frais_scolarite', '$total_verse')");

        // Montants paye
        $total_inscription = $total_verse;

        // Recuperation des inscriptions detaillés
        $sql = $con->query("DELETE FROM `m_paye_inscription` WHERE matricule='$matricule'");
        $sql = $con->query("INSERT INTO `m_paye_inscription` (`matricule`, `frais_inscription`, `scolarite`,  `total`, `date_paiement`) 
        VALUES ('$matricule', '$frais_inscription', '$frais_scolarite',  '$total_verse', '$date_saisie')");

        // Reference
        $sql = $con->query("DELETE FROM `m_paye_inscription_ref` WHERE matricule='$matricule'");
        $sql = $con->query("INSERT INTO `m_paye_inscription_ref` (`matricule`, `droit_inscription`, `scolarite`, `total`, `date_paiement`) 
        VALUES ('$matricule', '$frais_inscription', '$frais_scolarite',$total_verse', '$date_saisie')");

        // Paiments Scolarite
        // Nettoyer les montants a payer pour le matricule en cours
        $sql = $con->query("DELETE FROM `m_a_payer_scolarite_mensuel` WHERE matricule='$matricule'");
        $sql = $con->query("DELETE FROM `m_a_payer_scolarite_mensuel_ref` WHERE matricule='$matricule'");

        // Octobre
        $sql = $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Octobre', '0', '0', '0')");
        // Novembre
        $sql = $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Novembre', '$frais_scolarite', '0', '$frais_scolarite')");
        // Decembre
        $sql = $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Decembre', '$frais_scolarite', '0', '$frais_scolarite')");
        // Janvier
        $sql = $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Janvier', '$frais_scolarite', '0', '$frais_scolarite')");
        // Fevrier
        $sql = $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Fevrier', '$frais_scolarite', '0', '$frais_scolarite')");
        // Mars
        $sql = $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Mars', '$frais_scolarite', '0', '$frais_scolarite')");
        // Avril
        $sql = $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Avril', '$frais_scolarite', '0', '$frais_scolarite')");
        // Mai
        $sql = $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Mai', '$frais_scolarite', '0', '$frais_scolarite')");
        // Juin
        $sql = $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Juin', '$frais_scolarite', '0', '$frais_scolarite')");
        // Juillet
        $sql = $con->query("INSERT INTO `m_a_payer_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Juillet', '0', '0', '0')");


        // A payer #REF
        // Octobre
        $sql = $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Octobre', '$frais_scolarite', '0', '$frais_scolarite')");
        // Novembre
        $sql = $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Novembre', '$frais_scolarite', '0', '$frais_scolarite')");
        // Decembre
        $sql = $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Decembre', '$frais_scolarite', '0', '$frais_scolarite')");
        // Janvier
        $sql = $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Janvier', '$frais_scolarite', '0', '$frais_scolarite')");
        // Fevrier
        $sql = $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Fevrier', '$frais_scolarite', '0', '$frais_scolarite')");
        // Mars
        $sql = $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Mars', '$frais_scolarite', '0', '$frais_scolarite')");
        // Avril
        $sql = $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Avril', '$frais_scolarite', '0', '$frais_scolarite')");
        // Mai
        $sql = $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Mai', '$frais_scolarite', '0', '$frais_scolarite')");
        // Juin
        $sql = $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Juin', '$frais_scolarite', '0', '$frais_scolarite')");
        // Juillet
        $sql = $con->query("INSERT INTO `m_a_payer_scolarite_mensuel_ref` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`) 
        VALUES ('$matricule', 'Juillet', '$frais_scolarite', '0', '$frais_scolarite')");

        // Paiement scolarite
        // Juillet
        $sql = $con->query("INSERT INTO `m_paye_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`, `date_paiement`, `mode_paiement`, `justificatif`) 
        VALUES ('$matricule', 'Juillet', '$frais_scolarite', '0', '$frais_scolarite', '$dateDuJour', 'Espece', ' ')");
        // Octobre
        $sql = $con->query("INSERT INTO `m_paye_scolarite_mensuel` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`, `date_paiement`, `mode_paiement`, `justificatif`) 
        VALUES ('$matricule', 'Octobre', '$frais_scolarite', '0', '$frais_scolarite', '$dateDuJour', 'Espece', ' ')");

        // Histo
        // Juillet
        $sql = $con->query("INSERT INTO `m_paye_scolarite_mensuel_histo` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`, `date_paiement`, `mode_paiement`, `justificatif`) 
        VALUES ('$matricule', 'Juillet', '$frais_scolarite', '0', '$frais_scolarite', '$dateDuJour', 'Espece', ' ')");
        // Octobre
        $sql = $con->query("INSERT INTO `m_paye_scolarite_mensuel_histo` (`matricule`, `mois`, `scolarite`, `reliquat`, `total`, `date_paiement`, `mode_paiement`, `justificatif`) 
        VALUES ('$matricule', 'Octobre', '$frais_scolarite', '0', '$frais_scolarite', '$dateDuJour', 'Espece', ' ')");


        // echo 'Done pour integrale !!!';


        //include('generer_documents_inscription_2024.php');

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

//    if (!empty($email))
//    {
//        include ('mail_confirmation_inscription.php');
//
//        include('sms_confirmation_inscription.php');
//    }
//    else
//    {
//        include('sms_confirmation_inscription.php');
//    }

        // Creation du compte du parent
        $mdpTempo = '8a60bc108b21e3acc8400069b979d5dcc09b5bed8fca5f8af44eb08e6b3b907d';

        $verifDoublon = mysqli_query($con, "SELECT * FROM `usersParents` where email='$email'");

        if (mysqli_num_rows($verifDoublon) > 0) {
            $sql = mysqli_query($con, "UPDATE `usersParents` SET prenom='$prenomParent', nom='$nomParent', telephone='$telephone', password='$mdpTempo', date_c='$dateDuJour' WHERE email='$email'");
        } else {
            $sql = mysqli_query($con, "INSERT INTO `usersParents` (`prenom`, `nom`, `telephone`, `email`, `password`, `date_c`) 
        VALUES ('$prenomParent', '$nomParent', '$telephone', '$email', '$mdpTempo', '$dateDuJour')");
        }

        $_SESSION['errorMsg'] = false;
        $_SESSION['successMsg'] = true;
        $_SESSION['message'] = "Inscription prise en compte avec succès ! ";
        header("Location: ../inscription_2025");


    }catch(Exception $e){
        print_r($e->getMessage());
        die();
            $_SESSION['errorMsg'] = true;
            $_SESSION['successMsg'] = false;
            $_SESSION['message'] = "Erreur lors de l'inscription ! ";
            header("Location: ../inscription_2025");
    }

}


?>
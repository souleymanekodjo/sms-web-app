<?php 
date_default_timezone_set('Africa/Dakar');
$date_saisie = date("Y-m-d H:i:s");
$dateDuJour = date("Y-m-d");
// CREATE ACTION - Professeurs

if ($action == 'createProf') {

    // Creation du matricule
    $maxMat = 0;
    $reqMat = mysqli_query($con, "SELECT * FROM  profs ");
    while ($row = mysqli_fetch_array($reqMat)) {
        $mats[] = $row['matriculeProf'];
    }

    if (max($mats) < 1) $maxMat = 212200;
    else $maxMat = max($mats);

    $matriculeProf = $maxMat + 1;
    $prenom = $_POST['prenom'];
    $nom = $_POST['nom'];
    $matiere = $_POST['matiere'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    $adresse = $_POST['adresse'];

    // $nom = 'z';
    // $email = F'ddsjud';
    // $tel = 3;

    $sql = $con->query("INSERT INTO  profs (matriculeProf, prenom, nom, matiere, telephone, email, adresse, typeRessource) VALUES ('$matriculeProf','$prenom',' $nom ','$matiere',' $telephone ', '$email','$adresse','2') ");

    if ($sql) {
        $result['error'] = false;
        $result['message'] = "Professeur ajouté avec succès !";
    } else {
        $result['error'] = true;
        $result['message'] = "Probleme ! Echec de l'ajout du Professeur !";
    }
}

// CREATE ACTION - Factures

if ($action == 'postFacture') {
    $id_classe=$_POST['id_classe'];
    $dateFacturation=$_POST['date_facturation'];
    $dateRecouvrement=$_POST['date_recouvrement'];
    $mois=$_POST['mois'];

    include ('genererFactures.php');
}

// CREATE ACTION - Factures

if ($action == 'postExport') {
    $id_classe=$_POST['id_classe'];
    $id_cours=$_POST['id_cours'];
    $id_evaluation=$_POST['id_evaluation'];
    // $col=$_POST['colDoc'];
    $col='simple';
    $style='nb';
    $typeDoc=$_POST['typeDoc'];

    if ($typeDoc=='liste_appel') { $doc="Liste d'appel"; }
    if ($typeDoc=='notes_evaluation') { $doc="Notes Evaluation"; }

     // Date de saisie
     date_default_timezone_set('Africa/Dakar');
     $dateDuJour = date("Y-m-d");
     $anneeScolaire='2021-2022';

    switch ($typeDoc) {
        case 'liste_appel' :
            if ($col=='simple') {
                if ($style=='nb') 
                {
                    // Noir & Blanc
                    include ('genererListeClasse.php');
                }
                else
                {
                    // couleur
                    include ('genererListeClasseCouleur.php');
                }
            }
            else
            {
                if ($style=='nb') 
                {
                    // Noir & Blanc
                    include ('genererListeClasseDetaisN.php');
                }
                else
                {
                      // couleur
                      include ('genererListeClasseDetaisC.php');
                }
            }
        break;
        case 'notes_evaluation' :
             include ('genererNotesClasse.php');
            echo 'Youpii';
        break;


    }

   

    
}

// Export Impayes
if ($action == 'postImpayes') {
    // Date de saisie
    date_default_timezone_set('Africa/Dakar');
    $dateDuJour = date("Y-m-d");
    $type=$_POST['typeDoc'];
    $style='nb';
    $mois=$_POST['mois'];
    $date_export=$_POST['date_export'];

    switch ($type) {
        case 'retard': $titre='Liste des impayes';break;
        case 'paye': $titre='Liste des encaissements';break;
    }

     

    switch ($type) {
        case 'retard' :
                if ($style=='nb')  
                {
                    // Noir & Blanc
                    include ('genererImpayes.php');
                }
                else
                {
                    // couleur
                    include ('genererImpayesC.php');
                }
            break;
        case 'paye' :
            if ($style=='nb')  
                {
                    // Noir & Blanc
                    include ('genererPayes.php');
                }
                else
                {
                    // couleur
                    include ('genererPayeC.php');
                }
            break;

        }
    
}

// CREATE ACTION - Bulletins d'une classe

if ($action == 'postBulletin') {
    $id_classe=$_POST['id_classe'];
    $matricule=$_POST['matricule'];
    $semestre=$_POST['semestre'];
    include ('bulletinpdf2.php');
}
// CREATE ACTION - Encaissement

if ($action == 'postEncaissement') {
    //const today = new Date();
    $matricule = $_POST['matricule'];
    $mois = $_POST['mois'];
    $mensualite = $_POST['mensualite'];
    $cantine = $_POST['cantine'];
    $transport=$_POST['transport'];
    $informatique=$_POST['informatique'];
    $acompteJuillet=$_POST['acompteJuillet'];
    $reliquat=$_POST['reliquat'];
    $totalPaye=$_POST['total'];
    $modePaiement=$_POST['modePaiement'];
    $datePaiement=$_POST['datePaiement'];

    if ($datePaiement==NULL) {
        $datePaiement=$dateDuJour;
    }

    if ($modePaiement==NULL) {
        $modePaiement='Espece';
    }

    $totalHisto=$mensualite+$cantine+$transport+$informatique+$acompteJuillet+$reliquat;



    
        // Mise a jour des montants dus

        $reqRecupDu = mysqli_query($con, "SELECT * FROM paiements_mensuel_dus where matricule='$matricule' and mois='$mois' ");
        while ($row = mysqli_fetch_array($reqRecupDu)) {
    
            $scolariteDu=$row['mensualite'];
            $cantineDu=$row['cantine'];
            $transportDu=$row['transport'];
            $informatiqueDu=$row['informatique'];
            $acompteJuillet=$row['acompteJuillet'];
            $reliquatDu=$row['reliquat'];
            $totalDu=$row['total'];
        }
        $nReliquatDu=0;
        $nScolariteDu=$scolariteDu-$mensualite;
        $nCantineDu=$cantineDu-$cantine;
        $nTransportDu=$transportDu-$transport;
        $nInformatiqueDu=$informatiqueDu-$informatique;
        $nAcompteJuilletDu=$AcompteJuilletDu-$acompteJuillet;
        $nReliquatDu=$reliquatDu-$reliquat;
        $nTotalDu=$nScolariteDu+$nCantineDu+$nTransportDu+$nInformatiqueDu+$nAcompteJuilletDu+$nReliquatDu;
    
        $nouveauReliquat=$totalDu-$totalPaye;
        
        // Mise a jour des montants dus
        $sql = $con->query("UPDATE paiements_mensuel_dus SET mensualite='$nScolariteDu', cantine='$nCantineDu', transport='$nTransportDu', acompteJuillet='$nAcompteJuilletDu', informatique=' $nInformatiqueDu', reliquat='$nReliquatDu', total='$nTotalDu' WHERE matricule='$matricule' and mois='$mois'");
    

    $checkPaiement= $con->query("SELECT * FROM paiements_mensuel_encaisses where matricule='$matricule' and mois='$mois'");
    $recMensualite=0;
    $recReliquat=0;
    $recTransport=0;
    $recAcompteJuillet=0;
    $recCantine=0;
    $recInformatique=0;
    $recTotal=0;
    if (mysqli_num_rows($checkPaiement) > 0) {
        while ($row = mysqli_fetch_array($checkPaiement)) {
        $recMensualite=$row['mensualite'];
        $recCantine=$row['cantine'];
        $recTransport=$row['transport'];
        $recInformatique=$row['informatique'];
        $recAcompteJuillet=$row['acompteJuillet'];
        $recReliquat=$row['reliquat'];
        $recTotal=$row['total'];
        $recModePaiement=$row['modePaiement'];
        $recDatePaiement=$row['datePaiement'];
        }
        $newMensualite= $mensualite+$recMensualite;
        $newCantine=$cantine+$recCantine;
        $newTransport=$transport+$recTransport;
        $newInformatique=$informatique+$recInformatique;
        $newAcompteJuillet=$acompteJuillet+$recAcompteJuillet;
        $newReliquat=$recReliquat-$totalPaye;
        $newTotal=$totalPaye+$recTotal;

        $reliquatPaye=$reliquat+$recReliquat;

        $checkHistorique= $con->query("SELECT * FROM paiements_mensuel_encaisses where matricule='$matricule' and mois='$mois'");
        $nouveauReliquatRet=0;
        while ($row = mysqli_fetch_array($checkHistorique)) {
            $nouveauReliquatRet=$row['nouveauReliquat'];
        }

        $reliquatFutur=$totalHisto-$nouveauReliquatRet;
        $reliquatF=$nouveauReliquatRet+$reliquat;


        // Garder l'historique
        $con->query("INSERT INTO  paiements_mensuel_encaisses_histo (matricule, mois, mensualite, cantine, transport, informatique, acompteJuillet, reliquat, total, nouveauReliquat, datePaiement, modePaiement) 
        VALUES ('$matricule','$mois','$mensualite','$cantine','$transport', '$informatique','$acompteJuillet','$reliquat','$totalHisto','$nouveauReliquat','$recDatePaiement','$recModePaiement') ");
        /**  Deversement comptable  **/
        include ('deversement.php');
        /** Fin deversement */
        $checkReliPaye= $con->query("SELECT reliquat FROM paiements_mensuel_encaisses_histo where matricule='$matricule' and mois='$mois'");
        $sReliquatPaye=0;
        while ($row = mysqli_fetch_array($checkReliPaye)) {
            $sReliquatPaye=$sReliquatPaye+$row['reliquat'];
        }

        // Mise a jour avec le nouveau paiement
        $sql = $con->query("UPDATE paiements_mensuel_encaisses SET mensualite='$newMensualite', cantine='$newCantine', transport='$newTransport', acompteJuillet='$newAcompteJuillet', informatique=' $newInformatique', reliquat='$sReliquatPaye', total='$newTotal', nouveauReliquat='$nouveauReliquat' WHERE matricule='$matricule' and mois='$mois'");
        

        if ($sql) {
            $result['error'] = false;
            $result['message'] = "Encaissement mise a jour avec succes !";
        } else {
            $result['error'] = true;
            $result['message'] = "Probleme ! Echec de l'encaissement !"; 
        }
    }
    else
     {
        $sql=$con->query("INSERT INTO  paiements_mensuel_encaisses_histo (matricule, mois, mensualite, cantine, transport, informatique, acompteJuillet, reliquat, total, nouveauReliquat, datePaiement, modePaiement) 
        VALUES ('$matricule','$mois','$mensualite','$cantine','$transport', '$informatique','$acompteJuillet','$reliquat','$totalPaye','$nouveauReliquat','$datePaiement','$modePaiement') ");
    
        $sql=$con->query("INSERT INTO  paiements_mensuel_encaisses (matricule, mois, mensualite, cantine, transport, informatique, acompteJuillet, reliquat, total, nouveauReliquat, datePaiement, modePaiement) 
        VALUES ('$matricule','$mois','$mensualite','$cantine','$transport', '$informatique','$acompteJuillet','$reliquat','$totalPaye','$nouveauReliquat','$datePaiement','$modePaiement') ");
         
         /**  Deversement comptable  **/
         include ('deversement.php');
         /** Fin deversement */
    
        include ('genererQuittance.php');

   

       

        if ($sql) {
            // On genere la quittance...
           

            $result['error'] = false;
            $result['message'] = "Encaissement enregistré avec succes !";
            die();
        } else {
            $result['error'] = true;
            $result['message'] = "Probleme ! Echec de l'encaissement !";
        }
    }




}

// CREATE ACTION - Encaissement Anticipe

if ($action == 'postEncaissementAnticipe') {
    //const today = new Date();
    $matricule = $_POST['matricule'];
    $mois = $_POST['mois'];
    $mensualite = $_POST['mensualite'];
    $cantine = $_POST['cantine'];
    $transport=$_POST['transport'];
    $informatique=$_POST['informatique'];
    $acompteJuillet=$_POST['acompteJuillet'];
    $reliquat=$_POST['reliquat'];
    $totalPaye=$_POST['total'];
    $modePaiement=$_POST['modePaiement'];
    $datePaiement=$_POST['datePaiement'];

    if ($datePaiement==NULL) {
        $datePaiement=$dateDuJour;
    }

    if ($modePaiement==NULL) {
        $modePaiement='Espece';
    }

    $totalHisto=$mensualite+$cantine+$transport+$informatique+$acompteJuillet+$reliquat;



    
        // Mise a jour des montants dus

        $reqRecupDu = mysqli_query($con, "SELECT * FROM paiements_mensuel_dus_anticipe where matricule='$matricule' and mois='$mois'");
        while ($row = mysqli_fetch_array($reqRecupDu)) {
    
            $scolariteDu=$row['mensualite'];
            $cantineDu=$row['cantine'];
            $transportDu=$row['transport'];
            $informatiqueDu=$row['informatique'];
            $acompteJuillet=$row['acompteJuillet'];
            $reliquatDu=$row['reliquat'];
            $totalDu=$row['total'];
        }
        $nReliquatDu=0;
        $nScolariteDu=$scolariteDu-$mensualite;
        $nCantineDu=$cantineDu-$cantine;
        $nTransportDu=$transportDu-$transport;
        $nInformatiqueDu=$informatiqueDu-$informatique;
        $nAcompteJuilletDu=$AcompteJuilletDu-$acompteJuillet;
        $nReliquatDu=$reliquatDu-$reliquat;
        $nTotalDu=$nScolariteDu+$nCantineDu+$nTransportDu+$nInformatiqueDu+$nAcompteJuilletDu+$nReliquatDu;
        // $totalDu=$nTotalDu;
        $nouveauReliquat=$totalDu-$totalPaye;
        
        // Mise a jour des montants dus
        $sql = $con->query("UPDATE paiements_mensuel_dus_anticipe SET mensualite='$nScolariteDu', cantine='$nCantineDu', transport='$nTransportDu', acompteJuillet='$nAcompteJuilletDu', informatique=' $nInformatiqueDu', reliquat='$nReliquatDu', total='$nTotalDu' WHERE matricule='$matricule' and mois='$mois'");
    

    $checkPaiement= $con->query("SELECT * FROM paiements_mensuel_encaisses where matricule='$matricule' and mois='$mois'");
    $recMensualite=0;
    $recReliquat=0;
    $recTransport=0;
    $recAcompteJuillet=0;
    $recCantine=0;
    $recInformatique=0;
    $recTotal=0;
    if (mysqli_num_rows($checkPaiement) > 0) {
        while ($row = mysqli_fetch_array($checkPaiement)) {
        $recMensualite=$row['mensualite'];
        $recCantine=$row['cantine'];
        $recTransport=$row['transport'];
        $recInformatique=$row['informatique'];
        $recAcompteJuillet=$row['acompteJuillet'];
        $recReliquat=$row['reliquat'];
        $recTotal=$row['total'];
        $recModePaiement=$row['modePaiement'];
        $recDatePaiement=$row['datePaiement'];
        }
        $newMensualite= $mensualite+$recMensualite;
        $newCantine=$cantine+$recCantine;
        $newTransport=$transport+$recTransport;
        $newInformatique=$informatique+$recInformatique;
        $newAcompteJuillet=$acompteJuillet+$recAcompteJuillet;
        $newReliquat=$recReliquat-$totalPaye;
        $newTotal=$totalPaye+$recTotal;

        $reliquatPaye=$reliquat+$recReliquat;

        $checkHistorique= $con->query("SELECT * FROM paiements_mensuel_encaisses where matricule='$matricule' and mois='$mois'");
        $nouveauReliquatRet=0;
        while ($row = mysqli_fetch_array($checkHistorique)) {
            $nouveauReliquatRet=$row['nouveauReliquat'];
        }

        $reliquatFutur=$totalHisto-$nouveauReliquatRet;
        $reliquatF=$nouveauReliquatRet+$reliquat;


        // Garder l'historique
        $con->query("INSERT INTO  paiements_mensuel_encaisses_histo (matricule, mois, mensualite, cantine, transport, informatique, acompteJuillet, reliquat, total, nouveauReliquat, datePaiement, modePaiement) 
        VALUES ('$matricule','$mois','$mensualite','$cantine','$transport', '$informatique','$acompteJuillet','$reliquat','$totalHisto','0','$recDatePaiement','$recModePaiement') ");

        $checkReliPaye= $con->query("SELECT reliquat FROM paiements_mensuel_encaisses_histo where matricule='$matricule' and mois='$mois'");
        $sReliquatPaye=0;
        while ($row = mysqli_fetch_array($checkReliPaye)) {
            $sReliquatPaye=$sReliquatPaye+$row['reliquat'];
        }

        // Mise a jour avec le nouveau paiement
        $sql = $con->query("UPDATE paiements_mensuel_encaisses SET mensualite='$newMensualite', cantine='$newCantine', transport='$newTransport', acompteJuillet='$newAcompteJuillet', informatique=' $newInformatique', reliquat='$sReliquatPaye', total='$newTotal', nouveauReliquat='0' WHERE matricule='$matricule' and mois='$mois'");

        // include ('genererQuittance.php');

        if ($sql) {
            $result['error'] = false;
            $result['message'] = "Encaissement mise a jour avec succes !";
        } else {
            $result['error'] = true;
            $result['message'] = "Probleme ! Echec de l'encaissement !";
        }
    }
    else
     {
        $sql=$con->query("INSERT INTO  paiements_mensuel_encaisses_histo (matricule, mois, mensualite, cantine, transport, informatique, acompteJuillet, reliquat, total, nouveauReliquat, datePaiement, modePaiement) 
        VALUES ('$matricule','$mois','$mensualite','$cantine','$transport', '$informatique','$acompteJuillet','$reliquat','$totalPaye','0','$datePaiement','$modePaiement') ");
    
        $sql=$con->query("INSERT INTO  paiements_mensuel_encaisses (matricule, mois, mensualite, cantine, transport, informatique, acompteJuillet, reliquat, total, nouveauReliquat, datePaiement, modePaiement) 
        VALUES ('$matricule','$mois','$mensualite','$cantine','$transport', '$informatique','$acompteJuillet','$reliquat','$totalPaye','0','$datePaiement','$modePaiement') ");
     
      
        include ('genererQuittanceAnticipe.php');

        if ($sql) {
            // On genere la quittance...
           

            $result['error'] = false;
            $result['message'] = "Encaissement enregistré avec succes !";
            die();
        } else {
            $result['error'] = true;
            $result['message'] = "Probleme ! Echec de l'encaissement !";
        }
    }




}


// CREATE ACTION - Parametrage bulletins

if ($action == 'createParam') {

    // Creation du matricule
    // $maxId = 0;
    // $reqMat = mysqli_query($con, "SELECT * FROM  cours ");
    // while ($row = mysqli_fetch_array($reqMat)) {
    //     $ids[] = $row['id_cours'];
    // }

    // if (max($ids) < 1) $maxId = 10;
    // else $maxId = max($ids);

    // $id_cours = $maxId + 1;
    $id_classe = $_POST['id_classe'];
    $id_cours = $_POST['id_cours'];
    $semestre = $_POST['semestre'];
    $cc1 = $_POST['cc1'];
    $cc2 = $_POST['cc2'];
    $exam = $_POST['exam'];

    // $verifIntegriteEmargement = mysqli_query($con, "SELECT * FROM  emargements where matriculeProf='$matriculeProf' and id_classe='$id_classe' and id_cours='$id_cours' and date='$date' ");


    // if (mysqli_num_rows($verifIntegriteEmargement) > 0) {
    //     $result['error'] = true;
    //     $result['message'] = "Echec ! L'emargement existe deja !";
    // }
    // else{
        $sql = $con->query("INSERT INTO  param_bulletins (semestre, id_classe, id_cours, cc1, cc2, exam, date_saisie) 
        VALUES ('$semestre','$id_classe','$id_cours','$cc1','$cc2', '$exam', '$date_saisie') ");

        if ($sql) {
            $result['error'] = false;
            $result['message'] = "Parametres saisis avec succès !";
        } else {
            $result['error'] = true;
            $result['message'] = "Probleme ! Echec du parametrage !";
        }
    // }

  
}



// CREATE ACTION - Emargements

if ($action == 'createEmargement') {

    // Creation du matricule
    // $maxId = 0;
    // $reqMat = mysqli_query($con, "SELECT * FROM  cours ");
    // while ($row = mysqli_fetch_array($reqMat)) {
    //     $ids[] = $row['id_cours'];
    // }

    // if (max($ids) < 1) $maxId = 10;
    // else $maxId = max($ids);

    // $id_cours = $maxId + 1;
    $id_classe = $_POST['id_classe'];
    $id_cours = $_POST['id_cours'];
    $date = $_POST['date'];
    $matriculeProf = $_POST['matriculeProf'];
    $duree = $_POST['duree'];

    $verifIntegriteEmargement = mysqli_query($con, "SELECT * FROM  emargements where matriculeProf='$matriculeProf' and id_classe='$id_classe' and id_cours='$id_cours' and date='$date' ");


    if (mysqli_num_rows($verifIntegriteEmargement) > 0) {
        $result['error'] = true;
        $result['message'] = "Echec ! L'emargement existe deja !";
    }
    else{
        $sql = $con->query("INSERT INTO  emargements (matriculeProf, id_classe, id_cours, date, duree, date_saisie) 
        VALUES ('$matriculeProf','$id_classe','$id_cours','$date','$duree', '$date_saisie') ");
    
        if ($sql) {
            $result['error'] = false;
            $result['message'] = "Emargement saisi avec succès !";
        } else {
            $result['error'] = true;
            $result['message'] = "Probleme ! Echec de l'emargement !";
        }
    }

  
}

// CREATE ACTION - Emargements enseignants

if ($action == 'createEmargementEnseignants') {

    $id_classe = $_POST['id_classe'];
    $date = $_POST['date'];
    $matriculeProf = $_POST['matriculeProf'];
    $duree = $_POST['duree'];

    $verifIntegriteEmargement = mysqli_query($con, "SELECT * FROM  emargements_enseignants where matriculeProf='$matriculeProf' and id_classe='$id_classe' and date='$date' ");


    if (mysqli_num_rows($verifIntegriteEmargement) > 0) {
        $result['error'] = true;
        $result['message'] = "Echec ! L'emargement existe deja !";
    }
    else{
        $sql = $con->query("INSERT INTO  emargements_enseignants (matriculeProf, id_classe, date, duree, date_saisie) 
        VALUES ('$matriculeProf','$id_classe','$date','$duree', '$date_saisie') ");
    
        if ($sql) {
            $result['error'] = false;
            $result['message'] = "Emargement saisi avec succès !";
        } else {
            $result['error'] = true;
            $result['message'] = "Probleme ! Echec de l'emargement !";
        }
    }

  
}

// CREATE ACTION - Initialisation des bulletins

if ($action == 'createPdf') {

    echo 'Yes';

}
// CREATE ACTION - Initialisation des bulletins

if ($action == 'createBulletinInit') {

    
     // Date de saisie
     date_default_timezone_set('Africa/Dakar');
     $date_saisie = date("Y-m-d H:i:s");

     // Annee scoalire
     $anneScolaire='2021-2022';

    // Semestre
    $semestre=$_POST['semestre'];
    // $semestre='S1';


    // Classe
    $id_classe=$_POST['id_classe'];
    // $id_classe=10;

     // Rang
     $rang_init='0';

     // Appreciation
     $appr_init=' ';

     $reqParam=$con->query("SELECT * FROM param_bulletins where semestre='$semestre' and id_classe='$id_classe'");

     while ($row = mysqli_fetch_array($reqParam)) {
         $evalCc1=$row['cc1'];
         $evalCc2=$row['cc2'];
         $evalCc3=$row['cc3'];
         $evalCompo=$row['exam'];

         $id_cours=$row['id_cours'];

         
         $reqNotesD1=$con->query("SELECT * FROM notes where id_evaluation='$evalCc1' and id_cours='$id_cours'");
            while ($row = mysqli_fetch_array($reqNotesD1)) {
                $matricule=$row['matricule_eleve'];
                $id_cours=$row['id_cours'];
                $note=$row['note'];

                $sql = $con->query("INSERT INTO  notesD1 (id_classe,semestre, id_cours, matricule_eleve, noted1) 
                VALUES ('$id_classe','$semestre','$id_cours','$matricule','$note') ");
            }

        $reqNotesD2=$con->query("SELECT * FROM notes where id_evaluation='$evalCc2' and id_cours='$id_cours'");
            while ($row = mysqli_fetch_array($reqNotesD2)) {
                $matricule=$row['matricule_eleve'];
                $id_cours=$row['id_cours'];
                $note=$row['note'];

                $sql = $con->query("INSERT INTO  notesD2 (id_classe,semestre, id_cours, matricule_eleve, noted2) 
                VALUES ('$id_classe','$semestre','$id_cours','$matricule','$note') ");
            }

        $reqNotesD3=$con->query("SELECT * FROM notes where id_evaluation='$evalCc3' and id_cours='$id_cours'");
            while ($row = mysqli_fetch_array($reqNotesD3)) {
                $matricule=$row['matricule_eleve'];
                $id_cours=$row['id_cours'];
                $note=$row['note'];

                $sql = $con->query("INSERT INTO  notesD3 (id_classe,semestre, id_cours, matricule_eleve, noted3) 
                VALUES ('$id_classe','$semestre','$id_cours','$matricule','$note') ");
            }

        $reqNotesExam=$con->query("SELECT * FROM notes where id_evaluation='$evalCompo' and id_cours='$id_cours'");
            while ($row = mysqli_fetch_array($reqNotesExam)) {
                $matricule=$row['matricule_eleve'];
                $id_cours=$row['id_cours'];
                $note=$row['note'];

                $sql = $con->query("INSERT INTO  notesCompo (id_classe,semestre, id_cours, matricule_eleve, noteCompo) 
                VALUES ('$id_classe','$semestre','$id_cours','$matricule','$note') ");
            }
    }

    $reqAllNotes=$con->query("SELECT DISTINCT
    notesD1.matricule_eleve,
    notesD1.id_classe,
    notesD1.id_cours,
    notesD1.noted1,
    notesD2.noted2,
    notesD3.noted3,
    notesCompo.noteCompo
    FROM notesD1 
    INNER JOIN notesD2
    ON notesD1.id_classe=notesD2.id_classe AND notesD1.semestre=notesD2.semestre AND notesD1.id_cours=notesD2.id_cours AND notesD1.matricule_eleve=notesD2.matricule_eleve
    INNER JOIN notesD3
    ON notesD1.id_classe=notesD3.id_classe AND notesD1.semestre=notesD3.semestre AND notesD1.id_cours=notesD3.id_cours AND notesD1.matricule_eleve=notesD3.matricule_eleve
    INNER JOIN notesCompo
    ON notesD1.id_classe=notesD2.id_classe AND notesD1.semestre=notesCompo.semestre AND notesD1.id_cours=notesCompo.id_cours AND notesD1.matricule_eleve=notesCompo.matricule_eleve");

    while ($row = mysqli_fetch_array($reqAllNotes)) {
        $matricule=$row['matricule_eleve'];
        $id_classe=$row['id_classe'];
        $id_cours=$row['id_cours'];
        $noteD1=$row['noted1'];
        $noteD2=$row['noted2'];
        $noteD3=$row['noted3'];
        $noteCompo=$row['noteCompo'];

        $sql = $con->query("INSERT INTO  notes_s1_tempo (id_classe, id_cours, matricule_eleve,noteCc1, noteCc2,noteCc3, noteCompo) 
        VALUES ('$id_classe','$id_cours','$matricule','$noteD1','$noteD2','$noteD3','$noteCompo') ");
    }
    
    // Choix des 2 meilleurs notes

    $reqIdCours= $con->query("SELECT DISTINCT id_cours FROM notes_s1_tempo where id_classe='$id_classe'");

    while ($row = mysqli_fetch_array($reqIdCours)) {
        $id_cours=$row['id_cours'];

        $reqTempo= $con->query("SELECT * FROM notes_s1_tempo where id_classe='$id_classe' and id_cours='$id_cours'");

        while ($row = mysqli_fetch_array($reqTempo)) {
            $matricule=$row['matricule_eleve'];
            $note1=$row['noteCc1'];
            $note2=$row['noteCc2'];
            $note3=$row['noteCc3'];
            $noteC=$row['noteCompo'];

            $notesD=[$note1,$note2,$note3];

            $valMin=min($notesD);
            $keyMin=0;
            unset($notesD[array_search($valMin,$notesD)]);
            $mNote1=min($notesD);
            unset($notesD[array_search($mNote1,$notesD)]);
            $mNote2=max($notesD);
            
        // echo $matricule.' -- '.$id_cours.' -- '.$mNote1.' -- '.$mNote2.' -- '.$noteC.'</br>';

            $sql = $con->query("INSERT INTO  notes_s1_tempo_m_n (id_classe, id_cours, matricule_eleve,noteCc1, noteCc2, noteCompo) 
                VALUES ('$id_classe','$id_cours','$matricule','$mNote1','$mNote2','$noteC') ");

        }
    }

    // Debut d'initialisation

    $reqRemplissageNotes=$con->query("SELECT DISTINCT
    notes_s1_tempo_m_n.matricule_eleve,
    notes_s1_tempo_m_n.id_classe,
    notes_s1_tempo_m_n.id_cours,
    notes_s1_tempo_m_n.noteCc1,
    notes_s1_tempo_m_n.noteCc2,
    notes_s1_tempo_m_n.noteCompo,
    coef_cours.coef
    FROM notes_s1_tempo_m_n INNER JOIN coef_cours ON notes_s1_tempo_m_n.id_classe=coef_cours.id_classe and notes_s1_tempo_m_n.id_cours=coef_cours.id_cours where notes_s1_tempo_m_n.id_classe='$id_classe'");

        //  for ($i=0;$i<count($matriculesNotesCc1);$i++) {
            while ($row = mysqli_fetch_array($reqRemplissageNotes)) {
                $matricule=$row['matricule_eleve'];
                $id_classe=$row['id_classe'];
                $id_cours=$row['id_cours'];
                $note1=$row['noteCc1'];
                $note2=$row['noteCc2'];
                $noteCompo=$row['noteCompo'];
                $coef=$row['coef'];

                $moy= round((((($note1+$note2)/2) + ($noteCompo))/2),2);
                $moy_p=$moy*$coef;

                $sql = $con->query("INSERT INTO bulletins_init (semestre, matricule, id_classe, id_cours, note_cc1, note_cc2, note_exam, coef, moyenne, moyenne_p, rangMatiere, appreciation, anneeScolaire, date_saisie) 
                VALUES ('$semestre','$matricule','$id_classe', '$id_cours','$note1','$note2','$noteCompo','$coef','$moy','$moy_p','$rang_init','$appr_init','$anneScolaire','$date_saisie')");
            // echo $semestre.'--'.$id_classe.'--'.$id_cours[$i].'--'.$matriculesNotesCc1[$i].'--cc1:'.$notesCc1[$i].'-- cc2:'.$notesCc2[$i].'-- exam:'.$notesExam[$i].'--Moyen'.$moy.'--Moyen Pon'.$moy_p.'--'.$coefCc1[$i].'</br>';
        }
    // echo 'done !';

// Si la saisie des notes s'est bien passée, on met a jour les rangs par matiere

   if ($sql) {
        //On recupere les cours
        $reqRecupIdCours=$con->query("SELECT DISTINCT id_cours FROM bulletins_init WHERE id_classe='$id_classe'");
        while ($row = mysqli_fetch_array($reqRecupIdCours)) {
            $idCours[]=$row['id_cours'];
        }

        // Requete d'attribution des rangs par cours
        for ($i=0;$i<count($idCours);$i++) {
        $reqRangByCours = $con->query("SELECT
        id,
        matricule, 
        moyenne,
        id_cours,
        rang 
        FROM
        (
            SELECT
                *,
                IF(moyenne= @prev_moy, @cur_rang := @cur_rang, @cur_rang := @_sequence) as rang,
                    @_sequence := @_sequence+1,
                    @prev_moy := moyenne
            FROM bulletins_init, (SELECT @cur_rang := 1, @_sequence :=1, @prev_moy :=NULL) r
                                  
            WHERE id_cours='$idCours[$i]' AND id_classe='$id_classe'
            ORDER BY moyenne DESC) ranked");

            // On recupere les rangs avec les ID

    while ($row = mysqli_fetch_array($reqRangByCours)) {
    // echo $row['matricule'].' Moy: '.$row['moyenne'].' Rang: '.$row['rang'];
    // $matriculeEspgnol[]=$row['matricule'];
    // $moyenneEspgnol[]=$row['moyenne'];  
    $idLigneCours[]=$row['id'];
    $rangsCours[]=$row['rang'];
        }
        
        // On met a jour le rang pour chaque id
        for ($j=0;$j<count($idLigneCours);$j++) {
            $con->query("UPDATE bulletins_init SET rangMatiere='$rangsCours[$j]' where id='$idLigneCours[$j]'");
            // echo $idLigneCoursEspagnol[$i].' '.$matriculeEspgnol[$i].' '.$moyenneEspgnol[$i].' '.$rangEspagnol[$i].'</br>';
        }
    }

    // Mise a jour des appreciations

    // Recuperation des baremes
    $reqBaremesAppreciation=$con->query("SELECT * FROM appreciations");
    while ($row = mysqli_fetch_array($reqBaremesAppreciation)) {
        $min_vs[]=$row['min_v'];
        $max_vs[]=$row['max_v'];
        $appreciations[]=$row['appreciation'];
    }

    $reqMoyenneEleves=$con->query("SELECT id, moyenne FROM bulletins_init");
    while ($row = mysqli_fetch_array($reqMoyenneEleves)) {
            //  echo $row['id'].' Moy: '.$row['moyenne'].'</br>';
            $ids[]=$row['id'];
            $moyennes[]=$row['moyenne'];
                }
            

    for ($i=0;$i<count($ids);$i++) {
        for ($j=0;$j<count($min_vs);$j++) {
            if ($moyennes[$i] >= $min_vs[$j] && $moyennes[$i] <= $max_vs[$j] ) {
                $con->query("UPDATE bulletins_init SET appreciation='$appreciations[$j]' where id='$ids[$i]'");
            }
        }

        // echo $min_vs[$i].'-'.$max_vs[$i].'-'.$appreciations[$i].'</br>';
    }
include('moyGen.php');
    // Apres traitements...
    $result['error'] = false;
    $result['message'] = "Bulletins initialisés avec succès !";
    }
    else
    {
        $result['error'] = true;
        $result['message'] = "Probleme ! Echec de l'initialisation des bulletins !";
    }


    // if ($id_classe) {
    //     $result['error'] = false;
    //     $result['message'] = "Emargement saisi avec succès !";
    // } else {
    //     $result['error'] = true;
    //     $result['message'] = "Probleme ! Echec de l'emargement !";
    // }


}
// CREATE ACTION - Appreciations

if ($action == 'createAppreciation') {

    $min_v = $_POST['min_v'];
    $max_v = $_POST['max_v'];
    $appreciation = $_POST['appreciation'];

    $verifIntegriteAppreciation = mysqli_query($con, "SELECT * FROM  appreciations where min_v='$min_v' and max_v='$max_v' and appreciation='$appreciation'");


    if (mysqli_num_rows($verifIntegriteAppreciation) > 0) {
        $result['error'] = true;
        $result['message'] = "Echec ! L'appreciation existe deja !";
    }
    else{
        $sql = $con->query("INSERT INTO  appreciations (min_v, max_v, appreciation) 
        VALUES ('$min_v','$max_v','$appreciation') ");
    
        if ($sql) {
            $result['error'] = false;
            $result['message'] = "Appreciation saisie avec succès !";
        } else {
            $result['error'] = true;
            $result['message'] = "Probleme ! Echec de l'enregistrement !";
        }
    }

  
}

// CREATE ACTION - Cours

if ($action == 'createCours') {

    // Creation du matricule
    $maxId = 0;
    $reqMat = mysqli_query($con, "SELECT * FROM  cours ");
    while ($row = mysqli_fetch_array($reqMat)) {
        $ids[] = $row['id_cours'];
    }

    if (max($ids) < 1) $maxId = 10;
    else $maxId = max($ids);

    $id_cours = $maxId + 1;
    $nom_cours = $_POST['nom_cours'];

    // $nom = 'z';
    // $email = 'ddsjud';
    // $tel = 3;

    $sql = $con->query("INSERT INTO  cours (id_cours, nom_cours) VALUES ('$id_cours','$nom_cours') ");

    if ($sql) {
        $result['error'] = false;
        $result['message'] = "Cours ajouté avec succès !";
    } else {
        $result['error'] = true;
        $result['message'] = "Probleme ! Echec de l'ajout du Cours !";
    }
}

if ($action == 'recupCours') {

    $id_classe = $_POST['id_classe'];

    $sql = $con->query("SELECT * FROM cours inner join affectation_profs on cours.id_cours=affectation_profs.id_cours where affectation_profs.id_classe='$id_classe'");

    if (!$sql) {
        $result['error'] = "Impossible de lire les donnees ";
        $result['message'] = "Impossible de lire les donnees !";
    } else {
        $result['error'] = false;
        $cours = [];

        while ($row = $sql->fetch_assoc()) {
            array_push($cours, $row);
        }

        $result['cours'] = $cours;
    }
}

// CREATE ACTION - Classe

if ($action == 'createClasse') {

    $nomClasse = $_POST['nomClasse'];
    $idNiveau = $_POST['idNiveau'];
    $anneeScolaire = '2021-2022';


    $sql = $con->query("INSERT INTO  classes (nomClasse,idNiveau,anneeScolaire) VALUES ('$nomClasse','$idNiveau','$anneeScolaire') ");

    if ($sql) {
        $result['error'] = false;
        $result['message'] = "Classe ajoutée avec succès !";
    } else {
        $result['error'] = true;
        $result['message'] = "Echec de l'ajout de la classe !";
    }
}

// CREATE ACTION - Coef

if ($action == 'createCoef') {

    $id_classe = $_POST['id_classe'];
    $id_cours = $_POST['id_cours'];
    $coef = $_POST['coef'];


    $sql = $con->query("INSERT INTO  coef_cours (id_classe,id_cours,coef) VALUES ('$id_classe','$id_cours','$coef') ");

    if ($sql) {
        $result['error'] = false;
        $result['message'] = "Coefficient ajouté avec succès !";
    } else {
        $result['error'] = true;
        $result['message'] = "Echec de l'ajout du coefficient !";
    }
}

    // CREATE ACTION - Quantum horraire

    if ($action == 'createQuantum') {

        $id_classe = $_POST['id_classe'];
        $id_cours = $_POST['id_cours'];
        $quantum = $_POST['quantum'];


        $sql = $con->query("INSERT INTO  quantums (id_classe,id_cours,quantum) VALUES ('$id_classe','$id_cours','$quantum') ");

        if ($sql) {
            $result['error'] = false;
            $result['message'] = "Quantum ajouté avec succès !";
        } else {
            $result['error'] = true;
            $result['message'] = "Echec de l'ajout du quantum !";
        }
    }

// CREATE ACTION - Evaluation

if ($action == 'createEvaluation') {

    $id_classe = $_POST['id_classe'];
    $id_cours = $_POST['id_cours'];
    $nom_evaluation = $_POST['nom_evaluation'];
    $date_evaluation = $_POST['date_evaluation'];
    $debut=$_POST['debut'];
    $fin=$_POST['fin'];


    // Creation du matricule
    $maxId = 0;
    $reqId = mysqli_query($con, "SELECT * FROM  evaluations ");
    while ($row = mysqli_fetch_array($reqId)) {
        $ids[] = $row['id_evaluation'];
        // $classes[] = $row['id_classe'];
        // $cours[] = $row['id_cours'];
        // $eval[] = $row['nom_evaluation'];
    }

    if (max($ids) < 1) {
        $maxId = $annee * 1000;
    } elseif (substr(max($ids), 0, 2) == $annee) {

        $maxId = max($ids);
    } else {

        $maxId = $annee * 1000;
    }

    $id_evaluation = $maxId + 1;

    $verifIntegrite = mysqli_query($con, "SELECT * FROM  evaluations where id_classe='$id_classe' and id_cours='$id_cours' and nom_evaluation='$nom_evaluation' ");


    if (mysqli_num_rows($verifIntegrite) > 0) {
        $result['error'] = "Echec ! Une evaluation porte deja ce nom pour cette classe.";
    } else {
        $sql = $con->query("INSERT INTO  evaluations (id_evaluation,nom_evaluation,id_classe,id_cours, date_evaluation,debut, fin, annee_scolaire,date_creation) 
        VALUES ('$id_evaluation','$nom_evaluation',' $id_classe','$id_cours','$date_evaluation','$debut','$fin','$anneeScolaire','$date_saisie') ");

        if ($sql) {
            $result['error'] = false;
            $result['message'] = "Evaluation ajoutée avec succès !";
        } else {
            $result['error'] = true;
            $result['message'] = "Echec de l'ajout de l'evaluation !";
        }
    }
}

 // CREATE ACTION - EDT

 if ($action == 'createEdt') {

    $id_classe = $_POST['id_classe'];
    $id_cours = $_POST['id_cours'];
    $jour = $_POST['jour'];
    $debut_cours = $_POST['debut_cours'];
    $fin_cours = $_POST['fin_cours'];
    $matricule_prof = $_POST['matricule_prof'];


    // Verification d'integrite
    // $verifIntegrite = mysqli_query($con, "SELECT * FROM  evaluations where id_classe='$id_classe' and id_cours='$id_cours' and nom_evaluation='$nom_evaluation' ");


    // if (mysqli_num_rows($verifIntegrite) > 0) {
    //     $result['error'] = "Echec ! Une evaluation porte deja ce nom pour cette classe.";
    // } else {
        $sql = $con->query("INSERT INTO  edts (id_classe,jour,id_cours, debut_cours, fin_cours, matricule_prof) 
        VALUES ('$id_classe','$jour','$id_cours','$debut_cours','$fin_cours', '$matricule_prof') ");

        if ($sql) {
            $result['error'] = false;
            $result['message'] = "Cours ajouté avec succès dans l'emploi du temps !";
        } else {
            $result['error'] = true;
            $result['message'] = "Echec de l'ajout de du cours !";
        }
    // }
}

// CREATE ACTION - Periodes

if ($action == 'createPeriode') {

    $periode = $_POST['periode'];
    $debut = $_POST['debut'];
    $fin = $_POST['fin'];

        if ($debut > $fin) {
            $result['error'] = "La date de debut doit etre inferieure ";
            $result['message'] = "La date de debut doit etre inferieure ";
        }
        else {
            $verifIntegrite = mysqli_query($con, "SELECT * FROM periodes where debut='$debut' and fin='$fin' and periode='$periode'");

            if (mysqli_num_rows($verifIntegrite) > 0) 
            {
                $result['error'] = "L'evenement existe déja !";
                $result['message'] = "L'evenement existe déja !"; 
            }
            else 
            {
                $sql = $con->query("INSERT INTO periodes (debut, fin, periode) 
                VALUES ('$debut','$fin', '$periode') ");    

                if ($sql) {
                    $result['error'] = false;
                    $result['message'] = "Avenement ajouté avec succès !";
                } else {
                    $result['error'] = true;
                    $result['message'] = "Echec de l'ajout de l'evenement !";
                }
            }
        
        }
}

// CREATE ACTION - Notes

if ($action == 'createNote') {

    // $id_classe = 1;//$_POST['id_classe'];
    // $id_cours = 2 ;//$_POST['id_cours'];
    // $id_evalution = 3; //$_POST['id_evaluation'];

    // $elevesNotes[] = $_POST['eleveByClasse[]'];

    var_dump(json_decode($_POST['notesEleves']));

    // for ($i = 0; $i < 30; $i++) {
    //     $sql = $con->query("INSERT INTO  notes (id_classe,id_cours,id_evaluation, matricule_eleve, note) VALUES ('$id_classe','$id_cours','$id_evalution','$elevesNotes[$i].matricule', '$elevesNotes[$i].note') ");
    // }


    // if ($sql) {
    //     $result['error'] = false;
    //     $result['message'] = "Coefficient ajouté avec succès !";
    // } else {
    //     $result['error'] = true;
    //     $result['message'] = "Echec de l'ajout du coefficient !";
    // }
}
?>
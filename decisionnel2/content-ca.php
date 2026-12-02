<?php

// Chiffre d'affaire Previsionnel 
// Inscription
$cible_inscription=0;
$getCaCibleInscription= mysqli_query($con, "SELECT sum(total) as cap_inscription, sum(cantine) as cap_cantine, sum(transport) as cap_transport FROM `m_a_payer_inscription`");

while ($row = mysqli_fetch_array($getCaCibleInscription)) { 
    $cible_inscription=$row['cap_inscription'];
    $cible_inscription_scolarite=$row['cap_scolarite'];
    $cible_inscription_cantine=$row['cap_cantine'];
    $cible_inscription_transport=$row['cap_transport'];

}

// Scolarite
    // Mensuel
    $cible_scolarite_mensuel=0;
    $getCaCibleScolariteMensuel= mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_a_payer_scolarite_mensuel_ref` WHERE m_a_payer_scolarite_mensuel_ref.mois NOT IN ('Octobre')");

    while ($row = mysqli_fetch_array($getCaCibleScolariteMensuel)) { 
        $cible_scolarite_mensuel=$row['t_mens'];
        $cible_scolarite_mensuel_cantine=$row['t_mens_cantine'];
        $cible_scolarite_mensuel_transport=$row['t_mens_transport'];
        $cible_scolarite_mensuel_scolarite=$row['t_mens_scolarite'];


    }

     // Trimestre
     $cible_scolarite_trimestre=0;
     $getCaCibleScolariteTrimestre= mysqli_query($con, "SELECT SUM(total) as t_trim, sum(scolarite) as t_trim_scolarite, sum(cantine) as t_trim_cantine, sum(transport) as t_trim_transport FROM `m_a_payer_scolarite_trimestriel_ref` WHERE m_a_payer_scolarite_trimestriel_ref.mois NOT IN ('Octobre')");
 
     while ($row = mysqli_fetch_array($getCaCibleScolariteTrimestre)) { 
        $cible_scolarite_trimestre=$row['t_trim'];
        $cible_scolarite_trimestre_scolarite=$row['t_trim_scolarite'];
        $cible_scolarite_trimestre_cantine=$row['t_trim_cantine'];
        $cible_scolarite_trimestre_transport=$row['t_trim_transport'];

     }
      // Annuel
      $cible_scolarite_annuel=0;
      $getCaCibleScolariteAnnuel= mysqli_query($con, "SELECT SUM(total) as t_ann, sum(cantine) as t_ann_cantine, sum(transport) as t_ann_transport, sum(scolarite) as t_ann_scolarite FROM `m_a_payer_scolarite_annuel_ref` WHERE m_a_payer_scolarite_annuel_ref.mois NOT IN ('Octobre')");
  
      while ($row = mysqli_fetch_array($getCaCibleScolariteAnnuel)) { 
        $cible_scolarite_annuel=$row['t_ann'];
        $cible_scolarite_annuel_scolarite=$row['t_ann_scolarite'];
        $cible_scolarite_annuel_cantine=$row['t_ann_cantine'];
        $cible_scolarite_annuel_transport=$row['t_ann_transport'];

      }

// Chiffre d'affaire Cible 
$ca_cible=$cible_inscription+$cible_scolarite_mensuel+$cible_scolarite_trimestre+$cible_scolarite_annuel;
$ca_cible_cantine=$cible_inscription_cantine+$cible_scolarite_mensuel_cantine+$cible_scolarite_trimestre_cantine+$cible_scolarite_annuel_cantine;
$ca_cible_transport=$cible_inscription_transport+$cible_scolarite_mensuel_transport+$cible_scolarite_trimestre_transport+$cible_scolarite_annuel_transport;
$ca_cible_scolarite=$cible_inscription_scolarite+$cible_scolarite_mensuel_scolarite+$cible_scolarite_trimestre_scolarite+$cible_scolarite_annuel_scolarite;

// Prescolaire
$cible_inscription_pres=0;
$getCaCibleInscription_pres= mysqli_query($con, "SELECT sum(m_a_payer_inscription.total) as cap_inscription, sum(m_a_payer_inscription.cantine) as cap_cantine, sum(m_a_payer_inscription.transport) as cap_transport FROM `m_a_payer_inscription` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_inscription.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=1");
$getCaCibleInscription_elem= mysqli_query($con, "SELECT sum(m_a_payer_inscription.total) as cap_inscription, sum(m_a_payer_inscription.cantine) as cap_cantine, sum(m_a_payer_inscription.transport) as cap_transport FROM `m_a_payer_inscription` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_inscription.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=2");
$getCaCibleInscription_moy= mysqli_query($con, "SELECT sum(m_a_payer_inscription.total) as cap_inscription, sum(m_a_payer_inscription.cantine) as cap_cantine, sum(m_a_payer_inscription.transport) as cap_transport FROM `m_a_payer_inscription` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_inscription.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=3");
$getCaCibleInscription_sec= mysqli_query($con, "SELECT sum(m_a_payer_inscription.total) as cap_inscription, sum(m_a_payer_inscription.cantine) as cap_cantine, sum(m_a_payer_inscription.transport) as cap_transport FROM `m_a_payer_inscription` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_inscription.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=4");

// Prescolaire...
while ($row = mysqli_fetch_array($getCaCibleInscription_pres)) { 
    $cible_inscription_pres=$row['cap_inscription'];
    $cible_inscription_scolarite_pres=$row['cap_scolarite'];
    $cible_inscription_cantine_pres=$row['cap_cantine'];
    $cible_inscription_transport_pres=$row['cap_transport'];

}

// Elementaire...
while ($row = mysqli_fetch_array($getCaCibleInscription_elem)) { 
    $cible_inscription_elem=$row['cap_inscription'];
    $cible_inscription_scolarite_elem=$row['cap_scolarite'];
    $cible_inscription_cantine_elem=$row['cap_cantine'];
    $cible_inscription_transport_elem=$row['cap_transport'];

}

// Moyen...
while ($row = mysqli_fetch_array($getCaCibleInscription_moy)) { 
    $cible_inscription_moy=$row['cap_inscription'];
    $cible_inscription_scolarite_moy=$row['cap_scolarite'];
    $cible_inscription_cantine_moy=$row['cap_cantine'];
    $cible_inscription_transport_moy=$row['cap_transport'];

}

// secondaire...
while ($row = mysqli_fetch_array($getCaCibleInscription_sec)) { 
    $cible_inscription_sec=$row['cap_inscription'];
    $cible_inscription_scolarite_sec=$row['cap_scolarite'];
    $cible_inscription_cantine_sec=$row['cap_cantine'];
    $cible_inscription_transport_sec=$row['cap_transport'];

}

// Scolarite
    // Mensuel
    $cible_scolarite_mensuel_pres=0;
    $getCaCibleScolariteMensuel_pres= mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_a_payer_scolarite_mensuel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_mensuel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=1 AND m_a_payer_scolarite_mensuel_ref.mois NOT IN ('Octobre');");
    $getCaCibleScolariteMensuel_elem= mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_a_payer_scolarite_mensuel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_mensuel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=2 AND m_a_payer_scolarite_mensuel_ref.mois NOT IN ('Octobre');");
    $getCaCibleScolariteMensuel_moy= mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_a_payer_scolarite_mensuel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_mensuel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=3 AND m_a_payer_scolarite_mensuel_ref.mois NOT IN ('Octobre');");
    $getCaCibleScolariteMensuel_sec= mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite  FROM `m_a_payer_scolarite_mensuel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_mensuel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=4 AND m_a_payer_scolarite_mensuel_ref.mois NOT IN ('Octobre');");

    while ($row = mysqli_fetch_array($getCaCibleScolariteMensuel_pres)) { 
        $cible_scolarite_mensuel_pres=$row['t_mens'];
        $cible_scolarite_mensuel_cantine_pres=$row['t_mens_cantine'];
        $cible_scolarite_mensuel_transport_pres=$row['t_mens_transport'];
        $cible_scolarite_mensuel_scolarite_pres=$row['t_mens_scolarite'];
    }

    // Elem
    while ($row = mysqli_fetch_array($getCaCibleScolariteMensuel_elem)) { 
        $cible_scolarite_mensuel_elem=$row['t_mens'];
        $cible_scolarite_mensuel_cantine_elem=$row['t_mens_cantine'];
        $cible_scolarite_mensuel_transport_elem=$row['t_mens_transport'];
        $cible_scolarite_mensuel_scolarite_elem=$row['t_mens_scolarite'];
    }

    // Moy
    while ($row = mysqli_fetch_array($getCaCibleScolariteMensuel_moy)) { 
        $cible_scolarite_mensuel_moy=$row['t_mens'];
        $cible_scolarite_mensuel_cantine_moy=$row['t_mens_cantine'];
        $cible_scolarite_mensuel_transport_moy=$row['t_mens_transport'];
        $cible_scolarite_mensuel_scolarite_moy=$row['t_mens_scolarite'];
    }

    // Sec
    while ($row = mysqli_fetch_array($getCaCibleScolariteMensuel_sec)) { 
        $cible_scolarite_mensuel_sec=$row['t_mens'];
        $cible_scolarite_mensuel_cantine_sec=$row['t_mens_cantine'];
        $cible_scolarite_mensuel_transport_sec=$row['t_mens_transport'];
        $cible_scolarite_mensuel_scolarite_sec=$row['t_mens_scolarite'];
    }

     // Trimestre
     $cible_scolarite_trimestre_pres=0;
     $getCaCibleScolariteTrimestre_pres= mysqli_query($con, "SELECT SUM(total) as t_trim, sum(scolarite) as t_trim_scolarite, sum(cantine) as t_trim_cantine, sum(transport) as t_trim_transport FROM `m_a_payer_scolarite_trimestriel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_trimestriel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=1 AND m_a_payer_scolarite_trimestriel_ref.mois NOT IN ('Octobre')");
     $getCaCibleScolariteTrimestre_elem= mysqli_query($con, "SELECT SUM(total) as t_trim, sum(scolarite) as t_trim_scolarite, sum(cantine) as t_trim_cantine, sum(transport) as t_trim_transport FROM `m_a_payer_scolarite_trimestriel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_trimestriel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=2 AND m_a_payer_scolarite_trimestriel_ref.mois NOT IN ('Octobre')");
     $getCaCibleScolariteTrimestre_moy= mysqli_query($con, "SELECT SUM(total) as t_trim, sum(scolarite) as t_trim_scolarite, sum(cantine) as t_trim_cantine, sum(transport) as t_trim_transport FROM  `m_a_payer_scolarite_trimestriel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_trimestriel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasseWHERE classes.idNiveau=3 AND m_a_payer_scolarite_trimestriel_ref.mois NOT IN ('Octobre')");
     $getCaCibleScolariteTrimestre_sec= mysqli_query($con, "SELECT SUM(total) as t_trim, sum(scolarite) as t_trim_scolarite, sum(cantine) as t_trim_cantine, sum(transport) as t_trim_transport FROM `m_a_payer_scolarite_trimestriel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_trimestriel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=4 AND m_a_payer_scolarite_trimestriel_ref.mois NOT IN ('Octobre')");

     while ($row = mysqli_fetch_array($getCaCibleScolariteTrimestre)) { 
        $cible_scolarite_trimestre_pres=$row['t_trim'];
        $cible_scolarite_trimestre_scolarite_pres=$row['t_trim_scolarite'];
        $cible_scolarite_trimestre_cantine_pres=$row['t_trim_cantine'];
        $cible_scolarite_trimestre_transport_pres=$row['t_trim_transport'];

     }
      // Annuel
      $cible_scolarite_annuel_pres=0;
      $getCaCibleScolariteAnnuel_pres= mysqli_query($con, "SELECT SUM(total) as t_ann, sum(cantine) as t_ann_cantine, sum(transport) as t_ann_transport, sum(scolarite) as t_ann_scolarite FROM `m_a_payer_scolarite_annuel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_annuel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=1 AND m_a_payer_scolarite_annuel_ref.mois NOT IN ('Octobre');");
      $getCaCibleScolariteAnnuel_elem= mysqli_query($con, "SELECT SUM(total) as t_ann, sum(cantine) as t_ann_cantine, sum(transport) as t_ann_transport, sum(scolarite) as t_ann_scolarite FROM `m_a_payer_scolarite_annuel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_annuel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=2 AND m_a_payer_scolarite_annuel_ref.mois NOT IN ('Octobre');");
      $getCaCibleScolariteAnnuel_moy= mysqli_query($con, "SELECT SUM(total) as t_ann, sum(cantine) as t_ann_cantine, sum(transport) as t_ann_transport, sum(scolarite) as t_ann_scolarite FROM `m_a_payer_scolarite_annuel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_annuel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=3 AND m_a_payer_scolarite_annuel_ref.mois NOT IN ('Octobre');");
      $getCaCibleScolariteAnnuel_sec= mysqli_query($con, "SELECT SUM(total) as t_ann, sum(cantine) as t_ann_cantine, sum(transport) as t_ann_transport, sum(scolarite) as t_ann_scolarite FROM `m_a_payer_scolarite_annuel_ref` INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_annuel_ref.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=3 AND m_a_payer_scolarite_annuel_ref.mois NOT IN ('Octobre');");


      while ($row = mysqli_fetch_array($getCaCibleScolariteAnnuel_pres)) { 
        $cible_scolarite_annuel_pres=$row['t_ann'];
        $cible_scolarite_annuel_scolarite_pres=$row['t_ann_scolarite'];
        $cible_scolarite_annuel_cantine_pres=$row['t_ann_cantine'];
        $cible_scolarite_annuel_transport_pres=$row['t_ann_transport'];

      }

      while ($row = mysqli_fetch_array($getCaCibleScolariteAnnuel_elem)) { 
        $cible_scolarite_annuel_elem=$row['t_ann'];
        $cible_scolarite_annuel_scolarite_elem=$row['t_ann_scolarite'];
        $cible_scolarite_annuel_cantine_elem=$row['t_ann_cantine'];
        $cible_scolarite_annuel_transport_elem=$row['t_ann_transport'];

      }

      while ($row = mysqli_fetch_array($getCaCibleScolariteAnnuel_moy)) { 
        $cible_scolarite_annuel_moy=$row['t_ann'];
        $cible_scolarite_annuel_scolarite_moy=$row['t_ann_scolarite'];
        $cible_scolarite_annuel_cantine_moy=$row['t_ann_cantine'];
        $cible_scolarite_annuel_transport_moy=$row['t_ann_transport'];

      }

      while ($row = mysqli_fetch_array($getCaCibleScolariteAnnuel_sec)) { 
        $cible_scolarite_annuel_sec=$row['t_ann'];
        $cible_scolarite_annuel_scolarite_sec=$row['t_ann_scolarite'];
        $cible_scolarite_annuel_cantine_sec=$row['t_ann_cantine'];
        $cible_scolarite_annuel_transport_sec=$row['t_ann_transport'];

      }


// Chiffre d'affaire Cible pres
$ca_cible_pres=$cible_inscription_pres+$cible_scolarite_mensuel_pres+$cible_scolarite_trimestre_pres+$cible_scolarite_annuel_pres;
$ca_cible_cantine_pres=$cible_inscription_cantine_pres+$cible_scolarite_mensuel_cantine_pres+$cible_scolarite_trimestre_cantine_pres+$cible_scolarite_annuel_cantine_pres;
$ca_cible_transport_pres=$cible_inscription_transport_pres+$cible_scolarite_mensuel_transport_pres+$cible_scolarite_trimestre_transport_pres+$cible_scolarite_annuel_transport_pres;
$ca_cible_scolarite_pres=$cible_inscription_scolarite_pres+$cible_scolarite_mensuel_scolarite_pres+$cible_scolarite_trimestre_scolarite_pres+$cible_scolarite_annuel_scolarite_pres;


// Chiffre d'affaire Cible pres
$ca_cible_elem=$cible_inscription_elem+$cible_scolarite_mensuel_elem+$cible_scolarite_trimestre_elem+$cible_scolarite_annuel_elem;
$ca_cible_cantine_elem=$cible_inscription_cantine_elem+$cible_scolarite_mensuel_cantine_elem+$cible_scolarite_trimestre_cantine_elem+$cible_scolarite_annuel_cantine_elem;
$ca_cible_transport_elem=$cible_inscription_transport_elem+$cible_scolarite_mensuel_transport_elem+$cible_scolarite_trimestre_transport_elem+$cible_scolarite_annuel_transport_elem;
$ca_cible_scolarite_elem=$cible_inscription_scolarite_elem+$cible_scolarite_mensuel_scolarite_elem+$cible_scolarite_trimestre_scolarite_elem+$cible_scolarite_annuel_scolarite_elem;


// Chiffre d'affaire Cible pres
$ca_cible_moy=$cible_inscription_moy+$cible_scolarite_mensuel_moy+$cible_scolarite_trimestre_moy+$cible_scolarite_annuel_moy;
$ca_cible_cantine_moy=$cible_inscription_cantine_moy+$cible_scolarite_mensuel_cantine_moy+$cible_scolarite_trimestre_cantine_moy+$cible_scolarite_annuel_cantine_moy;
$ca_cible_transport_moy=$cible_inscription_transport_moy+$cible_scolarite_mensuel_transport_moy+$cible_scolarite_trimestre_transport_moy+$cible_scolarite_annuel_transport_moy;
$ca_cible_scolarite_moy=$cible_inscription_scolarite_moy+$cible_scolarite_mensuel_scolarite_moy+$cible_scolarite_trimestre_scolarite_moy+$cible_scolarite_annuel_scolarite_moy;


// Chiffre d'affaire Cible pres
$ca_cible_sec=$cible_inscription_sec+$cible_scolarite_mensuel_sec+$cible_scolarite_trimestre_sec+$cible_scolarite_annuel_sec;
$ca_cible_cantine_sec=$cible_inscription_cantine_sec+$cible_scolarite_mensuel_cantine_sec+$cible_scolarite_trimestre_cantine_sec+$cible_scolarite_annuel_cantine_sec;
$ca_cible_transport_sec=$cible_inscription_transport_sec+$cible_scolarite_mensuel_transport_sec+$cible_scolarite_trimestre_transport_sec+$cible_scolarite_annuel_transport_sec;
$ca_cible_scolarite_sec=$cible_inscription_scolarite_sec+$cible_scolarite_mensuel_scolarite_sec+$cible_scolarite_trimestre_scolarite_sec+$cible_scolarite_annuel_scolarite_sec;

// End CA Previsionnel


// Encaissement total
    // Encaissement Inscription
    $encaissement_inscription=0;
    $getEncaissementInscription= mysqli_query($con, "SELECT SUM(total) as t_enc_ins, SUM(cantine) as t_enc_ins_cantine, SUM(scolarite) as t_enc_ins_scolarite, SUM(transport) as t_enc_ins_transport FROM `m_paye_inscription`;");
    $getEncaissementInscription_pres= mysqli_query($con, "SELECT SUM(total) as t_enc_ins FROM `m_paye_inscription` INNER JOIN eleves23 ON eleves23.matricule=m_paye_inscription.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=1");
    $getEncaissementInscription_elem= mysqli_query($con, "SELECT SUM(total) as t_enc_ins FROM `m_paye_inscription` INNER JOIN eleves23 ON eleves23.matricule=m_paye_inscription.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=2");
    $getEncaissementInscription_moy= mysqli_query($con, "SELECT SUM(total) as t_enc_ins FROM `m_paye_inscription` INNER JOIN eleves23 ON eleves23.matricule=m_paye_inscription.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=3");
    $getEncaissementInscription_sec= mysqli_query($con, "SELECT SUM(total) as t_enc_ins FROM `m_paye_inscription` INNER JOIN eleves23 ON eleves23.matricule=m_paye_inscription.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=4");
    
    while ($row = mysqli_fetch_array($getEncaissementInscription)) { 
        $encaissement_inscription=$row['t_enc_ins'];
        $encaissement_inscription_cantine=$row['t_enc_ins_cantine'];
        $encaissement_inscription_transport=$row['t_enc_ins_transport'];
        $encaissement_inscription_scolarite=$row['t_enc_ins_scolarite'];

    }
    
    while ($row = mysqli_fetch_array($getEncaissementInscription_pres)) { 
        $encaissement_inscription_pres=$row['t_enc_ins'];
    }
    while ($row = mysqli_fetch_array($getEncaissementInscription_elem)) { 
        $encaissement_inscription_elem=$row['t_enc_ins'];
    }
    while ($row = mysqli_fetch_array($getEncaissementInscription_moy)) { 
        $encaissement_inscription_moy=$row['t_enc_ins'];
    }
    while ($row = mysqli_fetch_array($getEncaissementInscription_sec)) { 
        $encaissement_inscription_sec=$row['t_enc_ins'];
    }

   
    // Scolarite

    // Mensuel
    $encaissement_scolarite_mensuel=0;
    $getEncaissementScolariteMensuel= mysqli_query($con, "SELECT SUM(total) as t_mens, sum(cantine) as t_mens_cantine, sum(transport) as t_mens_transport, sum(scolarite) as t_mens_scolarite FROM `m_paye_scolarite_mensuel`");
    $getEncaissementScolariteMensuel_pres= mysqli_query($con, "SELECT SUM(total) as t_mens FROM `m_paye_scolarite_mensuel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_mensuel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=1");
    $getEncaissementScolariteMensuel_elem= mysqli_query($con, "SELECT SUM(total) as t_mens FROM `m_paye_scolarite_mensuel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_mensuel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=2");
    $getEncaissementScolariteMensuel_moy= mysqli_query($con, "SELECT SUM(total) as t_mens FROM `m_paye_scolarite_mensuel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_mensuel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=3");
    $getEncaissementScolariteMensuel_sec= mysqli_query($con, "SELECT SUM(total) as t_mens FROM `m_paye_scolarite_mensuel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_mensuel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=4");


    while ($row = mysqli_fetch_array($getEncaissementScolariteMensuel)) { 
        $encaissement_scolarite_mensuel=$row['t_mens'];
        $encaissement_scolarite_mensuel_cantine=$row['t_mens_cantine'];
        $encaissement_scolarite_mensuel_scolarite=$row['t_mens_scolarite'];
        $encaissement_scolarite_mensuel_transport=$row['t_mens_transport'];

    }
    while ($row = mysqli_fetch_array($getEncaissementScolariteMensuel_pres)) { 
        $encaissement_scolarite_mensuel_pres=$row['t_mens'];
    }
    while ($row = mysqli_fetch_array($getEncaissementScolariteMensuel_elem)) { 
        $encaissement_scolarite_mensuel_elem=$row['t_mens'];
    }
    while ($row = mysqli_fetch_array($getEncaissementScolariteMensuel_moy)) { 
        $encaissement_scolarite_mensuel_moy=$row['t_mens'];
    }
    while ($row = mysqli_fetch_array($getEncaissementScolariteMensuel_sec)) { 
        $encaissement_scolarite_mensuel_sec=$row['t_mens'];
    }

     // Trimestre
     $encaissement_scolarite_trimestriel=0;
     $getEncaissementScolariteTrimestre= mysqli_query($con, "SELECT SUM(total) as t_trim, sum(cantine) as t_trim_cantine, sum(transport) as t_trim_transport, sum(scolarite) as t_trim_scolarite FROM `m_paye_scolarite_trimestriel`");
     $getEncaissementScolariteTrimestre_pres= mysqli_query($con, "SELECT SUM(total) as t_trim FROM `m_paye_scolarite_trimestriel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_trimestriel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=1");
     $getEncaissementScolariteTrimestre_elem= mysqli_query($con, "SELECT SUM(total) as t_trim FROM `m_paye_scolarite_trimestriel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_trimestriel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=2");
     $getEncaissementScolariteTrimestre_moy= mysqli_query($con, "SELECT SUM(total) as t_trim FROM `m_paye_scolarite_trimestriel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_trimestriel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=3");
     $getEncaissementScolariteTrimestre_sec= mysqli_query($con, "SELECT SUM(total) as t_trim FROM `m_paye_scolarite_trimestriel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_trimestriel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=4");


     while ($row = mysqli_fetch_array($getEncaissementScolariteTrimestre)) { 
         $encaissement_scolarite_trimestriel=$row['t_trim'];
         $encaissement_scolarite_trimestriel_cantine=$row['t_trim_cantine'];
         $encaissement_scolarite_trimestriel_transport=$row['t_trim_transport'];
         $encaissement_scolarite_trimestriel_scolarite=$row['t_trim_scolarite'];

     }
     while ($row = mysqli_fetch_array($getEncaissementScolariteTrimestre_pres)) { 
        $encaissement_scolarite_trimestriel_pres=$row['t_trim'];
    }
    while ($row = mysqli_fetch_array($getEncaissementScolariteTrimestre_elem)) { 
        $encaissement_scolarite_trimestriel_elem=$row['t_trim'];
    }
    while ($row = mysqli_fetch_array($getEncaissementScolariteTrimestre_moy)) { 
        $encaissement_scolarite_trimestriel_moy=$row['t_trim'];
    }
    while ($row = mysqli_fetch_array($getEncaissementScolariteTrimestre_sec)) { 
        $encaissement_scolarite_trimestriel_sec=$row['t_trim'];
    }
      // Annuel
      $encaissement_scolarite_annuel=0;
    $getEncaissementScolariteAnnuel= mysqli_query($con, "SELECT SUM(total) as t_ann, sum(cantine) as t_ann_cantine, sum(transport) as t_ann_transport, sum(scolarite) as t_ann_scolarite FROM `m_paye_scolarite_annuel`");
    $getEncaissementScolariteAnnuel_pres= mysqli_query($con, "SELECT SUM(total) as t_ann FROM `m_paye_scolarite_annuel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_annuel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=1");
    $getEncaissementScolariteAnnuel_elem= mysqli_query($con, "SELECT SUM(total) as t_ann FROM `m_paye_scolarite_annuel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_annuel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=2");
    $getEncaissementScolariteAnnuel_moy= mysqli_query($con, "SELECT SUM(total) as t_ann FROM `m_paye_scolarite_annuel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_annuel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=3");
    $getEncaissementScolariteAnnuel_sec= mysqli_query($con, "SELECT SUM(total) as t_ann FROM `m_paye_scolarite_annuel` INNER JOIN eleves23 ON eleves23.matricule=m_paye_scolarite_annuel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse WHERE classes.idNiveau=4");


    while ($row = mysqli_fetch_array($getEncaissementScolariteAnnuel)) { 
        $encaissement_scolarite_annuel=$row['t_ann'];
        $encaissement_scolarite_annuel_cantine=$row['t_ann_cantine'];
        $encaissement_scolarite_annuel_transport=$row['t_ann_transport'];
        $encaissement_scolarite_annuel_scolarite=$row['t_ann_scolarite'];

        
    }
    while ($row = mysqli_fetch_array($getEncaissementScolariteAnnuel_pres)) { 
        $encaissement_scolarite_annuel_pres=$row['t_ann'];
    }  
    while ($row = mysqli_fetch_array($getEncaissementScolariteAnnuel_elem)) { 
        $encaissement_scolarite_annuel_elem=$row['t_ann'];
    }
    while ($row = mysqli_fetch_array($getEncaissementScolariteAnnuel_moy)) { 
        $encaissement_scolarite_annuel_moy=$row['t_ann'];
    }
    while ($row = mysqli_fetch_array($getEncaissementScolariteAnnuel_sec)) { 
        $encaissement_scolarite_annuel_sec=$row['t_ann'];
    }

    // CA realisé

    $ca_realise=0;
    $ca_realise=$encaissement_inscription+$encaissement_scolarite_mensuel+$encaissement_scolarite_trimestriel+$encaissement_scolarite_annuel;
    
    $ca_realise_cantine=$encaissement_inscription_cantine+$encaissement_scolarite_mensuel_cantine+$encaissement_scolarite_trimestriel_cantine+$encaissement_scolarite_annuel_cantine;
    $ca_realise_transport=$encaissement_inscription_transport+$encaissement_scolarite_mensuel_transport+$encaissement_scolarite_trimestriel_transport+$encaissement_scolarite_annuel_transport;
    $ca_realise_scolarite=$encaissement_inscription_scolarite+$encaissement_scolarite_mensuel_scolarite+$encaissement_scolarite_trimestriel_scolarite+$encaissement_scolarite_annuel_scolarite;

    $ca_realise_pres=$encaissement_inscription_pres+$encaissement_scolarite_mensuel_pres+$encaissement_scolarite_trimestriel_pres+$encaissement_scolarite_annuel_pres;
    $ca_realise_elem=$encaissement_inscription_elem+$encaissement_scolarite_mensuel_elem+$encaissement_scolarite_trimestriel_elem+$encaissement_scolarite_annuel_elem;
    $ca_realise_moy=$encaissement_inscription_moy+$encaissement_scolarite_mensuel_moy+$encaissement_scolarite_trimestriel_moy+$encaissement_scolarite_annuel_moy;
    $ca_realise_sec=$encaissement_inscription_sec+$encaissement_scolarite_mensuel_sec+$encaissement_scolarite_trimestriel_sec+$encaissement_scolarite_annuel_sec;



// Encaissement frais de scolarite mensuel
  // Mensuel
  $encaissement_scol_mensuel=0;
  $getEncaissementScolMensuel= mysqli_query($con, "SELECT SUM(scolarite) as t_mens FROM `m_paye_scolarite_mensuel`");

  while ($row = mysqli_fetch_array($getEncaissementScolMensuel)) { 
      $encaissement_scol_mensuel=$row['t_mens'];
  }

   // Trimestre
   $encaissement_scol_trimestriel=0;
   $getEncaissementScolTrimestre= mysqli_query($con, "SELECT SUM(scolarite) as t_trim FROM `m_paye_scolarite_trimestriel`");

   while ($row = mysqli_fetch_array($getEncaissementScolTrimestre)) { 
       $encaissement_scol_trimestriel=$row['t_trim'];
   }
    // Annuel
    $encaissement_scol_annuel=0;
  $getEncaissementScolAnnuel= mysqli_query($con, "SELECT SUM(scolarite) as t_ann FROM `m_paye_scolarite_annuel`");

  while ($row = mysqli_fetch_array($getEncaissementScolAnnuel)) { 
      $encaissement_scol_annuel=$row['t_ann'];
  }

//Encaissement total scolarite
$total_f_scolarite=$encaissement_scolarite_mensuel+$encaissement_scolarite_trimestriel+$encaissement_scolarite_annuel;
$total_f_mensualite=$encaissement_scol_mensuel+ $encaissement_scol_trimestriel+$encaissement_scol_annuel;
//Encaissement Total
$total_encaissements=$encaissement_inscription+ $encaissement_scolarite_mensuel+$encaissement_scolarite_trimestriel+$encaissement_scolarite_annuel;

// Cumule des dettes

// Inscription
$dettes_inscription=0;
$getDettesInscription= mysqli_query($con, "SELECT SUM(total) as t_dettes_ins FROM `dettes_inscription`");

while ($row = mysqli_fetch_array($getDettesInscription)) { 
    $dettes_inscription=$row['t_dettes_ins'];
}

// Scolarite
$dettes_scolarite=0;
$getDettesScolarite= mysqli_query($con, "SELECT SUM(total) as t_dettes_sco FROM `dettes_scolarite`");

while ($row = mysqli_fetch_array($getDettesScolarite)) { 
    $dettes_scolarite=$row['t_dettes_sco'];
}

$total_dettes=$dettes_inscription+$dettes_scolarite;

// Cumule Revenu Cantine
 // Mensuel
 $encaissement_cantine_mensuel=0;
 $getEncaissementCantineMensuel= mysqli_query($con, "SELECT SUM(cantine) as t_cantine FROM `m_paye_scolarite_mensuel`");

 while ($row = mysqli_fetch_array($getEncaissementCantineMensuel)) { 
     $encaissement_cantine_mensuel=$row['t_cantine'];
 }

  // Trimestre
  $encaissement_cantine_trimestriel=0;
  $getEncaissementCantineTrimestre= mysqli_query($con, "SELECT SUM(cantine) as t_cantine FROM `m_paye_scolarite_trimestriel`");

  while ($row = mysqli_fetch_array($getEncaissementCantineTrimestre)) { 
      $encaissement_cantine_trimestriel=$row['t_cantine'];
  }
   // Annuel
   $encaissement_cantine_annuel=0;
 $getEncaissementCantineAnnuel= mysqli_query($con, "SELECT SUM(cantine) as t_cantine FROM `m_paye_scolarite_annuel`");

 while ($row = mysqli_fetch_array($getEncaissementCantineAnnuel)) { 
     $encaissement_cantine_annuel=$row['t_cantine'];
 }
  // Mensuel
  $encaissement_cantine_mensuel=0;
  $getEncaissementCantineMensuel= mysqli_query($con, "SELECT SUM(cantine) as t_cantine FROM `m_paye_scolarite_mensuel`");
 
  while ($row = mysqli_fetch_array($getEncaissementCantineMensuel)) { 
      $encaissement_cantine_mensuel=$row['t_cantine'];
  }

// Cumule Revenu Transport
 // Mensuel
 $encaissement_transport_mensuel=0;
 $getEncaissementTransportMensuel= mysqli_query($con, "SELECT SUM(transport) as t_transport FROM `m_paye_scolarite_mensuel`");

 while ($row = mysqli_fetch_array($getEncaissementTransportMensuel)) { 
     $encaissement_transport_mensuel=$row['t_transport'];
 }

   // Trimestre
   $encaissement_transport_trimestriel=0;
   $getEncaissementTransportTrimestre= mysqli_query($con, "SELECT SUM(transport) as t_transport FROM `m_paye_scolarite_trimestriel`");
 
   while ($row = mysqli_fetch_array($getEncaissementTransportTrimestre)) { 
       $encaissement_transport_trimestriel=$row['t_transport'];
   }
    // Annuel
    $encaissement_transport_annuel=0;
  $getEncaissementTransportAnnuel= mysqli_query($con, "SELECT SUM(transport) as t_transport FROM `m_paye_scolarite_annuel`");
 
  while ($row = mysqli_fetch_array($getEncaissementTransportAnnuel)) { 
      $encaissement_transport_annuel=$row['t_transport'];
  }

  // Cumule Cantine et Transport
  $total_f_cantine=$encaissement_cantine_mensuel+$encaissement_cantine_trimestriel+$encaissement_cantine_annuel;
  $total_f_transport=$encaissement_transport_mensuel+$encaissement_transport_trimestriel+$encaissement_transport_annuel;

  // Encaissement droit inscription
  // Pourcentages
  // Encaissement globale
  // pourcentage CA
    $p_encaissements=0;
    $p_dettes=0;
    $p_f_inscription=0;
    $p_f_scolarite=0;
    $p_f_service=0;
    $p_f_transport=0;
    $p_f_cantine=0;
    $p_f_d_inscription=0;
    $p_f_mensualite=0;

    $p_cap_pres=0;
    $p_cap_elem=0;
    $p_cap_moy=0;
    $p_cap_sec=0;

    $p_car_pres=0;
    $p_car_elem=0;
    $p_car_moy=0;
    $p_car_sec=0;

    $p_cap_pres=round((($ca_cible_pres/$ca_cible)*100),1);
    $p_cap_elem=round((($ca_cible_elem/$ca_cible)*100),1);
    $p_cap_moy=round((($ca_cible_moy/$ca_cible)*100),1);
    $p_cap_sec=round((($ca_cible_sec/$ca_cible)*100),1);

    $p_car_pres=round((($ca_realise_pres/$ca_realise)*100),1);
    $p_car_elem=round((($ca_realise_elem/$ca_realise)*100),1);
    $p_car_moy=round((($ca_realise_moy/$ca_realise)*100),1);
    $p_car_sec=round((($ca_realise_sec/$ca_realise)*100),1);

?>
<div class="main-content app-content mt-0">
                <div class="side-app">

                    <!-- CONTAINER -->
                    <div class="main-container container-fluid">

                        <!-- PAGE-HEADER -->
                        <div class="page-header">
                            <h1 class="page-title">Chiffre d'affaires cumulé (YTD)</h1>
                            <div>
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0)">Accueil</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Tableau de bord</li>
                                </ol>
                            </div>
                        </div>
                        <!-- PAGE-HEADER END -->
                        <!-- ROW OPEN -->
                
                        <div class="row">
                            <!-- Previsionnel -->
                            <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title fw-semibold">Prévisionnel</h4>
                                            </div>
                                            <div class="card-body pb-0" style="background-color:#F7F7F7">
                                                <div class="col-xl-12 col-md-12 col-lg-12">
                                                    <div class="card">
                                                        <div class="card-body text-center">
                                                            <h4 style="color:darkred; font-weight:bold" class="">Prévision 2022-2023</h4>
                                                            <h3 class="text-dark counter mt-0 mb-3 number-font"><?php echo number_format($ca_cible, 0, ',', ' ').' XOF';?></h3>
                                                            <div class="progress h-1 mt-0 mb-2">
                                                                <div class="progress-bar progress-bar-striped bg-primary" style="width: 100%;" role="progressbar"></div>
                                                            </div>
                                                            <div class="row mt-4">
                                                                <div class="col text-center"> <span class="text-muted"><b>Scolarite</b></span>
                                                                    <h6 class="fw-normal mt-2 mb-0 number-font1"><b><?php echo number_format($ca_cible_scolarite, 0, ',', ' ');?></b></h6>
                                                                </div>
                                                                <div class="col text-center"> <span class="text-muted"><b>Cantine</b></span>
                                                                    <h6 class="fw-normal mt-2 mb-0 number-font2"><b><?php echo number_format($ca_cible_cantine, 0, ',', ' ');?></b></h6>
                                                                </div>
                                                                <div class="col text-center"> <span class="text-muted"><b>Transport</b></span>
                                                                    <h6 class="fw-normal mt-2 mb-0 number-font3"><b><?php echo number_format($ca_cible_transport, 0, ',', ' ');?></b></h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="container">

                                                            <div class="row">
                                                            <div class="col-6">
                                                                    <div class="card" style="background-color:#F7F7F7">
                                                                        <div class="card-body p-4">
                                                                            <h4 class="mb-2 fw-normal mt-2"><?php echo number_format($ca_cible_pres, 0, ',', ' ');?></h4>
                                                                            <h6 class="fw-normal mb-0"><b>Prescolaire (<strong style="color:brown"><?php echo $p_cap_pres.'%';?></strong>)</b></h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="card" style="background-color:#F7F7F7">
                                                                        <div class="card-body p-4">
                                                                        <h4 class="mb-2 fw-normal mt-2"><?php echo number_format($ca_cible_elem, 0, ',', ' ');?></h4>
                                                                            <h6 class="fw-normal mb-0"><b>Elementaire (<strong style="color:brown"><?php echo $p_cap_elem.'%';?></strong>)</b></h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="card" style="background-color:#F7F7F7">
                                                                        <div class="card-body p-4">
                                                                        <h4 class="mb-2 fw-normal mt-2"><?php echo number_format($ca_cible_moy, 0, ',', ' ');?></h4>
                                                                            <h6 class="fw-normal mb-0"><b>Moyen (<strong style="color:brown"><?php echo $p_cap_moy.'%';?></strong>)</b></h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                 <div class="col-6">
                                                                    <div class="card" style="background-color:#F7F7F7">
                                                                        <div class="card-body p-4">
                                                                        <h4 class="mb-2 fw-normal mt-2"><?php echo number_format($ca_cible_sec, 0, ',', ' ');?></h4>
                                                                            <h6 class="fw-normal mb-0"><b>Secondaire (<strong style="color:brown"><?php echo $p_cap_sec.'%';?></strong>)</b></h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                
                                                        </div>
                                                        
                                                        
                                                        </div>
                                                    
                                                </div>
                                            </div>

                                            <!-- cycle -->
                                   

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title fw-semibold">Réalisé</h4>
                                            </div>
                                            <div class="card-body pb-0" style="background-color:#F7F7F7">
                                                <div class="col-xl-12 col-md-12 col-lg-12">
                                                    <div class="card">
                                                        <div class="card-body text-center">
                                                            <h4 style="color:green; font-weight:bold" class="">Réalisé 2022-2023</h4>
                                                            <h3 class="text-dark counter mt-0 mb-3 number-font"><?php echo number_format($ca_realise, 0, ',', ' ').' XOF';?></h3>
                                                            <div class="progress h-1 mt-0 mb-2">
                                                                <div class="progress-bar progress-bar-striped bg-success" style="width: 40%;" role="progressbar"></div>
                                                            </div>
                                                            <div class="row mt-4">
                                                                <div class="col text-center"> <span class="text-muted"><b>Scolarite</b></span>
                                                                    <h6 class="fw-normal mt-2 mb-0 number-font1"><b><?php echo number_format($ca_realise_scolarite, 0, ',', ' ');?></b></h6>
                                                                </div>
                                                                <div class="col text-center"> <span class="text-muted"><b>Cantine</b></span>
                                                                    <h6 class="fw-normal mt-2 mb-0 number-font2"><b><?php echo number_format($ca_realise_cantine, 0, ',', ' ');?></b></h6>
                                                                </div>
                                                                <div class="col text-center"> <span class="text-muted"><b>Transport</b></span>
                                                                    <h6 class="fw-normal mt-2 mb-0 number-font3"><b><?php echo number_format($ca_realise_transport, 0, ',', ' ');?></b></h6>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="container">

                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <div class="card" style="background-color:#F7F7F7">
                                                                        <div class="card-body p-4">
                                                                            <h4 class="mb-2 fw-normal mt-2"><?php echo number_format($ca_realise_pres, 0, ',', ' ');?></h4>
                                                                            <h6 class="fw-normal mb-0"><b>Prescolaire (<strong style="color:#09AD95"><?php echo $p_car_pres.'%';?></strong>)</b></h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="card" style="background-color:#F7F7F7">
                                                                        <div class="card-body p-4">
                                                                        <h4 class="mb-2 fw-normal mt-2"><?php echo number_format($ca_realise_elem, 0, ',', ' ');?></h4>
                                                                            <h6 class="fw-normal mb-0"><b>Elementaire (<strong style="color:#09AD95"><?php echo $p_car_elem.'%';?></strong>)</b></h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="card" style="background-color:#F7F7F7">
                                                                        <div class="card-body p-4">
                                                                        <h4 class="mb-2 fw-normal mt-2"><?php echo number_format($ca_realise_moy, 0, ',', ' ');?></h4>
                                                                            <h6 class="fw-normal mb-0"><b>Moyen (<strong style="color:#09AD95"><?php echo $p_car_moy.'%';?></strong>)</b></h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                 <div class="col-6">
                                                                    <div class="card" style="background-color:#F7F7F7">
                                                                        <div class="card-body p-4">
                                                                        <h4 class="mb-2 fw-normal mt-2"><?php echo number_format($ca_realise_sec, 0, ',', ' ');?></h4>
                                                                            <h6 class="fw-normal mb-0"><b>Secondaire (<strong style="color:#09AD95"><?php echo $p_car_sec.'%';?></strong>)</b></h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                
                                                        </div>

                                                    </div>
                                                    
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Realise -->
                        </div>
                            </div>
                            <!-- COL END -->
                            <div class="col-sm-12 col-md-12 col-lg-12 col-xl-3">
                                <div class="card overflow-hidden">
                                    <!-- <div class="card-body pb-0 bg-recentorder">
                                         <h3 class="card-title text-white">Suivi indicateur </h3> -->
                                        <!-- <div class="chartjs-wrapper-demo">
                                            <canvas id="recentorders"></canvas>
                                        </div> 
                                    </div> -->
                                    <div id="flotback-chart" class="flot-background"></div>
                                    <!-- <div class="card-body">
                                        <div class="d-flex mb-4 mt-3">
                                            <div
                                                class="avatar avatar-md bg-secondary-transparent text-secondary bradius me-3">
                                                <i class="fe fe-check"></i>
                                            </div>
                                            <div class="">
                                                <h6 class="mb-1 fw-semibold">Indicateur 1</h6>
                                                <p class="fw-normal fs-12"> <span class="text-success">6.5%</span>
                                                    evolution </p>
                                            </div>
                                            <div class=" ms-auto my-auto">
                                                <p class="fw-bold fs-20"> Chiffre </p>
                                            </div>
                                        </div>
                                        <div class="d-flex">
                                            <div class="avatar  avatar-md bg-pink-transparent text-pink bradius me-3">
                                                <i class="fe fe-x"></i>
                                            </div>
                                            <div class="">
                                                <h6 class="mb-1 fw-semibold">Indicateur 2</h6>
                                                <p class="fw-normal fs-12"> <span class="text-success">22%</span>
                                                    evolution </p>
                                            </div>
                                            <div class=" ms-auto my-auto">
                                                <p class="fw-bold fs-20 mb-0"> Chiffre </p>
                                            </div>
                                        </div>
                                    </div> -->
                                </div>
                            </div>
                            <!-- COL END -->
                        </div>
                        <!-- ROW-2 END

                    </div>
                     CONTAINER END -->
                </div>
            </div>
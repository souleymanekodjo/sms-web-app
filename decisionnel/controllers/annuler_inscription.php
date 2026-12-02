<?php
include ('../config/app.php');

if (isset($_POST['cancelInscription'])) 
{

  $matricule=$_POST['matricule'];

  // Get ancien ID classe
  $getPreviousClasse = mysqli_query($con, "SELECT idClasse FROM eleves22 WHERE matricule='$matricule'");
            
  while ($row = mysqli_fetch_array($getPreviousClasse)) {
      $id_ancienne_classe=$row['idClasse'];
  }
  // echo $id_ancienne_classe;die;

  // echo $matricule;die;
  $sql =  $con->query("DELETE FROM `m_paye_scolarite_mensuel` WHERE matricule='$matricule'");
  $sql =  $con->query("DELETE FROM `m_a_payer_inscription` WHERE matricule='$matricule'");
  $sql =  $con->query("DELETE FROM `m_a_payer_scolarite_annuel` WHERE matricule='$matricule'");
  $sql =  $con->query("DELETE FROM `m_a_payer_scolarite_annuel_ref` WHERE matricule='$matricule'");
  $sql =  $con->query("DELETE FROM `m_a_payer_scolarite_mensuel` WHERE matricule='$matricule'");
  $sql =  $con->query("DELETE FROM `m_a_payer_scolarite_mensuel_ref` WHERE matricule='$matricule'");
  $sql =  $con->query("DELETE FROM `m_a_payer_scolarite_trimestriel` WHERE matricule='$matricule'");
  $sql =  $con->query("DELETE FROM `m_a_payer_scolarite_trimestriel_ref` WHERE matricule='$matricule'");
  $sql =  $con->query("DELETE FROM `m_paye_inscription` WHERE matricule='$matricule'");
  $sql =  $con->query("DELETE FROM `m_paye_scolarite_annuel` WHERE matricule='$matricule'");
  $sql =  $con->query("DELETE FROM `m_paye_scolarite_mensuel` WHERE matricule='$matricule'");
  $sql =  $con->query("DELETE FROM `m_paye_scolarite_trimestriel` WHERE matricule='$matricule'");
  $sql =  $con->query("DELETE FROM `m_ref_paye_inscription` WHERE matricule='$matricule'");
  $sql =  $con->query("DELETE FROM `dettes_inscription` WHERE matricule='$matricule'");
  $sql =  $con->query("DELETE FROM `dettes_scolarite` WHERE matricule='$matricule'");
  $sql =  $con->query("DELETE FROM `d_echeancier` WHERE matricule='$matricule'");
  $sql =  $con->query("DELETE FROM `d_certificat_scolarite` WHERE matricule='$matricule'");
  $sql =  $con->query("DELETE FROM `d_quittances_scolarite` WHERE matricule='$matricule'");
  $sql =  $con->query("DELETE FROM `d_quittances_inscription` WHERE matricule='$matricule'");


  $sql =  $con->query("UPDATE eleves23 SET anneeScolaire='2021-2022', idClasse='$id_ancienne_classe' WHERE matricule='$matricule'");
  $sql =  $con->query("UPDATE abonnements_cantine SET abonnement='0'  WHERE matricule='$matricule'");
  $sql =  $con->query("UPDATE abonnements_transport SET abonnement='0' WHERE matricule='$matricule'");


  $_SESSION['errorMsg']=false;
  $_SESSION['successMsg']=true;
  $_SESSION['message'] ="L'annulation de l'inscription est prise en avec succès !! ";
  header("Location: ../liste_eleves");
}
?>
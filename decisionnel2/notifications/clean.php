<?php
  include ('../config/app.php');

$sql =  $con->query("TRUNCATE TABLE `m_paye_scolarite_mensuel`");
$sql =  $con->query("TRUNCATE TABLE `m_a_payer_inscription`");
$sql =  $con->query("TRUNCATE TABLE `m_a_payer_scolarite_annuel`");
$sql =  $con->query("TRUNCATE TABLE `m_a_payer_scolarite_annuel_ref`");
$sql =  $con->query("TRUNCATE TABLE `m_a_payer_scolarite_mensuel`");
$sql =  $con->query("TRUNCATE TABLE `m_a_payer_scolarite_mensuel_ref`");
$sql =  $con->query("TRUNCATE TABLE `m_a_payer_scolarite_trimestriel`");
$sql =  $con->query("TRUNCATE TABLE `m_a_payer_scolarite_trimestriel_ref`");
$sql =  $con->query("TRUNCATE TABLE `m_paye_inscription`");
$sql =  $con->query("TRUNCATE TABLE `m_paye_scolarite_annuel`");
$sql =  $con->query("TRUNCATE TABLE `m_paye_scolarite_mensuel`");
$sql =  $con->query("TRUNCATE TABLE `m_paye_scolarite_trimestriel`");
$sql =  $con->query("TRUNCATE TABLE `m_ref_paye_inscription`");
$sql =  $con->query("TRUNCATE TABLE `dettes_inscription`");
$sql =  $con->query("TRUNCATE TABLE `dettes_scolarite`");
$sql =  $con->query("UPDATE eleves23 SET anneeScolaire='2021-2022'");
$sql =  $con->query("UPDATE abonnements_cantine SET abonnement='0'");
$sql =  $con->query("UPDATE abonnements_transport SET abonnement='0'");




header("Location: ../dashboard");
?>
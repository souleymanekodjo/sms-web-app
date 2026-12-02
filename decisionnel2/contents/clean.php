<?php 
include('config/app.php');
session_start();
$codeFc='FC-MFB-2022-1';
$sql = $con->query("DELETE FROM calcul_fc_encours where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM calcul_fc_encours_simulation where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM calcul_fc_valides where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM deadlines_fc where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM directions_initialises where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM directions_notees where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM directions_notees_validees where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM directions_notees_rejetees where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM directions_notees_signees where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM directions_notees_signees_ref where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM directions_notees_confirmees where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM directions_notees_confirmees_ref where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM etats where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM etats_initiaux where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM etats_notes where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM etats_signes where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM approbation_paiement where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_initialisation_directions where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_initialisation_directions_ref where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_initialisation_directions_encours where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_notes_signees_sg_ministere where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_notes_signees_sg_ministere_ref where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_notes_signees_sg_tresor where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_notes_signees_sg_tresor_ref where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_initialisation_directions_encours_ref where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_en_cours_initialisation where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_en_cours_initialisation_ref where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_initialisation_directions_maj where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_initialisation_directions_maj_ref where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_initialisation_directions_archive_drh where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_en_cours_notation where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_initialises where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_initialises_clotures where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_initialises_clotures_ref where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_initialises_ref where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_notees_enregistrees where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_notees_enregistrees_ref where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_notes_finaux where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_notes_rejetees where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_notes_rejetees_ref where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_notes_finaux_ref where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_notes_signees_tresor where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_notes_signees_tresor_ref where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM signatures where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM signatures_etats where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_notes_validees where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_notes_validees_ref where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_notes_confirmees where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_notes_confirmees_ref where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_notes_signees where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM fc_notes_signees_ref where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM acteurs_notations where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM resultats_fc_agence where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM resultats_fc_banque where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM resultats_fc_banque_figes where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM resultats_fc_direction where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM resultats_fc_direction_simulation where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM resultats_fc_banque_simulation where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM resultats_fc_agence_simulation where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM resultats_fc_agents_simulation where codeFc='$codeFc'");
$sql = $con->query("DELETE FROM resultats_fc_direction where codeFc='$codeFc'");

$sql = $con->query("UPDATE fonds_commun SET statut='Cree' WHERE codeFc='$codeFc'");


$_SESSION['errorMsg']=false;
$_SESSION['successMsg']=true;
$_SESSION['message'] ="FC reinitialisé avec succès !";
header("Location: creer_fond_commun.php");


?>
<?php 
include('config/app.php');
session_start();
// $codeSession='20222202';
if (isset($_POST['resetSession'])) {
    $codeSession=$_POST['codeSession'];


$sql = $con->query("DELETE FROM candidats_session_as WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM candidats_session WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM candidats_session_init WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM candidats_session_nr WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM session_concours WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM session_epreuves WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM salles_session_init WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM affichage_porte_salle WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM affiches_portes WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM affiches_zip WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM candidats_session_groupes WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM candidats_session_init_ref WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM emargements_candidats_zip WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM emargements_surveillants_g_v_zip WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM emargements_surveillants_g_zip WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM emargements_surveillants_s_v_zip WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM emargements_surveillants_s_zip WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM etiquettes_tables WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM etiquettes_zip WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM convocations WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM convocations_zip WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM groupes WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM fiches_emargement_surveillants_groupe WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM fiches_emargement_surveillants_salles WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM fiches_emargement_candidats WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM repartition_candidats WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM session_planifiee_groupe WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM session_epreuves_planifiees WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM session_planifiee_groupe_notifies WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM session_responsable_centres WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM session_surveillants_groupes WHERE codeSession='$codeSession'");
$sql = $con->query("DELETE FROM session_surveillants_salles WHERE codeSession='$codeSession'");


$_SESSION['errorMsg']=false;
$_SESSION['successMsg']=true;
$_SESSION['message'] ="Session reinitialisé avec succès !";
header("Location: session.php");

}
?>
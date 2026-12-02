<?php
 include ('../config/app.php');

if (isset ($_POST['resetInit']))  {

    $codeConcours=$_POST['codeConcours'];

    $sql = $con->query("DELETE FROM concours_init where codeConcours='$codeConcours'");
    $sql = $con->query("DELETE FROM salles_init where codeConcours='$codeConcours'");
    $sql = $con->query("DELETE FROM candidats_init where codeConcours='$codeConcours'");
        
    $_SESSION['errorMsg']=false;
    $_SESSION['successMsg']=true;
    $_SESSION['message'] ="Initialisation annulée avec succès ! ";
    header("Location: ../reset-init.php");
}


if (isset ($_POST['resetCandidats']))  {

    $codeConcours=$_POST['codeConcours'];

    $sql = $con->query("DELETE FROM candidats where codeConcours='$codeConcours'");
    $sql = $con->query("DELETE FROM candidats_as where codeConcours='$codeConcours'");
    $sql = $con->query("DELETE FROM candidats_nr where codeConcours='$codeConcours'");
        
    $_SESSION['errorMsg']=false;
    $_SESSION['successMsg']=true;
    $_SESSION['message'] ="Tous les candidats du concours sont supprimés avec succès ! ";
    header("Location: ../reset-candidats.php");
}

if (isset ($_POST['resetPlanif']))  {

    $codeConcours=$_POST['codeConcours'];

    $sql = $con->query("DELETE FROM concours_init_salles where codeConcours='$codeConcours'");
    $sql = $con->query("DELETE FROM concours_planifie_salles where codeConcours='$codeConcours'");
        $sql = $con->query("DELETE FROM documents_concours where codeConcours='$codeConcours'");


        
    $_SESSION['errorMsg']=false;
    $_SESSION['successMsg']=true;
    $_SESSION['message'] ="Planification du concours annulée avec succès ! ";
    header("Location: ../reset-planification.php");
}


?>
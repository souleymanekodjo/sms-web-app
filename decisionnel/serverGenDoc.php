<?php
 include ('config/app.php');
 
 
if (isset($_POST['genererDoc'])) {

    $codeSession=$_POST['codeSession'];
    $typeDoc=$_POST['typeDoc'];

    switch($typeDoc) {
        case '1' : include ('fiche_emargement_candidats_epreuve.php');break;
        case '2' : include ('fiche_emargement_surveillants_groupes.php');break;
        case '3' : include ('fiche_emargement_surveillants_salles.php');break;
        case '4' : include ('fiche_emargement_surveillants_groupes_v.php');break;
        case '5' : include ('fiche_emargement_surveillants_salles_v.php');break;
        case '6' : include ('affichage_porte_salle.php');break;
        case '7' : include ('etiquettes_table.php');break;
        case '8' : include ('generer_convocations_candidats.php');break;

    }

    $_SESSION['errorMsg']=false;
    $_SESSION['successMsg']=true;
    $_SESSION['message'] ="Document generé et disponible pour telechargement";
    header("Location: generer_documents.php?genDoc=$codeSession");


    }
?>
   

    
}

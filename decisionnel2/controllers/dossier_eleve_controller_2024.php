<?php
 include ('../config/app_2024.php');
 if (isset ($_POST['editInfosEleve']))  {
   $matricule=$_POST['matricule'];
   $prenom=$_POST['prenom'];
   $nom=$_POST['nom'];
   $sexe=$_POST['sexe'];
   $dateN=$_POST['dateN'];
   $lieuN=$_POST['lieuN'];

   //    echo $matricule.'</br>';
   //    echo $prenom.'</br>';
   //    echo $nom.'</br>';
   //    echo $sexe.'</br>';
   //    echo $dateN.'</br>';
   //    echo $lieuN.'</br>';

   $resUpdEleve =  $con->query("UPDATE eleves25 SET prenomEleve='$prenom', nomEleve='$nom', sexe='$sexe', dateNaissanceEleve='$dateN', lieuN='$lieuN' WHERE matricule='$matricule'");

   if (!empty($resUpdEleve))
   {
    $_SESSION['errorMsg']=false;
    $_SESSION['successMsg']=true;
    $_SESSION['message'] ="Les informations de l'eleve sont mises a jour avec succès !! ";
    header("Location: ../dossier_eleve_2024?matricule=$matricule");
   }
   else
   {
    $_SESSION['errorMsg']=true;
    $_SESSION['successMsg']=false;
    $_SESSION['message'] ="Echec de la mise a jour !! ";
    header("Location: ../dossier_eleve_2024?matricule=$matricule");
   }
  
 }
 if (isset ($_POST['editInfosParent']))  {

    $original_email=$_POST['original_email'];
    $prenom=$_POST['prenom'];
    $nom=$_POST['nom'];
    $email=$_POST['email'];
    $telephone=$_POST['telephone'];
    $matriculeEleve=$_POST['matricule_eleve'];

 
   //  // echo $matricule.'</br>';
   //  echo $prenom.'</br>';
   //  echo $nom.'</br>';
   //  echo $original_email.'</br>';
   //  echo $email.'</br>';
   //  echo $telephone.'</br>';
   //  echo $matriculeEleve.'</br>';
   //  die;
 
    $resUpdParent =  $con->query("UPDATE parents SET prenomParent='$prenom', nomParent='$nom', telephone='$telephone', email='$email' WHERE matriculeEleve='$matriculeEleve'");
 
    if (!empty($resUpdParent))
    {
     $_SESSION['errorMsg']=false;
     $_SESSION['successMsg']=true;
     $_SESSION['message'] ="Les informations du Parent sont mises a jour avec succès !! ";
     header("Location: ../dossier_eleve_2025?matricule=$matriculeEleve");
    }
    else
    {
     $_SESSION['errorMsg']=true;
     $_SESSION['successMsg']=false;
     $_SESSION['message'] ="Echec de la mise a jour !! ";
     header("Location: ../dossier_eleve_2025?matricule=$matriculeEleve");
    }
  
 }
?>
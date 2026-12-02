<?php
 include ('../config/app.php');
 if (isset ($_POST['editInfosEleve']))  {
   $matricule=$_POST['matricule'];
   $prenom=$_POST['prenom'];
   $nom=$_POST['nom'];
   $sexe=$_POST['sexe'];
   $dateN=$_POST['dateN'];
   $lieuN=$_POST['lieuN'];
   $id_classe=$_POST['id_classe'];


//    echo $matricule.'</br>';
//    echo $prenom.'</br>';
//    echo $nom.'</br>';
//    echo $sexe.'</br>';
//    echo $dateN.'</br>';
//    echo $lieuN.'</br>';

   $resUpdEleve =  $con->query("UPDATE eleves25 SET prenomEleve='$prenom', nomEleve='$nom', sexe='$sexe', dateNaissanceEleve='$dateN', lieuN='$lieuN', idClasse='$id_classe' WHERE matricule='$matricule'");

   if (!empty($resUpdEleve))
   {
    $_SESSION['errorMsg']=false;
    $_SESSION['successMsg']=true;
    $_SESSION['message'] ="Les informations de l'eleve sont mises a jour avec succès !! ";
    header("Location: ../dossier_eleve_2025?matricule=$matricule");
   }
   else
   {
    $_SESSION['errorMsg']=true;
    $_SESSION['successMsg']=false;
    $_SESSION['message'] ="Echec de la mise a jour !! ";
    header("Location: ../dossier_eleve_2025?matricule=$matricule");
   }

 }
 if (isset ($_POST['editInfosParent']))  {

    $original_email=$_POST['original_email'];
    $prenom=$_POST['prenom'];
    $nom=$_POST['nom'];
    $email=$_POST['email'];
    $telephone=$_POST['telephone'];
    $matricule=$_POST['matricule'];


      echo $matricule.'</br>';
     echo $prenom.'</br>';
     echo $nom.'</br>';
     echo $original_email.'</br>';
     echo $email.'</br>';
     echo $telephone.'</br>';
     $telephone_ut=$telephone;
     $telephone_pt='+221'.$telephone;

     //die("Stop parents");

    $resUpParents =  $con->query("UPDATE parents SET prenomParent='$prenom', nomParent='$nom', telephone='$telephone', email='$email' WHERE matriculeEleve='$matricule'");
    //verifie si le parent a ete mise a jour
    if ($resUpParents){
        echo "Parent mis a jour";
    }else{
        echo "Parent non mis a jour";
    }
    //die();

     $verifIntegrite = mysqli_query($con, "SELECT * FROM userParents WHERE telephone='$telephone'");
    // DOUBLONS
    if (mysqli_num_rows($verifIntegrite) < 1)
    {
        $resUpUserParents =  $con->query("INSERT INTO `usersParents` (`prenom`, `nom`, `telephone`, `email`, `password`) VALUES ('$prenom', '$nom', '$telephone', '$email', '49068eed6ac171ef7d57b413b5c3f73b1c8413d1f317fca22d569146b452fd29')");
    }


    if (!empty($resUpParents))
    {
     $_SESSION['errorMsg']=false;
     $_SESSION['successMsg']=true;
     $_SESSION['message'] ="Les informations de l'eleve sont mises a jour avec succès !! ";
     header("Location: ../dossier_eleve_2025?matricule=$matricule");
    }
    else
    {
     $_SESSION['errorMsg']=true;
     $_SESSION['successMsg']=false;
     $_SESSION['message'] ="Echec de la mise a jour !! ";
     header("Location: ../dossier_eleve_2025?matricule=$matricule");
    }

 }
?>
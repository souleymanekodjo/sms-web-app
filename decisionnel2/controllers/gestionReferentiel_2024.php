<?php
 include ('../config/app_2024.php');
 if (isset ($_POST['ajouterClasse']))  {

   $code_classe=$_POST['code_classe'];
   $niveau=$_POST['nNiveau'];
   $nom_classe=$_POST['nom_classe'];

   // echo $niveau.'</br>';
   // echo $code_classe.'</br>';
   // echo $nom_classe.'</br>';die;

    $verifDoublon = mysqli_query($con, "SELECT * FROM `classes` where nom_classe='$nom_classe'");
    
    if (mysqli_num_rows($verifDoublon ) > 0) 
    {
      $_SESSION['errorMsg']=true;
      $_SESSION['successMsg']=false;
      $_SESSION['message'] ="La classe $nom_classe existe deja`!! ";
      header("Location: ../classes");
    }
    else 
    {
      // get last id classe
      $getLastId = mysqli_query($con, "SELECT max(idClasse) as last_id_classe FROM `classes`;");
        
      while ($row = mysqli_fetch_array($getLastId)) {
          $last_id_classe=$row['last_id_classe'];
      }

      $new_id_classe=$last_id_classe+1;

      $insertClasse = mysqli_query($con, "INSERT INTO `classes` (`idClasse`, `code_classe`, `nom_classe`, `idNiveau`) 
      VALUES ('$new_id_classe', '$code_classe', '$nom_classe', '$niveau')");

      if (!empty( $insertClasse))
      {
         $_SESSION['errorMsg']=false;
         $_SESSION['successMsg']=true;
         $_SESSION['message'] ="Classe ajoutée avec succès !! ";
         header("Location: ../classes");
      }
      else
      {
         $_SESSION['errorMsg']=true;
         $_SESSION['successMsg']=false;
         $_SESSION['message'] ="Echec de la creation!! ";
         header("Location: ../classes");
      }   
   }
}

if (isset ($_POST['ajouterLocalite']))  {

   $nom_localite=$_POST['nom_localite'];

   // echo $nom_localite.'</br>';die;

    $verifDoublon = mysqli_query($con, "SELECT * FROM `localites` where nom_localite='$nom_localite'");
    
    if (mysqli_num_rows($verifDoublon) > 0) 
    {
      $_SESSION['errorMsg']=true;
      $_SESSION['successMsg']=false;
      $_SESSION['message'] ="La localité $nom_localite existe deja !! ";
      header("Location: ../localites");
    }
    else 
    {
      // get last id classe
      $getLastId = mysqli_query($con, "SELECT max(code_localite) as last_code FROM `localites`;");
        
      while ($row = mysqli_fetch_array($getLastId)) {
          $last_code_loc=$row['last_code'];
      }

      if (!empty($last_code_loc)) {
         $code_localite=$last_code_loc+1;
     }
     else {
      $code_localite=1;
     }

      //   echo $nom_localite.'</br>'.$code_localite;die;


      $insertLoc = mysqli_query($con, "INSERT INTO `localites` (`code_localite`, `nom_localite`) 
      VALUES ('$code_localite', '$nom_localite')");

      if (!empty($insertLoc))
      {
         $_SESSION['errorMsg']=false;
         $_SESSION['successMsg']=true;
         $_SESSION['message'] ="Localité ajoutée avec succès !! ";
         header("Location: ../localites");
      }
      else
      {
         $_SESSION['errorMsg']=true;
         $_SESSION['successMsg']=false;
         $_SESSION['message'] ="Echec de la creation!! ";
         header("Location: ../localites");
      }   
   }
}

if (isset ($_POST['modifierLocalite']))  {

   $code_localite=$_POST['code_localite'];
   $nom_localite=$_POST['nom_localite'];


   // echo $nom_localite.'</br>'.$code_localite;die;

   
   $updLoc = mysqli_query($con, "UPDATE `localites` SET nom_localite='$nom_localite' WHERE code_localite='$code_localite'");
   if (!empty($updLoc))
   {
      $_SESSION['errorMsg']=false;
      $_SESSION['successMsg']=true;
      $_SESSION['message'] ="Localité modifiée avec succès !! ";
      header("Location: ../localites");
   }
   else
   {
      $_SESSION['errorMsg']=true;
      $_SESSION['successMsg']=false;
      $_SESSION['message'] ="Echec de la creation!! ";
      header("Location: ../localites");
   }   
}

if (isset ($_POST['supprimerLocalite']))  {

   $code_localite=$_POST['code_localite'];

   // echo $nom_localite.'</br>'.$code_localite;die;
   
   $deleteLoc = mysqli_query($con, "DELETE FROM `localites` WHERE code_localite='$code_localite'");

   if (!empty($deleteLoc))
   {
      $_SESSION['errorMsg']=false;
      $_SESSION['successMsg']=true;
      $_SESSION['message'] ="Localité supprimée avec succès !! ";
      header("Location: ../localites");
   }
   else
   {
      $_SESSION['errorMsg']=true;
      $_SESSION['successMsg']=false;
      $_SESSION['message'] ="Echec de la creation!! ";
      header("Location: ../localites");
   }   
}
?>
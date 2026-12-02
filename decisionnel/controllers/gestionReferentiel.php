<?php
 include ('../config/app.php');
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
?>
<?php
 include ('../config/app.php');

 if (isset($_POST['ajouterListeCandidats'])) {


     $nom=$_POST['nom'];
     $codeConcours=$_POST['codeConcours'];
     $description=$_POST['description'];
    
     $mat=201;
    
    //  echo $codeConcours.'</br>';
    // //  echo $prenom.'</br>';
    //  echo $nom.'</br>';
    //  echo $description;
    //  die;
    //  echo $telephone.'</br>';
    //  echo $email.'</br>';

    // $sql =  $con->query("UPDATE agents SET prenom='$prenom', nom='$nom' WHERE matricule='$matricule'");

    // Contacts
    $verifMat = mysqli_query($con, "SELECT max(id_liste) as lastMatricule FROM liste_envoi");
    
    while ($row = mysqli_fetch_array($verifMat)) { 
        $lastMat=$row['lastMatricule'];
        }

    if (!empty($lastMat)) {
        $id_liste=$lastMat+1;
    }
    else {
        $id_liste=22001;
    }

    $verifIntegrite = mysqli_query($con, "SELECT * FROM liste_envoi WHERE nom='$nom'");

    if (mysqli_num_rows($verifIntegrite) > 0)
    {
        // $sql =  $con->query("UPDATE contacts SET telephone='$telephone', email='$email', adresse='$adresse' WHERE matricule='$matricule'");

        $_SESSION['errorMsg']=true;
        $_SESSION['successMsg']=false;
        $_SESSION['message'] ="Cette liste existe deja ! ";
        header("Location: ../liste_envoi_candidats");
    }
    else
    {
        $sql = $con->query("INSERT INTO liste_envoi (id_liste,nom, codeConcours,description) VALUES ('$id_liste','$nom','$codeConcours','$description')");
        
        // traitement liste candidats

        $fileName=$_FILES['file']["tmp_name"];

        if ($_FILES["file"]["size"] > 0) {
            $file =fopen($fileName, "r");
    
            while (($column = fgetcsv($file, 10000, ";")) !== FALSE ){
    
                $getLastMat = mysqli_query($con, "SELECT max(matricule) as lastMat FROM candidats");
                while ($row = mysqli_fetch_array($getLastMat)) { 
                    $lastMat=$row['lastMat'];
                    }
                
                    if (!empty($lastMat)) {
                        $matricule=$lastMat+1;
                    }
                    else {
                        $matricule=22001;
                    }

                    $prenom=$column[0];
                    $nom=$column[1];
                    $telephone='+221'.$column[2];
                    $email=$column[3];

                    // persistance table candidats
                    $verifIntegrite = mysqli_query($con, "SELECT * FROM candidats WHERE codeConcours='$codeConcours' and telephone='$telephone'");

                    if (mysqli_num_rows($verifIntegrite) > 0)
                    {
                        $result= mysqli_query($con, "UPDATE candidats SET prenom='$prenom', nom='$nom', email='$email' where codeConcours='$codeConcours' and telephone='$telephone'");
                    }
                    else
                    {
                        $sqlInsert = "Insert into candidats (`matricule`, `prenom`, `nom`, `telephone`, `email`, `codeConcours`) 
                        VALUES (
                            '".$matricule."',
                            '".$prenom."',
                            '".$nom."',
                            '".$telephone."',
                            '".$email."',
                            '".$codeConcours."'
                            )";
            
                        $result= mysqli_query($con,$sqlInsert);
                    }

                        $sql = $con->query("INSERT INTO liste_candidats (id_liste, matricule) VALUES ('$id_liste','$matricule')");

                    }
    
                if (!empty($result)) {
                    $_SESSION['errorMsg']=false;
                    $_SESSION['successMsg']=true;
                    $_SESSION['message'] ="Liste de candidat importé avec succès ! ";
                    header("Location: ../candidats.php");
                }
                else {
                    $_SESSION['errorMsg']=true;
                    $_SESSION['successMsg']=false;
                    $_SESSION['message'] ="Le fichier n'a pas pu etre importé. Svp verifier le format et réessayer ! ";
                    header("Location: ../candidats.php");
                }            
          
            }
    

        $_SESSION['errorMsg']=false;
        $_SESSION['successMsg']=true;
        $_SESSION['message'] ="Liste ajoutée avec succès !! ";
        header("Location: ../liste_envoi_candidats");
    }



 }

 if (isset($_POST['modifierListe'])) {

    $nom=$_POST['nom'];
    $description=$_POST['description'];
    $id_liste=$_POST['id_liste'];


    $sql = $con->query("UPDATE liste_envoi SET nom='$nom', description='$description' WHERE id_liste='$id_liste'");

   
    // echo $matricule.'</br>';
    // echo $prenom.'</br>';
    // echo $nom.'</br>';
    // echo $telephone.'</br>';
    // echo $email.'</br>';

    if ($sql) {
        $_SESSION['errorMsg']=false;
        $_SESSION['successMsg']=true;
        $_SESSION['message'] ="La liste est mise à jour avec succès !! ";
        header("Location: ../liste_envoi.php");
    }
    else {
        $_SESSION['errorMsg']=true;
        $_SESSION['successMsg']=false;
        $_SESSION['message'] ="Echec de la mise a jour !! ";
        header("Location: ../l;iste_envoi.php");
    }
 

 }

 if (isset($_POST['supprimerListe'])) {

    $id_liste=$_POST['id_liste'];

    $sql = $con->query("DELETE FROM liste_envoi WHERE id_liste='$id_liste'");

   
    // echo $matricule.'</br>';
    // echo $prenom.'</br>';
    // echo $nom.'</br>';
    // echo $telephone.'</br>';
    // echo $email.'</br>';

    if ($sql) {
        $_SESSION['errorMsg']=false;
        $_SESSION['successMsg']=true;
        $_SESSION['message'] ="Liste supprimée avec succès !! ";
        header("Location: ../liste_envoi.php");
    }
    else {
        $_SESSION['errorMsg']=true;
        $_SESSION['successMsg']=false;
        $_SESSION['message'] ="Echec de la suppression!! ";
        header("Location: ../liste_envoi.php");
    }
 

 }

 if (isset($_POST['validerContenuListe'])) {
    $liste=$_POST['liste'];

    for ($i=0;$i<count($_POST['candidats']);$i++)
    {
        $listeCandidats[]=$_POST['candidats'][$i];
    }
    // echo $liste.'</br></br>';
    for ($i=0;$i<count($listeCandidats);$i++) {
        // echo $listeCandidats[$i].'</br>';

        $sql = $con->query("INSERT INTO liste_candidats (id_liste,matricule) VALUES ('$liste','$listeCandidats[$i]')");
    }

    $_SESSION['errorMsg']=false;
    $_SESSION['successMsg']=true;
    $_SESSION['message'] ="Liste remplie avec  succès !! ";
    header("Location: ../gerer_listes.php");



 }

 if (isset($_POST['validerCandidatsNr'])) {
    $codeConcours=$_POST['codeConcours'];
    $codeConcours='2202';


    for ($i=0;$i<count($_POST['candidats']);$i++)
    {
        $listeCandidats[]=$_POST['candidats'][$i];
    }
    // echo $codeConcours.'</br></br>';
    for ($i=0;$i<count($listeCandidats);$i++) {

        $matricule=$listeCandidats[$i];

        $verifMat = mysqli_query($con, "SELECT * FROM candidats WHERE matricule='$matricule'");
    
        while ($row = mysqli_fetch_array($verifMat)) { 
            $matricule=$row['matricule'];
            $prenom=$row['prenom'];
            $nom=$row['nom'];
            $telephone=$row['telephone'];
            $email=$row['email'];
            $codeConcours=$row['codeConcours'];
            $dateN=$row['dateN'];
            }

        //  echo $codeConcours.'</br>';
        //  echo $matricule.'</br>';
        //  echo $prenom.'</br>';

        $sql = $con->query("INSERT INTO candidats_nr (matricule,prenom,nom,dateN,telephone,email,codeConcours) VALUES ('$matricule','$prenom','$nom','$dateN','$telephone','$email','$codeConcours')");
        
        $sql = $con->query("DELETE FROM candidats WHERE matricule='$matricule' AND codeConcours='$codeConcours'");

    }

    $_SESSION['errorMsg']=false;
    $_SESSION['successMsg']=true;
    $_SESSION['message'] ="Liste remplie avec  succès !! ";
    header("Location: ../selection_candidats.php");



 }
 if (isset($_POST['supprimerLCandidat'])) {

    $matricule=$_POST['matriculeDel'];
    $id_liste=$_POST['listeDel'];


    $sql = $con->query("DELETE FROM liste_candidats WHERE matricule='$matricule' and id_liste='$id_liste'");

   
    // echo $matricule.'</br>';
    // echo $id_liste.'</br>';
    // echo $nom.'</br>';
    // echo $telephone.'</br>';
    // echo $email.'</br>';

    if ($sql) {
        $_SESSION['errorMsg']=false;
        $_SESSION['successMsg']=true;
        $_SESSION['message'] ="Candidat supprimé de la liste d'envoi avec succès !! ";
        header("Location: ../gerer_listes");
    }
    else {
        $_SESSION['errorMsg']=true;
        $_SESSION['successMsg']=false;
        $_SESSION['message'] ="Echec de la suppression!! ";
        header("Location: ../gerer_listes");
    }
 

 }
?>
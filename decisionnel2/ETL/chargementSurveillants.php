<?php
 include ('../config/app.php');

//  function age($date) { 

//     $anne = date('Y', strtotime($date));

//     $age = date('Y') - $anne;  
    
//    if (date('md') < date('md', strtotime($date))) { 
//        return $age - 1; 
//    } 
//    return $age; 
// } 

if (isset($_POST['importSurveillants'])) {
    $fileName=$_FILES['file']["tmp_name"];

    if ($_FILES["file"]["size"] > 0) {
        $file =fopen($fileName, "r");

        while (($column = fgetcsv($file, 10000, ";")) !== FALSE ){

            $getLastMat = mysqli_query($con, "SELECT max(matricule) as lastMat FROM surveillants_salles");
            while ($row = mysqli_fetch_array($getLastMat)) { 
                $lastMat=$row['lastMat'];
                }
            
                if (!empty($lastMat)) {
                    $matricule=$lastMat+1;
                }
                else {
                    $matricule=32001;
                }

                    $sqlInsert = "Insert into surveillants_salles (`matriculeSurveillant`, `prenom`, `nom`, `cni`, `telephone`, `email`) 
                    VALUES (
                        '".$matricule."',
                        '".$column[0]."',
                        '".$column[1]."',
                        '".$column[2]."',
                        '".'+221'.$column[3]."',
                        '".$column[4]."'
                        )";
        
                    $result= mysqli_query($con,$sqlInsert);
                }

            if (!empty($result)) {
                $_SESSION['errorMsg']=false;
                $_SESSION['successMsg']=true;
                $_SESSION['message'] ="Liste des surveillants importée avec succès ! ";
                header("Location: ../surveillants");
            }
            else {
                $_SESSION['errorMsg']=true;
                $_SESSION['successMsg']=false;
                $_SESSION['message'] ="Le fichier n'a pas pu etre importé. Svp verifier le format et réessayer ! ";
                header("Location: ../surveillants");
            }            
      
        }

}


?>
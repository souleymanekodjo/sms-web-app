<?php
 include ('../config/app.php');

if (isset($_POST['import'])) {
    $fileName=$_FILES['file']["tmp_name"];

    if ($_FILES["file"]["size"] > 0) {
        $file =fopen($fileName, "r");

        while (($column = fgetcsv($file, 10000, ";")) !== FALSE ){
            $sqlInsert = "Insert into users_test (prenom, nom) VALUES ('".$column[0]."','".$column[1]."')";

            $result= mysqli_query($con,$sqlInsert);

            if (!empty($result)) {
                echo 'Liste chargée avec succes !';
            }
            else {
                echo 'problene !';
            }
        }
    }
}



?>
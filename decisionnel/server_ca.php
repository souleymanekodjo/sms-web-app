<?php
 include ('config/app.php');
 if (isset($_POST['voirCamois'])) 
{
    $mois=$_POST['mois'];

    header("Location: ca_mensuel?mois=$mois");

}

?>
   

    
}

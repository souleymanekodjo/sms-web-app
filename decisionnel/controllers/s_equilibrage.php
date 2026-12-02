<?php
include ('../config/app.php'); 

if (isset($_POST['choix_classe'])) 
{
    $id_classe=$_POST['id_classe'];
    // echo $code_classe;die;

    header ("Location: ../changement_classe?id_classe=$id_classe");
}


if (isset($_GET['matricule'] ) && isset($_GET['id_classe'] ) && isset($_GET['id_new_classe'])) 
{
    $matricule=$_GET['matricule'];
    $ancienne_classe = $_GET['id_classe'];
    $nouvelle_classe = $_GET['id_new_classe'];
 

    // echo $matricule.'</br>';
    // echo 'Ancienne : '.$ancienne_classe.'</br>';
    // echo 'Nouvelle : '.$nouvelle_classe.'</br>';die;

    $sql=mysqli_query($con, "UPDATE eleves23 SET idClasse='$nouvelle_classe' WHERE matricule='$matricule' and anneeScolaire='2022-2023'");
    
    // Prendre les infos de l'eleve
    $getInfosEleves=mysqli_query($con, "SELECT * FROM `eleves23` inner join classes ON classes.idClasse=eleves23.idClasse where matricule='$matricule' and anneeScolaire='2022-2023'");
    while ($row = mysqli_fetch_array($getInfosEleves)) {
        $eleve=$row['prenomEleve'].' '.$row['nomEleve'];
        $new_classe=$row['nom_classe'];
    }
    $_SESSION['errorMsg']=false;
    $_SESSION['successMsg']=true;
    $_SESSION['message'] ="Changement bien pris en compte ! </br>L'eleve $eleve est transferé en classe de $new_classe.";
    header ("Location: ../changement_classe?id_classe=$ancienne_classe");

}


?>
<?php
include('../config/app.php');
    $matricules22=[];
    $getMat22 = mysqli_query($con,"SELECT MAX(matricule) as mat  FROM `eleves23` where substring(matricule,1,2)=22 GROUP by matricule;");
    
    while ($row = mysqli_fetch_array($getMat22)) 
    {
        $matricules22[]=$row['mat'];
    }

    if (count($matricules22)>0)
    {
        // echo 'matricule 22 existe !';
        $lastMatricule=max($matricules22);
        $new_matricule=$lastMatricule+1;
    }
    else
    {
        // echo 'matricule 22 existe pas !';
        $new_matricule=220001;
    }
?>
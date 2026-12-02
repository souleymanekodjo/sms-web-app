<?php

//Quittance
include ('generer_quittance.php');

if ($frequencePaiements != 3)
{
  // Echeancier
  include ('generer_echeancier.php');
}

// Certificat de scolarite
include ('generer_certificat_scolarite.php');

// echo 'OK'; 

?>
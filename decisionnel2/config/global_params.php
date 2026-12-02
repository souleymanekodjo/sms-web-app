<?php 
$appName="Erudits";
date_default_timezone_set('Africa/Dakar');
$date_saisie = date("Y-m-d H:i:s");
$dateDuJour = date("Y-m-d");
$dateDuJourFormateeT=date('d/m/Y', strtotime($dateDuJour));
$dateDuJourFormateeS=date('d-m-Y', strtotime($dateDuJour));
$jourJ = date("d");
$mEncours=date("m");
$anneeEnCours = date('Y', strtotime($dateDuJour));
$anneeScolaire = '2024-2025';


?>
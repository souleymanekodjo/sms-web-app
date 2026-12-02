<?php

// $con = new mysqli('127.0.0.1','root','root','copak','3306');

include('../config/app_2024.php');

$result['error'] = false;
$action = '';

date_default_timezone_set('Africa/Dakar');
$date_saisie = date("Y-m-d H:i:s");
$dateDuJour = date("Y-m-d");
$anneeEnCours = date('Y', strtotime($dateDuJour));
$annee = substr($anneeEnCours, 2, 4); // Affiche 21 pour 2021

if (isset($_GET['action'])) {

    $action = $_GET['action'];

    // --------------------- GET ----------------------------------      
    include('api_get.php');
    // --------------------- POST ----------------------------------          
    include('api_post.php');
    // --------------------- UPDATE ----------------------------------      
    include('api_update.php');
    // --------------------- DELETE ----------------------------------  
    include('api_delete.php');

}

// On ferme la connexion
$con->close();
echo json_encode($result);
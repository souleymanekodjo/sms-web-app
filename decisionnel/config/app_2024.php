<?php
session_start();
$severName='localhost';
$dBUsername='guediawa_erudits2024';
$dBPassword='Erudits@2024';
$dBName='guediawa_erudits2024';
$port = 3306;

$con = new mysqli($severName,$dBUsername,$dBPassword,$dBName,$port);

if ($con->connect_error) {
    die("Pas de connection !!!" . $con->connect_error);
}

include('global_params_2024.php');

?>
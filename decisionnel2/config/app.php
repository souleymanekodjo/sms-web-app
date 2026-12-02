<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// $severName='localhost';
// $dBUsername='guediawa_erudits';
// $dBPassword='Erudits@2023';
// $dBName='guediawa_erudits';
// $port = 3306;

$severName = 'localhost';
$dBUsername = 'root';
$dBPassword = 'root';
$dBName = 'guediawa_erudits2025';
$port = 3306;

$con = new mysqli($severName, $dBUsername, $dBPassword, $dBName, $port);
if ($con->connect_error) {
    die("Pas de connection !!!" . $con->connect_error);
}

$con_24 = new mysqli($severName, $dBUsername, $dBPassword, $dBName, $port);
if ($con_24->connect_error) {
    die("Pas de connection !!!" . $con_24->connect_error);
}

include('global_params.php');

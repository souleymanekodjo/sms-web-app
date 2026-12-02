<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$severName = 'localhost';
$dBUsername = 'root';
$dBPassword = 'root';
$dBName = 'guediawa_erudits2025';
$port = 3306;

$con = new mysqli($severName, $dBUsername, $dBPassword, $dBName, $port);

if ($con->connect_error) {
    die("Pas de connection !!!" . $con->connect_error);
}

include('global_params_2024.php');

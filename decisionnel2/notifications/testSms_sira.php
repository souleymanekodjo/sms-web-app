
<?php 
include('../config/app.php');

require __DIR__ . '/vendor_orange/autoload.php';
require 'vendor_orange/ismaeltoe/osms/src/Osms.php';
use \Osms\Osms;

$config = array(
    'clientId' => 'wGt16eZRtJ5cOi20GObwrNOr50kO0KAi',
    'clientSecret' => 'MiCG988XEnqpM7rP'
);

$osms = new Osms ($config);

// retrieve an access token
$response = $osms->getTokenFromConsumerKey();

$token = $response['access_token'];
$senderAddress = 'tel:+221771752617';
$senderName = 'COPAK';

$destinataire='Amet Sene';

$telephoneDestinataire='+221771547103';

$msgTest='Ceci est un message de test ! ';

$client='SIRA';

$message = "Bonjour $destinataire,\n$msgTest\n\nCordialement\n$client";

// Envoi du SMS

if (!empty($token)) {
                        
    $receiverAddress = 'tel:'.$telephoneDestinataire;

    $osms->sendSMS($senderAddress, $receiverAddress, $message);

    // mise a jour compteur
    // $sql = $con->query("INSERT INTO `compteur_sms` (`prenom`, `nom`, `telephone`, `msg`, `date_msg`) 
    // VALUES ('$prenomParent', '$nomParent', '$telephoneParent', '$message', '$date_saisie')");

    echo 'Message envoyé avec succes ! ';
} 
else 
{
    echo 'Token invalide !';
}
           

// $_SESSION['errorMsg']=false;
// $_SESSION['successMsg']=true;
// $_SESSION['message'] ="SMS envoyés avec succès ! ";
// header("Location: ../envoi_sms");

?>
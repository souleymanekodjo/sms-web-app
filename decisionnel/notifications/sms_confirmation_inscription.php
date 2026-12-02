
<?php 
include('../config/app_2024.php');

require __DIR__ . '/vendor_orange/autoload.php';
require 'vendor_orange/ismaeltoe/osms/src/Osms.php';
use \Osms\Osms;

$config = array(
    'clientId' => 'MlXHORnGGOOtBa97gz07TYRN5PH7qWRA',
    'clientSecret' => 'o2iL5kgRuKYmwEdS'
);

$osms = new Osms ($config);

// retrieve an access token
$response = $osms->getTokenFromConsumerKey();

$token = $response['access_token'];
$senderAddress = 'tel:+221771752617';

//destinataire
// $telephone='+221784703708';
// $parent='Amet SENE';
// $eleve='Khadim FAYE';
// $classe='4eme A';

//Message
$message = "Bonjour $parent,\nNous vous confirmons l'inscription de $eleve en classe de $classe pour l'annee 2023-2024.\n\nCordialement\nLes Erudits";

// Persistance SMS
$sql = $con->query("INSERT INTO historique_sms (matricule,numero,message,date_saisie) VALUES ('$matricule','$telephone','$message','$date_saisie')");
// Envoi du SMS

if (!empty($token)) {
                        
    $receiverAddress = 'tel:'.$telephone;

    $osms->sendSMS($senderAddress, $receiverAddress, $message);

} 
else 
{
    echo 'error';
}

echo 'done !';
?>
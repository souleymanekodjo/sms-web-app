
<?php 
include('../config/app.php');

require __DIR__ . '/vendor_orange/autoload.php';
require 'vendor_orange/ismaeltoe/osms/src/Osms.php';
use \Osms\Osms;

$config = array(
    'clientId' => 'Qond5WX5pIKY09INcWwzh44QDVGaVuxa',
    'clientSecret' => '4lZApqSCjwkqoR15'
);

$osms = new Osms ($config);

// retrieve an access token
$response = $osms->getTokenFromConsumerKey();

$token = $response['access_token'];
$senderAddress = 'tel:+221771752617';
$senderName = 'COPAK';

//destinataire
$telephone='+221771547103';
$parent='Amet SENE';
$eleve='Khadim FAYE';
$classe='4eme A';

//Message
$message = "Bonjour $parent,\nNous vous confirmons l'inscription de $eleve en classe de $classe pour l'annee 2022-2023.\n\nCordialement\nCOPAK";

// Persistance SMS
$sql = $con->query("INSERT INTO historique_sms (matricule,numero,message,date_saisie) VALUES ('$matricule','$telephone','$message','$date_saisie')");
// Envoi du SMS

if (!empty($token)) {
                        
    $receiverAddress = 'tel:'.$telephone;

    $osms->sendSMS($senderAddress, $receiverAddress, $message, $senderName);

} 
else 
{
    echo 'error';
}

echo 'done !';
?>
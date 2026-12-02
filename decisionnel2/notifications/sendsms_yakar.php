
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

if (isset($_POST['envoyerMessage']))
{

    $typeDestinataire=$_POST['typeDestinataire'];

    //     echo $indic.'</br>'; 
    //     echo $telephoneParent.'</br>'; 
    //     echo $matriculeEleve.'</br>'; 
    //     echo $typeDestinataire.'</br>'; 
    //     echo $prenomParent.'</br>';    
    //     echo $nomParent.'</br>'; 
    //     echo $message.'</br>'; 


    // die;
//destinataire
// $telephone='+221784703708';
// $parent='Amet SENE';
// $eleve='Khadim FAYE';
// $classe='4eme A';

//Message
switch($typeDestinataire) 
{
    case '1' :
        $msg=$_POST['message'];
        $matriculeEleve=$_POST['matricule'];

        $getInfosParent = mysqli_query($con, "SELECT * FROM parents where matriculeEleve='$matriculeEleve'");
    
        while ($row = mysqli_fetch_array($getInfosParent)) { 
            $prenomParent=$row['prenomParent'];
            $nomParent=$row['nomParent'];
            $telephoneParent=$row['telephone'];
        }
        $parent=$prenomParent.' '.$nomParent;

        // echo $telephoneParent.'</br>'; 

        $indic=substr($telephoneParent,0,4);

    //    echo  $indic;die;
        if ($indic!='+221') 
        {
            $telephoneParent='+221'.$telephoneParent;
        }
      


        $message = "Bonjour $parent,\n$msg\n\nCordialement\nCOPAK";

        // Envoi du SMS
        
        if (!empty($token)) {
                                
            $receiverAddress = 'tel:'.$telephoneParent;
        
            $osms->sendSMS($senderAddress, $receiverAddress, $message, $senderName);
        
            // mise a jour compteur
            $sql = $con->query("INSERT INTO `compteur_sms` (`prenom`, `nom`, `telephone`, `msg`, `date_msg`) 
            VALUES ('$prenomParent', '$nomParent', '$telephoneParent', '$message', '$date_saisie')");
        } 
        else 
        {
            echo 'Token invalide !';
        }
    break;
    case '9' :
        $code_classe=$_POST['code_classe'];
        $msg=$_POST['message'];

        // parcourir la liste des classes
        $getIdClasse = $con->query("SELECT * FROM `classes` WHERE code_classe='$code_classe'");
        
        while ($row = mysqli_fetch_array($getIdClasse)) 
        { 
           $id_classe=$row['idClasse'];

           // parcourir les eleves et recuperer les parents
           $getMatricules = $con->query("SELECT matricule FROM eleves23 WHERE anneeScolaire='2022-2023' and idClasse='$id_classe'");

            while ($row = mysqli_fetch_array($getMatricules)) 
            { 

                $matricule=$row['matricule'];

                // recuperer les parents
                $getInfosParent = mysqli_query($con, "SELECT * FROM parents where matriculeEleve='$matricule'");
        
                    while ($row = mysqli_fetch_array($getInfosParent)) 
                    { 
                        $prenomParent=$row['prenomParent'];
                        $nomParent=$row['nomParent'];
                        $telephoneParent=$row['telephone'];
                    }
                    $parent=$prenomParent.' '.$nomParent;

                    // echo $telephoneParent.'</br>'; 
            
                    $indic=substr($telephoneParent,1,2);
            
                    if ($indic!='+2') 
                    {
                        $telephoneParent='+221'.$telephoneParent;
                    }
            
                    $message = "Bonjour $parent,\n$msg\n\nCordialement\nCOPAK";
                    
                    if (!empty($token)) {
                                            
                        $receiverAddress = 'tel:'.$telephoneParent;
                    
                        $osms->sendSMS($senderAddress, $receiverAddress, $message, $senderName);
                    
                        // mise a jour compteur
                        $sql = $con->query("INSERT INTO `compteur_sms` (`prenom`, `nom`, `telephone`, `msg`, `date_msg`) 
                        VALUES ('$prenomParent', '$nomParent', '$telephoneParent', '$message', '$date_saisie')");

                     

                    } 
                    else 
                    {
                        echo 'Token invalide !';
                    }

            }

        } 
           // Suivi SMS groupe classe
           $sql = $con->query("INSERT INTO `historique_sms_groupe_classe` (`code_classe`, `message`, `date_msg`) 
           VALUES ('$code_classe', '$msg', '$date_saisie')");  
    break;
    case '8':
        $id_classe=$_POST['id_classe_8'];
        $msg=$_POST['message'];

        echo $id_classe;

        // parcourir les eleves et recuperer les parents
        $getMatricules = $con->query("SELECT matricule FROM eleves23 WHERE anneeScolaire='2022-2023' and idClasse='$id_classe'");

        while ($row = mysqli_fetch_array($getMatricules)) 
        { 

            $matricule=$row['matricule'];

            // recuperer les parents
            $getInfosParent = mysqli_query($con, "SELECT * FROM parents where matriculeEleve='$matricule'");
    
                while ($row = mysqli_fetch_array($getInfosParent)) 
                { 
                    $prenomParent=$row['prenomParent'];
                    $nomParent=$row['nomParent'];
                    $telephoneParent=$row['telephone'];
                }
                $parent=$prenomParent.' '.$nomParent;

                // echo $telephoneParent.'</br>'; 
        
                $indic=substr($telephoneParent,1,2);
        
                if ($indic!='+2') 
                {
                    $telephoneParent='+221'.$telephoneParent;
                }
        
                $message = "Bonjour $parent,\n$msg\n\nCordialement\nCOPAK";
                
                if (!empty($token)) {
                                        
                    $receiverAddress = 'tel:'.$telephoneParent;
                
                    $osms->sendSMS($senderAddress, $receiverAddress, $message, $senderName);
                
                    // mise a jour compteur
                    $sql = $con->query("INSERT INTO `compteur_sms` (`prenom`, `nom`, `telephone`, `msg`, `date_msg`) 
                    VALUES ('$prenomParent', '$nomParent', '$telephoneParent', '$message', '$date_saisie')");
                } 
                else 
                {
                    echo 'Token invalide !';
                }

        }
        // Suivi SMS groupe classe
        $sql = $con->query("INSERT INTO `historique_sms_classes` (`id_classe`, `message`, `date_msg`) 
        VALUES ('$id_classe', '$msg', '$date_saisie')");  
    break;

    
}

$_SESSION['errorMsg']=false;
$_SESSION['successMsg']=true;
$_SESSION['message'] ="SMS envoyés avec succès ! ";
header("Location: ../envoi_sms");
}
?>
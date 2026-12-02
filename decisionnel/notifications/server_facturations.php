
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

// 1 Envoi d'une facture a un Parent
if (isset($_POST['envoyerFacturesSmsParent']))
{

    $mois_facturation=$_POST['mois'];
    $matricule=$_POST['matricule'];
    $date_limite_paiement=$_POST['date_limite'];
    $date_limite=date('d/m/Y', strtotime($date_limite_paiement));

    // echo $matricule.'</br>'; 
    // echo $mois_facturation.'</br>'; 
    // echo $date_limite.'</br>';die; 

    // Recuperation des montants a payer 

    $getfacture= mysqli_query($con, "SELECT 
    eleves23.prenomEleve,
    eleves23.matricule,
    eleves23.nomEleve,
    classes.nom_classe,
    m_a_payer_scolarite_mensuel.scolarite,
    m_a_payer_scolarite_mensuel.cantine,
    m_a_payer_scolarite_mensuel.transport,
    m_a_payer_scolarite_mensuel.reliquat,
    m_a_payer_scolarite_mensuel.total,
    m_a_payer_scolarite_mensuel.mois
    FROM m_a_payer_scolarite_mensuel INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_mensuel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse where eleves23.matricule='$matricule' and m_a_payer_scolarite_mensuel.mois='$mois_facturation'");
    
    while ($row = mysqli_fetch_array($getfacture)) {
        $eleve = $row['prenomEleve'].' '.$row['nomEleve'];
        $classe = $row['nom_classe'];
        $scolarite=number_format($row['scolarite'], 0, ',', ' ');
        $cantine=number_format($row['cantine'], 0, ',', ' ');
        $transport=number_format($row['transport'], 0, ',', ' ');
        $reliquat=number_format($row['reliquat'], 0, ',', ' ');
        $total=number_format($row['total'], 0, ',', ' '). ' F CFA';
    }

    // echo $matricule.'</br>'; 
    // echo $eleve.'</br>'; 
    // echo $classe.'</br>'; 
    // echo $matricule.'</br>'; 
    // echo $matricule.'</br>'; 
    // echo $scolarite.'</br>'; 
    // echo $reliquat.'</br>';
    // echo $total.'</br>';
    $msg="Merci de trouver ci-dessous votre facture.\nEleve: $eleve\nClasse : $classe \nMois : $mois_facturation\nScolarite : $scolarite\nCantine : $cantine\nTransport : $transport\nReliquat : $reliquat\nTotal : $total\nDate limite : $date_limite";

        $matricule=$_POST['matricule'];

        $getInfosParent = mysqli_query($con, "SELECT * FROM parents where matriculeEleve='$matricule'");
    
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

             // Table SMS Parent
             $sql = $con->query("INSERT INTO `historique_factures_sms` (`matricule`, `numero`, `mois_facturation`, `scolarite`, `cantine`, `transport`, `reliquat`, `total`, `date_limite_paiement`, `date_saisie`) 
             VALUES ('$matricule', '$receiverAddress', '$mois_facturation', '$scolarite', '$cantine', '$transport', '$reliquat', '$total', '$date_limite_paiement', '$date_saisie')");


        } 
        else 
        {
            echo 'Token invalide !';
        }

        $_SESSION['errorMsg']=false;
        $_SESSION['successMsg']=true;
        $_SESSION['message'] ="Facture envoyée par SMS avec succés ! ";
        header("Location: ../envoi_factures_sms");
}

// 2 Envoi des factures par classe
if (isset($_POST['envoyerFacturesSmsClasse']))
{

    $mois_facturation=$_POST['mois'];
    $id_classe=$_POST['id_classe'];
    $date_limite_paiement=$_POST['date_limite'];
    $date_limite=date('d/m/Y', strtotime($date_limite_paiement));

    // echo $id_classe.'</br>'; 
    // echo $mois_facturation.'</br>'; 
    // echo $date_limite.'</br>';die; 

    // /
        // parcourir les eleves et recuperer les parents
        $getMatricules = $con->query("SELECT matricule FROM eleves23 WHERE anneeScolaire='2022-2023' and idClasse='$id_classe'");

        while ($row = mysqli_fetch_array($getMatricules)) 
        { 

            $matricule=$row['matricule'];

            // Recuperer Infos factures
            $getfacture= mysqli_query($con, "SELECT 
            eleves23.prenomEleve,
            eleves23.matricule,
            eleves23.nomEleve,
            classes.nom_classe,
            m_a_payer_scolarite_mensuel.scolarite,
            m_a_payer_scolarite_mensuel.cantine,
            m_a_payer_scolarite_mensuel.transport,
            m_a_payer_scolarite_mensuel.reliquat,
            m_a_payer_scolarite_mensuel.total,
            m_a_payer_scolarite_mensuel.mois
            FROM m_a_payer_scolarite_mensuel INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_mensuel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse where eleves23.matricule='$matricule' and m_a_payer_scolarite_mensuel.mois='$mois_facturation'");
            
            while ($row = mysqli_fetch_array($getfacture)) {
                $eleve = $row['prenomEleve'].' '.$row['nomEleve'];
                $classe = $row['nom_classe'];
                $scolarite=number_format($row['scolarite'], 0, ',', ' ');
                $cantine=number_format($row['cantine'], 0, ',', ' ');
                $transport=number_format($row['transport'], 0, ',', ' ');
                $reliquat=number_format($row['reliquat'], 0, ',', ' ');
                $total=number_format($row['total'], 0, ',', ' '). ' F CFA';
            }
        
            // echo $matricule.'</br>'; 
            // echo $eleve.'</br>'; 
            // echo $classe.'</br>'; 
            // echo $matricule.'</br>'; 
            // echo $matricule.'</br>'; 
            // echo $scolarite.'</br>'; 
            // echo $reliquat.'</br>';
            // echo $total.'</br>';
            $msg="Merci de trouver ci-dessous votre facture.\nEleve: $eleve\nClasse : $classe \nMois : $mois_facturation\nScolarite : $scolarite\nCantine : $cantine\nTransport : $transport\nReliquat : $reliquat\nTotal : $total\nDate limite : $date_limite";
        

        // recuperer les parents
        $getInfosParent = mysqli_query($con, "SELECT * FROM parents where matriculeEleve='$matricule'");

            while ($row = mysqli_fetch_array($getInfosParent)) 
            { 
                $prenomParent=$row['prenomParent'];
                $nomParent=$row['nomParent'];
                $telephoneParent=$row['telephone'];
            }
            $parent=$prenomParent.' '.$nomParent;
    
            $message = "Bonjour $parent,\n$msg\n\nCordialement\nCOPAK";
            
            if (!empty($token)) {
                                    
                $receiverAddress = 'tel:'.$telephoneParent;
            
                $osms->sendSMS($senderAddress, $receiverAddress, $message, $senderName);
            
                    // mise a jour compteur
                $sql = $con->query("INSERT INTO `compteur_sms` (`prenom`, `nom`, `telephone`, `msg`, `date_msg`) 
                VALUES ('$prenomParent', '$nomParent', '$telephoneParent', '$message', '$date_saisie')");

                // Table SMS Parent
                $sql = $con->query("INSERT INTO `historique_factures_sms` (`matricule`, `numero`, `mois_facturation`, `scolarite`, `reliquat`, `total`, `date_limite_paiement`, `date_saisie`) 
                VALUES ('$matricule', '$receiverAddress', '$mois_facturation', '$scolarite', '$reliquat', '$total', '$date_limite_paiement', '$date_saisie')");

            } 
            else 
            {
                echo 'Token invalide !';
            }
        }
    // 
    
        $_SESSION['errorMsg']=false;
        $_SESSION['successMsg']=true;
        $_SESSION['message'] ="Factures envoyées par SMS avec succés ! ";
        header("Location: ../envoi_factures_sms");
}

// 3 Envoi des factures par groupe de classe
if (isset($_POST['envoyerFacturesSmsGroupe']))
{
    $mois_facturation=$_POST['mois'];
    $code_classe=$_POST['code_classe'];
    $date_limite_paiement=$_POST['date_limite'];
    $date_limite=date('d/m/Y', strtotime($date_limite_paiement));

    // echo $code_classe.'</br>'; 
    // echo $mois_facturation.'</br>'; 
    // echo $date_limite.'</br>';die; 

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


          // Recuperer Infos factures
          $getfacture= mysqli_query($con, "SELECT 
          eleves23.prenomEleve,
          eleves23.matricule,
          eleves23.nomEleve,
          classes.nom_classe,
          m_a_payer_scolarite_mensuel.scolarite,
          m_a_payer_scolarite_mensuel.cantine,
          m_a_payer_scolarite_mensuel.transport,
          m_a_payer_scolarite_mensuel.reliquat,
          m_a_payer_scolarite_mensuel.total,
          m_a_payer_scolarite_mensuel.mois
          FROM m_a_payer_scolarite_mensuel INNER JOIN eleves23 ON eleves23.matricule=m_a_payer_scolarite_mensuel.matricule INNER JOIN classes ON classes.idClasse=eleves23.idClasse where eleves23.matricule='$matricule' and m_a_payer_scolarite_mensuel.mois='$mois_facturation'");
          
          while ($row = mysqli_fetch_array($getfacture)) {
            $eleve = $row['prenomEleve'].' '.$row['nomEleve'];
            $classe = $row['nom_classe'];
            $scolarite=number_format($row['scolarite'], 0, ',', ' ');
            $cantine=number_format($row['cantine'], 0, ',', ' ');
            $transport=number_format($row['transport'], 0, ',', ' ');
            $reliquat=number_format($row['reliquat'], 0, ',', ' ');
            $total=number_format($row['total'], 0, ',', ' '). ' F CFA';
        }
    
        // echo $matricule.'</br>'; 
        // echo $eleve.'</br>'; 
        // echo $classe.'</br>'; 
        // echo $matricule.'</br>'; 
        // echo $matricule.'</br>'; 
        // echo $scolarite.'</br>'; 
        // echo $reliquat.'</br>';
        // echo $total.'</br>';
        $msg="Merci de trouver ci-dessous votre facture.\nEleve: $eleve\nClasse : $classe \nMois : $mois_facturation\nScolarite : $scolarite\nCantine : $cantine\nTransport : $transport\nReliquat : $reliquat\nTotal : $total\nDate limite : $date_limite";
    
      // recuperer les parents
      $getInfosParent = mysqli_query($con, "SELECT * FROM parents where matriculeEleve='$matricule'");

          while ($row = mysqli_fetch_array($getInfosParent)) 
          { 
              $prenomParent=$row['prenomParent'];
              $nomParent=$row['nomParent'];
              $telephoneParent=$row['telephone'];
          }
          $parent=$prenomParent.' '.$nomParent;
  
          $message = "Bonjour $parent,\n$msg\n\nCordialement\nCOPAK";
          
          if (!empty($token)) {
                                  
              $receiverAddress = 'tel:'.$telephoneParent;
          
              $osms->sendSMS($senderAddress, $receiverAddress, $message, $senderName);
          
                  // mise a jour compteur
              $sql = $con->query("INSERT INTO `compteur_sms` (`prenom`, `nom`, `telephone`, `msg`, `date_msg`) 
              VALUES ('$prenomParent', '$nomParent', '$telephoneParent', '$message', '$date_saisie')");

              // Table SMS Parent
              $sql = $con->query("INSERT INTO `historique_factures_sms` (`matricule`, `numero`, `mois_facturation`, `scolarite`, `reliquat`, `total`, `date_limite_paiement`, `date_saisie`) 
              VALUES ('$matricule', '$receiverAddress', '$mois_facturation', '$scolarite', '$reliquat', '$total', '$date_limite_paiement', '$date_saisie')");

          } 
          else 
          {
              echo 'Token invalide !';
          }


            }

        } 
    
        $_SESSION['errorMsg']=false;
        $_SESSION['successMsg']=true;
        $_SESSION['message'] ="Factures envoyées par SMS avec succés ! ";
        header("Location: ../envoi_factures_sms");
}
?>
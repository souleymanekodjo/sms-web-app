<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader
require 'vendor/autoload.php';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    $eleve = $prenomEleve.' '.$nomEleve;
	$parent=$prenomParent.' '.$nomParent;
    $emailParent=$email;
    // Get name classe
    $getNameClasse = mysqli_query($con,"SELECT nom_classe FROM classes where idClasse='$id_nouvelle_classe'");
    while ($row = mysqli_fetch_array($getNameClasse)) 
    {
        $classe=$row['nom_classe'];
    }
    $lienParents='https://sedif.sn/erudits/parents/';
    
    // $classe='5eme A';

    // Contenu du mail
	include('content_mail_confirmation_inscription.php');

    // $htmlversion=include('mail/mail.php');

    $textversion="This is the text version";
    //Server settings
    // $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'mail.sedif.sn';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'erudits@sedif.sn';                     //SMTP username
    $mail->Password   = 'Erudits@2023';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('erudits@sedif.sn', 'Groupe Scolaire Les Erudits');
    $mail->addAddress($emailParent, $parent);     //Add a recipient
    // $mail->addAddress('ametsene21@gmail.com');               //Name is optional
    // $mail->addReplyTo('support@sedif.sn', 'Information');
    // $mail->addCC('ametsene0304@gmail.com');
    // $mail->addBCC('bcc@example.com');

    //Attachments
    $mail->addAttachment("$linkQuittance");
    if ($frequencePaiements != 3) 
    {
    $mail->addAttachment("$linkEcheancier"); 
    }
    $mail->addAttachment("$linkCertificat"); 
    
    //Add attachments
    // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML();                                  //Set email format to HTML
    $mail->Subject = utf8_decode('Confirmation d\'inscription !');
    $mail->Body    = $htmlversion;
    $mail->AltBody = $textversion;

    $mail->send();

	// echo 'done !';

	// $_SESSION['errorMsg']=false;
	// $_SESSION['successMsg']=true;
	// $_SESSION['message'] ="Les candidats sont notifiés avec succès par Email et par SMS ! ";
	// header("Location: ../notifications.php");
      

} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
// echo 'done !';

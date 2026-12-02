<?php
include('../config/app.php');


// Your Account SID and Auth Token from twilio.com/console
$account_sid = 'AC7bff5efabe2de67bcbfd6f1a3692e526';
$auth_token = '9d69d8010cbc54fb5805968e6cbe9a25';
// $client = new Client($account_sid, $auth_token);

  
$client->messages->create($numeroDestinataire,
                        array(
                            // "from" => "CFJ",
                            "messagingServiceSid" => 'MGf3c9896cbe7d180452fade5013466a98',
                            'body' => $message
                            )
                        );
          

<?php

include '../../models/database/connection.php';
include '../../models/subscription/subscription.php';
include '../../models/client/client.php';
include '../../models/PHPMailer-src/Config.php';
include '../../models/PHPMailer-src/Settings.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$start = $_POST['start'];
$end = $_POST['end'];
$level = $_POST['level'];
$clientId = $_POST['clientId'];
$maxnumber = $_POST['maxnumber'];

if (isset($start) && isset($end) && isset($level)) {
    $dbSubscription = new Subscription();
    $dbSubscription->addSubscription($start, $end, $level, $maxnumber, $clientId);

    // Sending notification email

    $dbClient = new Client();
    $managers = $dbClient->getMailMealManager($clientId);
    foreach ($managers as $manager) {
        $mail -> addAddress($manager['email']);
    }

    $mail->isHTML(true);

    $mail->Subject = "SiGMA System Notification";

    $mail->Body = "
                <h4><strong>New subscription to SiGMA system</strong></h4><hr>
                <p>Dear Organization represenative (Meal Manager), You have just subscribed to our platform for a period from '{$start}' to '{$end}'.</p>
                <p>To Get more details, please open <a href='https://zoaquality.org/'> zoaquality.org/</a> and use your credentials to login</p>
                <p>Kind regards!</p>
                <p><small>Powered by IES CONGO & DML</small>
                
            ";
    $mail->AltBody = 'SiGMA System Notification';

    if (!$mail->send()) {
        $reponse = 'Message could not be sent.';
        $reponse = 'Mailer Error: ' . $mail->ErrorInfo;
    } else {
        $reponse = 'Message has been sent';
        $reponse='success';
    }
}
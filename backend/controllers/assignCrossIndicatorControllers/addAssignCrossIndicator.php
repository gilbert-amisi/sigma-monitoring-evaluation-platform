<?php

include '../../models/database/connection.php';
include '../../models/assignCrossIndicator/assignCrossIndicator.php';
include '../../models/performer/performer.php';
include '../../models/PHPMailer-src/Config.php';
include '../../models/PHPMailer-src/Settings.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$indicatorId = $_POST['indicatorId'];
$performerId = $_POST['performerId'];
$projectId = $_POST['projectId'];
$start = $_POST['start'];
$end = $_POST['end'];
$target = $_POST['target'];
$instruction = $_POST['instruction'];

if(isset($indicatorId) && isset($performerId) && isset($performerId)){
    $dbAssignCross = new AssignCrossIndicator();
    $dbAssignCross->addAssignCross($indicatorId, $performerId, $projectId, $start, $end, $instruction, $target);

    // Sending notification email

    $dbPerformer = new Performer();
    $performers = $dbPerformer->getMailPerformer($performerId);
    foreach ($performers as $performer) {
        $mail -> addAddress($performer['email']);
    }
    
    $mail->isHTML(true);

    $mail->Subject = "SiGMA System Notification";

    $mail->Body = "
                <h4><strong>New Cross Indicator to fill in</strong></h4><hr>
                <p>Dear Projects' Implementation staff, A cross indicator have just been assigned to you. Its achievement will start on '{$start}' and end on '{$end}'.</p>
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
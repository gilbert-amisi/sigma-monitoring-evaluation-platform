<?php

include '../../models/database/connection.php';
include '../../models/assignindicator/assignindicator.php';
include '../../models/performer/performer.php';
include '../../models/PHPMailer-src/Config.php';
include '../../models/PHPMailer-src/Settings.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$indicatorId = $_POST['indicatorId'];
$performerId = $_POST['performerId'];
$provinceId = $_POST['provinceId'];
$areaType = $_POST['areatype'];
$area = $_POST['area'];
$start = $_POST['start'];
$end = $_POST['end'];
$instruction = $_POST['instruction'];
$target = $_POST['target'];
$phaseId = $_POST['phaseId'];

if (isset($indicatorId) && isset($performerId) && isset($provinceId) && isset($start) && isset($end) && isset($instruction) && isset($target)) {
    $dbAssignIndicator = new Assignindicator();
    $dbAssignIndicator->addAssignIndicator($indicatorId, $performerId, $provinceId, $phaseId, $areaType, $area, $start, $end, $instruction, $target);
    
    // Sending notification email

    $dbPerformer = new Performer();
    $performers = $dbPerformer->getMailPerformer($performerId);
    foreach ($performers as $performer) {
        $mail -> addAddress($performer['email']);
    }
    
    $mail->isHTML(true);

    $mail->Subject = "SiGMA System Notification";

    $mail->Body = "
                <h4><strong>New Indicator to fill in</strong></h4><hr>
                <p>Dear Projects' Implementation staff, An indicator have just been assigned to you. Its achievement will start on '{$start}' and end on '{$end}' at '{$area}' '{$areaType}'.</p>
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
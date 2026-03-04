<?php

include '../../models/database/connection.php';
include '../../models/assignment/assignment.php';
include '../../models/performer/performer.php';
include '../../models/PHPMailer-src/Config.php';
include '../../models/PHPMailer-src/Settings.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$activityId = $_POST['activityId'];
$performerId = $_POST['performerId'];
$provinceId = $_POST['provinceId'];
$phaseId = $_POST['phaseId'];
$areaType = $_POST['areatype'];
$area = $_POST['area'];
$start = $_POST['start'];
$end = $_POST['end'];
$instruction = $_POST['instruction'];
$budget = $_POST['budget']; 

if (isset($activityId) && isset($performerId) && isset($provinceId) && isset($start) && isset($end) && isset($instruction) && isset($budget) && isset($phaseId)) {
    $dbAssignment = new Assignment();
    $dbAssignment->addAssignment($activityId, $performerId, $provinceId, $phaseId, $areaType, $area, $start, $end, $instruction, $budget);

    // Sending notification email

    $dbPerformer = new Performer();
    $performers = $dbPerformer->getMailPerformer($performerId);
    foreach ($performers as $performer) {
        $mail -> addAddress($performer['email']);
    }

    $mail->isHTML(true);

    $mail->Subject = "SiGMA System Notification";

    $mail->Body = "
                <h4><strong>New Activity to perform</strong></h4><hr>
                <p>Dear Projects' Implementation staff, An activity have just been assigned to you. Its implementation will start on '{$start}' and end on '{$end}' at '{$area}' '{$areaType}'.</p>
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
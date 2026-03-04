<?php

include '../../models/database/connection.php';
include '../../models/fillCrossIndicator/fillCrossIndicator.php';
include '../../models/assignCrossIndicator/assignCrossIndicator.php';
include '../../models/PHPMailer-src/Config.php';
include '../../models/PHPMailer-src/Settings.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$urlPiece = $_FILES['evidence']['tmp_name'];
$evidence = $_FILES['evidence']['name'];
$filedestination = '../files/'.$evidence;

$value = $_POST['value'];
$datasource = $_POST['datasource'];
$assignId = $_POST['assignId'];
$date = date('Y-m-d');
$comment = $_POST['comment'];

if (isset($_FILES['evidence']['name']) && isset($value)) {
    $dbFill = new FillCrossIndicator();
    move_uploaded_file($urlPiece,$filedestination);
    $dbFill->addFillCrossIndicator($value, $datasource, $date, $evidence, $comment, $assignId);

    // Sending email notification to project manager
    $dbAssignment = new AssignCrossIndicator();
    $managers = $dbAssignment->getEmailProjectManager($assignId);
    foreach ($managers as $manager) {
        $mail -> addAddress($manager['email']);
    }

    $mail->isHTML(true);

    $mail->Subject = "SiGMA System Notification";

    $mail->Body = "
                <h4><strong>New Achievement report</strong></h4><hr>
                <p>Dear Project Manager, one of implementation staff have just submitted a report for cross indicator on '{$date}'.</p>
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

} else {
    $dbFill = new FillCrossIndicator();
    $dbFill->addWithoutEvidenceFillCross($value, $datasource, $date, $comment, $assignId)
    
    // Sending email notification to project manager
    $dbAssignment = new AssignCrossIndicator();
    $managers = $dbAssignment->getEmailProjectManager($assignId);
    foreach ($managers as $manager) {
        $mail -> addAddress($manager['email']);
    }

    $mail->isHTML(true);

    $mail->Subject = "SiGMA System Notification";

    $mail->Body = "
                <h4><strong>New Achievement report</strong></h4><hr>
                <p>Dear Project Manager, one of implementation staff have just submitted a report for cross indicator on '{$date}'.</p>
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
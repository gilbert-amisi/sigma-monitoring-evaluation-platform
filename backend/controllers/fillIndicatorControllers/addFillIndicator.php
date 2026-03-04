<?php

include '../../models/database/connection.php';
include '../../models/fillIndicator/fillIndicator.php';
include '../../models/PHPMailer-src/Config.php';
include '../../models/PHPMailer-src/Settings.php';
include '../../models/user/user.php';
include '../../models/assignindicator/assignindicator.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$value = $_POST['value'];
$datasource = $_POST['datasource'];
$date = date('Y-m-d');
$comment = $_POST['comment'];
$assignIndicatorId = $_POST['assignIndicatorId'];

$urlPiece = $_FILES['evidence']['tmp_name'];
$evidence = $_FILES['evidence']['name'];
$filedestination = '../files/'.$evidence;

if (isset($_FILES['evidence']['name']) && isset($value) && isset($datasource) && isset($date) && isset($assignIndicatorId)) {
    $dbFill = new FillIndicator();
    move_uploaded_file($urlPiece,$filedestination);
    $dbFill->addFillIndicator($value, $datasource, $date, $comment, $evidence, $assignIndicatorId);

    // Sending email notification to project manager
    $dbAssignment = new Assignindicator();
    $managers = $dbAssignment->getEmailProjectManager($assignIndicatorId);
    foreach ($managers as $manager) {
        $mail -> addAddress($manager['email']);
    }

    $mail->isHTML(true);

    $mail->Subject = "SiGMA System Notification";

    $mail->Body = "
                <h4><strong>New Achievement report</strong></h4><hr>
                <p>Dear Project Manager, one of implementation staff have just submitted a report for indicator on '{$date}'.</p>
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
    $dbFill = new FillIndicator();
    $dbFill->addWithoutFillIndicator($value, $datasource, $date, $comment, $assignIndicatorId);

    // Sending email notification to project manager
    $dbAssignment = new Assignindicator();
    $managers = $dbAssignment->getEmailProjectManager($assignIndicatorId);
    foreach ($managers as $manager) {
        $mail -> addAddress($manager['email']);
    }

    $mail->isHTML(true);

    $mail->Subject = "SiGMA System Notification";

    $mail->Body = "
                <h4><strong>New Achievement report</strong></h4><hr>
                <p>Dear Project Manager, one of implementation staff have just submitted a report for indicator on '{$date}'.</p>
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
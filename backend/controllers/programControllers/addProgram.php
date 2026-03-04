<?php

include '../../models/database/connection.php';
include '../../models/program/program.php';
include '../../models/PHPMailer-src/Config.php';
include '../../models/PHPMailer-src/Settings.php';
include '../../models/programManager/programManager.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$code = $_POST['code'];
$title = $_POST['title'];
$description = $_POST['description'];
$start = $_POST['start'];
$end = $_POST['end'];
$donor = $_POST['donor'];
$clientId = $_POST['clientId'];
$programManagerId = $_POST['programManagerId'];

if(isset($code) && isset($title) && isset($description) && isset($start) && isset($end) && isset($donor)) {
    $dbProgram = new Program();
    $dbProgram->addProgram($code, $title, $description, $start, $end, $donor, $clientId, $programManagerId);

    // Sending notification email

    $dbManager = new ProgramManager();
    $managers = $dbManager->getMailProgramManager($programManagerId);
    foreach ($managers as $manager) {
        $mail -> addAddress($manager['email']);
    }

    $mail->isHTML(true);

    $mail->Subject = "SiGMA System Notification";

    $mail->Body = "
                <h4><strong>New Program to manage</strong></h4><hr>
                <p>Dear Program Manager, The program '{$title}' coded as ('{$code}') has just been created and placed under your management.</p>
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
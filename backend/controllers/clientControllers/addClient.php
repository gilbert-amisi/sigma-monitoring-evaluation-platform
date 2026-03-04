<?php

include '../../models/database/connection.php';
include '../../models/client/client.php';
include '../../models/user/user.php';
include '../../models/PHPMailer-src/Config.php';
include '../../models/PHPMailer-src/Settings.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$name = $_POST['name'];
$website = $_POST['website'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$usernmae = $_POST['username'];
$type = $_POST['type'];

$urlPiece = $_FILES['logo']['tmp_name'];
$logo = $_FILES['logo']['name'];
$filedestination = '../files/'.$logo;

$clientId = null;

if (isset($_FILES['logo']['name']) ) {
    $dbClient = new Client();
    move_uploaded_file($urlPiece,$filedestination);
    $dbClient -> addClient($name, $website, $logo);
    $data = MealConnection::connect()->query("SELECT MAX(id) AS id from client");
    if ($res = $data->fetch()) {
        $clientId = $res['id'];
        $dbUser = new User();
        $dbUser -> addUser($usernmae, $email, $phone, $type, $clientId);

        // Sending notification email
        
        $mail -> addAddress($manager['email']);
        $mail->isHTML(true);

        $mail->Subject = "SiGMA System Notification";

        $mail->Body = "
                    <h4><strong>Registration to the SiGMA system</strong></h4><hr>
                    <p>Dear Meal Manager, you have been registred to the SiGMA platform. Thank you to trust on IES Congo and DML Congo.</p>
                    <p>Please wait for your subscription, to manager your programs</p>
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
} else {
    $dbClient = new Client();
    $dbClient -> addClientWithoutLogo($name, $website);
    $data = MealConnection::connect()->query("SELECT MAX(id) AS id from client");
    if ($res = $data->fetch()) {
        $clientId = $res['id'];
        $dbUser = new User();
        $dbUser -> addUser($usernmae, $email, $phone, $type, $clientId);

        // Sending notification email
        
        $mail -> addAddress($manager['email']);
        $mail->isHTML(true);

        $mail->Subject = "SiGMA System Notification";

        $mail->Body = "
                    <h4><strong>Registration to the SiGMA system</strong></h4><hr>
                    <p>Dear Meal Manager, you have been registred to the SiGMA platform. Thank you to trust on IES Congo and DML Congo.</p>
                    <p>Please wait for your subscription, to manager your programs</p>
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
}

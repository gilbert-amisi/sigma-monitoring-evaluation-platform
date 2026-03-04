<?php

include '../../models/database/connection.php';
include '../../models/subscription/subscription.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$status = $_GET['status'];
$subscriptionId = $_GET['subscriptionId'];

if (isset($status) && isset($subscriptionId)) {
    $dbSubscription = new Subscription();
    $dbSubscription->changeStatusSubscription($subscriptionId, $status);
}
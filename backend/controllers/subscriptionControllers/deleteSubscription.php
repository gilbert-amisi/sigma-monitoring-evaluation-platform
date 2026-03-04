<?php

include '../../models/database/connection.php';
include '../../models/subscription/subscription.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$subscriptionId = $_GET['subscriptionId'];

if (isset($subscriptionId)) {
    $dbSubscription = new Subscription();
    $dbSubscription->deleteSubscription($subscriptionId);
}
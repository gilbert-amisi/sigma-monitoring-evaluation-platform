<?php

include '../../models/database/connection.php';
include '../../models/subscription/subscription.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$start = $_POST['start'];
$end = $_POST['end'];
$level = $_POST['level'];
$subscriptionId = $_POST['subscriptionId'];
$maxnumber = $_POST['maxnumber'];

if (isset($start) && isset($end) && isset($level)) {
    $dbSubscription = new Subscription();
    $dbSubscription->updateSubscription($subscriptionId, $start, $end, $level, $maxnumber);
}
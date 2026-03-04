<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$clientId = $_GET['clientId'];
$projects = array();

$data = MealConnection::connect()->query("SELECT proj.id, proj.code, proj.title
                                            FROM project proj LEFT JOIN program prog ON proj.program_id = prog.id
                                                                        LEFT JOIN client cl ON prog.client_id = cl.id
                                            WHERE cl.id = '{$clientId}'");

while ($res = $data->fetch()) {
    $projects = array_merge($projects, array(['value'=>$res['id'], 'label'=>$res['code'].' ('.$res['title'].')']));
}

print(json_encode($projects));
<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$assignments = array();

$data = MealConnection::connect()->query("SELECT ass.*, cros.name, cros.type, cros.purpose, cros.baseline, cros.datasource, per.user_id, proj.code, proj.title, proj.id AS projectId
                                            FROM assigncrossindicator ass LEFT JOIN performer per ON ass.performer_id = per.id
                                                                                        LEFT JOIN crossindicator cros ON ass.crossindicator_id = cros.id
                                                                                        LEFT JOIN project proj ON ass.project_id = proj.id
                                            WHERE cros.`status` = 'In progress'
                                            ORDER BY cros.id
");
while ($res=$data->fetch()) {
    $assignments=array_merge($assignments, array(['value'=>$res['id'], 'User'=>$res['user_id'], 'Nameindicator'=>$res['name'], 'Codeproject'=>$res['code'], 'Start'=>$res['start'], 'End'=>$res['end'], 'Titleproject'=>$res['title'], 'Target'=>$res['target'],
                                            'Datasource'=>$res['datasource'], 'Instruction'=>$res['instruction'], 'Typeindicator'=>$res['type'], 'idProject'=>$res['projectId']]));
}
print( json_encode($assignments));
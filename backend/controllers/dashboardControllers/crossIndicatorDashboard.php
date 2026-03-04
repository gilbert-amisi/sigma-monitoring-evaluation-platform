<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$indicators = array();
$clientId = $_GET['clientId'];

$data = MealConnection::connect()->query("SELECT ind.name, ind.purpose, ind.target, ind.baseline, ind.id,
                                            CASE
                                                WHEN ind.`type`='Percentage' AND ind.purpose='Increase' THEN AVG(fil.value)
                                                WHEN ind.`type`='Percentage' AND ind.purpose='Reduce' THEN AVG(fil.value)
                                                WHEN ind.`type`='Number' AND ind.purpose='Increase' THEN SUM(fil.value)
                                            ELSE SUM(fil.value)
                                            END AS achivement
                                            FROM fillcrossindicator fil, assigncrossindicator ass, crossindicator ind, project proj, client cl
                                            WHERE fil.assigncrossindicator_id = ass.id AND
                                                ass.crossindicator_id = ind.id AND
                                                ass.project_id = proj.id AND 
                                                ind.client_id = cl.id AND 
                                                cl.id = '{$clientId}'
                                            GROUP BY ind.id");

while ($res = $data->fetch()) {
    if($res['purpose']=='Increase') {
        $performance = round($res['achivement']/$res['target']*100, 2);
        $ecart = round($res['achivement']-$res['target'], 2);
    } else {
        $performance = round($res['target']/$res['achivement']*100, 2);
        $ecart = round($res['target']-$res['achivement'], 2);
    }
    $indicators = array_merge($indicators, array(['ID'=>$res['id'], 'name'=>$res['name'], 'Purpose'=>$res['purpose'], 'Target'=>$res['target'], 
                            'Achieved'=>round($res['achivement'], 2),'Performance'=>$performance, 'Ecart'=>$ecart, 'Baseline'=>$res['baseline']]));
}

print(json_encode($indicators));
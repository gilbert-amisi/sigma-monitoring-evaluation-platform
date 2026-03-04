<?php

include '../../models/database/connection.php';
include '../../models/indicator/indicator.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$indicators = array();
$projectId = $_GET['projectId'];

$data = MealConnection::connect()->query("SELECT ind.name, ind.purpose, ind.target, ind.`comment`, ind.id, ind.baseline,
                                            CASE
                                            WHEN ind.`type`='Percentage' AND ind.purpose='Increase' THEN AVG(fil.value)
                                            WHEN ind.`type`='Percentage' AND ind.purpose='Reduce' THEN AVG(fil.value)
                                            WHEN ind.`type`='Number' AND ind.purpose='Increase' THEN SUM(fil.value)
                                            ELSE SUM(fil.value)
                                            END AS achivement
                                            FROM fillindicator fil, assignindicator ass, indicator ind, phase ph, project proj, program prog, client cl
                                            WHERE fil.assignindicator_id = ass.id AND ass.indicator_id=ind.id AND ass.phase_id = ph.id AND ph.project_id = proj.id
                                                    AND proj.program_id = prog.id AND prog.client_id = cl.id AND proj.id = '{$projectId}'
                                            GROUP BY ind.id");

while ($res = $data->fetch()) {
    if($res['purpose']=='Increase') {
        $performance = round($res['achivement']/$res['target']*100, 2);
        $ecart = round($res['achivement']-$res['target'], 2);
    } else {
        $performance = round($res['target']/$res['achivement']*100, 2);
        $ecart = round($res['target']-$res['achivement'], 2);
    }
    $indicators = array_merge($indicators, array(['IDIndicator'=>$res['id'] ,'name'=>$res['name'], 'Purpose'=>$res['purpose'], 'Target'=>$res['target'], 
                            'Achieved'=>round($res['achivement'], 2),'Performance'=>$performance, 'Ecart'=>$ecart, 'Comment'=>"", 'Baseline'=>$res['baseline']]));
}

print(json_encode($indicators));
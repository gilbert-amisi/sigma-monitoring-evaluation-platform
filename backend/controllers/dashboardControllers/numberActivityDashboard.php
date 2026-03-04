<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$numbers = array();
$projectId = $_GET['projectId'];

$data = MealConnection::connect()->query("SELECT DISTINCT(
                                            SELECT COUNT(act.id) 
                                            FROM activity act, product prod, result res, specificgoal sg
                                            WHERE act.`status`='In progress' AND act.product_id = prod.id AND prod.result_id = res.id AND res.specificGoal_id = sg.id
                                                        AND sg.project_id = proj.id
                                            ) AS activityinprogress,
                                            (SELECT COUNT(act.id)
                                            FROM activity act, product prod, result res, specificgoal sg
                                            WHERE act.`status`='Closed' AND act.product_id = prod.id AND prod.result_id = res.id AND res.specificGoal_id = sg.id
                                                        AND sg.project_id = proj.id) AS closedactivity,
                                            (SELECT COUNT(act.id)
                                            FROM activity act, product prod, result res, specificgoal sg
                                            WHERE DATEDIFF(act.`end`, CURRENT_DATE)<0 AND act.`status`='In progress' AND act.product_id = prod.id AND prod.result_id = res.id 
                                                            AND res.specificGoal_id = sg.id
                                                        AND sg.project_id = proj.id
                                            ) AS activityinlater,
                                            (SELECT COUNT(act.id)
                                            FROM activity act, product prod, result res, specificgoal sg
                                            WHERE act.product_id = prod.id AND prod.result_id = res.id AND res.specificGoal_id = sg.id
                                                        AND sg.project_id = proj.id
                                            ) AS totalofactivity, proj.id AS projectId
                                        FROM project proj LEFT JOIN program prog ON proj.program_id = prog.id
                                                            LEFT JOIN client cl ON prog.client_id = cl.id
                                        WHERE proj.id = '{$projectId}'");

while ($res=$data->fetch()) {
    $numbers=array_merge($numbers, array(['value'=>$res['projectId'],'Activityinprogress'=>$res['activityinprogress'],
                                    'Pourcentageinprogress'=>round($res['activityinprogress']/$res['totalofactivity']*100, 2),
                                    'Activityclosed'=>$res['closedactivity'],
                                    'Pourcentageclosed'=>round($res['closedactivity']/$res['totalofactivity']*100, 2),
                                    'Activitylate'=>$res['activityinlater'],
                                    'Pourcentagelate'=>round($res['activityinlater']/$res['totalofactivity']*100, 2),
                                    'Totalactivity'=>$res['totalofactivity'],
                                    'Pourcentagetotal'=>round($res['totalofactivity']/$res['totalofactivity']*100, 2)]));
}
print(json_encode($numbers));
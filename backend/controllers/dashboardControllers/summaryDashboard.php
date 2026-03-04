<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$donnees = array();

$projectId = $_GET['projectId'];
$data=MealConnection::connect()->query("SELECT DISTINCT(
                                          SELECT COUNT(act.id)
                                          FROM activity act, product prod, result res, specificgoal sg
                                          WHERE act.product_id = prod.id AND prod.result_id = res.id AND res.specificGoal_id = sg.id
                                                AND sg.project_id = proj.id
                                          ) AS projectactivity,
                                          (SELECT COUNT(act.id)
                                          FROM activity act, product prod, result res, specificgoal sg
                                          WHERE act.`status`='Closed' AND act.product_id = prod.id AND prod.result_id = res.id AND res.specificGoal_id = sg.id
                                                AND sg.project_id = proj.id) AS closedactivity,
                                                SUM(ex.cost) AS costofactivity, proj.budget AS budgetofproject, DATEDIFF(CURRENT_DATE, proj.start) AS consumed, 
                                                  DATEDIFF(proj.end, proj.start) AS duration,
                                                  (SELECT COUNT(compter)
                                                  FROM(
                                                    SELECT COUNT(ind.id) AS compter, ind.target, AVG(fil.value)
                                                    FROM fillindicator fil, assignindicator ass, indicator ind, phase ph
                                                    WHERE fil.assignindicator_id = ass.id AND ass.indicator_id = ind.id AND ind.purpose='Reduce'
                                                          AND ass.phase_id = ph.id AND ph.project_id = proj.id
                                                    GROUP BY ind.id
                                                    HAVING AVG(fil.value) <= ind.target) AS T
                                                  ) AS countindireduce,
                                                  (SELECT COUNT(compter)
                                                  FROM(
                                                    SELECT COUNT(ind.id) AS compter, ind.target, AVG(fil.value)
                                                    FROM fillindicator fil, assignindicator ass, indicator ind, phase ph
                                                    WHERE fil.assignindicator_id = ass.id AND ass.indicator_id = ind.id AND ind.purpose='Increase' AND ind.`type` = 'Percentage'
                                                          AND ass.phase_id = ph.id AND ph.project_id = proj.id
                                                    GROUP BY ind.id
                                                    HAVING AVG(fil.value) >= ind.target) AS T
                                                  ) AS countindiincrease,
                                                  (SELECT COUNT(compter)
                                                  FROM(
                                                    SELECT COUNT(ind.id) AS compter, ind.target, AVG(fil.value)
                                                    FROM fillindicator fil, assignindicator ass, indicator ind, phase ph
                                                    WHERE fil.assignindicator_id = ass.id AND ass.indicator_id = ind.id AND ind.purpose='Increase' AND ind.`type` = 'Number'
                                                          AND ass.phase_id = ph.id AND ph.project_id = proj.id
                                                    GROUP BY ind.id
                                                    HAVING SUM(fil.value) >= ind.target) AS T
                                                  ) AS countincrease2,
                                          (SELECT COUNT(ind.id)
                                          FROM assignindicator ass, indicator ind, phase ph
                                          WHERE ass.indicator_id = ind.id AND ass.phase_id = ph.id AND ph.project_id = proj.id
                                          ) AS totalind
                                        FROM execution ex LEFT JOIN assignment ass ON ass.id = ex.assignment_id
                                                            LEFT JOIN activity act ON act.id = ass.activity_id
                                                            LEFT JOIN product prod ON prod.id = act.product_id
                                                            LEFT JOIN result res ON res.id = prod.result_id
                                                            LEFT JOIN specificgoal sg ON sg.id = res.specificGoal_id
                                                            LEFT JOIN project proj ON proj.id = sg.project_id
                                                            LEFT JOIN program prog ON proj.program_id = prog.id
                                                            LEFT JOIN client cl ON prog.client_id = cl.id
                                        WHERE proj.id='{$projectId}'
                                        GROUP BY proj.id");
while($res = $data->fetch()){
    $donnees = array_merge($donnees, array(round($res['closedactivity']/$res['projectactivity']*100, 2),
                                            round(($res['countindireduce']+$res['countindiincrease']+$res['countincrease2'])/$res['totalind']*100, 2),                    
                                            round($res['costofactivity']/$res['budgetofproject']*100, 2),
                                            round($res['consumed']/$res['duration']*100, 2)));
}
$series = array(
  [
    'name' => 'Pourcentage',
  'data' => $donnees
  ]
);
$dataS2 = array([
  'series' => $series
]);
print(json_encode($dataS2));

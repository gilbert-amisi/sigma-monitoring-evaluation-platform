<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$numbers = array();
$clientId = $_GET['clientId'];

$data = MealConnection::connect()->query("SELECT SUM(ex.cost) AS counsumedbudget, SUM(ass.budget) AS assignedbudged,
(SELECT COUNT(prog.id)
FROM program prog
WHERE prog.client_id = cl.id AND prog.`status` = 'Closed'
) AS closedprogram,
(SELECT COUNT(prog.id)
FROM program prog
WHERE prog.client_id = cl.id
) AS totalprogram,
(SELECT COUNT(compter)
FROM(
  SELECT COUNT(ind.id) AS compter, ind.target, AVG(fil.value)
  FROM fillindicator fil, assignindicator ass, indicator ind, phase ph, project proj, program prog
  WHERE fil.assignindicator_id = ass.id AND ass.indicator_id = ind.id AND ind.purpose='Reduce'
              AND ass.phase_id = ph.id AND ph.project_id = proj.id AND proj.program_id = prog.id
              AND prog.client_id = cl.id
  GROUP BY ind.id
  HAVING AVG(fil.value) <= ind.target) AS T
) AS countindireduce,
(SELECT COUNT(compter)
FROM(
  SELECT COUNT(ind.id) AS compter, ind.target, AVG(fil.value)
  FROM fillindicator fil, assignindicator ass, indicator ind, phase ph, project proj, program prog
  WHERE fil.assignindicator_id = ass.id AND ass.indicator_id = ind.id AND ind.purpose='Increase' AND ind.`type` = 'Percentage'
              AND ass.phase_id = ph.id AND ph.project_id = proj.id AND proj.program_id = prog.id
              AND prog.client_id = cl.id
  GROUP BY ind.id
  HAVING AVG(fil.value) >= ind.target) AS T
) AS countindiincrease,
(SELECT COUNT(compter)
FROM(
  SELECT COUNT(ind.id) AS compter, ind.target, AVG(fil.value)
  FROM fillindicator fil, assignindicator ass, indicator ind, phase ph, project proj, program prog
  WHERE fil.assignindicator_id = ass.id AND ass.indicator_id = ind.id AND ind.purpose='Increase' AND ind.`type` = 'Number'
              AND ass.phase_id = ph.id AND ph.project_id = proj.id AND proj.program_id = prog.id
              AND prog.client_id = cl.id
  GROUP BY ind.id
  HAVING SUM(fil.value) >= ind.target) AS T
) AS countincrease2,
(SELECT COUNT(ind.id)
FROM assignindicator ass, indicator ind, phase ph, project proj, program prog
WHERE ass.indicator_id = ind.id AND ass.phase_id = ph.id AND ph.project_id = proj.id  AND proj.program_id = prog.id
        AND prog.client_id = cl.id
) AS totalind
FROM execution ex LEFT JOIN assignment ass ON ass.id = ex.assignment_id
                LEFT JOIN activity act ON act.id = ass.activity_id
                LEFT JOIN product prod ON prod.id = act.product_id
                LEFT JOIN result res ON res.id = prod.result_id
                LEFT JOIN specificgoal sg ON sg.id = res.specificGoal_id
                LEFT JOIN project proj ON proj.id = sg.project_id
                LEFT JOIN program prog ON proj.program_id = prog.id
                LEFT JOIN client cl ON prog.client_id = cl.id
WHERE cl.id = '{$clientId}'
GROUP BY cl.id");

while ($res=$data->fetch()) {
    $numbers=array_merge($numbers, array(['Consumedbudget'=>$res['counsumedbudget'],'Pourcentageconsumed'=>round($res['counsumedbudget']/$res['assignedbudged']*100, 2),
                                    'Achievedindicateur'=>$res['countindireduce']+$res['countindiincrease']+$res['countincrease2'],
                                    'Pourcentageachived'=>round(($res['countindireduce']+$res['countindiincrease']+$res['countincrease2'])/$res['totalind']*100, 2),
                                    'Programclosed'=>$res['closedprogram'],
                                    'Pourcentageclosed'=>round($res['closedprogram']/$res['totalprogram']*100, 2)]));
}
print(json_encode($numbers));
<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$donnees = array();
$donnees2 = array();
$entete = array();

$clientId = $_GET['clientId'];
$data=MealConnection::connect()->query("SELECT prog.code,
(SELECT COUNT(compter)
FROM(
 SELECT COUNT(ind.id) AS compter, ind.target, AVG(fil.value)
 FROM fillindicator fil, assignindicator ass, indicator ind, phase ph, project proj
 WHERE fil.assignindicator_id = ass.id AND ass.indicator_id = ind.id AND ind.purpose='Reduce'
       AND ass.phase_id = ph.id AND ph.project_id = proj.id AND proj.program_id = prog.id
 GROUP BY ind.id
 HAVING AVG(fil.value) <= ind.target) AS T
) AS countindireduce,
(SELECT COUNT(compter)
FROM(
 SELECT COUNT(ind.id) AS compter, ind.target, AVG(fil.value)
 FROM fillindicator fil, assignindicator ass, indicator ind, phase ph, project proj
 WHERE fil.assignindicator_id = ass.id AND ass.indicator_id = ind.id AND ind.purpose='Increase' AND ind.`type` = 'Percentage'
       AND ass.phase_id = ph.id AND ph.project_id = proj.id AND proj.program_id = prog.id
 GROUP BY ind.id
 HAVING AVG(fil.value) >= ind.target) AS T
) AS countindiincrease,
(SELECT COUNT(compter)
FROM(
 SELECT COUNT(ind.id) AS compter, ind.target, AVG(fil.value)
 FROM fillindicator fil, assignindicator ass, indicator ind, phase ph, project proj
 WHERE fil.assignindicator_id = ass.id AND ass.indicator_id = ind.id AND ind.purpose='Increase' AND ind.`type` = 'Number'
       AND ass.phase_id = ph.id AND ph.project_id = proj.id AND proj.program_id = prog.id
 GROUP BY ind.id
 HAVING SUM(fil.value) >= ind.target) AS T
) AS countincrease2,
(SELECT COUNT(ind.id)
FROM assignindicator ass, indicator ind, phase ph, project proj
WHERE ass.indicator_id = ind.id AND ass.phase_id = ph.id AND ph.project_id = proj.id  AND proj.program_id = prog.id
) AS totalind
FROM execution ex LEFT JOIN assignment ass ON ass.id = ex.assignment_id
                 LEFT JOIN activity act ON act.id = ass.activity_id
                 LEFT JOIN product prod ON prod.id = act.product_id
                 LEFT JOIN result res ON res.id = prod.result_id
                 LEFT JOIN specificgoal sg ON sg.id = res.specificGoal_id
                 LEFT JOIN project proj ON proj.id = sg.project_id
                 LEFT JOIN program prog ON proj.program_id = prog.id
                 LEFT JOIN client cl ON prog.client_id = cl.id
WHERE cl.id='{$clientId}'
GROUP BY prog.id");
while($res = $data->fetch()){
    $entete = array_merge($entete, array($res['code']));
    $donnees = array_merge($donnees, array($res['countindireduce'] + $res['countindiincrease'] +$res['countincrease2']));
    $donnees2 = array_merge($donnees2, array($res['totalind']));
}
$series = array(
  [
    'name' => 'Total number',
  'type' => 'column',
  'data' => $donnees2
  ],
  [
    'name' => 'Achieved',
  'type' => 'column',
  'data' => $donnees
  ]
);
$chartOptions = array(
  'colors' => array('#1ba7e3cc', '#ff9b7e'),
  'animations' => array(
    'enabled' => true,
    'easing' => 'easeinout',
    'speed' => 1000
  ),
  'grid' => array(
    'show' => true,
    'strokeDashArray' => 0,
    'xaxis' => array(
      'lines' => array(
        'show' => true
      )
    )
  ),
  'chart' => array(
    'type' => 'bar'
  ),
  'fill' => array(
    'type' => 'gradient',
    'gradient' => array(
      'shade'=> 'dark',
      'type'=> 'horizontal',
      'shadeIntensity'=> 0.5,
      'inverseColors'=> false,
      'opacityFrom'=> 1,
      'opacityTo'=> 0.8,
      'stops'=> array (0, 100)
    )
  ),
  'dataLabels'=> array(
    'enabled'=> true,
    'enabledOnSeries'=> [1]
  ),
  'stroke'=> array (
    'width'=> [0, 4]
),
  'xaxis'=> array (
    'categories'=>$entete,
    'labels'=> array (
      'style'=> array (
        'colors'=> '#000043'
      )
    )
  ),
  'yaxis'=>array (
    'title'=> array(
      'text'=> 'Number of indicators',
      'style'=> array(
        'color'=> '#000043'
    )
  ),
    'labels'=> array (
      'style'=> array (
        'colors'=> '#000043'
      )
    )
  )
      );
$dataS2 = array([
  'chartOptions'=>$chartOptions,
  'series' => $series
]);
print(json_encode($dataS2));

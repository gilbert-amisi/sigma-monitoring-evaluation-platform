<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$clientId = $_GET['clientId'];
$donnees = array();
$donnees2 = array();
$entete = array();

$data=MealConnection::connect()->query("SELECT SUM(ex.cost) AS cousumed, SUM(ass.budget) AS assigned, prog.code
                                        FROM execution ex LEFT JOIN assignment ass ON ex.assignment_id = ass.id
                                                                    LEFT JOIN activity act ON ass.activity_id = act.id
                                                                    LEFT JOIN product prod ON act.product_id = prod.id
                                                                    LEFT JOIN result res ON prod.result_id = res.id
                                                                    LEFT JOIN specificgoal sg ON res.specificGoal_id = sg.id
                                                                    LEFT JOIN project proj ON sg.project_id = proj.id
                                                                    LEFT JOIN program prog ON proj.program_id = prog.id
                                                                    LEFT JOIN client cl ON prog.client_id = cl.id
                                        WHERE cl.id = '{$clientId}'
                                        GROUP BY prog.id");
while($res = $data->fetch()){
    $entete = array_merge($entete, array($res['code']));
    $donnees = array_merge($donnees, array($res['assigned']));
    $donnees2 = array_merge($donnees2, array($res['cousumed']));
}
$series = array(
  [
    'name' => 'Assigned budget',
  'type' => 'column',
  'data' => $donnees
  ],
  [
    'name' => 'Consumed budget',
  'type' => 'column',
  'data' => $donnees2
  ]
);
$chartOptions = array(
  'colors' => array('#d66c00', '#5c5c00', '#bcb4e0'),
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
    'type' => 'line'
  ),
  'fill' => array(
    'type' => 'gradient',
    'gradient' => array(
      'shade'=> 'dark',
      'type'=> 'vertical',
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
      'text'=> 'Budget in USD',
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

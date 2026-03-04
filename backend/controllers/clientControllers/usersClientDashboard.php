<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$donnees = array();
$donnees2 = array();
$entete = array();

$data=MealConnection::connect()->query("SELECT COUNT(us.id) AS currentuser, IFNULL(SUM(DISTINCT sub.maxnumber), 0) AS maxnumber, cl.name
                                            FROM user us LEFT JOIN client cl ON us.client_id = cl.id
                                                                LEFT JOIN subscription sub ON cl.id = sub.client_id
                                            GROUP BY cl.id");
while($res = $data->fetch()){
    $entete = array_merge($entete, array($res['name']));
    $donnees = array_merge($donnees, array($res['currentuser']));
    $donnees2 = array_merge($donnees2, array($res['maxnumber']));
}
$series = array(
  [
    'name' => 'Current user',
  'type' => 'column',
  'data' => $donnees
  ],
  [
    'name' => 'Max user',
  'type' => 'column',
  'data' => $donnees2
  ]
);
$chartOptions = array(
  'colors' => array('#51a1ad', '#780778', '#bcb4e0'),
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
      'text'=> 'Number of Users',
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

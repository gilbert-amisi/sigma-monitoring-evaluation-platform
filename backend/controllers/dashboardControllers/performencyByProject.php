<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$donnees = array();
$entete = array();
$indicatorId =$_GET['indicatorId'];

$data = MealConnection::connect()->query("SELECT proj.code,
                                          (SELECT COUNT(fil.id)
                                          FROM fillcrossindicator fil LEFT JOIN assigncrossindicator ass ON fil.assigncrossindicator_id = ass.id
                                          WHERE ass.crossindicator_id = '{$indicatorId}') AS numberfil,
                                          CASE
                                            WHEN ind.`type`='Percentage' AND ind.purpose='Increase' THEN SUM(fil.value)
                                            WHEN ind.`type`='Percentage' AND ind.purpose='Reduce' THEN SUM(fil.value)
                                            WHEN ind.`type`='Number' AND ind.purpose='Increase' THEN SUM(fil.value)
                                          ELSE SUM(fil.value)
                                          END AS achivement
                                          FROM fillcrossindicator fil LEFT JOIN assigncrossindicator ass ON fil.assigncrossindicator_id = ass.id
                                                            LEFT JOIN project proj ON ass.project_id = proj.id
                                                            LEFT JOIN crossindicator ind ON ass.crossindicator_id = ind.id
                                          WHERE ass.crossindicator_id = '{$indicatorId}'
                                          GROUP BY proj.id");
while ($res = $data->fetch()) {
    $donnees = array_merge($donnees, array(round($res['achivement']/$res['numberfil'], 2)));
    $entete = array_merge($entete, array($res['code']));
}

$dataS2 = array([
  'donnees' => $donnees,
  'entete' => $entete
]);
print(json_encode($dataS2));

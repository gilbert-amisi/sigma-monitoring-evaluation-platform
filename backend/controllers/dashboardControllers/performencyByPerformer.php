<?php

include '../../models/database/connection.php';

$fd = json_decode(file_get_contents("php://input"));
header('Access-Control-Allow-Header: *');
header('Access-Control-Allow-Origin:*');

$donnees = array();
$entete = array();
$indicatorId =$_GET['indicatorId'];

$data = MealConnection::connect()->query("SELECT per.id, per.name,
                                            (SELECT COUNT(fill.id)
                                            FROM fillindicator fill, assignindicator ass, indicator ind
                                            WHERE fill.assignindicator_id = ass.id AND ass.indicator_id = ind.id AND ind.id = '{$indicatorId}'
                                            ) AS numberfil,
                                            CASE
                                                WHEN ind.`type`='Percentage' AND ind.purpose='Increase' THEN SUM(fil.value)
                                                WHEN ind.`type`='Percentage' AND ind.purpose='Reduce' THEN SUM(fil.value)
                                                WHEN ind.`type`='Number' AND ind.purpose='Increase' THEN SUM(fil.value)
                                            ELSE SUM(fil.value)
                                            END AS achivement
                                            FROM fillindicator fil LEFT JOIN assignindicator ass ON fil.assignindicator_id = ass.id
                                                                        LEFT JOIN performer per ON ass.performer_id = per.id
                                                                        LEFT JOIN indicator ind ON ass.indicator_id = ind.id
                                                                        LEFT JOIN phase ph ON ass.phase_id = ph.id
                                                                        LEFT JOIN project proj ON ph.project_id = proj.id
                                                                        LEFT JOIN program prog ON proj.program_id = prog.id
                                                                        LEFT JOIN client cl ON prog.client_id = cl.id
                                            WHERE ind.id = '{$indicatorId}'
                                            GROUP BY per.id");
while ($res = $data->fetch()) {
    $donnees = array_merge($donnees, array(round($res['achivement']/$res['numberfil'], 2)));
    $entete = array_merge($entete, array($res['name']));
}

$dataS2 = array([
  'donnees' => $donnees,
  'entete' => $entete
]);
print(json_encode($dataS2));

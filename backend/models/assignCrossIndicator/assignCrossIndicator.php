<?php

class AssignCrossIndicator
{
    function addAssignCross($indicatorId, $performerId, $projectId, $start, $end, $instruction, $target)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO assigncrossindicator(crossindicator_id, performer_id, project_id, `start`, `end`, instruction, target) VALUES (?,?,?,?,?,?,?)");
            $query->execute([$indicatorId, $performerId, $projectId, $start, $end, $instruction, $target]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateAssignCross($assignId, $performerId, $projectId, $start, $end, $instruction, $target)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE assigncrossindicator SET performer_id =?, project_id=?, `start`=?, `end`=?, instruction=?, target=? WHERE id=?");
            $query->execute([$performerId, $projectId, $start, $end, $instruction, $target, $assignId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function deleteAssignCross($assignId)
    {
        try {
            $query = MealConnection::connect()->prepare("DELETE FROM assigncrossindicator WHERE id=?");
            $query->execute([$assignId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function getEmailProjectManager($assignId)
    {
        try {
            $data = MealConnection::connect()->query("SELECT DISTINCT us.email
                                                        FROM assigncrossindicator ass LEFT JOIN project proj ON ass.project_id = proj.id
                                                                                                    LEFT JOIN projectmanager pm ON proj.projectmanager_id = pm.id
                                                                                                    LEFT JOIN user us ON pm.user_id = us.id
                                                        WHERE ass.id = '{$assignId}'");
            return $data->fetchAll();
        } catch (Exception $th) {
            return null;
        }
    }
}
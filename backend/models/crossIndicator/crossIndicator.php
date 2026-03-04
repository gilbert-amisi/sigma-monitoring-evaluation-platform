<?php

class CrossIndicator
{
    function addCrossIndicator($name, $baseline, $purpose, $type, $datasource, $target, $clientId)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO crossindicator(name, baseline, purpose, `type`, datasource, target, client_id) VALUES (?,?,?,?,?,?,?)");
            $query->execute([$name, $baseline, $purpose, $type, $datasource, $target, $clientId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateCrossIndicator($indicatorId, $name, $baseline, $purpose, $type, $datasource, $target)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE crossindicator SET name =?, baseline=?, purpose=?, `type`=?, datasource=?, target=? WHERE id = ?");
            $query->execute([$name, $baseline, $purpose, $type, $datasource, $target, $indicatorId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function deleteCrossIndicator($indicatorId)
    {
        try {
            $query = MealConnection::connect()->prepare("DELETE FROM crossindicator WHERE id = ?");
            $query->execute([$indicatorId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function statusCrossIndicator($indicatorId, $status)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE crossindicator SET `status` =? WHERE id = ?");
            $query->execute([$status, $indicatorId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }
}
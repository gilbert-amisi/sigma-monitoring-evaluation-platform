<?php

class FillCrossIndicator
{
    function addFillCrossIndicator($value, $datasource, $date, $evidence, $comment, $indicatorId)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO fillcrossindicator(value, datasource, date, evidence, `comment`, assigncrossindicator_id) VALUES (?,?,?,?,?,?)");
            $query->execute([$value, $datasource, $date, $evidence, $comment, $indicatorId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function addWithoutEvidenceFillCross($value, $datasource, $date, $comment, $indicatorId)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO fillcrossindicator(value, datasource, date,`comment`, assigncrossindicator_id) VALUES (?,?,?,?,?)");
            $query->execute([$value, $datasource, $date, $comment, $indicatorId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateFillCross($fillCrossId, $value, $datasource, $date, $evidence, $comment)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE fillcrossindicator SET value=?, datasource=?, date=?, evidence=?, `comment`=? WHERE id = ?");
            $query->execute([$value, $datasource, $date, $evidence, $comment, $fillCrossId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateFillCrossWithoutEvidence($fillCrossId, $value, $datasource, $date, $comment)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE fillcrossindicator SET value=?, datasource=?, date=?, `comment`=? WHERE id = ?");
            $query->execute([$value, $datasource, $date, $comment, $fillCrossId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function deleteFillCross($fillCrossId)
    {
        try {
            $query = MealConnection::connect()->prepare("DELETE FROM fillcrossindicator WHERE id = ?");
            $query->execute([$fillCrossId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function changeStatus($fillCrossId, $status)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE fillcrossindicator SET `status`=? WHERE id = ?");
            $query->execute([$status, $fillCrossId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }
}
<?php

class Subscription
{
    function addSubscription($start, $end, $level, $maxnumber, $clientId)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO subscription (`start`, `end`, `level`, maxnumber, client_id) VALUES (?,?,?,?,?)");
            $query->execute([$start, $end, $level, $maxnumber, $clientId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateSubscription($subscriptionId, $start, $end, $level, $maxnumber)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE subscription SET `start`=?, `end`=?, `level`=?, maxnumber = ? WHERE id = ?");
            $query->execute([$start, $end, $level, $maxnumber, $subscriptionId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function deleteSubscription($subscriptionId)
    {
        try {
            $query = MealConnection::connect()->prepare("DELETE FROM subscription WHERE id = ?");
            $query->execute([$subscriptionId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }
    function changeStatusSubscription($subscriptionId, $status)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE subscription SET status=? WHERE id = ?");
            $query->execute([$status, $subscriptionId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }
}
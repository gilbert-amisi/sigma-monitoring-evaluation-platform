<?php

class Client
{
    function addClient($name, $website, $logo)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO `client`(name, website, logo) VALUES(?,?,?)");
            $query->execute([$name, $website, $logo]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function addClientWithoutLogo($name, $website)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO `client`(name, website, logo) VALUES(?,?,?)");
            $query->execute([$name, $website, $logo]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateClient($clientId, $name, $website, $logo)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE `client` SET name=?, website=?, logo=? WHERE id=?");
            $query->execute([$name, $website, $logo, $clientId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function updateClientWithoutLogo($clientId, $name, $website)
    {
        try {
            $query = MealConnection::connect()->prepare("UPDATE `client` SET name=?, website=? WHERE id=?");
            $query->execute([$name, $website, $clientId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function deleteClient($clientId)
    {
        try {
            $query = MealConnection::connect()->prepare("DELETE FROM client WHERE id=?");
            $query->execute([$clientId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }

    function getMailMealManager($clientId)
    {
        try {
            $data = MealConnection::connect()->query("SELECT us.email
                                                        FROM subscription sub LEFT JOIN client cl ON sub.client_id = cl.id
                                                                                        LEFT JOIN user us ON cl.id = us.client_id
                                                        WHERE cl.id = '{$clientId}' AND us.`type` = 'Meal Manager'");
            return $data->fetchAll();
        } catch (Exception $th) {
            return null;
        }
    }
}
<?php

class ProgramManager
{
    function addProgramManager($name, $userId)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO programmanager(name, user_id) VALUES (?,?)");
            $query->execute([$name, $userId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }
    
    function getMailProgramManager($managerId){
        try {
            $data = MealConnection::connect()->query("SELECT DISTINCT us.email
                                                        FROM program prog LEFT JOIN programmanager pm ON prog.programManager_id = pm.id
                                                                                    LEFT JOIN user us ON pm.user_id = us.id
                                                        WHERE pm.id = '{$managerId}'");
            return $data->fetchAll();

        } catch (Exception $th) {
            return false;
        }
    }
}
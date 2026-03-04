<?php

class Library
{
    function addLibrary($title, $type, $date, $file, $comment, $projectId)
    {
        try {
            $query = MealConnection::connect()->prepare("INSERT INTO library(title, `type`, date, `file`, `comment`, project_id) VALUES (?,?,?,?,?,?)");
            $query->execute([$title, $type, $date, $file, $comment, $projectId]);
            return true;
        } catch (Exception $th) {
            return false;
        }
    }
}
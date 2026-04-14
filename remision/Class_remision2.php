<?php

require_once __DIR__ . '/../Core/Database.php';

class Conectar
{
    public static function con(): Database
    {
        return new Database();
    }
}

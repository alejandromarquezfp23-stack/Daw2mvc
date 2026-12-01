<?php

// Centraliza la conexion MySQL para que los DAO compartan la misma configuracion.
class DataBase {
    private const DB_HOST = '127.0.0.1';
    private const DB_USER = 'root';
    private const DB_PASS = 'root';
    private const DB_NAME = 'daw2mvc';
    private const DB_PORT = 3308;

    // Abre la conexion y fija UTF-8 para que la base de datos soporte tildes.
    public static function connect(
        $host = self::DB_HOST,
        $user = self::DB_USER,
        $pass = self::DB_PASS,
        $db = self::DB_NAME,
        $port = self::DB_PORT
    ) {
        $con = new mysqli($host, $user, $pass, $db, $port);

        if ($con->connect_error) {
            die("ERROR!!: No te puedes conectar: " . $con->connect_error);
        }

        $con->set_charset("utf8mb4");

        return $con;
    }
}
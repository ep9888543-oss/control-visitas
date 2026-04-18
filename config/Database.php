<?php
class Database {
    public $host = "localhost";
    public $db_name = "visitas_db";
    public $username = "usuario";
    public $password = "123456";
    public $conn;

    public function connect() {
        $this->conn = new PDO(
            "mysql:host={$this->host};dbname={$this->db_name};charset=utf8",
            $this->username,
            $this->password
        );

        return $this->conn;
    }
}
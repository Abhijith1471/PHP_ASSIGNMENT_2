<?php
class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "newpassword";   
    private $dbname = "pizza_db";
    private $port = 3305; 
    public $conn;

    public function __construct() {
        $this->connect();
    }

    private function connect() {
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->dbname
        );

        if ($this->conn->connect_error) {
            die("Database connection failed: " . $this->conn->connect_error);
        }
    }
}
?>

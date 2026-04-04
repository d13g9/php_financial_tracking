<?php

class Database {
    private $conn;
    private static $instance = null;


    private function __construct(){
        $user = "root";
        $table = "ledger";
        $database_url = "localhost";
        $dsn = "mysql:host=localhost;dbname=ledger";
        $password = getenv('MYSQL_TOKEN');

        try {
                $this->conn = new PDO($dsn, $user,  $password);
                $this->conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
                $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // In a real application, you should log the error and handle it gracefully
            die("Database connection failed: " . $e->getMessage());
        }


    }

    public function runQuery(string $query){
        return $this->conn->query($query);
    }

    public static function getInstance(){

        if(!isset(self::$instance)) {
           self::$instance = new self();
        }

        return self::$instance->conn;
    }

    public function getConnection()
    {
        return $this->connection;
    }

}





?>
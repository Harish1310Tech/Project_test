<?php
echo __DIR__;
require_once __DIR__ . "/../config/config.php";

class App
{
    public $host = HOST;
    public $dbname = DBNAME;
    public $user = USER;
    public $pass = PASS;

    public $link;

    // Constructor
    public function __construct()
    {
        $this->connect();
    }

    // Database connection
    public function connect()
    {
        try {
            $this->link = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->dbname,
                $this->user,
                $this->pass
            );

            // Optional: Show errors
            $this->link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            echo "Database connection is working";
        } catch (PDOException $e) {
            die("Connection Failed: " . $e->getMessage());
        }
    }
}

?>
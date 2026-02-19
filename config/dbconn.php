<?php
class Database {
    private $host = "localhost";
    private $db   = "webservice";
    private $user = "root";
    private $pass = "";
    public $conn;

    public function getConnection() {
        $this->conn = new PDO(
            "mysql:host={$this->host};dbname={$this->db};charset=utf8",
            $this->user,
            $this->pass
        );
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $this->conn;
    }
}
?>
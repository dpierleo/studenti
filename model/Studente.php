<?php
class Studente {

    private $conn;
    private $table = "studenti";

    public $id;
    public $nome;
    public $email;

    public function __construct($db) {
        $this->conn = $db;
    }

    // READ ALL
    public function readAll() {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table}");
        $stmt->execute();
        return $stmt;
    }

    // READ ONE
    public function readOne() {
        $stmt = $this->conn->prepare(
            "SELECT * FROM {$this->table} WHERE id = ?"
        );
        $stmt->execute([$this->id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // CREATE
    public function create() {
        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (nome,email) VALUES (?,?)"
        );
        return $stmt->execute([$this->nome,$this->email]);
    }

    // UPDATE
    public function update() {
        $stmt = $this->conn->prepare(
            "UPDATE {$this->table}
             SET nome=?, email=?
             WHERE id=?"
        );
        return $stmt->execute([
            $this->nome,
            $this->email,
            $this->id
        ]);
    }

    // DELETE
    public function delete() {
        $stmt = $this->conn->prepare(
            "DELETE FROM {$this->table} WHERE id=?"
        );
        return $stmt->execute([$this->id]);
    }

    // FUNZIONE 1
    public function count() {
    $stmt = $this->conn->prepare(
        "SELECT COUNT(*) as totale FROM {$this->table}"
    );
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

}

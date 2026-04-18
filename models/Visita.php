<?php
class Visita {
    public $conn;
    public $table = "visitas";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($data) {
        $sql = "INSERT INTO {$this->table}
        (nombre_completo, persona_visitada, fecha, hora_entrada)
        VALUES (:nombre, :visitado, :fecha, :entrada)";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function getAll() {
        return $this->conn->query("SELECT * FROM {$this->table} ORDER BY id DESC");
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        $sql = "UPDATE {$this->table}
        SET nombre_completo=:nombre,
            persona_visitada=:visitado,
            fecha=:fecha,
            hora_entrada=:entrada,
            hora_salida=:salida
        WHERE id=:id";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id=?");
        return $stmt->execute([$id]);
    }
}
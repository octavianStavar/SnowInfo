<?php
/**
 * Slope Model
 * Gestionare Pârtii
 */

class Slope {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Obține toate Pârtiile
     */
    public function getAllSlopes() {
        try {
            $stmt = $this->pdo->query(
                "SELECT id, name, location, altitude, difficulty, length, status, description
                 FROM slopes ORDER BY name ASC"
            );
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Obține o anumită pârtie după ID
     */
    public function getSlopeById($id) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT id, name, location, altitude, difficulty, length, status, description
                 FROM slopes WHERE id = :id"
            );
            $stmt->execute([':id' => $id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Filtrare Pârtii după dificultate și status
     */
    public function filterSlopes($difficulty = null, $status = null, $location = null) {
        $query = "SELECT id, name, location, altitude, difficulty, length, status, description FROM slopes WHERE 1=1";
        $params = [];

        if ($difficulty) {
            $query .= " AND difficulty = :difficulty";
            $params[':difficulty'] = $difficulty;
        }

        if ($status) {
            $query .= " AND status = :status";
            $params[':status'] = $status;
        }

        if ($location) {
            $query .= " AND location LIKE :location";
            $params[':location'] = '%' . $location . '%';
        }

        $query .= " ORDER BY name ASC";

        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Adaugă o nouă pârtie (doar pentru admin)
     */
    public function addSlope($name, $location, $altitude, $difficulty, $length, $status, $description) {
        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO slopes (name, location, altitude, difficulty, length, status, description, created_at)
                 VALUES (:name, :location, :altitude, :difficulty, :length, :status, :description, NOW())"
            );

            return $stmt->execute([
                ':name' => $name,
                ':location' => $location,
                ':altitude' => $altitude,
                ':difficulty' => $difficulty,
                ':length' => $length,
                ':status' => $status,
                ':description' => $description
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Obține statistici
     */
    public function getStatistics() {
        try {
            $stmt = $this->pdo->query(
                "SELECT
                    COUNT(*) as total_slopes,
                    SUM(CASE WHEN status = 'Deschisă' THEN 1 ELSE 0 END) as open_slopes
                 FROM slopes"
            );
            return $stmt->fetch();
        } catch (PDOException $e) {
            return null;
        }
    }
}

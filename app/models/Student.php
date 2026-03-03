<?php
require_once APP_ROOT . '/config/database.php';

class Student {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
    }

    /**
     * Get all students
     */
    public function getAll() {
        $sql = "SELECT * FROM students ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Create a new student
     */
    public function create($studentId, $name, $email) {
        $sql = "INSERT INTO students (student_id, name, email) VALUES (:student_id, :name, :email)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':student_id', $studentId);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        return $stmt->execute();
    }

    /**
     * Delete a student by id
     */
    public function delete($id) {
        $sql = "DELETE FROM students WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}

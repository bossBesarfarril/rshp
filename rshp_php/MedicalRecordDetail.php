<?php
// app/Models/MedicalRecordDetail.php
require_once __DIR__ . '/../Core/Database.php';

class MedicalRecordDetail {
    private $db;
    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($medical_record_id, $action_type, $description, $administered_by = null) {
        $sql = "INSERT INTO medical_record_details (medical_record_id, action_type, description, administered_by) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$medical_record_id, $action_type, $description, $administered_by]);
        return $this->db->lastInsertId();
    }

    public function update($id, $action_type, $description) {
        $sql = "UPDATE medical_record_details SET action_type = ?, description = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$action_type, $description, $id]);
    }

    public function delete($id) {
        $sql = "DELETE FROM medical_record_details WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function getByRecord($medical_record_id) {
        $sql = "SELECT * FROM medical_record_details WHERE medical_record_id = ? ORDER BY performed_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$medical_record_id]);
        return $stmt->fetchAll();
    }
}

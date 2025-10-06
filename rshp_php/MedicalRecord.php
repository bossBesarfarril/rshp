<?php
// app/Models/MedicalRecord.php
require_once __DIR__ . '/../Core/Database.php';

class MedicalRecord {
    private $db;
    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($reservation_id, $nurse_id, $complaint, $diagnosis) {
        $sql = "INSERT INTO medical_records (reservation_id, nurse_id, complaint, diagnosis) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$reservation_id, $nurse_id, $complaint, $diagnosis]);
        return $this->db->lastInsertId();
    }

    public function update($id, $complaint, $diagnosis, $doctor_id = null) {
        $sql = "UPDATE medical_records SET complaint = ?, diagnosis = ?, doctor_id = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$complaint, $diagnosis, $doctor_id, $id]);
    }

    public function delete($id) {
        $sql = "DELETE FROM medical_records WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function findByReservation($reservation_id) {
        $sql = "SELECT * FROM medical_records WHERE reservation_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$reservation_id]);
        return $stmt->fetchAll();
    }

    public function findWithDetails($id) {
        $sql = "SELECT mr.*, mrd.id AS detail_id, mrd.action_type, mrd.description, mrd.performed_at
                FROM medical_records mr
                LEFT JOIN medical_record_details mrd ON mr.id = mrd.medical_record_id
                WHERE mr.id = ?
                ORDER BY mrd.performed_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchAll(); // post-process: group header & details
    }
}

<?php
// app/Controllers/NurseController.php
require_once __DIR__ . '/../Models/MedicalRecord.php';
require_once __DIR__ . '/../Models/MedicalRecordDetail.php';

class NurseController {
    private $mrModel;
    private $detailModel;
    public function __construct() {
        $this->mrModel = new MedicalRecord();
        $this->detailModel = new MedicalRecordDetail();
    }

    // tampilkan form create rekam medis (mengambil reservation id)
    public function createForm($reservation_id) {
        // load view: views/nurse/create_record.php (pastikan mengirim reservation_id)
        require __DIR__ . '/../../views/nurse/create_record.php';
    }

    public function store($data) {
        // $data: ['reservation_id','nurse_id','complaint','diagnosis']
        $mr_id = $this->mrModel->create($data['reservation_id'], $data['nurse_id'], $data['complaint'], $data['diagnosis']);
        // redirect / show success
        header("Location: /nurse/record/edit/{$mr_id}");
    }

    public function addDetail($medical_record_id, $detailData) {
        // detailData: ['action_type','description','administered_by']
        $this->detailModel->create($medical_record_id, $detailData['action_type'], $detailData['description'], $detailData['administered_by']);
        header("Location: /nurse/record/edit/{$medical_record_id}");
    }

    public function editForm($medical_record_id) {
        $recordRows = $this->mrModel->findWithDetails($medical_record_id);
        // process to get header + details
        require __DIR__ . '/../../views/nurse/edit_record.php';
    }

    // update basic record
    public function update($id, $data) {
        $this->mrModel->update($id, $data['complaint'], $data['diagnosis'], $data['doctor_id'] ?? null);
        header("Location: /nurse/record/edit/{$id}");
    }

    public function deleteDetail($detail_id, $medical_record_id) {
        $this->detailModel->delete($detail_id);
        header("Location: /nurse/record/edit/{$medical_record_id}");
    }
}

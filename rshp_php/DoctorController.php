<?php
require_once __DIR__ . '/../Models/MedicalRecord.php';
require_once __DIR__ . '/../Models/MedicalRecordDetail.php';

class DoctorController {
    private $mrModel, $detailModel;
    public function __construct() {
        $this->mrModel = new MedicalRecord();
        $this->detailModel = new MedicalRecordDetail();
    }

    public function show($medical_record_id) {
        $rows = $this->mrModel->findWithDetails($medical_record_id);
        // Transform rows => header + details array
        $header = null;
        $details = [];
        foreach ($rows as $r) {
            if (!$header) {
                $header = [
                    'id'=>$r['id'],
                    'reservation_id'=>$r['reservation_id'],
                    'nurse_id'=>$r['nurse_id'],
                    'complaint'=>$r['complaint'],
                    'diagnosis'=>$r['diagnosis'],
                    'created_at'=>$r['created_at']
                ];
            }
            if (!empty($r['detail_id'])) {
                $details[] = [
                    'id'=>$r['detail_id'],
                    'action_type'=>$r['action_type'],
                    'description'=>$r['description'],
                    'performed_at'=>$r['performed_at']
                ];
            }
        }
        require __DIR__ . '/../../views/doctor/show_record.php';
    }
}

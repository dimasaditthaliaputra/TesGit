<?php
/**
 * FILE: controllers/AttendanceSettingController.php
 * PURPOSE: Controller for managing Attendance Settings (R & U).
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/AttendanceSetting.php';
require_once __DIR__ . '/../helpers/functions.php';

class AttendanceSettingController {
    private $db;
    private $model;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->model = new AttendanceSetting($this->db);
        
        // Pastikan row setting ID=1 ada saat controller diinisiasi
        $this->model->initialize();
    }

    // Handle Update
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $this->model->clock_in_start_time = sanitize($_POST['clock_in_start_time']);
            $this->model->clock_in_end_time = sanitize($_POST['clock_in_end_time']);
            $this->model->clock_out_start_time = sanitize($_POST['clock_out_start_time']);

            // Basic Validation (contoh: pastikan format waktu terisi)
            if (empty($this->model->clock_in_start_time) || empty($this->model->clock_in_end_time) || empty($this->model->clock_out_start_time)) {
                setFlashMessage('danger', 'All attendance time settings are required!');
                redirect('admin/pages/attendance_settings/index.php');
                return;
            }

            if ($this->model->update()) {
                setFlashMessage('success', 'Attendance settings successfully updated!');
            } else {
                setFlashMessage('danger', 'Failed to update attendance settings!');
            }

            redirect('admin/pages/attendance_settings/index.php');
        }
    }

    // Get settings data (for Index page)
    public function getSettings() {
        if ($this->model->readOne()) {
            return [
                'clock_in_start_time' => $this->model->clock_in_start_time,
                'clock_in_end_time' => $this->model->clock_in_end_time,
                'clock_out_start_time' => $this->model->clock_out_start_time,
                'updated_at' => $this->model->updated_at
            ];
        }
        // Jika readOne gagal, harusnya sudah diinisialisasi, tapi untuk safety
        return null;
    }
}
?>
<?php
/**
 * FILE: controllers/AbsenceController.php
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Absence.php';
require_once __DIR__ . '/../helpers/functions.php'; // Assumption: contains setFlashMessage, redirect

class AbsenceController {
    private $db;
    private $absence;
    private $upload_dir = 'absence';

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->absence = new Absence($this->db);
    }

    /**
     * Determine what the dashboard should show
     * Returns: ['show_checkin' => bool, 'show_checkout' => bool, 'message' => string]
     */
    public function getDashboardState($member_id) {
        $settings = $this->absence->getSettings();
        if (!$settings) return ['error' => 'Settings not found'];

        $now = date('H:i:s');
        
        // Settings Times
        $clock_in_end = $settings['clock_in_end_time'];
        $clock_out_start = $settings['clock_out_start_time'];
        
        // Logic: Checkout appears 1 hour before clock_out_start
        $checkout_window_start = date('H:i:s', strtotime($clock_out_start) - 3600); // -1 Hour

        // Check existing records
        $has_check_in = $this->absence->getTodayEntry($member_id, 'CheckIn');
        $has_check_out = $this->absence->getTodayEntry($member_id, 'CheckOut');

        $state = [
            'show_checkin' => false,
            'show_checkout' => false,
            'info_message' => ''
        ];

        // LOGIC FLOW
        if ($has_check_in && $has_check_out) {
            $state['info_message'] = "You have completed attendance for today.";
            return $state;
        }

        if (!$has_check_in) {
            // Logic: Form CheckIn appear until clock_in_end_time
            $start_time = date('H:i:s', strtotime($settings['clock_in_start_time']) - 7200); // -2 hours, so half an hour before clock_in_start_time
            if ($now <= $clock_in_end && $now >= $start_time) {
                $state['show_checkin'] = true;
            } elseif ($now < $start_time) {
                $state['info_message'] = "Check-In available at " . $start_time;
            } else {
                $state['info_message'] = "Check-In period has ended (" . $clock_in_end . ").";
            }
        } elseif ($has_check_in && !$has_check_out) {
            // Logic: Form CheckOut appear 1 hour before clock_out_start_time
            if ($now >= $checkout_window_start) {
                $state['show_checkout'] = true;
            } else {
                $state['info_message'] = "Check-Out available at " . $checkout_window_start;
            }
        }

        return $state;
    }

    public function submitAttendance($member_id, $type) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $settings = $this->absence->getSettings();
            $now_time = date('H:i:s');
            $today = date('Y-m-d');

            // 1. Calculate Status
            $status = 'ON_TIME';

            if ($type === 'CheckIn') {
                $start_time = $settings['clock_in_start_time'];
                // Logic: Late while > clock_in_start_time
                if ($now_time > $start_time) {
                    $status = 'Late';
                }
            } elseif ($type === 'CheckOut') {
                $out_start = $settings['clock_out_start_time'];
                // Logic: Left_Early while <= clock_out_start_time
                if ($now_time <= $out_start) {
                    $status = 'Left_Early';
                }
            }

            // 2. Handle Base64 Image
            $photo_path = null;
            if (!empty($_POST['photo_data'])) {
                // remove "data:image/png;base64,"
                $img_parts = explode(";base64,", $_POST['photo_data']);
                $image_type_aux = explode("image/", $img_parts[0]);
                $image_type = $image_type_aux[1];
                $image_base64 = base64_decode($img_parts[1]);
                
                $filename = $member_id . '_' . $type . '_' . time() . '.png';
                $path = UPLOAD_DIR . $this->upload_dir . '/' .  $filename; // Ensure UPLOAD_DIR is defined in config

                // Ensure dir exists
                if (!is_dir(UPLOAD_DIR . $this->upload_dir)) {
                    mkdir(UPLOAD_DIR . $this->upload_dir, 0777, true);
                }

                file_put_contents($path, $image_base64);
                $photo_path = $filename;
            }

            // 3. Save to Model
            $this->absence->lab_member_id = $member_id;
            $this->absence->date_presence = $today;
            $this->absence->time_presence = $now_time;
            $this->absence->presence_type = $type;
            $this->absence->presence_status = $status;
            $this->absence->photo_path = $photo_path;
            $this->absence->latitude = $_POST['latitude'] ?? '';
            $this->absence->longitude = $_POST['longitude'] ?? '';

            if ($this->absence->create()) {
                setFlashMessage('success', $type . ' Successful! Status: ' . $status);
                redirect('member/pages/absence/index.php'); // Adjust redirect path
            } else {
                setFlashMessage('danger', 'System error. Please try again.');
            }
        }
    }

    public function getLog($member_id) {
        $stmt = $this->absence->readLogByMember($member_id);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
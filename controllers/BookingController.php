<?php
/**
 * FILE: controllers/BookingController.php
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../helpers/functions.php';

class BookingController {
    private $db;
    private $booking;

    public function __construct() {
        // if (session_status() === PHP_SESSION_NONE) session_start();
        // if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true) {
        //     header('Location: ' . ADMIN_URL . 'pages/auth/login.php');
        //     exit;
        // }
        $database = new Database();
        $this->db = $database->getConnection();
        $this->booking = new Booking($this->db);
    }

    // --- DATA GETTERS (Untuk dipanggil di View) ---

    public function getManageData() {
        return [
            'ruang' => $this->booking->getRoomBookingsByStatus('Pending'),
            'alat'  => $this->booking->getAlatBookingsByStatus('Pending')
        ];
    }

    public function getStatusData() {
        return [
            'ruang_active'  => $this->booking->getRoomBookingsByStatus('Disetujui'),
            'ruang_history' => $this->booking->getRoomBookingHistory(),
            'alat_active'   => $this->booking->getAlatBookingsByStatus('Disetujui'),
            'alat_history'  => $this->booking->getAlatBookingHistory()
        ];
    }

    // --- ACTIONS (Sama seperti sebelumnya) ---

    public function handleAction($action, $type, $id) {
        $id = (int)$id;
        if ($type == 'ruang') {
            if ($action == 'approve') {
                $this->booking->updateStatusRuangan($id, 'Disetujui');
                setFlashMessage('success', 'Booking ruangan disetujui.');
            } elseif ($action == 'reject') {
                $this->booking->updateStatusRuangan($id, 'Ditolak');
                setFlashMessage('success', 'Booking ruangan ditolak.');
            } elseif ($action == 'complete') {
                $this->booking->updateStatusRuangan($id, 'Selesai');
                setFlashMessage('success', 'Peminjaman selesai.');
                redirect('admin/pages/booking/status.php'); // Pindah ke status
                return;
            }
            redirect('admin/pages/booking/manage.php');
        } 
        elseif ($type == 'alat') {
            if ($action == 'approve') {
                $res = $this->booking->approveAlat($id);
                if (strpos($res, 'STOK') !== false) setFlashMessage('danger', $res);
                else setFlashMessage('success', 'Booking alat disetujui.');
            } elseif ($action == 'reject') {
                $this->booking->rejectAlat($id);
                setFlashMessage('success', 'Booking alat ditolak.');
            } elseif ($action == 'return') {
                $this->booking->returnAlat($id);
                setFlashMessage('success', 'Alat dikembalikan.');
                redirect('admin/pages/booking/status.php'); // Pindah ke status
                return;
            }
            redirect('admin/pages/booking/manage.php');
        }
    }
}
?>
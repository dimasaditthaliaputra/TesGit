<?php
/**
 * FILE: controllers/StaffController.php
 * FUNGSI: Controller untuk menangani operasi CRUD staff
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Staff.php';
require_once __DIR__ . '/../models/StaffCertification.php';
require_once __DIR__ . '/../models/StaffCourse.php';
require_once __DIR__ . '/../models/StaffEducation.php';
require_once __DIR__ . '/../models/StaffPublication.php';
require_once __DIR__ . '/../models/StaffSosmed.php';
require_once __DIR__ . '/../models/Pilars.php';
require_once __DIR__ . '/../models/StaffPilars.php';
require_once __DIR__ . '/../helpers/functions.php';

class StaffController {
    private $db;
    private $staff;
    private $certification;
    private $course;
    private $education;
    private $publication;
    private $social_media;
    private $pilar;
    private $staffPilar;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->staff = new Staff($this->db);
        $this->certification = new StaffCertification($this->db);
        $this->course = new StaffCourse($this->db);
        $this->education = new StaffEducation($this->db);
        $this->publication = new StaffPublication($this->db);
        $this->social_media = new StaffSosmed($this->db);
        $this->pilar = new Pilars($this->db);
        $this->staffPilar = new StaffPilars($this->db);
    }

    private function refreshMaterializedView() {
        $this->db->exec("REFRESH MATERIALIZED VIEW mv_staff");
    }

    public function saveStaffPilars() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $staff_id = $_POST['staff_id'];
            // Ambil array checkbox (jika tidak ada yang dicentang, default array kosong)
            $pilar_ids = $_POST['pilar_ids'] ?? []; 

            if ($this->staffPilar->updatePilars($staff_id, $pilar_ids)) {
                setFlashMessage('success', 'Pilar keilmuan berhasil diperbarui!');
            } else {
                setFlashMessage('danger', 'Gagal memperbarui pilar.');
            }
            redirect('admin/pages/staff/edit.php?id=' . $staff_id);
        }
    }

    // Handle Create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->staff->name = sanitize($_POST['name']);
            $this->staff->position = sanitize($_POST['position']);
            $this->staff->email = sanitize($_POST['email']);
            $this->staff->profile_image = sanitize($_POST['profile_image']);
            $this->staff->bio = sanitize($_POST['bio']);
            $this->staff->nip = sanitize($_POST['nip']);
            $this->staff->nidn = sanitize($_POST['nidn']);

            // Handle file upload
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
                $upload = uploadFile($_FILES['profile_image'], 'staff', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    $this->staff->profile_image = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/staff/index.php');
                    return;
                }
            } else {
                $this->staff->profile_image = '';
            }

            if ($this->staff->create()) {
                setFlashMessage('success', 'Data staff berhasil ditambahkan!');
            } else {
                setFlashMessage('danger', 'Gagal menambahkan data staff!');
            }

            redirect('admin/pages/staff/index.php');
        }
    }

    // Handle Update
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->staff->id = $id;
            
            // Get old data
            if (!$this->staff->readOne()) {
                setFlashMessage('danger', 'Data staff tidak ditemukan!');
                redirect('admin/pages/staff/index.php');
                return;
            }

            $old_foto = $this->staff->profile_image;

            $this->staff->name = sanitize($_POST['name']);
            $this->staff->position = sanitize($_POST['position']);
            $this->staff->email = sanitize($_POST['email']);
            $this->staff->profile_image = sanitize($_POST['profile_image']);
            $this->staff->bio = sanitize($_POST['bio']);
            $this->staff->nip = sanitize($_POST['nip']);
            $this->staff->nidn = sanitize($_POST['nidn']);

            // Handle file upload
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
                $upload = uploadFile($_FILES['profile_image'], 'staff', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    // Delete old file
                    if ($old_foto) {
                        deleteFile($old_foto, 'staff');
                    }
                    $this->staff->profile_image = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/staff/index.php');
                    return;
                }
            } else {
                // Keep old foto
                $this->staff->profile_image = $old_foto;
            }

            if ($this->staff->update()) {
                setFlashMessage('success', 'Data staff berhasil diupdate!');
            } else {
                setFlashMessage('danger', 'Gagal mengupdate data staff!');
            }

            redirect('admin/pages/staff/index.php');
        }
    }

    public function addSosmed() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->social_media->staff_id = $_POST['staff_id'];
            $this->social_media->platform = sanitize($_POST['platform']);
            $this->social_media->url = sanitize($_POST['url']);

            if ($this->social_media->create()) {
                setFlashMessage('success', 'Sosial Media berhasil ditambahkan!');
            } else {
                setFlashMessage('danger', 'Gagal menambahkan Sosial.');
            }
            // Redirect kembali ke halaman edit staff yang sama
            redirect('admin/pages/staff/edit.php?id=' . $_POST['staff_id']);
        }
    }

    // METHOD BARU: Hapus Sertifikat
    public function deleteSosmed($id, $staff_id) {
        if ($this->social_media->delete($id)) {
            setFlashMessage('success', 'Sosial Media dihapus.');
        } else {
            setFlashMessage('danger', 'Gagal menghapus sosial media.');
        }
        redirect('admin/pages/staff/edit.php?id=' . $staff_id);
    }

    public function addPublication() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->publication->staff_id = $_POST['staff_id'];
            $this->publication->title = sanitize($_POST['title']);
            $this->publication->year = sanitize($_POST['year']);
            $this->publication->citations = sanitize($_POST['cititations']);
            $this->publication->url = sanitize($_POST['url']);

            if ($this->publication->create()) {
                setFlashMessage('success', 'Pendidikan berhasil ditambahkan!');
            } else {
                setFlashMessage('danger', 'Gagal menambahkan Pendidikan.');
            }
            // Redirect kembali ke halaman edit staff yang sama
            redirect('admin/pages/staff/edit.php?id=' . $_POST['staff_id']);
        }
    }

    // METHOD BARU: Hapus Sertifikat
    public function deletePublication($id, $staff_id) {
        if ($this->publication->delete($id)) {
            setFlashMessage('success', 'Publikasi dihapus.');
        } else {
            setFlashMessage('danger', 'Gagal menghapus publikasi.');
        }
        redirect('admin/pages/staff/edit.php?id=' . $staff_id);
    }

    public function addEducation() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->education->staff_id = $_POST['staff_id'];
            $this->education->degree = sanitize($_POST['degree']);
            $this->education->major = sanitize($_POST['major']);
            $this->education->institution = sanitize($_POST['institution']);
            $this->education->year_start = sanitize($_POST['year_start']);
            $this->education->year_end = sanitize($_POST['year_end']);

            if ($this->education->create()) {
                setFlashMessage('success', 'Pendidikan berhasil ditambahkan!');
            } else {
                setFlashMessage('danger', 'Gagal menambahkan Pendidikan.');
            }
            // Redirect kembali ke halaman edit staff yang sama
            redirect('admin/pages/staff/edit.php?id=' . $_POST['staff_id']);
        }
    }

    // METHOD BARU: Hapus Sertifikat
    public function deleteEducation($id, $staff_id) {
        if ($this->education->delete($id)) {
            setFlashMessage('success', 'Pendidikan dihapus.');
        } else {
            setFlashMessage('danger', 'Gagal menghapus pendidikan.');
        }
        redirect('admin/pages/staff/edit.php?id=' . $staff_id);
    }

    public function addCourse() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->course->staff_id = $_POST['staff_id'];
            $this->course->semester = sanitize($_POST['semester']);
            $this->course->course_name = sanitize($_POST['course_name']);

            if ($this->course->create()) {
                setFlashMessage('success', 'Pembelajaran berhasil ditambahkan!');
            } else {
                setFlashMessage('danger', 'Gagal menambahkan pembelajaran.');
            }
            // Redirect kembali ke halaman edit staff yang sama
            redirect('admin/pages/staff/edit.php?id=' . $_POST['staff_id']);
        }
    }

    // METHOD BARU: Hapus Sertifikat
    public function deleteCourse($id, $staff_id) {
        if ($this->course->delete($id)) {
            setFlashMessage('success', 'Pembelajaran dihapus.');
        } else {
            setFlashMessage('danger', 'Gagal menghapus pembelajaran.');
        }
        redirect('admin/pages/staff/edit.php?id=' . $staff_id);
    }

    public function addCertification() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->certification->staff_id = $_POST['staff_id'];
            $this->certification->certificate_name = sanitize($_POST['certificate_name']);
            $this->certification->issuer = sanitize($_POST['issuer']);
            $this->certification->year = sanitize($_POST['year']);

            if ($this->certification->create()) {
                setFlashMessage('success', 'Sertifikat berhasil ditambahkan!');
            } else {
                setFlashMessage('danger', 'Gagal menambahkan sertifikat.');
            }
            // Redirect kembali ke halaman edit staff yang sama
            redirect('admin/pages/staff/edit.php?id=' . $_POST['staff_id']);
        }
    }

    // METHOD BARU: Hapus Sertifikat
    public function deleteCertification($id, $staff_id) {
        if ($this->certification->delete($id)) {
            setFlashMessage('success', 'Sertifikat dihapus.');
        } else {
            setFlashMessage('danger', 'Gagal menghapus sertifikat.');
        }
        redirect('admin/pages/staff/edit.php?id=' . $staff_id);
    }

    // Handle Delete
    public function delete($id) {
        $this->staff->id = $id;
        
        // Get data first to delete file
        if ($this->staff->readOne()) {
            $foto = $this->staff->profile_image;
            
            if ($this->staff->delete()) {
                // Delete file
                if ($foto) {
                    deleteFile($foto, 'staff');
                }
                setFlashMessage('success', 'Data staff berhasil dihapus!');
            } else {
                setFlashMessage('danger', 'Gagal menghapus data staff!');
            }
        } else {
            setFlashMessage('danger', 'Data staff tidak ditemukan!');
        }

        redirect('admin/pages/staff/index.php');
    }

    // Get all staff
    public function getAll() {
        return $this->staff->readAll();
    }

    // Get staff by ID
    public function getById($id) {
        $this->staff->id = $id;
        if ($this->staff->readOne()) {
            return [
                'staff_data' => [ // Data Utama
                    'id' => $this->staff->id,
                    'name' => $this->staff->name,
                    'position' => $this->staff->position,
                    'email' => $this->staff->email,
                    'profile_image' => $this->staff->profile_image,
                    'bio' => $this->staff->bio,
                    'nip' => $this->staff->nip,
                    'nidn' => $this->staff->nidn
                ],
                // Data Pendukung (Sertifikasi)
                'certifications' => $this->certification->getByStaffId($id),
                'courses' => $this->course->getByStaffId($id),
                'educations' => $this->education->getByStaffId($id),
                'publications' => $this->publication->getByStaffId($id),
                'social_medias' => $this->social_media->getByStaffId($id),
                'all_pilars' => $this->pilar->getAllPilars(),
                'my_pilars'  => $this->staffPilar->getPilarIdsByStaffId($id)
            ];
            
        }
        return null;
    }

    // Get paginated staff
    public function getPaginated($page = 1, $limit = 10) {
        $total = $this->staff->countAll();
        $pagination = paginate($total, $limit, $page);
        
        $staffList = $this->staff->readPaginated($limit, $pagination['offset']);
        
        return [
            'data' => $staffList,
            'pagination' => $pagination,
            'total' => $total
        ];
    }
}
?>
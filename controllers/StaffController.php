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

class StaffController
{
    private $db;
    private $staff;
    private $certification;
    private $course;
    private $education;
    private $publication;
    private $social_media;
    private $pilar;
    private $staffPilar;

    public function __construct()
    {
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

    public function saveStaffPilars()
    {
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
    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // --- 1. Ambil Data Dasar Staff ---
            $this->staff->name = sanitize($_POST['name']);
            $this->staff->position = sanitize($_POST['position']);
            $this->staff->email = sanitize($_POST['email']);
            $this->staff->bio = sanitize($_POST['bio']);
            $this->staff->nip = sanitize($_POST['nip']);
            $this->staff->nidn = sanitize($_POST['nidn']);
            $this->staff->profile_image = ''; // Default

            // --- 2. Ambil Data Array/Multiple Inputs ---
            $staff_pilars_ids = $_POST['pillars'] ?? [];
            $staff_socials_urls = $_POST['social_url'] ?? [];
            $staff_certifications = $_POST['certifications'] ?? [];
            $staff_educations = $_POST['educations'] ?? [];
            $staff_courses_raw = $_POST['courses'] ?? [];
            $staff_publications = $_POST['publications'] ?? [];

            // --- 3. Normalisasi Data ke Format JSONB ---

            // a. Pilars
            $pilars_jsonb = [];
            foreach ($staff_pilars_ids as $pilar_id) {
                $pilars_jsonb[] = ['id' => (int)$pilar_id];
            }
            $pilars_jsonb = json_encode($pilars_jsonb);

            // b. Socials
            $socials_jsonb = [];
            foreach ($staff_socials_urls as $platform_id => $url) {
                if (!empty($url)) {
                    $socials_jsonb[] = ['id_platform' => (int)$platform_id, 'url' => sanitize($url)];
                }
            }
            $socials_jsonb = json_encode($socials_jsonb);

            // c. Certifications
            $certs_jsonb = json_encode(array_values(array_map('array_map', array_fill(0, count($staff_certifications), 'sanitize'), $staff_certifications)));

            // d. Educations
            $edus_jsonb = json_encode(array_values(array_map('array_map', array_fill(0, count($staff_educations), 'sanitize'), $staff_educations)));

            // e. Courses
            $courses_combined = [];
            if (isset($staff_courses_raw['odd'])) {
                $courses_combined = array_merge($courses_combined, array_values($staff_courses_raw['odd']));
            }
            if (isset($staff_courses_raw['even'])) {
                $courses_combined = array_merge($courses_combined, array_values($staff_courses_raw['even']));
            }
            $courses_jsonb = json_encode(array_values(array_map('array_map', array_fill(0, count($courses_combined), 'sanitize'), $courses_combined)));

            // f. Publications
            $pubs_jsonb = json_encode(array_values(array_map('array_map', array_fill(0, count($staff_publications), 'sanitize'), $staff_publications)));

            // --- 4. Handle File Upload ---
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
                $upload = uploadFile($_FILES['profile_image'], 'staff', ['jpg', 'jpeg', 'png']);

                if ($upload['success']) {
                    $this->staff->profile_image = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/staff/index.php');
                    return;
                }
            }

            if ($this->staff->create($pilars_jsonb, $socials_jsonb, $certs_jsonb, $edus_jsonb, $courses_jsonb, $pubs_jsonb)) {
                $staff_id = $this->staff->id;
                setFlashMessage('success', "Data staff dan semua detailnya berhasil ditambahkan! (ID: {$staff_id})");
            } else {
                setFlashMessage('danger', 'Gagal menambahkan data staff dan detailnya!');
            }

            redirect('admin/pages/staff/index.php');
        }
    }

    // Handle Update
    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->staff->id = $id;

            if (!$this->staff->getDataId()) {
                setFlashMessage('danger', 'Data staff tidak ditemukan!');
                redirect('admin/pages/staff/index.php');
                return;
            }

            $old_foto = $this->staff->profile_image;

            $this->staff->name = sanitize($_POST['name']);
            $this->staff->position = sanitize($_POST['position']);
            $this->staff->email = sanitize($_POST['email']);
            $this->staff->bio = sanitize($_POST['bio']);
            $this->staff->nip = sanitize($_POST['nip']);
            $this->staff->nidn = sanitize($_POST['nidn']);

            $staff_pilars_ids = $_POST['pillars'] ?? [];
            $staff_socials_urls = $_POST['social_url'] ?? [];
            $staff_certifications = $_POST['certifications'] ?? [];
            $staff_educations = $_POST['educations'] ?? [];
            $staff_courses_raw = $_POST['courses'] ?? [];
            $staff_publications = $_POST['publications'] ?? [];

            $pilars_jsonb = [];
            foreach ($staff_pilars_ids as $pilar_id) {
                $pilars_jsonb[] = ['id' => (int)$pilar_id];
            }
            $pilars_jsonb = json_encode($pilars_jsonb);

            $socials_jsonb = [];
            foreach ($staff_socials_urls as $platform_id => $url) {
                if (!empty($url)) {
                    $socials_jsonb[] = ['platform_id' => (int)$platform_id, 'url' => sanitize($url)];
                }
            }
            $socials_jsonb = json_encode($socials_jsonb);

            $staff_certifications_clean = array_filter($staff_certifications, function ($cert) {
                return !empty($cert['name']);
            });
            $certs_jsonb = json_encode(array_values(array_map('array_map', array_fill(0, count($staff_certifications_clean), 'sanitize'), $staff_certifications_clean)));


            $staff_educations_clean = array_filter($staff_educations, function ($edu) {
                return !empty($edu['major']) && !empty($edu['degree']);
            });

            // Mulai Perbaikan Urutan Array Education
            $degree_order = array_flip(['S1', 'S2', 'S3']);
            usort($staff_educations_clean, function ($a, $b) use ($degree_order) {
                $orderA = $degree_order[$a['degree']] ?? 99;
                $orderB = $degree_order[$b['degree']] ?? 99;
                return $orderA <=> $orderB;
            });
            // Akhir Perbaikan Urutan Array Education

            $edus_jsonb = json_encode(array_values(array_map('array_map', array_fill(0, count($staff_educations_clean), 'sanitize'), $staff_educations_clean)));


            $courses_combined = [];
            if (isset($staff_courses_raw['odd'])) {
                $courses_combined = array_merge($courses_combined, array_values(array_filter($staff_courses_raw['odd'], function ($c) {
                    return !empty($c['name']);
                })));
            }
            if (isset($staff_courses_raw['even'])) {
                $courses_combined = array_merge($courses_combined, array_values(array_filter($staff_courses_raw['even'], function ($c) {
                    return !empty($c['name']);
                })));
            }
            $courses_jsonb = json_encode(array_values(array_map('array_map', array_fill(0, count($courses_combined), 'sanitize'), $courses_combined)));


            $staff_publications_clean = array_filter($staff_publications, function ($pub) {
                return !empty($pub['title']);
            });
            $pubs_jsonb = json_encode(array_values(array_map('array_map', array_fill(0, count($staff_publications_clean), 'sanitize'), $staff_publications_clean)));


            if (isset($_FILES['profile_image']) && !empty($_FILES['profile_image']['name']) && $_FILES['profile_image']['error'] === 0) {
                $upload = uploadFile($_FILES['profile_image'], 'staff', ['jpg', 'jpeg', 'png']);

                if ($upload['success']) {
                    if ($old_foto && $old_foto !== 'default.png') {
                        deleteFile($old_foto, 'staff');
                    }
                    $this->staff->profile_image = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/staff/edit.php?id=' . $id);
                    return;
                }
            } else {
                $this->staff->profile_image = $old_foto;
            }

            if ($this->staff->update($pilars_jsonb, $socials_jsonb, $certs_jsonb, $edus_jsonb, $courses_jsonb, $pubs_jsonb)) {
                setFlashMessage('success', 'Data staff dan semua detailnya berhasil diupdate!');
            } else {
                setFlashMessage('danger', 'Gagal mengupdate data staff dan detailnya!');
            }

            redirect('admin/pages/staff/index.php');
        }
    }

    public function addSosmed()
    {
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
    public function deleteSosmed($id, $staff_id)
    {
        if ($this->social_media->delete($id)) {
            setFlashMessage('success', 'Sosial Media dihapus.');
        } else {
            setFlashMessage('danger', 'Gagal menghapus sosial media.');
        }
        redirect('admin/pages/staff/edit.php?id=' . $staff_id);
    }

    public function addPublication()
    {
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
    public function deletePublication($id, $staff_id)
    {
        if ($this->publication->delete($id)) {
            setFlashMessage('success', 'Publikasi dihapus.');
        } else {
            setFlashMessage('danger', 'Gagal menghapus publikasi.');
        }
        redirect('admin/pages/staff/edit.php?id=' . $staff_id);
    }

    public function addEducation()
    {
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
    public function deleteEducation($id, $staff_id)
    {
        if ($this->education->delete($id)) {
            setFlashMessage('success', 'Pendidikan dihapus.');
        } else {
            setFlashMessage('danger', 'Gagal menghapus pendidikan.');
        }
        redirect('admin/pages/staff/edit.php?id=' . $staff_id);
    }

    public function addCourse()
    {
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
    public function deleteCourse($id, $staff_id)
    {
        if ($this->course->delete($id)) {
            setFlashMessage('success', 'Pembelajaran dihapus.');
        } else {
            setFlashMessage('danger', 'Gagal menghapus pembelajaran.');
        }
        redirect('admin/pages/staff/edit.php?id=' . $staff_id);
    }

    public function addCertification()
    {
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
    public function deleteCertification($id, $staff_id)
    {
        if ($this->certification->delete($id)) {
            setFlashMessage('success', 'Sertifikat dihapus.');
        } else {
            setFlashMessage('danger', 'Gagal menghapus sertifikat.');
        }
        redirect('admin/pages/staff/edit.php?id=' . $staff_id);
    }

    // Handle Delete
    public function delete($id)
    {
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
    public function getAll()
    {
        return $this->staff->readAll();
    }

    // Get staff by ID
    // FILE: controllers/StaffController.php (getById method)

    // ... (dekat baris 373) ...

    // Get staff by ID
    public function getById($id)
    {
        // 1. SET ID di model agar Staff::readOne() bisa mengikat parameter :id
        $this->staff->id = $id;

        // 2. Panggil model readOne()
        $stmt = $this->staff->readOne();

        // 3. Cek apakah hasil eksekusi sukses dan ada data yang dikembalikan
        if ($stmt && $stmt->rowCount() > 0) { // <--- $stmt sekarang dijamin bukan boolean
            $staffData = $stmt->fetch(PDO::FETCH_ASSOC);

            // --- Proses Deserialisasi JSONB ---
            // ... (Semua logika deserialisasi JSONB tetap di sini) ...
            $staffData['pilars']         = (!empty($staffData['pilars']))         ? json_decode($staffData['pilars'], true)         : [];
            $staffData['socials']        = (!empty($staffData['socials']))        ? json_decode($staffData['socials'], true)        : [];
            $staffData['certifications'] = (!empty($staffData['certifications'])) ? json_decode($staffData['certifications'], true) : [];
            $staffData['educations']     = (!empty($staffData['educations']))     ? json_decode($staffData['educations'], true)     : [];
            $staffData['publications']   = (!empty($staffData['publications']))   ? json_decode($staffData['publications'], true)   : [];

            // Memisahkan Courses ke Ganjil/Genap
            $staffData['courses_raw'] = (!empty($staffData['courses'])) ? json_decode($staffData['courses'], true) : [];
            $staffData['courses'] = ['Ganjil' => [], 'Genap' => []];
            if (is_array($staffData['courses_raw'])) {
                foreach ($staffData['courses_raw'] as $course) {
                    $semesterKey = (strtolower($course['semester']) == 'odd' || strtolower($course['semester']) == 'ganjil') ? 'Ganjil' : 'Genap';
                    $staffData['courses'][$semesterKey][] = $course;
                }
            }
            unset($staffData['courses_raw']);

            // Ambil semua daftar Pilar dan Social Media untuk form select/checkbox
            $pillarsModel = new StaffPilars($this->db);
            $socialsModel = new StaffSosmed($this->db);

            $staffData['all_pilars'] = $pillarsModel->getPilarIdsByStaffId($id);
            $staffData['all_socials'] = $socialsModel->getByStaffId($id);

            return $staffData;
        }
        return null;
    }

    // Get paginated staff
    public function getPaginated($page = 1, $limit = 10)
    {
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

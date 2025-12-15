<?php

/**
 * FILE: controllers/StaffController.php
 * FUNCTION: Controller for handling staff CRUD operations
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Staff.php';
require_once __DIR__ . '/../models/StaffCertification.php';
require_once __DIR__ . '/../models/StaffCourse.php';
require_once __DIR__ . '/../models/StaffEducation.php';
require_once __DIR__ . '/../models/StaffPublication.php';
require_once __DIR__ . '/../models/StaffSosmed.php';
require_once __DIR__ . '/../models/Pilar.php';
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
        $this->pilar = new Pilar($this->db);
        $this->staffPilar = new StaffPilars($this->db);
    }

    public function saveStaffPilars()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $staff_id = $_POST['staff_id'];
            // Get checkbox array (if none are checked, default to an empty array)
            $pilar_ids = $_POST['pilar_ids'] ?? [];

            if ($this->staffPilar->updatePilars($staff_id, $pilar_ids)) {
                setFlashMessage('success', 'Scientific pillars updated successfully!');
            } else {
                setFlashMessage('danger', 'Failed to update pillars.');
            }
            redirect('admin/pages/staff/edit.php?id=' . $staff_id);
        }
    }

    // Handle Create
    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // --- 1. Get Basic Staff Data ---
            $this->staff->name = sanitize($_POST['name']);
            $this->staff->position = sanitize($_POST['position']);
            $this->staff->email = sanitize($_POST['email']);
            $this->staff->bio = sanitize($_POST['bio']);
            $this->staff->nip = sanitize($_POST['nip']);
            $this->staff->nidn = sanitize($_POST['nidn']);
            $this->staff->profile_image = ''; // Default

            // --- 2. Get Array/Multiple Inputs Data ---
            $staff_pilars_ids = $_POST['pillars'] ?? [];
            $staff_socials_urls = $_POST['social_url'] ?? [];
            $staff_certifications = $_POST['certifications'] ?? [];
            $staff_educations = $_POST['educations'] ?? [];
            $staff_courses_raw = $_POST['courses'] ?? [];
            $staff_publications = $_POST['publications'] ?? [];

            // --- 3. Normalize Data to JSONB Format ---

            // a. Pillars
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
                setFlashMessage('success', "Staff data and all details added successfully!");
            } else {
                setFlashMessage('danger', 'Failed to add staff data and details!');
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
                setFlashMessage('danger', 'Staff data not found!');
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

            // Start of Education Array Order Fix
            $degree_order = array_flip(['S1', 'S2', 'S3']);
            usort($staff_educations_clean, function ($a, $b) use ($degree_order) {
                $orderA = $degree_order[$a['degree']] ?? 99;
                $orderB = $degree_order[$b['degree']] ?? 99;
                return $orderA <=> $orderB;
            });
            // End of Education Array Order Fix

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
                setFlashMessage('success', 'Staff data and all details updated successfully!');
            } else {
                setFlashMessage('danger', 'Failed to update staff data and details!');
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
                setFlashMessage('success', 'Social Media added successfully!');
            } else {
                setFlashMessage('danger', 'Failed to add Social Media.');
            }
            // Redirect back to the same staff edit page
            redirect('admin/pages/staff/edit.php?id=' . $_POST['staff_id']);
        }
    }

    // NEW METHOD: Delete Certificate
    public function deleteSosmed($id, $staff_id)
    {
        if ($this->social_media->delete($id)) {
            setFlashMessage('success', 'Social Media deleted.');
        } else {
            setFlashMessage('danger', 'Failed to delete social media.');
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
                setFlashMessage('success', 'Education added successfully!');
            } else {
                setFlashMessage('danger', 'Failed to add Education.');
            }
            // Redirect back to the same staff edit page
            redirect('admin/pages/staff/edit.php?id=' . $_POST['staff_id']);
        }
    }

    // NEW METHOD: Delete Certificate
    public function deletePublication($id, $staff_id)
    {
        if ($this->publication->delete($id)) {
            setFlashMessage('success', 'Publication deleted.');
        } else {
            setFlashMessage('danger', 'Failed to delete publication.');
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
                setFlashMessage('success', 'Education added successfully!');
            } else {
                setFlashMessage('danger', 'Failed to add Education.');
            }
            // Redirect back to the same staff edit page
            redirect('admin/pages/staff/edit.php?id=' . $_POST['staff_id']);
        }
    }

    // NEW METHOD: Delete Certificate
    public function deleteEducation($id, $staff_id)
    {
        if ($this->education->delete($id)) {
            setFlashMessage('success', 'Education deleted.');
        } else {
            setFlashMessage('danger', 'Failed to delete education.');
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
                setFlashMessage('success', 'Course added successfully!');
            } else {
                setFlashMessage('danger', 'Failed to add course.');
            }
            // Redirect back to the same staff edit page
            redirect('admin/pages/staff/edit.php?id=' . $_POST['staff_id']);
        }
    }

    // NEW METHOD: Delete Certificate
    public function deleteCourse($id, $staff_id)
    {
        if ($this->course->delete($id)) {
            setFlashMessage('success', 'Course deleted.');
        } else {
            setFlashMessage('danger', 'Failed to delete course.');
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
                setFlashMessage('success', 'Certificate added successfully!');
            } else {
                setFlashMessage('danger', 'Failed to add certificate.');
            }
            // Redirect back to the same staff edit page
            redirect('admin/pages/staff/edit.php?id=' . $_POST['staff_id']);
        }
    }

    // NEW METHOD: Delete Certificate
    public function deleteCertification($id, $staff_id)
    {
        if ($this->certification->delete($id)) {
            setFlashMessage('success', 'Certificate deleted.');
        } else {
            setFlashMessage('danger', 'Failed to delete certificate.');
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
                setFlashMessage('success', 'Staff data deleted successfully!');
            } else {
                setFlashMessage('danger', 'Failed to delete staff data!');
            }
        } else {
            setFlashMessage('danger', 'Staff data not found!');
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

    // ... (near line 373) ...

    // Get staff by ID
    public function getById($id)
    {
        // 1. SET ID in the model so Staff::readOne() can bind the :id parameter
        $this->staff->id = $id;

        // 2. Call the readOne() model
        $stmt = $this->staff->readOne();

        // 3. Check if the execution was successful and if data was returned
        if ($stmt && $stmt->rowCount() > 0) { // <--- $stmt is now guaranteed not to be a boolean
            $staffData = $stmt->fetch(PDO::FETCH_ASSOC);

            // --- JSONB Deserialization Process ---
            // ... (All JSONB deserialization logic remains here) ...
            $staffData['pilars']         = (!empty($staffData['pilars']))         ? json_decode($staffData['pilars'], true)         : [];
            $staffData['socials']        = (!empty($staffData['socials']))        ? json_decode($staffData['socials'], true)        : [];
            $staffData['certifications'] = (!empty($staffData['certifications'])) ? json_decode($staffData['certifications'], true) : [];
            $staffData['educations']     = (!empty($staffData['educations']))     ? json_decode($staffData['educations'], true)     : [];
            $staffData['publications']   = (!empty($staffData['publications']))   ? json_decode($staffData['publications'], true)   : [];

            // Separating Courses into Odd/Even
            $staffData['courses_raw'] = (!empty($staffData['courses'])) ? json_decode($staffData['courses'], true) : [];
            $staffData['courses'] = ['Ganjil' => [], 'Genap' => []];
            if (is_array($staffData['courses_raw'])) {
                foreach ($staffData['courses_raw'] as $course) {
                    $semesterKey = (strtolower($course['semester']) == 'odd' || strtolower($course['semester']) == 'ganjil') ? 'Ganjil' : 'Genap';
                    $staffData['courses'][$semesterKey][] = $course;
                }
            }
            unset($staffData['courses_raw']);

            // Get all Pillar and Social Media lists for select/checkbox forms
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

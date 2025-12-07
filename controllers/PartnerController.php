<?php
/**
 * FILE: controllers/PartnerController.php
 * FUNCTION: Controller to handle partner CRUD operations
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Partner.php';
require_once __DIR__ . '/../helpers/functions.php';

class PartnerController {
    private $db;
    private $partner;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->partner = new Partner($this->db);
    }

    // Handle Create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->partner->partner_name = sanitize($_POST['partner_name']);
            $this->partner->url = sanitize($_POST['url']);

            // Handle file upload
            if (isset($_FILES['partner_logo']) && $_FILES['partner_logo']['error'] === 0) {
                 // File upload size validation (500KB is 524288 bytes)
                if ($_FILES['partner_logo']['size'] > 524288) {
                    setFlashMessage('danger', 'File size is too large! Maximum 500KB.');
                    redirect('admin/pages/partner/create.php'); 
                    return;
                }
                
                $upload = uploadFile($_FILES['partner_logo'], 'partner', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    $this->partner->partner_logo = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/partner/create.php'); 
                    return;
                }
            } else {
                $this->partner->partner_logo = '';
            }

            if ($this->partner->create()) {
                setFlashMessage('success', 'Partner data successfully added!');
            } else {
                setFlashMessage('danger', 'Failed to add partner data!');
            }

            redirect('admin/pages/partner/index.php');
        }
    }

    // Handle Update
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->partner->id = $id;
            
            // Get old data
            if (!$this->partner->readOne()) {
                setFlashMessage('danger', 'Partner data not found!');
                redirect('admin/pages/partner/index.php');
                return;
            }

            $old_logo = $this->partner->partner_logo;

            $this->partner->partner_name = sanitize($_POST['partner_name']);
            $this->partner->url = sanitize($_POST['url']);

            // Handle file upload
            if (isset($_FILES['partner_logo']) && $_FILES['partner_logo']['error'] === 0) {
                 // File upload size validation (500KB is 524288 bytes)
                if ($_FILES['partner_logo']['size'] > 524288) {
                    setFlashMessage('danger', 'File size is too large! Maximum 500KB.');
                    redirect('admin/pages/partner/edit.php?id=' . $id);
                    return;
                }

                $upload = uploadFile($_FILES['partner_logo'], 'partner', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    // Delete old file
                    if ($old_logo) {
                        deleteFile($old_logo, 'partner');
                    }
                    $this->partner->partner_logo = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/partner/edit.php?id=' . $id);
                    return;
                }
            } else {
                // Keep old logo if no new file is uploaded
                $this->partner->partner_logo = $old_logo;
            }

            if ($this->partner->update()) {
                setFlashMessage('success', 'Partner data successfully updated!');
            } else {
                setFlashMessage('danger', 'Failed to update partner data!');
            }

            redirect('admin/pages/partner/index.php');
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->partner->id = $id;
        
        // Get data first to delete file
        if ($this->partner->readOne()) {
            $logo = $this->partner->partner_logo;
            
            if ($this->partner->delete()) {
                // Delete file
                if ($logo) {
                    deleteFile($logo, 'partner');
                }
                setFlashMessage('success', 'Partner data successfully deleted!');
            } else {
                setFlashMessage('danger', 'Failed to delete partner data!');
            }
        } else {
            setFlashMessage('danger', 'Partner data not found!');
        }

        redirect('admin/pages/partner/index.php');
    }

    // Get all partner (Needed by getAll.php for DataTables)
    public function getAll() {
        return $this->partner->readAll();
    }

    // Get partner by ID (Needed for Edit/Update page)
    public function getById($id) {
        $this->partner->id = $id;
        if ($this->partner->readOne()) {
            return [
                'id' => $this->partner->id,
                'partner_name' => $this->partner->partner_name,
                'partner_logo' => $this->partner->partner_logo,
                'url' => $this->partner->url
            ];
        }
        return null;
    }
}
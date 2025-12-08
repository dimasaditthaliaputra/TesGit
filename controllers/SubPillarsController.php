<?php
/**
 * FILE: controllers/SubPillarsController.php
 * FUNCTION: Controller to handle product CRUD operations (Translated to English)
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/SubPilars.php';
require_once __DIR__ . '/../helpers/functions.php';

class SubPillarsController {
    private $db;
    private $subpilars;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->subpilars = new SubPilars($this->db);
    }

    // Handle Create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->subpilars->pilar_id = sanitize($_POST['pilar_id']);
            $this->subpilars->name = sanitize($_POST['name']);

            if ($this->subpilars->create()) {
                setFlashMessage('success', 'SubPilars data successfully added!');
            } else {
                setFlashMessage('danger', 'Failed to add product data!');
            }

            redirect('admin/pages/subpilars/index.php');
        }
    }

    // Handle Update
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->subpilars->id = $id;

            // Get old data
            if (!$this->subpilars->readOne()) {
                setFlashMessage('danger', 'SubPilars data not found!');
                redirect('admin/pages/subpilars/index.php');
                return;
            }

            $this->subpilars->pilar_id = sanitize($_POST['pilar_id']);
            $this->subpilars->name = sanitize($_POST['name']);

            if ($this->subpilars->update()) {
                setFlashMessage('success', 'SubPilars data successfully updated!');
            } else {
                setFlashMessage('danger', 'Failed to update product data!');
            }

            redirect('admin/pages/subpilars/index.php');
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->subpilars->id = $id;
        if ($this->subpilars->delete()) {
            setFlashMessage('success', 'SubPilars data successfully deleted!');
        } else {
            setFlashMessage('danger', 'Failed to delete product data!');
        }

        redirect('admin/pages/subpilars/index.php');
    }

    // Get all subpilars
    public function getAll() {
        return $this->subpilars->readAll();
    }

    // Get subpilars by ID
    public function getById($id) {
        $this->subpilars->id = $id;
        if ($this->subpilars->readOne()) {
            return [
                'id' => $this->subpilars->id,
                'pilar_id' => $this->subpilars->pilar_id,
                'name' => $this->subpilars->name
            ];
        }
        return null;
    }
}
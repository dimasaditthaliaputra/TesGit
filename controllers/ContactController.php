<?php
/**
 * FILE: controllers/ContactController.php
 * FUNCTION: Controller for handling contact message CRUD operations
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Contact.php';
require_once __DIR__ . '/../helpers/functions.php';

class ContactController {
    private $db;
    private $contact;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->contact = new Contact($this->db);
    }

    // Handle Create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->contact->name = sanitize($_POST['name']);
            $this->contact->institution = sanitize($_POST['institution']);
            $this->contact->email = sanitize($_POST['email']);
            $this->contact->phone_number = sanitize($_POST['phone_number']);
            $this->contact->message = sanitize($_POST['message']);

            if ($this->contact->create()) {
                setFlashMessage('success', 'Contact message sent successfully!');
            } else {
                setFlashMessage('danger', 'Failed to send contact message!');
            }

            redirect('contact.php'); // Redirect to contact page after submit
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->contact->id = $id;
        
        // Get data first to ensure it exists
        if ($this->contact->readOne()) {
            if ($this->contact->delete()) {
                setFlashMessage('success', 'Contact message deleted successfully!');
            } else {
                setFlashMessage('danger', 'Failed to delete contact message!');
            }
        } else {
            setFlashMessage('danger', 'Contact message not found!');
        }

        redirect('admin/pages/contact/index.php'); // Redirect to the contact management page
    }

    // Get all contact messages
    public function getAll() {
        return $this->contact->readAll();
    }

    // Get contact message by ID
    public function getById($id) {
        $this->contact->id = $id;
        if ($this->contact->readOne()) {
            return [
                'id' => $this->contact->id,
                'name' => $this->contact->name,
                'institution' => $this->contact->institution,
                'email' => $this->contact->email,
                'phone_number' => $this->contact->phone_number,
                'message' => $this->contact->message,
                'submit_date' => $this->contact->submit_date
            ];
        }
        return null;
    }

    // Get paginated contact messages
    public function getPaginated($page = 1, $limit = 10) {
        $total = $this->contact->countAll();
        $pagination = paginate($total, $limit, $page);
        
        $contactList = $this->contact->readPaginated($limit, $pagination['offset']);
        
        return [
            'data' => $contactList,
            'pagination' => $pagination,
            'total' => $total
        ];
    }

    // Search contact messages
    public function search($keyword) {
        return $this->contact->search($keyword);
    }
}
?>

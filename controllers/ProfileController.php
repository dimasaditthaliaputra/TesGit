<?php
/**
 * FILE: controllers/ProfileController.php
 * PURPOSE: Controller for managing lab member's own profile.
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Users.php';
require_once __DIR__ . '/../models/Member.php';
require_once __DIR__ . '/../helpers/functions.php';

class ProfileController {
    private $db;
    private $userModel;
    private $memberModel;
    private $upload_dir = 'member';

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->userModel = new Users($this->db);
        $this->memberModel = new Member($this->db);
    }

    /**
     * Helper: Get complete profile data (User + Member)
     */
    public function getProfileData($user_id) {
        // 1. Get User Data
        if (!$this->userModel->getById($user_id)) {
            return null;
        }

        // 2. Get Member Data (if linked)
        if ($this->userModel->id_member) {
            $this->memberModel->id = $this->userModel->id_member;
            if ($this->memberModel->readOne()) {
                // Return combined array
                return [
                    'user_id' => $this->userModel->id,
                    'username' => $this->userModel->username,
                    'role_name' => $this->userModel->role_name,
                    'member_id' => $this->memberModel->id,
                    'name' => $this->memberModel->name,
                    'member_email' => $this->memberModel->email, // Email from member table
                    'phone' => $this->memberModel->phone,
                    'profile_image' => $this->memberModel->profile_image,
                    'join_date' => $this->memberModel->join_date,
                    'status' => $this->memberModel->status
                ];
            }
        }

        // Return just user data if no member linked (Edge case)
        return [
            'user_id' => $this->userModel->id,
            'username' => $this->userModel->username,
            'role_name' => $this->userModel->role_name,
            'member_id' => null,
            'name' => 'No Member Data',
            'member_email' => $this->userModel->email,
            'phone' => '-',
            'profile_image' => '',
            'join_date' => '-',
            'status' => '-'
        ];
    }

    /**
     * Main method to render page and handle updates
     */
    public function index() {
        // Assume user_id is stored in session upon login
        $user_id = $_SESSION['user_id'] ?? null; 

        return $this->getProfileData($user_id);
    }

    /**
     * Logic to update profile details (Name, Email, Phone, Image)
     */
    public function handleProfileUpdate() {
        $user_id = $_SESSION['user_id'] ?? null; 
        // Fetch current data to get member_id and old image
        $currentData = $this->getProfileData($user_id);
        
        if (!$currentData['member_id']) {
            setFlashMessage('danger', 'Cannot update profile: No Member ID linked.');
            return;
        }

        // Set IDs in Model
        $this->userModel->id = $user_id;
        $this->userModel->id_member = $currentData['member_id'];

        // Sanitize Input
        $username = sanitize($_POST['username']);
        $name = sanitize($_POST['name']);
        $email = sanitize($_POST['email']);
        $phone = sanitize($_POST['phone']);
        
        // Image Handling
        $old_image = $currentData['profile_image'];
        $new_image = $old_image; // Default to old image

        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
            $upload = uploadFile($_FILES['profile_image'], $this->upload_dir, ['jpg', 'jpeg', 'png']);
            
            if ($upload['success']) {
                // Delete old file if it exists
                if ($old_image && file_exists(UPLOAD_DIR . $this->upload_dir . '/' . $old_image)) {
                    deleteFile($old_image, $this->upload_dir);
                }
                $new_image = $upload['filename'];
            } else {
                setFlashMessage('danger', 'Image upload failed: ' . $upload['message']);
                redirect('member/pages/profile/index.php');
                return;
            }
        }

        // Call Stored Procedure via User Model
        // Procedure args: p_user_id, p_member_id, p_username, p_member_name, p_member_email, p_member_phone, p_profile_image
        // Note: The model method handles binding internally
        
        if ($this->userModel->updateProfileSP(
            $username,
            $name,
            $email,
            $phone,
            $new_image
        )) {
            // Update Session Username if changed
            $_SESSION['username'] = $username;
            setFlashMessage('success', 'Profile successfully updated!');
        } else {
            setFlashMessage('danger', 'Failed to update profile. Database error.');
        }

        redirect('member/pages/profile/index.php');
    }

    /**
     * Logic to update password
     */
    public function handlePasswordUpdate() {
        $user_id = $_SESSION['user_id'] ?? null; 
        $this->userModel->id = $user_id;

        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        if ($new_password !== $confirm_password) {
            setFlashMessage('danger', 'New password and confirmation do not match!');
            redirect('member/pages/profile/index.php');
            return;
        }

        // Call Stored Procedure
        if ($this->userModel->updatePasswordSP($new_password)) {
            setFlashMessage('success', 'Password successfully changed!');
        } else {
            setFlashMessage('danger', 'Failed to change password.');
        }

        redirect('member/pages/profile/index.php');
    }
}
?>
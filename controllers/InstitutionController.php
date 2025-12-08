<?php

/**
 * FILE: controllers/InstitutionController.php
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Institution.php'; 
require_once __DIR__ . '/../helpers/functions.php';

class InstitutionController
{
    private $db;
    private $institution; 
    
    // Konstanta Batasan Ukuran File: 500 KB (512 * 1024 bytes)
    const MAX_FILE_SIZE_BYTES = 512000; 

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            setFlashMessage('danger', 'Anda tidak memiliki akses ke halaman Admin.');
            header('Location: ' . BASE_URL . 'index.php');
            exit;
        }

        $database = new Database();
        $this->db = $database->getConnection();
        $this->institution = new Institution($this->db); 
    }

    // Handle Update
    public function update($id_profile) 
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->institution->id_profile = $id_profile; 
            
            if (!isset($_SESSION['id'])) {
                header("Location: " . ADMIN_URL . "pages/auth/login.php");
                return;
            }

            if (!$this->institution->readOne()) {
                setFlashMessage('danger', 'Data Profile Institusi tidak ditemukan!');
                header("Location: " . ADMIN_URL . "pages/institution/index.php");
                return;
            }

            $old_logo = $this->institution->logo_image_path;

            $this->institution->lab_name = sanitize($_POST['lab_name']);
            $this->institution->address_city = sanitize($_POST['address_city']);
            $this->institution->address_postal_code = sanitize($_POST['address_postal_code']);
            $this->institution->phone_number = sanitize($_POST['phone_number']);
            $this->institution->email_contact = sanitize($_POST['email_contact']);
            $this->institution->operating_hours = sanitize($_POST['operating_hours']);
            $this->institution->fk_head_of_lab_id = sanitize($_POST['fk_head_of_lab_id']);
            $this->institution->address_street = $_POST['address_street']; 

            // Handle file upload
            if (isset($_FILES['logo_image_path']) && $_FILES['logo_image_path']['error'] === 0) {
                // Memanggil uploadFile dengan batas 500 KB
                $upload = uploadFile($_FILES['logo_image_path'], 'institution', ['jpg', 'jpeg', 'png'], self::MAX_FILE_SIZE_BYTES);
                
                if ($upload['success']) {
                    if ($old_logo) deleteFile($old_logo, 'institution'); 
                    $this->institution->logo_image_path = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    header("Location: " . ADMIN_URL . "pages/institution/edit.php?id_profile=" . $id_profile);
                    return;
                }
            } else {
                $this->institution->logo_image_path = $old_logo;
            }

            if ($this->institution->update()) {
                setFlashMessage('success', 'Profile Institusi berhasil diupdate!');
            } else {
                setFlashMessage('danger', 'Gagal mengupdate Profile Institusi!');
            }

            header("Location: " . ADMIN_URL . "pages/institution/index.php");
            exit;
        }
    }

    // ... (Metode delete, getPaginated, getById, dan getAll tidak diubah) ...
    public function delete($id_profile)
    {
        $this->institution->id_profile = $id_profile;
        if ($this->institution->readOne()) {
            $logo = $this->institution->logo_image_path;
            if ($this->institution->delete()) {
                if ($logo) deleteFile($logo, 'institution');
                setFlashMessage('success', 'Profile Institusi berhasil dihapus!');
            } else {
                setFlashMessage('danger', 'Gagal menghapus Profile Institusi!');
            }
        } else {
            setFlashMessage('danger', 'Profile Institusi tidak ditemukan!');
        }
        header("Location: " . ADMIN_URL . "pages/institution/index.php");
        exit;
    }

    public function getById($id_profile)
    {
        $this->institution->id_profile = $id_profile;
        if ($this->institution->readOne()) {
            return $this->institution;
        }
        return null;
    }

    public function getAll()
    {
        return $this->institution->readAll();
    }
}
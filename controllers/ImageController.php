<?php

/**
 * FILE: controllers/ImageController.php
 * FUNGSI: Controller untuk menangani operasi CRUD Gallery (Foto)
 * NOTE: Menggunakan pola uploadFile dan deleteFile helper
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Gallery.php';
require_once __DIR__ . '/../helpers/functions.php';

class ImageController
{
    private $db;
    private $gallery;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->gallery = new Gallery($this->db);
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->gallery->title       = sanitize($_POST['title']);
            $this->gallery->description = sanitize($_POST['description']);
            $this->gallery->media_type  = 'photo';
            $this->gallery->video_url   = null;
            $this->gallery->upload_date = date('Y-m-d H:i:s');

            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $upload = uploadFile($_FILES['image'], 'gallery/image', ['jpg', 'jpeg', 'png', 'webp']);

                if ($upload['success']) {
                    $this->gallery->image_name = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    header("Location: " . ADMIN_URL . "pages/image/create.php");
                    return;
                }
            } else {
                setFlashMessage('danger', 'File gambar wajib diupload!');
                header("Location: " . ADMIN_URL . "pages/image/create.php");
                return;
            }

            if ($this->gallery->createPhoto()) {
                setFlashMessage('success', 'Foto berhasil ditambahkan!');
                header("Location: " . ADMIN_URL . "pages/image/index.php");
            } else {
                deleteFile($this->gallery->image_name, 'gallery');
                setFlashMessage('danger', 'Gagal menyimpan data ke database!');
                header("Location: " . ADMIN_URL . "pages/image/create.php");
            }
            exit;
        }
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->gallery->id = $id;
            if (!$this->gallery->readOne()) {
                setFlashMessage('danger', 'Data tidak ditemukan!');
                header("Location: " . ADMIN_URL . "pages/image/index.php");
                return;
            }

            $oldImage = $this->gallery->image_name;

            $this->gallery->title       = sanitize($_POST['title']);
            $this->gallery->description = sanitize($_POST['description']);
            $this->gallery->media_type  = 'photo';
            $this->gallery->video_url   = null;
            $this->gallery->upload_date = date('Y-m-d H:i:s');

            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $upload = uploadFile($_FILES['image'], 'gallery/image', ['jpg', 'jpeg', 'png', 'webp']);

                if ($upload['success']) {
                    $this->gallery->image_name = $upload['filename'];
                    deleteFile($oldImage, 'gallery/image');
                } else {
                    setFlashMessage('danger', $upload['message']);
                    header("Location: " . ADMIN_URL . "pages/image/edit.php?id=" . $id);
                    return;
                }
            } else {
                $this->gallery->image_name = $oldImage;
            }

            if ($this->gallery->updatePhoto()) {
                setFlashMessage('success', 'Data foto berhasil diupdate!');
                header("Location: " . ADMIN_URL . "pages/image/index.php");
            } else {
                setFlashMessage('danger', 'Gagal mengupdate data database!');
                header("Location: " . ADMIN_URL . "pages/image/edit.php?id=" . $id);
            }
            exit;
        }
    }

    public function delete($id)
    {
        $this->gallery->id = $id;
        if ($this->gallery->readOne()) {
            $foto = $this->gallery->image_name;

            if ($this->gallery->delete()) {
                if ($foto) {
                    deleteFile($foto, 'gallery'); 
                }
                setFlashMessage('success', 'Data gallery berhasil dihapus!');
            } else {
                setFlashMessage('danger', 'Gagal menghapus data database!');
            }
        } else {
            setFlashMessage('danger', 'Data tidak ditemukan!');
        }

        header("Location: " . ADMIN_URL . "pages/image/index.php");
        exit;
    }

    public function getAll()
    {
        return $this->gallery->readAllPhoto();
    }

    public function getById($id)
    {
        $this->gallery->id = $id;
        if ($this->gallery->readOne()) {
            return [
                'id'          => $this->gallery->id,
                'title'       => $this->gallery->title,
                'description' => $this->gallery->description,
                'media_type'  => $this->gallery->media_type,
                'image_name'  => $this->gallery->image_name,
                'video_url'   => $this->gallery->video_url,
                'upload_date' => $this->gallery->upload_date
            ];
        }
        return null;
    }
}

<?php

/**
 * FILE: controllers/VideoController.php
 * FUNGSI: Controller untuk menangani operasi CRUD Gallery (Video & Foto)
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Gallery.php';
require_once __DIR__ . '/../helpers/functions.php';

class VideoController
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
            $this->gallery->video_url   = sanitize($_POST['video_url']);

            $this->gallery->media_type  = sanitize($_POST['media_type']);
            $this->gallery->upload_date = date('Y-m-d H:i:s');


            if ($this->gallery->createVideo()) {
                setFlashMessage('success', 'Video berhasil ditambahkan!');
                redirect('admin/pages/video/index.php');
            } else {
                if (!empty($this->gallery->image_name)) {
                    $path = __DIR__ . '/../../uploads/gallery/' . $this->gallery->image_name;
                    if (file_exists($path)) unlink($path);
                }

                setFlashMessage('danger', 'Gagal menyimpan data video ke database!');
                redirect('admin/pages/video/create.php');
            }
        }
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->gallery->id = $id;

            if (!$this->gallery->readOne()) {
                setFlashMessage('danger', 'Data video tidak ditemukan!');
                redirect('admin/pages/video/index.php');
                return;
            }

            $this->gallery->title       = sanitize($_POST['title']);
            $this->gallery->description = sanitize($_POST['description']);
            $this->gallery->video_url   = sanitize($_POST['video_url']);
            $this->gallery->media_type  = sanitize($_POST['media_type']);
            $this->gallery->upload_date = date('Y-m-d H:i:s');

            if ($this->gallery->update()) {
                setFlashMessage('success', 'Data video berhasil diupdate!');
                redirect('admin/pages/video/index.php');
            } else {
                setFlashMessage('danger', 'Gagal mengupdate data video!');
                redirect('admin/pages/video/edit.php?id=' . $id);
            }
        }
    }

    public function delete($id)
    {
        $this->gallery->id = $id;

        if ($this->gallery->readOne()) {
            if ($this->gallery->delete()) {
                setFlashMessage('success', 'Data gallery berhasil dihapus!');
            } else {
                setFlashMessage('danger', 'Gagal menghapus data database!');
            }
        } else {
            setFlashMessage('danger', 'Data tidak ditemukan!');
        }

        redirect('admin/pages/video/index.php');
    }

    public function getAll()
    {
        return $this->gallery->readAllVideo();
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

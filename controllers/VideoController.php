<?php

/**
 * FILE: controllers/VideoController.php
 * FUNCTION: Controller for handling Gallery (Video & Photo) CRUD operations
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
                setFlashMessage('success', 'Video added successfully!');
                redirect('admin/pages/video/index.php');
            } else {
                if (!empty($this->gallery->image_name)) {
                    $path = __DIR__ . '/../../uploads/gallery/' . $this->gallery->image_name;
                    if (file_exists($path)) unlink($path);
                }

                setFlashMessage('danger', 'Failed to save video data to the database!');
                redirect('admin/pages/video/create.php');
            }
        }
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->gallery->id = $id;

            if (!$this->gallery->readOne()) {
                setFlashMessage('danger', 'Video data not found!');
                redirect('admin/pages/video/index.php');
                return;
            }

            $this->gallery->title       = sanitize($_POST['title']);
            $this->gallery->description = sanitize($_POST['description']);
            $this->gallery->video_url   = sanitize($_POST['video_url']);
            $this->gallery->media_type  = sanitize($_POST['media_type']);
            $this->gallery->upload_date = date('Y-m-d H:i:s');

            if ($this->gallery->update()) {
                setFlashMessage('success', 'Video data updated successfully!');
                redirect('admin/pages/video/index.php');
            } else {
                setFlashMessage('danger', 'Failed to update video data!');
                redirect('admin/pages/video/edit.php?id=' . $id);
            }
        }
    }

    public function delete($id)
    {
        $this->gallery->id = $id;

        if ($this->gallery->readOne()) {
            if ($this->gallery->delete()) {
                setFlashMessage('success', 'Gallery data deleted successfully!');
            } else {
                setFlashMessage('danger', 'Failed to delete database data!');
            }
        } else {
            setFlashMessage('danger', 'Data not found!');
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

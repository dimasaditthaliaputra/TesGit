<?php

/**
 * FILE: models/Institution.php
 */

class Institution
{
    private $conn;
    // 1. Ganti nama tabel menjadi 'institution_profile'
    private $table = 'institution_profile'; 

    // 2. Properti Disesuaikan dengan Kolom Institution_profile
    public $id_profile; // Primary Key
    public $lab_name;
    public $address_street;
    public $address_city;
    public $address_postal_code;
    public $phone_number;
    public $email_contact;
    public $operating_hours;
    public $logo_image_path;
    public $fk_head_of_lab_id; // Foreign Key ke staff.id
    
    // Properti tambahan untuk hasil JOIN dari fn_get_institution_details()
    public $head_of_lab_name; 

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // --- 3. CREATE ---
    public function create()
    {
        // Query disesuaikan dengan semua kolom Institution_profile (menghilangkan publish_date, created_by, is_publish)
        $query = "INSERT INTO " . $this->table . " 
                  (lab_name, address_street, address_city, address_postal_code, phone_number, email_contact, operating_hours, logo_image_path, fk_head_of_lab_id) 
                  VALUES (:lab_name, :address_street, :address_city, :address_postal_code, :phone_number, :email_contact, :operating_hours, :logo_image_path, :fk_head_of_lab_id)";

        $stmt = $this->conn->prepare($query);

        // Sanitize field (kecuali address_street)
        $this->lab_name = htmlspecialchars(strip_tags($this->lab_name));
        $this->address_city = htmlspecialchars(strip_tags($this->address_city));
        $this->address_postal_code = htmlspecialchars(strip_tags($this->address_postal_code));
        $this->phone_number = htmlspecialchars(strip_tags($this->phone_number));
        $this->email_contact = htmlspecialchars(strip_tags($this->email_contact));
        $this->operating_hours = htmlspecialchars(strip_tags($this->operating_hours));
        $this->logo_image_path = htmlspecialchars(strip_tags($this->logo_image_path));
        $this->fk_head_of_lab_id = htmlspecialchars(strip_tags($this->fk_head_of_lab_id));
        // address_street dibiarkan raw

        // Bind values
        $stmt->bindParam(':lab_name', $this->lab_name);
        $stmt->bindParam(':address_street', $this->address_street); 
        $stmt->bindParam(':address_city', $this->address_city);
        $stmt->bindParam(':address_postal_code', $this->address_postal_code);
        $stmt->bindParam(':phone_number', $this->phone_number);
        $stmt->bindParam(':email_contact', $this->email_contact);
        $stmt->bindParam(':operating_hours', $this->operating_hours);
        $stmt->bindParam(':logo_image_path', $this->logo_image_path);
        $stmt->bindParam(':fk_head_of_lab_id', $this->fk_head_of_lab_id);

        if ($stmt->execute()) {
            // Setelah insert, ambil ID yang baru dibuat (jika perlu)
            // PostgreSQL memerlukan query terpisah untuk ini jika id_profile adalah serial
            return true;
        }
        return false;
    }

    // --- 4. UPDATE ---
    public function update()
    {
        // Query disesuaikan dengan semua kolom Institution_profile
        $query = "UPDATE " . $this->table . " 
                  SET lab_name = :lab_name,
                      address_street = :address_street,
                      address_city = :address_city,
                      address_postal_code = :address_postal_code,
                      phone_number = :phone_number,
                      email_contact = :email_contact,
                      operating_hours = :operating_hours,
                      logo_image_path = :logo_image_path,
                      fk_head_of_lab_id = :fk_head_of_lab_id
                  WHERE id_profile = :id_profile"; 

        $stmt = $this->conn->prepare($query);

        // Sanitize field (kecuali address_street)
        $this->lab_name = htmlspecialchars(strip_tags($this->lab_name));
        $this->address_city = htmlspecialchars(strip_tags($this->address_city));
        $this->address_postal_code = htmlspecialchars(strip_tags($this->address_postal_code));
        $this->phone_number = htmlspecialchars(strip_tags($this->phone_number));
        $this->email_contact = htmlspecialchars(strip_tags($this->email_contact));
        $this->operating_hours = htmlspecialchars(strip_tags($this->operating_hours));
        $this->logo_image_path = htmlspecialchars(strip_tags($this->logo_image_path));
        $this->fk_head_of_lab_id = htmlspecialchars(strip_tags($this->fk_head_of_lab_id));
        $this->id_profile = htmlspecialchars(strip_tags($this->id_profile)); 

        // Bind values
        $stmt->bindParam(':lab_name', $this->lab_name);
        $stmt->bindParam(':address_street', $this->address_street); 
        $stmt->bindParam(':address_city', $this->address_city);
        $stmt->bindParam(':address_postal_code', $this->address_postal_code);
        $stmt->bindParam(':phone_number', $this->phone_number);
        $stmt->bindParam(':email_contact', $this->email_contact);
        $stmt->bindParam(':operating_hours', $this->operating_hours);
        $stmt->bindParam(':logo_image_path', $this->logo_image_path);
        $stmt->bindParam(':fk_head_of_lab_id', $this->fk_head_of_lab_id);
        $stmt->bindParam(':id_profile', $this->id_profile);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // --- 5. Read One (Menggunakan fn_get_institution_details dan filter) ---
    public function readOne()
    {
        // Panggil function dan tambahkan klausa WHERE untuk memfilter satu record
        $query = "SELECT * FROM fn_get_institution_details() WHERE id_profile = :id_profile LIMIT 1"; 

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_profile', $this->id_profile); // Bind ID
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC); // Pastikan fetch menggunakan FETCH_ASSOC

        if ($row) {
            // Mapping ulang semua properti
            $this->lab_name = $row['lab_name'];
            $this->address_street = $row['address_street'];
            $this->address_city = $row['address_city'];
            $this->address_postal_code = $row['address_postal_code'];
            $this->phone_number = $row['phone_number'];
            $this->email_contact = $row['email_contact'];
            $this->operating_hours = $row['operating_hours'];
            $this->logo_image_path = $row['logo_image_path'];
            $this->fk_head_of_lab_id = $row['fk_head_of_lab_id'];
            $this->head_of_lab_name = $row['head_of_lab_name']; // Dari hasil JOIN function
            return true;
        }
        return false;
    }

    // --- 6. Count all (Tidak menggunakan function, hitung langsung) ---
    public function countAll()
    {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }

    // --- 7. Delete ---
    public function delete()
    {
        $query = "DELETE FROM " . $this->table . " WHERE id_profile = :id_profile";
        $stmt = $this->conn->prepare($query);
        $this->id_profile = htmlspecialchars(strip_tags($this->id_profile));
        $stmt->bindParam(':id_profile', $this->id_profile);
        if ($stmt->execute()) return true;
        return false;
    }

    // --- 8. Read All (Menggunakan fn_get_institution_details) ---
    public function readAll()
    {
        // Memanggil function PostgreSQL
        $query = "SELECT * FROM fn_get_institution_details()";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
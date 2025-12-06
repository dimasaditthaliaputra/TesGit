<?php

class Staff
{
    private $conn;
    private $table = 'staff';

    public $id;
    public $name;
    public $position;
    public $email;
    public $profile_image;
    public $bio;
    public $nip;
    public $nidn;


    public function __construct($db)
    {
        $this->conn = $db;
    }

    // CREATE
    public function create(
        $pilars_jsonb,
        $socials_jsonb,
        $certs_jsonb,
        $edus_jsonb,
        $courses_jsonb,
        $pubs_jsonb
    ) {
        $query = "SELECT insert_full_staff(
                    :p_name, :p_position, :p_email, :p_profile_image, :p_bio, :p_nip, :p_nidn,
                    :p_pilars, :p_socials, :p_certs, :p_edus, :p_courses, :p_pubs
                  ) AS new_staff_id";

        $stmt = $this->conn->prepare($query);

        // Sanitize data dasar (asumsi sanitasi dilakukan di controller, 
        // tapi kita sanitize lagi untuk keamanan)
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->position = htmlspecialchars(strip_tags($this->position));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->profile_image = htmlspecialchars(strip_tags($this->profile_image));
        $this->bio = htmlspecialchars(strip_tags($this->bio));
        $this->nip = htmlspecialchars(strip_tags($this->nip));
        $this->nidn = htmlspecialchars(strip_tags($this->nidn));

        // Bind data dasar
        $stmt->bindParam(':p_name', $this->name);
        $stmt->bindParam(':p_position', $this->position);
        $stmt->bindParam(':p_email', $this->email);
        $stmt->bindParam(':p_profile_image', $this->profile_image);
        $stmt->bindParam(':p_bio', $this->bio);
        $stmt->bindParam(':p_nip', $this->nip);
        $stmt->bindParam(':p_nidn', $this->nidn);

        // Bind data JSONB
        $stmt->bindParam(':p_pilars', $pilars_jsonb);
        $stmt->bindParam(':p_socials', $socials_jsonb);
        $stmt->bindParam(':p_certs', $certs_jsonb);
        $stmt->bindParam(':p_edus', $edus_jsonb);
        $stmt->bindParam(':p_courses', $courses_jsonb);
        $stmt->bindParam(':p_pubs', $pubs_jsonb);

        if ($stmt->execute()) {
            $row = $stmt->fetch();
            $this->id = $row['new_staff_id']; // Ambil ID dari hasil stored procedure
            return true;
        }

        return false;
    }

    // READ ALL
    public function readAll()
    {
        $query = "SELECT * FROM fn_get_all_staff()";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // PAGINATED
    public function readPaginated($limit, $offset)
    {
        $query = "SELECT * FROM {$this->table}
                  ORDER BY id DESC
                  LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    public function countAll()
    {
        $query = "SELECT COUNT(*) AS total FROM {$this->table}";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }

     public function getDataId()
    {
        // Pastikan properti ID sudah diset sebelum memanggil
        if (empty($this->id)) {
            return false;
        }

        $query = "SELECT * FROM get_staff_details_by_id(:id)";
        $stmt = $this->conn->prepare($query);
        $staff_id = htmlspecialchars(strip_tags($this->id)); // '0' tidak perlu karena sudah dicek
        $stmt->bindParam(':id', $staff_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            // Ambil satu baris data
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            // Cek apakah data ditemukan
            if ($row) {
                // Isi properti objek dengan data yang diambil dari DB
                $this->name = $row['name'];
                $this->position = $row['position'];
                $this->email = $row['email'];
                $this->profile_image = $row['profile_image']; // <-- Sekarang profile_image akan terisi
                $this->bio = $row['bio'];
                $this->nip = $row['nip'];
                $this->nidn = $row['nidn'];
                // Asumsi stored procedure get_staff_details_by_id mengembalikan kolom-kolom ini.
                // Kolom detail JSONB tidak perlu diinisialisasi di sini jika hanya profile_image yang dibutuhkan
                // untuk logika file upload/delete.

                return true; // Berhasil mengambil dan mengisi data
            }
        }
        return false; // Gagal eksekusi atau data tidak ditemukan
    }

    // READ ONE
    public function readOne()
    {
        $query = "SELECT * FROM get_staff_details_by_id(:id)";
        $stmt = $this->conn->prepare($query);
        $staff_id = htmlspecialchars(strip_tags($this->id ?? '0'));
        $stmt->bindParam(':id', $staff_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return $stmt;
        }
        return false;
    }

    public function rowCount()
    {
        $query = "SELECT COUNT(*) as total FROM {$this->table}";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }

    // UPDATE
    public function update(
        $pilars_jsonb, // BARU
        $socials_jsonb, // BARU
        $certs_jsonb, // BARU
        $edus_jsonb, // BARU
        $courses_jsonb, // BARU
        $pubs_jsonb // BARU
    ) {
        // Ganti query UPDATE dasar dengan panggilan ke fungsi Stored Procedure
        $query = "SELECT update_full_staff(
                    :p_staff_id,
                    :p_name, :p_position, :p_email, :p_profile_image, :p_bio, :p_nip, :p_nidn,
                    :p_pilars, :p_socials, :p_certs, :p_edus, :p_courses, :p_pubs
                  ) AS updated_staff_id"; // Mengembalikan ID staff yang diupdate

        $stmt = $this->conn->prepare($query);

        // Sanitize data dasar (pastikan semua disanitasi)
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->position = htmlspecialchars(strip_tags($this->position));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->profile_image = htmlspecialchars(strip_tags($this->profile_image));
        $this->bio = htmlspecialchars(strip_tags($this->bio));
        $this->nip = htmlspecialchars(strip_tags($this->nip));
        $this->nidn = htmlspecialchars(strip_tags($this->nidn));

        // Bind data dasar
        $stmt->bindParam(':p_staff_id', $this->id, PDO::PARAM_INT); // Bind ID
        $stmt->bindParam(':p_name', $this->name);
        $stmt->bindParam(':p_position', $this->position);
        $stmt->bindParam(':p_email', $this->email);
        $stmt->bindParam(':p_profile_image', $this->profile_image);
        $stmt->bindParam(':p_bio', $this->bio);
        $stmt->bindParam(':p_nip', $this->nip);
        $stmt->bindParam(':p_nidn', $this->nidn);

        // Bind data JSONB BARU
        $stmt->bindParam(':p_pilars', $pilars_jsonb);
        $stmt->bindParam(':p_socials', $socials_jsonb);
        $stmt->bindParam(':p_certs', $certs_jsonb);
        $stmt->bindParam(':p_edus', $edus_jsonb);
        $stmt->bindParam(':p_courses', $courses_jsonb);
        $stmt->bindParam(':p_pubs', $pubs_jsonb);

        // Eksekusi
        if ($stmt->execute()) {
            // Ambil ID yang dikembalikan (opsional, tapi baik untuk konfirmasi)
            $row = $stmt->fetch();
            return $row['updated_staff_id'] == $this->id; // Cek apakah ID berhasil diupdate
        }

        return false;
    }

    // DELETE
    public function delete()
    {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(':id', $this->id);

        return $stmt->execute();
    }

    // SEARCH
    public function search($keyword)
    {
        $query = "SELECT * FROM {$this->table}
                  WHERE name ILIKE :keyword
                  OR position ILIKE :keyword
                  OR email ILIKE :keyword
                  OR nip ILIKE :keyword
                  ORDER BY id DESC";

        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(":keyword", $keyword);
        $stmt->execute();
        return $stmt;
    }
}

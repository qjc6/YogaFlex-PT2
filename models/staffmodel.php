
<?php

class StaffModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    // Read all staff
    public function readAll()
    {
        $sql = "SELECT * FROM tbl_staffs_a215506
                ORDER BY fld_staff_num ASC";

        $stmt = $this->db->connect()->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Read one staff
    public function readById($id)
    {
        $sql = "SELECT * FROM tbl_staffs_a215506
                WHERE fld_staff_num = :id";

        $stmt = $this->db->connect()->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create staff
    public function create($data)
    {
        $sql = "INSERT INTO tbl_staffs_a215506
                (fld_staff_num, fld_staff_name,
                 fld_staff_phone, fld_staff_email)
                VALUES
                (:staff_num, :staff_name,
                 :staff_phone, :staff_email)";

        $stmt = $this->db->connect()->prepare($sql);

        return $stmt->execute([
            ':staff_num' => $data['staff_num'],
            ':staff_name' => $data['staff_name'],
            ':staff_phone' => $data['staff_phone'],
            ':staff_email' => $data['staff_email']
        ]);
    }

    // Update staff
    public function update($data)
    {
        $sql = "UPDATE tbl_staffs_a215506
                SET fld_staff_num = :staff_num,
                    fld_staff_name = :staff_name,
                    fld_staff_phone = :staff_phone,
                    fld_staff_email = :staff_email
                WHERE fld_staff_num = :original_staff_num";

        $stmt = $this->db->connect()->prepare($sql);

        return $stmt->execute([
            ':staff_num' => $data['staff_num'],
            ':staff_name' => $data['staff_name'],
            ':staff_phone' => $data['staff_phone'],
            ':staff_email' => $data['staff_email'],
            ':original_staff_num' => $data['original_staff_num']
        ]);
    }

    // Delete staff
    public function delete($id)
    {
        $sql = "DELETE FROM tbl_staffs_a215506
                WHERE fld_staff_num = :id";

        $stmt = $this->db->connect()->prepare($sql);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }
}

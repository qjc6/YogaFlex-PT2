<?php
declare(strict_types=1);
class OrderModel {
    private PDO $db;
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    public function readAll(): array {
        $sql = "SELECT o.*,c.fld_customer_name,s.fld_staff_name
        FROM tbl_orders_a215506 o
        LEFT JOIN tbl_customers_a215506 c ON c.fld_customer_num=o.fld_customer_num
        LEFT JOIN tbl_staffs_a215506 s ON s.fld_staff_num=o.fld_staff_num
        ORDER BY o.fld_order_num DESC";
        $s=$this->db->prepare($sql); $s->execute(); return $s->fetchAll(PDO::FETCH_ASSOC);
    }
    public function readById(int|string $id): array|false {
        $sql = "SELECT o.*,c.fld_customer_name,c.fld_customer_phone,s.fld_staff_name,s.fld_staff_email
        FROM tbl_orders_a215506 o
        LEFT JOIN tbl_customers_a215506 c ON c.fld_customer_num=o.fld_customer_num
        LEFT JOIN tbl_staffs_a215506 s ON s.fld_staff_num=o.fld_staff_num
        WHERE o.fld_order_num=:id";
        $s=$this->db->prepare($sql); $s->bindValue(':id',(int)$id,PDO::PARAM_INT);
        $s->execute(); return $s->fetch(PDO::FETCH_ASSOC);
    }
    public function create(array $data): string {
        $s=$this->db->prepare("INSERT INTO tbl_orders_a215506 (fld_order_date,fld_staff_num,fld_customer_num) VALUES (:date,:staff,:customer)");
        $s->bindValue(':date',$data['order_date']);
        $s->bindValue(':staff',$data['staff_num']);
        $s->bindValue(':customer',$data['customer_num']);
        $s->execute(); return $this->db->lastInsertId();
    }
    public function update(array $data): bool {
        $s=$this->db->prepare("UPDATE tbl_orders_a215506 SET fld_order_date=:date,fld_staff_num=:staff,fld_customer_num=:customer WHERE fld_order_num=:id");
        $s->bindValue(':id',(int)$data['order_num'],PDO::PARAM_INT);
        $s->bindValue(':date',$data['order_date']);
        $s->bindValue(':staff',$data['staff_num']);
        $s->bindValue(':customer',$data['customer_num']);
        return $s->execute();
    }
    public function delete(int|string $id): bool {
        $this->db->beginTransaction();
        try {
            $d=$this->db->prepare("DELETE FROM tbl_orders_details_a215506 WHERE fld_order_num=:id");
            $d->bindValue(':id',(int)$id,PDO::PARAM_INT); $d->execute();
            $o=$this->db->prepare("DELETE FROM tbl_orders_a215506 WHERE fld_order_num=:id");
            $o->bindValue(':id',(int)$id,PDO::PARAM_INT); $ok=$o->execute();
            $this->db->commit(); return $ok;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }
}

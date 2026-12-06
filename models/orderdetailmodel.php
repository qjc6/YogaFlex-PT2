<?php
declare(strict_types=1);
class OrderDetailModel {
    private PDO $db;
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    public function readByOrder(int|string $orderNum): array {
        $sql = "SELECT d.*,p.fld_product_name,p.fld_product_price,p.fld_product_size,p.fld_product_color,p.fld_product_image
        FROM tbl_orders_details_a215506 d
        LEFT JOIN tbl_products_a215506 p ON p.fld_product_num=d.fld_product_num
        WHERE d.fld_order_num=:order_num ORDER BY d.fld_order_detail_num ASC";
        $s=$this->db->prepare($sql); $s->bindValue(':order_num',(int)$orderNum,PDO::PARAM_INT);
        $s->execute(); return $s->fetchAll(PDO::FETCH_ASSOC);
    }
    public function readById(int|string $id): array|false {
        $s=$this->db->prepare("SELECT * FROM tbl_orders_details_a215506 WHERE fld_order_detail_num=:id");
        $s->bindValue(':id',(int)$id,PDO::PARAM_INT); $s->execute();
        return $s->fetch(PDO::FETCH_ASSOC);
    }
    public function create(array $data): bool {
        $s=$this->db->prepare("INSERT INTO tbl_orders_details_a215506 (fld_order_num,fld_product_num,fld_order_detail_quantity) VALUES (:order_num,:product_num,:qty)");
        $s->bindValue(':order_num',(int)$data['order_num'],PDO::PARAM_INT);
        $s->bindValue(':product_num',(string)$data['product_num']);
        $s->bindValue(':qty',(int)$data['quantity'],PDO::PARAM_INT);
        return $s->execute();
    }
    public function update(array $data): bool {
        $s=$this->db->prepare("UPDATE tbl_orders_details_a215506 SET fld_product_num=:product_num,fld_order_detail_quantity=:qty WHERE fld_order_detail_num=:id");
        $s->bindValue(':id',(int)$data['detail_num'],PDO::PARAM_INT);
        $s->bindValue(':product_num',(string)$data['product_num']);
        $s->bindValue(':qty',(int)$data['quantity'],PDO::PARAM_INT);
        return $s->execute();
    }
    public function delete(int|string $id): bool {
        $s=$this->db->prepare("DELETE FROM tbl_orders_details_a215506 WHERE fld_order_detail_num=:id");
        $s->bindValue(':id',(int)$id,PDO::PARAM_INT); return $s->execute();
    }
}

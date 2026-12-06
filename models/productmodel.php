<?php
declare(strict_types=1);
class ProductModel {
    private PDO $db;
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    public function readAll(): array {
        $stmt = $this->db->prepare("SELECT * FROM tbl_products_a215506 ORDER BY fld_product_num ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function readById(string $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM tbl_products_a215506 WHERE fld_product_num = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function create(array $data): bool {
        $sql = "INSERT INTO tbl_products_a215506
        (fld_product_num,fld_product_name,fld_product_price,fld_product_brand,fld_product_size,fld_product_color,fld_product_quantity,fld_product_image)
        VALUES (:num,:name,:price,:brand,:size,:color,:qty,:image)";
        $s = $this->db->prepare($sql);
        $s->bindValue(':num', trim((string)$data['product_num']));
        $s->bindValue(':name', trim((string)$data['product_name']));
        $s->bindValue(':price', (string)$data['product_price']);
        $s->bindValue(':brand', trim((string)$data['product_brand']));
        $s->bindValue(':size', trim((string)$data['product_size']));
        $s->bindValue(':color', trim((string)$data['product_color']));
        $s->bindValue(':qty', (int)$data['product_quantity'], PDO::PARAM_INT);
        $s->bindValue(':image', trim((string)($data['product_image'] ?? '')));
        return $s->execute();
    }
    public function update(array $data): bool {
        $sql = "UPDATE tbl_products_a215506 SET fld_product_num=:new_num,fld_product_name=:name,
        fld_product_price=:price,fld_product_brand=:brand,fld_product_size=:size,fld_product_color=:color,
        fld_product_quantity=:qty,fld_product_image=:image WHERE fld_product_num=:old_num";
        $s = $this->db->prepare($sql);
        $s->bindValue(':old_num', (string)$data['original_product_num']);
        $s->bindValue(':new_num', trim((string)$data['product_num']));
        $s->bindValue(':name', trim((string)$data['product_name']));
        $s->bindValue(':price', (string)$data['product_price']);
        $s->bindValue(':brand', trim((string)$data['product_brand']));
        $s->bindValue(':size', trim((string)$data['product_size']));
        $s->bindValue(':color', trim((string)$data['product_color']));
        $s->bindValue(':qty', (int)$data['product_quantity'], PDO::PARAM_INT);
        $s->bindValue(':image', trim((string)($data['product_image'] ?? '')));
        return $s->execute();
    }
    public function delete(string $id): bool {
        $s = $this->db->prepare("DELETE FROM tbl_products_a215506 WHERE fld_product_num=:id");
        $s->bindValue(':id', $id, PDO::PARAM_STR);
        return $s->execute();
    }
}

<?php
declare(strict_types=1);
require_once __DIR__ . '/../core/controller.php';

class ProductController extends Controller
{
    private $productModel;

    public function __construct()
    {
        $this->productModel = $this->model('productmodel');
    }

    public function index(): void
    {
        $this->view('products', [
            'products' => $this->productModel->readAll(),
            'aproduct' => null
        ]);
    }

    public function save(): void
    {
        $this->requirePost();
        $this->validateProduct($_POST);
        try {
            $this->productModel->create($_POST);
        } catch (PDOException $e) {
            http_response_code(400);
            exit('Unable to create product. Check that the Product ID is unique and the data is valid.');
        }
        $this->redirect('productcontroller/index');
    }

    public function edit(string $id): void
    {
        $product = $this->productModel->readById($id);
        if (!$product) {
            http_response_code(404);
            exit('Product not found.');
        }
        $this->view('products', [
            'aproduct' => $product,
            'products' => $this->productModel->readAll()
        ]);
    }

    public function update(): void
    {
        $this->requirePost();
        if (empty($_POST['original_product_num'])) {
            http_response_code(400);
            exit('Original Product ID is missing.');
        }
        $this->validateProduct($_POST);
        try {
            $this->productModel->update($_POST);
        } catch (PDOException $e) {
            http_response_code(400);
            exit('Unable to update product. Check the submitted information.');
        }
        $this->redirect('productcontroller/index');
    }

    public function delete(string $id): void
    {
        $this->requirePost();
        $this->productModel->delete($id);
        $this->redirect('productcontroller/index');
    }

    private function validateProduct(array $data): void
    {
        $required = ['product_num','product_name','product_price','product_brand',
            'product_size','product_color','product_quantity'];
        foreach ($required as $field) {
            if (!isset($data[$field]) || trim((string)$data[$field]) === '') {
                http_response_code(400);
                exit('Please complete all required product fields.');
            }
        }
        if (!is_numeric($data['product_price']) || (float)$data['product_price'] < 0 ||
            filter_var($data['product_quantity'], FILTER_VALIDATE_INT) === false ||
            (int)$data['product_quantity'] < 0) {
            http_response_code(400);
            exit('Invalid product price or quantity.');
        }
    }

    private function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed.');
        }
    }

    private function redirect(string $route): void
    {
        header('Location: ' . BASE_URL . $route);
        exit;
    }
}

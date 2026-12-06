<?php
require_once __DIR__ . '/../core/controller.php';

class OrderDetailController extends Controller
{
    private $detailModel;
    private $orderModel;
    private $productModel;

    public function __construct()
    {
        $this->detailModel = $this->model('orderdetailmodel');
        $this->orderModel = $this->model('ordermodel');
        $this->productModel = $this->model('productmodel');
    }

    public function index(string $orderNum = ''): void
    {
        if ($orderNum === '' || !ctype_digit((string)$orderNum)) {
            http_response_code(400);
            exit('A valid order number is required.');
        }
        $order = $this->orderModel->readById($orderNum);
        if (!$order) {
            http_response_code(404);
            exit('Order not found.');
        }
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['current_order_num'] = (int)$orderNum;
        $this->render($order, null);
    }

    public function save(): void
    {
        $this->requirePost();
        $orderNum = (string)($_POST['order_num'] ?? '');
        if ($orderNum === '' || !ctype_digit($orderNum)) {
            http_response_code(400);
            exit('Order number is missing.');
        }
        $this->detailModel->create($_POST);
        $this->go('orderdetailcontroller/index/' . rawurlencode($orderNum));
    }

    public function edit(string $id): void
    {
        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            http_response_code(404);
            exit('Order detail not found.');
        }
        $order = $this->orderModel->readById((string)$detail['fld_order_num']);
        if (!$order) {
            http_response_code(404);
            exit('Order not found.');
        }
        $this->render($order, $detail);
    }

    public function update(): void
    {
        $this->requirePost();
        $orderNum = (string)($_POST['order_num'] ?? '');
        if ($orderNum === '' || !ctype_digit($orderNum)) {
            http_response_code(400);
            exit('Order number is missing.');
        }
        $this->detailModel->update($_POST);
        $this->go('orderdetailcontroller/index/' . rawurlencode($orderNum));
    }

    public function delete(string $id): void
    {
        $this->requirePost();
        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            http_response_code(404);
            exit('Order detail not found.');
        }
        $orderNum = (string)$detail['fld_order_num'];
        $this->detailModel->delete($id);
        $this->go('orderdetailcontroller/index/' . rawurlencode($orderNum));
    }

    private function render(array $order, ?array $detail): void
    {
        $this->view('orderdetails', [
            'order' => $order,
            'details' => $this->detailModel->readByOrder($order['fld_order_num']),
            'products' => $this->productModel->readAll(),
            'adetail' => $detail
        ]);
    }

    private function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed.');
        }
    }

    private function go(string $route): void
    {
        header('Location: ' . BASE_URL . $route);
        exit;
    }
}

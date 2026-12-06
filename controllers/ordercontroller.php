<?php
require_once __DIR__ . '/../core/controller.php';

class OrderController extends Controller
{
    private $orderModel;
    private $customerModel;
    private $staffModel;
    private $detailModel;

    public function __construct()
    {
        $this->orderModel = $this->model('ordermodel');
        $this->customerModel = $this->model('customermodel');
        $this->staffModel = $this->model('staffmodel');
        $this->detailModel = $this->model('orderdetailmodel');
    }

    public function index(): void
    {
        $this->view('orders', [
            'orders' => $this->orderModel->readAll(),
            'customers' => $this->customerModel->readAll(),
            'staffs' => $this->staffModel->readAll(),
            'aorder' => null
        ]);
    }

    public function save(): void
    {
        $this->requirePost();
        $id = $this->orderModel->create($_POST);
        $this->go('orderdetailcontroller/index/' . rawurlencode((string)$id));
    }

    public function edit(string $id): void
    {
        $order = $this->orderModel->readById($id);
        if (!$order) {
            http_response_code(404);
            exit('Order not found.');
        }
        $this->view('orders', [
            'aorder' => $order,
            'orders' => $this->orderModel->readAll(),
            'customers' => $this->customerModel->readAll(),
            'staffs' => $this->staffModel->readAll()
        ]);
    }

    public function update(): void
    {
        $this->requirePost();
        $this->orderModel->update($_POST);
        $this->go('ordercontroller/index');
    }

    public function delete(string $id): void
    {
        $this->requirePost();
        $this->orderModel->delete($id);
        $this->go('ordercontroller/index');
    }

    public function invoice(string $id): void
    {
        $order = $this->orderModel->readById($id);
        if (!$order) {
            http_response_code(404);
            exit('Order not found.');
        }
        $details = $this->detailModel->readByOrder($id);
        $total = 0.0;
        foreach ($details as $line) {
            $total += (float)$line['fld_product_price'] * (int)$line['fld_order_detail_quantity'];
        }
        $this->view('invoice', [
            'order' => $order,
            'details' => $details,
            'grandTotal' => $total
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

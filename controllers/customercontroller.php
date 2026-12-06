<?php
require_once __DIR__ . '/../core/controller.php';

class CustomerController extends Controller
{
    private $customerModel;

    public function __construct()
    {
        $this->customerModel = $this->model('customermodel');
    }

    public function index(): void
    {
        $this->view('customers', [
            'customers' => $this->customerModel->readAll(),
            'acustomer' => null
        ]);
    }

    public function save(): void
    {
        $this->requirePost();
        $this->customerModel->create($_POST);
        $this->go('customercontroller/index');
    }

    public function edit(string $id): void
    {
        $customer = $this->customerModel->readById($id);
        if (!$customer) {
            http_response_code(404);
            exit('Customer not found.');
        }
        $this->view('customers', [
            'acustomer' => $customer,
            'customers' => $this->customerModel->readAll()
        ]);
    }

    public function update(): void
    {
        $this->requirePost();
        if (empty($_POST['original_customer_num'])) {
            http_response_code(400);
            exit('Original customer ID is missing.');
        }
        $this->customerModel->update($_POST);
        $this->go('customercontroller/index');
    }

    public function delete(string $id): void
    {
        $this->requirePost();
        $this->customerModel->delete($id);
        $this->go('customercontroller/index');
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

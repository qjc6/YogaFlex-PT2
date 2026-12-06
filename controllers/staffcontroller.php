<?php
require_once __DIR__ . '/../core/controller.php';

class StaffController extends Controller
{
    private $staffModel;

    public function __construct()
    {
        $this->staffModel = $this->model('staffmodel');
    }

    public function index(): void
    {
        $this->view('staffs', [
            'staffs' => $this->staffModel->readAll(),
            'astaff' => null
        ]);
    }

    public function save(): void
    {
        $this->requirePost();
        $this->staffModel->create($_POST);
        $this->go('staffcontroller/index');
    }

    public function edit(string $id): void
    {
        $staff = $this->staffModel->readById($id);
        if (!$staff) {
            http_response_code(404);
            exit('Staff not found.');
        }
        $this->view('staffs', [
            'astaff' => $staff,
            'staffs' => $this->staffModel->readAll()
        ]);
    }

    public function update(): void
    {
        $this->requirePost();
        if (empty($_POST['original_staff_num'])) {
            http_response_code(400);
            exit('Original Staff ID is missing.');
        }
        $this->staffModel->update($_POST);
        $this->go('staffcontroller/index');
    }

    public function delete(string $id): void
    {
        $this->requirePost();
        $this->staffModel->delete($id);
        $this->go('staffcontroller/index');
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

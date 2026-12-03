
<?php

class StaffController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->model = $this->model("staffmodel");
    }

    // Display staff list
    public function index()
    {
        $staffs = $this->model->readAll();

        $this->view("staffs", [
            "staffs" => $staffs
        ]);
    }

    // Create staff
    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create($_POST);
        }

        header("Location: " . BASE_URL . "staffcontroller");
        exit;
    }

    // Edit staff
    public function edit($id)
    {
        $staff = $this->model->readById($id);
        $staffs = $this->model->readAll();

        $this->view("staffs", [
            "astaff" => $staff,
            "staffs" => $staffs
        ]);
    }

    // Update staff
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($_POST);
        }

        header("Location: " . BASE_URL . "staffcontroller");
        exit;
    }

    // Delete staff
    public function delete($id)
    {
        $this->model->delete($id);

        header("Location: " . BASE_URL . "staffcontroller");
        exit;
    }
}

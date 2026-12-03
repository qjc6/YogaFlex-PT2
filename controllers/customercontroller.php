<?php

class CustomerController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->model = $this->model("customermodel");
    }

    public function index()
    {
        $records = $this->model->readAll();
        $this->view("customers", ["customers" => $records]);
    }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $this->model->create($_POST);
        $this->index();
    }

    public function edit($id)
    {
        $customer = $this->model->readById($id);
        if (!$customer) {
            http_response_code(404);
            exit('Customer not found!');
        }

        $this->view("customers", [
            "acustomer" => $customer,
            "customers" => $this->model->readAll()
        ]);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        if (empty($_POST['original_customer_num'])) {
            http_response_code(400);
            exit('Original customer ID is missing!');
        }

        $this->model->update($_POST);
        $this->index();
    }

    public function delete($id)
    {
        $customer = $this->model->readById($id);
        if (!$customer) {
            http_response_code(404);
            exit('Customer not found!');
        }

        $this->model->delete($id);
        $this->index();
    }
}


<?php
require_once __DIR__ . '/../core/controller.php';

class ProductController extends Controller
{
    public function index(): void
    {
        $this->view('products');
    }
}


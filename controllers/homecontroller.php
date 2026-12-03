
<?php
require_once __DIR__ . '/../core/controller.php';

class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('home');
    }
}

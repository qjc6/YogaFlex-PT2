<?php
class Controller {
    protected function model(string $model): object {
        $file = __DIR__ . '/../models/' . $model . '.php';
        if (!is_file($file)) {
            throw new RuntimeException('Model not found.');
        }
        require_once $file;
        return new $model();
    }

    protected function view(string $view, array $data = []): void {
        $file = __DIR__ . '/../views/' . $view . '.php';
        if (!is_file($file)) {
            http_response_code(500);
            exit('View not found.');
        }
        extract($data, EXTR_SKIP);
        require $file;
    }
}

<?php
class Controller
{
    protected PDO $pdo;
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }
    protected function render(
        string $view,
        array $data = [],
        int $status = 200
    ): void {
        http_response_code($status);
        extract($data);
        $file = dirname(__DIR__) . '/views/' . $view . '.php';

        if (!is_file($file)) {
            http_response_code(500);
            exit('View not found');
        }
        require $file;
    }
    protected function redirect(string $path): void
    {
        header('Location: ' . url($path), true, 303);
        exit;
    }
    protected function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }
    protected function csrfField(): string
    {
        return '<input type="hidden" name="csrf_token" value="' .
            e($this->csrfToken()) . '">';
    }
    protected function checkCsrf(): bool
    {
        return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
            && hash_equals(
                $_SESSION['csrf_token'],
                $_POST['csrf_token']
            );
    }
    protected function notFound(): void
    {
        $this->render('error', [
            'message' => 'Запис не знайдено'
        ], 404);
    }
}
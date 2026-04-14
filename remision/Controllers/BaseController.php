<?php
require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/../Core/Auth.php';
require_once __DIR__ . '/../Utils/Security.php';

class BaseController
{
    protected Database $db;
    protected array $data = [];

    public function __construct()
    {
        $this->db = new Database();
        Security::setSecurityHeaders();
        $this->data['user'] = Auth::isLoggedIn() ? [
            'login' => Auth::getLogin(),
            'tipo' => Auth::getTipo()
        ] : null;
    }

    protected function requireAuth(): void
    {
        Auth::requireLogin();
    }

    protected function render(string $view, array $data = []): void
    {
        extract(array_merge($this->data, $data));
        $viewFile = __DIR__ . '/../Views/' . $view . '.php';
        
        if (!file_exists($viewFile)) {
            throw new Exception("Vista no encontrada: {$view}");
        }
        
        require_once __DIR__ . '/../Views/templates/header.php';
        require_once $viewFile;
        require_once __DIR__ . '/../Views/templates/footer.php';
    }

    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    protected function sanitize(array $inputs): array
    {
        return Security::escapeArray($inputs);
    }
}

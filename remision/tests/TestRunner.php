<?php
require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/../Core/Auth.php';
require_once __DIR__ . '/../Utils/Security.php';
require_once __DIR__ . '/../Utils/Logger.php';
require_once __DIR__ . '/../Utils/Validator.php';
require_once __DIR__ . '/../Models/RemisionModel.php';
require_once __DIR__ . '/../Models/UsuarioModel.php';

class TestRunner
{
    private array $results = [];
    private int $passed = 0;
    private int $failed = 0;

    public function run(): void
    {
        echo "========================================\n";
        echo "  SISTEMA DE REMISIONES - TEST SUITE\n";
        echo "========================================\n\n";

        $this->testDatabase();
        $this->testSecurity();
        $this->testValidator();
        $this->testModels();

        $this->printResults();
    }

    private function testDatabase(): void
    {
        echo "Testing Database...\n";

        try {
            $db = new Database();
            $result = $db->fetchOne("SELECT 1 as test");
            $this->assert('$db->fetchOne()', $result['test'] === 1, 'Fetch one query');
            
            $results = $db->fetchAll("SELECT 1 as test UNION SELECT 2");
            $this->assert('$db->fetchAll()', count($results) === 2, 'Fetch all query');
            
            echo "  ✓ Database connection OK\n";
        } catch (Exception $e) {
            echo "  ✗ Database error: " . $e->getMessage() . "\n";
            $this->failed++;
        }
    }

    private function testSecurity(): void
    {
        echo "\nTesting Security...\n";

        $xssInput = '<script>alert("xss")</script>';
        $escaped = Security::escape($xssInput);
        $this->assert('XSS escape', 
            strpos($escaped, '<script>') === false, 
            'Script tags should be escaped'
        );

        $token = Security::generateToken();
        $this->assert('CSRF token', 
            strlen($token) === 64, 
            'Token should be 64 characters'
        );

        echo "  ✓ Security helpers OK\n";
    }

    private function testValidator(): void
    {
        echo "\nTesting Validator...\n";

        $result = Validator::validate([
            'email' => 'not-an-email',
            'name' => '',
            'age' => '25'
        ], [
            'email' => 'required|email',
            'name' => 'required',
            'age' => 'required|numeric:0:150'
        ]);

        $this->assert('Validator required', 
            isset($result['errors']['name']), 
            'Should fail required field'
        );

        $this->assert('Validator email', 
            isset($result['errors']['email']), 
            'Should fail invalid email'
        );

        $validResult = Validator::validate([
            'email' => 'valid@email.com',
            'name' => 'John Doe',
            'age' => '30'
        ], [
            'email' => 'required|email',
            'name' => 'required',
            'age' => 'required|numeric'
        ]);

        $this->assert('Validator valid', 
            $validResult['valid'] === true, 
            'Should pass with valid data'
        );

        echo "  ✓ Validator OK\n";
    }

    private function testModels(): void
    {
        echo "\nTesting Models...\n";

        try {
            $remisionModel = new RemisionModel();
            $stats = $remisionModel->getEstadisticas();
            $this->assert('RemisionModel::getEstadisticas()', 
                is_array($stats), 
                'Should return array'
            );

            $usuarioModel = new UsuarioModel();
            $barrios = $usuarioModel->getBarrios();
            $this->assert('UsuarioModel::getBarrios()', 
                is_array($barrios), 
                'Should return array (empty if no data)'
            );

            echo "  ✓ Models OK\n";
        } catch (Exception $e) {
            echo "  ✗ Model error: " . $e->getMessage() . "\n";
            $this->failed++;
        }
    }

    private function assert(string $testName, bool $condition, string $message): void
    {
        if ($condition) {
            echo "  ✓ {$testName}: {$message}\n";
            $this->passed++;
        } else {
            echo "  ✗ {$testName}: {$message}\n";
            $this->failed++;
        }
        $this->results[] = ['name' => $testName, 'passed' => $condition];
    }

    private function printResults(): void
    {
        echo "\n========================================\n";
        echo "  RESULTADOS: ";
        echo ($this->failed === 0) ? "TODOS PASARON" : "HAY FALLOS";
        echo "\n========================================\n";
        echo "  Pasados: {$this->passed}\n";
        echo "  Fallidos: {$this->failed}\n";
        echo "========================================\n";
    }
}

if (php_sapi_name() === 'cli') {
    $runner = new TestRunner();
    $runner->run();
}

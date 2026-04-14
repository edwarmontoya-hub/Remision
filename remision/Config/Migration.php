<?php
require_once __DIR__ . '/../Core/Database.php';

class Migration
{
    private Database $db;
    private static string $table = 'migrations';

    public function __construct()
    {
        $this->db = new Database();
        $this->createMigrationsTable();
    }

    private function createMigrationsTable(): void
    {
        $sql = "CREATE TABLE IF NOT EXISTS " . self::$table . " (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL UNIQUE,
            executed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        
        $this->db->execute($sql);
    }

    public function hasRun(string $name): bool
    {
        $result = $this->db->fetchOne(
            "SELECT id FROM " . self::$table . " WHERE name = ?",
            [$name]
        );
        return $result !== null;
    }

    public function markRun(string $name): void
    {
        $this->db->execute(
            "INSERT INTO " . self::$table . " (name) VALUES (?)",
            [$name]
        );
    }

    public function getExecutedMigrations(): array
    {
        return $this->db->fetchAll("SELECT * FROM " . self::$table . " ORDER BY executed_at");
    }

    public function up(string $name, callable $callback): void
    {
        if ($this->hasRun($name)) {
            echo "Migración '{$name}' ya ejecutada.\n";
            return;
        }

        echo "Ejecutando migración: {$name}\n";
        
        try {
            $this->db->beginTransaction();
            $callback($this->db);
            $this->markRun($name);
            $this->db->commit();
            echo "Migración '{$name}' completada.\n";
        } catch (Exception $e) {
            $this->db->rollback();
            echo "Error en migración '{$name}': " . $e->getMessage() . "\n";
            throw $e;
        }
    }

    public function down(string $name, callable $callback): void
    {
        if (!$this->hasRun($name)) {
            echo "Migración '{$name}' no existe.\n";
            return;
        }

        echo "Revirtiendo migración: {$name}\n";
        
        try {
            $this->db->beginTransaction();
            $callback($this->db);
            $this->db->execute("DELETE FROM " . self::$table . " WHERE name = ?", [$name]);
            $this->db->commit();
            echo "Migración '{$name}' revertida.\n";
        } catch (Exception $e) {
            $this->db->rollback();
            echo "Error al revertir '{$name}': " . $e->getMessage() . "\n";
            throw $e;
        }
    }

    public function status(): void
    {
        $migrations = $this->getExecutedMigrations();
        echo "Migraciones ejecutadas:\n";
        if (empty($migrations)) {
            echo "  (ninguna)\n";
        } else {
            foreach ($migrations as $m) {
                echo "  - {$m['name']} ({$m['executed_at']})\n";
            }
        }
    }
}

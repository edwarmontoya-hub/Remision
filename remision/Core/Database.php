<?php
class Database
{
    private static ?mysqli $connection = null;
    private ?mysqli_stmt $stmt = null;
    private ?mysqli_result $result = null;

    public static function getInstance(): mysqli
    {
        if (self::$connection === null) {
            self::loadEnv();
            self::$connection = new mysqli(
                $_ENV['DB_HOST'],
                $_ENV['DB_USER'],
                $_ENV['DB_PASS'],
                $_ENV['DB_NAME']
            );
            self::$connection->set_charset($_ENV['DB_CHARSET']);

            if (self::$connection->connect_errno) {
                throw new Exception("Conexión fallida: " . self::$connection->connect_error);
            }
        }
        return self::$connection;
    }

    private static function loadEnv(): void
    {
        if (!file_exists(__DIR__ . '/../.env')) {
            throw new Exception("Archivo .env no encontrado");
        }
        $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) continue;
            list($name, $value) = explode('=', $line, 2);
            $_ENV[trim($name)] = trim($value);
        }
    }

    public function query(string $sql, array $params = []): mysqli_result|bool
    {
        $db = self::getInstance();
        $this->stmt = $db->prepare($sql);
        
        if (!$this->stmt) {
            throw new Exception("Error en prepare: " . $db->error);
        }

        if (!empty($params)) {
            $types = '';
            $values = [];
            foreach ($params as $param) {
                if (is_int($param)) {
                    $types .= 'i';
                } elseif (is_float($param)) {
                    $types .= 'd';
                } else {
                    $types .= 's';
                }
                $values[] = $param;
            }
            $this->stmt->bind_param($types, ...$values);
        }

        $this->stmt->execute();
        $this->result = $this->stmt->get_result();
        return $this->result;
    }

    public function fetchAll(string $sql, array $params = []): array
    {
        $result = $this->query($sql, $params);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    public function fetchOne(string $sql, array $params = []): ?array
    {
        $result = $this->query($sql, $params);
        return $result->fetch_assoc() ?: null;
    }

    public function insert(string $sql, array $params = []): int
    {
        $this->query($sql, $params);
        return self::getInstance()->insert_id;
    }

    public function execute(string $sql, array $params = []): int
    {
        $db = self::getInstance();
        $stmt = $db->prepare($sql);
        
        if (!$stmt) {
            throw new Exception("Error en prepare: " . $db->error);
        }

        if (!empty($params)) {
            $types = '';
            $values = [];
            foreach ($params as $param) {
                if (is_int($param)) {
                    $types .= 'i';
                } elseif (is_float($param)) {
                    $types .= 'd';
                } else {
                    $types .= 's';
                }
                $values[] = $param;
            }
            $stmt->bind_param($types, ...$values);
        }

        $stmt->execute();
        return $stmt->affected_rows;
    }

    public function lastInsertId(): int
    {
        return self::getInstance()->insert_id;
    }

    public function beginTransaction(): void
    {
        self::getInstance()->begin_transaction();
    }

    public function commit(): void
    {
        self::getInstance()->commit();
    }

    public function rollback(): void
    {
        self::getInstance()->rollback();
    }

    public function close(): void
    {
        if ($this->stmt) {
            $this->stmt->close();
        }
        if (self::$connection) {
            self::$connection->close();
            self::$connection = null;
        }
    }
}

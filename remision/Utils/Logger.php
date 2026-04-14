<?php
class Logger
{
    private static ?Logger $instance = null;
    private string $logFile;
    private array $logs = [];
    private bool $enabled = true;

    private function __construct()
    {
        $logDir = __DIR__ . '/../logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        $this->logFile = $logDir . '/app_' . date('Y-m') . '.log';
    }

    public static function getInstance(): Logger
    {
        if (self::$instance === null) {
            self::$instance = new Logger();
        }
        return self::$instance;
    }

    public function log(string $level, string $message, array $context = []): void
    {
        if (!$this->enabled) {
            return;
        }

        $timestamp = date('Y-m-d H:i:s');
        $contextStr = !empty($context) ? ' ' . json_encode($context) : '';
        $logEntry = "[{$timestamp}] [{$level}] {$message}{$contextStr}\n";

        $this->logs[] = [
            'timestamp' => $timestamp,
            'level' => $level,
            'message' => $message,
            'context' => $context
        ];

        file_put_contents($this->logFile, $logEntry, FILE_APPEND | LOCK_EX);
    }

    public function info(string $message, array $context = []): void
    {
        $this->log('INFO', $message, $context);
    }

    public function warning(string $message, array $context = []): void
    {
        $this->log('WARNING', $message, $context);
    }

    public function error(string $message, array $context = []): void
    {
        $this->log('ERROR', $message, $context);
    }

    public function debug(string $message, array $context = []): void
    {
        if (defined('DEBUG_MODE') && DEBUG_MODE) {
            $this->log('DEBUG', $message, $context);
        }
    }

    public function logQuery(string $sql, array $params = []): void
    {
        $this->debug('SQL Query', ['sql' => $sql, 'params' => $params]);
    }

    public function logAuth(string $action, string $user, bool $success, array $context = []): void
    {
        $this->info('Auth: ' . $action, array_merge([
            'user' => $user,
            'success' => $success
        ], $context));
    }

    public function getLogs(int $limit = 100): array
    {
        return array_slice($this->logs, -$limit);
    }

    public function clear(): void
    {
        $this->logs = [];
    }

    public function disable(): void
    {
        $this->enabled = false;
    }

    public function enable(): void
    {
        $this->enabled = true;
    }
}

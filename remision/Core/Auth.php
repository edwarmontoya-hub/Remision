<?php
require_once __DIR__ . '/Database.php';

class Auth
{
    private static string $table = 'usuarios';
    private static string $sessionPrefix = 'auth_';

    public static function login(string $login, string $password): bool
    {
        $db = new Database();
        $user = $db->fetchOne(
            "SELECT login, clave, tipo FROM " . self::$table . " WHERE login = ?",
            [$login]
        );

        if (!$user) {
            return false;
        }

        if (self::isHashed($user['clave'])) {
            if (!password_verify($password, $user['clave'])) {
                return false;
            }
        } else {
            if ($user['clave'] !== $password) {
                return false;
            }
        }

        self::setSession($user);
        return true;
    }

    private static function isHashed(string $password): bool
    {
        return preg_match('/^\$(2|argon)/', $password) === 1;
    }

    private static function updatePassword(string $login, string $password): void
    {
        $db = new Database();
        $hashed = password_hash($password, PASSWORD_ARGON2ID);
        $db->execute(
            "UPDATE " . self::$table . " SET clave = ? WHERE login = ?",
            [$hashed, $login]
        );
    }

    private static function setSession(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION[self::$sessionPrefix . 'logged_in'] = true;
        $_SESSION[self::$sessionPrefix . 'login'] = $user['login'];
        $_SESSION[self::$sessionPrefix . 'tipo'] = $user['tipo'];
        $_SESSION[self::$sessionPrefix . 'user_id'] = $user['login'];
    }

    public static function isLoggedIn(): bool
    {
        return isset($_SESSION[self::$sessionPrefix . 'logged_in']) 
            && $_SESSION[self::$sessionPrefix . 'logged_in'] === true;
    }

    public static function requireLogin(): void
    {
        if (!self::isLoggedIn()) {
            header('Location: index.php');
            exit;
        }
    }

    public static function getLogin(): ?string
    {
        return $_SESSION[self::$sessionPrefix . 'login'] ?? null;
    }

    public static function getTipo(): ?string
    {
        return $_SESSION[self::$sessionPrefix . 'tipo'] ?? null;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }

    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_ARGON2ID);
    }

    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public static function createUser(string $login, string $password, string $tipo): bool
    {
        $db = new Database();
        $hashed = self::hashPassword($password);
        return $db->execute(
            "INSERT INTO " . self::$table . " (login, clave, tipo) VALUES (?, ?, ?)",
            [$login, $hashed, $tipo]
        ) > 0;
    }
}

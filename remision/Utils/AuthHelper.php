<?php
function requireAuth(): void
{
    session_start();
    
    if (!isset($_SESSION['auth_logged_in']) || $_SESSION['auth_logged_in'] !== true) {
        header('Location: index.php');
        exit;
    }
}

function getCurrentUser(): ?string
{
    return $_SESSION['vusuario'] ?? null;
}

function isLoggedIn(): bool
{
    return isset($_SESSION['auth_logged_in']) && $_SESSION['auth_logged_in'] === true;
}

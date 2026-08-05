<?php
session_start();

$db_host = 'localhost';
$db_name = 'hr';
$db_user = 'root';
$db_pass = '';

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
}

function flash($key, $message = null)
{
    if ($message === null) {
        if (!empty($_SESSION['flash'][$key])) {
            $value = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $value;
        }
        return null;
    }

    $_SESSION['flash'][$key] = $message;
}

function isEmployeeLoggedIn()
{
    return !empty($_SESSION['employee_logged_in']) && !empty($_SESSION['employee_id']);
}

function requireEmployeeLogin()
{
    if (!isEmployeeLoggedIn()) {
        header('Location: employee_login.php');
        exit;
    }
}

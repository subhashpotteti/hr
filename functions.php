<?php
require_once __DIR__ . '/config.php';

function sanitize($value)
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function formatAddress(array $employee)
{
    $parts = [];
    foreach (['house_no', 'street', 'area', 'city', 'district', 'state', 'pincode'] as $key) {
        if (!empty($employee[$key])) {
            $parts[] = sanitize($employee[$key]);
        }
    }
    return implode(', ', $parts);
}

function getEmployeeById($pdo, $id)
{
    $stmt = $pdo->prepare('SELECT * FROM employees WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getEmployeeByEmployeeId($pdo, $employeeId)
{
    $stmt = $pdo->prepare('SELECT * FROM employees WHERE employee_id = ?');
    $stmt->execute([$employeeId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

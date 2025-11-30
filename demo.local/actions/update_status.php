<?php
session_start();
require_once __DIR__ . '/funcs.php';

// Проверка прав администратора
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('HTTP/1.1 403 Forbidden');
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit();
}

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 405 Method Not Allowed');
    echo json_encode(['success' => false, 'message' => 'Метод не разрешен']);
    exit();
}

$applicationId = $_POST['application_id'] ?? null;
$status = $_POST['status'] ?? null;

if(!$applicationId || !$status) {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['success' => false, 'message' => 'Не указаны ID заявки или статус']);
    exit();
}

// Проверка допустимых статусов
$allowedStatuses = ['pending', 'approved', 'rejected'];
if(!in_array($status, $allowedStatuses)) {
    echo json_encode(['success' => false, 'message' => 'Недопустимый статус']);
    exit();
}

try {
    // Проверяем существование заявки
    $application = query(
        'SELECT * FROM applications WHERE id = ?',
        $db,
        [$applicationId]
    )->fetch();

    if(!$application) {
        header('HTTP/1.1 404 Not Found');
        echo json_encode(['success' => false, 'message' => 'Заявка не найдена']);
        exit();
    }

    // Обновляем статус
    query(
        'UPDATE applications SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?',
        $db,
        [$status, $applicationId]
    );

    echo json_encode(['success' => true, 'message' => 'Статус заявки успешно обновлен']);

} catch (Exception $e) {
    error_log("Error updating application status: " . $e->getMessage());
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(['success' => false, 'message' => 'Ошибка при обновлении статуса']);
}
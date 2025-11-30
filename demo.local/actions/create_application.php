<?php
session_start();
require_once __DIR__ . '/funcs.php';

// Проверка авторизации
if(!isset($_SESSION['user'])) {
    $_SESSION['application_errors'][] = 'Для создания заявки необходимо авторизоваться';
    redirect('/login.php');
}

// Валидация обязательных полей
$requiredFields = ['training_type', 'training_date', 'start_time', 'payment_method'];
required($requiredFields, $_POST);

if(!empty($_SESSION['application_errors'])) {
    redirect('/create_application.php');
}

// Дополнительная валидация
$trainingTypes = ['yoga', 'cardio', 'strength', 'crossfit', 'pilates', 'dance'];
$paymentMethods = ['cash', 'card_online', 'card_gym'];
$availableTimes = ['07:00', '08:00', '09:00', '10:00', '16:00', '17:00', '18:00', '19:00', '20:00'];

if(!in_array($_POST['training_type'], $trainingTypes)) {
    $_SESSION['application_errors'][] = 'Неверный тип тренировки';
}

if(!in_array($_POST['payment_method'], $paymentMethods)) {
    $_SESSION['application_errors'][] = 'Неверный способ оплаты';
}

if(!in_array($_POST['start_time'], $availableTimes)) {
    $_SESSION['application_errors'][] = 'Неверное время тренировки';
}

// Проверка даты (нельзя записываться на прошедшие даты)
if(strtotime($_POST['training_date']) < strtotime('today')) {
    $_SESSION['application_errors'][] = 'Нельзя записываться на прошедшие даты';
}

if(!empty($_SESSION['application_errors'])) {
    redirect('/create_application.php');
}

try {
    // Проверяем, нет ли уже заявки на это время
    $existingApplication = query(
        'SELECT id FROM applications WHERE training_date = ? AND start_time = ? AND status != "rejected"',
        $db,
        [$_POST['training_date'], $_POST['start_time']]
    )->fetch();

    if($existingApplication) {
        $_SESSION['application_errors'][] = 'На это время уже есть активная заявка';
        redirect('/create_application.php');
    }

    // Создаем заявку
    $sql = "INSERT INTO applications (user_id, training_type, training_date, start_time, payment_method) 
            VALUES (?, ?, ?, ?, ?)";
    
    $params = [
        $_SESSION['user']['id'],
        $_POST['training_type'],
        $_POST['training_date'],
        $_POST['start_time'],
        $_POST['payment_method']
    ];
    
    query($sql, $db, $params);
    
    $_SESSION['success'] = 'Заявка успешно создана! Ожидайте подтверждения.';
    redirect('/profile.php');
    
} catch (Exception $e) {
    $_SESSION['application_errors'][] = 'Ошибка при создании заявки: ' . $e->getMessage();
    redirect('/create_application.php');
}
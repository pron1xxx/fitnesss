<?php

$db = new PDO('mysql:host=MySql-8.2;dbname=fitnesss', 'root', '');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

function redirect($path)
{
    header("Location: $path");
    exit();
}

function query(string $sql, PDO $db, array $params = [])
{
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

// Функции валидации 
function required(array $requiredFields, array $data)
{
    foreach ($requiredFields as $field) {
        if (empty(trim($data[$field] ?? ''))) {
            $_SESSION['validation'][$field] = "Поле $field обязательно для заполнения";
        }
    }
}

function pattern(string $pattern, string $string)
{
    return preg_match($pattern, $string) === 1;
}

// Функции для преобразования значений
function getTrainingTypeLabel($type) {
    $types = [
        'yoga' => 'Йога',
        'cardio' => 'Кардио',
        'strength' => 'Силовая тренировка',
        'crossfit' => 'Кроссфит',
        'pilates' => 'Пилатес',
        'dance' => 'Танцы'
    ];
    return $types[$type] ?? $type;
}

function getPaymentMethodLabel($method) {
    $methods = [
        'cash' => 'Наличными в зале',
        'card_online' => 'Картой онлайн',
        'card_gym' => 'Картой в зале'
    ];
    return $methods[$method] ?? $method;
}

function getStatusLabel($status) {
    $statuses = [
        'pending' => 'В ожидании',
        'approved' => 'Одобрено',
        'rejected' => 'Отклонено'
    ];
    return $statuses[$status] ?? $status;
}

function checkUser() {
    if(!isset($_SESSION['user'])) {
        redirect('/login.php');
    }
} 

function checkGuest() {
    if(isset($_SESSION['user'])) {
        redirect('/profile.php');
    }
} 

function checkAdmin() {
    if($_SESSION['user']['role'] == 'admin') {
       redirect('/admin.php'); 
    }
}

function checkNotAdmin() {
    if($_SESSION['user']['role'] != 'admin') {
       redirect('/profile.php'); 
    }
}
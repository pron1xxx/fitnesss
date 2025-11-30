<?php
session_start();
require_once __DIR__ . '/funcs.php';

// получение данных
$requiredFields = ['login', 'fio', 'phone', 'password', 'confirm-password'];

// валидация обязательных полей
required($requiredFields, $_POST);

if(!empty($_SESSION['validation'])) {
    redirect('/register.php');
}

// Валидация логина
if(!pattern("/^(?=.*[a-zA-Z])[a-zA-Z\d]{6,30}$/", $_POST['login'])) {
    $_SESSION['validation']['login'] = 'Логин должен содержать хотя бы одну букву, состоять только из латинских букв и цифр, длиной от 6 до 30 символов';
}

// Валидация телефона
if(!pattern("/^8\d{10}$/", $_POST['phone'])) {
    $_SESSION['validation']['phone'] = 'Введите телефон в формате 89618513779 (11 цифр, начинается с 8)';
}

// Валидация ФИО
if(!pattern("/^[А-Я][а-яё]+\s[А-Я][а-яё]+\s[А-Я][а-яё]+$/u", $_POST['fio'])) {
    $_SESSION['validation']['fio'] = 'ФИО должно быть в формате "Фамилия Имя Отчество" (только русские буквы)';
}

// Проверка совпадения паролей
if($_POST['password'] !== $_POST['confirm-password']) {
    $_SESSION['validation']['confirm-password'] = 'Пароли не совпадают';
}

// Валидация пароля
if(strlen($_POST['password']) < 6) {
    $_SESSION['validation']['password'] = 'Пароль должен быть не менее 6 символов';
}

// Проверка уникальности логина
try {
    $existingUser = query('SELECT id FROM users WHERE login = ?', $db, [$_POST['login']])->fetch();
    if($existingUser) {
        $_SESSION['validation']['login'] = 'Пользователь с таким логином уже существует';
    }
} catch (Exception $e) {
    $_SESSION['validation']['login'] = 'Ошибка проверки логина';
}

if(!empty($_SESSION['validation'])) {
    redirect('/register.php');
}

// Хеширование пароля и запись в БД
try {
    $hashedPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (login, fio, phone, password) VALUES (?, ?, ?, ?)";
    $params = [
        $_POST['login'],
        $_POST['fio'],
        $_POST['phone'],
        $hashedPassword
    ];
    
    query($sql, $db, $params);
    
    $_SESSION['success'] = 'Регистрация прошла успешно! Теперь вы можете войти.';
    redirect('/login.php');
    
} catch (Exception $e) {
    $_SESSION['validation']['database'] = 'Ошибка при регистрации: ' . $e->getMessage();
    redirect('/register.php');
}
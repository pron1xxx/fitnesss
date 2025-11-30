<?php
session_start();
require_once __DIR__ . '/funcs.php';

// проверка если пользователь уже авторизован
if(isset($_SESSION['user'])) {
    redirect('/profile.php');
}

// валидация обязательных полей
$requiredFields = ['login', 'password'];
required($requiredFields, $_POST);

if(!empty($_SESSION['validation'])) {
    redirect('/login.php');
}

try {
    // поиск пользователя в базе данных
    $user = query('SELECT * FROM users WHERE login = ?', $db, [$_POST['login']])->fetch();
    
    if(!$user) {
        $_SESSION['login_errors'][] = 'Пользователь с таким логином не найден';
        redirect('/login.php');
    }

    // проверка пароля
    if(!password_verify($_POST['password'], $user['password'])) {
        $_SESSION['login_errors'][] = 'Неверный пароль';
        redirect('/login.php');
    }

    // авторизация пользователя
    $_SESSION['user'] = [
        'id' => $user['id'],
        'login' => $user['login'],
        'fio' => $user['fio'],
        'phone' => $user['phone'],
        'role' => $user['role']
    ];

    $_SESSION['success'] = 'Вы успешно вошли в систему!';
    redirect('/profile.php');
    
} catch (Exception $e) {
    $_SESSION['login_errors'][] = 'Ошибка при входе в систему';
    redirect('/login.php');
}
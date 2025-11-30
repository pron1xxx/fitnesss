<?php
session_start();

// очистка сессии
session_unset();
session_destroy();

// редирект на страницу логина
header('Location: /login.php');
exit();
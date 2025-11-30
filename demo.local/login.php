<?php
session_start();
require_once __DIR__ . '/actions/funcs.php';
checkGuest(); // Только для гостей
?>
<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Вход в систему</title>
  <link rel="stylesheet" href="./css/forms.css?dev=<?= time() ?> ?>">
</head>

<body>
  <div class="login-container">
    <h2>Вход в систему</h2>

    <!-- Вывод сообщений об успехе -->
    <?php if (isset($_SESSION['success'])): ?>
      <div class="success">
        <strong>✓ Успех!</strong> <?= htmlspecialchars($_SESSION['success']) ?>
      </div>
      <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <!-- Вывод сообщений об ошибках -->
    <?php if (isset($_SESSION['login_errors'])): ?>
      <div class="error-messages">
        <?php foreach ($_SESSION['login_errors'] as $error): ?>
          <div class="error">
            <strong>⚠ Ошибка:</strong> <?= htmlspecialchars($error) ?>
          </div>
        <?php endforeach; ?>
        <?php unset($_SESSION['login_errors']); ?>
      </div>
    <?php endif; ?>

    <form method="post" action="/actions/login.php">
      <label for="login">Логин</label>
      <input type="text" id="login" name="login" placeholder="Введите ваш логин" value="<?= htmlspecialchars($_POST['login'] ?? '') ?>" required>
      <div class="input-hint">Введите ваш логин или email</div>

      <label for="password">Пароль</label>
      <input type="password" id="password" name="password" placeholder="Введите пароль" required>
      <div class="input-hint">Введите ваш пароль</div>

      <button type="submit">Войти</button>
    </form>

    <div class="form-link">
      Нет аккаунта? <a href="/register.php">Зарегистрироваться</a>
    </div>
  </div>
</body>

</html>
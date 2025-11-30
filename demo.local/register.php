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
  <title>Регистрация</title>
  <link rel="stylesheet" href="/css/forms.css?dev=<?= time(); ?> ?>">
</head>

<body>
  <div class="register-container">
    <h2>Регистрация</h2>

    <!-- Вывод сообщений об успехе -->
    <?php if (isset($_SESSION['success'])): ?>
      <div class="success">
        <strong>✓ Успех!</strong> <?= htmlspecialchars($_SESSION['success']) ?>
      </div>
      <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <!-- Вывод сообщений об ошибках -->
    <?php if (isset($_SESSION['validation'])): ?>
      <div class="error-messages">
        <?php foreach ($_SESSION['validation'] as $field => $error): ?>
          <div class="error">
            <strong>⚠ Ошибка:</strong> <?= htmlspecialchars($error) ?>
          </div>
        <?php endforeach; ?>
        <?php unset($_SESSION['validation']); ?>
      </div>
    <?php endif; ?>

    <form method="post" action="/actions/register.php">
      <label for="login">Логин</label>
      <input type="text" id="login" name="login" placeholder="Введите логин" value="<?= htmlspecialchars($_POST['login'] ?? '') ?>" required>
      <div class="input-hint">Только латинские буквы и цифры, от 6 до 30 символов</div>

      <label for="fio">ФИО</label>
      <input type="text" id="fio" name="fio" placeholder="Введите ФИО" value="<?= htmlspecialchars($_POST['fio'] ?? '') ?>" required>
      <div class="input-hint">Например: Иванов Иван Иванович</div>

      <label for="phone">Номер телефона</label>
      <input type="text" id="phone" name="phone" placeholder="89618513779" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
      <div class="input-hint">Формат: 8XXXXXXXXXX (11 цифр)</div>

      <label for="password">Пароль</label>
      <input type="password" id="password" name="password" placeholder="Пароль" required>
      <div class="input-hint">Не менее 6 символов</div>

      <label for="confirm-password">Подтверждение пароля</label>
      <input type="password" id="confirm-password" name="confirm-password" placeholder="Повторите пароль" required>

      <button type="submit">Зарегистрироваться</button>
    </form>
    <div class="form-link">
      Есть аккаунт? <a href="/login.php">Войти</a>
    </div>
  </div>
</body>

</html>
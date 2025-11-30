<?php
session_start();
require_once __DIR__ . '/actions/funcs.php';
checkUser(); // Только для пользователей
checkAdmin();
?>


<?php
// Проверка авторизации

// Получаем статистику заявок пользователя
try {
  $userId = $_SESSION['user']['id'];

  // Общее количество заявок
  $totalApplications = query(
    'SELECT COUNT(*) as count FROM applications WHERE user_id = ?',
    $db,
    [$userId]
  )->fetch()['count'];

  // Одобренные заявки
  $approvedApplications = query(
    'SELECT COUNT(*) as count FROM applications WHERE user_id = ? AND status = "approved"',
    $db,
    [$userId]
  )->fetch()['count'];

  // Заявки в ожидании
  $pendingApplications = query(
    'SELECT COUNT(*) as count FROM applications WHERE user_id = ? AND status = "pending"',
    $db,
    [$userId]
  )->fetch()['count'];

  // Отклоненные заявки
  $rejectedApplications = query(
    'SELECT COUNT(*) as count FROM applications WHERE user_id = ? AND status = "rejected"',
    $db,
    [$userId]
  )->fetch()['count'];
} catch (Exception $e) {
  // Если возникла ошибка, устанавливаем значения по умолчанию
  $totalApplications = $approvedApplications = $pendingApplications = $rejectedApplications = 0;
  error_log("Error getting application stats: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="ru">
<?php var_dump($_SESSION['user']) ?>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ФитнесЗоне — Профиль</title>
  <link rel="stylesheet" href="./css/profile.css">
</head>

<body>
  <div class="profile-container">
    <!-- Хедер профиля -->
    <div class="profile-header">
      <div class="header-content">
        <h1 class="profile-title">ФитнесЗоне</h1>
        <div class="user-welcome">
          <div class="welcome-text">Добро пожаловать</div>
          <div class="user-name"><?= htmlspecialchars($_SESSION['user']['fio'] ?? 'Пользователь') ?></div>
        </div>
      </div>
    </div>

    <!-- Основной контент -->
    <div class="profile-content">
      <!-- Вывод сообщений об успехе -->
      <?php if (isset($_SESSION['success'])): ?>
        <div class="success">
          <strong>✓ Успех!</strong> <?= htmlspecialchars($_SESSION['success']) ?>
        </div>
        <?php unset($_SESSION['success']); ?>
      <?php endif; ?>

      <!-- Блок информации о пользователе -->
      <div class="info-card">
        <h2 class="card-title">Личная информация</h2>
        <div class="info-grid">
          <div class="info-item">
            <span class="info-label">Логин:</span>
            <span class="info-value"><?= htmlspecialchars($_SESSION['user']['login'] ?? 'Не указан') ?></span>
          </div>
          <div class="info-item">
            <span class="info-label">ФИО:</span>
            <span class="info-value"><?= htmlspecialchars($_SESSION['user']['fio'] ?? 'Не указано') ?></span>
          </div>
          <div class="info-item">
            <span class="info-label">Телефон:</span>
            <span class="info-value"><?= htmlspecialchars($_SESSION['user']['phone'] ?? 'Не указан') ?></span>
          </div>
          <div class="info-item">
            <span class="info-label">ID пользователя:</span>
            <span class="info-value">#<?= htmlspecialchars($_SESSION['user']['id'] ?? '0000') ?></span>
          </div>
        </div>
      </div>

      <!-- Блок статистики -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon">📊</div>
          <div class="stat-number"><?= $totalApplications ?></div>
          <div class="stat-label">Всего заявок</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">✅</div>
          <div class="stat-number"><?= $approvedApplications ?></div>
          <div class="stat-label">Одобрено</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">⏳</div>
          <div class="stat-number"><?= $pendingApplications ?></div>
          <div class="stat-label">В ожидании</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">❌</div>
          <div class="stat-number"><?= $rejectedApplications ?></div>
          <div class="stat-label">Отклонено</div>
        </div>
      </div>

      <!-- Блок действий -->
      <div class="actions-grid">
        <a href="/applications.php" class="action-card">
          <div class="action-icon">📋</div>
          <div class="action-title">Мои заявки</div>
          <div class="action-description">Просмотр и управление заявками на тренировки</div>
        </a>

        <a href="/create_application.php" class="action-card">
          <div class="action-icon">➕</div>
          <div class="action-title">Создать заявку</div>
          <div class="action-description">Записаться на новую тренировку</div>
        </a>

        <a href="/actions/logout.php" class="action-card logout">
          <div class="action-icon">🚪</div>
          <div class="action-title">Выйти</div>
          <div class="action-description">Завершить текущую сессию</div>
        </a>
      </div>
    </div>
  </div>
</body>

</html>
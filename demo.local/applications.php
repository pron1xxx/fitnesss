<?php
session_start();
require_once __DIR__ . '/actions/funcs.php';
checkUser(); // Только для пользователей

// Проверка авторизации
if (!isset($_SESSION['user'])) {
  header('Location: /login.php');
  exit();
}

// Получаем заявки пользователя
try {
  $userId = $_SESSION['user']['id'];

  $applications = query(
    'SELECT * FROM applications WHERE user_id = ? ORDER BY created_at DESC',
    $db,
    [$userId]
  )->fetchAll();
} catch (Exception $e) {
  $applications = [];
  error_log("Error getting applications: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ФитнесЗоне — Мои заявки</title>
  <link rel="stylesheet" href="/css/applications.css">
</head>

<body>
  <div class="applications-container">
    <!-- Хедер -->
    <div class="applications-header">
      <a href="/profile.php" class="back-link">← Назад к профилю</a>
      <h1>Мои заявки</h1>
      <a href="/create_application.php" class="create-btn">➕ Новая заявка</a>
    </div>

    <!-- Сообщения -->
    <?php if (isset($_SESSION['success'])): ?>
      <div class="success">
        <strong>✓ Успех!</strong> <?= htmlspecialchars($_SESSION['success']) ?>
      </div>
      <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <!-- Статистика -->
    <div class="stats-cards">
      <div class="stat-card total">
        <div class="stat-number"><?= count($applications) ?></div>
        <div class="stat-label">Всего заявок</div>
      </div>
      <div class="stat-card pending">
        <div class="stat-number"><?= count(array_filter($applications, fn($app) => $app['status'] == 'pending')) ?></div>
        <div class="stat-label">В ожидании</div>
      </div>
      <div class="stat-card approved">
        <div class="stat-number"><?= count(array_filter($applications, fn($app) => $app['status'] == 'approved')) ?></div>
        <div class="stat-label">Одобрено</div>
      </div>
      <div class="stat-card rejected">
        <div class="stat-number"><?= count(array_filter($applications, fn($app) => $app['status'] == 'rejected')) ?></div>
        <div class="stat-label">Отклонено</div>
      </div>
    </div>

    <!-- Список заявок -->
    <div class="applications-list">
      <?php if (empty($applications)): ?>
        <div class="empty-state">
          <div class="empty-icon">📋</div>
          <h3>У вас пока нет заявок</h3>
          <p>Создайте первую заявку на тренировку</p>
          <a href="/create_application.php" class="create-btn">Создать заявку</a>
        </div>
      <?php else: ?>
        <?php foreach ($applications as $application): ?>
          <div class="application-card status-<?= $application['status'] ?>">
            <div class="card-header">
              <div class="application-id">Заявка #<?= $application['id'] ?></div>
              <div class="application-status status-<?= $application['status'] ?>">
                <?= getStatusLabel($application['status']) ?>
              </div>
            </div>

            <div class="card-content">
              <div class="info-grid">
                <div class="info-item">
                  <span class="info-label">Тип тренировки:</span>
                  <span class="info-value"><?= getTrainingTypeLabel($application['training_type']) ?></span>
                </div>
                <div class="info-item">
                  <span class="info-label">Дата тренировки:</span>
                  <span class="info-value"><?= date('d.m.Y', strtotime($application['training_date'])) ?></span>
                </div>
                <div class="info-item">
                  <span class="info-label">Время начала:</span>
                  <span class="info-value"><?= substr($application['start_time'], 0, 5) ?></span>
                </div>
                <div class="info-item">
                  <span class="info-label">Способ оплаты:</span>
                  <span class="info-value"><?= getPaymentMethodLabel($application['payment_method']) ?></span>
                </div>
                <div class="info-item">
                  <span class="info-label">Дата подачи:</span>
                  <span class="info-value"><?= date('d.m.Y H:i', strtotime($application['created_at'])) ?></span>
                </div>
                <?php if ($application['updated_at'] != $application['created_at']): ?>
                  <div class="info-item">
                    <span class="info-label">Последнее обновление:</span>
                    <span class="info-value"><?= date('d.m.Y H:i', strtotime($application['updated_at'])) ?></span>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>

  <script>
    function cancelApplication(applicationId) {
      if (confirm('Вы уверены, что хотите отменить эту заявку?')) {
        fetch('/actions/cancel_application.php', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'application_id=' + applicationId
          })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              location.reload();
            } else {
              alert('Ошибка: ' + data.message);
            }
          })
          .catch(error => {
            alert('Ошибка сети: ' + error);
          });
      }
    }
  </script>
</body>

</html>
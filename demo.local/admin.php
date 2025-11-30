<?php
session_start();
require_once __DIR__ . '/actions/funcs.php';
checkUser();
checkNotAdmin(); // Только для пользователей

// Получаем статистику
try {
    // Общая статистика
    $stats = query(
        'SELECT 
            COUNT(*) as total,
            SUM(status = "pending") as pending,
            SUM(status = "approved") as approved,
            SUM(status = "rejected") as rejected
         FROM applications',
        $db
    )->fetch();

    // Последние заявки
    $applications = query(
        'SELECT a.*, u.fio, u.login, u.phone 
         FROM applications a 
         JOIN users u ON a.user_id = u.id 
         ORDER BY a.created_at DESC 
         LIMIT 50',
        $db
    )->fetchAll();

    // Активные пользователи
    $activeUsers = query(
        'SELECT u.id, u.login, u.fio, COUNT(a.id) as application_count
         FROM users u 
         LEFT JOIN applications a ON u.id = a.user_id 
         WHERE u.role = "user"
         GROUP BY u.id 
         ORDER BY application_count DESC 
         LIMIT 10',
        $db
    )->fetchAll();

} catch (Exception $e) {
    $stats = ['total' => 0, 'pending' => 0, 'approved' => 0, 'rejected' => 0];
    $applications = [];
    $activeUsers = [];
    error_log("Error getting admin stats: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>ФитнесЗоне — Админ панель</title>
<link rel="stylesheet" href="./css/admin.css">
</head>
<body>
  <div class="admin-container">
    <!-- Хедер -->
    <div class="admin-header">
      <div class="header-content">
        <h1>Админ панель</h1>
        <div class="admin-info">
          <span>Администратор: <?= htmlspecialchars($_SESSION['user']['fio']) ?></span>
          <div class="header-actions">
            <a href="actions/logout.php" class="btn-logout">🚪 Выйти</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Статистика -->
    <div class="admin-stats">
      <div class="stat-card">
        <div class="stat-icon">📊</div>
        <div class="stat-number"><?= $stats['total'] ?></div>
        <div class="stat-label">Всего заявок</div>
      </div>
      <div class="stat-card pending">
        <div class="stat-icon">⏳</div>
        <div class="stat-number"><?= $stats['pending'] ?></div>
        <div class="stat-label">В ожидании</div>
      </div>
      <div class="stat-card approved">
        <div class="stat-icon">✅</div>
        <div class="stat-number"><?= $stats['approved'] ?></div>
        <div class="stat-label">Одобрено</div>
      </div>
      <div class="stat-card rejected">
        <div class="stat-icon">❌</div>
        <div class="stat-number"><?= $stats['rejected'] ?></div>
        <div class="stat-label">Отклонено</div>
      </div>
    </div>

    <!-- Основной контент -->
    <div class="admin-content">
      <!-- Список заявок -->
      <div class="applications-section">
        <h2>Последние заявки</h2>
        <div class="applications-list">
          <?php if(empty($applications)): ?>
            <div class="empty-state">
              <div class="empty-icon">📋</div>
              <h3>Заявок пока нет</h3>
            </div>
          <?php else: ?>
            <?php foreach($applications as $application): ?>
              <div class="application-card status-<?= $application['status'] ?>">
                <div class="card-header">
                  <div class="application-info">
                    <div class="application-id">Заявка #<?= $application['id'] ?></div>
                    <div class="user-info">от <?= htmlspecialchars($application['fio']) ?> (<?= htmlspecialchars($application['login']) ?>)</div>
                  </div>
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
                      <span class="info-label">Телефон:</span>
                      <span class="info-value"><?= htmlspecialchars($application['phone']) ?></span>
                    </div>
                    <div class="info-item">
                      <span class="info-label">Дата подачи:</span>
                      <span class="info-value"><?= date('d.m.Y H:i', strtotime($application['created_at'])) ?></span>
                    </div>
                  </div>
                </div>
                
                <div class="card-actions">
                  <?php if($application['status'] == 'pending'): ?>
                    <button class="btn-approve" onclick="updateStatus(<?= $application['id'] ?>, 'approved')">✅ Одобрить</button>
                    <button class="btn-reject" onclick="updateStatus(<?= $application['id'] ?>, 'rejected')">❌ Отклонить</button>
                  <?php elseif($application['status'] == 'approved'): ?>
                    <button class="btn-reject" onclick="updateStatus(<?= $application['id'] ?>, 'rejected')">❌ Отозвать</button>
                    <button class="btn-pending" onclick="updateStatus(<?= $application['id'] ?>, 'pending')">⏳ Вернуть в ожидание</button>
                  <?php else: ?>
                    <button class="btn-approve" onclick="updateStatus(<?= $application['id'] ?>, 'approved')">✅ Одобрить</button>
                    <button class="btn-pending" onclick="updateStatus(<?= $application['id'] ?>, 'pending')">⏳ Вернуть в ожидание</button>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- Активные пользователи -->
      <div class="users-section">
        <h2>Активные пользователи</h2>
        <div class="users-list">
          <?php if(empty($activeUsers)): ?>
            <div class="empty-state">
              <div class="empty-icon">👥</div>
              <h3>Пользователей пока нет</h3>
            </div>
          <?php else: ?>
            <?php foreach($activeUsers as $user): ?>
              <div class="user-card">
                <div class="user-avatar">👤</div>
                <div class="user-info">
                  <div class="user-name"><?= htmlspecialchars($user['fio']) ?></div>
                  <div class="user-login">@<?= htmlspecialchars($user['login']) ?></div>
                  <div class="user-stats">Заявок: <?= $user['application_count'] ?></div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <script>
    function updateStatus(applicationId, status) {
      const statusText = {
        'pending': 'в ожидание',
        'approved': 'одобрено', 
        'rejected': 'отклонено'
      };

      if(confirm(`Вы уверены, что хотите изменить статус заявки на "${statusText[status]}"?`)) {
        fetch('actions/update_status.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: `application_id=${applicationId}&status=${status}`
        })
        .then(response => response.json())
        .then(data => {
          if(data.success) {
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
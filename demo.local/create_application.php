<?php session_start();
require_once __DIR__ . '/actions/funcs.php';
checkUser(); // Только для пользователей  
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>ФитнесЗоне — Создание заявки</title>
    <link rel="stylesheet" href="/css/forms.css?dev=<?= time() ?>">
</head>

<body>
    <div class="application-container">
        <a href="/profile.php" class="back-link">← Назад к профилю</a>
        <h2>Создание заявки на тренировку</h2>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="success">
                <strong>✓ Успех!</strong> <?= htmlspecialchars($_SESSION['success']) ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['application_errors'])): ?>
            <div class="error-messages">
                <?php foreach ($_SESSION['application_errors'] as $error): ?>
                    <div class="error">
                        <strong>⚠ Ошибка:</strong> <?= htmlspecialchars($error) ?>
                    </div>
                <?php endforeach; ?>
                <?php unset($_SESSION['application_errors']); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="/actions/create_application.php">
            <div class="form-group">
                <label for="training_type">Тип тренировки</label>
                <select id="training_type" name="training_type" required>
                    <option value="">Выберите тип тренировки</option>
                    <option value="yoga" <?= isset($_POST['training_type']) && $_POST['training_type'] == 'yoga' ? 'selected' : '' ?>>Йога</option>
                    <option value="cardio" <?= isset($_POST['training_type']) && $_POST['training_type'] == 'cardio' ? 'selected' : '' ?>>Кардио</option>
                    <option value="strength" <?= isset($_POST['training_type']) && $_POST['training_type'] == 'strength' ? 'selected' : '' ?>>Силовая тренировка</option>
                    <option value="crossfit" <?= isset($_POST['training_type']) && $_POST['training_type'] == 'crossfit' ? 'selected' : '' ?>>Кроссфит</option>
                    <option value="pilates" <?= isset($_POST['training_type']) && $_POST['training_type'] == 'pilates' ? 'selected' : '' ?>>Пилатес</option>
                    <option value="dance" <?= isset($_POST['training_type']) && $_POST['training_type'] == 'dance' ? 'selected' : '' ?>>Танцы</option>
                </select>
            </div>

            <div class="form-group">
                <label for="training_date">Дата тренировки</label>
                <div class="date-input-wrapper">
                    <input type="date" id="training_date" name="training_date"
                        min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                        value="<?= htmlspecialchars($_POST['training_date'] ?? '') ?>"
                        required>
                </div>
                <div class="input-hint">Минимальная дата: завтра (<?= date('d.m.Y', strtotime('+1 day')) ?>)</div>
            </div>

            <div class="form-group">
                <label for="start_time">Время начала</label>
                <select id="start_time" name="start_time" required>
                    <option value="">Выберите время</option>
                    <option value="07:00" <?= isset($_POST['start_time']) && $_POST['start_time'] == '07:00' ? 'selected' : '' ?>>07:00</option>
                    <option value="08:00" <?= isset($_POST['start_time']) && $_POST['start_time'] == '08:00' ? 'selected' : '' ?>>08:00</option>
                    <option value="09:00" <?= isset($_POST['start_time']) && $_POST['start_time'] == '09:00' ? 'selected' : '' ?>>09:00</option>
                    <option value="10:00" <?= isset($_POST['start_time']) && $_POST['start_time'] == '10:00' ? 'selected' : '' ?>>10:00</option>
                    <option value="16:00" <?= isset($_POST['start_time']) && $_POST['start_time'] == '16:00' ? 'selected' : '' ?>>16:00</option>
                    <option value="17:00" <?= isset($_POST['start_time']) && $_POST['start_time'] == '17:00' ? 'selected' : '' ?>>17:00</option>
                    <option value="18:00" <?= isset($_POST['start_time']) && $_POST['start_time'] == '18:00' ? 'selected' : '' ?>>18:00</option>
                    <option value="19:00" <?= isset($_POST['start_time']) && $_POST['start_time'] == '19:00' ? 'selected' : '' ?>>19:00</option>
                    <option value="20:00" <?= isset($_POST['start_time']) && $_POST['start_time'] == '20:00' ? 'selected' : '' ?>>20:00</option>
                </select>
            </div>

            <div class="form-group">
                <label for="payment_method">Способ оплаты</label>
                <select id="payment_method" name="payment_method" required>
                    <option value="">Выберите способ оплаты</option>
                    <option value="cash" <?= isset($_POST['payment_method']) && $_POST['payment_method'] == 'cash' ? 'selected' : '' ?>>Наличными в зале</option>
                    <option value="card_online" <?= isset($_POST['payment_method']) && $_POST['payment_method'] == 'card_online' ? 'selected' : '' ?>>Картой онлайн</option>
                    <option value="card_gym" <?= isset($_POST['payment_method']) && $_POST['payment_method'] == 'card_gym' ? 'selected' : '' ?>>Картой в зале</option>
                </select>
            </div>

            <button type="submit">Подать заявку</button>
        </form>
    </div>
</body>

</html>
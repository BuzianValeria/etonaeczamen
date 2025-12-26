<?php
// naeczamen/index.php
session_start();

// Если не авторизован - на страницу входа
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Главная - Больница</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Областная клиническая больница</h1>
            <p>Вы вошли как: <strong><?php echo $role; ?></strong></p>
        </header>
        
        <div class="menu">
            <a href="index.php">Главная</a>
            <a href="registry.php">Регистратура</a>
            <a href="doctor.php">Врач</a>
            <a href="login.php">Выход</a>
        </div>
        
        <h2>Добро пожаловать!</h2>
        <p>Это учебная информационная система больницы.</p>
        
        <!-- Панель быстрого доступа по ролям -->
        <div style="margin: 30px 0; padding: 20px; background: #f8f9fa; border-radius: 5px;">
            <h3>Ваши возможности:</h3>
            <?php if ($role === 'registry'): ?>
                <ul>
                    <li>Регистрация новых пациентов</li>
                    <li>Запись на прием к врачу</li>
                    <li>Просмотр списка пациентов</li>
                </ul>
            <?php elseif ($role === 'doctor'): ?>
                <ul>
                    <li>Прием пациентов</li>
                    <li>Постановка диагноза</li>
                    <li>Назначение лечения</li>
                </ul>
            <?php else: ?>
                <ul>
                    <li>Полный доступ ко всем функциям</li>
                    <li>Просмотр статистики</li>
                    <li>Управление системой</li>
                </ul>
            <?php endif; ?>
        </div>
        
        <!-- Пример данных -->
        <h3>Статистика (пример):</h3>
        <table>
            <tr>
                <th>Показатель</th>
                <th>Значение</th>
            </tr>
            <tr>
                <td>Пациентов сегодня</td>
                <td>12</td>
            </tr>
            <tr>
                <td>Врачей на смене</td>
                <td>5</td>
            </tr>
            <tr>
                <td>Свободных коек</td>
                <td>8</td>
            </tr>
        </table>
        
        <div class="footer">
            Учебная система | Данные хранятся в сессии
        </div>
    </div>
</body>
</html>
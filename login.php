<?php
// naeczamen/login.php
session_start();

// Простой вход - любой пароль подходит
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    
    // Сохраняем роль
    $_SESSION['user'] = $login;
    $_SESSION['role'] = $login; // admin, doctor, registry
    
    // Перенаправляем на главную
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Вход - Больница</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Областная клиническая больница</h1>
        <h2>Вход в систему</h2>
        
        <form method="POST" style="max-width: 300px;">
            <div class="form-group">
                <label>Ваша роль:</label>
                <select name="login" required>
                    <option value="admin">Администратор</option>
                    <option value="registry">Регистратор</option>
                    <option value="doctor">Врач</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Пароль (любой):</label>
                <input type="password" name="password" value="123" required>
            </div>
            
            <button type="submit">Войти</button>
        </form>
        
        <div style="margin-top: 20px; color: #666;">
            <p><strong>Просто выберите роль и нажмите "Войти"</strong></p>
            <p>Все данные хранятся в сессии и исчезнут после закрытия браузера</p>
        </div>
    </div>
</body>
</html>
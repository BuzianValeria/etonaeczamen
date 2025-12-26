<?php
// naeczamen/registry.php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// Имитация данных в сессии
if (!isset($_SESSION['patients'])) {
    $_SESSION['patients'] = [
        ['id' => 1, 'name' => 'Иванов Иван', 'birth' => '1985-05-15', 'phone' => '+7 999 123-45-67'],
        ['id' => 2, 'name' => 'Петрова Анна', 'birth' => '1990-08-22', 'phone' => '+7 999 234-56-78']
    ];
}

if (!isset($_SESSION['appointments'])) {
    $_SESSION['appointments'] = [
        ['id' => 1, 'patient_id' => 1, 'doctor' => 'Петров П.П.', 'date' => date('Y-m-d'), 'time' => '10:00', 'status' => 'ожидает']
    ];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Регистратура - Больница</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Регистратура больницы</h1>
            <p>Вы вошли как: <strong><?php echo $_SESSION['role']; ?></strong></p>
        </header>
        
        <div class="menu">
            <a href="index.php">Главная</a>
            <a href="registry.php">Регистратура</a>
            <a href="doctor.php">Врач</a>
            <a href="login.php">Выход</a>
        </div>
        
        <?php
        // Добавление пациента
        if (isset($_POST['add_patient'])) {
            $newPatient = [
                'id' => count($_SESSION['patients']) + 1,
                'name' => $_POST['name'],
                'birth' => $_POST['birth'],
                'phone' => $_POST['phone']
            ];
            $_SESSION['patients'][] = $newPatient;
            echo '<div class="alert">Пациент добавлен! ID: ' . $newPatient['id'] . '</div>';
        }
        
        // Добавление записи
        if (isset($_POST['add_appointment'])) {
            $newApp = [
                'id' => count($_SESSION['appointments']) + 1,
                'patient_id' => $_POST['patient_id'],
                'doctor' => $_POST['doctor'],
                'date' => $_POST['date'],
                'time' => $_POST['time'],
                'status' => 'ожидает'
            ];
            $_SESSION['appointments'][] = $newApp;
            echo '<div class="alert">Запись создана!</div>';
        }
        ?>
        
        <!-- Два столбца -->
        <div style="display: flex; gap: 30px; margin: 20px 0;">
            <!-- Левая колонка: Добавить пациента -->
            <div style="flex: 1;">
                <h2>Добавить пациента</h2>
                <form method="POST">
                    <input type="hidden" name="add_patient" value="1">
                    
                    <div class="form-group">
                        <label>ФИО:</label>
                        <input type="text" name="name" required placeholder="Иванов Иван Иванович">
                    </div>
                    
                    <div class="form-group">
                        <label>Дата рождения:</label>
                        <input type="date" name="birth" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Телефон:</label>
                        <input type="text" name="phone" required placeholder="+7 999 123-45-67">
                    </div>
                    
                    <button type="submit">Добавить</button>
                </form>
            </div>
            
            <!-- Правая колонка: Запись на прием -->
            <div style="flex: 1;">
                <h2>Запись на прием</h2>
                <form method="POST">
                    <input type="hidden" name="add_appointment" value="1">
                    
                    <div class="form-group">
                        <label>Пациент:</label>
                        <select name="patient_id" required>
                            <option value="">-- Выберите --</option>
                            <?php foreach ($_SESSION['patients'] as $p): ?>
                            <option value="<?php echo $p['id']; ?>">
                                <?php echo $p['name']; ?> (ID: <?php echo $p['id']; ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Врач:</label>
                        <select name="doctor" required>
                            <option value="Петров П.П. - Терапевт">Петров П.П. - Терапевт</option>
                            <option value="Сидоров С.С. - Хирург">Сидоров С.С. - Хирург</option>
                            <option value="Иванова И.И. - Педиатр">Иванова И.И. - Педиатр</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Дата:</label>
                        <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Время:</label>
                        <select name="time" required>
                            <option value="09:00">09:00</option>
                            <option value="10:00">10:00</option>
                            <option value="11:00">11:00</option>
                            <option value="14:00">14:00</option>
                        </select>
                    </div>
                    
                    <button type="submit">Создать запись</button>
                </form>
            </div>
        </div>
        
        <!-- Списки -->
        <div style="display: flex; gap: 30px; margin-top: 40px;">
            <div style="flex: 1;">
                <h3>Пациенты (<?php echo count($_SESSION['patients']); ?>)</h3>
                <table>
                    <tr><th>ID</th><th>ФИО</th><th>Телефон</th></tr>
                    <?php foreach ($_SESSION['patients'] as $p): ?>
                    <tr>
                        <td><?php echo $p['id']; ?></td>
                        <td><?php echo $p['name']; ?></td>
                        <td><?php echo $p['phone']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
            
            <div style="flex: 1;">
                <h3>Записи на сегодня</h3>
                <table>
                    <tr><th>Время</th><th>Пациент</th><th>Статус</th></tr>
                    <?php 
                    $today = date('Y-m-d');
                    foreach ($_SESSION['appointments'] as $a): 
                        if ($a['date'] == $today):
                            // Находим имя пациента
                            $patientName = '';
                            foreach ($_SESSION['patients'] as $p) {
                                if ($p['id'] == $a['patient_id']) {
                                    $patientName = $p['name'];
                                    break;
                                }
                            }
                    ?>
                    <tr>
                        <td><?php echo $a['time']; ?></td>
                        <td><?php echo $patientName; ?></td>
                        <td><?php echo $a['status']; ?></td>
                    </tr>
                    <?php endif; endforeach; ?>
                </table>
            </div>
        </div>
        
        <div class="footer">
            Регистратура | Всего пациентов: <?php echo count($_SESSION['patients']); ?>
        </div>
    </div>
</body>
</html>
<?php
// naeczamen/doctor.php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// Данные из регистратуры
if (!isset($_SESSION['patients'])) {
    $_SESSION['patients'] = [];
}

if (!isset($_SESSION['appointments'])) {
    $_SESSION['appointments'] = [];
}

// Добавление диагноза
if (isset($_POST['save_diagnosis'])) {
    $appId = $_POST['appointment_id'];
    foreach ($_SESSION['appointments'] as &$app) {
        if ($app['id'] == $appId) {
            $app['diagnosis'] = $_POST['diagnosis'];
            $app['prescription'] = $_POST['prescription'];
            $app['status'] = 'завершен';
            break;
        }
    }
    echo '<div class="alert">Прием завершен!</div>';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Врач - Больница</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Кабинет врача</h1>
            <p>Врач: <strong>Петров П.П.</strong> | Специальность: Терапевт</p>
        </header>
        
        <div class="menu">
            <a href="index.php">Главная</a>
            <a href="registry.php">Регистратура</a>
            <a href="doctor.php">Врач</a>
            <a href="login.php">Выход</a>
        </div>
        
        <h2>Пациенты на сегодня</h2>
        
        <?php
        $today = date('Y-m-d');
        $hasPatients = false;
        
        foreach ($_SESSION['appointments'] as $app) {
            if ($app['date'] == $today && $app['status'] != 'завершен') {
                $hasPatients = true;
                break;
            }
        }
        
        if (!$hasPatients) {
            echo '<p>На сегодня пациентов нет.</p>';
        }
        ?>
        
        <!-- Список ожидающих -->
        <table>
            <tr>
                <th>Время</th>
                <th>Пациент</th>
                <th>Жалобы</th>
                <th>Действие</th>
            </tr>
            <?php
            foreach ($_SESSION['appointments'] as $app):
                if ($app['date'] == $today && $app['status'] != 'завершен'):
                    // Находим пациента
                    $patientName = 'Неизвестно';
                    foreach ($_SESSION['patients'] as $p) {
                        if ($p['id'] == $app['patient_id']) {
                            $patientName = $p['name'];
                            break;
                        }
                    }
            ?>
            <tr>
                <td><?php echo $app['time']; ?></td>
                <td><?php echo $patientName; ?></td>
                <td>Головная боль, температура</td>
                <td>
                    <button onclick="showForm(<?php echo $app['id']; ?>, '<?php echo $patientName; ?>')">
                        Принять пациента
                    </button>
                </td>
            </tr>
            <?php endif; endforeach; ?>
        </table>
        
        <!-- Форма для приема (скрыта сначала) -->
        <div id="diagnosisForm" style="display: none; margin-top: 30px; padding: 20px; background: #f9f9f9; border-radius: 5px;">
            <h3>Ведение приема</h3>
            <form method="POST">
                <input type="hidden" name="save_diagnosis" value="1">
                <input type="hidden" name="appointment_id" id="appointment_id">
                
                <div class="form-group">
                    <label>Пациент:</label>
                    <input type="text" id="patient_name" readonly>
                </div>
                
                <div class="form-group">
                    <label>Диагноз:</label>
                    <select name="diagnosis" required>
                        <option value="">-- Выберите диагноз --</option>
                        <option value="ОРВИ">ОРВИ</option>
                        <option value="Грипп">Грипп</option>
                        <option value="Гипертония">Гипертония</option>
                        <option value="Гастрит">Гастрит</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Назначения:</label>
                    <textarea name="prescription" rows="3" placeholder="Рекомендации по лечению..."></textarea>
                </div>
                
                <button type="submit">Завершить прием</button>
                <button type="button" onclick="hideForm()" style="background: #95a5a6;">Отмена</button>
            </form>
        </div>
        
        <!-- История приемов -->
        <h2 style="margin-top: 40px;">Завершенные приемы</h2>
        <table>
            <tr>
                <th>Дата</th>
                <th>Пациент</th>
                <th>Диагноз</th>
            </tr>
            <?php
            foreach ($_SESSION['appointments'] as $app):
                if ($app['status'] == 'завершен'):
                    $patientName = 'Неизвестно';
                    foreach ($_SESSION['patients'] as $p) {
                        if ($p['id'] == $app['patient_id']) {
                            $patientName = $p['name'];
                            break;
                        }
                    }
            ?>
            <tr>
                <td><?php echo $app['date']; ?></td>
                <td><?php echo $patientName; ?></td>
                <td><?php echo $app['diagnosis'] ?? '—'; ?></td>
            </tr>
            <?php endif; endforeach; ?>
        </table>
        
        <div class="footer">
            Кабинет врача | <?php echo date('d.m.Y'); ?>
        </div>
    </div>
    
    <script>
    function showForm(appId, patientName) {
        document.getElementById('appointment_id').value = appId;
        document.getElementById('patient_name').value = patientName;
        document.getElementById('diagnosisForm').style.display = 'block';
    }
    
    function hideForm() {
        document.getElementById('diagnosisForm').style.display = 'none';
    }
    </script>
</body>
</html>
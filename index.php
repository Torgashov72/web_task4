<?php
header('Content-Type: text/html; charset=UTF-8');

// Массивы для сообщений, ошибок и значений
$messages = [];
$errors = [];
$values = [];

// ========== ОБРАБОТКА GET-ЗАПРОСА ==========
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Проверяем куку об успешном сохранении
    if (!empty($_COOKIE['save'])) {
        setcookie('save', '', 100000); // Удаляем куку
        $messages[] = '<div class="success">Спасибо, результаты сохранены!</div>';
    }
    
    // Проверяем куки с ошибками для каждого поля
    $fields = ['fio', 'phone', 'email', 'birthdate', 'gender', 'languages', 'biography', 'contract'];
    foreach ($fields as $field) {
        $errors[$field] = !empty($_COOKIE[$field . '_error']);
        if ($errors[$field]) {
            setcookie($field . '_error', '', 100000); // Удаляем куку ошибки
        }
    }
    
    // Получаем ранее введённые значения из кук
    $values['fio'] = $_COOKIE['fio_value'] ?? '';
    $values['phone'] = $_COOKIE['phone_value'] ?? '';
    $values['email'] = $_COOKIE['email_value'] ?? '';
    $values['birthdate'] = $_COOKIE['birthdate_value'] ?? '';
    $values['gender'] = $_COOKIE['gender_value'] ?? '';
    $values['languages'] = isset($_COOKIE['languages_value']) ? json_decode($_COOKIE['languages_value'], true) : [];
    $values['biography'] = $_COOKIE['biography_value'] ?? '';
    $values['contract'] = !empty($_COOKIE['contract_value']);
    
    // Очищаем куки значений после использования
    foreach ($fields as $field) {
        if ($field == 'languages') {
            setcookie('languages_value', '', 100000);
        } else {
            setcookie($field . '_value', '', 100000);
        }
    }
    
    // Включаем форму
    include('form.php');
    exit();
}

// ========== ОБРАБОТКА POST-ЗАПРОСА ==========
else {
    $has_errors = false;
    
    // ----- 1. ФИО -----
    if (empty($_POST['fio'])) {
        setcookie('fio_error', '1', time() + 3600);
        setcookie('fio_value', $_POST['fio'] ?? '', time() + 3600);
        $has_errors = true;
    } elseif (!preg_match('/^[а-яА-ЯёЁa-zA-Z\s]{2,150}$/u', $_POST['fio'])) {
        setcookie('fio_error', '1', time() + 3600);
        setcookie('fio_value', $_POST['fio'], time() + 3600);
        $has_errors = true;
    } else {
        setcookie('fio_error', '', 100000);
        setcookie('fio_value', $_POST['fio'], time() + 31536000); // 1 год
    }
    
    // ----- 2. Телефон -----
    if (empty($_POST['phone'])) {
        setcookie('phone_error', '1', time() + 3600);
        setcookie('phone_value', $_POST['phone'] ?? '', time() + 3600);
        $has_errors = true;
    } elseif (!preg_match('/^[\d\+\-\(\)\s]{10,20}$/', $_POST['phone'])) {
        setcookie('phone_error', '1', time() + 3600);
        setcookie('phone_value', $_POST['phone'], time() + 3600);
        $has_errors = true;
    } else {
        setcookie('phone_error', '', 100000);
        setcookie('phone_value', $_POST['phone'], time() + 31536000);
    }
    
    // ----- 3. E-mail -----
    if (empty($_POST['email'])) {
        setcookie('email_error', '1', time() + 3600);
        setcookie('email_value', $_POST['email'] ?? '', time() + 3600);
        $has_errors = true;
    } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        setcookie('email_error', '1', time() + 3600);
        setcookie('email_value', $_POST['email'], time() + 3600);
        $has_errors = true;
    } else {
        setcookie('email_error', '', 100000);
        setcookie('email_value', $_POST['email'], time() + 31536000);
    }
    
    // ----- 4. Дата рождения -----
    if (empty($_POST['birthdate'])) {
        setcookie('birthdate_error', '1', time() + 3600);
        setcookie('birthdate_value', $_POST['birthdate'] ?? '', time() + 3600);
        $has_errors = true;
    } else {
        $date = DateTime::createFromFormat('Y-m-d', $_POST['birthdate']);
        if (!$date || $date->format('Y-m-d') !== $_POST['birthdate']) {
            setcookie('birthdate_error', '1', time() + 3600);
            setcookie('birthdate_value', $_POST['birthdate'], time() + 3600);
            $has_errors = true;
        } else {
            setcookie('birthdate_error', '', 100000);
            setcookie('birthdate_value', $_POST['birthdate'], time() + 31536000);
        }
    }
    
    // ----- 5. Пол -----
    if (empty($_POST['gender']) || !in_array($_POST['gender'], ['male', 'female'])) {
        setcookie('gender_error', '1', time() + 3600);
        setcookie('gender_value', $_POST['gender'] ?? '', time() + 3600);
        $has_errors = true;
    } else {
        setcookie('gender_error', '', 100000);
        setcookie('gender_value', $_POST['gender'], time() + 31536000);
    }
    
    // ----- 6. Языки программирования -----
    if (empty($_POST['languages']) || !is_array($_POST['languages'])) {
        setcookie('languages_error', '1', time() + 3600);
        setcookie('languages_value', json_encode([]), time() + 3600);
        $has_errors = true;
    } else {
        $valid = true;
        foreach ($_POST['languages'] as $lang_id) {
            if (!is_numeric($lang_id) || $lang_id < 1 || $lang_id > 12) {
                $valid = false;
                break;
            }
        }
        if (!$valid) {
            setcookie('languages_error', '1', time() + 3600);
            setcookie('languages_value', json_encode($_POST['languages']), time() + 3600);
            $has_errors = true;
        } else {
            setcookie('languages_error', '', 100000);
            setcookie('languages_value', json_encode($_POST['languages']), time() + 31536000);
        }
    }
    
    // ----- 7. Биография -----
    if (empty($_POST['biography'])) {
        setcookie('biography_error', '1', time() + 3600);
        setcookie('biography_value', $_POST['biography'] ?? '', time() + 3600);
        $has_errors = true;
    } elseif (strlen($_POST['biography']) < 10) {
        setcookie('biography_error', '1', time() + 3600);
        setcookie('biography_value', $_POST['biography'], time() + 3600);
        $has_errors = true;
    } else {
        setcookie('biography_error', '', 100000);
        setcookie('biography_value', $_POST['biography'], time() + 31536000);
    }
    
    // ----- 8. Чекбокс -----
    if (empty($_POST['contract'])) {
        setcookie('contract_error', '1', time() + 3600);
        setcookie('contract_value', '', time() + 3600);
        $has_errors = true;
    } else {
        setcookie('contract_error', '', 100000);
        setcookie('contract_value', '1', time() + 31536000);
    }
    
    // ----- 9. Кнопка (всегда отправляется) -----
    // Не требует валидации
    
    // ========== ПЕРЕНАПРАВЛЕНИЕ ==========
    if ($has_errors) {
        header('Location: index.php');
        exit();
    }
    
    // ========== СОХРАНЕНИЕ В БД ==========
    try {
        $db = new PDO(
            'mysql:host=localhost;dbname=u82364;charset=utf8mb4',
            'u82364',
            '2807705',
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
        
        $stmt = $db->prepare("
            INSERT INTO applications (fio, phone, email, birthdate, gender, biography, contract_agreed)
            VALUES (:fio, :phone, :email, :birthdate, :gender, :biography, :contract)
        ");
        
        $stmt->execute([
            ':fio' => $_POST['fio'],
            ':phone' => $_POST['phone'],
            ':email' => $_POST['email'],
            ':birthdate' => $_POST['birthdate'],
            ':gender' => $_POST['gender'],
            ':biography' => $_POST['biography'],
            ':contract' => 1
        ]);
        
        $application_id = $db->lastInsertId();
        
        $stmt_lang = $db->prepare("
            INSERT INTO application_languages (application_id, language_id)
            VALUES (:app_id, :lang_id)
        ");
        
        foreach ($_POST['languages'] as $lang_id) {
            $stmt_lang->execute([
                ':app_id' => $application_id,
                ':lang_id' => $lang_id
            ]);
        }
        
        setcookie('save', '1', time() + 3600);
        header('Location: index.php');
        exit();
        
    } catch (PDOException $e) {
        $messages[] = '<div class="error">Ошибка базы данных: ' . htmlspecialchars($e->getMessage()) . '</div>';
        include('form.php');
    }
}
?>
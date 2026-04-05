<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Форма заявки</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 700px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        h1 { text-align: center; color: #2c3e50; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #34495e; font-weight: 600; }
        input[type="text"], input[type="tel"], input[type="email"], input[type="date"], textarea, select {
            width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 16px;
        }
        input:focus, textarea:focus, select:focus { outline: none; border-color: #667eea; }
        input.error, textarea.error, select.error { border-color: #e74c3c; background: #fee; }
        textarea { min-height: 120px; resize: vertical; }
        .radio-group { display: flex; gap: 20px; }
        .radio-group label { display: flex; align-items: center; gap: 8px; font-weight: normal; }
        .checkbox-group { display: flex; align-items: center; gap: 10px; }
        .checkbox-group label { font-weight: normal; }
        select[multiple] { min-height: 150px; }
        button {
            width: 100%; padding: 15px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white; border: none; border-radius: 8px; font-size: 18px; cursor: pointer;
        }
        button:hover { opacity: 0.9; }
        .error-message { color: #e74c3c; font-size: 14px; margin-top: 5px; }
        .success { background: #efe; border: 1px solid #cfc; color: #060; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .error { background: #fee; border: 1px solid #fcc; color: #c00; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .required { color: #e74c3c; }
        .hint { font-size: 12px; color: #7f8c8d; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Форма заявки</h1>
        
        <?php foreach ($messages as $message): ?>
            <?php echo $message; ?>
        <?php endforeach; ?>
        
        <form action="index.php" method="POST">
            <!-- 1. ФИО -->
            <div class="form-group">
                <label>ФИО <span class="required">*</span></label>
                <input type="text" name="fio" value="<?php echo htmlspecialchars($values['fio']); ?>" class="<?php echo $errors['fio'] ? 'error' : ''; ?>" required/>
                <?php if ($errors['fio']): ?>
                    <div class="error-message">Допустимы только буквы и пробелы (2-150 символов)</div>
                <?php endif; ?>
            </div>
            
            <!-- 2. Телефон -->
            <div class="form-group">
                <label>Телефон <span class="required">*</span></label>
                <input type="tel" name="phone" value="<?php echo htmlspecialchars($values['phone']); ?>" class="<?php echo $errors['phone'] ? 'error' : ''; ?>" required/>
                <?php if ($errors['phone']): ?>
                    <div class="error-message">Допустимы цифры, +, -, скобки, пробелы (10-20 символов)</div>
                <?php endif; ?>
            </div>
            
            <!-- 3. E-mail -->
            <div class="form-group">
                <label>E-mail <span class="required">*</span></label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($values['email']); ?>" class="<?php echo $errors['email'] ? 'error' : ''; ?>" required/>
                <?php if ($errors['email']): ?>
                    <div class="error-message">Введите корректный e-mail (пример: user@example.com)</div>
                <?php endif; ?>
            </div>
            
            <!-- 4. Дата рождения -->
            <div class="form-group">
                <label>Дата рождения <span class="required">*</span></label>
                <input type="date" name="birthdate" value="<?php echo htmlspecialchars($values['birthdate']); ?>" class="<?php echo $errors['birthdate'] ? 'error' : ''; ?>" required/>
                <?php if ($errors['birthdate']): ?>
                    <div class="error-message">Введите корректную дату в формате ГГГГ-ММ-ДД</div>
                <?php endif; ?>
            </div>
            
            <!-- 5. Пол -->
            <div class="form-group">
                <label>Пол <span class="required">*</span></label>
                <div class="radio-group">
                    <label>
                        <input type="radio" name="gender" value="male" <?php echo $values['gender'] == 'male' ? 'checked' : ''; ?> class="<?php echo $errors['gender'] ? 'error' : ''; ?>" required/> Мужской
                    </label>
                    <label>
                        <input type="radio" name="gender" value="female" <?php echo $values['gender'] == 'female' ? 'checked' : ''; ?> class="<?php echo $errors['gender'] ? 'error' : ''; ?>"/> Женский
                    </label>
                </div>
                <?php if ($errors['gender']): ?>
                    <div class="error-message">Выберите пол</div>
                <?php endif; ?>
            </div>
            
            <!-- 6. Языки программирования -->
            <div class="form-group">
                <label>Любимые языки программирования <span class="required">*</span></label>
                <select name="languages[]" multiple="multiple" class="<?php echo $errors['languages'] ? 'error' : ''; ?>" required>
                    <option value="1" <?php echo in_array(1, $values['languages']) ? 'selected' : ''; ?>>Pascal</option>
                    <option value="2" <?php echo in_array(2, $values['languages']) ? 'selected' : ''; ?>>C</option>
                    <option value="3" <?php echo in_array(3, $values['languages']) ? 'selected' : ''; ?>>C++</option>
                    <option value="4" <?php echo in_array(4, $values['languages']) ? 'selected' : ''; ?>>JavaScript</option>
                    <option value="5" <?php echo in_array(5, $values['languages']) ? 'selected' : ''; ?>>PHP</option>
                    <option value="6" <?php echo in_array(6, $values['languages']) ? 'selected' : ''; ?>>Python</option>
                    <option value="7" <?php echo in_array(7, $values['languages']) ? 'selected' : ''; ?>>Java</option>
                    <option value="8" <?php echo in_array(8, $values['languages']) ? 'selected' : ''; ?>>Haskell</option>
                    <option value="9" <?php echo in_array(9, $values['languages']) ? 'selected' : ''; ?>>Clojure</option>
                    <option value="10" <?php echo in_array(10, $values['languages']) ? 'selected' : ''; ?>>Prolog</option>
                    <option value="11" <?php echo in_array(11, $values['languages']) ? 'selected' : ''; ?>>Scala</option>
                    <option value="12" <?php echo in_array(12, $values['languages']) ? 'selected' : ''; ?>>Go</option>
                </select>
                <div class="hint">Зажмите Ctrl для выбора нескольких языков</div>
                <?php if ($errors['languages']): ?>
                    <div class="error-message">Выберите хотя бы один язык программирования</div>
                <?php endif; ?>
            </div>
            
            <!-- 7. Биография -->
            <div class="form-group">
                <label>Биография <span class="required">*</span></label>
                <textarea name="biography" class="<?php echo $errors['biography'] ? 'error' : ''; ?>" required><?php echo htmlspecialchars($values['biography']); ?></textarea>
                <?php if ($errors['biography']): ?>
                    <div class="error-message">Биография должна быть не менее 10 символов</div>
                <?php endif; ?>
            </div>
            
            <!-- 8. Чекбокс -->
            <div class="form-group">
                <div class="checkbox-group">
                    <input type="checkbox" name="contract" value="1" <?php echo $values['contract'] ? 'checked' : ''; ?> class="<?php echo $errors['contract'] ? 'error' : ''; ?>" required/>
                    <label>С контрактом ознакомлен(а) <span class="required">*</span></label>
                </div>
                <?php if ($errors['contract']): ?>
                    <div class="error-message">Вы должны ознакомиться с контрактом</div>
                <?php endif; ?>
            </div>
            
            <!-- 9. Кнопка -->
            <button type="submit" name="submit">Сохранить</button>
        </form>
    </div>
</body>
</html>
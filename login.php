<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #ffe8d6, #ffd7ba);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(255, 107, 107, 0.1);
            width: 100%;
            max-width: 450px;
        }

        h1 {
            color: #d00000;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #e85d04;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #ffba08;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        input:focus {
            outline: none;
            border-color: #e85d04;
            box-shadow: 0 0 0 3px rgba(232, 93, 4, 0.1);
        }

        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #e85d04, #d00000);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(232, 93, 4, 0.3);
        }

        .message {
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
        }

        .error {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
        }

        .success {
            background: #e8f5e8;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }

        .profile {
            text-align: center;
            padding: 20px;
        }

        .profile h2 {
            color: #e85d04;
            margin-bottom: 15px;
        }

        .profile-info {
            background: #fff3e0;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .profile-info p {
            margin: 8px 0;
            color: #e65100;
        }

        .link {
            color: #e85d04;
            text-decoration: none;
            font-weight: 500;
            display: block;
            text-align: center;
            margin-top: 15px;
        }

        .link:hover {
            text-decoration: underline;
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #ffba08;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = htmlspecialchars(trim($_POST['username']));
            $password = $_POST['password'];
            
            $errors = [];
            
            if (empty($username)) {
                $errors[] = "Имя пользователя обязательно для заполнения";
            }
            
            if (empty($password)) {
                $errors[] = "Пароль обязателен для заполнения";
            }
            
            if (empty($errors)) {
                // В реальном приложении здесь была бы проверка в базе данных
                // Для демонстрации считаем авторизацию успешной
                echo '<div class="message success">Авторизация успешна!</div>';
                echo '<div class="profile">';
                echo '<h2>Добро пожаловать!</h2>';
                echo '<div class="profile-info">';
                echo '<p><strong>Имя пользователя:</strong> ' . $username . '</p>';
                echo '<p><strong>Статус:</strong> Авторизован</p>';
                echo '<p><strong>Последний вход:</strong> ' . date('d.m.Y H:i') . '</p>';
                echo '</div>';
                echo '</div>';
            } else {
                foreach ($errors as $error) {
                    echo '<div class="message error">' . htmlspecialchars($error) . '</div>';
                }
            }
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !empty($errors)) {
        ?>
        <h1>Авторизация</h1>
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Имя пользователя</label>
                <input type="text" id="username" name="username" required 
                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit">Войти</button>
        </form>

        <div class="register-link">
            <p>Еще нет аккаунта? <a href="registration.html" class="link">Зарегистрироваться</a></p>
        </div>
        <?php } ?>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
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
            background: #f3e5f5;
            color: #7b1fa2;
            border: 1px solid #e1bee7;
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
        }

        .link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = htmlspecialchars(trim($_POST['username']));
            $email = htmlspecialchars(trim($_POST['email']));
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            
            $errors = [];
            
            if (empty($username)) {
                $errors[] = "Имя пользователя обязательно для заполнения";
            }
            
            if (empty($email)) {
                $errors[] = "Email обязателен для заполнения";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Некорректный формат email";
            }
            
            if (strlen($password) < 6) {
                $errors[] = "Пароль должен содержать минимум 6 символов";
            }
            
            if ($password !== $confirm_password) {
                $errors[] = "Пароли не совпадают";
            }
            
            if (empty($errors)) {
                echo '<div class="profile">';
                echo '<h2>Регистрация успешна!</h2>';
                echo '<div class="profile-info">';
                echo '<p><strong>Имя пользователя:</strong> ' . $username . '</p>';
                echo '<p><strong>Email:</strong> ' . $email . '</p>';
                echo '</div>';
                echo '<p><a href="#" class="link">Перейти к авторизации</a></p>';
                echo '</div>';
            } else {
                foreach ($errors as $error) {
                    echo '<div class="message error">' . htmlspecialchars($error) . '</div>';
                }
            }
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !empty($errors)) {
        ?>
        <h1>Регистрация</h1>
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Имя пользователя</label>
                <input type="text" id="username" name="username" required 
                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required 
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" required minlength="6">
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Подтверждение пароля</label>
                <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
            </div>
            
            <button type="submit">Зарегистрироваться</button>
        </form>
        <?php } ?>
    </div>
</body>
</html>
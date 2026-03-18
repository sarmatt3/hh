<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/auth.css">
    <title>Авторизация</title>
</head>
<body class="auth-body">
    <form id="auth">
        <div class="entry">
            <label for="login">Логин (email/телефон)</label>
            <input type="text" name="login" id="login">
        </div>

        <div class="entry">
            <label for="pass">Пароль</label>
            <input type="password" name="pass" id="pass">
        </div>
        <button id="auth-btn">Войти</button>
    </form>
</body>
</html>
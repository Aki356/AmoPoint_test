<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Вход в статистику</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 380px;
            background: #fff;
            padding: 32px;
            border-radius: 18px;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.08);
        }

        h1 {
            margin: 0 0 24px;
            font-size: 28px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
        }

        input {
            width: 100%;
            box-sizing: border-box;
            padding: 12px 14px;
            margin-bottom: 18px;
            border: 1px solid #d0d7de;
            border-radius: 10px;
            font-size: 16px;
        }

        button {
            width: 100%;
            padding: 13px 16px;
            border: 0;
            border-radius: 10px;
            background: #111827;
            color: white;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
        }

        .error {
            margin-bottom: 16px;
            color: #b42318;
            background: #fee4e2;
            padding: 10px 12px;
            border-radius: 10px;
        }

        .hint {
            margin-top: 18px;
            color: #667085;
            font-size: 14px;
        }

        code {
            background: #f2f4f7;
            padding: 2px 5px;
            border-radius: 5px;
        }
        .links {
            margin-top: 24px;
        }

        .links a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 700;
        }
    </style>
</head>

<body>
    <form class="login-card" method="POST" action="/stats/login">
        @csrf

        <h1>Вход в статистику</h1>

        @if ($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
        @endif

        <label for="login">Логин</label>
        <input
            id="login"
            type="text"
            name="login"
            value="{{ old('login') }}"
            autocomplete="username"
            required>

        <label for="password">Пароль</label>
        <input
            id="password"
            type="password"
            name="password"
            autocomplete="current-password"
            required>

        <button type="submit">Войти</button>

        <div class="hint">
            По умолчанию: <code>admin</code> / <code>secret</code>
        </div>

        <div class="links">
            <a href="/">← На главную</a>
        </div>
    </form>

</body>

</html>
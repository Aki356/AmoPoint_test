<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Demo testlist-filter.js</title>
    <style>
        body {
            margin: 0;
            padding: 40px;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            color: #111827;
        }

        .container {
            max-width: 760px;
            margin: 0 auto;
            background: #fff;
            padding: 32px;
            border-radius: 18px;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.08);
        }

        h1 {
            margin-top: 0;
        }

        p {
            color: #667085;
            line-height: 1.5;
        }

        .field {
            margin-bottom: 18px;
            padding: 16px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            background: #fafafa;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
        }

        input,
        select,
        textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 11px 13px;
            border: 1px solid #d0d7de;
            border-radius: 10px;
            font-size: 15px;
        }

        textarea {
            min-height: 80px;
            resize: vertical;
        }

        .hint {
            margin-top: 24px;
            padding: 16px;
            background: #f2f4f7;
            border-radius: 12px;
            font-size: 14px;
            color: #475467;
        }

        code {
            background: #eef2ff;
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
    <main class="container">
        <h1>Проверка testlist-filter.js</h1>

        <p>
            Эта страница демонстрирует работу JS-файла <code>public/js/testlist-filter.js</code>.
            Выберите значение в поле <strong>Тип</strong>, и скрипт покажет только те поля,
            у которых в атрибуте <code>name</code> есть выбранное значение.
        </p>

        <form>
            <div class="field">
                <label for="type">Тип</label>
                <select id="type" name="type">
                    <option value="">Выберите тип</option>
                    <option value="client">client</option>
                    <option value="company">company</option>
                    <option value="deal">deal</option>
                </select>
            </div>

            <div class="field">
                <label for="client_name">Имя клиента</label>
                <input id="client_name" name="client_name" type="text" placeholder="name='client_name'">
            </div>

            <div class="field">
                <label for="client_phone">Телефон клиента</label>
                <input id="client_phone" name="client_phone" type="text" placeholder="name='client_phone'">
            </div>

            <div class="field">
                <label for="company_name">Название компании</label>
                <input id="company_name" name="company_name" type="text" placeholder="name='company_name'">
            </div>

            <div class="field">
                <label for="company_address">Адрес компании</label>
                <input id="company_address" name="company_address" type="text" placeholder="name='company_address'">
            </div>

            <div class="field">
                <label for="deal_title">Название сделки</label>
                <input id="deal_title" name="deal_title" type="text" placeholder="name='deal_title'">
            </div>

            <div class="field">
                <label for="deal_comment">Комментарий по сделке</label>
                <textarea id="deal_comment" name="deal_comment" placeholder="name='deal_comment'"></textarea>
            </div>
        </form>

        <div class="hint">
            Пример: если выбрать <code>client</code>, должны остаться только поля
            <code>client_name</code> и <code>client_phone</code>.
            Если выбрать <code>company</code>, останутся поля компании.
            Если выбрать <code>deal</code>, останутся поля сделки.
        </div>

        <div class="links">
            <a href="/">← На главную</a>
        </div>
    </main>

    <script src="/js/testlist-filter.js?v=1"></script>
</body>
</html>
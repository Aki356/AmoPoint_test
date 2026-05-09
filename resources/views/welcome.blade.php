<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Amo Laravel Test Task</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 40px auto; line-height: 1.6; }
        code { background: #f1f1f1; padding: 2px 6px; border-radius: 4px; }
        .card { border: 1px solid #ddd; border-radius: 12px; padding: 20px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <h1>Laravel test task</h1>

    <div class="card">
        <h2>API records</h2>
        <p>JSON endpoint: <a href="/api/records"><code>/api/records</code></a></p>
    </div>

    <div class="card">
        <h2>Visit statistics</h2>
        <p>Statistics page: <a href="/stats"><code>/stats</code></a></p>
        <p>Default login/password: <code>admin</code> / <code>secret</code></p>
    </div>

    <div class="card">
        <h2>JS files</h2>
        <p>Field filter: <code>/js/testlist-filter.js</code> | <a href="/testlist-filter">Demo JS-фильтра testlist-filter.js</a></p>
        <p>Visit counter: <code>/js/visitor-counter.js</code></p>
    </div>

    <script 
        src="/js/visitor-counter.js?v=3"
        data-api-url="/api/visits">
    </script>
</body>
</html>

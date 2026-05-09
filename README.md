# Laravel test task

Проект выполнен по тестовому заданию на вакансию PHP-разработчика.

## Что реализовано

1. Laravel-проект.
2. Консольная команда `api:fetch-random-joke`, которая получает данные из внешнего API и сохраняет их в БД.
3. Планировщик Laravel запускает команду каждые 5 минут.
4. JSON route `/api/records`, который отдаёт сохранённые записи.
5. JS-файл `public/js/testlist-filter.js` для фильтрации полей на внешней странице по выбранному значению поля `Тип`.
6. Дополнительное задание: JS-счётчик посещений `public/js/visitor-counter.js`.
7. Endpoint `/api/visits` для сохранения посещений.
8. Страница `/stats` с авторизацией и графиками посещений.


## Быстрый запуск

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Создать файл SQLite:

```bash
touch database/database.sqlite
```

На Windows можно создать файл руками в папке `database` с названием `database.sqlite`.

Выполнить миграции:

```bash
php artisan migrate
```

Запустить сервер:

```bash
php artisan serve
```

После этого проект будет доступен по адресу:

```text
http://127.0.0.1:8000
```

## Проверка обязательной части

Запустить команду вручную:

```bash
php artisan api:fetch-random-joke
```

Проверить JSON с сохранёнными данными:

```text
http://127.0.0.1:8000/api/records
```

## Запуск команды каждые 5 минут

Для локальной проверки запустить в отдельном терминале:

```bash
php artisan schedule:work
```

Команда описана в `routes/console.php`:

```php
Schedule::command('api:fetch-random-joke')->everyFiveMinutes()->withoutOverlapping();
```

## JS для страницы testlist.html

Файл:

```text
public/js/testlist-filter.js
```

Подключение:

```html
<script src="/js/testlist-filter.js"></script>
```

Алгоритм:

- скрипт ищет select поля `Тип`;
- берёт выбранное значение;
- проходит по полям `input`, `textarea`, `select` с атрибутом `name`;
- показывает только те поля, у которых `name` содержит выбранное значение;
- остальные поля скрывает.

Сторонние библиотеки не используются, потому что задача простая и нативного JavaScript достаточно.

## JS-счётчик посещений

Файл:

```text
public/js/visitor-counter.js
```

Подключение к любому сайту:

```html
<script 
    src="/js/visitor-counter.js?v=3"
    data-api-url="/api/visits">
</script>
```


Скрипт собирает:

- IP и город через `https://ipapi.co/json/`;
- устройство через `navigator.userAgent`;
- URL страницы;
- user agent.

Затем отправляет данные на `/api/visits`.

## Страница статистики

Адрес:

```text
http://127.0.0.1:8000/stats
```

Доступ защищён Basic Auth.

По умолчанию:

```text
login: admin
password: secret
```

Изменить можно в `.env`:

```env
STATS_LOGIN=admin
STATS_PASSWORD=secret
```

На странице есть:

- график уникальных посещений по часам;
- круговая диаграмма по городам.



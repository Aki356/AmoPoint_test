# Laravel test task

Проект выполнен по тестовому заданию на вакансию PHP-разработчика.

## Что реализовано

1. Laravel-проект.
2. Консольная команда `api:fetch-random-joke`, которая получает данные из внешнего API и сохраняет их в БД.
3. Планировщик Laravel запускает команду каждые 5 минут.
4. JSON route `/api/records`, который отдаёт сохранённые записи в формате JSON.
5. JS-файл `public/js/testlist-filter.js` для фильтрации полей на внешней странице по выбранному значению поля `Тип`.
6. JS-счётчик посещений `public/js/visitor-counter.js`.
7. Endpoint `/api/visits` для сохранения посещений.
8. Страница `/stats` с авторизацией и графиками посещений.
9. Страница входа `/stats/login`.
10. Главная страница проекта со ссылками на основные разделы.

---

## Требования

Для запуска без Docker:

- PHP 8.4+
- Composer
- SQLite

Для запуска через Docker:

- Docker
- WSL, если запуск выполняется на Windows

---

## Быстрый запуск без Docker

Установить зависимости:

```bash
composer install
```

Создать файл окружения:

```bash
cp .env.example .env
```

Сгенерировать ключ приложения:

```bash
php artisan key:generate
```

Создать файл SQLite:

```bash
touch database/database.sqlite
```

На Windows можно создать файл вручную в папке `database` с названием:

```text
database.sqlite
```

В `.env` указать настройки БД:

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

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

---

## Запуск через Docker без docker-compose

Проект можно запускать без установленного PHP на компьютере, используя Docker-образ Laravel Sail.

Перейти в папку проекта

Установить зависимости через Composer:

```bash
docker run --rm \
  -v "$(pwd)":/app \
  -w /app \
  composer:latest composer install --prefer-dist --no-interaction
```

Создать `.env`:

```bash
cp .env.example .env
```

Создать SQLite-файл:

```bash
touch database/database.sqlite
```

В `.env` указать:

```env
DB_CONNECTION=sqlite
DB_DATABASE=/var/www/html/database/database.sqlite
```

Сгенерировать ключ приложения:

```bash
docker run --rm \
  -v "$(pwd)":/var/www/html \
  -w /var/www/html \
  laravelsail/php84-composer:latest \
  php artisan key:generate
```

Выполнить миграции:

```bash
docker run --rm \
  -v "$(pwd)":/var/www/html \
  -w /var/www/html \
  laravelsail/php84-composer:latest \
  php artisan migrate
```

Запустить сервер:

```bash
docker run --rm \
  -p 8000:8000 \
  -v "$(pwd)":/var/www/html \
  -w /var/www/html \
  laravelsail/php84-composer:latest \
  php artisan serve --host=0.0.0.0 --port=8000
```

Открыть проект:

```text
http://127.0.0.1:8000
```

---

## Основные маршруты

Главная страница:

```text
GET /
```

JSON со списком сохранённых записей из внешнего API:

```text
GET /api/records
```

Endpoint для сохранения посещения:

```text
POST /api/visits
```

Страница статистики:

```text
GET /stats
```

Страница входа в статистику:

```text
GET /stats/login
```

Демо-страница для проверки JS-фильтра:

```text
GET /testlist-filter
```

JS-фильтр для страницы `testlist.html`:

```text
GET /js/testlist-filter.js
```

JS-счётчик посещений:

```text
GET /js/visitor-counter.js
```

---

## Проверка обязательной части

Запустить команду получения данных из внешнего API вручную:

```bash
php artisan api:fetch-random-joke
```

Через Docker:

```bash
docker run --rm \
  -v "$(pwd)":/var/www/html \
  -w /var/www/html \
  laravelsail/php84-composer:latest \
  php artisan api:fetch-random-joke
```

Команда обращается к API:

```text
https://official-joke-api.appspot.com/random_joke
```

Полученные данные сохраняются в таблицу:

```text
api_records
```

Проверить JSON с сохранёнными данными:

```text
http://127.0.0.1:8000/api/records
```

---

## Запуск команды каждые 5 минут

Для локальной проверки запустить в отдельном терминале:

```bash
php artisan schedule:work
```

Через Docker:

```bash
docker run --rm -it \
  -v "$(pwd)":/var/www/html \
  -w /var/www/html \
  laravelsail/php84-composer:latest \
  php artisan schedule:work
```

Команда описана в `routes/console.php`:

```php
Schedule::command('api:fetch-random-joke')->everyFiveMinutes()->withoutOverlapping();
```

Проверить список запланированных задач можно командой:

```bash
php artisan schedule:list
```

Через Docker:

```bash
docker run --rm \
  -v "$(pwd)":/var/www/html \
  -w /var/www/html \
  laravelsail/php84-composer:latest \
  php artisan schedule:list
```

---

## JS для страницы testlist.html

Файл:

```text
public/js/testlist-filter.js
```

Подключение:

```html
<script src="/js/testlist-filter.js"></script>
```

Алгоритм работы:

- скрипт ищет поле `select`, которое отвечает за выбор типа;
- берёт выбранное значение;
- проходит по полям `input`, `textarea`, `select` с атрибутом `name`;
- показывает только те поля, у которых `name` содержит выбранное значение;
- остальные поля скрывает.

Сторонние библиотеки не используются, потому что задача решается нативным JavaScript без дополнительной зависимости.

Для удобной проверки добавлена демо-страница:

```text
http://127.0.0.1:8000/testlist-filter
```

---

## JS-счётчик посещений

Файл:

```text
public/js/visitor-counter.js
```

Подключение к сайту:

```html
<script 
    src="/js/visitor-counter.js?v=3"
    data-api-url="/api/visits">
</script>
```

В проекте счётчик подключён на главной странице. При открытии главной страницы создаётся запись о посещении в таблице:

```text
visits
```

Скрипт собирает на стороне браузера:

- тип устройства;
- user agent;
- URL страницы.

Затем отправляет данные на backend:

```text
POST /api/visits
```

IP определяется на backend из заголовков запроса. Город определяется на backend через внешний сервис:

```text
https://ipwho.is/{ip}
```

Если город определить не удалось, в статистике отображается:

```text
Unknown
```

---

## Проверка счётчика посещений вручную

Можно добавить тестовое посещение через `curl`:

```bash
curl -X POST http://127.0.0.1:8000/api/visits \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"device_type":"desktop","user_agent":"Test browser","page_url":"http://test.local"}'
```

Ожидаемый ответ:

```json
{
  "success": true
}
```

После этого посещение появится на странице статистики:

```text
http://127.0.0.1:8000/stats
```

---

## Страница статистики

Адрес:

```text
http://127.0.0.1:8000/stats
```

Если пользователь не авторизован, он перенаправляется на страницу входа:

```text
http://127.0.0.1:8000/stats/login
```

По умолчанию:

```text
login: admin
password: secret
```

Изменить логин и пароль можно в `.env`:

```env
STATS_LOGIN=admin
STATS_PASSWORD=secret
```

На странице статистики есть:

- график уникальных посещений по часам;
- круговая диаграмма с распределением всех посещений по городам.

Уникальное посещение считается по связке:

```text
IP + user agent + дата
```

Поэтому количество уникальных посещений может быть меньше общего количества посещений.

Например:

```text
3 посещения с одного IP и одного браузера
1 посещение с другого IP
```

В статистике будет:

```text
всего посещений по городам: 4
уникальных посещений: 2
```

---

## Очистка посещений

Очистить таблицу `visits`:

```bash
php artisan tinker --execute="\App\Models\Visit::truncate();"
```

Через Docker:

```bash
docker run --rm \
  -v "$(pwd)":/var/www/html \
  -w /var/www/html \
  laravelsail/php84-composer:latest \
  php artisan tinker --execute="\App\Models\Visit::truncate();"
```

Проверить количество посещений:

```bash
php artisan tinker --execute="echo \App\Models\Visit::count();"
```

Через Docker:

```bash
docker run --rm \
  -v "$(pwd)":/var/www/html \
  -w /var/www/html \
  laravelsail/php84-composer:latest \
  php artisan tinker --execute="echo \App\Models\Visit::count();"
```

---

## Очистка записей внешнего API

Очистить таблицу `api_records`:

```bash
php artisan tinker --execute="\App\Models\ApiRecord::truncate();"
```

Через Docker:

```bash
docker run --rm \
  -v "$(pwd)":/var/www/html \
  -w /var/www/html \
  laravelsail/php84-composer:latest \
  php artisan tinker --execute="\App\Models\ApiRecord::truncate();"
```

---


## Особенности реализации

### Почему город определяется на backend

Изначально город можно было определять в JS через внешний сервис, но браузер может заблокировать такой запрос из-за CORS. Кроме того, бесплатные IP-сервисы могут ограничивать количество запросов.

Поэтому в проекте используется подход:

```text
JS отправляет данные посещения на Laravel
Laravel определяет IP
Laravel запрашивает город на backend
Laravel сохраняет результат в БД
```

Такой подход надёжнее, потому что backend-запросы не зависят от браузерной CORS-политики.

### Почему может появиться Unknown

`Unknown` отображается, если город не удалось определить. Возможные причины:

- внешний сервис геолокации временно недоступен;
- внешний сервис ограничил количество запросов;
- IP является локальным или техническим;
- CloudPub/Docker не передали реальный IP;
- IP не найден в базе геолокации.

---


## Пример `.env`

```env
APP_NAME="Amo Laravel Test Task"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

STATS_LOGIN=admin
STATS_PASSWORD=secret
```

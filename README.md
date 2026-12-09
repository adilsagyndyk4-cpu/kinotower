# Kinotower — панель администратора

Laravel 12 / PHP 8.2+ / MySQL 8.4. Управление фильмами, странами и жанрами, пользователями, отзывами и оценками. Административные маршруты защищены отдельным guard `admin`.

## Установка в Open Server

1. Запустите MySQL 8.4, PHP и терминал Open Server. Создайте пустую базу `kinotower_admin` с кодировкой `utf8mb4`.
2. Выполните `composer install`, скопируйте `.env.example` в `.env`, затем выполните `php artisan key:generate`.
3. Проверьте параметры подключения в `.env`: `DB_HOST=mysql-8.4`, `DB_DATABASE=kinotower_admin`, `DB_USERNAME=root` и пароль вашей базы.
4. Выполните `php artisan migrate --seed` и `php artisan serve`.
5. Откройте http://127.0.0.1:8000/admin. Начальный вход: `admin@kinotower.local`, пароль `ChangeMe123!`.

Начальные учётные данные предназначены только для локальной разработки. Для нового развёртывания задайте `ADMIN_EMAIL` и `ADMIN_PASSWORD` в `.env` до запуска сидов и используйте надёжный пароль. Повторный запуск сидов не меняет пароль уже созданного администратора. Не публикуйте `.env`.

## Проверка

`php artisan test` запускает тесты с отдельной временной базой SQLite (требуется расширение pdo_sqlite). Миграции также проверены с MySQL 8.4. Фильтры фильмов сохраняются при переходе между страницами; жанры фильма управляются на странице фильма.

Для обновления существующей базы выполните `php artisan migrate`. Если таблицы уже созданы общей миграцией, новые миграции зарегистрируются без повторного создания таблиц. Для отката самой старой общей миграции потребуется версия проекта, в которой она присутствовала.

## REST API v1

Базовый URL локального API — http://127.0.0.1:8000/api/v1. Список маршрутов выводит `php artisan route:list --path=api/v1`.

- Открытые маршруты: `GET /films`, `GET /films/{id}`, `GET /films/{id}/reviews`, `GET /categories`, `GET /countries`, `GET /genders`, `POST /auth/signup` и `POST /auth/signin`.
- Для списка фильмов поддерживаются `page`, `size`, `sortBy` (`name`, `year`, `rating`), `sortDir` (`asc`, `desc`), `category`, `country` и `search`.
- Закрытые маршруты: `POST /auth/signout`, `GET /users/{id}`, `PUT /users`, `DELETE /users`, а также `GET` и `POST` для `/users/{id}/reviews` и `/users/{id}/ratings` и `DELETE` для отдельного отзыва или оценки. Передайте `Authorization: Bearer <token>` с токеном из регистрации или входа.
- Регистрация принимает `fio`, `email`, `password`, `birthday` и `gender_id`. Для входа нужны `email` и `password`. Для отзыва нужны `film_id` и `message`, для оценки — `film_id` и `ball` от 1 до 5.
- Чтобы заполнить локальный каталог тестовыми данными, выполните `php artisan db:seed --class=DemoFilmsSeeder`. Сценарии API можно запустить командой `php artisan test --filter=ApiV1Test`.

Импортируйте [коллекцию Postman](postman/Kinotower-v1.postman_collection.json) для проверки всех 18 маршрутов. Токен сохраняется автоматически после регистрации или входа.

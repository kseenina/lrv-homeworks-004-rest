# Домашнее задание к занятию «1.4. Работа с REST API.»

## Используемые компоненты
- PHP 8.3 и выше
- Laravel 13
- Laravel Sanctum 4
- SQLite

## Правила запуска проекта
1. Клонировать репозиторий
2. Установить зависимости через composer install
3. Создать файл настроек и ключ приложения через cp .env.example .env и php artisan key:generate
4. Убедиться, что файл базы данных database/database.sqlite создан
5. Выполнить миграции через php artisan migrate
6. Создать тестового пользователя, например, через php artisan tinker
7. Запустить сервер через php artisan serve
API будет доступен по адресу [http://localhost:8000/api](http://localhost:8000/api)

## Структура проекта
- [Контроллер токенов](app/Http/Controllers/ApiTokenController.php)
- [Контроллер автомобилей](app/Http/Controllers/CarController.php)
- [Модель автомобиля](app/Models/Car.php)
- [Модель пользователя](app/Models/User.php)
- [Миграция таблицы токенов](database/migrations/2026_12_11_142436_create_personal_access_tokens_table.php)
- [Миграция таблицы автомобилей](database/migrations/2026_12_11_154404_create_cars_table.php)
- [Маршрутизация](routes/api.php)

## Структуры базы данных
### Таблица cars
- id
- brand
- model
- price
- created_at
- updated_at

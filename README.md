# AutoSalon — Laravel 10

Небольшая система управления автосалоном: покупатели, автомобили, заказы и статистика.

## Требования
- PHP 8.1 или 8.2
- Composer
- MySQL
- Laravel 10

## Установка в Open Server / Windows

1. Распакуйте папку `AutoSalon` в `D:\\OpenServer\\domains\\AutoSalon`.
2. Откройте PowerShell в папке проекта.
3. Выполните:
   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
4. Создайте базу данных `autosalon` в phpMyAdmin.
5. Проверьте настройки `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=autosalon
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Укажите свои логин и пароль MySQL, если они отличаются.
6. Создайте таблицы и добавьте демонстрационные записи:
   ```bash
   php artisan migrate --seed
   ```
7. Запустите сайт:
   ```bash
   php artisan serve
   ```
8. Откройте `http://127.0.0.1:8000`.

## SQL вместо миграций

Если хотите создать базу через phpMyAdmin вручную, откройте вкладку SQL и выполните содержимое `database/autosalon.sql`.

Важно: SQL-файл создаёт базу `autosalon`, четыре таблицы и демонстрационные данные. Если вы импортировали SQL, НЕ запускайте после этого `php artisan migrate` на той же базе — Laravel попытается создать уже существующие таблицы. Для варианта с миграциями используйте пустую базу `autosalon`, а SQL-файл не импортируйте.

## Возможности
- Добавление, редактирование и удаление покупателей.
- Добавление, редактирование и удаление автомобилей.
- Оформление заказа с несколькими автомобилями.
- Автоматический расчёт общей суммы заказа.
- Число заказов каждого покупателя и общая сумма его покупок.
- Топ-3 покупателей по сумме расходов.
- Средняя сумма заказа.
- Самый дорогой автомобиль.

## Структура связей
- Customer hasMany Order
- Order belongsTo Customer
- Order belongsToMany Car через car_order
- Car belongsToMany Order через car_order

Покупатель назван `Customer`, чтобы не конфликтовать со встроенной моделью аутентификации Laravel `User`.

# Конференции.РФ

## ER-диаграмма

```mermaid
erDiagram
    users ||--o{ bookings : submits
    users {
        bigint id PK
        string login UK
        string name
        string phone
        string email UK
        string password
        boolean is_admin
    }
    bookings {
        bigint id PK
        bigint user_id FK
        string room
        datetime starts_at
        string payment
        string status
        text review "необязательный"
    }
```


## Запуск

Нужны PHP 8.3 с расширениями PDO SQLite и mbstring, а также Composer.
Bootstrap и Roboto уже находятся в public.

```sh
composer install
php -r "copy('.env.example', '.env'); touch('database/database.sqlite');"
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Откройте http://127.0.0.1:8000. Для проверки панели администратора войдите под Admin26 с паролем Demo20. Эти данные предназначены только для локальной учебной демонстрации.

Чтобы проверить кабинет, зарегистрируйтесь и оформите заявку. В панели администратора выберите «Мероприятие завершено» и сохраните статус. Вернитесь в аккаунт организатора, чтобы оставить отзыв. Способ оплаты сохраняется без списания средств.

Тесты запускаются командой `php artisan test`.

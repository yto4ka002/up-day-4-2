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

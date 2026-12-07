# ER-диаграмма

```mermaid
erDiagram
    users ||--o{ applications : "оформляет"
    courses ||--o{ applications : "выбран в"

    users {
        bigint id PK
        string login UK
        string password
        string full_name
        string phone
        string email
        boolean is_admin
        timestamp created_at
        timestamp updated_at
    }

    courses {
        bigint id PK
        string title UK
        timestamp created_at
        timestamp updated_at
    }

    applications {
        bigint id PK
        bigint user_id FK
        bigint course_id FK
        date start_date
        string payment_method "cash | transfer"
        string status "new | in_progress | completed"
        text review "nullable"
        timestamp created_at
        timestamp updated_at
    }
```

- Один пользователь может оформить много заявок, каждая заявка принадлежит одному пользователю.
- Один курс может быть выбран во многих заявках.
- Отзыв хранится в заявке: пользователь оставляет его после завершения обучения.

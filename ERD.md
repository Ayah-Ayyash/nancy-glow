# ERD - Nancy Glow

```mermaid
erDiagram
    USERS ||--o{ APPOINTMENTS : creates
    EMPLOYEES ||--o{ APPOINTMENTS : receives
    SERVICES ||--o{ APPOINTMENTS : includes
    APPOINTMENTS ||--o{ PAYMENTS : has
    USERS ||--o{ REVIEWS : writes
    SERVICES ||--o{ REVIEWS : receives

    USERS {
        int id PK
        string full_name
        string email
        string phone
        string password
        enum role
    }

    SERVICES {
        int id PK
        string name
        text description
        decimal price
        int duration_minutes
        boolean active
    }

    EMPLOYEES {
        int id PK
        string full_name
        string specialty
        string phone
        enum availability_status
    }

    APPOINTMENTS {
        int id PK
        int user_id FK
        int employee_id FK
        int service_id FK
        date appointment_date
        time appointment_time
        enum status
        string notes
    }

    PAYMENTS {
        int id PK
        int appointment_id FK
        decimal amount
        string payment_method
        enum status
        datetime paid_at
    }

    REVIEWS {
        int id PK
        int user_id FK
        int service_id FK
        int rating
        string review_text
        enum status
    }
```

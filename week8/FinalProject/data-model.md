# Final Project Data Model

The tracker stores accounts, categories, and tasks.

```mermaid
erDiagram
    USERS ||--o{ TASKS : owns
    CATEGORIES o|--o{ TASKS : classifies

    USERS {
        int id PK
        string username UK
        string email UK
        string password_hash
        datetime created_at
    }

    CATEGORIES {
        int id PK
        string name UK
    }

    TASKS {
        int id PK
        int user_id FK
        int category_id FK
        string title
        string description
        enum priority
        enum status
        date due_date
        datetime created_at
        datetime updated_at
    }
```

Each task belongs to one user. A user can own many tasks.

A task can have no category or one category. A category can classify many tasks.

Deleting a user deletes that user's tasks. Deleting a category keeps its tasks and clears their category.

The schema uses unique usernames and email addresses. It stores password hashes, not passwords.

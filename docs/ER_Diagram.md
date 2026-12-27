# BloodLink — ER Diagram (Mermaid source)

Paste this into https://mermaid.live or view it on GitHub to get an editable diagram.

```mermaid
erDiagram
    USERS ||--o{ BLOOD_REQUESTS : posts
    USERS ||--o{ RESPONSES : "gives (as donor)"
    BLOOD_REQUESTS ||--o{ RESPONSES : receives

    USERS {
        int id PK
        varchar name
        varchar email UK
        varchar password_hash
        varchar phone
        enum blood_group
        varchar district
        tinyint is_donor
        date last_donation
        datetime created_at
    }
    BLOOD_REQUESTS {
        int id PK
        int user_id FK
        varchar patient_name
        enum blood_group
        tinyint bags
        varchar hospital
        varchar district
        date needed_date
        varchar contact_phone
        text note
        enum status
        datetime created_at
        datetime updated_at
    }
    RESPONSES {
        int id PK
        int request_id FK
        int donor_id FK
        varchar message
        datetime created_at
    }
```

## Relationships

| Relationship | Cardinality | Meaning |
|---|---|---|
| USERS → BLOOD_REQUESTS | 1 : N | One user can post many blood requests; each request belongs to exactly one user. |
| USERS → RESPONSES | 1 : N | One donor can respond to many requests; each response is made by exactly one donor. |
| BLOOD_REQUESTS → RESPONSES | 1 : N | One request can get many responses; each response is for exactly one request. |

Together, `RESPONSES` turns the many-to-many relationship **donors ⇄ requests** into two one-to-many relationships.
The UNIQUE key (`request_id`, `donor_id`) stops a donor from responding twice to the same request.

## Normalization

- **1NF:** every column holds a single value. There are no repeating groups.
- **2NF:** every table has a single-column primary key, so there are no partial dependencies.
- **3NF:** non-key columns depend only on the key. Donor details live in `users`, not copied into `responses`.

# ER Diagram — Tourism Management System

```mermaid
erDiagram

    CUSTOMER {
        int id PK
        varchar fname UK
        varchar password
        varchar email
        varchar city
        bigint phone
    }

    BOOKING {
        int id PK
        varchar ffirst
        varchar flast
        varchar femail
        varchar city
        int fphone
        varchar fdesti
    }

    FEEDBACK {
        int id PK
        varchar name
        varchar email
        varchar feedbk
    }

    TRAVEL_AGENT {
        int aid PK
        varchar afname
        varchar aemail
        int aphone
        varchar acity
    }

    PLACES {
        int pid PK
        varchar pname
        varchar pcity
    }

    HOTELS {
        int hid PK
        varchar hname
        varchar hphone
        varchar hcity
    }

    INFORMATION {
        varchar pname PK
        varchar pdescription
        varchar pi_main
        varchar pi1
        varchar pi2
        varchar pi3
        int package
    }

    LOGIN {
        varchar user
        varchar pass
        varchar date_time
    }

    CUSTOMER ||--o{ BOOKING    : "makes"
    CUSTOMER ||--o{ FEEDBACK   : "submits"
    CUSTOMER ||--o{ LOGIN      : "logs in"
    PLACES   ||--|| INFORMATION : "has details"
```

---

## Relationship Summary

| Relationship | Type | Description |
|---|---|---|
| CUSTOMER → BOOKING | One-to-Many | A customer can make multiple bookings |
| CUSTOMER → FEEDBACK | One-to-Many | A customer can submit multiple feedbacks |
| CUSTOMER → LOGIN | One-to-Many | A customer can have multiple login records |
| PLACES → INFORMATION | One-to-One | Each place has one detailed info entry |
| TRAVEL_AGENT | Independent | Managed by admin, no FK to customer |
| HOTELS | Independent | Managed by admin, no FK to places |

---

## Entity Descriptions

- **CUSTOMER** — Registered users of the system. `fname` is unique. Primary key is auto-incremented `id`.
- **BOOKING** — Stores tour booking requests. Links to customer via `femail`.
- **FEEDBACK** — User-submitted feedback messages.
- **TRAVEL_AGENT** — Travel agents managed by the admin.
- **PLACES** — Basic list of tourist places with city.
- **HOTELS** — Hotel listings managed by admin.
- **INFORMATION** — Detailed destination data including description, 4 image paths, and package price.
- **LOGIN** — Audit log of all login attempts with timestamp.

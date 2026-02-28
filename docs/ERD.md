```mermaid
erDiagram
    %% Diagram: ERD Phase 3
    %% Title: TYPE: ERD - TITLE: AdAnalytics - Multi-User Data Model

    USERS ||--o{ PROCESSED_FILES : "Uploads"
    USERS ||--o{ TRANSACTIONS : "Owns"
    PROCESSED_FILES ||--o{ TRANSACTIONS : "Generates"

    USERS {
        uuid id PK "UUID v7"
        string name "User Name"
        string email "Unique Email"
    }

    PROCESSED_FILES {
        uuid id PK "UUID v7"
        uuid user_id FK "Owner"
        string hash "SHA256 Unique Fingerprint"
        int row_count "Rows processed"
    }

    TRANSACTIONS {
        uuid id PK "UUID v7"
        uuid user_id FK "Owner"
        uuid processed_file_id FK "Source"
        string campaign_name "Identifier"
        decimal spend "Cost precision 15-2"
        decimal revenue "Income precision 15-2"
        decimal roas "Calculated metric"
    }
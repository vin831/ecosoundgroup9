# EcoSound AI Monitor - Database ERD

## Entity Relationship Diagram

```mermaid
erDiagram
    USERS {
        int id PK
        varchar fullname
        varchar email
        varchar username
        varchar password
        enum role
        timestamp created_at
    }
    
    SOUND_EVENTS {
        int id PK
        varchar sound_type
        decimal confidence
        varchar audio_path
        varchar location
        timestamp timestamp
        enum status
    }
    
    DETECTION_DETAILS {
        int id PK
        int event_id FK
        varchar sound_class
        decimal probability
    }
    
    SENSORS {
        int id PK
        varchar location_name
        decimal latitude
        decimal longitude
        enum status
    }
    
    ALERTS {
        int id PK
        int event_id FK
        varchar alert_type
        timestamp created_at
    }
    
    USERS ||--o{ SOUND_EVENTS : creates
    SOUND_EVENTS ||--o{ DETECTION_DETAILS : has
    SOUND_EVENTS ||--o{ ALERTS : triggers
    SENSORS ||--o{ SOUND_EVENTS : locations
```

## Table Descriptions

### USERS Table
Stores user account information and roles.

**Fields:**
- `id` (Primary Key): Unique identifier for each user
- `fullname`: User's full name
- `email`: User's email address (unique)
- `username`: User's login username (unique)
- `password`: Hashed password for authentication
- `role`: User role (admin/ranger)
- `created_at`: Timestamp when account was created

### SOUND_EVENTS Table
Records all detected sound events with classification results.

**Fields:**
- `id` (Primary Key): Unique identifier for each event
- `sound_type`: Classified sound type (Chainsaw, Truck, etc.)
- `confidence`: Confidence score of the classification (0.0000 to 1.0000)
- `audio_path`: Path to recorded audio snippet (optional)
- `location`: Location identifier where sound was detected
- `timestamp`: When the sound was detected
- `status`: Event status (new/acknowledged)

### DETECTION_DETAILS Table
Stores detailed probability breakdowns for each sound event.

**Fields:**
- `id` (Primary Key): Unique identifier for each detail record
- `event_id` (Foreign Key): References SOUND_EVENTS.id
- `sound_class`: Sound class name
- `probability`: Probability score for this class

### SENSORS Table
Manages sensor locations and statuses.

**Fields:**
- `id` (Primary Key): Unique identifier for each sensor
- `location_name`: Descriptive name for the sensor location
- `latitude`: GPS latitude coordinate
- `longitude`: GPS longitude coordinate
- `status`: Current operational status (active/inactive)

### ALERTS Table
Tracks generated alerts for significant sound events.

**Fields:**
- `id` (Primary Key): Unique identifier for each alert
- `event_id` (Foreign Key): References SOUND_EVENTS.id
- `alert_type`: Type of alert generated
- `created_at`: Timestamp when alert was created

## Relationships

1. **Users to Sound Events**: One-to-Many (A user can create multiple sound events)
2. **Sound Events to Detection Details**: One-to-Many (An event can have multiple detailed probabilities)
3. **Sound Events to Alerts**: One-to-Many (An event can trigger multiple alerts)
4. **Sensors to Sound Events**: One-to-Many (A sensor can detect multiple events)

## Indexes

- Primary keys on all tables
- Unique constraint on USERS.email
- Unique constraint on USERS.username
- Foreign key constraints with cascading deletes where appropriate
- Index on SOUND_EVENTS.timestamp for chronological queries
- Index on SOUND_EVENTS.sound_type for filtering
- Index on SOUND_EVENTS.status for alert management

## Security Considerations

- Passwords are hashed using secure algorithms
- Role-based access control enforced at application level
- Input validation on all fields
- Prepared statements to prevent SQL injection
- Regular backups and disaster recovery procedures
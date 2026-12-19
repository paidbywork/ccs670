# ClassFlow LMS

ClassFlow LMS is a web-based Learning Management System developed as an individual capstone project for Object-Oriented Software Development (CCS670). It centralizes class organization, learning materials, assignment submissions, grading, and feedback in a role-based academic workspace.

## Project Overview

Managing class resources and coursework through separate channels can make it difficult to track enrollment, deadlines, submissions, and feedback. ClassFlow provides a single application where administrators organize courses and sections, teachers manage coursework within their assigned sections, and students access learning resources and submit assignments.

The project is a functional academic MVP designed to demonstrate object-oriented PHP development, relational database design, and secure role-based workflows. It is not intended to replace a full enterprise LMS.

## Project Objectives

- Develop a web-based LMS using native object-oriented PHP and MySQL.
- Provide distinct administrative, teaching, and student workspaces.
- Implement an end-to-end enrollment, assignment submission, grading, and feedback release workflow.
- Apply reusable classes, inheritance, abstraction, encapsulation, and separation of concerns.
- Enforce access restrictions, validation, and relational database integrity.
- Provide searchable, filterable, sortable, and paginated records where applicable.

## Student Information

| Field | Details |
| --- | --- |
| Full name | Joeric Albutra |
| Program | Master in Information Technology (MIT) |
| Subject | CCS670 — Object-Oriented Software Development |
| Institution | Cebu Institute of Technology – University |
| Year and section | 1 |
| Project type | Individual Capstone Project |

## Features

| Module | Functionality |
| --- | --- |
| Authentication | Login, logout, role-based access, account status checks |
| Administration | Dashboard, account management, course management, section management, teacher assignment, enrollment codes |
| Teaching | Dashboard, assigned sections, enrolled students, learning material uploads, assignments and deadlines, submission review, draft and released grades, feedback |
| Student learning | Dashboard, code-based section enrollment, materials and assignments, file submission, released grades and feedback |
| Record management | Search, filtering, sorting, and pagination on supported listing pages |
| Validation and security | Required input validation, CSRF protection, password hashing, prepared SQL statements, authorized file downloads |

### Business Rules

- Accounts are created by administrators; public self-registration is not available.
- A course may have multiple sections, and each section has one assigned teacher and a unique enrollment code.
- Students enroll in sections rather than directly in courses; duplicate enrollment is prohibited.
- Materials and assignments belong to individual sections.
- Teachers manage coursework within their assigned sections; students access coursework within sections in which they are enrolled.
- Each student may make one final submission per assignment. Submission deadlines are enforced when configured.
- Each submission may have one grade record, with a score between 0 and 100.
- Students can view grades and feedback once the teacher releases them.

## Technologies Used

| Technology | Purpose |
| --- | --- |
| PHP 8.1+ | Server-side application and OOP implementation |
| Custom MVC-inspired architecture | Request dispatch, controllers, views, and supporting services |
| MySQL 8 | Relational data storage and constraints |
| PDO | Prepared SQL statements and database access |
| Composer | PSR-4 autoloading and platform requirements |
| HTML5, CSS, Bootstrap 5.3.3 | User interface |
| Vanilla JavaScript | Client-side interactions |
| Git and GitHub | Version control and source distribution |

The interface uses local CSS and JavaScript assets, plus Bootstrap and Google Fonts loaded from external CDNs. No external business API or third-party LMS framework is required.

## Software Design

### Architecture

ClassFlow uses a lightweight, custom MVC-inspired design. The front controller reads the HTTP method and path, matches a route, creates the corresponding controller, and invokes its action. Controllers coordinate validation, authorization, business logic, and data access. Services provide reusable dashboard and listing functionality. PHP views render the user interface, and a centralized PDO helper manages database access.

```mermaid
flowchart TD
    B[Web browser] --> F[Front controller: public/index.php]
    F --> R[Route definitions: routes/web.php]
    F --> C[Role-specific controllers]
    C --> S[Supporting services]
    C --> K[Core utilities]
    S --> D[DB helper]
    C --> D
    D --> M[(MySQL)]
    C --> V[PHP views]
    V --> B
    K --> U[Protected upload storage]
```

Data access is implemented through controllers, services, and `DB`, rather than dedicated entity models or repository classes. This is a deliberate description of the implemented architecture, not a claim of strict layered MVC.

### Object-Oriented Principles

| Principle | Implementation |
| --- | --- |
| Encapsulation | `DB` manages its connection internally; classes expose focused methods and keep implementation details private or protected where applicable. |
| Abstraction | `BaseController` defines reusable request and validation behavior; `DB` hides repetitive PDO operations. |
| Inheritance | `AuthController`, `AdminController`, `TeacherController`, and `StudentController` extend `BaseController`. |
| Polymorphism (limited) | The front controller dynamically instantiates and dispatches different controller types; this demonstrates uniform dispatch, not a comprehensive interface-based polymorphic design. |

### SOLID Principles and Design Patterns

- **Single Responsibility Principle (partially applied):** `View`, `Upload`, `DB`, and `ListQuery` provide focused responsibilities. Controllers still combine some business logic and persistence operations.
- **Open-Closed Principle (partially supported):** Route-driven dispatch and shared controller infrastructure support adding controller actions without changing the dispatch algorithm, although route definitions and existing code may require changes.
- **Front Controller:** `public/index.php` acts as the central entry point for application requests.
- **MVC-inspired architecture:** Controllers coordinate actions, views handle presentation, and database helpers/services support data processing.
- **Singleton-like connection reuse:** `DB` caches and reuses a PDO connection within the PHP execution context; it is not claimed to be a full GoF Singleton implementation.

### Class Relationships

```mermaid
classDiagram
    class BaseController {
        <<abstract>>
    }
    BaseController <|-- AuthController
    BaseController <|-- AdminController
    BaseController <|-- TeacherController
    BaseController <|-- StudentController
```

### Database Design

The database consists of eight tables: `users`, `courses`, `sections`, `enrollments`, `materials`, `assignments`, `submissions`, and `grades`. Foreign keys, unique constraints, and a grade score check constraint help preserve data integrity.

```mermaid
erDiagram
    COURSES ||--o{ SECTIONS : contains
    USERS ||--o{ SECTIONS : teaches
    USERS ||--o{ ENROLLMENTS : enrolls
    SECTIONS ||--o{ ENROLLMENTS : includes
    SECTIONS ||--o{ MATERIALS : contains
    SECTIONS ||--o{ ASSIGNMENTS : contains
    ASSIGNMENTS ||--o{ SUBMISSIONS : receives
    USERS ||--o{ SUBMISSIONS : submits
    SUBMISSIONS ||--o| GRADES : receives
    USERS ||--o{ GRADES : evaluates
```

The `users` table represents all three roles; teacher/student role restrictions are enforced by application logic.

### UML and Supporting Documentation

- [Use Case Diagram - Conceptual](docs/uml/classflow-use-case-diagram-conceptual.png)
- [Use Case Diagram - Implementation](docs/uml/classflow-use-case-diagram-implementation.png)
- [Class Diagram - Conceptual](docs/uml/classflow-class-diagram-conceptual.png)
- [Class Diagram - Implementation](docs/uml/classflow-class-diagram-implementation.png)
- [Sequence Diagram - Conceptual](docs/uml/classflow-sequence-diagram-conceptual.png)
- [Sequence Diagram - Implementation](docs/uml/classflow-sequence-diagram-implementation.png)
- [Activity Diagram - Conceptual](docs/uml/classflow-activity-diagram-conceptual.png)
- [Activity Diagram - Implementation](docs/uml/classflow-activity-diagram-implementation.png)
- [Entity Relationship Diagram](docs/uml/classflow-erd.png)
- [System Architecture Diagram](docs/uml/classflow-architecture.png)
- [Technical Design Notes](docs/technical-design.md)
- [Functional Testing Guide](docs/testing-guide.md)

## Project Structure

```text
ccs670/
├── classflow/
│   ├── app/
│   │   ├── Controllers/
│   │   ├── Core/
│   │   ├── Services/
│   │   └── Views/
│   ├── bootstrap/
│   ├── public/
│   │   ├── index.php
│   │   └── assets/
│   ├── routes/
│   ├── storage/
│   ├── tests/
│   ├── .env.example
│   ├── composer.json
│   └── composer.lock
├── database/
│   ├── create_admin.php
│   └── schema.sql
├── docs/
│   ├── uml/
│   ├── screenshots/
│   ├── technical-design.md
│   └── testing-guide.md
└── README.md
```

Only the primary implemented directories are shown; empty architectural placeholders are omitted.

## Installation and Setup

### Prerequisites

- PHP 8.1 or later, with `pdo`, `pdo_mysql`, `fileinfo`, and `mbstring` enabled.
- MySQL 8, running and accessible from PHP.
- Composer 2 and Git.
- A modern web browser and a writable application storage directory.

Run `php -v`, `php -m`, and `composer --version` to check your environment. Ensure the PHP CLI uses the intended PHP installation.

### 1. Clone the repository

```bash
git clone https://github.com/paidbywork/ccs670.git
cd ccs670
```

### 2. Initialize the database

From the repository root, run the SQL script using MySQL Workbench or the MySQL command-line client:

```bash
mysql -u root -p < database/schema.sql
```

The command above uses shell input redirection (Command Prompt or Bash). In PowerShell, you may instead open the MySQL client and execute `SOURCE database/schema.sql;` from the repository root, or import the script using MySQL Workbench. The schema creates the `classflow` database and eight tables. Use an appropriate database account for your environment.

### 3. Install dependencies and configure the application

```bash
cd classflow
composer install
```

Copy `.env.example` to `.env` in the application directory:

```bash
# Bash / macOS / Linux
cp .env.example .env
```

```powershell
# Windows PowerShell
Copy-Item .env.example .env
```

Configure the database connection in `.env`:

```dotenv
APP_NAME="ClassFlow LMS"
APP_ENV=local
APP_DEBUG=false
APP_URL=http://localhost:8000
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=classflow
DB_USER=root
DB_PASSWORD=
SESSION_SECURE=false
UPLOAD_MAX_MB=10
```

Replace the example database credentials with your actual credentials. If your database listens on port 3307, set `DB_PORT=3307`. For local HTTP use `SESSION_SECURE=false`; HTTPS deployments should enable secure cookies. Never commit `.env` or real credentials.

Ensure `storage/` is writable by PHP. Configure PHP's `upload_max_filesize` and `post_max_size` to accommodate the application upload limit. Keep PHP and MySQL timezone settings consistent so assignment deadlines are interpreted correctly.

### 4. Create the initial administrator

Return to the repository root and run the administrator setup script (requires the corrected bootstrap path):

```bash
cd ..
php database/create_admin.php admin@example.com "System Administrator"
```

The script prints a generated password. Store it securely and use it to log in. Do not publish actual passwords in the repository or presentation. Create teacher and student accounts from the administrator workspace.

### 5. Run the application

From the repository root:

```bash
cd classflow
php -S localhost:8000 -t public
```

Open [http://localhost:8000](http://localhost:8000) in your browser. The built-in server is for development and demonstration only. For other web servers, configure the document root to `classflow/public` and route application requests to `index.php` while serving static assets normally.

### 6. Run the available checks

From the `classflow/` application directory:

```bash
composer check
php tests/dashboard_deadline.php
php tests/v13_lists.php
```

The smoke script checks bootstrap, CSRF generation, password hashing, and attempts database connectivity. Confirm that its output explicitly reports a successful database connection; a missing database may not produce a nonzero exit status. These scripts do not replace browser-based integration testing.

## Screenshots

Capture screenshots from the final running application using fictional demonstration records.

### Login Screen
![Login screen](docs/screenshots/01-login.png)
### Administrator Dashboard
![Administrator dashboard](docs/screenshots/02-admin-dashboard.png)
### Account Management
![Account management](docs/screenshots/03-admin-accounts.png)
### Course and Section Management
![Course management](docs/screenshots/04-admin-courses.png)
![Section management](docs/screenshots/05-admin-sections.png)
### Teacher Workspace
![Teacher dashboard](docs/screenshots/06-teacher-dashboard.png)
![Teacher section](docs/screenshots/07-teacher-section.png)
![Assignment submission](docs/screenshots/08-teacher-assignment-submission.png)
![Submission and grading](docs/screenshots/09-teacher-grading.png)
### Student Workspace
![Student dashboard](docs/screenshots/10-student-dashboard.png)
![Section enrollment](docs/screenshots/11-student-enrollment.png)
![Assignment submission](docs/screenshots/12-student-assignment-submission.png)
![Released feedback](docs/screenshots/13-student-feedback.png)

## Known Limitations

- The application is an academic MVP, not a production-hardened or enterprise-scale LMS.
- Students submit one final file per assignment; resubmission and version history are outside the current scope.
- The upload service supports PDF, PNG, JPEG, TXT, ZIP, and DOCX files, with a configurable size limit (10 MB by default).
- Self-registration, self-service password recovery, automated notifications, quizzes, and advanced analytics are outside the implemented scope.
- Dashboard summaries are available; comprehensive downloadable reports are not part of the MVP.
- Dedicated model/repository layers and comprehensive automated integration tests are not implemented in the audited baseline.
- Local storage and external frontend CDN resources require appropriate deployment configuration.

## Future Improvements

- Add account recovery, password changes, login rate limiting, and audit trails.
- Introduce assignment resubmission policies and submission history.
- Add course announcements, deadline notifications, and richer reporting.
- Extract complex persistence and business rules into dedicated repositories or services where beneficial.
- Expand automated integration, authorization, and accessibility testing.
- Add deployment configuration, backup procedures, and scalable file storage for production use.

## Project Status

Individual academic capstone MVP. 
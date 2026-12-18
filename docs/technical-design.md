# ClassFlow LMS — Technical Design Notes

## Scope and implementation baseline

These notes describe the audited final archive. Verify any subsequent manual changes against the submitted Git revision. The system is a server-rendered PHP application, not a REST API or a full framework-based LMS.

## Code map

Paths below are relative to the repository root.

| Component | File | Responsibility |
| --- | --- | --- |
| Entry point | `classflow/public/index.php` | Match HTTP request to route and dispatch controller action; handle unexpected errors |
| Bootstrap | `classflow/bootstrap/app.php` | Autoloading, environment loading, sessions, security headers, helper functions |
| Routes | `classflow/routes/web.php` | HTTP method, URL pattern, controller class and action |
| Shared controller | `classflow/app/Controllers/BaseController.php` | POST/CSRF checks, input and identifier validation, common exception handling |
| Authentication | `classflow/app/Controllers/AuthController.php` | Login, logout, role-based navigation |
| Administration | `classflow/app/Controllers/AdminController.php` | Accounts, courses, sections |
| Teaching | `classflow/app/Controllers/TeacherController.php` | Section resources, assignments, submissions and grades |
| Student learning | `classflow/app/Controllers/StudentController.php` | Enrollment, coursework access, submission and feedback |
| Database | `classflow/app/Core/DB.php` | Centralized PDO connection and query helpers |
| Security | `classflow/app/Core/Security.php` | Sessions, authorization, CSRF and response helpers |
| Uploads | `classflow/app/Core/Upload.php` | File validation, randomized storage and file delivery |
| Rendering | `classflow/app/Core/View.php` | PHP template rendering |
| Dashboard | `classflow/app/Services/DashboardService.php` | Role-specific summary data |
| Listings | `classflow/app/Services/ListQuery.php` | Query parameter handling and list controls |
| Schema | `database/schema.sql` | Eight relational tables and constraints |

## Design decisions and tradeoffs

Native PHP keeps framework complexity low and makes request dispatch, inheritance and database access visible for academic discussion. Section-level ownership scopes coursework to the actual teaching group rather than an entire course. A single users table simplifies authentication across roles; role-specific constraints must also be checked in application logic. A separate grades table allows teachers to save draft feedback and explicitly release it. One final submission per assignment reduces workflow complexity but prevents version history.

## OOP and SOLID evidence

Show the abstract `BaseController` and the four subclasses to explain inheritance and shared protected methods. Show private PDO connection management in `DB` for encapsulation, and its query helpers for abstraction. The front controller's dynamic dispatch is a limited example of uniform treatment of controller objects; do not present it as proof of interface-based substitutability.

SRP is partially applied through focused utilities and services, although controllers retain multiple responsibilities. OCP is partially supported by configurable route dispatch; adding a route still requires changing the route configuration. The front controller and MVC-inspired structure are demonstrable patterns. Cached PDO reuse is Singleton-like, not necessarily a strict Singleton. The audited baseline does not implement Repository, Observer or Strategy patterns explicitly.

## Submission-to-feedback flow

```mermaid
sequenceDiagram
    actor Student
    participant SC as StudentController
    participant U as Upload
    participant DB as Database helper / MySQL
    actor Teacher
    participant TC as TeacherController
    Student->>SC: Submit assignment file
    SC->>DB: Check enrollment, assignment and deadline
    SC->>U: Validate and store file
    SC->>DB: Record final submission
    Teacher->>TC: Review submission and enter score/feedback
    TC->>DB: Verify section ownership and save grade
    Teacher->>TC: Release grade
    TC->>DB: Update release status
    Student->>SC: View coursework
    SC->>DB: Retrieve released grade and feedback
    SC-->>Student: Display result
```

This is a conceptual successful-path sequence; the final code is authoritative for detailed method calls and exception paths.

## Security and data integrity

Password hashing, prepared statements, session regeneration, CSRF checks, role checks, section ownership/enrollment checks, output escaping, MIME/size checks and protected uploads provide a baseline. Database foreign keys and unique constraints independently prevent duplicate enrollment, duplicate final submissions and duplicate grade records. This is not a production security certification.

## Diagram verification before submission

Compare the existing UML images to the actual code. Remove or mark conceptual classes that do not exist as PHP classes. Use generalization for the four controller subclasses, dependencies for helper/service usage, and ERD cardinalities for database relationships. Do not confuse database entities with implemented PHP entity classes. Confirm the use case and activity image links are correctly named.

# ClassFlow LMS — Software Design and UML Verification

## Verification basis
19 December 2026. The public repository displayed 29 commits and the revised README. The live database schema was retrieved and its eight tables and foreign keys match the audited archive. The full live PHP tree and exact latest commit were not independently retrieved: implementation diagrams are based on `classflow_final.zip`, not a certified snapshot of the latest main branch. Compare any subsequently modified controller signatures and dependencies before replacing diagrams.

## Artifact inventory
| Artifact | Purpose |
|---|---|
| classflow-class-diagram | Implementation classes, visibility, inheritance and static dependencies |
| classflow-use-case-diagram | Implemented actor goals |
| classflow-activity-diagram | Submission and grading workflow with validation decisions |
| classflow-sequence-diagram | Successful submission, teacher grading and subsequent student retrieval |
| classflow-erd | Physical schema, all columns and ten foreign keys |
| classflow-architecture | Simplified request and data flow |

PNG files are compatible with existing README image links; SVG versions are scalable. Graphviz DOT sources are provided for five diagrams; the sequence SVG is editable vector source. Diagrams intentionally omit nonessential implementation details. The activity is a simplified UML-style workflow with actor names in actions rather than swimlanes; the sequence combines Security/Upload and DB/MySQL lifelines and abstracts rendering and redirect hops.

## Corrections to original diagrams
- Original domain classes User, Student, Teacher, Administrator, Course, Assignment, Submission and Grade are conceptual; no corresponding implemented entity classes exist. Replace the implementation class diagram rather than claiming these are PHP classes.
- Section is the unit of enrollment, teacher assignment and coursework. Course is a parent record, not the direct container of assignments/materials.
- Use a role field in users rather than database inheritance. All child foreign keys are mandatory. A parent can have zero or many child rows except submissions to grades, which is zero or one (unique submission_id).
- Remove notifications, edit-submission, system settings and dedicated report generation from implemented use cases. Dashboard statistics are supported. Feedback is optional and stored with the grade.
- Model grade release as a stored status and subsequent authorized student retrieval, not a push message.
- In the original class diagram, filled diamonds imply composition (exclusive whole-part ownership and lifecycle semantics); these are not justified by foreign keys with RESTRICT alone. The implementation diagram uses dashed usage dependencies instead.

## Notation guide
- Generalization: solid line with hollow triangle pointing to BaseController. It has four concrete subclasses.
- Dependency: dashed open arrow from a class using another class toward the supplier. Static calls do not establish object ownership or multiplicity.
- Visibility: + public, # protected, - private. Static members explicitly marked {static} (text equivalent to underline); abstract class marked «abstract». No invented associations between controller objects and entity classes.
- Use cases: ovals in system boundary, actors outside (stereotyped text notation), solid undirected associations. Authentication is a precondition for protected use cases, not necessarily an included login transaction on every action. No include/extend is asserted without reusable mandatory or conditional behavior.
- Activity: filled start circle, bullseye-style end, rounded actions, decision diamonds and guarded branches. Error and retry paths are simplified.
- Sequence: dashed vertical lifelines, solid call arrows, dashed response arrows. Independent requests separated by a divider; successful path only.
- ERD: two bars mean exactly one, circle with crow's foot means zero or many, circle with bar means zero or one. PK/FK/UQ indicate primary/foreign/unique keys. Composite unique constraints included. All FK deletions are RESTRICT. ERD is not a PHP class diagram.

## OOP evidence and limitations
| Principle | Evidence | Assessment |
|---|---|---|
| Encapsulation | Core/DB.php private static $pdo; TeacherController private section() and assignment() | Demonstrated |
| Abstraction | abstract BaseController and DB query methods | Demonstrated |
| Inheritance | Auth/Admin/Teacher/StudentController extend BaseController | Demonstrated |
| Polymorphism | public/index.php dynamically instantiates route-selected controller and invokes action | Limited uniform dispatch; no shared overridden action contract |
| SRP | View renders, Upload handles file operations, ListQuery handles list queries | Partial; controllers still combine business logic and persistence |
| OCP | routes/web.php maps new routes/actions without changing dispatcher algorithm | Partial; configuration and existing code can still require changes |
| LSP | No meaningful common overridden contract exercised | Not established |
| ISP | Interfaces directory placeholder | Not established |
| DIP | Direct static calls to concrete utilities | Not established |

## Patterns
- Front Controller: public/index.php is central HTTP entry and dispatch point (architectural pattern).
- MVC-inspired architecture: role controllers, PHP views, services and centralized PDO access; no dedicated model/repository classes.
- Singleton-like connection reuse: DB::connection caches PDO in a private static property; not strict GoF Singleton (no enforced single DB object).
- Facade-like API: DB wraps prepared query operations, but not a formal GoF Facade claim.
- Behavioral candidates for future design: Strategy for alternative grading/calculation policies, Observer for future event-based notifications, Template Method for standardized controller workflows. These are proposals, not currently established GoF implementations. BaseController::execute uses a callback and reusable error handling; it is not a classic Template Method with subclass hooks.
- Factory, Abstract Factory, Builder, Prototype, Adapter, Bridge, Composite, Decorator, Flyweight, Proxy, Command and other patterns should not be claimed without additional code evidence.

## Source walkthrough for defense
1. public/index.php + routes/web.php: front controller and route-driven dispatch.
2. app/Controllers/BaseController.php + one concrete controller: abstraction, inheritance, protected validation helpers.
3. app/Core/DB.php: encapsulation, PDO reuse and prepared queries.
4. app/Services/ListQuery.php: reusable listing logic and partial SRP.
5. app/Controllers/StudentController.php submit(): role/enrollment checks, deadline, one final submission, upload and database insert.
6. app/Controllers/TeacherController.php grade(): ownership, score/status validation and grade upsert; StudentController::detail() retrieves released grades.
7. database/schema.sql: foreign keys, unique constraints and score check.

## Integration
Copy docs/uml files into repository docs/uml, replacing four existing PNGs after review. Add links to classflow-erd.svg, classflow-architecture.svg and this report in README. Keep conceptual diagrams only if clearly labeled as historical. Check the latest source for any modifications to methods, then commit documentation. No runtime or browser integration test was performed in this phase.

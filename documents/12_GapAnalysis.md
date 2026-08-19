# Gap Analysis — Group 12: Enterprise Leave Management System

> **Original requirement source:** 12.md — lecturer analysis  
> **Student update:** TTTN_Nhom_12_DeCuongChiTiet.docx  
> **Review date:** 16/08/2026

---

## 1. Project Information

| Field | 12.md (Original) | TTTN Docx (Student Update) | Status | Notes |
|---|---|---|---|---|
| Topic title | Company Employee Leave Management System | Enterprise Leave Management System Containerized on Cloud with Multi-Level Approval Workflow and AI Chatbot | ✅ Extended | The new title is more descriptive and reflects the added scope of containerization and AI integration. |
| Team | Pham Quan Tuong (Leader), Kieu Ngoc Thien, Le Van Thong | Same | ✅ Match | No changes to team composition. |
| Class | D23TXCN08-K | D23TXCN08-K | ✅ Match | Confirmed. |
| Tech stack | Laravel, RESTful API, MySQL, Docker | Laravel, RESTful API, MySQL, Docker, Nginx (added), Cloud AWS/GCP (added), AI Chatbot (added) | ✅ Extended | Nginx resolves the previously identified missing Web Server. Cloud and AI Chatbot are new additions aligned with the extended scope. |

---

## 2. Weaknesses Identified in 12.md — Has the Student Addressed Them?

| No. | Weakness (12.md) | Content in TTTN Docx | Status | Notes |
|---|---|---|---|---|
| 1 | Missing Web Server in Docker stack (PHP-FPM cannot serve HTTP directly) | Nginx added explicitly as Web Server/Reverse Proxy (Section 4.3, Technology Table) | ✅ Resolved | This was the most critical infrastructure gap. The explicit inclusion of Nginx in both the scope section and the technology table demonstrates awareness of the issue. |
| 2 | Shallow business logic — only basic CRUD, lacks real HR complexity | Multi-level approval workflow, delegation, and day calculation (holidays, weekends, half-day) are now described | ✅ Improved | The document shows meaningful progress. However, deeper rules such as accrual and correction flows are still absent, limiting the overall business logic depth. |
| 3 | Missing business rules — no accrual logic, public holiday calendar, or half-day handling | Holiday, weekend, and half-day handling mentioned (Sections 5.2, 11.2). Accrual engine still not specified | ⚠️ Partial | Half-day and holiday handling are now referenced, which addresses two of the three sub-issues. Leave accrual remains unaddressed and should be clarified before implementation begins. |
| 4 | No reporting — no payroll export or leave analytics | Reporting mentioned only under future directions (Section 14), not a core deliverable | ❌ Not resolved | Deferring reporting to a future phase is an acceptable scoping decision for an internship project, but the document should acknowledge this limitation explicitly when stating expected outcomes. |

---

## 3. Push-Back Questions from 12.md — Has the Student Answered Them?

| No. | Push-back question (12.md) | Response in TTTN Docx | Status | Notes |
|---|---|---|---|---|
| Q1 | Which Web Server acts as reverse proxy in Docker? | Nginx — stated in Section 4.3 and the Technology Table | ✅ Answered | Clear and complete. Nginx role is well defined in the technology table. |
| Q2 | How is leave balance calculated — monthly accrual, tenure-based, or fixed? What happens to unused balance at year end? | Only states "manage balance per leave type" — no mechanism for accrual or carry-over explained | ❌ Not answered | This is the highest-priority open question. Without a defined balance model, the implementation team has no shared understanding of how the core data will behave. |
| Q3 | Does each leave type (Annual, Sick, Unpaid, Maternity) have its own configurable policy? | Multiple leave types mentioned (Sections 4.2, 5.1) but no per-type rules described | ⚠️ Partial | The types are listed but their rules are not differentiated. For example, sick leave may require a medical attachment while annual leave does not — this distinction is absent. |
| Q4 | Are weekends and public holidays excluded from day count? How is half-day tracked? | Sections 5.2 and 11.2 address weekends, holidays, and half-day calculation | ✅ Answered | Adequate for the current scope. The team should define the public holiday data source (hardcoded list, admin-configurable table, or external API) during design. |
| Q5 | If multiple staff request leave for the same period, is team coverage checked? | Absent entirely from the document | ❌ Not answered | Team coverage enforcement is a common enterprise requirement. If the team chooses to exclude it, the document should state this explicitly as an out-of-scope decision rather than leaving it unaddressed. |
| Q6 | If the manager is on leave, who approves? Is delegation manual or automatic? | Sections 5.5 and 6.3 describe manual delegation with a defined validity period | ✅ Answered | The delegation model is clear: manual setup by the manager with a configurable validity window. Automatic deactivation on expiry is also mentioned. |
| Q7 | Who can correct an already-approved leave? Is there an immutable audit trail? | Absent entirely — no mention of correction flow or audit logging | ❌ Not answered | Audit logging is a baseline expectation for any system handling HR data. The omission of even a basic change log is a gap that should be addressed in the design phase. |

---

## 4. Database Coverage — Missing Tables Identified in 12.md vs. Student Docx

| Missing table (per 12.md) | Present in TTTN Docx | Status | Notes |
|---|---|---|---|
| leave_types | Implied | ⚠️ Implied | Referenced functionally in Section 5.1 but not defined as a schema entity. The team should confirm field structure (name, code, is_paid, max_days) during design. |
| leave_policies | Vague | ⚠️ Vague | The word "policy" appears multiple times but no fields or rules are described. Without explicit policy fields, the system cannot enforce per-type rules in code. |
| leave_accrual_log | Absent | ❌ Absent | No reference to monthly credit history anywhere in the document. If the team uses fixed allocation, this table may not be needed — but that decision must be stated. |
| public_holidays | Implied | ⚠️ Implied | Section 5.2 states that holidays are excluded from day count. The team must decide how holidays are stored: admin-managed table or hardcoded calendar. |
| approval_step | Implied | ⚠️ Implied | Required for multi-level approval to function. The document describes the workflow but does not define the underlying table structure. |
| delegation | Implied | ⚠️ Implied | Delegation behavior is described in Sections 5.5 and 6.3. Table fields (delegator, delegate, valid_from, valid_to) should be included in the ERD. |
| audit_log | Absent | ❌ Absent | Completely absent. No rationale for omission is given. Even a minimal log (record_id, action, actor_id, timestamp) should be included for HR data integrity. |
| notifications | Partial | ⚠️ Partial | Email dispatch is in scope, but there is no mention of tracking delivery state (sent, delivered, failed, read). This limits the ability to diagnose notification failures. |

> Note: The student document contains no Database Design section. Section 7 lists core features but includes no ERD or table definitions. A minimal ERD should be produced before coding begins.

---

## 5. Feature Recommendations from 12.md — Included by the Student?

### 5.1 Business Features

| Feature (12.md) | In TTTN Docx | Status | Notes |
|---|---|---|---|
| Leave Accrual Engine (monthly credit, tenure-based, carry-over) | Not mentioned | ❌ Missing | This is the most operationally significant gap. Even a simplified model (fixed annual allocation with no accrual) should be stated explicitly so the team knows what to build. |
| Leave Type Policy Manager (max consecutive days, notice period, attachment required) | Mentioned as "manage leave types and policies" but no specific fields | ⚠️ Vague | The field list needs to be defined. Without it, the admin interface and validation logic cannot be designed consistently. |
| Working Calendar and Holiday Registry | Weekends and holidays addressed in Section 5.2 | ✅ Present | Present at a functional level. Implementation detail (data source for holidays) should be confirmed. |
| Team Headcount Guard | Not present | ❌ Missing | A conscious decision to exclude this feature should be documented. Its absence means the system cannot prevent an entire team from being on leave simultaneously. |
| Multi-Level Approval Engine | Core deliverable (Sections 5.4, 6.2, Feature No. 4) | ✅ Present | Well-defined. The team should specify the escalation rule (e.g., requests exceeding three days go to a second approver) in the design document. |
| Out-of-Office Delegation | Core deliverable (Sections 5.5, 6.3, Feature No. 5) | ✅ Present | Well-defined. The automatic deactivation on return date is a useful detail that should be confirmed in the data model. |
| Leave Correction and Audit Trail | Not mentioned | ❌ Missing | Correction by HR and an accompanying audit trail are standard requirements in any leave system that affects payroll. Their absence is a risk if the system is used in a real organization. |
| Payroll Export | Listed only under future directions (Section 14) | ❌ Out of scope | Acceptable for an internship project. The document should note that the absence of payroll export limits real-world deployment. |
| Self-Service Balance Snapshot | AI Chatbot handles balance queries (Section 5.7) | ⚠️ Partial | The chatbot provides a conversational balance lookup, which partially fulfills this requirement. A traditional dashboard view of current balance and history is not mentioned. |

### 5.2 Analytics and Reporting

| Feature (12.md) | In TTTN Docx | Status | Notes |
|---|---|---|---|
| Team Absence Dashboard | Future directions only (Section 14) | ❌ Out of scope | Reasonable to defer for an initial internship scope. Noting the absence in expected outcomes would improve transparency. |
| Absenteeism Pattern Reports | Not present | ❌ Out of scope | Requires historical data and aggregation logic. Appropriate to exclude from the first phase. |
| Leave Liability Report | Not present | ❌ Out of scope | Finance-facing feature requiring integration with payroll data. Out of scope is acceptable; should be stated as a known limitation. |

### 5.3 Notifications and Communication

| Feature (12.md) | In TTTN Docx | Status | Notes |
|---|---|---|---|
| Email Notification | Core feature (No. 6), test plan Section 11.6 | ✅ Present | Clearly scoped and included in the test plan. The team should confirm whether email is synchronous or queued via a worker. |
| Telegram / Slack Integration | Excluded (Section 4.4) — future extension only | ❌ Excluded from scope | The exclusion is explicitly stated in Section 4.4, which is good practice. |
| Quick-Action Approval via email or chat link | Not mentioned | ❌ Missing | This feature simplifies manager workflow significantly. While not essential for an internship project, its absence means managers must log in to act on every request. |
| Reminder and SLA Escalation (auto-remind after 24 hours) | Not mentioned | ❌ Missing | Without reminders, pending requests may stall indefinitely. A simple scheduled job could address this and would be a good demonstration of queue usage. |

### 5.4 AI and Smart Features

| Feature (12.md) | In TTTN Docx | Status | Notes |
|---|---|---|---|
| AI Workload Risk Predictor | Excluded (Section 4.4) | ❌ Excluded from scope | Appropriate exclusion. This feature requires sprint/project data that is outside the system's domain. |
| AI HR Chatbot — balance query | Core feature (No. 7), Sections 5.7, 6.4 | ✅ Present | Scope is clearly bounded: read-only balance lookup, no approval capability. The team must specify the underlying technology (rule-based, RAG, or API call) in the design document. |
| Anomaly Detection (ML pattern flagging) | Excluded (Section 4.4) | ❌ Excluded from scope | Appropriate exclusion. Requires a sufficient volume of historical leave data that would not be available during development. |

### 5.5 Security and Compliance

| Feature (12.md) | In TTTN Docx | Status | Notes |
|---|---|---|---|
| OWASP Top 10 protection | Not explicitly stated | ❌ Missing | The document mentions RBAC and TLS but does not reference OWASP. At minimum, the team should address IDOR (accessing another user's leave records), broken access control, and SQL injection prevention. |
| Enterprise SSO (OAuth2/OIDC, Azure AD) | Section 4.4 — consideration for extension, not required | ⚠️ Deprioritized | Acceptable for an internship project. The team should confirm the authentication mechanism (session-based, Laravel Sanctum tokens, or JWT). |
| RBAC per role (Admin, Manager, Staff) | Section 8.3 — stated | ✅ Present | Three roles defined. The team should verify that role enforcement is applied at the API layer, not only in the frontend. |
| Full Audit Logging (actor, timestamp, change diff) | Not mentioned | ❌ Missing | Absent from the document. A minimal implementation logging who changed what and when would satisfy HR data governance expectations. |
| Data Encryption (PII at rest, TLS in transit) | TLS stated (Section 8.3). PII encryption not mentioned | ⚠️ Partial | TLS in transit is covered. Encryption of PII fields at rest (names, contact details, medical attachment references) is not addressed. |

### 5.6 Cloud and Deployment

| Feature (12.md) | In TTTN Docx | Status | Notes |
|---|---|---|---|
| Complete Docker stack (Nginx + Laravel + MySQL + Redis) | Nginx, Laravel, MySQL present. Redis not mentioned | ⚠️ Incomplete | If email is sent synchronously (blocking the HTTP request), Redis is not strictly required. However, if a queue worker is used for async dispatch, Redis must be added to the Docker Compose configuration. |
| Queue Processing (Redis + Laravel Queue) | Not mentioned | ❌ Missing | Closely related to the Redis gap above. The team should decide on a notification dispatch model before implementation to avoid retrofitting the architecture later. |
| Infrastructure as Code (Terraform) | Not mentioned | ❌ Out of scope | Appropriate to exclude from an internship project. Docker Compose for local and Cloud console for deployment is a reasonable alternative. |
| Automated DB Backups | Not mentioned | ❌ Missing | Should be addressed at least at the documentation level. Cloud providers (AWS RDS, GCP Cloud SQL) offer automated backups; the team should note whether they intend to use managed database services or self-hosted MySQL containers. |

---

## 6. Summary — What Remains Missing Relative to Original Requirements

### Missing Entirely (not referenced in the student document)

| Item | Description | Notes |
|---|---|---|
| Leave Accrual Engine | Monthly credit logic, tenure bonus, year-end carry-over or forfeit rules | The highest-priority gap. Even a minimal decision (fixed allocation for this phase) must be documented. |
| Audit Log | Immutable record of all state changes with actor and timestamp | A baseline requirement for any HR system. Should be added to the data model before implementation. |
| Leave Correction Flow | HR corrects an erroneously approved leave, restores balance, and logs the change | Without this, data errors have no formal resolution path. |
| Team Headcount Guard | Pre-approval check that department coverage remains above a configured minimum | An important business rule. If excluded, the document should state the business risk. |
| Redis and Queue Worker | Required for async email, scheduled accrual cron jobs, and notification queuing | Depends on the notification dispatch model chosen by the team. |
| Quick-Action Approval | Approve or reject directly from email without opening the system | An optional but practical enhancement to manager workflow. |
| Reminder and SLA Escalation | Auto-remind manager if request is unactioned after a defined period | Prevents stalled approvals; achievable with a simple Laravel scheduler job. |
| OWASP Top 10 | Only RBAC and TLS stated — specific vulnerabilities not addressed | The team should map at least three to five relevant OWASP items to their implementation. |
| Database Design or ERD | No entity-relationship diagram or table list provided in the document | Must be produced before coding begins to align all team members on the data structure. |

### Present but Insufficiently Detailed

| Item | Specific gap | Notes |
|---|---|---|
| Leave policy per type | "Policy" mentioned but no fields defined: max consecutive days, notice period, attachment required | Field definitions are needed to implement the admin configuration interface. |
| Leave balance mechanics | Not clarified: fixed allocation or accrual? Carry-over or forfeit at year end? | The team must make this decision explicit before designing the leave_balance table. |
| AI Chatbot implementation | Scope stated (balance queries only) but underlying technology not described | The committee will likely ask whether the chatbot uses an LLM API, a retrieval model, or simple rule-based query matching. |
| Notification delivery tracking | Email is sent but no delivered/failed/read state tracked | A delivery status column in the notifications table would be sufficient for basic tracking. |

### Resolved Compared to Original Proposal

| Item | How resolved | Notes |
|---|---|---|
| Nginx Web Server in Docker | Explicitly added in Section 4.3 and the technology table | Directly addresses the originally identified infrastructure gap. |
| Multi-Level Approval | Workflow described in Sections 5.4 and 6.2 with a dedicated test plan | Good coverage. Escalation rules should be specified numerically (e.g., exceeding three days triggers a second approver). |
| Out-of-Office Delegation | Mechanism described in Sections 5.5 and 6.3 with a dedicated test plan | Manual delegation with validity window is a practical and well-scoped solution. |
| Half-day and holiday calculation | Addressed in Section 5.2 | Acknowledged. Data source for holidays remains to be confirmed. |
| AI Chatbot scope boundary | Clearly defined: read-only balance query, no approval capability | The explicit restriction prevents scope creep and sets clear expectations for testing. |
| Cloud deployment | AWS or GCP included in technical scope (Section 4.3) | A practical addition that aligns with industry deployment standards. |

---

## 7. Overall Assessment

| Criterion | Assessment | Notes |
|---|---|---|
| Scope fit for internship level | Scope is reasonable and not overextended. Core deliverables are clearly defined. | The team has made deliberate choices about what to include and exclude, which is a positive sign of planning maturity. |
| Resolution of main weaknesses | Web Server issue resolved. Multi-level approval and delegation are now better specified. | The two most structurally important additions (Nginx and multi-level approval) are now well covered. |
| Database design gap | No ERD or table definitions provided — a significant risk for implementation. | This is the most actionable item. Without an ERD, each team member may implement conflicting table structures. |
| Accrual and audit coverage | These two points, most emphasized in 12.md, remain unaddressed in the student document. | Both should appear in the design document at a minimum, even if implementation is deferred to a later phase. |
| Documentation quality | Eight-phase implementation plan, specific task assignments, and a test plan are present — an improvement over the original proposal. | The structured plan and test coverage sections demonstrate a more thorough approach than the initial submission. |

**Recommendations before the defense session:**

1. Clarify the leave balance mechanism: fixed allocation or monthly accrual? If accrual, define when the cron job runs and what the accrual rate is.
2. Include a minimal ERD with at least six to eight core tables so the committee can evaluate the data model.
3. Decide whether Redis is used. Async email dispatch requires a queue worker; if Redis is excluded, explain the alternative.
4. Reference at least two or three specific OWASP Top 10 items that apply to the system (for example, IDOR on leave requests, SQL injection prevention, broken access control).
5. Specify the AI Chatbot technology: rule-based query, retrieval-augmented generation, or a call to an external API such as OpenAI.

---

*Reviewed by course supervisor — 16/08/2026*

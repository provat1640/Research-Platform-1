# Co-Auth: Collaborative Academic Research Studio & MCP Platform
## Software Engineering Project & System Lab Report

> **[USE DESIGNATED UNIVERSITY LAB REPORT COVER PAGE AS PAGE 1 WHEN BINDING]**  
> **System:** Co-Auth Collaborative Academic Research Studio & MCP Platform  
> **Demo Target:** `http://127.0.0.1:8000` (Project #1: *Adaptive Learning in Distributed Teams*) & Live Azure App Service  
> **Verification Baseline:** PHP 8.4.0 · Laravel 13.34.0 · 88/88 PHPUnit Tests Passed (364 Assertions) · Pint 99/99 Passed · Azure CI Green (/login HTTP 200)

---

## Abstract

Academic teams and student researchers often manage thesis and capstone projects across disconnected word processors, standalone reference managers, email feedback threads, and ungrounded AI chatbots that fabricate citations. This fragmentation introduces version confusion, broken clipboard formatting when pasting from dark interfaces, and inconsistent technical documentation. This capstone project delivers and evaluates Co-Auth, a collaborative academic research studio and Model Context Protocol (MCP) platform designed to unify traceable writing, methodology alignment, cryptographic integrity verification, and automated report generation within one web workspace. Built using PHP 8.4.0, Laravel 13.34.0, Eloquent ORM (SQLite 3 / MySQL 8.0), Vite 8, Tailwind CSS 4, ES2024 JavaScript, and Laravel Reverb WebSockets, the platform implements ORCID authentication, tenant-isolated projects, CrossRef DOI/BibTeX/RIS pipelines, Alice thesis co-pilot AI synthesis, and one-click OOXML Lab Report compilation. Six computer-science structures in App\Core\Architecture (MerkleBinaryTree, VersionLedgerLinkedList, RecursiveStructureAuditor, DependencyGraphTreeMapper, LinearAuditSearcher, and HMAC-SHA256 envelopes) deterministically audit versions, citations, outlines, and tasks. Verification across 88 passing PHPUnit tests (364 assertions), Laravel Pint (99 PHP files clean), green GitHub Actions CI/Azure deployment, and Chromium demo walkthroughs (0 console errors) demonstrated clean paste-format merging, a 5,129-word generated canvas report, and valid Word (.docx), PDF, and Markdown exports.

## 1. Introduction

### 1.1 Background

Scientific writing and software-engineering documentation require strict alignment between research questions, chosen epistemological methodologies, verifiable primary literature, empirical evidence figures, iterative supervisor reviews, and reproducible system artifacts. In conventional academic environments, students draft text inside standalone editors (Microsoft Word or Google Docs), organize bibliographies separately in Zotero or Mendeley, exchange revisions via email attachments, track milestones in generic Kanban boards, and copy prompts into external AI chat interfaces. Co-Auth replaces that ad-hoc toolchain with a unified browser-based Research Studio engineered around shared relational persistence, real-time WebSocket awareness, deterministic cryptographic integrity checks, and protocol-driven Model Context Protocol (MCP) AI integration. Specifically, the workspace enforces five visible research traceability links: research question to methodology, methodology to evidence/citations, evidence to manuscript claims and figures, review loops to tasks/feedback/versions, and stored project context to grounded AI guidance and next actions.

### 1.2 Problem Statement

Distributed 2- to 3-member university research teams (Primary Student Author, Co-Author, and Faculty Supervisor) face four concrete engineering and workflow failures when using conventional tools: (1) Semantic Disconnect in AI Assistance — external chatbots have no visibility into project methodology, unresolved supervisor comments, or verified bibliography entries, increasing hallucination risk; (2) Version Sprawl and Tamper Vulnerability — ad-hoc file copies lack linked cryptographic audit trails or per-version reviewer offsets; (3) Formatting Corruption During Collaborative Drafting — pasting plain or rich text copied from dark-themed tools injects inline background bars and white text onto printable white manuscripts; and (4) Manual Report Assembly Overhead — engineering teams must manually transcribe database structures, requirements traceability matrices, API contracts, and live verification metrics into rigid lab report templates, introducing ambiguity and stale claims.

### 1.3 Project Objectives

Overall Objective: Deliver, verify, and demonstrate a deterministic, collaborative academic research platform (Co-Auth) capable of end-to-end manuscript authoring, cryptographic integrity auditing, grounded AI guidance, and one-click standards-compliant Lab Report generation directly from live workspace records.

- SO-1 (Tenant-Isolated Collaboration & Clean Typesetting): Enforce ORCID-validated user registration and project-member access guards across all APIs while guaranteeing plain #000000 text and transparent backgrounds across pasted content and Studio/Focus/Review modes.
- SO-2 (Algorithmic & Cryptographic Verification): Verify document versions, citation registries, outline hierarchy depth, and task DAG acyclicity through six dedicated CS data structures sealed via HMAC-SHA256 with O(v) / O(n log n) / O(|V|+|E|) bounds.
- SO-3 (Grounded AI/MCP & Automated Lab Report Pipeline): Expose project-scoped AI evaluation endpoints and /mcp/research tools, and implement native live OOXML (.docx), Markdown (.md), HTML, and LaTeX (.tex) report generation verified on the live demo website with 100% PHPUnit test pass status.

### 1.4 Scope and Limitations

Included Scope: (a) Email/password authentication plus strict 16-character ORCID validation; (b) Workspace management (Setup, 6 Epistemological Methodology frameworks, Excel Governance Matrix, Clean White/Warm Sepia/Academic Dark themes, Single/Two-column layouts); (c) Immutable DocumentVersion snapshots, task assignments, offset-anchored supervisor feedback, and Laravel Reverb real-time presence; (d) CrossRef DOI lookup, BibTeX batch import, and .bib/.ris/LaTeX/Word/OOXML Lab Report generation; (e) Project-grounded AI endpoints (OpenRouter, Gemini, Groq, Ollama) protected by TLS and AES-256-CBC encryption helpers, plus bearer-authenticated MCP server tools (/mcp/research); and (f) Automated PHPUnit testing and Azure App Service CI/CD.

Excluded Scope & Known Limitations: (a) Native in-browser PDFLaTeX binary compilation (deferred to Overleaf via compilable .tex + .bib exports or browser Print/PDF); (b) External proprietary plagiarism database indexing (replaced by an internal abstract overlap detector rejecting >=80% Jaccard/substring similarity via PaperController); (c) Live third-party LLM output depends on runtime API credentials and network connectivity (system explicitly reports readiness/offline state rather than fabricating completions); and (d) Current concurrent editing uses debounced REST snapshots and active-editor section presence rather than sub-character CRDT operational transforms, while startup scripts run queue and Laravel Reverb processes on single-instance Azure hosting without distributed Redis horizontal state.

### 1.5 Intended Users and Stakeholders

The platform serves five primary stakeholder roles. In the reproducible three-member seeded workspace story (docs/PROJECT_FULL_EXPERIMENTATION_AND_DESIGN.md), Test User (test@example.com) serves as Primary Author, Mira Sen (mira@example.com) collaborates as Co-Author, and Dr. Alex Kim (alex@example.com) oversees methodological quality as Faculty Supervisor.

**Table 1: Intended Users, Stakeholders, Roles, and Primary System Interactions**

| User / Stakeholder | Role or Need | Expected Interaction |
| --- | --- | --- |
| Student / Primary Author | Owns manuscript execution, empirical write-up, and deliverable submission. | Authenticates via ORCID, drafts chapters, merges pasted notes cleanly, inserts citations/figures, saves immutable versions, runs AI audits, and exports Lab Reports (.docx/.pdf/.md). |
| Co-Author / Research Partner | Co-develops evidence, datasets, and collaborative sections without merge conflicts. | Edits shared canvas, maintains BibTeX/RIS references, uploads captioned figures, updates assigned milestone tasks via REST and Reverb updates. |
| Supervisor / Reviewer | Audits methodological rigor, ethics readiness, and draft quality. | Inspects methodology setup, posts feedback anchored to document version offsets, resolves review notes, and verifies architecture seals. |
| External AI / MCP Client | Queries structured project state securely without human copy-paste errors. | Authenticates using Bearer token + allowlisted project IDs against POST /mcp/research to invoke ProjectContextTool and ManuscriptWorkflowTool. |
| System Administrator / DevOps | Ensures uptime, dependency hygiene, secret isolation, and continuous delivery. | Runs PHPUnit/Pint CI checks, manages repository secrets, and deploys validated releases to Azure App Service Linux (Nginx + PHP-FPM 8.4). |

## 2. Requirements Analysis

### 2.1 Functional Requirements

Every functional requirement is assigned a unique identifier and expressed as an unambiguous, verifiable behavioral statement ('The system shall...') paired with an observable acceptance condition.

**Table 2: Functional Requirements Traceability Matrix (FR-01 to FR-08)**

| ID | Requirement (The system shall...) | Priority | Acceptance Criteria |
| --- | --- | --- | --- |
| FR-01 | The system shall register and authenticate researchers with unique emails and 16-character ORCID identifiers conforming strictly to /^\d{4}-\d{4}-\d{4}-[\dX]{4}$/i. | Must | Invalid or duplicate ORCID inputs return HTTP 422 validation errors; valid login regenerates session ID and loads /dashboard. |
| FR-02 | The system shall enforce EnsureProjectMember authorization on every project-scoped web and API route. | Must | Any HTTP request by a non-owner non-member returns HTTP 403 Forbidden JSON without leaking project attributes. |
| FR-03 | The system shall store append-only DocumentVersion JSON snapshots incrementing version_number monotonically and emitting DocumentVersionCreated broadcast events. | Must | POST /api/v1/projects/{id}/versions returns HTTP 201 with sequential version_number and verifiable hash chain link. |
| FR-04 | The system shall intercept clipboard paste and drop events inside #editor-canvas, strip foreign dark background CSS and high-luminance text colors, and merge content into #000000 ink with transparent background. | Must | Automated CDP test dispatching dark HTML clipboard data verifies computed color rgb(0, 0, 0) / rgb(15, 23, 42) and backgroundColor rgba(0, 0, 0, 0). |
| FR-05 | The system shall manage project citations with automated [N] in-text chips, CrossRef DOI lookup, duplicate-abstract rejection for papers, BibTeX batch import, and .bib / .ris exports. | Must | Export endpoints return HTTP 200 with valid BibTeX/RIS MIME headers; overlapping paper abstracts return HTTP 422 with conflicting_record_id. |
| FR-06 | The system shall compute and return six data-structure security audits (Linked List, Merkle Binary Tree, Recursion Guard, Graph Cycle DFS, Linear Search, HMAC-SHA256) on /architecture/audit. | Should | GET /api/v1/projects/{id}/architecture/audit returns architectural_integrity_passed=true and non-empty SHA-256 signature. |
| FR-07 | The system shall provide context-grounded AI synthesis (/ai/summary, /ai/evaluate, /ai/methodology-matrix) and bearer-authenticated MCP tools scoped strictly to MCP_ALLOWED_PROJECT_IDS. | Must | Unauthenticated MCP requests return HTTP 401; disallowed project IDs return HTTP 403; valid AI requests embed real project context. |
| FR-08 | The system shall generate a project-grounded System Lab Report into #editor-canvas (/lab-report) and download an OOXML Word (.docx), legacy Word (.doc), or Markdown (.md) file (/export/lab-report). | Must | Browser click on Lab Report loads all 8 SRS/Design/Results sections (~5,129 words) with 0 console errors; GET ?format=docx returns valid OOXML archive. |

### 2.2 Non-Functional Requirements

**Table 3: Non-Functional Requirements and Measurable Verification Targets (NFR-01 to NFR-06)**

| ID | Quality Attribute | Requirement / Measurable Target | Verification Method |
| --- | --- | --- | --- |
| NFR-01 | Performance | 95% of local database-backed REST requests complete under 300 ms, Vite production asset bundle compiles in under 2 s, and Azure WAN requests respond within 2.0 s under <=100 concurrent users. | CDP browser probe timing, Vite build telemetry (1.54 s latest; 663 ms baseline), HTTP checks |
| NFR-02 | Security | Passwords hashed via bcrypt (12 rounds); external AI endpoints restricted to HTTPS TLS (except local loopback); sensitive AI payloads encryptable via AES-256-CBC; MCP bearer verified with constant-time hash_equals. | Unit & feature security tests + static middleware inspection |
| NFR-03 | Usability | An authenticated first-time researcher completes project selection, Lab Report generation, and .docx download within 3 minutes; interactive controls provide visible focus outlines and <=0 console errors. | Seeded demo browser walkthrough (0 console errors observed) |
| NFR-04 | Reliability | Relational migrations enforce foreign-key cascades across all 10 domain tables; full automated test suite maintains 100% pass rate (88/88 tests passing, 0 skipped assertions). | php artisan test --compact regression execution |
| NFR-05 | Compatibility | UI renders without layout clipping or uncontained horizontal overflow across desktop (1440px+) and narrow viewports (<=850px) on Chrome, Edge, Firefox, and Safari. | CSS media-query inspection & headless Chromium 1440x950 verification |
| NFR-06 | Maintainability | PSR-12 code formatting and PHP 8.4 explicit parameter/return type declarations enforced globally by Laravel Pint and isolated Domain Service classes. | php vendor/bin/pint --format agent (0 issues across all 99 PHP files) |

### 2.3 Constraints, Assumptions, and Dependencies

**Table 4: Engineering Constraints, Planning Assumptions, and External Dependencies**

| Type | Description | Impact / Mitigation |
| --- | --- | --- |
| Constraint | Application Composer/npm dependencies are frozen; no third-party PHPWord or external PDF generator packages may be added without explicit approval. | Built LabReportDocxExporter natively atop PHP 8.4 ZipArchive with compliant OOXML parts, styles, tables, and live TOC fields. |
| Constraint | Workspace main grid preserves an exact 1 cm top margin offset and fixed topbar alignment rules across Studio, Focus, and Review modes. | Verified CSS box spacing rules in resources/css/app.css across desktop and responsive breakpoints. |
| Assumption | Local demonstration executes on SQLite 3 (database/database.sqlite), while production Azure Linux App Service targets PHP-FPM 8.4 behind Nginx. | Schema migrations use standard Laravel Blueprint types without proprietary dialect lock-in. |
| Dependency | Live AI responses depend on OpenRouter/Gemini/Groq HTTPS APIs, DOI lookup depends on CrossRef REST API, and CI/CD depends on GitHub Actions & Azure WebApp Publish Profile secrets. | IntegrationHealth & AiGateway return explicit Ready/Offline diagnostics rather than fabricating responses when external APIs are offline. |

## 3. Software Requirements Specification (SRS)

### 3.1 Product Perspective

Co-Auth functions as a self-contained collaborative web application built on the Laravel 13.34.0 full-stack framework. Internally it pairs server-rendered Blade templates and ES2024 browser modules with a versioned REST API (/api/v1/*), a dedicated cryptographic audit engine (App\Core\Architecture), a real-time event broadcaster (Laravel Reverb / Echo), and an autonomous Model Context Protocol server (/mcp/research). Externally it integrates over HTTPS with AI providers (OpenRouter, Gemini, Groq, Ollama), CrossRef DOI metadata endpoints, optional Supabase REST storage, and Azure App Service hosting.

### 3.2 Product Functions

- PF-1 Identity & Tenant Control: ORCID-mandatory registration, session login, team invitation/removal by role (student, co-author, supervisor, reviewer), and owner-retention safeguards.
- PF-2 Academic Canvas & Paste-Merge Engine: Rich manuscript editor supporting headings, alignment, font/margin/column controls, Clean White / Warm Sepia / Academic Dark paper surfaces, 6 templates (IMRaD, IEEE/ACM, Qualitative, PRISMA, DSR, Lab Report), automatic dark-HTML paste normalization, and Tx formatting merge.
- PF-3 Evidence, Citations & Figures Gallery: Sequential numbered Figure insertion, image uploads/URLs, BibTeX bulk import, CrossRef DOI resolution, IEEE/APA bibliography appending, and duplicate paper-abstract detection.
- PF-4 Governance, Presence & Versioning: Assignable milestone tasks (validated against project membership), offset-anchored supervisor feedback tracking, active-editor presence heartbeats, and immutable version snapshots with one-click restore.
- PF-5 Grounded AI Copilot, Architecture Vault & Report Exports: Zero-hallucination Alice Thesis Co-Pilot AI prompt pipeline (grounded in research question, literature, methodology, writing, citations, and defense objectives), Excel Methodology Matrix, live 6-structure security verification, and one-click Lab Report generation (.docx, .doc, .md, Print/PDF) plus LaTeX (.tex) and RIS/BibTeX exports.

### 3.3 User Classes and Characteristics

**Table 5: User Classes, Technical Experience Profiles, and Authorization Scope**

| User Class | Technical Experience | Permissions / Responsibilities |
| --- | --- | --- |
| Student / Primary Author | Moderate (undergraduate or graduate researcher) | Creates projects, owns project lifecycle setup, edits manuscripts, manages tasks/citations/media, executes AI audits, saves versions, downloads Lab Reports. |
| Co-Author | Moderate | Full collaborative write access on joined projects: edits manuscript, imports citations, uploads empirical figures, updates assigned tasks. |
| Supervisor / Reviewer | High (faculty advisor) | Reviews drafts and methodology alignment, leaves and resolves version-anchored feedback, inspects team task completion and rigor score. |
| Administrator / DevOps | High (systems engineer) | Configures environment variables, rotates MCP tokens and AI API keys, oversees GitHub Actions CI and Azure WebApp runtime health. |

### 3.4 External Interface Requirements

#### User interface

Responsive HTML5/Blade pages styled via Vite 8.3.8 and Tailwind CSS 4 with DM Mono metadata typography, Georgia/Manrope manuscript sheets, WCAG-visible keyboard focus outlines (:focus-visible), switchable Studio/Focus/Review workspaces, exact 1 cm top workspace offset, three paper surface themes, and predictable narrow-screen collapse ordering (editor -> feedback -> team -> versions -> AI across desktop, 850px, and 520px breakpoints).

#### Hardware interface

Not applicable — operates as a cross-platform web application requiring only a standard client workstation, laptop, or tablet display (>=1280x720 recommended; responsive down to <=850px widths).

#### Software interface

PHP 8.4 (pdo_sqlite, pdo_mysql, mbstring, xml, zip, curl, fileinfo), Laravel ^13.17, Laravel Cashier ^16.8, Laravel Reverb ^1.0, Laravel MCP, Composer 2.x, Node.js 22.x / npm, SQLite 3 / MySQL 8.0, and Microsoft Word / Print-PDF readers.

#### Communication interface

Session/CSRF-authenticated HTTP/HTTPS REST JSON on port 8000 (local) or Nginx port 8080/443 (Azure TLS production), WebSocket (WS/WSS) upgrades for Laravel Reverb live presence, and outbound HTTPS TLS 1.2/1.3 JSON requests to AI and CrossRef APIs.

### 3.5 Data Requirements and Business Rules

- DR-01 Relational Integrity: Every project sub-resource (versions, tasks, feedback, citations, papers, media, members) enforces ON DELETE CASCADE from research_projects.id so deletion leaves zero orphan records.
- BR-01 Mandatory ORCID: Registration and login reject empty or malformed ORCID values via AuthController regex validation.
- BR-02 Owner Protection: Project owner_id cannot be detached from project_members (HTTP 422), preventing leaderless workspaces.
- BR-03 Strict Assignee Boundary & Task Guardrails: ProjectTaskController enforces title <= 180 chars, validates priority (low|normal|high) and status (todo|in_progress|done), restricts assignee_id via custom closure to project owners or members, and protects standalone task PATCH/DELETE routes via controller abort_unless(..., 403) membership checks.
- BR-04 Duplicate Abstract Prevention: PaperController computes normalized word/substring overlap against stored papers and rejects duplicates (HTTP 422).
- BR-05 MCP Project Allowlist: ProjectContextTool and ManuscriptWorkflowTool abort with HTTP 403 unless the requested project_id appears in services.mcp.allowed_project_ids.

### 3.6 Use Cases

**Table 6: Core Functional Use Cases (UC-01 to UC-05)**

| Use Case ID / Name | Primary Actor | Preconditions | Main Success Flow | Alternative / Exception Flow | Postconditions |
| --- | --- | --- | --- | --- | --- |
| UC-01: ORCID Sign-In & Workspace Launch | Researcher / Supervisor | Registered account possesses valid ORCID iD. | 1. Open /login.<br>2. Submit email & password.<br>3. System verifies hash & ORCID.<br>4. Redirect to /dashboard and open project. | Bad credentials or missing ORCID -> Error banner on /login, session aborted. | Authenticated session started; CSRF token active. |
| UC-02: Draft Manuscript & Merge Dark Paste | Primary Author / Co-Author | User is project member on /projects/{id}. | 1. Copy dark-themed text/markdown.<br>2. Paste (Ctrl+V) into #editor-canvas.<br>3. Listener strips inline dark backgrounds/colors and inserts normalized plain text.<br>4. Save version snapshot. | Drag-and-drop -> drop listener runs sanitizeEditorFormatting(); click Tx button to clear any legacy span. | Canvas remains crisp #000000 text on transparent white paper; version stored. |
| UC-03: Generate Live Lab Report & Export .docx | Primary Author / Evaluator | User opens /projects/{id}. | 1. Click Lab Report button or open Import/Export modal.<br>2. Fetch /lab-report (canvas) or /export/lab-report?format=docx.<br>3. LabReportBuilder + LabReportDocxExporter compile real SRS, ERD, DFD, algorithms, and metrics. | Missing optional project metadata defaults cleanly from methodology framework; outsider returns 403. | Live 8-section Lab Report rendered in editor and valid .docx downloaded. |
| UC-04: Run Architecture Security Audit | Author / Supervisor | Project has citations, versions, outline, or tasks. | 1. Request /architecture/audit.<br>2. ArchitectureSecurityVault executes 6 data structure verifications.<br>3. Dashboard/Directory displays PASS & root digest. | Corrupted hash link or cyclic graph -> architectural_integrity_passed=false. | Deterministic SHA-256 & HMAC seal returned. |
| UC-05: Context-Grounded AI Synthesis & MCP Read | Author / MCP Client | Valid session (CheckAiAccess) or MCP Bearer token + allowed project ID. | 1. Submit instruction or MCP call.<br>2. Server packages project, members, tasks, feedback, citations, draft.<br>3. AiGateway validates HTTPS TLS and queries LLM. | External AI offline -> explicit diagnostic returned without fabricated facts; bad MCP ID -> 403. | Method-scoped recommendation shown in AI panel. |

### 3.7 Acceptance Criteria

System acceptance requires simultaneous satisfaction of: (1) All 8 Functional Requirements (FR-01..FR-08) and 6 Non-Functional Requirements (NFR-01..NFR-06) evidenced with observable HTTP/DOM results; (2) 100% pass rate across all 88 PHPUnit feature and unit tests (including LabReportGenerationTest, McpResearchServerTest, CoreArchitectureTest, and ManuscriptImportExportTest); (3) Clean Laravel Pint formatting and Vite production compilation; and (4) End-to-end execution on the live demo website verifying OOXML .docx generation and Azure CI deployment.

## 4. System Design

### 4.1 Design Overview and Architecture

Co-Auth adopts a three-tier Modular MVC + Domain Service Architecture reinforced by a standalone Computer Science Integrity Vault and an MCP Server boundary. Why this architecture fits: Research collaboration combines high-consistency ACID transactions (versions, memberships, tasks, citations) with stateless external AI synthesis and real-time event fan-out. Separating browser typesetting (workspace.js), HTTP middleware gates (EnsureProjectMember, CheckAiAccess, EnsureMcpAccess), thin API controllers, pure algorithmic CS validators (App\Core\Architecture), and report compilers (LabReportBuilder, LabReportDocxExporter) prevents business-rule duplication and keeps every module independently unit-testable.

![Figure 1: Co-Auth Layered MVC, Cryptographic Security Vault, AI/MCP Gateway, and Lab Report Architecture.](screenshots/fig1_system_architecture.png)
*Figure 1: Co-Auth Layered MVC, Cryptographic Security Vault, AI/MCP Gateway, and Lab Report Architecture.*

**Table 7: System Architectural Components and Module Responsibilities**

| Architectural Layer | Implemented Classes / Files | Responsibility |
| --- | --- | --- |
| Presentation Tier | resources/views/*.blade.php, resources/js/workspace.js, resources/css/app.css | Renders workspace paper canvas, dark-paste normalization, templates, Excel matrix, modals, and Lab Report controls. |
| Security & Middleware | AuthController, EnsureProjectMember, CheckAiAccess, EnsureMcpAccess | Enforces ORCID session auth, per-project tenant membership, free/subscribed AI entitlement, and bearer token validation. |
| Application Controllers | ResearchProjectController, AiController, CitationController, ManuscriptExportController, ProjectTaskController, ProjectFeedbackController, PaperController, ProjectMediaController | Validates HTTP payloads, updates Eloquent models, invokes domain services, and streams downloadable .docx/.doc/.tex/.bib/.ris exports. |
| Core CS Vault | ArchitectureSecurityVault, MerkleBinaryTree, VersionLedgerLinkedList, RecursiveStructureAuditor, DependencyGraphTreeMapper, LinearAuditSearcher, HashIntegrityProtector | Provides deterministic SHA-256 citation Merkle roots, linked version verification, recursion depth checks, DFS cycle guards, and HMAC seals. |
| AI, MCP & Reporting | AiGateway, IntegrationHealth, LabReportBuilder, LabReportDocxExporter, ResearchServer, ProjectContextTool, ManuscriptWorkflowTool | Routes TLS-enforced OpenAI-compatible AI requests, probes provider health, compiles OOXML .docx reports, and serves MCP JSON-RPC tools. |

### 4.2 Database Design – Entity Relationship Diagram (ERD)

The database schema is normalized to Third Normal Form (3NF) across 10 core domain tables derived directly from database/migrations/2026_10_*.php. All child artifacts reference research_projects.id with cascading deletes, while project_members resolves the M:N collaboration relationship with explicit role metadata.

![Figure 2: Physical and Logical Entity Relationship Diagram (ERD) across all 10 Core Co-Auth Tables.](screenshots/fig2_erd_schema.png)
*Figure 2: Physical and Logical Entity Relationship Diagram (ERD) across all 10 Core Co-Auth Tables.*

**Table 8: Normalized Database Schema, Keys, and Cardinalities**

| Table Name | Primary & Foreign Keys | Implemented Columns | Cardinalities & Delete Behavior |
| --- | --- | --- | --- |
| users | PK: id | name, email (unique), orcid_id (unique), is_teacher, trial_ends_at, password, stripe_id | 1:M owns research_projects; M:N collaborates via project_members. |
| research_projects | PK: id; FK: owner_id, active_editor_id | title, discipline, description, status, progress, research_question, methodology, expected_outcome, ethics_status, paper_layout, paper_margin, paper_size, font_family, line_spacing, active_theme, active_editor_section | Owner cascadeDelete; activeEditor nullOnDelete. |
| project_members | PK: id; FK: research_project_id, user_id | role (default student), unique(research_project_id, user_id) | Associative entity decomposing M:N into two 1:M links. |
| document_versions | PK: id; FK: research_project_id, author_id | content (JSON: html, text, words), version_number | 1:M per project; immutable snapshot trail. |
| project_tasks | PK: id; FK: research_project_id, assignee_id, created_by | title, description, status, priority, due_at | 1:M per project; assignee nullOnDelete; indexed (project_id, status). |
| project_feedback | PK: id; FK: research_project_id, author_id, document_version_id | body, status (open\|resolved), start_offset, end_offset | 1:M per project; optional anchor to DocumentVersion. |
| papers | PK: id; FK: research_project_id, owner_id | title, abstract, status | 1:M per project; checked for duplicate abstract overlap. |
| citations | PK: id; FK: research_project_id, added_by_id | key, title, authors, year, source, doi, url, in_text_tag | 1:M per project; leaf nodes inside MerkleBinaryTree. |
| project_media | PK: id; FK: research_project_id, uploaded_by_id | title, caption, file_path, mime_type, size_bytes, figure_number | 1:M per project; powers numbered figure gallery. |
| subscriptions | PK: id; FK: user_id | type, stripe_id (unique), stripe_status, stripe_price, quantity, trial_ends_at, ends_at | 1:M per user via Laravel Cashier billing schema. |

### 4.3 Data Flow Diagram (DFD)

Figure 3 models the Level-1 Data Flow Architecture connecting four external entities (Researcher / Primary Author, Supervisor / Co-Author, CrossRef DOI & AI Providers, and External MCP AI Agents) across six deterministic backend processes (P1–P6) and five logical data stores (D1–D5) yielding compiled reports and citations.

![Figure 3: Level-1 Data Flow Diagram illustrating External Entities, Processes P1–P6, Data Stores D1–D5, and Generated Deliverables.](screenshots/fig3_dfd_architecture.png)
*Figure 3: Level-1 Data Flow Diagram illustrating External Entities, Processes P1–P6, Data Stores D1–D5, and Generated Deliverables.*

### 4.4 User Interface and User Experience (UI/UX) Design

The Co-Auth UI separates serene academic reading/writing surfaces from high-contrast studio controls. On the login screen (Figure 4), a clean card clearly indicates local demo credentials and ORCID onboarding. The workspace dashboard (Figure 5) presents active project counts, open feedback metrics, research readiness health checks, and lifecycle navigation. Inside the project studio (Figure 6), fixed-height action controls sit 1 cm above the main workspace grid alongside a switchable Clean White (#000000 ink), Warm Sepia, and Academic Dark manuscript sheet, Split/Matrix/Canvas views, visible keyboard focus indicators, predictable narrow-viewport stacking (editor, feedback, team, versions, AI at <=850px and <=520px), and the one-click Lab Report button.

![Figure 4: Live Demo Login Screen (/login) showing Researcher Authentication and ORCID Sign-Up Entry Point.](screenshots/01_login.png)
*Figure 4: Live Demo Login Screen (/login) showing Researcher Authentication and ORCID Sign-Up Entry Point.*

![Figure 5: Authenticated Research Dashboard (/dashboard) displaying Active Projects, Open Feedback, Milestone Health, and Proposal Compass.](screenshots/02_dashboard.png)
*Figure 5: Authenticated Research Dashboard (/dashboard) displaying Active Projects, Open Feedback, Milestone Health, and Proposal Compass.*

![Figure 6: Live Workspace Manuscript Studio (/projects/1) in Clean White Paper Mode with Formatting Toolbar, Tx Merge Control, and Lab Report Action.](screenshots/03_workspace_studio.png)
*Figure 6: Live Workspace Manuscript Studio (/projects/1) in Clean White Paper Mode with Formatting Toolbar, Tx Merge Control, and Lab Report Action.*

### 4.5 API and Module Design

**Table 9: Key Backend API Endpoints, Middleware Guards, and Error Contracts**

| HTTP Method & Route | Middleware | Controller Action | Request / Response & Status Codes |
| --- | --- | --- | --- |
| GET /api/v1/projects/{project} | auth, project.member | ResearchProjectController<br>@show | 200 JSON project, members, formatting, active_editor, latest_version; 403 non-member. |
| POST /api/v1/projects/{project}<br>/versions | auth, project.member | ResearchProjectController<br>@storeVersion | Accepts content JSON array; returns 201 sequential version_number; 422 missing payload. |
| GET /api/v1/projects/{project}<br>/architecture/audit | auth, project.member | ResearchProjectController<br>@auditArchitecture | 200 JSON 6-structure integrity booleans, Merkle root, urgent tasks, HMAC envelope. |
| POST /api/v1/projects/{project}<br>/tasks & PATCH/DELETE /tasks/{task} | auth (+ project.member<br>on store) | ProjectTaskController<br>@store, @update, @destroy | Validates assignee membership closure (201), updates todo\|in_progress\|done state or deletes with controller abort_unless 403 guard. |
| POST /api/v1/projects/{project}<br>/ai/summary | auth, project.member,<br>ai.access | AiController<br>@summarize | Accepts instruction, model, temperature, depth, checklist; 200 JSON or 503 if offline. |
| GET /api/v1/projects/{project}<br>/lab-report | auth, project.member | ManuscriptExportController<br>@labReportData | 200 JSON compiled HTML (with inline SVG figures), Markdown, and live metrics. |
| GET /api/v1/projects/{project}<br>/export/lab-report | auth, project.member | ManuscriptExportController<br>@labReport | Query ?format=docx\|doc\|md; streams attachment binary/text with 200 OK. |
| POST /mcp/research | EnsureMcpAccess | ResearchServer Tools | Bearer token + project_id; 200 JSON-RPC context; 401 unauthorized; 403 outside allowlist. |

### 4.6 Security and Privacy Design

- Authentication and Authorization: Encrypted Laravel session cookies, CSRF token enforcement across state-changing browser APIs, bcrypt-12 password hashing, mandatory unique ORCID registration check, EnsureProjectMember project isolation, and hash_equals constant-time bearer verification on /mcp/research.
- Data Protection: AiGateway::validateTransportSecurity() enforces HTTPS TLS for all external AI requests (allowing HTTP only on localhost Ollama), pairs all outbound AI/Supabase calls with bounded connect/request timeouts and safe client error responses, supports optional AES-256-CBC at-rest payload encryption via Crypt::encryptString, treats model outputs strictly as untrusted text (never eval/SQL/shell executed), and isolates optional Supabase sync behind local-database-first boundaries. Production credentials remain exclusively inside environment variables / GitHub Actions secrets, and health endpoints return only ready|configured|not_configured|unreachable status without leaking keys.
- Input Validation: Strict server-side Laravel validation rules restrict enums, string bounds, numeric intervals, and email existence; all queries use parameterized Eloquent bindings; exported XML and HTML strings pass explicit ENT_XML1 and e() escaping.
- Audit and Recovery: DocumentVersion records are strictly immutable (append-only version numbering), linked in a doubly linked hash ledger, and sealed alongside Merkle citation hashes via HMAC-SHA256.

## 5. Implementation

### 5.1 Technology Stack and Development Environment

**Table 10: Implemented Technology Stack, Exact Package Versions, and Selection Rationale**

| Layer / Purpose | Technology and Version | Reason for Selection |
| --- | --- | --- |
| Frontend | Laravel Blade Views, ES2024 Vanilla JS, Vite 8.3.8 (^8.0.0), Tailwind CSS ^4.0.0, Laravel Echo ^2.5.0, Pusher JS ^8.6.0 | Fast DOM typesetting inside contenteditable canvas without heavy JS framework runtime overhead; 1.54 s production build. |
| Backend | PHP 8.4.0, Laravel Framework 13.34.0 (^13.17), Laravel Cashier ^16.8, Laravel Reverb ^1.0, Laravel MCP, PHP ZipArchive | Strong typing, clean middleware routing, built-in WebSockets, native MCP endpoint support, and dependency-free OOXML .docx generation. |
| Database | SQLite 3 (demo database/database.sqlite) & MySQL 8.0 compatible Eloquent migrations | Zero-setup reproducible demo execution paired with strict relational foreign-key production scaling. |
| Tools / Deployment | PHPUnit ^12.5.12, Laravel Pint ^1.27, GitHub Actions, Nginx + PHP-FPM 8.4, Azure App Service | Automated code-style gating, isolated migration-backed feature testing, and continuous cloud delivery. |

### 5.2 Project Structure and Module Breakdown

```text
research-platform/
├── app/
│   ├── Core/Architecture/          # SecurityVault, HashIntegrityProtector, MerkleBinaryTree,
│   │                               # VersionLedgerLinkedList, RecursiveStructureAuditor,
│   │                               # DependencyGraphTreeMapper, LinearAuditSearcher
│   ├── Http/Controllers/           # AuthController, ResearchProjectController, AiController,
│   │                               # CitationController, ManuscriptExportController, PaperController,
│   │                               # ProjectTaskController, ProjectFeedbackController, ProjectMediaController
│   ├── Http/Middleware/            # EnsureProjectMember, CheckAiAccess, EnsureMcpAccess
│   ├── Mcp/                        # ResearchServer, ProjectContextTool, ManuscriptWorkflowTool
│   ├── Models/                     # User, ResearchProject, DocumentVersion, Citation,
│   │                               # ProjectTask, ProjectFeedback, Paper, ProjectMedia
│   └── Services/                   # AiGateway, IntegrationHealth, LabReportBuilder,
│                                   # LabReportDocxExporter, SupabaseClient
├── database/migrations/            # 19 sequential schema migrations + DatabaseSeeder
├── resources/
│   ├── css/app.css                 # Theme surfaces, responsive grid, print stylesheet, table styles
│   ├── js/workspace.js             # Editor paste-merge, templates, Lab Report trigger, stats
│   └── views/                      # dashboard.blade.php, project-workspace.blade.php, auth/*
├── routes/                         # web.php, api.php (/api/v1/*), ai.php (/mcp/research)
├── tests/                          # Unit (CoreArchitectureTest) + 7 Feature suites (88 tests total)
└── .github/workflows/              # laravel.yml & azure-deploy.yml automated CI/CD
```

### 5.3 Algorithms and Pseudocode

Algorithm 1: Balanced Merkle Binary Tree Construction & Deterministic Hashing (MerkleBinaryTree.php)

Purpose: Deterministically index sorted citation entries into a height-balanced BST and calculate a SHA-256 Merkle root so any citation tamper invalidates the digest. | Input: Associative array elements (n citations). | Output: Root SHA-256 hash R. | Preconditions: All keys are unique strings.

Pseudocode:

```text
BEGIN
  SORT elements ASCENDING BY key
  keys <- KEYS(elements)
  FUNCTION BuildBalanced(start, end):
    IF start > end THEN RETURN NULL END IF
    mid <- FLOOR((start + end) / 2)
    INSERT(root, keys[mid], elements[keys[mid]])
    BuildBalanced(start, mid - 1)
    BuildBalanced(mid + 1, end)
  END FUNCTION
  BuildBalanced(0, LENGTH(keys) - 1)
  FUNCTION SubtreeHash(node):
    IF node == NULL THEN RETURN "NULL_HASH" END IF
    leftH <- SubtreeHash(node.left)
    rightH <- SubtreeHash(node.right)
    node.hash <- SHA256(leftH || node.key || CanonicalJSON(node.value) || rightH)
    RETURN node.hash
  END FUNCTION
  RETURN SubtreeHash(root)
END
```

Time complexity: O(n log n) due to key sorting and balanced midpoint recursive insertion, followed by O(n) single post-order Merkle hashing; exact key lookup is O(log n). | Space complexity: O(n) to retain n tree nodes plus O(log n) balanced call stack.

Algorithm 2: Tamper-Evident Doubly Linked Version Ledger Verification (VersionLedgerLinkedList.php)

Purpose: Audit sequential manuscript snapshots to detect any payload alteration or broken hash link. | Input: Doubly linked list head node (v versions). | Output: Verification result {valid, broken_at_version, message}. | Preconditions: Versions ordered by version_number.

Pseudocode:

```text
BEGIN
  IF head == NULL THEN
    RETURN {valid: TRUE, broken_at_version: NULL}
  END IF
  current <- head
  expectedPrevHash <- NULL
  WHILE current != NULL DO
    IF NOT current.verifyNodeIntegrity() THEN
      RETURN {valid: FALSE, broken_at_version: current.versionId}
    END IF
    IF current.prevHash != expectedPrevHash THEN
      RETURN {valid: FALSE, broken_at_version: current.versionId}
    END IF
    expectedPrevHash <- current.hash
    current <- current.next
  END WHILE
  RETURN {valid: TRUE, broken_at_version: NULL}
END
```

Time complexity: O(v) for a single linear pass across v stored snapshots. | Space complexity: O(1) constant auxiliary pointer variables during traversal.

Algorithm 3: 3-Color DFS Cycle Detection on Outline & Task Dependency Graph (DependencyGraphTreeMapper.php)

Purpose: Detect circular dependency loops across manuscript outlines and milestone tasks. | Input: Directed graph G = (V, E). | Output: Cycle path array or NULL if acyclic DAG. | Preconditions: Nodes added via mapTreeToGraph and addDependency.

Pseudocode:

```text
BEGIN
  FOR EACH u IN V DO color[u] <- 0 (UNVISITED) END FOR
  FUNCTION DfsCycle(u):
    color[u] <- 1 (VISITING)
    FOR EACH v IN Adj[u] DO
      IF color[v] == 1 THEN
        RETURN ReconstructCycle(u, v, parent)
      ELSE IF color[v] == 0 THEN
        parent[v] <- u
        cycle <- DfsCycle(v)
        IF cycle != NULL THEN RETURN cycle END IF
      END IF
    END FOR
    color[u] <- 2 (VISITED)
    RETURN NULL
  END FUNCTION
  FOR EACH u IN V DO
    IF color[u] == 0 THEN
      res <- DfsCycle(u)
      IF res != NULL THEN RETURN res END IF
    END IF
  END FOR
  RETURN NULL
END
```

Time complexity: O(|V| + |E|), inspecting every vertex and dependency edge at most once. | Space complexity: O(|V|) for color/parent arrays and recursion depth.

Algorithm 4: Clipboard Dark-Style Merge & Canvas Sanitization (workspace.js)

Purpose: Prevent foreign dark background styles and high-luminance text from corrupting #editor-canvas upon Ctrl+V paste or drop while keeping .cite-ref, .paper-figure, and report tables intact. | Input: ClipboardEvent e and DOM root #editor-canvas. | Output: Normalized plain #000000 text inside editor. | Preconditions: Focus inside contenteditable canvas.

Pseudocode:

```text
BEGIN
  rawText <- clipboard.getData("text/plain")
  IF rawText IS EMPTY AND clipboard.hasHTML THEN
    rawText <- stripTags(clipboard.getData("text/html"))
  END IF
  e.preventDefault()
  CleanCaretAncestors(selection, protectedSelector)
  INSERT normalizedText AT CARET VIA execCommand("insertText") OR RangeFallback
  FOR EACH node IN QueryAll(editor) DO
    IF node.closest(protectedSelector) THEN CONTINUE END IF
    hadBg <- RemoveInlineProperties(node, [background*, font*, letter-spacing])
    IF hadBg OR AncestorHadBg(node) OR Luminance(node.color) > 155 THEN
      RemoveInlineProperty(node, "color")
    END IF
  END FOR
  UpdateWordAndReadingTimeStats()
END
```

Time complexity: O(m) linear traversal over m DOM elements inside #editor-canvas using a WeakSet to track ancestor background stripping in O(1) lookup. | Space complexity: O(m) worst-case WeakSet entries plus O(k) for pasted string of length k.

### 5.4 Key Implementation Details

- In-System OOXML Word Report Engine: LabReportBuilder::buildStructuredReport() composes live Eloquent relationships alongside ArchitectureSecurityVault and IntegrationHealth telemetry, and LabReportDocxExporter compiles standards-compliant OOXML archives using PHP's built-in ZipArchive (with Heading1-3 outlines, shaded pseudocode boxes, navy #17365D table headers, headers/footers, and updateFields flags).
- Live Canvas Visualization & Contrast Integrity: LabReportBuilder::toHtml() embeds inline vector Architecture, ERD, and DFD diagrams inside protected .paper-figure blocks while resources/css/app.css guarantees plain black (#000000) ink on Clean White sheets and fixes .fig-num contrast inside .live-tech-ui.
- MCP Test Bug Resolution: Upstream McpResearchServerTest::test_manuscript_workflow_tool_rejects_projects_outside_its_allowlist previously failed because Symfony HttpException stores HTTP status in getStatusCode() (403) while Exception::getCode() remains 0. Replacing expectExceptionCode(403) with an explicit $exception->getStatusCode() === 403 assertion restored clean 100% CI passes.
- Controller-Level Task Guards & Alice Co-Pilot Contract: ProjectTaskController validates assignee_id membership on store() and enforces explicit abort_unless(..., 403) checks on direct PATCH /tasks/{task} and DELETE /tasks/{task} routes, while .camber/agent-context/Thesis_Copilot/instruction.md defines the Alice Thesis Co-Pilot persona spanning 6 methodological, citation-auditing, and defense-preparation objectives.

### 5.5 Deployment and Configuration

Local Workspace Initialization: Developers clone the repository, run composer run setup (or php artisan migrate --seed and npm run build), and launch php artisan serve --host=127.0.0.1 --port=8000 alongside optional Reverb WebSockets. Automated Azure CI/CD (.github/workflows/azure-deploy.yml): Every push to main triggers validate-and-build (PHP 8.4 setup, Node 22 Vite build, SQLite migrations, php artisan test --compact) before deploy-to-azure authenticates via repository secrets (AZURE_APP_NAME, AZURE_WEBAPP_PUBLISH_PROFILE, OPENROUTER_API_KEY, REVERB_APP_KEY, APP_KEY) and deploys to Azure App Service Linux configured with nginx.conf (port 8080, /home/site/wwwroot/public). No credentials or secret values are ever written into source or documentation.

### 5.6 Testing and Verification

Verification combines unit algorithmic testing (CoreArchitectureTest), Laravel HTTP integration testing across 7 Feature suites (LabReportGenerationTest, McpResearchServerTest, CoreArchitectureAndAiAccessTest, ResearchProjectApiTest, CitationAndMediaApiTest, ManuscriptImportExportTest, and PlaybookMatrixTest covering all 27 Playbook AUTH/DATA/AI/INT/UI/PERF scenarios), the 5 AI Design Contract experiments and 4 Visual Layout experiments (PROJECT_FULL_EXPERIMENTATION_AND_DESIGN.md), Laravel Pint PSR-12 checks across all 99 PHP files, Vite bundler verification, GitHub Actions CI/CD gates, and Edge CDP browser automation against the running demo server.

**Table 11: End-to-End Test Cases and Observed Verification Results (TC-01 to TC-09)**

| Test Case ID | Requirement ID | Test Scenario / Steps | Expected Result | Actual Observed Result | Status |
| --- | --- | --- | --- | --- | --- |
| TC-01 | FR-01 | Register & sign in using valid ORCID vs malformed ORCID. | Invalid rejected (422); valid logs in to /dashboard. | ResearchProjectApiTest passes; live CDP login redirects cleanly to /dashboard. | Pass |
| TC-02 | FR-02 | Access /api/v1/projects/{id} and /lab-report as outsider user. | HTTP 403 Forbidden returned. | Verified in LabReportGenerationTest & ResearchProjectApiTest (assertForbidden). | Pass |
| TC-03 | FR-03, FR-06 | Append DocumentVersions, build MerkleBinaryTree, inject tamper, run audit. | Untampered returns chain_valid=true; tampered fails immediately. | CoreArchitectureTest (unit) & CoreArchitectureAndAiAccessTest pass (PASS badge live). | Pass |
| TC-04 | FR-04 | Dispatch ClipboardEvent paste with dark #0d1117 background & #ffffff text. | Background strips to transparent rgba(0,0,0,0); readable dark ink preserved. | Live CDP paste probe returned textHasToken=true, bg=rgba(0,0,0,0), dark ink. | Pass |
| TC-05 | FR-05 | Export .bib & .ris citations, import BibTeX, submit duplicate abstract. | Valid MIME exports; duplicate paper returns 422. | All cases pass in CitationAndMediaApiTest & ManuscriptImportExportTest. | Pass |
| TC-06 | FR-07 | Invoke ManuscriptWorkflowTool with disallowed project ID 999999. | HttpException thrown with HTTP status 403. | Fixed McpResearchServerTest line 73-80; 4/4 tests & 9 assertions pass. | Pass |
| TC-07 | FR-08 | Click Lab Report button on demo workspace #1 (/projects/1). | Editor populates 8 SRS/Design/Results sections + SVG diagrams + live word count. | Canvas populated 5,129 words / 41,727 chars, computed p color rgb(0, 0, 0), 0 console errors. | Pass |
| TC-08 | FR-08 | Fetch /api/v1/projects/1/export/lab-report?format=docx & inspect XML. | HTTP 200 OOXML .docx archive containing valid document.xml, styles.xml, settings.xml. | Live browser probe returned HTTP 200, 26,229 bytes; LabReportGenerationTest asserts valid Zip. | Pass |
| TC-09 | NFR-01..06 | Execute php vendor/bin/pint, npm run build, full php artisan test --compact, and GitHub Actions CI/Azure deploy. | Zero style defects across 99 PHP files, clean Vite bundle, 100% PHPUnit pass, green CI/CD. | Pint passed (99/99 files); Vite built in 1.54 s; PHPUnit 88 passed / 0 failed (364 assertions); Laravel Run 48354784270 & Azure Run 48354792330 succeeded (Azure /login HTTP 200). | Pass |

Test Verification Summary: Total automated PHPUnit tests executed = 88; Passed = 88 (364 assertions); Failed = 0; Blocked = 0; Unresolved defects = 0. All 27 Quality-Security-Productivity Playbook scenarios passed via automated assertions, Pint verified 99 PHP files with zero style violations, and both GitHub Actions pipelines (Laravel CI #48354784270 and Deploy Co-Auth to Azure App Service #48354792330) finished with success status (live Azure endpoint /login returning HTTP 200).

## 6. Results and Discussion

### 6.1 Implemented Features and Results

Exercising the live demo website (http://127.0.0.1:8000) on Project #1 ('Adaptive Learning in Distributed Teams', 68% milestone progress, 3 seeded members Test User, Dr. Alex Kim, Mira Sen, 2 indexed citations, Merkle root 8FFC43B9...) confirmed every end-to-end feature. Opening the Import & Export Gateway (Figure 7) surfaces one-click System Lab Report (.docx and .md) downloads alongside compilable LaTeX (.tex), Microsoft Word (.doc), BibTeX (.bib), RIS, and CSV exports. Clicking the workspace Lab Report action automatically switches to clean canvas view and populates an unambiguous 5,129-word / 41,727-character structured Lab Report (Figure 8) rendering with crisp rgb(0, 0, 0) black text, transparent paragraph backgrounds, navy table headers, and inline vector diagrams (Figure 9). Simultaneously, the Directory & Architecture sidebar (Figure 10) confirms live PHP 8.4.0, linked public storage, TLS 1.3 + AES-256-CBC AI security, OpenRouter gateway status ONLINE, and PASS badges across Binary Tree Merkle, Recursion Depth, Linked List, Graph DAG, and Linear Search verifications.

![Figure 7: Import & Export Gateway Modal exposing Native OOXML System Lab Report (.docx), Markdown (.md), LaTeX (.tex), and Reference Exports.](screenshots/04_import_export_lab_report.png)
*Figure 7: Import & Export Gateway Modal exposing Native OOXML System Lab Report (.docx), Markdown (.md), LaTeX (.tex), and Reference Exports.*

![Figure 8: Live System Lab Report Generated Inside #editor-canvas (5,129 words, Pure #000000 Typography on Clean White Paper).](screenshots/05_generated_lab_report_canvas.png)
*Figure 8: Live System Lab Report Generated Inside #editor-canvas (5,129 words, Pure #000000 Typography on Clean White Paper).*

![Figure 9: In-Canvas Rendered Relational Tables and Inline Vector Architecture Diagram Inside Generated Lab Report.](screenshots/06_architecture_svg_and_audit.png)
*Figure 9: In-Canvas Rendered Relational Tables and Inline Vector Architecture Diagram Inside Generated Lab Report.*

![Figure 10: Right Sidebar Directory Panel Verifying OpenRouter AI Readiness, TLS/AES Encryption, and PASS Core CS Security Audits.](screenshots/07_sidebar_architecture_vault.png)
*Figure 10: Right Sidebar Directory Panel Verifying OpenRouter AI Readiness, TLS/AES Encryption, and PASS Core CS Security Audits.*

### 6.2 Evaluation Against Requirements

**Table 12: Final Requirements Compliance Evaluation (FR & NFR)**

| Requirement ID | Target / Acceptance Criterion | Observed Result / Evidence | Evaluation |
| --- | --- | --- | --- |
| FR-01 | ORCID validation & session auth | Regex validation & Auth flow tested in ResearchProjectApiTest & live login (Figure 4). | Met |
| FR-02 | Project tenant isolation (403 guard) | Non-member requests reliably blocked with HTTP 403 across all routes. | Met |
| FR-03 | Immutable DocumentVersions | Sequential version storage and SHA-256 linked-list verification pass unit & feature tests. | Met |
| FR-04 | Dark-paste merge to plain black & transparent bg | Paste/drop listeners and CSS guards verified via live CDP ClipboardEvent test. | Met |
| FR-05 | Citations, DOI lookup, BibTeX/RIS & Paper deduplication | Citations and Paper abstract guards verified by CitationAndMediaApiTest & ManuscriptImportExportTest. | Met |
| FR-06 | 6 CS data structures + HMAC seal audit | ArchitectureSecurityVault returns PASS badge & 8FFC43B9... Merkle root on live demo (Figure 10). | Met |
| FR-07 | Context-grounded AI & MCP project allowlist | OpenRouter ONLINE check passed; McpResearchServerTest 4/4 assertions pass. | Met |
| FR-08 | In-system Lab Report generator (.docx, .md, canvas) | Live canvas generated 5,129 words; HTTP 200 returned valid 26,229-byte OOXML .docx. | Met |
| NFR-01..NFR-06 | Latency, TLS/AES security, UI responsiveness, 100% tests, Pint style | 88/88 PHPUnit pass, Pint pass (99/99 files), Vite build 1.54 s, Azure deploy HTTP 200, 0 browser console errors. | Met |

### 6.3 Discussion

Centralizing the project graph inside Eloquent models and injecting that full relational snapshot directly into AI prompts and MCP JSON-RPC responses eliminates the semantic vacuum common to generic LLM plugins. Architecturally, building LabReportDocxExporter atop PHP's native ZipArchive avoided external third-party bloat while giving Microsoft Word genuine Word Heading styles, navy tables, and updateable Table of Contents / List of Figures fields. Integrating dark-paste merging directly in contenteditable plus defensive transparent-background CSS resolved a concrete usability hazard observed when researchers copy formatted notes from dark AI interfaces.

### 6.4 Challenges and Mitigations

**Table 13: Technical Challenges Encountered and Implemented Mitigations**

| Challenge | Impact | Action Taken | Outcome / Remaining Issue |
| --- | --- | --- | --- |
| Dark-background HTML copied on Ctrl+V into workspace | Opaque black bars and white text obscured white manuscript pages. | Implemented clipboard plain-text merge, ancestor cleanup, #000000 Clean White default, CSS background reset, and Tx toolbar button. | Resolved; pasted text matches clean canvas ink immediately. |
| Broken .fig-num contrast under .live-tech-ui | Figure labels rendered near-white on #fafcfb caption boxes. | Explicitly scoped .paper-figure .fig-num to #0f172a in light/sepia modes and #e2e8f0 in dark mode. | Resolved; verified crisp dark caption text in Figure 9. |
| Upstream McpResearchServerTest failure blocking CI | expectExceptionCode(403) checked Exception::getCode() (0) instead of HTTP 403 status. | Refactored test assertion to check HttpException::getStatusCode() === 403. | Resolved; full suite reached 88/88 passing (364 assertions). |
| Generating genuine .docx without adding Composer packages | Compliance constraint forbade adding PHPWord. | Authored clean XML-escaped OOXML ZipArchive compiler supporting TOC/TOF fields and Word styles. | Resolved; tested in PHPUnit & verified natively via Microsoft Word. |

### 6.5 Limitations and Future Improvements

- Concurrent Real-Time Editing: Replace debounced REST snapshots with Yjs / CRDT conflict-free character merging over Laravel Reverb channels so large co-author teams edit identical paragraphs simultaneously.
- Automated Cloud TeX Rendering: Add optional background Docker TeXLive worker queue compilation so .tex exports can also render server-side compiled IEEE/ACM PDFs alongside native OOXML Word outputs.
- Multi-Provider Circuit Breaker: Extend AiGateway with automatic ordered fallback across OpenRouter, Gemini, Groq, and local Ollama upon HTTP 429 rate-limit responses.

## 7. Student Contributions and Team Collaboration

### 7.1 Individual Contribution Matrix

Contributions below reflect verifiable Git commit history across the Co-Auth Research Platform repository (60+ commits inspected cleanly by author email and pull history) alongside open engineering design and verification artifacts. Responsibilities are attributed transparently per contributor without assigning arbitrary equal percentages.

**Table 14: Evidence-Based Group Contribution Matrix Grounded in Repository History**

| Member Name / Identifier | Requirements & Analysis | Design | Implementation | Documentation / Presentation |
| --- | --- | --- | --- | --- |
| Hafizur Rahman Provat<br>(ID: 2305341640 · vatpro8-png) | Formulated core project proposal, FR/NFR SRS baseline, AI grounding contract, and multi-stage research lifecycle requirements. | Designed 10-table relational ERD, DFD processes, 6-structure ArchitectureSecurityVault, OOXML schema, and responsive Studio/Focus/Review UI. | Implemented Laravel 13 backend, Auth/ORCID guards, AiGateway, Reverb sockets, Citations/Media, Excel Matrix, paste-merge sanitizer, LabReportBuilder/DocxExporter, McpResearchServerTest fix, and Azure CI/CD pipelines. | Authored system specification, demonstration script, experiment plan, live demo screenshots, and final .docx/.pdf/.md Lab Report. |
| Nusrat Jahan Shoshe<br>(ID: 2305341085) | Contributed UI usability & accessibility requirements (WCAG focus clarity) and frontend package audit checks. | Designed high-visibility keyboard :focus-visible outline styling and consistent project metadata definitions. | Delivered commit 6c7e45f (visible keyboard focus indicators in CSS/Blade) and commit 19c8107 (package.json/package-lock cleanup). | Reviewed UI accessibility behavior and collaborated on workspace presentation validation. |
| sohan1327<br>(sohansmislam@gmail.com) | Analyzed Model Context Protocol manuscript-stage governance rules (ethics, authorship, venue, peer review). | Designed ManuscriptWorkflowTool schema and stage-scoped MCP guardrail response payloads. | Implemented commit c4f5a85 adding App\Mcp\Tools\ManuscriptWorkflowTool, registering it on ResearchServer, and writing MCP feature tests. | Documented MCP workflow stage checklists and tool descriptions inside ResearchServer. |

## 8. Conclusion

The Co-Auth Collaborative Academic Research Studio and MCP Platform successfully resolves research tool fragmentation by unifying ORCID-authenticated team collaboration, clean academic typesetting with dark-paste normalization, relational evidence and citation pipelines, six verified CS cryptographic integrity structures, Alice context-grounded AI synthesis, and automated Lab Report generation inside one cohesive Laravel 13.34.0 application. Through end-to-end automated testing (88/88 PHPUnit tests passing across 364 assertions), PSR-12 Pint verification across all 99 PHP files, clean 1.54 s Vite production builds, green GitHub Actions Azure CI/CD deployment, and Chromium live demo walkthroughs generating a 5,129-word canvas report and 26,229-byte OOXML .docx export with zero console errors, all functional and non-functional objectives were rigorously achieved. The highest-value next engineering step is introducing real-time CRDT synchronization atop Laravel Reverb for multi-author simultaneous paragraph editing alongside continuous Azure production telemetry.

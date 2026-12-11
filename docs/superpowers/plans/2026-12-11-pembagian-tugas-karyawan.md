# Pembagian Tugas Karyawan LauKita — Implementation Plan

> **For agentic workers:** Execute this plan inline, task by task. Each behavior change follows TDD: write one focused failing test, run it, implement the smallest change, and rerun it.

**Goal:** Give each staff specialization only its assigned operational workflows while preserving the existing Laravel app, orders, payments, inventory, audit trail, and owner access.

**Architecture:** Keep the existing top-level `role=karyawan` for compatibility and add a nullable `employee_type` specialization (`admin_pesanan`, `pengadaan`, `pengiriman`, `packing_qc`). A dedicated middleware enforces specialist routes; services enforce cross-role invariants such as payment immutability, approved purchasing, QC before dispatch, and payment before completion. Extend the current employee, kitchen, owner, order, payment, checklist, and notification structures instead of replacing them.

**Tech Stack:** Laravel, PostgreSQL, Blade, existing Spatie roles, Laravel database notifications, PHPUnit.

**Spec:** User request in conversation, 2026-12-11 (the “PROMPT IMPLEMENTASI PEMBAGIAN TUGAS KARYAWAN — LAUKITA CATERING”).

## Global Constraints

- Keep Laravel, PostgreSQL, existing routes, controllers, models, and transactions; use additive, reversible migrations.
- Preserve all existing orders, payments, task attachments, and audit history.
- Do not create or retain an active Kasir role; Karyawan 1 owns order administration and payment verification.
- Owner retains full access. Staff cannot change product prices, edit payment amounts, delete orders, or delete payment history.
- Enforce all permissions and operational gates in backend routes/controllers/services, not only in Blade or JavaScript.
- Use the existing Warm Indonesian Catering tokens and components for new or changed screens.

## Review Focus

- Existing employee rows may have missing or inconsistent job titles; migration must preserve them and leave ambiguous specialization for owner assignment.
- Rejected payment proof must retain its reason and notify the associated registered customer.
- Multiple or repeated payment submissions must not let Karyawan 1 alter recorded amounts or erase history.
- Purchase quantity and ingredient must match an approved shortage request assigned to Karyawan 2.
- QC failure or incomplete checklist must block `siap_dikirim`; undelivered or unpaid orders must not become `selesai`.
- A staff member must not view or mutate another staff member’s task or another customer’s order through guessed IDs.

## Files and Responsibilities

- `app/Http/Middleware/EnsureEmployeeType.php`, `app/Http/Kernel.php`: specialist route authorization while allowing owner oversight.
- `app/Models/User.php`, `app/Models/DailyIngredientChecklist.php`, new `OrderQualityCheck` model: specialization and workflow records.
- `app/Http/Controllers/Employee/EmployeeOrderController.php`: Karyawan 1 order/payment queues, review, confirmation, and invoice.
- `app/Http/Controllers/Employee/EmployeeController.php`, `app/Http/Controllers/Kitchen/KitchenController.php`: task, purchasing, preparation, and production actions.
- `app/Services/OrderService.php`, `PaymentService.php`, `IngredientCalculationService.php`, `InventoryService.php`: transaction rules and handoffs.
- `routes/web.php`, `resources/views/employee/**`, `resources/views/kitchen/**`, `resources/views/owner/employees/index.blade.php`: routes and role-specific UI.
- `database/migrations/**`, `database/seeders/DatabaseSeeder.php`: additive fields/tables and demo account assignments.
- `tests/Feature/EmployeeResponsibilitiesTest.php`, `tests/Feature/EmployeeWorkflowTest.php`, existing `tests/Feature/AyamQuCateringTest.php`: authorization, workflow gates, persistence, and regression coverage.

## Tasks

### Task 1: Specialization and owner account management

**Files:** Add a migration for `users.employee_type`; add `EnsureEmployeeType`; update `Kernel.php`, `User.php`, `routes/web.php`, `OwnerOperationsController.php`, `resources/views/owner/employees/index.blade.php`, and demo seeder. Add `tests/Feature/EmployeeResponsibilitiesTest.php`.

- [ ] Test owner can create/update an employee specialization and non-owner cannot.
- [ ] Test each specialist can enter only its specialist routes; owner can oversee all; customer and chef remain excluded from employee routes.
- [ ] Implement `employee_type` choices and validation: `admin_pesanan`, `pengadaan`, `pengiriman`, `packing_qc`; retain generic `role=karyawan`.
- [ ] Backfill only unambiguous legacy `job_title` values; preserve ambiguous rows and expose owner reassignment. Confirm no application role named `kasir` is seeded or selectable.
- [ ] Update demo accounts and their sample tasks to match the four requested duties.
- [ ] Run the focused authorization tests and existing role authorization test.

### Task 2: Karyawan 1 order and payment administration

**Files:** Add `EmployeeOrderController.php` and `resources/views/employee/orders/{index,show}.blade.php`; update `routes/web.php`, `PaymentService.php`, `OrderService.php`, `CateringDatabaseNotification.php`, and customer notification UI/routes as needed. Add focused tests to `EmployeeWorkflowTest.php`.

- [ ] Test Karyawan 1 can list and view orders, confirm/reject orders, verify or reject DP and settlement, and access invoice; other staff and customers receive 403.
- [ ] Test rejection requires a reason, preserves payment amount/history, records audit/status history, and creates a customer database notification.
- [ ] Implement order/payment queues and detail actions by reusing current order/payment services and invoice rendering; do not expose owner-only amount recording, refunds, cancellation, or delete controls.
- [ ] Ensure notification payload links to the related order and is visible to the customer account.
- [ ] Run focused tests plus existing payment and order workflow tests.

### Task 3: Chef approval and Karyawan 2 procurement/preparation

**Files:** Add migration fields to `daily_ingredient_checklists`; update `DailyIngredientChecklist.php`, `IngredientCalculationService.php`, `KitchenController.php`, `OwnerOperationsController.php`, `EmployeeController.php`, `StorePurchaseRequest.php`, and kitchen/employee/owner production views. Extend `EmployeeWorkflowTest.php`.

- [ ] Test chef can approve or reject calculated shortage requests and set requested quantities/specifications; other roles cannot approve.
- [ ] Test Karyawan 2 sees only assigned approved requests and cannot record unapproved or unrelated ingredients as request fulfillment.
- [ ] Implement chef-controlled approval and buyer assignment; keep buyer assignment and purchase recording restricted to Karyawan 2/owner.
- [ ] On purchase receipt, save receipt, record stock movement and purchase/expense once, and update checklist shopping/preparation state; log each handoff.
- [ ] Run focused tests plus existing ingredient calculation and inventory tests.

### Task 4: Karyawan 4 packing and quality control

**Files:** Add `order_quality_checks` migration and `OrderQualityCheck.php`; update `Order.php`, `OrderService.php`, `EmployeeController.php`, `EmployeeTask.php`, `routes/web.php`, and employee packing view. Extend `EmployeeWorkflowTest.php`.

- [ ] Test every QC item is required and a failed item prevents dispatch readiness.
- [ ] Test only Karyawan 4/owner can submit QC and that QC is tied to the correct order and assigned task.
- [ ] Implement the five requested checks with checker, timestamp, notes, and immutable history; only a complete all-passing check advances status to `siap_dikirim`.
- [ ] Run focused QC tests plus status and ingredient-calculation regression tests.

### Task 5: Karyawan 3 delivery and completion gate

**Files:** Update `Order.php` status labels, `OrderService.php`, `EmployeeController.php`, delivery routes/views, `PaymentService.php`, and notification code. Extend `EmployeeWorkflowTest.php`.

- [ ] Test delivery staff can access only assigned delivery details, upload validated proof, and set `dalam_pengiriman`, `terkirim`, or `pengiriman_bermasalah` only through allowed transitions.
- [ ] Test `selesai` is impossible before delivery is confirmed and the verified balance is zero; verifying the final payment after delivery completes the order and logs the transition.
- [ ] Implement status history, delivery proof and notes, customer status notifications, and finance-safe completion logic.
- [ ] Run focused delivery/payment tests plus existing cancellation and finance tests.

### Task 6: Owner visibility, end-to-end regression, and final review

**Files:** Update owner employee/activity screens and dashboards where needed; extend existing feature tests and add full role workflow coverage.

- [ ] Test the full handoff: order → Karyawan 1/DP → chef approval → Karyawan 2 purchase/receipt → chef production → Karyawan 4 QC → Karyawan 3 delivery → settlement → completed.
- [ ] Test owner full access, each role’s forbidden actions, immutable payment history, task ownership, and audit entries.
- [ ] Run the complete PHPUnit suite and PHP syntax checks; record database/migration or environment blockers without claiming unrun flows passed.
- [ ] Self-review final diff against this spec and remove accidental files or unrelated changes.

## Design Decisions

- Retain a common employee account role and represent the job as `employee_type`. This minimizes migration risk and keeps existing employee authentication intact while server middleware gates each specialist route.
- Reuse the date/ingredient checklist for procurement requests because it already stores computed need, available stock, shortage, buyer, and shopping state. Add explicit approval fields instead of introducing a parallel requisition/inventory ledger.
- Record QC as a separate per-order record so a check has an accountable employee and timestamp and can be enforced before delivery.

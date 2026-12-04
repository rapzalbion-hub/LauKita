# LauKita Mobile Customer Pages Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task.

**Goal:** Make customer-facing pages work well on phones, use LauKita branding throughout the active app, and remove disconnected legacy storefront artifacts.

**Architecture:** Keep Laravel Blade and Tailwind. Put the supplied logo in `public/images`, use shared customer and guest layouts for shared behavior, then make targeted changes in individual customer pages. Rebrand active emails and Filament UI; remove only source files proven unreferenced by registered routes or live includes.

**Tech Stack:** Laravel 10, Blade, Tailwind CSS, Vite, Alpine.js.

**Spec:** `docs/superpowers/specs/2026-12-04-mobile-customer-pages-design.md`

## Global Constraints

- Preserve order, checkout, payment, authentication, and tracking behavior.
- Use the existing green and cream palette and the supplied LauKita logo; do not create new visual assets.
- Keep mobile controls at least 44px high, retain visible keyboard focus, and avoid horizontal overflow or content hidden behind fixed navigation.
- Remove old branding from source, active UI, emails, and configuration comments; do not alter database history.
- Do not add or run automated tests unless the user asks; build the frontend and manually inspect responsive layouts.

## Review Focus

- Narrow 320px phones: long prices, names, and order numbers must wrap without horizontal scrolling.
- Mobile fixed navigation and device safe areas: bottom actions and final content must remain reachable.
- Checkout and payment forms: keyboard focus, validation messages, and submit actions must remain visible and usable.
- Desktop and tablet widths: responsive changes must preserve existing multi-column layouts and navigation.
- Legacy cleanup: removed files must have no registered routes, active view includes, or code references.

---

### Task 1: Shared Customer Shell and LauKita Logo

**Files:**
- Create: `public/images/laukita-logo.webp` (copy from `resources/logo LauKita 1.webp`)
- Modify: `resources/views/components/customer-layout.blade.php`
- Modify: `resources/views/layouts/guest.blade.php`
- Modify: `resources/views/customer/home.blade.php`

**Interfaces:**
- Consumes the existing named routes and the shared logo URL `asset('images/laukita-logo.webp')`.
- Produces a shared header/footer identity, compact responsive navigation, and safe bottom spacing for all views using these layouts.

- [x] Copy the supplied logo to `public/images/laukita-logo.webp` and confirm the source and destination image files exist.
- [x] Replace the icon-and-text brand blocks in the shared customer layout with the provided logo, with useful alt text and a constrained aspect ratio.
- [x] Reflow header actions and the bottom navigation at mobile widths; include bottom safe-area padding and enough content padding so fixed navigation does not cover the final controls.
- [x] Rebrand the guest layout to LauKita and use the same logo; remove its old unrelated promotional panel and keep auth forms readable on phone and desktop.
- [x] Fix the home mobile hero and Menu Favorit heading/action arrangement while preserving desktop layout.

### Task 2: Reflow Customer Pages on Mobile

**Files:**
- Modify: `resources/views/customer/menu.blade.php`
- Modify: `resources/views/customer/product-detail.blade.php`
- Modify: `resources/views/customer/cart.blade.php`
- Modify: `resources/views/customer/checkout.blade.php`
- Modify: `resources/views/customer/payment.blade.php`
- Modify: `resources/views/customer/tracking.blade.php`
- Modify: `resources/views/customer/my-orders.blade.php`
- Modify: `resources/views/auth/login.blade.php`
- Modify: `resources/views/auth/register.blade.php`
- Modify: `resources/views/auth/verify-email.blade.php`
- Modify: `resources/views/auth/confirm-password.blade.php`
- Modify: `resources/views/auth/forgot-password.blade.php`
- Modify: `resources/views/auth/reset-password.blade.php`

**Interfaces:**
- Each view keeps its current controller variables, form names, route names, validation, and Alpine.js state.

- [x] Stack crowded title/action rows at narrow widths and retain inline desktop arrangements where space allows.
- [x] Make category filters and search usable without clipping; keep product-card actions reachable and large enough to tap.
- [x] Reflow cart lines, checkout summaries, payment totals, order badges, and tracking history so long values wrap instead of forcing horizontal scrolling.
- [x] Keep form labels, focus styles, error messages, and submit controls usable at mobile widths.

### Task 3: Remove Disconnected Legacy Storefront and Rebrand Active Admin/Mail

**Files:**
- Modify: `app/Providers/Filament/AdminPanelProvider.php`
- Modify: `app/Filament/Pages/Dashboard.php`
- Modify: `app/Filament/Widgets/StatsOverviewWidget.php`
- Modify: `app/Filament/Widgets/LatestOrdersWidget.php`
- Modify: `app/Filament/Resources/ProductResource.php`
- Modify: `app/Filament/Resources/OrderResource.php`, `app/Filament/Resources/OrderResource/Pages/ViewOrder.php`
- Modify: `app/Filament/Resources/PaymentResource.php`
- Modify: `resources/views/emails/order-shipped.blade.php`
- Modify: `resources/views/emails/payment-approved.blade.php`
- Modify: `resources/views/emails/payment-rejected.blade.php`
- Modify: `resources/views/layouts/app.blade.php` (keep the remaining Breeze views that still depend on `x-app-layout`)
- Modify: `config/dompdf.php`
- Delete: `app/Http/Controllers/shop/*.php`, `app/Http/Controllers/user/*.php`
- Delete: `resources/views/landing/index.blade.php`, `resources/views/shop/*.blade.php`, `resources/views/user/*.blade.php`
- Delete: `resources/views/components/navbar.blade.php`, `footer.blade.php`, `product-card.blade.php`, `countdown.blade.php`
- Delete: `resources/views/layouts/dashboard.blade.php`
- Delete: `database/seeders/AdminSeeder.php`, `database/seeders/ProductSeeder.php`, `database/factories/ProductFactory.php`

**Interfaces:**
- Filament continues to discover the catering resources and widgets; its product resource uses the current catering product fields.
- Customer emails use LauKita wording and the current catering service context.
- Deleted views/controllers have no route declarations or active includes; catering routes, models, migrations, and seed data stay in place.

- [x] Rebrand the Filament panel and dashboard to LauKita; make `ProductResource` use `Product.name`, `slug`, `code`, `product_category_id`, `price`, `description`, `is_active`, `is_featured`, `min_order`, `unit`, `capacity_people`, `counts_toward_box_capacity`, `uses_rice`, and `photo_path`. Remove unrelated legacy catalog fields.
- [x] Replace the obsolete legacy catalog stat with `Product::where('is_active', true)->count()`. Align `LatestOrdersWidget` with `Order.order_number`, `customer_name`, `total_amount`, and `status_label`.
- [x] Replace disconnected storefront copy in customer order emails with LauKita catering copy.
- [x] Confirm the listed storefront/user controllers, views, components, seeders, and factory have no active route, include, or factory references, then remove them.
- [x] Replace any old brand-only configuration comment with a neutral catering description.

### Task 4: Build and Source Audit

**Files:**
- Review the complete files changed in Tasks 1-3.

- [x] Run `npm run build` and confirm Vite completes and emits the logo reference without errors.
- [x] Search first-party source and documentation for the removed brand; expect zero matches outside deliberately preserved historical database migration history.
- [ ] Inspect the homepage, menu, detail, cart, checkout, payment, tracking, history, and auth flows at 320px, 390px, 768px, and desktop widths; confirm no horizontal overflow or fixed-nav overlap.
- [ ] Review `git diff` for accidental business-logic, route, migration, or unrelated-file changes.

# LauKita Catering Design System

## Brand and product

- **Brand:** LauKita Catering.
- **Product:** customer ordering and operational management for catering in Bojonegoro.
- **Visual direction:** Warm Indonesian Catering. Food photography, warm neutral surfaces, clear ordering steps, and calm operational screens.
- **Motion:** Subtle and brief. Content remains readable when JavaScript is unavailable or reduced motion is enabled.
- **Icons:** Use the existing Lucide SVG component (`x-icon`) consistently.
- **Logo and photography:** Use the approved LauKita logo and local assets in `public/images`. Use actual product data and photography that matches the item. Paket C shows a whole grilled chicken, vegetables, eggs, and pudding, without rice.

## Color tokens

| Token | Hex | Use |
| --- | --- | --- |
| Terracotta | `#D35400` | Small accents, focus indication, selected details |
| Warm Brown | `#8A5032` | Primary buttons, active navigation, strong brand actions |
| Soft Orange | `#FFA261` | Decorative accents with dark text |
| Warm Cream | `#FFF7EC` | Page canvas and warm table headers |
| Dark Brown | `#402719` | Headings and high-emphasis text |
| Success | `#2E7D32` | Completed and successful states |
| Info | `#3B82F6` | Informational states |
| Warning | `#F59E0B` | Attention states |
| Danger | `#EF4444` | Errors and destructive states |
| Border | `#EADCCB` | Quiet separators and card outlines |

Use dark text on light accent fills. Pair semantic status colors with a readable light background and a visible text label; never communicate status by color alone. Keep interactive control outlines distinct from nearby surfaces. Primary button text must remain high contrast.

## Typography and hierarchy

- Use **Poppins** throughout. Headings use semibold or bold; body uses regular; labels use medium.
- Use tabular numerals for Rupiah, quantities, and operational counts.
- Keep labels visible above fields. Use concise, specific validation messages adjacent to the affected field.

## Layout and components

- Customer pages use a compact responsive header, clear content width, and mobile navigation with reachable touch targets.
- Internal dashboards share one responsive sidebar and top bar. On small screens, navigation must not cover the active form or table controls.
- Prefer simple sections and restrained surfaces over stacks of cards. Use tables for related operational records; on narrow screens, preserve readable columns or provide intentional horizontal scrolling.
- Keep actions visually distinct and close to their related data. Maintain keyboard focus visibility and a minimum 44px touch target for primary controls.
- Reuse Blade components and existing icon, product image, status, and form patterns instead of creating page-specific variants.
- Use real food photography from `public/images`; avoid gradients, invented reviews, fabricated metrics, and placeholder prices.

## Product and operational rules

- Prices, product contents, stock, capacity, and ordering constraints come from the database and existing application rules.
- Preserve routes, controllers, validation, permissions, payment processing, and database schema when changing presentation.
- Keep Paket C as a whole grilled chicken with vegetables, eggs, and pudding, without rice.
- UI text must match the current business settings and must not imply a feature or service that the application does not provide.
